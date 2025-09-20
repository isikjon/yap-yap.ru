<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999] p-4">
    <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-hidden">
      <!-- Заголовок -->
      <div class="flex justify-between items-center p-6 border-b">
        <h2 class="text-xl font-bold">Подтверждение заказа</h2>
        <button @click="$emit('close')" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <!-- Содержимое -->
      <div class="p-6 overflow-y-auto max-h-[60vh]">
        <!-- Загрузка -->
        <div v-if="loadingSummary" class="flex justify-center py-8">
          <BaseLoader size="medium" />
        </div>

        <!-- Ошибка -->
        <div v-else-if="error" class="text-red-600 text-center py-8">
          {{ error }}
        </div>

        <!-- Информация о заказе -->
        <div v-else-if="checkoutSummary">
          <!-- Товары -->
          <div class="mb-6">
            <h3 class="text-lg font-semibold mb-4">Товары в заказе</h3>
            <div class="space-y-3">
              <div 
                v-for="item in checkoutSummary.items" 
                :key="item.cart_id"
                class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"
              >
                <div class="flex-1">
                  <div class="font-medium">{{ item.name }}</div>
                  <div class="text-sm text-gray-600">
                    {{ item.manufacturer }} | Артикул: {{ item.article }}
                  </div>
                                     <div class="text-sm text-gray-500">
                     Срок поставки: {{ item.time_to_exe }} | В наличии: {{ item.exist }} шт.
                   </div>
                </div>
                <div class="text-right ml-4">
                  <div class="font-medium">{{ item.count }} × {{ item.price.toFixed(2) }} руб.</div>
                  <div class="text-lg font-bold text-blue-600">{{ item.total_price.toFixed(2) }} руб.</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Информация о получении -->
          <div v-if="checkoutSummary.obtaining_info" class="mb-6 p-4 bg-blue-50 rounded-lg">
            <h4 class="font-semibold mb-2">Способ получения</h4>
            <div class="text-sm">
              <div class="font-medium">{{ checkoutSummary.obtaining_info.mode_name || 'Не указан' }}</div>
              <div v-if="checkoutSummary.obtaining_info.office_name" class="mt-1 text-gray-600">
                <strong>Пункт выдачи:</strong> {{ checkoutSummary.obtaining_info.office_name }}
              </div>
              <div v-if="checkoutSummary.obtaining_info.office_info?.address" class="mt-1 text-gray-600">
                <strong>Адрес:</strong> {{ checkoutSummary.obtaining_info.office_info.address }}
              </div>
              <div v-if="checkoutSummary.obtaining_info.office_info?.phone" class="mt-1 text-gray-600">
                <strong>Телефон:</strong> {{ checkoutSummary.obtaining_info.office_info.phone }}
              </div>
              <div v-if="checkoutSummary.obtaining_info.office_info?.work_hours" class="mt-1 text-gray-600">
                <strong>Часы работы:</strong> {{ checkoutSummary.obtaining_info.office_info.work_hours }}
              </div>
              <div v-if="checkoutSummary.obtaining_info.delivery_address" class="mt-1 text-gray-600">
                <strong>Адрес доставки:</strong> {{ checkoutSummary.obtaining_info.delivery_address }}
              </div>
            </div>
          </div>

          <!-- Итого -->
          <div class="border-t pt-4">
            <div class="flex justify-between items-center mb-2">
              <span class="text-gray-600">Количество позиций:</span>
              <span>{{ checkoutSummary.total_items }}</span>
            </div>
            <div class="flex justify-between items-center text-xl font-bold">
              <span>Итого к оплате:</span>
              <span class="text-blue-600">{{ checkoutSummary.total_sum_formatted }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Кнопки -->
      <div class="flex gap-4 p-6 border-t bg-gray-50">
        <button 
          @click="$emit('close')"
          class="flex-1 px-6 py-3 border border-gray-300 bg-white text-gray-700 rounded-lg hover:bg-gray-100 transition-colors font-medium"
          :disabled="creatingOrder"
        >
          Отмена
        </button>
        <button 
          @click="$emit('confirm')"
          :disabled="isConfirmDisabled"
          class="flex-1 px-6 py-3 bg-[#0A49BC] text-white rounded-lg hover:bg-[#083FA4] disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center justify-center font-medium"
          style="min-height: 48px; visibility: visible !important; display: flex !important;"
        >
          <BaseLoader v-if="creatingOrder" size="small" image-class="w-5 h-5 mr-2" />
          <span v-if="creatingOrder">Создание заказа...</span>
          <span v-else>Подтвердить заказ</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { BaseLoader } from '@/shared/ui';
import type { ICheckoutSummaryResponse } from '@/shared/types';

interface Props {
  checkoutSummary: ICheckoutSummaryResponse | null;
  loadingSummary: boolean;
  creatingOrder: boolean;
  error: string | null;
}

const props = defineProps<Props>();

defineEmits<{
  close: [];
  confirm: [];
}>();

const isConfirmDisabled = computed(() => {
  const disabled = !props.checkoutSummary || props.creatingOrder || props.loadingSummary;
  console.log('Confirm button disabled:', disabled, {
    hasCheckoutSummary: !!props.checkoutSummary,
    creatingOrder: props.creatingOrder,
    loadingSummary: props.loadingSummary
  });
  return disabled;
});
</script> 