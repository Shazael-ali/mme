/**
 * HomeAbout.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 12 August 2025 at 13:54 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/HomeAbout.vue"
import bootstrap from "../bootstrap/HomeAbout"

const app = createApp("homeabout", AppComponent)
bootstrap(app)
app.mount()
