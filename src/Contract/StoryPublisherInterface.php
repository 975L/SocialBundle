<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Contract;

use c975L\SocialBundle\Model\PostMedia;
use c975L\UiBundle\Model\SocialContent;

// A network also showing the media as a 24 h story, which via API takes no link, so its picture carries title and site
interface StoryPublisherInterface
{
    // Publishes $video as a story when the post has one, $content's image drawn as a story otherwise, returning the story's id. Throws rather than reporting failure, the post itself staying published
    public function story(SocialContent $content, ?PostMedia $video = null): string;
}
