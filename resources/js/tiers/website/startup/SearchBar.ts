/**
 * SearchBar.vue Startup File
 *
 * @project MME
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, December 2, 2024 at 08:52 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/SearchBar.vue"
import bootstrap from "../bootstrap/SearchBar"

const app = createApp("searchbar", AppComponent)
bootstrap(app)
app.mount()
