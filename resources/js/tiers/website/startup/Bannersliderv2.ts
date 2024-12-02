/**
 * Bannersliderv2.vue Startup File
 *
 * @project MME
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, December 2, 2024 at 08:52 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Bannersliderv2.vue"
import bootstrap from "../bootstrap/Bannersliderv2"

const app = createApp("bannersliderv2", AppComponent)
bootstrap(app)
app.mount()
