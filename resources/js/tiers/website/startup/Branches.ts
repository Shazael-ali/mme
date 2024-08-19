/**
 * Branches.vue Startup File
 *
 * @project MME
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, August 15, 2024 at 10:03 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Branches.vue"
import bootstrap from "../bootstrap/Branches"

const app = createApp("branches", AppComponent)
bootstrap(app)
app.mount()
