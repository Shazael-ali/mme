/**
 * AgentForm.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 12 August 2025 at 13:54 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/AgentForm.vue"
import bootstrap from "../bootstrap/AgentForm"

const app = createApp("agentform", AppComponent)
bootstrap(app)
app.mount()
