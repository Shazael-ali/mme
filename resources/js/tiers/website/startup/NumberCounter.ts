/**
 * NumberCounter.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, February 4, 2025 at 12:47 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/NumberCounter.vue"
import bootstrap from "../bootstrap/NumberCounter"

const app = createApp("numbercounter", AppComponent)
bootstrap(app)
app.mount()
