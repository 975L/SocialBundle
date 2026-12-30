/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

import { Controller } from "@hotwired/stimulus";

// Shows series form fields only for their pace or mode, hidden ones still being sent
export default class extends Controller {
    connect() {
        this.toggle();
    }

    toggle() {
        const data = new FormData(this.element);
        for (const element of this.element.querySelectorAll("[data-social-series-when]")) {
            const [field, values] = element.dataset.socialSeriesWhen.split(":");
            element.hidden = !values.split(",").includes(String(data.get(`${this.element.name}[${field}]`)));
        }
    }
}
