/**
 * TopButton.vue Startup File
 *
 * @project Aalico
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, November 29, 2024 at 02:07 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/TopButton.vue"
import bootstrap from "../bootstrap/TopButton"

const app = createApp("topbutton", AppComponent)
bootstrap(app)
app.mount()
