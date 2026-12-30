<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Contract;

// Separate from ReviewsSourceInterface so read-only sources need no stub and the reply field is hidden
interface ReviewsReplySourceInterface extends ReviewsSourceInterface
{
    // Publishes the owner's answer on the platform; an empty reply removes it, the site never keeping an answer its author withdrew
    public function reply(string $externalId, ?string $comment): void;
}
