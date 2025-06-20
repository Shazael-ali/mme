/**
 * TextAnimation.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, February 5, 2025 at 12:21 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/TextAnimation.vue"
import bootstrap from "../bootstrap/TextAnimation"

const app = createApp("textanimation", AppComponent)
bootstrap(app)
app.mount()
