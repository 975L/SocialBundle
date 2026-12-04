<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

// The instructions of a moment of the communication plan, a slot or a highlight: what goes out, where its content comes from and how it is made, read before the posts are written
trait InstructionsTrait
{
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 5000)]
    private ?string $instructions = null;

    public function getInstructions(): ?string
    {
        return $this->instructions;
    }

    // Trimmed, an empty text kept as none
    public function setInstructions(?string $instructions): self
    {
        $this->instructions = '' === trim((string) $instructions) ? null : trim((string) $instructions);

        return $this;
    }
}
