/**
 * faqForm.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, December 20, 2024 at 03:37 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/faqForm.vue"
import bootstrap from "../bootstrap/faqForm"

const app = createApp("faqform", AppComponent)
bootstrap(app)
app.mount()
