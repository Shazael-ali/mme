/**
 * JobForm.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, January 31, 2025 at 08:20 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/JobForm.vue"
import bootstrap from "../bootstrap/JobForm"

const app = createApp("jobform", AppComponent)
bootstrap(app)
app.mount()
