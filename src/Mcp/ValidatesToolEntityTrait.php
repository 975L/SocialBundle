<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Mcp;

use Mcp\Server\Exception\ToolCallException;

// The check of a row a tool writes, as the screen's form would check it, for the tools holding a validator and the entity manager (SocialSlotTools, SocialHighlightTools)
trait ValidatesToolEntityTrait
{
    // The row checked by the constraints of its entity, every violation named, a refused rewrite taken back off the managed row
    private function validate(object $entity, bool $managed): void
    {
        $violations = $this->validator->validate($entity);
        if (0 === \count($violations)) {
            return;
        }
        if ($managed) {
            $this->entityManager->refresh($entity);
        }
        $messages = [];
        foreach ($violations as $violation) {
            $messages[] = $violation->getPropertyPath() . ': ' . $violation->getMessage();
        }

        throw new ToolCallException(implode(' ', $messages));
    }
}
