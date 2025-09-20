import { createRouter, createWebHistory } from "vue-router";

import { routes } from "./routes";

const router = createRouter({
	history: createWebHistory(),
	routes,
	scrollBehavior(to, _, savedPosition) {
		if (savedPosition) {
			return savedPosition;
		}

		if (to.hash) {
			return {
				el: to.hash,
			};
		}

		return { top: 0 };
	},
});

router.beforeEach(async (to, _from, next) => {
	// Инициализация теперь происходит автоматически в App.vue
	// и автосинхронизация работает каждые 2 секунды
	console.log('🧭 [ROUTER] Переход на страницу:', to.name);
	next();
});

export default router;
