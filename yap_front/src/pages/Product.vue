<template>
  <PageLayout>
    <div v-if="loading" class="flex justify-center items-center min-h-[400px]">
      <BaseLoader size="large" show-text text="Загрузка..." />
    </div>
    
    <div v-else-if="error" class="flex justify-center items-center min-h-[400px]">
      <div class="text-red-500 text-lg">{{ error }}</div>
    </div>
    
    <div v-else-if="product">
      <BreadCrumbs :crumbs="breadcrumbs" />
      <Product 
        :product="product" 
        :ucats-prices="ucatsPrices"
        :prices-loading="pricesLoading"
        :prices-error="pricesError"
        :best-price="bestPrice"
        :price-offers="priceOffers"
        :total-offers="totalOffers"
        :has-offers="hasOffers"
        :is-ucats-product="isUcatsProduct"
      />
    <QuestionForm />
    </div>
    
    <div v-else class="flex justify-center items-center min-h-[400px]">
      <div class="text-lg">Товар не найден</div>
    </div>
  </PageLayout>
</template>

<script setup lang="ts">
import { onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import PageLayout from "@/App/layouts/PageLayout.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import Product from "@/widgets/Product.vue";
import { useProduct } from '@/shared/composables/useProduct';
import { BaseLoader } from '@/shared/ui';

const route = useRoute();
const { 
  product, 
  loading, 
  error, 
  fetchProduct, 
  breadcrumbs,
  ucatsPrices,
  pricesLoading,
  pricesError,
  bestPrice,
  priceOffers,
  totalOffers,
  hasOffers,
  isUcatsProduct
} = useProduct();

const loadProduct = async () => {
  const productId = Array.isArray(route.params.id) ? route.params.id[0] : route.params.id;
  if (productId) {
    await fetchProduct(productId);
  } else {
    error.value = 'Некорректный ID товара';
  }
};

onMounted(async () => {
  await loadProduct();
});

watch(() => route.params.id, async (newId, oldId) => {
  if (newId !== oldId) {
    await loadProduct();
  }
});
</script>