<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Contract;

// A Page network that reshares the post on the connecting member's profile to reach their network too
interface ProfileResharePublisherInterface
{
    // Whether the posts go out as a Page, a profile having nothing to share again on itself
    public function canReshare(): bool;

    // Shares the post $postId again on the member's profile with $text above it, returning the reshare's id. Throws rather than reporting failure, the post itself staying published
    public function reshare(string $postId, string $text): string;
}
