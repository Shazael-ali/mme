/**
 * Form.vue Startup File
 *
 * @project MME
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, December 2, 2024 at 08:43 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Form.vue"
import bootstrap from "../bootstrap/Form"

const app = createApp("form", AppComponent)
bootstrap(app)
app.mount()
