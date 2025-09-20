import { computed, onUnmounted, onMounted } from 'vue';
import { useFavoritesStore } from '@/App/store/favorites';
import { isUserAuthenticated } from '@/shared/utils/auth';
import { useGuestSession } from './useGuestSession';

export function useFavorites() {
  const favoritesStore = useFavoritesStore();
  const { ensureValidSession } = useGuestSession();

  const isAuthenticated = computed(() => isUserAuthenticated());
  const favoriteIds = computed(() => favoritesStore.favoriteIds);
  const favoriteProducts = computed(() => favoritesStore.favoriteProducts);
  const loading = computed(() => favoritesStore.loading);
  const error = computed(() => favoritesStore.error);
  const totalFavorites = computed(() => favoritesStore.totalFavorites);
  const lastUpdateTime = computed(() => favoritesStore.lastUpdateTime);
  const isAutoSyncActive = computed(() => favoritesStore.isAutoSyncActive);

  const isFavorite = (productId: number | string): boolean => {
    return favoritesStore.isFavorite(productId);
  };

  // Автоматическая инициализация избранного при создании composable
  const initFavorites = async (): Promise<void> => {
    await favoritesStore.initFavorites();
  };

  const loadFavoritesWithDetails = async (): Promise<void> => {
    await favoritesStore.loadFavorites(true);
  };
  
  const forceReload = async (): Promise<void> => {
    await favoritesStore.loadFavorites(false, false);
  };

  const toggleFavorite = async (productId: number | string): Promise<boolean> => {
    // Если нет полной авторизации, создаем гостевую сессию
    if (!isAuthenticated.value) {
      const guestSession = await ensureValidSession();
      if (!guestSession) {
        return false;
      }
    }
    return await favoritesStore.toggleFavorite(productId);
  };

  const addToFavorites = async (productId: number | string): Promise<boolean> => {
    // Если нет полной авторизации, создаем гостевую сессию
    if (!isAuthenticated.value) {
      const guestSession = await ensureValidSession();
      if (!guestSession) {
        return false;
      }
    }
    return await favoritesStore.addToFavorites(productId);
  };

  const removeFromFavorites = async (productId: number | string): Promise<boolean> => {
    // Если нет полной авторизации, создаем гостевую сессию
    if (!isAuthenticated.value) {
      const guestSession = await ensureValidSession();
      if (!guestSession) {
        return false;
      }
    }
    return await favoritesStore.removeFromFavorites(productId);
  };

  const clearError = (): void => {
    favoritesStore.clearError();
  };

  const clearFavorites = (): void => {
    favoritesStore.clearFavorites();
  };

  const refreshFavorites = async (): Promise<void> => {
    await favoritesStore.loadFavorites();
  };
  
  const startAutoSync = (): void => {
    favoritesStore.startAutoSync();
  };
  
  const stopAutoSync = (): void => {
    favoritesStore.stopAutoSync();
  };

  // Функции для работы с кешем UCats товаров
  const ucatsProductsCache = computed(() => favoritesStore.ucatsProductsCache);
  const cacheUcatsProduct = (productId: string, productData: any) => {
    favoritesStore.cacheUcatsProduct(productId, productData);
  };
  
  // Автоматический запуск/остановка автосинхронизации
  onMounted(() => {
    if (!isAutoSyncActive.value) {
      startAutoSync();
    }
  });
  
  onUnmounted(() => {
    stopAutoSync();
  });

  return {
    isAuthenticated,
    favoriteIds,
    favoriteProducts,
    loading,
    error,
    totalFavorites,
    lastUpdateTime,
    isAutoSyncActive,

    isFavorite,
    initFavorites,
    loadFavoritesWithDetails,
    forceReload,
    toggleFavorite,
    addToFavorites,
    removeFromFavorites,
    clearError,
    clearFavorites,
    refreshFavorites,
    startAutoSync,
    stopAutoSync,
    ucatsProductsCache,
    cacheUcatsProduct,
  };
} 