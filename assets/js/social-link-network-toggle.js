/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

// Shows customLabel/customIcon when "network" is empty, including entries added later
document.addEventListener('change', event => {
    if (!event.target.matches('[data-social-link-network-select]')) return;

    const wrapper = event.target.closest('.accordion-body')?.querySelector('[data-social-link-network-custom]');
    if (!wrapper) return;

    wrapper.hidden = event.target.value !== '';
});
