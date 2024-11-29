/**
 * Settings.vue Startup File
 *
 * @project Aalico
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, November 28, 2024 at 08:15 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Settings.vue"
import bootstrap from "../bootstrap/Settings"

const app = createApp("settings", AppComponent)
bootstrap(app)
app.mount()
