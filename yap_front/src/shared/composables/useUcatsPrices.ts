import { ref, computed } from 'vue';
import { searchUcatsArticlePrices } from '../api';
import type { IUcatsPriceResponse, IUcatsPriceOffer, IUcatsBestPrice } from '../types';

export function useUcatsPrices() {
  const prices = ref<IUcatsPriceResponse | null>(null);
  const loading = ref(false);
  const error = ref<string | null>(null);

  const fetchPrices = async (article: string, manufacturer: string) => {
    if (!article || !manufacturer) {
      error.value = 'Артикул и производитель обязательны для поиска цен';
      return;
    }

    loading.value = true;
    error.value = null;

    try {
      const response = await searchUcatsArticlePrices({ article, manufacturer });
      
      if (response.success) {
        prices.value = response;
      } else {
        error.value = 'Не удалось получить цены для товара';
      }
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Ошибка при получении цен';
      console.error('Error fetching ucats prices:', err);
    } finally {
      loading.value = false;
    }
  };

  const bestPrice = computed<IUcatsBestPrice | null>(() => {
    return prices.value?.best_price || null;
  });

  const priceOffers = computed<IUcatsPriceOffer[]>(() => {
    return prices.value?.price_offers || [];
  });

  const totalOffers = computed<number>(() => {
    return prices.value?.total_offers || 0;
  });

  const hasOffers = computed<boolean>(() => {
    return totalOffers.value > 0;
  });

  const cheapestOffer = computed<IUcatsPriceOffer | null>(() => {
    if (!priceOffers.value.length) return null;
    
    return priceOffers.value.reduce((cheapest, current) => {
      return current.price < cheapest.price ? current : cheapest;
    });
  });

  const mostAvailableOffer = computed<IUcatsPriceOffer | null>(() => {
    if (!priceOffers.value.length) return null;
    
    return priceOffers.value.reduce((mostAvailable, current) => {
      return current.exist > mostAvailable.exist ? current : mostAvailable;
    });
  });

  const clearPrices = () => {
    prices.value = null;
    error.value = null;
  };

  return {
    prices: computed(() => prices.value),
    loading: computed(() => loading.value),
    error: computed(() => error.value),
    bestPrice,
    priceOffers,
    totalOffers,
    hasOffers,
    cheapestOffer,
    mostAvailableOffer,

    fetchPrices,
    clearPrices
  };
} 