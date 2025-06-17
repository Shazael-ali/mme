/**
 * Faq_v2.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, June 2, 2025 at 10:55 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Faq_v2.vue"
import bootstrap from "../bootstrap/Faq_v2"

const app = createApp("faq_v2", AppComponent)
bootstrap(app)
app.mount()
