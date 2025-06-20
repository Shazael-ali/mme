/**
 * ApplyButton.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, January 30, 2025 at 04:36 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ApplyButton.vue"
import bootstrap from "../bootstrap/ApplyButton"

const app = createApp("applybutton", AppComponent)
bootstrap(app)
app.mount()
