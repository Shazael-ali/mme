/**
 * ImageSkeleton.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, February 10, 2025 at 02:52 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ImageSkeleton.vue"
import bootstrap from "../bootstrap/ImageSkeleton"

const app = createApp("imageskeleton", AppComponent)
bootstrap(app)
app.mount()
