/**
 * Bannersliderv2.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, September 26, 2024 at 03:26 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Bannersliderv2.vue"
import bootstrap from "../bootstrap/Bannersliderv2"

const app = createApp("bannersliderv2", AppComponent)
bootstrap(app)
app.mount()
