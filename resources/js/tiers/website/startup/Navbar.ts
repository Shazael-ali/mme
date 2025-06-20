/**
 * Navbar.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, August 8, 2024 at 12:38 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Navbar.vue"
import bootstrap from "../bootstrap/Navbar"

const app = createApp("navbar", AppComponent)
bootstrap(app)
app.mount()
