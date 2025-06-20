/**
 * Faq.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, August 14, 2024 at 03:35 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Faq.vue"
import bootstrap from "../bootstrap/Faq"

const app = createApp("faq", AppComponent)
bootstrap(app)
app.mount()
