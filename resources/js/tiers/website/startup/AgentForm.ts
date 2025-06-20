/**
 * AgentForm.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, January 30, 2025 at 09:30 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/AgentForm.vue"
import bootstrap from "../bootstrap/AgentForm"

const app = createApp("agentform", AppComponent)
bootstrap(app)
app.mount()
