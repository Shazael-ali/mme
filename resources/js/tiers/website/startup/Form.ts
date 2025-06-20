/**
 * Form.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, August 16, 2024 at 10:04 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Form.vue"
import bootstrap from "../bootstrap/Form"

const app = createApp("form", AppComponent)
bootstrap(app)
app.mount()
