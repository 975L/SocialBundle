<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Scheduler;

use c975L\ConfigBundle\Scheduler\MaintenanceTask;
use c975L\ConfigBundle\Scheduler\MaintenanceTaskProviderInterface;

// Declares the scheduled command here, not by hand in each site's MaintenanceSchedule
class SocialMaintenanceTaskProvider implements MaintenanceTaskProviderInterface
{
    public function getMaintenanceTasks(): array
    {
        return [
            // Nightly review sync, declared whatever the config, unconfigured sites being skipped by the command
            new MaintenanceTask('# #(2-5) * * *', 'c975l:social:reviews:sync'),
            // The approved posts whose moment has come, sent to the quarter of an hour - the calendar's grid being that fine
            new MaintenanceTask('*/15 * * * *', 'c975l:social:publish'),
            // The medias of the posts gone out, nightly, once their retention has passed - the command reads it, so changing it needs no new schedule
            new MaintenanceTask('# #(2-5) * * *', 'c975l:social:media:purge'),
            // The series coming to their end announced by email, nightly - the command reads the delay, so changing it needs no new schedule
            new MaintenanceTask('# #(2-5) * * *', 'c975l:social:series:ending'),
            // The reminder to connect LinkedIn again, nightly - one email 14 days before its token ends, one 3 days before
            new MaintenanceTask('# #(2-5) * * *', 'c975l:social:linkedin:reminder'),
            // The reminder to connect Bluesky again, nightly - one email once its permissions are out of date
            new MaintenanceTask('# #(2-5) * * *', 'c975l:social:bluesky:reminder'),
            // The Pinterest tokens renewed, nightly - a no-op until the access token is a week from its end, the refresh token living 60 days
            new MaintenanceTask('# #(2-5) * * *', 'c975l:social:pinterest:refresh'),
            // The TikTok tokens renewed, nightly - the access token lasting 2 hours, the refresh token 180 days
            new MaintenanceTask('# #(2-5) * * *', 'c975l:social:tiktok:refresh'),
            // The LinkedIn token of a Page app renewed, nightly - a no-op until it is three weeks from its end, the refresh token living a year
            new MaintenanceTask('# #(2-5) * * *', 'c975l:social:linkedin:refresh'),
            // The token of an Instagram connected with no Facebook Page renewed, nightly - a no-op until it is a month from its end, the token living 60 days
            new MaintenanceTask('# #(2-5) * * *', 'c975l:social:instagram:refresh'),
            // The new comments told by email, every three hours - the command reads the delay and does nothing at 0, so turning it on needs no new schedule
            new MaintenanceTask('# */3 * * *', 'c975l:social:comments:check'),
            // The posts due within a day still in draft told by email, each morning, while there is time to read them
            new MaintenanceTask('# 7 * * *', 'c975l:social:drafts:reminder'),
        ];
    }
}
