/**
 * faqForm.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 12 August 2025 at 13:54 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/faqForm.vue"
import bootstrap from "../bootstrap/faqForm"

const app = createApp("faqform", AppComponent)
bootstrap(app)
app.mount()
