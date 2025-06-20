/**
 * DataForm.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, January 31, 2025 at 02:51 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/DataForm.vue"
import bootstrap from "../bootstrap/DataForm"

const app = createApp("dataform", AppComponent)
bootstrap(app)
app.mount()
