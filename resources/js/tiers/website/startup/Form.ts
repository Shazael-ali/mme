/**
 * Form.vue Startup File
 *
 * @project Aalico
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, November 28, 2024 at 04:27 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Form.vue"
import bootstrap from "../bootstrap/Form"

const app = createApp("form", AppComponent)
bootstrap(app)
app.mount()
