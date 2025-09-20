<template>
	<RouterView />
	<AuthModal />
</template>

<script setup lang="ts">
import AuthModal from '@/features/auth/ui/AuthModal.vue';
import { onMounted, onUnmounted } from 'vue';
import { useGuestSession, useAuth, useFavorites } from '@/shared/composables';
import { useCartStore } from '@/App/store/cart';

const { ensureValidSession, hasValidSession } = useGuestSession();
const { initFromStorage } = useAuth();
const { initFavorites } = useFavorites();
const cartStore = useCartStore();

onMounted(async () => {
	initFromStorage();
	
	if (!hasValidSession.value) {
		await ensureValidSession();
	}
	
	await initFavorites();
	cartStore.startAutoRefresh();
});

onUnmounted(() => {
	cartStore.stopAutoRefresh();
});
</script>
