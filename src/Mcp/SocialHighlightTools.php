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
use c975L\SocialBundle\Entity\SocialHighlight;
use c975L\SocialBundle\Repository\SocialHighlightRepository;
use Doctrine\ORM\EntityManagerInterface;
use Mcp\Server\Exception\ToolCallException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// The highlights of the communication plan on the site's MCP endpoint, as on its screen (see SocialSlotsController): read, written and taken off
class SocialHighlightTools
{
    use ValidatesToolEntityTrait;

    public function __construct(
        private readonly SocialHighlightRepository $highlightRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly ValidatorInterface $validator,
        private readonly SocialMcpAccess $access,
    ) {
    }

    // The tools of the highlights, under the social key of SocialMcpProvider
    /** @return iterable<McpTool> */
    public function getMcpTools(): iterable
    {
        yield new McpTool('social_highlights', 'Highlights of the plan', 'The highlights of the communication plan by date in the year: title, day, whether it comes back every year and what to post about it; social_plan flags those of the coming days left without a post.', $this->list(...));
        yield new McpTool('social_highlight_save', 'Write a highlight', 'Adds a highlight to the communication plan, or rewrites one given its id, every field as given.', $this->save(...), true);
        yield new McpTool('social_highlight_delete', 'Take a highlight off', 'Takes a highlight off the communication plan; the posts written for it stay where they are.', $this->delete(...), true, true);
    }

    // The highlights by date in the year
    /** @return list<array<string, mixed>> */
    public function list(): array
    {
        $this->access->guard();

        return array_map($this->summary(...), $this->highlightRepository->findOrdered());
    }

    // A highlight added, or the one given rewritten, refused as the screen's form would refuse it
    /**
     * @param string  $title        name of the highlight
     * @param string  $day          YYYY-MM-DD, its first year when it comes back every year
     * @param bool    $yearly       whether it comes back on the same date every year
     * @param ?string $instructions what to post about it, on which networks and from which content
     * @param ?int    $highlight    id of the highlight to rewrite, a new one when empty
     *
     * @return array<string, mixed>
     */
    public function save(string $title, string $day, bool $yearly = false, ?string $instructions = null, ?int $highlight = null): array
    {
        $this->access->guard();
        $date = $this->access->day($day);
        if (null === $date) {
            throw new ToolCallException('The day is written YYYY-MM-DD.');
        }
        $found = null === $highlight ? new SocialHighlight() : $this->found($highlight);
        $found->setTitle($title)->setDay($date)->setYearly($yearly)->setInstructions($instructions);
        $this->validate($found, null !== $highlight);
        $this->entityManager->persist($found);
        $this->entityManager->flush();

        return $this->summary($found);
    }

    // A highlight taken off the plan
    /**
     * @param int $highlight id of the highlight
     *
     * @return array{deleted: int}
     */
    public function delete(int $highlight): array
    {
        $this->access->guard();
        $this->entityManager->remove($this->found($highlight));
        $this->entityManager->flush();

        return ['deleted' => $highlight];
    }

    // A highlight by its id
    private function found(int $id): SocialHighlight
    {
        $highlight = $this->highlightRepository->find($id);
        if (!$highlight instanceof SocialHighlight) {
            throw new ToolCallException(sprintf('No highlight %d.', $id));
        }

        return $highlight;
    }

    // A highlight as the tools give it
    /** @return array<string, mixed> */
    private function summary(SocialHighlight $highlight): array
    {
        return [
            'id' => $highlight->getId(),
            'title' => $highlight->getTitle(),
            'day' => $highlight->getDay()?->format('Y-m-d'),
            'yearly' => $highlight->isYearly(),
            'instructions' => $highlight->getInstructions(),
        ];
    }
}
