/**
 * Bannersliderv2.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 12 August 2025 at 13:54 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Bannersliderv2.vue"
import bootstrap from "../bootstrap/Bannersliderv2"

const app = createApp("bannersliderv2", AppComponent)
bootstrap(app)
app.mount()
