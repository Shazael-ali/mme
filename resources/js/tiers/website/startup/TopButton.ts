/**
 * TopButton.vue Startup File
 *
 * @project MME
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, December 9, 2024 at 10:40 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/TopButton.vue"
import bootstrap from "../bootstrap/TopButton"

const app = createApp("topbutton", AppComponent)
bootstrap(app)
app.mount()
