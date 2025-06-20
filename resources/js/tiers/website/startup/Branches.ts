/**
 * Branches.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, October 18, 2024 at 08:42 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Branches.vue"
import bootstrap from "../bootstrap/Branches"

const app = createApp("branches", AppComponent)
bootstrap(app)
app.mount()
