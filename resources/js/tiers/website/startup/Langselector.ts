/**
 * Langselector.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 12 August 2025 at 13:54 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Langselector.vue"
import bootstrap from "../bootstrap/Langselector"

const app = createApp("langselector", AppComponent)
bootstrap(app)
app.mount()
