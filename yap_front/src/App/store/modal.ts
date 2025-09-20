import { defineStore } from "pinia";
import { ref } from "vue";

export const useModalStore = defineStore("modal", () => {
	const isSideModalOpen = ref(false);

	const openSideModal = () => {
		isSideModalOpen.value = true;
		document.body.style.height = "100dvh";
		document.body.style.overflowY = "hidden";
	};

	const closeSideModal = () => {
		isSideModalOpen.value = false;
		document.body.style.height = "auto";
		document.body.style.overflowY = "auto";
	};

	return {
		isSideModalOpen,
		openSideModal,
		closeSideModal,
	};
});
