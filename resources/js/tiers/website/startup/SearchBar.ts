/**
 * SearchBar.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, October 25, 2024 at 10:02 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/SearchBar.vue"
import bootstrap from "../bootstrap/SearchBar"

const app = createApp("searchbar", AppComponent)
bootstrap(app)
app.mount()
