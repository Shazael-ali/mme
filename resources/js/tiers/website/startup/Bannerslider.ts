/**
 * Bannerslider.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, August 14, 2024 at 02:52 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Bannerslider.vue"
import bootstrap from "../bootstrap/Bannerslider"

const app = createApp("bannerslider", AppComponent)
bootstrap(app)
app.mount()
