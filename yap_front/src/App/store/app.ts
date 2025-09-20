import { defineStore } from "pinia";
import { computed } from "vue";
import { useWindowSize } from "@vueuse/core";

export const useAppStore = defineStore("app", () => {
	const { width, height } = useWindowSize();

	const isDesktop = computed(() => width.value >= 1920);
	const isLg = computed(() => width.value >= 1366);
	const isMd = computed(() => width.value >= 768);
	const isMobile = computed(() => width.value < 768);
	const view = 2;

	return {
		isDesktop,
		isLg,
		isMd,
		isMobile,
		width,
		height,
		view
	};
});
