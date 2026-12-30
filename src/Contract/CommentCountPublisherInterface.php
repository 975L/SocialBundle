<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Contract;

use c975L\SocialBundle\Model\CommentCount;
use c975L\SocialBundle\Model\PostComment;

// A network giving comment counts and latest comments for the new comments alert, beside NetworkPublisherInterface
interface CommentCountPublisherInterface
{
    // The comments of the post $externalId and its public address. Throws rather than reporting failure, the post being read again at the next check
    public function commentCount(string $externalId): CommentCount;

    // The $limit newest comments of $externalId with addresses, $postUrl from commentCount(), throwing on refusal
    /** @return list<PostComment> */
    public function latestComments(string $externalId, int $limit, ?string $postUrl = null): array;
}
