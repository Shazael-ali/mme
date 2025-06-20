/**
 * Lang.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, October 31, 2024 at 08:56 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Lang.vue"
import bootstrap from "../bootstrap/Lang"

const app = createApp("lang", AppComponent)
bootstrap(app)
app.mount()
