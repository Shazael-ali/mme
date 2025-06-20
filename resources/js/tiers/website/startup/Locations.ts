/**
 * Locations.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, August 15, 2024 at 08:19 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Locations.vue"
import bootstrap from "../bootstrap/Locations"

const app = createApp("locations", AppComponent)
bootstrap(app)
app.mount()
