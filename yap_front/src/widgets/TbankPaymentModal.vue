<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999] p-4">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-hidden">
      <!-- Заголовок -->
      <div class="flex justify-between items-center p-6 border-b">
        <h2 class="text-xl font-bold flex items-center">
          <img src="https://cdn.tbank.ru/static/pfa-multimedia/images/e77db3f8-d997-45b0-9b53-f54957963c2f.png" alt="Т-Банк" class="h-8 mr-3" />
          Оплата через Т-Банк
        </h2>
        <button @click="$emit('close')" class="text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <!-- Содержимое -->
      <div class="flex h-[70vh]">
        <!-- Левая панель с информацией -->
        <div class="w-1/3 bg-gray-50 p-6 border-r">
          <h3 class="text-lg font-semibold mb-4">Информация о заказе</h3>
          
          <!-- Данные клиента -->
          <div class="mb-6">
            <h4 class="font-medium text-gray-700 mb-2">Покупатель</h4>
            <div class="text-sm text-gray-600">
              <div>{{ orderData.customer_name }}</div>
              <div>{{ orderData.customer_phone }}</div>
              <div v-if="orderData.customer_email">{{ orderData.customer_email }}</div>
            </div>
          </div>

          <!-- Сумма заказа -->
          <div class="mb-6 p-4 bg-blue-50 rounded-lg">
            <div class="text-sm text-gray-600">К оплате</div>
            <div class="text-2xl font-bold text-blue-600">
              {{ formatMoney(orderData.total_amount) }}
            </div>
          </div>

          <!-- Статус -->
          <div class="mb-4">
            <div class="flex items-center">
              <div 
                v-if="status === 'creating_order'" 
                class="w-3 h-3 bg-yellow-500 rounded-full mr-2 animate-pulse"
              ></div>
              <div 
                v-else-if="status === 'payment_ready'" 
                class="w-3 h-3 bg-green-500 rounded-full mr-2"
              ></div>
              <div 
                v-else-if="status === 'processing_payment'" 
                class="w-3 h-3 bg-blue-500 rounded-full mr-2 animate-pulse"
              ></div>
              <div 
                v-else-if="status === 'error'" 
                class="w-3 h-3 bg-red-500 rounded-full mr-2"
              ></div>
              <span class="text-sm text-gray-600">{{ statusText }}</span>
            </div>
          </div>

          <!-- Безопасность -->
          <div class="text-xs text-gray-500 mt-6">
            <div class="flex items-center mb-2">
              <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
              </svg>
              Безопасная оплата
            </div>
            <div>Платеж защищен технологией 3D Secure</div>
          </div>
        </div>

        <!-- Правая панель с iframe платежа -->
        <div class="flex-1 flex flex-col">
          <!-- Загрузка создания заказа -->
          <div v-if="status === 'creating_order'" class="flex-1 flex items-center justify-center">
            <div class="text-center">
              <BaseLoader size="large" />
              <div class="mt-4 text-lg">Создание заказа...</div>
              <div class="text-sm text-gray-600 mt-2">Пожалуйста, подождите</div>
            </div>
          </div>

          <!-- Ошибка -->
          <div v-else-if="status === 'error'" class="flex-1 flex items-center justify-center">
            <div class="text-center text-red-600">
              <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <div class="text-lg font-semibold mb-2">Ошибка</div>
              <div class="text-sm">{{ errorMessage }}</div>
              <button 
                @click="retryPayment" 
                class="mt-4 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
              >
                Повторить
              </button>
            </div>
          </div>

          <!-- Форма платежа Т-Банка -->
          <div v-else-if="status === 'payment_ready' && paymentUrl" class="flex-1">
            <iframe 
              :src="paymentUrl"
              class="w-full h-full border-0"
              @load="onIframeLoad"
              ref="paymentIframe"
            ></iframe>
          </div>

          <!-- Обработка платежа -->
          <div v-else-if="status === 'processing_payment'" class="flex-1 flex items-center justify-center">
            <div class="text-center">
              <BaseLoader size="large" />
              <div class="mt-4 text-lg">Обработка платежа...</div>
              <div class="text-sm text-gray-600 mt-2">Не закрывайте окно</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Нижняя панель -->
      <div class="p-4 border-t bg-gray-50">
        <div class="flex justify-between items-center">
          <div class="text-xs text-gray-500">
            Заказ №{{ orderData.order_id || 'создается...' }}
          </div>
          <div class="flex gap-3">
            <button 
              @click="$emit('close')"
              class="px-4 py-2 text-gray-600 hover:text-gray-800"
              :disabled="status === 'processing_payment'"
            >
              {{ status === 'processing_payment' ? 'Идет оплата...' : 'Отмена' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { BaseLoader } from '@/shared/ui';
import { createCartOrder, initiateTbankPayment } from '@/shared/api';
import type { ICreateCartOrderRequest, ICartItem } from '@/shared/types';
import { convertCartItemsForTbank } from '@/shared/types';

interface Props {
  orderData: {
    customer_name: string;
    customer_phone: string;
    customer_email?: string;
    order_comment?: string;
    delivery_method: 'pickup' | 'delivery' | 'sdek';
    delivery_address?: string;
    sdek_point_id?: string;
    total_amount: number;
    session_token: string;
    order_id?: number;
    cart_items?: ICartItem[]; // Товары корзины фронтенда (будут конвертированы в ITbankCartItem)
  };
}

const props = defineProps<Props>();

const emit = defineEmits<{
  close: [];
  success: [orderId: number];
}>();

const status = ref<'creating_order' | 'payment_ready' | 'processing_payment' | 'error' | 'success'>('creating_order');
const errorMessage = ref('');
const paymentUrl = ref('');
const operationId = ref<number | null>(null);
const paymentIframe = ref<HTMLIFrameElement | null>(null);

const statusText = computed(() => {
  switch (status.value) {
    case 'creating_order': return 'Создание заказа...';
    case 'payment_ready': return 'Готов к оплате';
    case 'processing_payment': return 'Обработка платежа...';
    case 'error': return 'Ошибка';
    case 'success': return 'Оплачено успешно';
    default: return '';
  }
});

const formatMoney = (amount: number): string => {
  return new Intl.NumberFormat('ru-RU', {
    style: 'currency',
    currency: 'RUB'
  }).format(amount);
};

const createOrder = async () => {
  try {
    status.value = 'creating_order';
    
    console.log('🛒 [TBANK_MODAL] Исходные товары корзины:', props.orderData.cart_items);
    console.log('🛒 [TBANK_MODAL] Количество товаров:', props.orderData.cart_items?.length || 0);
    
    const convertedCartItems = props.orderData.cart_items ? convertCartItemsForTbank(props.orderData.cart_items) : undefined;
    console.log('🔄 [TBANK_MODAL] Преобразованные товары для API:', convertedCartItems);
    
    const orderRequest: ICreateCartOrderRequest = {
      customer_name: props.orderData.customer_name,
      customer_phone: props.orderData.customer_phone,
      customer_email: props.orderData.customer_email,
      order_comment: props.orderData.order_comment,
      delivery_method: props.orderData.delivery_method,
      delivery_address: props.orderData.delivery_address,
      sdek_point_id: props.orderData.sdek_point_id,
      payment_method: 'tbank',
      session_token: props.orderData.session_token,
      cart_items: convertedCartItems // Конвертируем товары корзины в формат T-Bank API
    };
    
    console.log('📤 [TBANK_MODAL] Полный запрос к API:', orderRequest);

    const orderResponse = await createCartOrder(orderRequest);
    
    if (orderResponse.success && orderResponse.data) {
      // Заказ создан успешно, теперь инициируем платеж
      operationId.value = orderResponse.data.operation_id;
      await initiatePayment(orderResponse.data.operation_id);
    } else {
      throw new Error(orderResponse.message || 'Ошибка создания заказа');
    }
  } catch (error: any) {
    console.error('Ошибка создания заказа:', error);
    status.value = 'error';
    errorMessage.value = error.message || 'Произошла ошибка при создании заказа';
  }
};

const initiatePayment = async (operationId: number) => {
  try {
    const paymentRequest = {
      operation_id: operationId,
      customer_name: props.orderData.customer_name,
      customer_email: props.orderData.customer_email,
      customer_phone: props.orderData.customer_phone
    };

    const paymentResponse = await initiateTbankPayment(paymentRequest);
    
    if (paymentResponse.success && paymentResponse.payment_url) {
      paymentUrl.value = paymentResponse.payment_url;
      status.value = 'payment_ready';
    } else {
      throw new Error(paymentResponse.message || 'Ошибка инициации платежа');
    }
  } catch (error: any) {
    console.error('Ошибка инициации платежа:', error);
    status.value = 'error';
    errorMessage.value = error.message || 'Произошла ошибка при инициации платежа';
  }
};

const retryPayment = () => {
  if (operationId.value) {
    initiatePayment(operationId.value);
  } else {
    createOrder();
  }
};

const onIframeLoad = () => {
  // Можно добавить логику отслеживания состояния iframe
  console.log('Payment iframe loaded');
};

// Отслеживание сообщений от Т-Банка
const handlePostMessage = (event: MessageEvent) => {
  // Проверяем origin для безопасности
  if (!event.origin.includes('tinkoff.ru') && !event.origin.includes('securepay.tinkoff.ru')) {
    return;
  }

  const data = event.data;
  
  if (data.type === 'payment_success') {
    status.value = 'success';
    setTimeout(() => {
      emit('success', props.orderData.order_id || 0);
    }, 1500);
  } else if (data.type === 'payment_error') {
    status.value = 'error';
    errorMessage.value = data.message || 'Ошибка оплаты';
  } else if (data.type === 'payment_processing') {
    status.value = 'processing_payment';
  }
};

onMounted(() => {
  // Добавляем слушатель сообщений от iframe
  window.addEventListener('message', handlePostMessage);
  
  // Начинаем процесс создания заказа
  createOrder();
});

onUnmounted(() => {
  window.removeEventListener('message', handlePostMessage);
});
</script>

<style scoped>
/* Дополнительные стили для анимаций */
@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>
