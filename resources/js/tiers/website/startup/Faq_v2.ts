/**
 * Faq_v2.vue Startup File
 *
 * @project MME
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, December 2, 2024 at 08:52 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Faq_v2.vue"
import bootstrap from "../bootstrap/Faq_v2"

const app = createApp("faq_v2", AppComponent)
bootstrap(app)
app.mount()
