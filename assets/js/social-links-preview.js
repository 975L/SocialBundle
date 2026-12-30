/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

// Syncs the links preview's style and label toggle without rebuilding entries, on load too
const ICON_STYLES = ['minimal', 'colored', 'outline', 'text'];

function syncPreview() {
    const list = document.querySelector('[data-social-links-preview-list]');
    if (!list) return;

    const styleSelect = document.querySelector('[data-social-links-icon-style-select]');
    if (styleSelect) {
        ICON_STYLES.forEach(style => { list.classList.remove(`social-links--${style}`); });
        list.classList.add(`social-links--${styleSelect.value}`);
    }

    // "text" hides icons by CSS, so the label is forced on like the real render
    const textOnly = styleSelect !== null && styleSelect.value === 'text';
    const displayLabelCheckbox = document.querySelector('[data-social-links-display-label-checkbox]');
    if (displayLabelCheckbox) {
        list.querySelectorAll('.social-link-label').forEach(label => {
            label.hidden = !textOnly && !displayLabelCheckbox.checked;
        });
    }
}

document.addEventListener('DOMContentLoaded', syncPreview);

document.addEventListener('change', event => {
    if (event.target.matches('[data-social-links-icon-style-select]')
        || event.target.matches('[data-social-links-display-label-checkbox]')) {
        syncPreview();
    }
});

// Reorders saved preview entries by dragged row index, new rows skipped and Google listing last
function reorderPreview(field) {
    const list = document.querySelector('[data-social-links-preview-list]');
    if (!list) return;

    const entries = [...list.querySelectorAll('[data-social-link-index]')];
    const listing = list.querySelector('[data-social-link-listing]');
    const ordered = [...field.querySelectorAll('[name$="[position]"]')]
        .map(input => input.name.match(/\[links\]\[(\d+)\]\[position\]$/)?.[1])
        .map(index => entries.find(entry => entry.dataset.socialLinkIndex === index))
        .filter(Boolean);

    [...ordered, ...entries.filter(entry => !ordered.includes(entry))].forEach(entry => { list.insertBefore(entry, listing); });
}

// Fired by UiBundle's ea-sortable.js once the positions are rewritten, on a drop as on an added row
document.addEventListener('ui.collection.reordered', event => {
    if (event.target.querySelector('[data-social-link-network-select]')) reorderPreview(event.target);
});
