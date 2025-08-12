/**
 * NumberCounter.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 12 August 2025 at 13:54 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/NumberCounter.vue"
import bootstrap from "../bootstrap/NumberCounter"

const app = createApp("numbercounter", AppComponent)
bootstrap(app)
app.mount()
