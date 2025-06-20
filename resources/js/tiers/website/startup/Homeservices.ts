/**
 * Homeservices.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, August 14, 2024 at 03:51 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Homeservices.vue"
import bootstrap from "../bootstrap/Homeservices"

const app = createApp("homeservices", AppComponent)
bootstrap(app)
app.mount()
