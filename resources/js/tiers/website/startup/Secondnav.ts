/**
 * Secondnav.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, August 14, 2024 at 12:02 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Secondnav.vue"
import bootstrap from "../bootstrap/Secondnav"

const app = createApp("secondnav", AppComponent)
bootstrap(app)
app.mount()
