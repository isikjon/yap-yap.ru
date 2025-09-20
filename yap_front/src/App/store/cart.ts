import { defineStore } from 'pinia';
import { ref } from 'vue';
import { addToCart as addToCartAPI, getCartInfo, removeCartItem as removeCartItemAPI } from '@/shared/api';
import type { IAddToCartRequest, IAddToCartProduct, IProductDetailed, IUcatsProductDetailed, ICartItem } from '@/shared/types';

export const useCartStore = defineStore('cart', () => {
  const loading = ref(false);
  const error = ref<string | null>(null);
  const cartTotalItems = ref(0);
  const cartItems = ref<ICartItem[]>([]);
  
  // СУПЕРБЫСТРОЕ обновление корзины каждые 50ms!
  let autoRefreshInterval: number | null = null;
  let lastFetchTime = 0;
  let fetchPromise: Promise<void> | null = null;
  const CACHE_DURATION = 1000; // Кеш 1 секунда для стабильности
  const AUTO_REFRESH_INTERVAL = 1000; // 1 секунда автообновление
  
  // Инициализация корзины

  const fetchCartInfo = async (silent = false) => {
    const now = Date.now();
    
    // Минимальный кеш для избежания спама
    if (fetchPromise && (now - lastFetchTime) < CACHE_DURATION) {
      return fetchPromise;
    }
    
    // Создаем новый запрос
    fetchPromise = (async () => {
      if (!silent) {
        loading.value = true;
      }
      error.value = null;
      lastFetchTime = now;
      
      try {
        const sessionToken = localStorage.getItem('auth_token') || '';
        const response = await getCartInfo(sessionToken);
                 if (response.success) {
           cartTotalItems.value = response.cart_total_items;
           cartItems.value = response.items;
         } else {
          if (!silent) {
            error.value = 'Ошибка при получении корзины';
          }
        }
      } catch (err: any) {
        if (!silent) {
          error.value = err.message || 'Ошибка при получении корзины';
        }
      } finally {
        if (!silent) {
          loading.value = false;
        }
      }
    })();
    
    return fetchPromise;
  };

  // СУПЕРБЫСТРОЕ автообновление корзины каждые 50ms
  const startAutoRefresh = () => {
    if (autoRefreshInterval) {
      clearInterval(autoRefreshInterval);
    }
    
    // Запуск автообновления корзины
    
    autoRefreshInterval = window.setInterval(async () => {
      await fetchCartInfo(true); // silent = true чтобы не показывать лоадер
    }, AUTO_REFRESH_INTERVAL);
  };

  const stopAutoRefresh = () => {
    if (autoRefreshInterval) {
      // Остановка автообновления корзины
      clearInterval(autoRefreshInterval);
      autoRefreshInterval = null;
    }
  };

  const addProductToCart = async (product: IProductDetailed | IUcatsProductDetailed, quantity = 1, updateMode: 'add' | 'replace' = 'add') => {
    loading.value = true;
    error.value = null;
    try {
      let cartProduct: IAddToCartProduct;
      if ('source' in product && product.source === 'ucats') {
        cartProduct = {
          product_type: 'ucats',
          article: product.article,
          manufacturer: product.manufacturer,
          name: product.name,
          count_need: quantity,
          update_if_exists: true,
          update_mode: updateMode
        };
      } else {
        cartProduct = {
          product_type: 'catalog',
          product_id: typeof product.id === 'string' ? parseInt(product.id) : product.id,
          count_need: quantity,
          update_if_exists: true,
          update_mode: updateMode
        };
      }
      const sessionToken = localStorage.getItem('auth_token') || '';
      const request: IAddToCartRequest = {
        product: cartProduct,
        session_token: sessionToken
      };
      // Мгновенно увеличиваем локально
      cartTotalItems.value += quantity;
      const response = await addToCartAPI(request);
      if (response.success) {
                 // Товар добавлен успешно
        // Сбрасываем кеш для МГНОВЕННОГО обновления
        lastFetchTime = 0;
        fetchPromise = null;
        await fetchCartInfo(false); // Не silent чтобы показать результат
        return true;
      } else {
        error.value = response.message || 'Ошибка при добавлении товара';
        // Откатываем локальное увеличение при ошибке
        cartTotalItems.value -= quantity;
        return false;
      }
    } catch (err: any) {
      error.value = err.message || 'Ошибка при добавлении товара';
      return false;
    } finally {
      loading.value = false;
    }
  };

  // Удаление товара из корзины с синхронизацией
  const removeCartItem = async (item: ICartItem) => {
    loading.value = true;
    error.value = null;
    try {
      const sessionToken = localStorage.getItem('auth_token') || '';
      const response = await removeCartItemAPI({ cart_id: item.cart_id, session_token: sessionToken });
      if (response.success) {
        // Сбрасываем кеш и синхронизируем с сервером
        lastFetchTime = 0;
        fetchPromise = null;
        await fetchCartInfo();
        return true;
      } else {
        error.value = response.message || 'Ошибка при удалении товара';
        return false;
      }
    } catch (err: any) {
      error.value = err.message || 'Ошибка при удалении товара';
      return false;
    } finally {
      loading.value = false;
    }
  };

  return {
    loading,
    error,
    cartTotalItems,
    cartItems,
    fetchCartInfo,
    addProductToCart,
    removeCartItem,
    startAutoRefresh,
    stopAutoRefresh
  };
});
