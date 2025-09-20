import { ref } from 'vue';
import { addToCart as addToCartAPI, getCartInfo, removeCartItem as removeCartItemAPI } from '../api';
import { useGuestSession } from './useGuestSession';
import type { 
  IAddToCartRequest, 
  IAddToCartResponse, 
  IAddToCartProduct,
  ICartInfoResponse,
  ICartItem,
} from '../types';
import type { IProductDetailed, IUcatsProductDetailed } from '../types/product';

export const useCart = () => {
  const loading = ref(false);
  const error = ref<string | null>(null);
  const lastAddedProduct = ref<IAddToCartResponse | null>(null);

  const cartLoading = ref(false);
  const cartError = ref<string | null>(null);
  const cartInfo = ref<ICartInfoResponse | null>(null);
  const cartItems = ref<ICartItem[]>([]);
  const cartTotalItems = ref(0);
  const cartTotalSum = ref(0);
  const cartTotalSumFormatted = ref('');

  const itemsLoading = ref<Set<number>>(new Set());

  const getSessionToken = async (): Promise<string | null> => {
    const AUTH_TOKEN_KEY = 'auth_token';
    const AUTH_EXPIRES_KEY = 'auth_expires';
    const AUTH_STATUS_KEY = 'auth_status';
    
    const isTokenValid = (): boolean => {
      const token = localStorage.getItem(AUTH_TOKEN_KEY);
      const expires = localStorage.getItem(AUTH_EXPIRES_KEY);
      const authStatus = localStorage.getItem(AUTH_STATUS_KEY);
      
      if (!token || !expires || authStatus !== 'authorized') {
        return false;
      }
      
      const expirationTime = parseInt(expires, 10);
      const currentTime = Math.floor(Date.now() / 1000);
      
      return currentTime < expirationTime;
    };

    if (isTokenValid()) {
      const authToken = localStorage.getItem(AUTH_TOKEN_KEY);
      console.log('Using auth token for cart operation:', authToken);
      return authToken;
    } else {
      const { ensureValidSession } = useGuestSession();
      const session = await ensureValidSession();
      const guestToken = session?.session_token || null;
      console.log('Using guest session token for cart operation:', guestToken);
      return guestToken;
    }
  };

  const addProductToCart = async (
    product: IProductDetailed | IUcatsProductDetailed,
    quantity: number = 1,
    updateMode: 'add' | 'replace' = 'add'
  ): Promise<boolean> => {
    loading.value = true;
    error.value = null;

    try {
      let cartProduct: IAddToCartProduct;
      let imageUrl: string | undefined;

      console.log('Product received:', product);
      console.log('Product has source?', 'source' in product);
      console.log('Product source:', (product as any).source);

      if ('source' in product && product.source === 'ucats') {
        const ucatsProduct = product as IUcatsProductDetailed;
        
        console.log('UCats product data:', {
          article: ucatsProduct.article,
          manufacturer: ucatsProduct.manufacturer,
          name: ucatsProduct.name,
          fullProduct: ucatsProduct
        });
        
        cartProduct = {
          product_type: 'ucats',
          article: ucatsProduct.article,
          manufacturer: ucatsProduct.manufacturer,
          name: ucatsProduct.name,
          count_need: quantity,
          update_if_exists: true,
          update_mode: updateMode
        };

        if (ucatsProduct.images && ucatsProduct.images.length > 0) {
          imageUrl = ucatsProduct.images[0].url;
        }
        
        console.log('Cart product data:', cartProduct);
      } else {
        const catalogProduct = product as IProductDetailed;
        
        console.log('Catalog product data:', {
          id: catalogProduct.id,
          name: catalogProduct.name,
          fullProduct: catalogProduct
        });
        
        cartProduct = {
          product_type: 'catalog',
          product_id: catalogProduct.id,
          count_need: quantity,
          update_if_exists: true,
          update_mode: updateMode
        };

        if (catalogProduct.images && catalogProduct.images.length > 0) {
          imageUrl = catalogProduct.images[0].url;
        }
        
        console.log('Cart product data (catalog):', cartProduct);
      }

      const sessionToken = await getSessionToken();
      
      if (!sessionToken) {
        error.value = 'Не удалось получить токен сессии';
        return false;
      }

      const request: IAddToCartRequest = {
        product: cartProduct,
        session_token: sessionToken,
        image_url: imageUrl
      };

      console.log('Final request with image_url:', request);

      const response = await addToCartAPI(request);

      if (response.success) {
        lastAddedProduct.value = response;
        // Мгновенно увеличиваем количество товаров в корзине
        if (typeof quantity === 'number' && quantity > 0) {
          cartTotalItems.value += quantity;
        }
        // Синхронизируем с сервером (асинхронно, чтобы не тормозить UI)
        fetchCartInfo();
        return true;
      } else {
        error.value = response.message || 'Ошибка при добавлении товара в корзину';
        return false;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при добавлении товара в корзину';
      console.error('Error adding product to cart:', err);
      return false;
    } finally {
      loading.value = false;
    }
  };

  const updateCartItemQuantity = async (item: ICartItem, newQuantity: number): Promise<boolean> => {
    if (newQuantity < 1) {
      console.error('Quantity cannot be less than 1');
      return false;
    }
    
    itemsLoading.value.add(item.cart_id);
    error.value = null;

    const originalQuantity = item.count;
    const originalTotalPrice = item.total_price;
    const originalTotalPriceFormatted = item.total_price_formatted;
    
    item.count = newQuantity;
    item.total_price = item.price * newQuantity;
    item.total_price_formatted = new Intl.NumberFormat('ru-RU', {
      style: 'currency',
      currency: 'RUB',
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    }).format(item.total_price);
    
    const quantityDiff = newQuantity - originalQuantity;
    cartTotalItems.value += quantityDiff;
    cartTotalSum.value += item.price * quantityDiff;
    cartTotalSumFormatted.value = new Intl.NumberFormat('ru-RU', {
      style: 'currency',
      currency: 'RUB',
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    }).format(cartTotalSum.value).replace(/,/g, '.').replace('₽', 'руб.');

    try {
      let cartProduct: IAddToCartProduct;
      
      if (item.source === 'ucats') {
        cartProduct = {
          product_type: 'ucats',
          article: item.article,
          manufacturer: item.manufacturer,
          name: item.name,
          count_need: newQuantity,
          update_if_exists: true,
          update_mode: 'replace'
        };
      } else if (item.source === 'catalog') {
        cartProduct = {
          product_type: 'catalog',
          product_id: item.product_id,
          count_need: newQuantity,
          update_if_exists: true,
          update_mode: 'replace'
        };
      } else if (item.source === 'docpart' && item.docpart_data) {
        cartProduct = {
          product_type: 'docpart',
          article: item.article,
          manufacturer: item.manufacturer,
          name: item.name,
          price: item.price,
          exist: item.exist,
          time_to_exe: item.time_to_exe,
          storage_id: Number(item.docpart_data.storage_id),
          office_id: Number(item.docpart_data.office_id),
          count_need: newQuantity,
          update_if_exists: true,
          update_mode: 'replace'
        };
      } else {
        console.error('Unknown product source:', item.source);
        item.count = originalQuantity;
        item.total_price = originalTotalPrice;
        item.total_price_formatted = originalTotalPriceFormatted;
        cartTotalItems.value -= quantityDiff;
        cartTotalSum.value -= item.price * quantityDiff;
        cartTotalSumFormatted.value = new Intl.NumberFormat('ru-RU', {
          style: 'currency',
          currency: 'RUB',
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        }).format(cartTotalSum.value).replace(/,/g, '.').replace('₽', 'руб.').replace(/,/g, '.');
        return false;
      }

      const sessionToken = await getSessionToken();
      
      if (!sessionToken) {
        item.count = originalQuantity;
        item.total_price = originalTotalPrice;
        item.total_price_formatted = originalTotalPriceFormatted;
        cartTotalItems.value -= quantityDiff;
        cartTotalSum.value -= item.price * quantityDiff;
        cartTotalSumFormatted.value = new Intl.NumberFormat('ru-RU', {
          style: 'currency',
          currency: 'RUB',
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        }).format(cartTotalSum.value).replace(/,/g, '.').replace('₽', 'руб.');
        
        error.value = 'Не удалось получить токен сессии';
        return false;
      }

      const request: IAddToCartRequest = {
        product: cartProduct,
        session_token: sessionToken,
        image_url: item.image
      };

      const response = await addToCartAPI(request);

      if (response.success) {
        lastAddedProduct.value = response;
        await fetchCartInfoSilently();
        return true;
      } else {
        item.count = originalQuantity;
        item.total_price = originalTotalPrice;
        item.total_price_formatted = originalTotalPriceFormatted;
        cartTotalItems.value -= quantityDiff;
        cartTotalSum.value -= item.price * quantityDiff;
        cartTotalSumFormatted.value = new Intl.NumberFormat('ru-RU', {
          style: 'currency',
          currency: 'RUB',
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        }).format(cartTotalSum.value).replace(/,/g, '.').replace('₽', 'руб.');
        
        error.value = response.message || 'Ошибка при обновлении количества товара';
        return false;
      }
    } catch (err) {
      item.count = originalQuantity;
      item.total_price = originalTotalPrice;
      item.total_price_formatted = originalTotalPriceFormatted;
      cartTotalItems.value -= quantityDiff;
      cartTotalSum.value -= item.price * quantityDiff;
      cartTotalSumFormatted.value = new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      }).format(cartTotalSum.value).replace(/,/g, '.').replace('₽', 'руб.');
      
      error.value = err instanceof Error ? err.message : 'Ошибка при обновлении количества товара';
      console.error('Error updating cart item quantity:', err);
      return false;
    } finally {
      itemsLoading.value.delete(item.cart_id);
    }
  };

  const removeCartItem = async (item: ICartItem): Promise<boolean> => {
    itemsLoading.value.add(item.cart_id);
    error.value = null;

    try {
      const sessionToken = await getSessionToken();
      
      if (!sessionToken) {
        error.value = 'Сессия не найдена или недействительна';
        return false;
      }

      const response = await removeCartItemAPI({
        cart_id: item.cart_id,
        session_token: sessionToken
      });

      if (response.success) {
        cartTotalItems.value = response.cart_total_items;
        cartTotalSum.value = response.cart_total_sum;
        cartTotalSumFormatted.value = response.cart_total_sum_formatted;
        
        const itemIndex = cartItems.value.findIndex(cartItem => cartItem.cart_id === item.cart_id);
        if (itemIndex !== -1) {
          cartItems.value.splice(itemIndex, 1);
        }
        
        return true;
      } else {
        error.value = response.message || 'Ошибка при удалении товара из корзины';
        return false;
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при удалении товара из корзины';
      console.error('Error removing cart item:', err);
      return false;
    } finally {
      itemsLoading.value.delete(item.cart_id);
    }
  };

  const clearError = () => {
    error.value = null;
  };

  const clearLastAdded = () => {
    lastAddedProduct.value = null;
  };

  const fetchCartInfo = async (): Promise<boolean> => {
    cartLoading.value = true;
    cartError.value = null;

    try {
      const sessionToken = await getSessionToken();
      
      if (!sessionToken) {
        cartError.value = 'Сессия не найдена или недействительна';
        return false;
      }

      const response = await getCartInfo(sessionToken);

      if (response.success) {
        cartInfo.value = response;
        cartItems.value = response.items;
        cartTotalItems.value = response.cart_total_items;
        cartTotalSum.value = response.cart_total_sum;
        cartTotalSumFormatted.value = response.cart_total_sum_formatted;
        return true;
      } else {
        cartError.value = 'Ошибка при получении информации о корзине';
        return false;
      }
    } catch (err) {
      cartError.value = err instanceof Error ? err.message : 'Ошибка при получении информации о корзине';
      console.error('Error fetching cart info:', err);
      return false;
    } finally {
      cartLoading.value = false;
    }
  };

  const fetchCartInfoSilently = async (): Promise<boolean> => {
    try {
      const sessionToken = await getSessionToken();
      
      if (!sessionToken) {
        return false;
      }

      const response = await getCartInfo(sessionToken);

      if (response.success) {
        cartInfo.value = response;
        cartItems.value = response.items;
        cartTotalItems.value = response.cart_total_items;
        cartTotalSum.value = response.cart_total_sum;
        cartTotalSumFormatted.value = response.cart_total_sum_formatted;
        return true;
      } else {
        return false;
      }
    } catch (err) {
      console.error('Error silently fetching cart info:', err);
      return false;
    }
  };

  const clearCartError = () => {
    cartError.value = null;
  };

  const clearCart = () => {
    cartInfo.value = null;
    cartItems.value = [];
    cartTotalItems.value = 0;
    cartTotalSum.value = 0;
    cartTotalSumFormatted.value = '';
  };

  return {
    loading,
    error,
    lastAddedProduct,
    addProductToCart,
    updateCartItemQuantity,
    removeCartItem,
    clearError,
    clearLastAdded,
    cartLoading,
    cartError,
    cartInfo,
    cartItems,
    cartTotalItems,
    cartTotalSum,
    cartTotalSumFormatted,
    fetchCartInfo,
    fetchCartInfoSilently,
    clearCartError,
    clearCart,
    itemsLoading
  };
}; 