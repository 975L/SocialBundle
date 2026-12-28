<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Entity;

use c975L\SocialBundle\Enum\SocialPostStatus;
use c975L\SocialBundle\Repository\SocialPostRepository;
use c975L\SocialBundle\Validator\FreeMinute;
use c975L\UiBundle\Model\SocialContent;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

// One content posted, whatever the networks: what the scheduled run prepared, with one target per network it goes to (see SocialPostTarget). Its rows are what keeps a content from being offered again - whatever its targets became, a post prepared is a content taken. Title, url and image url are kept as they were when prepared: a post made from a page's Open Graph tags has no source to read them from again, and the list names each post by them
#[ORM\Entity(repositoryClass: SocialPostRepository::class)]
#[ORM\Table(name: 'social_post')]
#[ORM\Index(name: 'social_post_source', columns: ['source_type', 'source_id'])]
#[ORM\Index(name: 'social_post_created_at', columns: ['created_at'])]
#[ORM\Index(name: 'social_post_planned_at', columns: ['planned_at'])]
#[ORM\UniqueConstraint(name: 'social_post_series_import_key', columns: ['series_id', 'import_key'])]
#[FreeMinute]
class SocialPost implements \Stringable
{
    // The source type of a post prepared from a page's url rather than handed by a source
    public const string SOURCE_URL = 'url';

    // The source type of a post written on its screen, its own text being its content
    public const string SOURCE_MANUAL = 'manual';

    // How much of the text a post written on its screen is named by
    private const int TITLE_LENGTH = 80;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(max: 255)]
    private string $title;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    // A post written on its screen: the text every network's own is cut from, rephrased or translated with Donovan
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $text = null;

    // Whether the text changed since the post was read, its networks' texts then written from it again - never stored
    private bool $textChanged = false;

    // The networks ticked on the post's screen that it has no text for yet, written by SocialPublisher::addTargets() once the screen is saved - never stored
    /** @var list<string> */
    private array $addedNetworks = [];

    // The accounts of the reposts unticked, by network: ticked again, the network goes back to reposting rather than sending the text written for the calendar
    /** @var array<string, string>|null */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $droppedReposts = null;

    // The "made for kids" answers of the networks unticked, by network: ticked again, the video keeps the answer given rather than following the site's setting
    /** @var array<string, bool>|null */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $droppedMadeForKids = null;

    // The language it is written in ("fr", "en"), the content's when prepared from one - null for the site's default. Bluesky files the post under it
    #[ORM\Column(length: 8, nullable: true)]
    #[Assert\Length(max: 8)]
    private ?string $locale = null;

    // The series it was generated in, prolonged from its last post - none for a post prepared on its own, or once its series is deleted
    #[ORM\ManyToOne(targetEntity: SocialSeries::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?SocialSeries $series = null;

    // The key a JSON import gave the post, unique in its series: importing the file again updates the post rather than making it twice (see SocialDraftImporter)
    #[ORM\Column(length: 190, nullable: true)]
    #[Assert\Length(max: 190)]
    private ?string $importKey = null;

    // What that import wrote, hashed: a post imported again unchanged is left as it is, approval included
    #[ORM\Column(length: 64, nullable: true)]
    #[Assert\Length(max: 64)]
    private ?string $importHash = null;

    /** @var Collection<int, SocialMedia> */
    #[ORM\OneToMany(targetEntity: SocialMedia::class, mappedBy: 'post', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => \SortDirection::Ascending, 'id' => \SortDirection::Ascending])]
    private Collection $medias;

    /** @var Collection<int, SocialPostTarget> */
    #[ORM\OneToMany(targetEntity: SocialPostTarget::class, mappedBy: 'post', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['network' => \SortDirection::Ascending])]
    private Collection $targets;

    public function __construct(
        #[ORM\Column(length: 64)]
        #[Assert\Length(max: 64)]
        private string $sourceType,
        // The source's own id, or the sha1 of the url for a post prepared from one - an url does not fit an indexed column
        #[ORM\Column(length: 64)]
        #[Assert\Length(max: 64)]
        private string $sourceId,
        string $title,
        // What goes out to the networks, so absolute - no top-level domain demanded, a source's own address on a local site having none, on a screen where that field cannot be retouched
        #[ORM\Column(length: 2048)]
        #[Assert\Url(protocols: ['http', 'https'], requireTld: false)]
        #[Assert\Length(max: 2048)]
        private string $url,
        #[ORM\Column(length: 2048, nullable: true)]
        #[Assert\Length(max: 2048)]
        private ?string $imageUrl,
        // The moment the post goes out once approved, to the quarter of an hour (the planned run) - every post has one, a draft holding its place on the calendar
        #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
        private \DateTimeImmutable $plannedAt,
    ) {
        $this->title = mb_substr($title, 0, 255);
        $this->createdAt = new \DateTimeImmutable();
        $this->targets = new ArrayCollection();
        $this->medias = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->title;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSourceType(): string
    {
        return $this->sourceType;
    }

    public function getSourceId(): string
    {
        return $this->sourceId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    // A post written on its screen links where it says, or nowhere
    public function setUrl(?string $url): self
    {
        $this->url = trim((string) $url);

        return $this;
    }

    public function isManual(): bool
    {
        return self::SOURCE_MANUAL === $this->sourceType;
    }

    // Its networks' texts cut from its own text rather than written from its content: a post written on its screen, or one of a series given its text and a content's picture
    public function hasOwnText(): bool
    {
        return $this->isManual() || null !== $this->text;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    // A post written on its screen named by the first line of its text, cut, the list and the calendar reading it there - one taken from a content keeps that content's title
    public function setText(?string $text): self
    {
        $text = null === $text || '' === trim($text) ? null : trim($text);
        $this->textChanged = $this->textChanged || $text !== $this->text;
        $this->text = $text;

        $firstLine = trim(strtok((string) $text, "\n") ?: '');
        if ('' !== $firstLine && $this->isManual()) {
            $this->title = mb_strlen($firstLine) > self::TITLE_LENGTH ? mb_substr($firstLine, 0, self::TITLE_LENGTH - 1) . '…' : $firstLine;
        }

        return $this;
    }

    // Hands over once whether the text changed, to whoever writes the networks' texts from it
    public function takeTextChanged(): bool
    {
        $changed = $this->textChanged;
        $this->textChanged = false;

        return $changed;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getPlannedAt(): \DateTimeImmutable
    {
        return $this->plannedAt;
    }

    // A field emptied on the post's screen keeps the moment it had: a post is never left without one
    public function setPlannedAt(?\DateTimeImmutable $plannedAt): self
    {
        $this->plannedAt = $plannedAt ?? $this->plannedAt;

        return $this;
    }

    // Hands every target not out yet to the planned run, a failed one being tried again at the post's moment
    public function approve(): void
    {
        foreach ($this->targets as $target) {
            $target->approve();
        }
    }

    // Takes the post back to a draft, its approved targets waiting for a reading again at the same moment
    public function unapprove(): void
    {
        foreach ($this->targets as $target) {
            $target->unapprove();
        }
    }

    // Ties the post to a content of any source, its own text kept - what an imported draft says it was written from, the content then reserved as a series' draft holds its own. Refused once it went out anywhere
    public function takeSource(string $sourceType, SocialContent $content): bool
    {
        if ($this->hasGoneOut()) {
            return false;
        }

        $this->sourceType = $sourceType;

        return $this->changeContent($content);
    }

    // Unties the post from the content it held, back to a post written by hand whose title its text gives - what an imported draft no longer naming a source makes of it, the content freed as soon as it is saved. Refused once it went out anywhere
    public function dropSource(): bool
    {
        if ($this->hasGoneOut()) {
            return false;
        }

        $this->sourceType = self::SOURCE_MANUAL;
        $this->sourceId = bin2hex(random_bytes(8));
        $this->title = '';
        $this->imageUrl = null;
        $this->locale = null;

        return true;
    }

    // Lets go of the content's picture, the post going out with its own medias alone
    public function dropImageUrl(): self
    {
        $this->imageUrl = null;

        return $this;
    }

    // Ties the post to another content of its source, the one it held freed as soon as it is saved - refused once it went out anywhere, the networks showing the picture it went out with
    public function changeContent(SocialContent $content): bool
    {
        if ($this->hasGoneOut()) {
            return false;
        }

        $this->sourceId = $content->sourceId;
        $this->title = mb_substr($content->title, 0, 255);
        $this->url = $content->url;
        $this->imageUrl = $content->imageUrl;
        $this->locale = $content->locale;

        return true;
    }

    public function getLocale(): ?string
    {
        return $this->locale;
    }

    public function setLocale(?string $locale): self
    {
        $this->locale = '' === trim((string) $locale) ? null : trim((string) $locale);

        return $this;
    }

    public function getSeries(): ?SocialSeries
    {
        return $this->series;
    }

    public function setSeries(?SocialSeries $series): self
    {
        $this->series = $series;

        return $this;
    }

    public function getImportKey(): ?string
    {
        return $this->importKey;
    }

    public function getImportHash(): ?string
    {
        return $this->importHash;
    }

    // The key and the hash of what an import wrote, both null for a post written otherwise
    public function setImport(?string $key, ?string $hash): self
    {
        $this->importKey = $key;
        $this->importHash = null === $key ? null : $hash;

        return $this;
    }

    // What the calendar's colour says: gone out everywhere, refused somewhere, waiting for its moment, or for a reading
    public function getState(): string
    {
        return match (true) {
            $this->isPublished() => 'published',
            $this->targets->exists(static fn (int $key, SocialPostTarget $target): bool => SocialPostStatus::Failed === $target->getStatus()) => 'failed',
            $this->isApproved() => 'approved',
            default => 'draft',
        };
    }

    // Whether it went out on any of its networks
    public function hasGoneOut(): bool
    {
        return $this->targets->exists(static fn (int $key, SocialPostTarget $target): bool => null !== $target->getPublishedAt());
    }

    // Whether a target still waits for a reading or a retry - what "Approve" is offered on
    public function isApprovable(): bool
    {
        return $this->targets->exists(static fn (int $key, SocialPostTarget $target): bool => $target->isPending() && SocialPostStatus::Approved !== $target->getStatus());
    }

    // Whether it went out on every network it has, a post with none never having gone anywhere
    public function isPublished(): bool
    {
        return !$this->targets->isEmpty() && !$this->targets->exists(static fn (int $key, SocialPostTarget $target): bool => $target->isPending());
    }

    // Whether a target waits for its moment - what "Unapprove" is offered on
    public function isApproved(): bool
    {
        return $this->targets->exists(static fn (int $key, SocialPostTarget $target): bool => SocialPostStatus::Approved === $target->getStatus());
    }

    // The networks the post goes to, whatever their texts became - what the post's screen ticks
    /** @return list<string> */
    public function getNetworks(): array
    {
        return $this->targets->map(static fn (SocialPostTarget $target): string => $target->getNetwork())->getValues();
    }

    // The networks ticked on the post's screen: a text not out yet on a network unticked is dropped, one published stays as the record of what went out, and a network newly ticked waits for its text
    /** @param list<string>|null $networks */
    public function setNetworks(?array $networks): self
    {
        $networks ??= [];
        foreach ($this->targets->toArray() as $target) {
            if ($target->isPending() && !\in_array($target->getNetwork(), $networks, true)) {
                $this->keepDroppedRepost($target);
                $this->keepDroppedMadeForKids($target);
                $this->removeTarget($target);
            }
        }
        $this->addedNetworks = array_values(array_diff($networks, $this->getNetworks()));

        return $this;
    }

    private function keepDroppedRepost(SocialPostTarget $target): void
    {
        if (null !== $target->getRepost()) {
            $this->droppedReposts = [...$this->droppedReposts ?? [], $target->getNetwork() => $target->getRepost()];
        }
    }

    // Hands the account of the repost unticked on $network over once, to the target ticked in its place
    public function takeDroppedRepost(string $network): ?string
    {
        $dropped = $this->droppedReposts ?? [];
        $account = $dropped[$network] ?? null;
        unset($dropped[$network]);
        $this->droppedReposts = [] === $dropped ? null : $dropped;

        return $account;
    }

    private function keepDroppedMadeForKids(SocialPostTarget $target): void
    {
        if (null !== $target->getMadeForKids()) {
            $this->droppedMadeForKids = [...$this->droppedMadeForKids ?? [], $target->getNetwork() => $target->getMadeForKids()];
        }
    }

    // Hands the "made for kids" answer unticked with $network over once, to the target ticked in its place
    public function takeDroppedMadeForKids(string $network): ?bool
    {
        $dropped = $this->droppedMadeForKids ?? [];
        $madeForKids = $dropped[$network] ?? null;
        unset($dropped[$network]);
        $this->droppedMadeForKids = [] === $dropped ? null : $dropped;

        return $madeForKids;
    }

    // Hands the networks ticked with no text yet over once, to whoever writes their texts
    /** @return list<string> */
    public function takeAddedNetworks(): array
    {
        $networks = $this->addedNetworks;
        $this->addedNetworks = [];

        return $networks;
    }

    // The networks the post waits for its moment on
    /** @return list<string> */
    public function getApprovedNetworks(): array
    {
        return $this->targets->filter(static fn (SocialPostTarget $target): bool => SocialPostStatus::Approved === $target->getStatus())->map(static fn (SocialPostTarget $target): string => $target->getNetwork())->getValues();
    }

    /** @return Collection<int, SocialPostTarget> */
    public function getTargets(): Collection
    {
        return $this->targets;
    }

    // The account whose post every network reposts, none when one network at least sends its own text - such a post goes out with the reposted post's picture, never its own
    public function getRepostedAccount(): ?string
    {
        $accounts = array_unique($this->targets->map(static fn (SocialPostTarget $target): ?string => $target->getRepost())->getValues());

        return 1 === \count($accounts) ? $accounts[0] : null;
    }

    // The picture the post is shown with on the screens: its first own picture, the content's otherwise
    public function getThumbnailUrl(): ?string
    {
        foreach ($this->medias as $media) {
            if (!$media->isVideo() && null !== $media->getPublicPath()) {
                return $media->getPublicPath();
            }
        }

        return $this->imageUrl;
    }

    // Whether a video goes out with it, which no thumbnail shows
    public function hasVideo(): bool
    {
        return $this->medias->exists(static fn (int $key, SocialMedia $media): bool => $media->isVideo());
    }

    // The first video's public path, null when the post has none
    public function getVideoUrl(): ?string
    {
        return $this->medias->findFirst(static fn (int $key, SocialMedia $media): bool => $media->isVideo())?->getPublicPath();
    }

    /** @return Collection<int, SocialMedia> */
    public function getMedias(): Collection
    {
        return $this->medias;
    }

    // What goes out on $network, in its order: the medias kept for it when it has any, the ones for every network otherwise - as a network's own text replaces the post's
    /** @return list<SocialMedia> */
    public function getMediasFor(string $network): array
    {
        $own = array_values($this->medias->filter(static fn (SocialMedia $media): bool => $network === $media->getNetwork())->toArray());

        return [] !== $own ? $own : array_values($this->medias->filter(static fn (SocialMedia $media): bool => null === $media->getNetwork())->toArray());
    }

    public function addMedia(SocialMedia $media): self
    {
        if (!$this->medias->contains($media)) {
            $media->setPost($this);
            $this->medias->add($media);
        }

        return $this;
    }

    public function removeMedia(SocialMedia $media): self
    {
        $this->medias->removeElement($media);

        return $this;
    }

    // The medias put back in the order of their positions once these changed, the collection otherwise keeping the order it was loaded in
    public function sortMedias(): self
    {
        $medias = $this->medias->toArray();
        usort($medias, static fn (SocialMedia $a, SocialMedia $b): int => $a->getPosition() <=> $b->getPosition());
        foreach (array_combine($this->medias->getKeys(), $medias) as $key => $media) {
            $this->medias->set($key, $media);
        }

        return $this;
    }

    public function addTarget(SocialPostTarget $target): self
    {
        if (!$this->targets->contains($target)) {
            $this->targets->add($target);
        }

        return $this;
    }

    public function removeTarget(SocialPostTarget $target): self
    {
        $this->targets->removeElement($target);

        return $this;
    }
}
