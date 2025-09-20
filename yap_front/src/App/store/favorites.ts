import { defineStore } from "pinia";
import { ref, computed } from "vue";
import { addBookmark, removeBookmark, getBookmarks } from "@/shared/api/favorites";
import { getSessionToken } from "@/shared/utils/auth";
import { useGuestSession } from "@/shared/composables/useGuestSession";
import type { FavoriteProduct } from "@/shared/types/favorites";
import type { IUcatsProductDetailed } from "@/shared/types/product";

export const useFavoritesStore = defineStore("favorites", () => {
  const favoriteIds = ref<(number | string)[]>([]);
  const favoriteProducts = ref<FavoriteProduct[]>([]);
  const loading = ref(false);
  const error = ref<string | null>(null);
  const lastUpdateTime = ref<number>(0);
  const isAutoSyncActive = ref(false);
  
  // Кеш UCats товаров для мгновенного отображения
  const ucatsProductsCache = ref<Record<string, IUcatsProductDetailed>>({});
  
  // Автоматическое обновление каждые 5 миллисекунд
  let autoSyncInterval: number | null = null;
  const AUTO_SYNC_INTERVAL = 2000; // 2 секунды
  
  const totalFavorites = computed(() => favoriteIds.value.length);
  
  // Функция для получения токена (сначала полный, потом гостевой)
  const getAvailableToken = async (): Promise<string | null> => {
    // Сначала пробуем получить токен полной авторизации
    const fullAuthToken = getSessionToken();
    if (fullAuthToken) {
      return fullAuthToken;
    }
    
    // Если нет полной авторизации, пробуем гостевую сессию
    const { getSessionToken: getGuestToken } = useGuestSession();
    const guestToken = getGuestToken();
    if (guestToken) {
      return guestToken;
    }
    
    return null;
  };

  const isFavorite = (productId: number | string): boolean => {
    return favoriteIds.value.includes(productId);
  };

  const clearError = () => {
    error.value = null;
  };

  const setFavoriteIds = (ids: (number | string)[]) => {
    favoriteIds.value = ids;
    lastUpdateTime.value = Date.now();
  };

  // Функция для принудительной загрузки избранного без кеширования
  const loadFavorites = async (withDetails = false, silent = false) => {
    const sessionToken = await getAvailableToken();
    if (!sessionToken) {
      return;
    }

    if (!silent) {
      loading.value = true;
    }
    clearError();

    try {
      const response = await getBookmarks(sessionToken, withDetails);

      if (response.success) {
        setFavoriteIds(response.bookmarks || [] as (number | string)[]);
        
        if (withDetails && response.products_details) {
          favoriteProducts.value = response.products_details;
        }
      } else {
        error.value = response.error || 'Ошибка при загрузке избранного';
      }
    } catch (err) {
      error.value = 'Произошла ошибка при загрузке избранного';
    } finally {
      if (!silent) {
        loading.value = false;
      }
    }
  };

  const addToFavorites = async (productId: number | string): Promise<boolean> => {
    const sessionToken = await getAvailableToken();
    if (!sessionToken) {
      return false;
    }

    clearError();

    try {
      const response = await addBookmark(sessionToken, productId);

      if (response.success) {
        if (response.bookmarks !== undefined) {
          setFavoriteIds(response.bookmarks as (number | string)[]);
        } else {
          // Если API не вернул обновленный список, добавляем локально
          if (!favoriteIds.value.includes(productId)) {
            const newIds = [...favoriteIds.value, productId];
            setFavoriteIds(newIds);
          }
        }
        
        // Сразу после успешного добавления перезагружаем данные
        setTimeout(() => loadFavorites(false, true), 100);
        
        return true;
      } else {
        error.value = response.error || 'Ошибка при добавлении в избранное';
        return false;
      }
    } catch (err) {
      error.value = 'Ошибка при добавлении в избранное';
      return false;
    }
  };

  const removeFromFavorites = async (productId: number | string): Promise<boolean> => {
    const sessionToken = await getAvailableToken();
    if (!sessionToken) {
      return false;
    }

    clearError();

    try {
      const response = await removeBookmark(sessionToken, productId);

      if (response.success) {
        if (response.bookmarks !== undefined) {
          setFavoriteIds(response.bookmarks as (number | string)[]);
        } else {
          // Если API не вернул обновленный список, удаляем локально
          const newIds = favoriteIds.value.filter(id => id !== productId);
          setFavoriteIds(newIds);
        }
        
        // Удаляем из детальной информации
        favoriteProducts.value = favoriteProducts.value.filter(
          product => product.id !== productId
        );
        
        // Сразу после успешного удаления перезагружаем данные
        setTimeout(() => loadFavorites(false, true), 100);
        
        return true;
      } else {
        error.value = response.error || 'Ошибка при удалении из избранного';
        return false;
      }
    } catch (err) {
      error.value = 'Ошибка при удалении из избранного';
      return false;
    }
  };

  const toggleFavorite = async (productId: number | string): Promise<boolean> => {
    if (isFavorite(productId)) {
      return await removeFromFavorites(productId);
    } else {
      return await addToFavorites(productId);
    }
  };

  const clearFavorites = () => {
    favoriteIds.value = [];
    favoriteProducts.value = [];
    clearError();
    lastUpdateTime.value = Date.now();
  };
  
  // Автоматическая синхронизация избранного
  const startAutoSync = () => {
    if (isAutoSyncActive.value) {
      return;
    }
    
    isAutoSyncActive.value = true;
    
    autoSyncInterval = setInterval(async () => {
      try {
        await loadFavorites(false, true); // silent режим - без лоадеров
      } catch (err) {
        // Ошибка автосинхронизации игнорируется
      }
    }, AUTO_SYNC_INTERVAL);
  };
  
  const stopAutoSync = () => {
    if (autoSyncInterval) {
      clearInterval(autoSyncInterval);
      autoSyncInterval = null;
      isAutoSyncActive.value = false;
    }
  };
  
  // Инициализация избранного с запуском автосинхронизации
  const initFavorites = async () => {
    await loadFavorites();
    startAutoSync();
  };

  // Методы для работы с кешем UCats товаров
  const cacheUcatsProduct = (productId: string, productData: IUcatsProductDetailed) => {
    ucatsProductsCache.value[productId] = productData;
  };
  
  const getCachedUcatsProduct = (productId: string): IUcatsProductDetailed | undefined => {
    return ucatsProductsCache.value[productId];
  };
  
  const clearUcatsCache = () => {
    ucatsProductsCache.value = {};
  };

  return {
    favoriteIds,
    favoriteProducts,
    loading,
    error,
    totalFavorites,
    lastUpdateTime,
    isAutoSyncActive,
    ucatsProductsCache,
    isFavorite,
    clearError,
    loadFavorites,
    addToFavorites,
    removeFromFavorites,
    toggleFavorite,
    clearFavorites,
    startAutoSync,
    stopAutoSync,
    initFavorites,
    cacheUcatsProduct,
    getCachedUcatsProduct,
    clearUcatsCache,
  };
}); 