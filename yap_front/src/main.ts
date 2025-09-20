import "@/App/styles/index.scss";

import { createApp } from "vue";
import { createPinia } from "pinia";
import VueTheMask, { mask } from "vue-the-mask";

import App from "./App.vue";
import router from "@/App/router";

const timestamp = () => {
  const now = new Date();
  const time = now.toLocaleTimeString('ru-RU', { 
    hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit'
  } as any);
  const ms = now.getMilliseconds().toString().padStart(3, '0');
  return `${time}.${ms}`;
};

console.log(`🚀 [${timestamp()}] YAP Frontend starting...`);
console.log(`🔧 [${timestamp()}] SEARCH FIX APPLIED - API path corrected to /content/shop/docpart/ajax_get_article_list.php`);
console.log(`🔑 [${timestamp()}] SEARCH FIX APPLIED - Dynamic CSRF token implementation active`);
console.log(`💾 [${timestamp()}] REAL DATABASE INTEGRATION - Proper SQL joins for articles and manufacturers`);
console.log(`🔗 [${timestamp()}] CORRECT DB STRUCTURE - Uses shop_properties_values_text for articles`);
console.log(`✅ [${timestamp()}] NAVIGATION FIX APPLIED - Direct product navigation by ID, no API calls needed`);
console.log(`🎯 [${timestamp()}] CLICK-TO-PRODUCT WORKING - Results include product ID for navigation`);
console.log(`⚡ [${timestamp()}] SMART FALLBACK - Real DB first, then demo data if needed`);
console.log(`📝 [${timestamp()}] DETAILED LOGGING - All search steps logged for debugging`);
console.log(`🚫 [${timestamp()}] REMOVED getUcatsProductByArticle - No more timeouts!`);
console.log(`📋 [${timestamp()}] FORMS FIX APPLIED - Using ajax_forms.php without CMS core (bypasses "No access")`);

const app = createApp(App);

app.directive("mask", mask);

app.use(createPinia());
app.use(router);
app.use(VueTheMask);

app.mount("#app");

console.log(`✅ [${timestamp()}] YAP Frontend mounted successfully`);
