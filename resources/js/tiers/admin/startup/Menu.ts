/**
 * Menu.vue Startup File
 *
 * @project MME
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, December 2, 2024 at 08:43 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Menu.vue"
import bootstrap from "../bootstrap/Menu"

const app = createApp("menu", AppComponent)
bootstrap(app)
app.mount()
