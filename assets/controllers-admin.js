/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

import { startStimulusApp } from '@symfony/stimulus-bundle';
import './js/share-buttons-preview.js';
import './js/share-buttons-networks-sort.js';
import './js/social-link-network-toggle.js';
import './js/social-links-preview.js';
import SocialCalendarController from './js/social-calendar.js';
import SocialSeriesController from './js/social-series.js';

// Back-office scripts for EasyAdmin only, a separate module sharing one Stimulus app
globalThis.c975lStimulusApp ??= startStimulusApp();
const app = globalThis.c975lStimulusApp;

// Kebab-case on purpose: the identifier is what Stimulus derives data-social-calendar-* from
app.register('social-calendar', SocialCalendarController);
app.register('social-series', SocialSeriesController);
