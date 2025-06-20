/**
 * Ourapp.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, December 19, 2024 at 10:55 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Ourapp.vue"
import bootstrap from "../bootstrap/Ourapp"

const app = createApp("ourapp", AppComponent)
bootstrap(app)
app.mount()
