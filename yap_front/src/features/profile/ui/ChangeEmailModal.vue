<template>
  <BaseModal :isOpen="show" @close="closeModal">
    <div class="w-full max-w-md mx-auto p-6">
      <Transition name="fade" mode="out-in">
        <div v-if="step === 1" :key="1">
          <h2 class="text-xl font-bold mb-4">Сменить email</h2>
          <p class="text-sm text-grey-700 mb-6">
            Мы отправим код подтверждения на новый адрес электронной почты
          </p>
          
          <form @submit.prevent="onSubmitEmail" class="space-y-4">
            <BaseInput
              v-model="newEmail"
              type="email"
              placeholder="new@email.com"
              label="Новый email"
              :error="emailError"
              required
            />
            
            <BaseButton 
              type="submit" 
              class="w-full"
              :disabled="loading || !newEmail.trim()"
            >
              {{ loading ? 'Отправка...' : 'Отправить код' }}
            </BaseButton>
          </form>
          
          <p v-if="error" class="text-red-600 text-sm mt-3">
            {{ error }}
          </p>
        </div>

        <div v-else-if="step === 2" :key="2">
          <button
            type="button"
            class="mb-4 text-blue hover:underline text-sm"
            @click="goBack"
          >
            ← Назад
          </button>
          
          <h2 class="text-xl font-bold mb-2">Подтвердите новый email</h2>
          <p class="text-blue font-medium mb-4 break-all">{{ newEmail }}</p>
          <p class="text-sm text-grey-700 mb-6">
            Мы отправили код подтверждения на новый адрес электронной почты
          </p>
          
          <form @submit.prevent="onSubmitCode" class="space-y-4">
            <BaseInputCode 
              v-model="confirmationCode" 
              :error="codeError"
            />
            
            <BaseButton 
              type="submit" 
              class="w-full"
              :disabled="loading || confirmationCode.length !== 4"
            >
              {{ loading ? 'Проверка...' : 'Подтвердить' }}
            </BaseButton>
          </form>
          
          <div class="mt-4 text-center">
            <p v-if="timeLeft > 0" class="text-sm text-blue">
              Запросить код повторно можно через {{ formatTime(timeLeft) }}
            </p>
            <button
              v-else
              type="button"
              class="text-blue text-sm hover:underline"
              @click="resendCode"
            >
              Отправить код повторно
            </button>
          </div>
          
          <p v-if="codeError" class="text-red-600 text-sm mt-3">
            {{ codeError }}
          </p>
        </div>

        <div v-else-if="step === 3" :key="3">
          <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <Icon icon="CHECK" class="w-8 h-8 text-green-600" />
            </div>
            <h2 class="text-xl font-bold mb-4">Email успешно изменен!</h2>
            <p class="text-sm text-grey-700 mb-6">
              Ваш новый email: <span class="font-medium">{{ newEmail }}</span>
            </p>
            <BaseButton 
              class="w-full"
              @click="closeModal"
            >
              Готово
            </BaseButton>
          </div>
        </div>
      </Transition>
    </div>
  </BaseModal>
</template>

<script setup lang="ts">
import { ref, onUnmounted } from 'vue';
import { BaseModal, BaseInput, BaseButton, BaseInputCode, Icon } from '@/shared/ui';
import { useChangeContact, useProfile } from '@/shared/composables';

interface Props {
  show: boolean;
}

interface Emits {
  (e: 'close'): void;
  (e: 'success'): void;
}

defineProps<Props>();
const emit = defineEmits<Emits>();

const { 
  loading, 
  error, 
  changeContact, 
  confirmContact, 
  clearError, 
  clearData 
} = useChangeContact();

const { fetchProfile } = useProfile();

const step = ref(1);
const newEmail = ref('');
const confirmationCode = ref('');
const emailError = ref<string>();
const codeError = ref<string>();
const timeLeft = ref(0);
const timer = ref<number | null>(null);

const timeInSeconds = 300; // 5 минут

const onSubmitEmail = async () => {
  emailError.value = undefined;
  clearError();
  
  const response = await changeContact('email', newEmail.value);
  
  if (response) {
    step.value = 2;
    startTimer();
  } else {
    emailError.value = error.value || 'Ошибка при отправке кода';
  }
};

const onSubmitCode = async () => {
  codeError.value = undefined;
  clearError();
  
  const response = await confirmContact('email', confirmationCode.value);
  
  if (response) {
    step.value = 3;
    stopTimer();
    
    if (response.updated_profile) {
      window.dispatchEvent(new CustomEvent('profile-updated', { 
        detail: response.updated_profile 
      }));
    } else {
      await fetchProfile();
    }
    
    emit('success');
  } else {
    codeError.value = error.value || 'Неверный код подтверждения';
  }
};

const resendCode = async () => {
  if (!newEmail.value) return;
  
  clearError();
  const response = await changeContact('email', newEmail.value);
  
  if (response) {
    startTimer();
  }
};

const goBack = () => {
  step.value = 1;
  stopTimer();
  clearError();
  codeError.value = undefined;
};

const closeModal = () => {
  step.value = 1;
  newEmail.value = '';
  confirmationCode.value = '';
  emailError.value = undefined;
  codeError.value = undefined;
  stopTimer();
  clearData();
  
  emit('close');
};

const startTimer = () => {
  timeLeft.value = timeInSeconds;
  timer.value = window.setInterval(() => {
    timeLeft.value--;
    if (timeLeft.value <= 0) {
      stopTimer();
    }
  }, 1000);
};

const stopTimer = () => {
  if (timer.value) {
    clearInterval(timer.value);
    timer.value = null;
  }
  timeLeft.value = 0;
};

const formatTime = (seconds: number): string => {
  const minutes = Math.floor(seconds / 60);
  const remainingSeconds = seconds % 60;
  return `${minutes.toString().padStart(2, "0")}:${remainingSeconds.toString().padStart(2, "0")}`;
};

onUnmounted(() => {
  stopTimer();
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style> 