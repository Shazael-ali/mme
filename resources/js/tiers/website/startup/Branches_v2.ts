/**
 * Branches_v2.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, October 7, 2024 at 08:51 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Branches_v2.vue"
import bootstrap from "../bootstrap/Branches_v2"

const app = createApp("branches_v2", AppComponent)
bootstrap(app)
app.mount()
