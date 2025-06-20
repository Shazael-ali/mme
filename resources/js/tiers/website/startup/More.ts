/**
 * More.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, October 24, 2024 at 12:21 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/More.vue"
import bootstrap from "../bootstrap/More"

const app = createApp("more", AppComponent)
bootstrap(app)
app.mount()
