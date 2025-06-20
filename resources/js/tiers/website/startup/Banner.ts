/**
 * Banner.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, September 27, 2024 at 11:03 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Banner.vue"
import bootstrap from "../bootstrap/Banner"

const app = createApp("banner", AppComponent)
bootstrap(app)
app.mount()
