/**
 * Overlay.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, August 14, 2024 at 02:48 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Overlay.vue"
import bootstrap from "../bootstrap/Overlay"

const app = createApp("overlay", AppComponent)
bootstrap(app)
app.mount()
