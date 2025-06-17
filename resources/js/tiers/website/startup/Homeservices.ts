/**
 * Homeservices.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, June 2, 2025 at 10:55 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Homeservices.vue"
import bootstrap from "../bootstrap/Homeservices"

const app = createApp("homeservices", AppComponent)
bootstrap(app)
app.mount()
