<template>
  <div class="x-ident">
    <div class="flex flex-col md:flex-row min-h-screen bg-gray-50">
      <main class="flex-1">
        <div class="grid grid-cols-1 gap-25">
          <ProductItem v-for="product in products" :key="product.id" :product="product" />
        </div>
      </main>
    </div>
    <CatalogPager 
      :current-page="1"
      :total-pages="3"
      :has-next="true"
      :has-prev="false"
    />
  </div>
  
</template>

<script setup lang="ts">
import ProductItem from '@/widgets/catalog/ProductItem.vue';  
import CatalogPager from '@/widgets/catalog/CatalogPager.vue'; 
import { ref } from 'vue';

const products = ref([
  {
    id: 1,
    image: '/images/autohimiya.png',
    quality: 'Качество оригинала',
    name: '320039 BARDAHL',
    description: 'XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039',
    inStock: true,
    originalPrice: 4116,
    discountedPrice: 3116,
  },
  {
    id: 2,
    image: '/images/autohimiya.png',
    quality: 'Качество оригинала',
    name: '320039 BARDAHL',
    description: 'XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039',
    inStock: true,
    originalPrice: 4116,
    discountedPrice: 3116,
  },
  {
    id: 3,
    image: '/images/autohimiya.png',
    quality: 'Качество оригинала',
    name: '320039 BARDAHL',
    description: 'XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039',
    inStock: true,
    originalPrice: 4116,
    discountedPrice: 3116,
  },
  {
    id: 4,
    image: '/images/autohimiya.png',
    quality: 'Качество оригинала',
    name: '320039 BARDAHL',
    description: 'XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039',
    inStock: true,
    originalPrice: 4116,
    discountedPrice: 3116,
  },
  {
    id: 5,
    image: '/images/autohimiya.png',
    quality: 'Качество оригинала',
    name: '320039 BARDAHL',
    description: 'XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039',
    inStock: true,
    originalPrice: 4116,
    discountedPrice: 3116,
  },
   {
    id: 6,
    image: '/images/autohimiya.png',
    quality: 'Качество оригинала',
    name: '320039 BARDAHL',
    description: 'XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039',
    inStock: true,
    originalPrice: 4116,
    discountedPrice: 3116,
  },
]);
</script>