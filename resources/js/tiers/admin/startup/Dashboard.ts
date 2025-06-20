/**
 * Dashboard.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, August 8, 2024 at 08:43 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Dashboard.vue"
import bootstrap from "../bootstrap/Dashboard"

const app = createApp("dashboard", AppComponent)
bootstrap(app)
app.mount()
