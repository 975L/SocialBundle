<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Entity;

use c975L\SocialBundle\Repository\SocialHighlightRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

// A highlight of the site's year on its communication plan: a day, once or every year, with what to post about it - the plan flagging one left without a post (see SocialSlotPlan)
#[ORM\Entity(repositoryClass: SocialHighlightRepository::class)]
#[ORM\Table(name: 'social_highlight')]
class SocialHighlight implements \Stringable
{
    use InstructionsTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private string $title = '';

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $day = null;

    // Whether it comes back on the same date every year, its year then only its first one
    #[ORM\Column(options: ['default' => false])]
    private bool $yearly = false;

    public function __toString(): string
    {
        return $this->title;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = trim((string) $title);

        return $this;
    }

    public function getDay(): ?\DateTimeImmutable
    {
        return $this->day;
    }

    public function setDay(?\DateTimeImmutable $day): self
    {
        $this->day = $day?->setTime(0, 0);

        return $this;
    }

    public function isYearly(): bool
    {
        return $this->yearly;
    }

    public function setYearly(bool $yearly): self
    {
        $this->yearly = $yearly;

        return $this;
    }

    // The days it falls on from $start to $end included: its own day, or its date of each year from its first one, a 29 February kept to leap years
    /** @return list<\DateTimeImmutable> */
    public function daysBetween(\DateTimeImmutable $start, \DateTimeImmutable $end): array
    {
        if (null === $this->day) {
            return [];
        }
        $from = $start->setTime(0, 0);
        $to = $end->setTime(0, 0);
        if (!$this->yearly) {
            return $this->day >= $from && $this->day <= $to ? [$this->day] : [];
        }

        $days = [];
        $month = (int) $this->day->format('n');
        $date = (int) $this->day->format('j');
        for ($year = max((int) $from->format('Y'), (int) $this->day->format('Y')); $year <= (int) $to->format('Y'); ++$year) {
            $day = checkdate($month, $date, $year) ? $from->setDate($year, $month, $date) : null;
            if (null !== $day && $day >= $from && $day <= $to) {
                $days[] = $day;
            }
        }

        return $days;
    }
}
