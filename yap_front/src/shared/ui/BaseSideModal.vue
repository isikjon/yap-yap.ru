<template>
	<Teleport to="body">
		<div>
			<Transition name="modal-fade" appear>
				<div
					v-if="modalStore.isSideModalOpen"
					class="fixed inset-0 bg-black/50 z-[1000]"
					@click="modalStore.closeSideModal"
				/>
			</Transition>

			<Transition name="modal-slide" appear>
				<div
					v-if="modalStore.isSideModalOpen"
					class="fixed inset-y-0 left-0 w-[80%] min-[950px]:w-[45%] bg-white shadow-lg z-[1001]"
					@click.stop
				>
					<div class="relative h-full overflow-y-auto">
						<Icon
							icon="CLOSE"
							class="absolute top-5 right-5 cursor-pointer"
							@click="modalStore.closeSideModal"
						/>
						<slot></slot>
					</div>
				</div>
			</Transition>
		</div>
	</Teleport>
</template>

<script setup lang="ts">
import { useModalStore } from "@/App/store";
import Icon from "./Icon.vue";
import { onMounted, onUnmounted } from "vue";

const modalStore = useModalStore();

const handleResize = () => {
	if (window.innerWidth < 550 && modalStore.isSideModalOpen) {
		modalStore.closeSideModal();
	}
};

onMounted(() => {
	window.addEventListener("resize", handleResize);
});

onUnmounted(() => {
	window.removeEventListener("resize", handleResize);
});
</script>

<style scoped>
.modal-fade-enter-active,
.modal-fade-leave-active {
	transition: opacity 0.3s ease;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
	opacity: 0;
}

.modal-slide-enter-active,
.modal-slide-leave-active {
	transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
	will-change: transform;
}

.modal-slide-enter-from,
.modal-slide-leave-to {
	transform: translateX(-100%);
}

.modal-slide-enter-to,
.modal-slide-leave-from {
	transform: translateX(0);
}
</style>
