<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Mcp;

use c975L\ConfigBundle\Mcp\McpTool;
use c975L\ConfigBundle\Mcp\McpToolProviderInterface;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Repository\SocialPostRepository;
use c975L\SocialBundle\Service\PublicWeb;
use c975L\SocialBundle\Service\SocialPlanner;
use c975L\SocialBundle\Service\SocialPublisher;
use Doctrine\ORM\EntityManagerInterface;
use Mcp\Server\Exception\ToolCallException;
use Psr\Clock\ClockInterface;

// The posts of the social calendar on the site's MCP endpoint, for an account that edits them on the back office: listed, read, a draft written and its text corrected, approving and sending left to a human - a draft's medias picked through SocialMediaTools, the template week's tools joined from SocialSlotTools, the highlights' from SocialHighlightTools, the series' from SocialSeriesTools
class SocialMcpProvider implements McpToolProviderInterface
{
    // Days a list covers at most
    public const int MAX_DAYS = 92;

    // Posts a list gives at most
    public const int LIMIT = 100;

    public function __construct(
        private readonly SocialPostRepository $postRepository,
        private readonly SocialPublisher $publisher,
        private readonly SocialPlanner $planner,
        private readonly EntityManagerInterface $entityManager,
        private readonly SocialMcpAccess $access,
        private readonly SocialSlotTools $slotTools,
        private readonly SocialSeriesTools $seriesTools,
        private readonly ClockInterface $clock,
        private readonly SocialAdminTools $adminTools,
        private readonly SocialHighlightTools $highlightTools,
        private readonly SocialMediaTools $mediaTools,
    ) {
    }

    public function getMcpKey(): string
    {
        return 'social';
    }

    public function getMcpInstructions(): string
    {
        return 'Social posts are planned on the calendar of the site, one text per network. A post written by an agent is a draft: nothing goes out until an administrator approves it (social_approve) or sends it at once (social_publish_now), and only a draft is corrected, its pictures and videos picked among the site\'s own files (social_media_libraries, social_media_attach), an upload staying on the back office; deleting one is an administrator\'s too. The communication plan is the template week, whose slots the series are prolonged on and the imports name, each with its instructions, and the highlights of the year: read it before choosing a moment or writing a post, two posts never share a minute. A series prolonged by an agent only gains drafts. The links to the site\'s own accounts and its share buttons are read by social_settings and written by an administrator. Connecting a network stays on the back office.';
    }

    public function getMcpTools(): iterable
    {
        yield new McpTool('social_list', 'Social posts', 'The posts planned between two days, drafts, approved and sent alike, with the state of each network, in their order.', $this->list(...));
        yield new McpTool('social_get', 'Social post', 'A post: its text, link, moment, series, medias, and for each network its text, first comment, status, publication moment and refusal, and whether its YouTube video is made for kids (null following the site\'s setting).', $this->get(...));
        yield new McpTool('social_create', 'Write a draft post', 'Writes a post as a draft at a moment to come, its text cut to each network; it is neither approved nor sent.', $this->create(...), true);
        yield new McpTool('social_edit', 'Correct a post', 'Changes the text of a draft written with a text of its own, every network\'s text written from it again, and says whether its YouTube video is made for kids; an approved post is left to the back office.', $this->edit(...), true);
        yield new McpTool('social_change_content', 'Change the content of a post', 'Ties a draft to another content of its source, as the "Change the content" screen does: the one named among those still free, else one drawn again in its group, its picture and the texts it did not write itself taken from it; the content it already holds, named, is read again, to take a picture or a title changed since; an approved post is left to the back office.', $this->changeContent(...), true);
        yield from $this->mediaTools->getMcpTools();
        yield from $this->slotTools->getMcpTools();
        yield from $this->highlightTools->getMcpTools();
        yield from $this->seriesTools->getMcpTools();
        yield from $this->adminTools->getMcpTools();
    }

    // The posts planned between the two days, the last one included, in their order
    /**
     * @param ?string $from first day, YYYY-MM-DD, a week ago by default
     * @param ?string $to   last day, YYYY-MM-DD, a month after the first by default, 92 days after it at most
     *
     * @return list<array{id: ?int, title: string, planned: string, state: string, networks: array<string, string>}>
     */
    public function list(?string $from = null, ?string $to = null): array
    {
        $this->access->guard();
        $start = $this->access->day($from) ?? $this->clock->now()->setTime(0, 0)->modify('-7 days');
        $end = ($this->access->day($to) ?? $start->modify('+30 days'))->modify('+1 day');
        if ($end <= $start || $end > $start->modify('+' . self::MAX_DAYS . ' days')) {
            throw new ToolCallException(sprintf('The days run from the first to the last, %d days at most.', self::MAX_DAYS));
        }

        $posts = $this->postRepository->findPlannedBetween($start, $end);
        usort($posts, static fn (SocialPost $a, SocialPost $b): int => $a->getPlannedAt() <=> $b->getPlannedAt());

        return array_map($this->summary(...), \array_slice($posts, 0, self::LIMIT));
    }

    // A post with its text and each network's version
    /**
     * @param int $post id of the post
     *
     * @return array<string, mixed>
     */
    public function get(int $post): array
    {
        $found = $this->found($post);

        return [
            ...$this->summary($found),
            'text' => $found->getText(),
            'url' => '' === $found->getUrl() ? null : $found->getUrl(),
            'series' => $found->getSeries()?->getTitle(),
            'medias' => SocialMediaTools::medias($found),
            'targets' => array_map($this->target(...), $found->getTargets()->getValues()),
        ];
    }

    // A draft written on the networks given or those ticked by default, at a moment to come brought to the quarter of an hour that no other post holds, never approved
    /**
     * @param string       $text     text of the post, cut to each network
     * @param ?string      $at       moment it would go out once approved, YYYY-MM-DD HH:MM in the site's time, the next quarter of an hour by default
     * @param ?string      $url      address the post links to
     * @param list<string> $networks networks it goes to, among the connected ones taking a post without a video, those ticked by default when empty
     * @param ?string      $source   content it is written from, "<source type>:<id>" as c975l:social:contents lists it, held by the post so that nothing else posts it again; its link the content's when none is given
     *
     * @return array{id: ?int, planned: string, networks: list<string>}
     */
    public function create(string $text, ?string $at = null, ?string $url = null, array $networks = [], ?string $source = null): array
    {
        $this->access->guard();
        if ('' === trim($text)) {
            throw new ToolCallException('The text is empty.');
        }

        $moment = $this->moment($at);
        // Two posts never go out at the same minute on a site, whatever their networks
        $held = $this->postRepository->findTakenAt([$moment]);
        if ([] !== $held) {
            throw new ToolCallException(sprintf('The moment %s is already held by "%s": choose another one.', $moment->format('Y-m-d H:i'), reset($held)));
        }
        $post = $this->publisher->createManual($moment)->setUrl($this->url($url));
        $post->setText($text);
        $this->holdSource($post, $source, $url);
        if ([] !== $networks) {
            $post->setNetworks($this->networks($networks));
        }
        $this->writeTargets($post);
        if ([] === $post->getNetworks()) {
            throw new ToolCallException('No connected network to write the post for.');
        }
        $this->entityManager->persist($post);
        $this->entityManager->flush();

        return ['id' => $post->getId(), 'planned' => $post->getPlannedAt()->format('Y-m-d H:i'), 'networks' => $post->getNetworks()];
    }

    // A draft's own text changed, every network's text written from it again - a post approved, refused, gone out anywhere or written from a content left to the back office
    /**
     * @param int     $post        id of the post
     * @param string  $text        new text of the post, cut to each network
     * @param ?string $source      content it is written from, "<source type>:<id>" as c975l:social:contents lists it, held by the post from now on, its link becoming the content's
     * @param ?bool   $madeForKids whether its YouTube video is made for kids, none to leave the answer as it is
     *
     * @return array{id: ?int, state: string}
     */
    public function edit(int $post, string $text, ?string $source = null, ?bool $madeForKids = null): array
    {
        $found = $this->found($post);
        if (!$found->hasOwnText() || 'draft' !== $found->getState() || $found->hasGoneOut()) {
            throw new ToolCallException(sprintf('The post %d is no draft with a text of its own.', $post));
        }
        if ('' === trim($text)) {
            throw new ToolCallException('The text is empty.');
        }

        // Refused before anything of the post is changed
        $this->answerMadeForKids($found, $madeForKids);
        $found->setText($text);
        $this->holdSource($found, $source);
        $this->writeTargets($found);
        $this->entityManager->flush();

        return ['id' => $found->getId(), 'state' => $found->getState()];
    }

    // The kids' answer given to the post's YouTube video, refused on a post that has none
    private function answerMadeForKids(SocialPost $post, ?bool $madeForKids): void
    {
        if (null === $madeForKids) {
            return;
        }

        $targets = $post->getTargets()->filter(fn (SocialPostTarget $target): bool => $this->publisher->supportsMadeForKids($target->getNetwork()));
        if ($targets->isEmpty()) {
            throw new ToolCallException(sprintf('The post %d does not go to YouTube.', (int) $post->getId()));
        }
        foreach ($targets as $target) {
            $target->setMadeForKids($madeForKids);
        }
    }

    // A draft moved to another content of its source as its "Change the content" screen does: the one named among those still free or the one it holds read again, else one drawn again in its group - a post approved, written on its screen, read from a page or gone out refused, as is a content taken or none left
    /**
     * @param int     $post    id of the post
     * @param ?string $content content chosen, "<source type>:<id>" as c975l:social:contents lists it or its id alone, none to draw one
     *
     * @return array{id: ?int, source: string, title: string, state: string}
     */
    public function changeContent(int $post, ?string $content = null): array
    {
        $found = $this->found($post);
        if ('draft' !== $found->getState()) {
            throw new ToolCallException(sprintf('The post %d is no draft: its content changes on the back office.', $post));
        }
        if (null === $this->publisher->browsableSourceOf($found)) {
            throw new ToolCallException(sprintf('The content of the post %d may not change: written on its screen, read from a page, or gone out.', $post));
        }

        $id = trim((string) $content);
        $prefix = $found->getSourceType() . ':';
        $id = str_starts_with($id, $prefix) ? substr($id, \strlen($prefix)) : $id;
        $changed = '' === $id ? $this->publisher->redraw($found) : $this->publisher->changeContent($found, $id);
        if (!$changed) {
            throw new ToolCallException('' === $id ? sprintf('No other content is left for the post %d.', $post) : sprintf('The content "%s" is no free content of the post\'s source.', $content));
        }
        $this->entityManager->flush();

        return ['id' => $found->getId(), 'source' => $found->getSourceType() . ':' . $found->getSourceId(), 'title' => $found->getTitle(), 'state' => $found->getState()];
    }

    // The content a post is written from held by it, as an imported draft's "source" is: refused when it is no content of the site or a post to come already holds it, its link the one given else the content's, its picture the content's
    private function holdSource(SocialPost $post, ?string $source, ?string $url = null): void
    {
        $source = trim((string) $source);
        if ('' === $source) {
            return;
        }

        $content = $this->publisher->findContentOf($source);
        if (null === $content) {
            throw new ToolCallException(sprintf('The source "%s" is no content of this site, written "<source type>:<id>" (see c975l:social:contents).', $source));
        }
        $type = explode(':', $source, 2)[0];
        if ($post->getSourceType() === $type && $post->getSourceId() === $content->sourceId) {
            return;
        }
        if ($this->publisher->isHeldOutside($type, $content->sourceId, null)) {
            throw new ToolCallException(sprintf('The source "%s" is already held by a post to come.', $source));
        }

        $post->takeSource($type, $content);
        $post->setUrl('' === trim((string) $url) ? $content->url : $this->url($url));
    }

    // A post by its id
    private function found(int $id): SocialPost
    {
        $this->access->guard();
        $post = $this->postRepository->find($id);
        if (!$post instanceof SocialPost) {
            throw new ToolCallException(sprintf('No post %d.', $id));
        }

        return $post;
    }

    // The networks' texts written the way the post's screen writes them
    private function writeTargets(SocialPost $post): void
    {
        $this->publisher->rewriteTargets($post);
        $this->publisher->addTargets($post, $post->takeAddedNetworks());
    }

    // A post in a list, each network with its status
    /** @return array{id: ?int, title: string, planned: string, state: string, networks: array<string, string>} */
    private function summary(SocialPost $post): array
    {
        $networks = [];
        foreach ($post->getTargets() as $target) {
            $networks[$target->getNetwork()] = $target->getStatus()->value;
        }

        return [
            'id' => $post->getId(),
            'title' => $post->getTitle(),
            'planned' => $post->getPlannedAt()->format('Y-m-d H:i'),
            'state' => $post->getState(),
            'networks' => $networks,
        ];
    }

    // One network's version of a post
    /** @return array{network: string, status: string, text: string, comment: ?string, made_for_kids: ?bool, published: ?string, error: ?string} */
    private function target(SocialPostTarget $target): array
    {
        return [
            'network' => $target->getNetwork(),
            'status' => $target->getStatus()->value,
            'text' => $target->getText(),
            'comment' => $target->getComment(),
            'made_for_kids' => $target->getMadeForKids(),
            'published' => $target->getPublishedAt()?->format('Y-m-d H:i'),
            'error' => $target->getError(),
        ];
    }

    // The moment asked brought to the quarter of an hour, the next quarter of an hour without one - a moment gone, or one PHP would roll over, refused
    private function moment(?string $at): \DateTimeImmutable
    {
        $now = $this->clock->now();
        if ('' === trim((string) $at)) {
            return $this->planner->nextQuarter($now);
        }

        $parsed = $this->access->parse('Y-m-d H:i', $at);
        if (null === $parsed) {
            throw new ToolCallException(sprintf('"%s" is not a moment written YYYY-MM-DD HH:MM.', $at));
        }
        $moment = $this->planner->round($parsed);
        if ($moment <= $now) {
            throw new ToolCallException(sprintf('The moment %s is gone.', $moment->format('Y-m-d H:i')));
        }

        return $moment;
    }

    // An http(s) address a post may hold, empty when none is given
    private function url(?string $url): string
    {
        $url = trim((string) $url);
        if ('' !== $url && !PublicWeb::isAddress($url)) {
            throw new ToolCallException(sprintf('"%s" is not an http address.', $url));
        }

        return $url;
    }

    // The networks asked, each a connected one taking a post without a video
    /**
     * @param list<string> $networks
     *
     * @return list<string>
     */
    private function networks(array $networks): array
    {
        $connected = $this->publisher->getConnectedNetworkNames();
        $unknown = array_diff($networks, $connected);
        if ([] !== $unknown) {
            throw new ToolCallException(sprintf('Not connected: %s. Connected: %s.', implode(', ', $unknown), implode(', ', $connected)));
        }
        // A draft is written here without media, so a network taking videos alone could not send it while none is attached
        $videoOnly = array_diff($networks, $this->publisher->getNetworkNamesWithoutVideo());
        if ([] !== $videoOnly) {
            throw new ToolCallException(sprintf('Videos only: %s. A video is added from the back office.', implode(', ', $videoOnly)));
        }

        return array_values(array_unique($networks));
    }
}
