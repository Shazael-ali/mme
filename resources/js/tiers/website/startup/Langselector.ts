/**
 * Langselector.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, August 14, 2024 at 12:08 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Langselector.vue"
import bootstrap from "../bootstrap/Langselector"

const app = createApp("langselector", AppComponent)
bootstrap(app)
app.mount()
