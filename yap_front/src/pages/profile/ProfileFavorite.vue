<template>
  <div class="w-ful mb-[60px]">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-8">
      <h1 class="title md:px-0">
        Избранное ({{ totalFavorites }})
      </h1>
      <button 
        v-if="totalFavorites > 0"
        @click="handleClearAll"
        :disabled="loading"
        class="flex items-center cursor-pointer gap-1 disabled:opacity-50 hover:opacity-80 transition-opacity"
      >
        <span class="text-sm text-grey-700">Очистить все</span>
        <Icon icon="CLOSE" />
      </button>
    </div>

    <div v-if="loading" class="flex justify-center items-center py-[100px]">
      <BaseLoader size="large" show-text text="Загрузка избранного..." />
    </div>

    <div v-else-if="error" class="text-center py-[100px]">
      <div class="text-red-500 text-[18px] mb-[20px]">{{ error }}</div>
      <BaseButton @click="loadFavorites" class="bg-[#0A49BC] hover:bg-[#083FA4] text-white px-[20px] py-[10px] rounded-[10px]">
        Попробовать снова
      </BaseButton>
    </div>

    <div 
      v-else-if="favoriteProductCards.length === 0" 
      class="w-full max-w-full gap-[10px] md:gap-[20px] text-center text-grey-700 py-[100px]"
    >
      <p class="text-[18px] mb-[20px]">Добавьте товары в избранное, чтобы они отображались здесь</p>
      <RouterLink to="/catalog" class="text-blue underline">
        Перейти в каталог
      </RouterLink>
    </div>

    <div
      v-else
      class="w-full max-w-full grid grid-cols-2 lg:grid-cols-3 gap-[10px] md:gap-[20px]"
    >
      <ProductCard
        v-for="product in favoriteProductCards"
        :key="product.id"
        :product="product"
        :isFavorite ="true"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted, onUnmounted, watchEffect, ref } from 'vue';
import type { IProductCard } from "@/shared/utils/productAdapter";
import { Icon, BaseLoader, BaseButton } from "@/shared/ui";
import ProductCard from "@/widgets/cards/ProductCard.vue";
import { useFavorites } from '@/shared/composables';
import { getImageUrl } from '@/shared/config/api';
import { getUcatsProduct } from '@/shared/api/products';
import type { IUcatsProductDetailed } from '@/shared/types/product';

const { 
  loading, 
  error, 
  favoriteProducts, 
  favoriteIds,
  totalFavorites,
  lastUpdateTime,
  isAutoSyncActive,
  ucatsProductsCache,
  loadFavoritesWithDetails,
  clearFavorites,
  clearError,
  startAutoSync,
  cacheUcatsProduct
} = useFavorites();

// Загруженные UCats товары (объединяем с кешем из store)
const loadedUcatsProducts = computed(() => ({
  ...ucatsProductsCache.value,
  ...localUcatsProducts.value
}));
const localUcatsProducts = ref<Record<string, IUcatsProductDetailed>>({});
const loadingUcatsProducts = ref(false);

// Логируем изменения в избранном для отладки
watchEffect(() => {
  console.log(`📋 [PROFILE_FAVORITE] Состояние избранного:`, {
    total: totalFavorites.value,
    favoriteIds: favoriteIds.value.length,
    favoriteProducts: favoriteProducts.value.length,
    lastUpdate: new Date(lastUpdateTime.value).toLocaleTimeString(),
    autoSync: isAutoSyncActive.value,
    loading: loading.value
  });
});

// Функция для загрузки данных UCats товаров
const loadUcatsProductsData = async (ucatsIds: (string | number)[]) => {
  if (ucatsIds.length === 0) return;
  
  loadingUcatsProducts.value = true;
  console.log(`🔄 [PROFILE_FAVORITE] Загружаем данные для UCats товаров:`, ucatsIds);
  
  try {
    const loadPromises = ucatsIds.map(async (id) => {
      const stringId = String(id);
      
      // Пропускаем если уже загружен
      if (loadedUcatsProducts.value[stringId]) {
        return;
      }
      
      try {
        // Извлекаем catalog_type из ID
        let catalogType = 'shiny'; // по умолчанию
        if (stringId.startsWith('ucats_')) {
          const parts = stringId.replace('ucats_', '').split('_');
          if (parts.length > 1) {
            catalogType = parts[0]; // например: shiny, kolpaki и т.д.
          }
        }
        
        console.log(`📡 [PROFILE_FAVORITE] Загружаем UCats товар ${stringId} (catalog_type: ${catalogType})`);
        
        const response = await getUcatsProduct({
          id: stringId,
          catalog_type: catalogType
        });
        
        if (response.success && response.product) {
          localUcatsProducts.value[stringId] = response.product;
          // Кешируем в store для мгновенного доступа
          cacheUcatsProduct(stringId, response.product);
          console.log(`✅ [PROFILE_FAVORITE] Загружен UCats товар:`, stringId, response.product.name);
        } else {
          console.log(`❌ [PROFILE_FAVORITE] Не удалось загрузить UCats товар:`, stringId);
        }
      } catch (err) {
        console.error(`💥 [PROFILE_FAVORITE] Ошибка загрузки UCats товара ${stringId}:`, err);
      }
    });
    
    await Promise.all(loadPromises);
  } finally {
    loadingUcatsProducts.value = false;
  }
};

const favoriteProductCards = computed((): IProductCard[] => {
  const result: IProductCard[] = [];
  
  // Добавляем товары из БД с полными деталями
  const dbProducts = favoriteProducts.value.map(product => ({
    id: product.id,
    name: product.name,
    code: product.article,
    brand: product.manufacturer,
    inStock: product.exist > 0,
    isForOrder: product.exist === 0,
    price: product.price > 0 ? product.price : null,
    oldPrice: null,
    discount: null,
    labels: [],
    image: product.image_src ? getImageUrl(product.image_src) : undefined,
    source: 'catalog' as const,
    isToProduct: false
  }));
  
  result.push(...dbProducts);
  
  // Добавляем UCats товары (которых нет в favoriteProducts)
  const dbProductIds = favoriteProducts.value.map(p => p.id);
  const ucatsIds = favoriteIds.value.filter(id => !dbProductIds.includes(id));
  
  // Загружаем данные для UCats товаров если их еще нет
  const unloadedUcatsIds = ucatsIds.filter(id => !loadedUcatsProducts.value[String(id)]);
  if (unloadedUcatsIds.length > 0) {
    // Асинхронно загружаем данные
    loadUcatsProductsData(unloadedUcatsIds);
  }
  
  const ucatsProducts = ucatsIds.map(id => {
    const stringId = String(id);
    const loadedProduct = loadedUcatsProducts.value[stringId];
    
    if (loadedProduct) {
      // Используем реальные данные из API
      const firstPriceOffer = loadedProduct.price_offers?.[0];
      const firstImage = loadedProduct.images?.[0];
      
      return {
        id: id,
        name: loadedProduct.name || `Товар ${stringId}`,
        code: loadedProduct.article || stringId.replace(/^ucats_/, ''),
        brand: loadedProduct.manufacturer || 'UCats',
        inStock: (firstPriceOffer?.exist || 0) > 0,
        isForOrder: (firstPriceOffer?.exist || 0) === 0,
        price: firstPriceOffer?.price && firstPriceOffer.price > 0 ? firstPriceOffer.price : null,
        oldPrice: null,
        discount: null,
        labels: [],
        image: firstImage?.url ? getImageUrl(firstImage.url) : undefined,
        source: 'ucats' as const,
        isToProduct: false
      };
    } else {
      // Временно показываем заглушку пока загружаются данные
      const isStringId = typeof id === 'string';
      const displayName = isStringId ? 
        `Загрузка... (${id.replace(/^ucats_/, '').replace(/_/g, ' ')})` : 
        `Загрузка товара ${id}`;
      
      return {
        id: id,
        name: displayName,
        code: isStringId ? id.replace(/^ucats_/, '') : String(id),
        brand: 'UCats',
        inStock: true,
        isForOrder: false,
        price: null,
        oldPrice: null,
        discount: null,
        labels: ['Загрузка...'],
        image: undefined,
        source: 'ucats' as const,
        isToProduct: false
      };
    }
  });
  
  result.push(...ucatsProducts);
  
  console.log(`📊 [PROFILE_FAVORITE] Отображаем товары:`, {
    total: result.length,
    dbProducts: dbProducts.length,
    ucatsProducts: ucatsProducts.length,
    loadedUcatsCount: Object.keys(loadedUcatsProducts.value).length,
    favoriteIds: favoriteIds.value,
    dbProductIds
  });
  
  return result;
});

const loadFavorites = async () => {
  console.log(`🔄 [PROFILE_FAVORITE] Принудительная загрузка избранного`);
  clearError();
  await loadFavoritesWithDetails();
};

const handleClearAll = async () => {
  if (confirm('Вы уверены, что хотите очистить все избранное?')) {
    console.log(`🗑️ [PROFILE_FAVORITE] Очистка всех избранных товаров`);
    clearFavorites();
  }
};

onMounted(() => {
  console.log(`🏃 [PROFILE_FAVORITE] Компонент смонтирован, запускаем загрузку`);
  loadFavorites();
  // Убеждаемся, что автосинхронизация активна
  if (!isAutoSyncActive.value) {
    console.log(`🚀 [PROFILE_FAVORITE] Запускаем автосинхронизацию`);
    startAutoSync();
  }
});

// Следим за изменениями в избранном и загружаем UCats товары
watchEffect(() => {
  if (favoriteIds.value.length > 0) {
    const dbProductIds = favoriteProducts.value.map(p => p.id);
    const ucatsIds = favoriteIds.value.filter(id => !dbProductIds.includes(id));
    const unloadedUcatsIds = ucatsIds.filter(id => !loadedUcatsProducts.value[String(id)]);
    
    if (unloadedUcatsIds.length > 0) {
      console.log(`🔄 [PROFILE_FAVORITE] Обнаружены новые UCats товары для загрузки:`, unloadedUcatsIds);
      loadUcatsProductsData(unloadedUcatsIds);
    }
  }
});

onUnmounted(() => {
  // Компонент размонтирован
  // Не останавливаем автосинхронизацию, так как она нужна на других страницах
});
</script>
