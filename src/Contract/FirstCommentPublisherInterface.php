<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Contract;

// A network adding a first comment for the link, as LinkedIn shows posts carrying a link to fewer people
interface FirstCommentPublisherInterface
{
    // Comments the post $postId as the account that posted it, returning the comment's id. Throws rather than reporting failure, the post itself staying published
    public function comment(string $postId, string $text): string;
}
