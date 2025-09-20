<template>
  <Transition name="modal">
    <div v-if="isVisible" class="fixed inset-0 z-50 flex items-center justify-center">
      <!-- Затемнение -->
      <div 
        class="absolute inset-0 bg-black/50 backdrop-blur-sm"
        @click="closeModal"
      ></div>
      
      <!-- Модальное окно -->
      <div class="relative bg-white rounded-[20px] p-[40px] max-w-[480px] w-[90%] mx-4 shadow-2xl transform transition-all">
        <!-- Иконка успеха -->
        <div class="flex justify-center mb-6">
          <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center shadow-lg">
                         <svg 
               class="w-12 h-12 text-black" 
               fill="none" 
               stroke="currentColor" 
               viewBox="0 0 24 24"
             >
              <path 
                stroke-linecap="round" 
                stroke-linejoin="round" 
                stroke-width="3" 
                d="M5 13l4 4L19 7"
              />
            </svg>
          </div>
        </div>
        
        <!-- Заголовок -->
        <h3 class="text-2xl font-bold text-center text-gray-800 mb-4">
          Заявка отправлена!
        </h3>
        
        <!-- Описание -->
        <p class="text-center text-gray-600 mb-8 leading-relaxed">
          Спасибо за ваш запрос! Наш эксперт свяжется с вами в ближайшее время для уточнения деталей.
        </p>
        
        <!-- Кнопка закрытия -->
        <div class="flex justify-center">
          <button
            @click="closeModal"
            class="bg-gradient-to-r from-[#0A49BC] to-[#083FA4] hover:from-[#083FA4] hover:to-[#0A49BC] text-white font-semibold py-3 px-8 rounded-[12px] transition-all duration-200 transform hover:scale-105 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#0A49BC] focus:ring-opacity-50"
          >
            Отлично!
          </button>
        </div>
        
        <!-- Декоративные элементы -->
        <div class="absolute top-4 right-4 w-3 h-3 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full opacity-60"></div>
        <div class="absolute bottom-4 left-4 w-2 h-2 bg-gradient-to-br from-green-400 to-green-600 rounded-full opacity-40"></div>
        <div class="absolute top-1/2 -left-2 w-1 h-1 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full opacity-30"></div>
      </div>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { defineProps, defineEmits } from 'vue';

interface Props {
  isVisible: boolean;
}

interface Emits {
  (e: 'close'): void;
}

defineProps<Props>();
const emit = defineEmits<Emits>();

const closeModal = () => {
  emit('close');
};
</script>

<style scoped>
/* Анимации появления/исчезновения */
.modal-enter-active,
.modal-leave-active {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.modal-enter-from {
  opacity: 0;
  transform: scale(0.9) translateY(-20px);
}

.modal-leave-to {
  opacity: 0;
  transform: scale(0.9) translateY(20px);
}

/* Анимация иконки */
.modal-enter-active .w-20 {
  animation: bounceIn 0.6s ease-out 0.2s both;
}

@keyframes bounceIn {
  0% {
    transform: scale(0.3);
    opacity: 0;
  }
  50% {
    transform: scale(1.05);
  }
  70% {
    transform: scale(0.9);
  }
  100% {
    transform: scale(1);
    opacity: 1;
  }
}

/* Анимация текста */
.modal-enter-active h3,
.modal-enter-active p {
  animation: slideUp 0.5s ease-out 0.4s both;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Анимация кнопки */
.modal-enter-active button {
  animation: slideUp 0.5s ease-out 0.6s both;
}
</style>
