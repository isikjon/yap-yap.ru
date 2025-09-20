<template>
  <div class="space-y-7 md:space-y-8">
    <BaseAccordeon
      ref="accordeonRef"
      v-for="(item, index) in accordeonItems"
      :key="index"
      v-model="openedAccordeon[index]"
    >
      <template #title>
        <div class="flex flex-col gap-4">
          <div class="flex items-center gap-3.5">
            <div class="text-grey-700 text-xs md:text-base">Заказ от:</div>
            <div class="text-black text-sm md:text-base">{{ item.date }}</div>
          </div>
          <div class="flex items-center gap-3.5">
            <div class="text-grey-700 text-xs md:text-base">Сумма заказа:</div>
            <div class="text-black text-sm md:text-lg font-bold">
              {{ item.sum }} ₽
            </div>
          </div>
        </div>
      </template>

      <template #content>
        <div class="flex flex-col gap-3 divide-y divide-grey-300">
          <div
            v-for="product in item.items"
            :key="product.name"
            class="first:pt-0 pt-3 flex flex-wrap items-start gap-2 md:gap-6"
          >
            <div class="flex items-start gap-3 md:gap-6">
              <div
                class="min-w-16 min-h-16 w-16 h-16 md:w-[77px] md:h-[77px] bg-grey-100 rounded-xl overflow-hidden"
              >
                <img 
                  :src="product.image" 
                  :alt="product.name" 
                  @error="(e) => (e.target as HTMLImageElement).src = '/images/product-2.png'"
                  class="w-full h-full object-cover"
                />
              </div>
              <div class="flex flex-col gap-1.5">
                <div class="text-sm md:text-lg font-bold text-black">
                  {{ product.name }}
                </div>
                <div class="md:w-[350px] text-grey-700 text-xs md:text-base">
                  {{ product.description }} ({{ product.quantity }} шт)
                </div>
              </div>
            </div>
            <div class="ml-auto flex items-end gap-11">
              <div v-if="product.price" class="flex items-center gap-2">
                <div
                  v-if="product.oldPrice"
                  class="md:hidden text-[#8F8F8F] line-through text-xs order-2"
                >
                  {{ product.oldPrice }}₽
                </div>
                <div class="text-xl md:text-lg font-bold order-1">
                  {{ product.price }}₽
                </div>
              </div>

              <div v-else class="md:hidden ~/md:~text-[12px]/[18px] text-[#0A49BC] font-medium">
                {{ product.isForOrder ? "Заказать" : "Узнать цену" }}
              </div>

              <button
                class="mt-2 md:hidden ~/md:~w-[28px]/[50px] ~/md:~h-[28px]/[50px] bg-black flex justify-center items-center ~/md:~rounded-[8px]/[10px] hover:opacity-80 transition-opacity duration-200"
              >
                <svg
                  class="w-[60%] h-[60%]"
                  viewBox="0 0 20 20"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M6 16C4.9 16 4.01 16.9 4.01 18C4.01 19.1 4.9 20 6 20C7.1 20 8 19.1 8 18C8 16.9 7.1 16 6 16ZM0 0V2H2L5.6 9.59L4.25 12.04C4.09 12.32 4 12.65 4 13C4 14.1 4.9 15 6 15H18V13H6.42C6.28 13 6.17 12.89 6.17 12.75L6.2 12.63L7.1 11H14.55C15.3 11 15.96 10.59 16.3 9.97L19.88 3.48C19.96 3.34 20 3.17 20 3C20 2.45 19.55 2 19 2H4.21L3.27 0H0ZM16 16C14.9 16 14.01 16.9 14.01 18C14.01 19.1 14.9 20 16 20C17.1 20 18 19.1 18 18C18 16.9 17.1 16 16 16Z"
                    fill="white"
                  />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </template>

      <template #footer>
        <div
          class="mt-5 md:mt-6 text-blue underline decoration-dashed underline-offset-4 text-sm md:text-base cursor-pointer"
          @click="toggleAccordeon(index)"
        >
          {{ openedAccordeon[index] ? "Свернуть" : "Подробнее" }}
        </div>
      </template>
    </BaseAccordeon>
  </div>
</template>

<script setup lang="ts">
import { BaseAccordeon } from "@/shared/ui";
import { ref, watch } from "vue";

interface AccordeonContentItem {
  image: string;
  name: string;
  description: string;
  price: number;
  quantity: number;
  oldPrice?: number;
  isForOrder?: boolean;
}

interface AccordeonItem {
  date: string;
  sum: number;
  items: AccordeonContentItem[];
}

const props = defineProps<{
  accordeonItems: AccordeonItem[];
}>();

const accordeonRef = ref<InstanceType<typeof BaseAccordeon>[]>([]);
const openedAccordeon = ref<boolean[]>([]);

const toggleAccordeon = (index: number) => {
  accordeonRef.value[index].toggleAccordeon();
};

watch(
  () => props.accordeonItems,
  (items) => {
    openedAccordeon.value = items.map(() => false);
  },
  { immediate: true }
);
</script>
