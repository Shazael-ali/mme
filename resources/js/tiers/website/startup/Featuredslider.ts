/**
 * Featuredslider.vue Startup File
 *
 * @project MME
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, December 9, 2024 at 10:40 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Featuredslider.vue"
import bootstrap from "../bootstrap/Featuredslider"

const app = createApp("featuredslider", AppComponent)
bootstrap(app)
app.mount()
