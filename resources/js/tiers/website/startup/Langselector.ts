/**
 * Langselector.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, June 2, 2025 at 10:55 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Langselector.vue"
import bootstrap from "../bootstrap/Langselector"

const app = createApp("langselector", AppComponent)
bootstrap(app)
app.mount()
