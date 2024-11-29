/**
 * Featuredslider.vue Startup File
 *
 * @project Aalico
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, November 28, 2024 at 11:31 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Featuredslider.vue"
import bootstrap from "../bootstrap/Featuredslider"

const app = createApp("featuredslider", AppComponent)
bootstrap(app)
app.mount()
