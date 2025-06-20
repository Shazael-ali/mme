/**
 * HomeAbout.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, February 5, 2025 at 12:23 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/HomeAbout.vue"
import bootstrap from "../bootstrap/HomeAbout"

const app = createApp("homeabout", AppComponent)
bootstrap(app)
app.mount()
