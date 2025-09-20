<template>
  <BaseModal 
    :is-open="isVisible" 
    @close="handleClose"
    modal-class="request-modal"
  >
    <div class="bg-white rounded-[10px] p-8 w-full max-w-lg mx-auto shadow-xl">
      <!-- Заголовок -->
      <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-[#212529] mb-3">
          Отправить заявку
        </h2>
        <p class="text-[#6c757d] text-base leading-relaxed">
          Заполните форму и мы свяжемся с вами в ближайшее время
        </p>
      </div>

      <!-- Форма -->
      <form @submit.prevent="handleSubmit" class="space-y-6">
        <!-- Поле телефона -->
        <div>
          <label for="modal-phone" class="block text-sm font-semibold text-[#212529] mb-2 uppercase tracking-wide">
            Номер телефона
          </label>
          <input
            id="modal-phone"
            v-model="formData.phone"
            type="tel"
            placeholder="+7 (999) 999-99-99"
            class="w-full px-4 py-3 border-2 border-[#dee2e6] rounded-[10px] text-base focus:outline-none focus:border-[#0A49BC] transition-colors duration-200"
            :class="{ 'border-red-500 focus:border-red-500': requestState.errors.phone }"
            @input="handlePhoneInput"
            maxlength="18"
          />
          <div v-if="requestState.errors.phone" class="text-red-500 text-sm mt-2">
            {{ requestState.errors.phone }}
          </div>
        </div>

        <!-- Поле сообщения -->
        <div>
          <label for="modal-message" class="block text-sm font-semibold text-[#212529] mb-2 uppercase tracking-wide">
            Сообщение
          </label>
          <textarea
            id="modal-message"
            v-model="formData.message"
            placeholder="Опишите, что вас интересует..."
            rows="4"
            class="w-full px-4 py-3 border-2 border-[#dee2e6] rounded-[10px] text-base focus:outline-none focus:border-[#0A49BC] transition-colors duration-200 resize-none"
          ></textarea>
        </div>

        <!-- Сообщения об ошибке/успехе -->
        <div v-if="requestState.submitMessage" class="p-4 rounded-[10px] text-base font-medium" :class="{
          'bg-[#d4edda] text-[#155724] border-2 border-[#c3e6cb]': requestState.isSuccess,
          'bg-[#f8d7da] text-[#721c24] border-2 border-[#f5c6cb]': !requestState.isSuccess
        }">
          {{ requestState.submitMessage }}
        </div>

        <!-- Кнопки -->
        <div class="flex gap-4 pt-4">
          <button
            type="button"
            @click="handleClose"
            class="flex-1 px-6 py-3 text-[#6c757d] bg-[#f8f9fa] border-2 border-[#dee2e6] rounded-[10px] font-semibold text-base hover:bg-[#e9ecef] hover:border-[#adb5bd] transition-all duration-200 uppercase tracking-wide"
            :disabled="requestState.isSubmitting"
          >
            Отмена
          </button>
          <button
            type="submit"
            class="flex-1 px-6 py-3 bg-[#0A49BC] text-white border-2 border-[#0A49BC] rounded-[10px] font-semibold text-base hover:bg-[#083a94] hover:border-[#083a94] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed uppercase tracking-wide"
            :disabled="requestState.isSubmitting"
          >
            {{ requestState.isSubmitting ? 'Отправляется...' : 'Отправить' }}
          </button>
        </div>

        <!-- Согласие -->
        <p class="text-sm text-[#6c757d] text-center leading-relaxed pt-4">
          Отправляя заявку, вы соглашаетесь с 
          <a href="/docs/policy.pdf" target="_blank" class="text-[#0A49BC] hover:underline font-medium">
            политикой обработки персональных данных
          </a>
        </p>
      </form>
    </div>
  </BaseModal>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import BaseModal from '@/shared/ui/BaseModal.vue';
import { useRequestForm, type IRequestFormData } from '@/shared/composables/useRequestForm';

// Props
interface Props {
  isVisible: boolean;
  source?: string;
}

const props = withDefaults(defineProps<Props>(), {
  source: 'modal'
});

// Emits
const emit = defineEmits<{
  close: [];
  success: [];
}>();

// Композаблы
const { state: requestState, submitRequest, applyPhoneMask, timestamp } = useRequestForm();

// Локальное состояние формы
const formData = ref<IRequestFormData>({
  phone: '',
  message: '',
  source: props.source,
  carInfo: ''
});

// Обработчик ввода телефона с маской
const handlePhoneInput = (event: Event) => {
  const input = event.target as HTMLInputElement;
  const masked = applyPhoneMask(input.value);
  
  console.log(`📱 [${timestamp()}] REQUEST MODAL - Phone input changed:`, input.value, '->', masked);
  
  formData.value.phone = masked;
  input.value = masked;
  
  // Очищаем ошибку при вводе
  if (requestState.value.errors.phone) {
    requestState.value.errors.phone = '';
  }
};

// Обработчик отправки формы
const handleSubmit = async () => {
  console.log(`🚀 [${timestamp()}] REQUEST MODAL - Form submit started from source:`, props.source);
  console.log(`📋 [${timestamp()}] REQUEST MODAL - Form data:`, formData.value);

  const success = await submitRequest(formData.value);
  
  if (success) {
    console.log(`✅ [${timestamp()}] REQUEST MODAL - Form submitted successfully`);
    
    // Очистка формы при успехе
    formData.value = {
      phone: '',
      message: '',
      source: props.source,
      carInfo: ''
    };
    
    // Эмитим успех и закрываем через 2 секунды
    emit('success');
    setTimeout(() => {
      if (requestState.value.isSuccess) {
        handleClose();
      }
    }, 2000);
  } else {
    console.log(`❌ [${timestamp()}] REQUEST MODAL - Form submission failed`);
  }
};

// Обработчик закрытия
const handleClose = () => {
  console.log(`🚪 [${timestamp()}] REQUEST MODAL - Closing modal`);
  
  // Очищаем состояние при закрытии
  requestState.value.submitMessage = '';
  requestState.value.isSuccess = false;
  requestState.value.errors = {};
  
  emit('close');
};

// Сброс формы при открытии/закрытии модального окна
watch(() => props.isVisible, (newValue) => {
  if (newValue) {
    console.log(`👁️ [${timestamp()}] REQUEST MODAL - Modal opened`);
    // Очищаем форму при открытии
    formData.value = {
      phone: '',
      message: '',
      source: props.source,
      carInfo: ''
    };
    requestState.value.submitMessage = '';
    requestState.value.isSuccess = false;
    requestState.value.errors = {};
  } else {
    console.log(`👁️ [${timestamp()}] REQUEST MODAL - Modal closed`);
  }
});
</script>

<style scoped>
.request-modal {
  z-index: 1000;
}

/* Дополнительные стили для улучшения UX */
input[type="tel"]:focus,
textarea:focus {
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Анимация для сообщений */
.bg-green-100,
.bg-red-100 {
  animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
