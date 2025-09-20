<template>
	<div
		v-if="isShow"
		class="rounded-[15px] p-3 fixed z-[1000] bottom-0 md:bottom-10 left-1/2 -translate-x-1/2 bg-[url('/images/session_banner_bg.svg')] bg-cover bg-center w-full h-[334px] md:h-[240px] max-w-[898px]"
	>
		<div class="flex items-center justify-end">
			<button @click="close">
				<img src="/images/close_session_banner.svg" alt="close" />
			</button>
		</div>
		<div class="ml-[18px] mt-[38px]">
			<p class="text-white text-[22px] font-bold max-w-[444px] w-full">
				Пройди регистрацию добавь данные и смотри свои запчасти
			</p>
			<button
				type="button"
				class="w-full max-w-[243px] mt-[25px] text-sm whitespace-nowrap font-normal uppercase bg-blue py-4 p[13px] text-white rounded-[10px] border-none outline-none transition-opacity duration-200 cursor-pointehover:opacity-80"
				@click="handleClick"
			>
				зарегистрироваться
			</button>
		</div>
	</div>
</template>
<script setup lang="ts">
import { onMounted, ref } from "vue";
import { useRouter } from "vue-router";
import { useAuth } from "@/shared/composables";
import { useModalStore } from "@/App/store";

const modalStore = useModalStore();

const router = useRouter();

const { isTokenValid } = useAuth();

const isShow = ref(false);

const BANNER_KEY = "session_banner_hidden_at";
const BANNER_TIMEOUT_MS = 60 * 60 * 1000;

const close = () => {
	sessionStorage.setItem(BANNER_KEY, Date.now().toString());
	isShow.value = false;
};

const handleClick = () => {
	if (window.innerWidth < 550) {
		router.push("/auth");
	} else {
		modalStore.openSideModal();
	}
	isShow.value = false;
};

onMounted(() => {
	if (isTokenValid()) return;

	const hiddenAt = sessionStorage.getItem(BANNER_KEY);
	const now = Date.now();

	if (!hiddenAt || now - parseInt(hiddenAt) > BANNER_TIMEOUT_MS) {
		isShow.value = true;
	}
});
</script>
