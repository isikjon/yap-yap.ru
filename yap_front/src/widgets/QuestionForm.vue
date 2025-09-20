<script setup lang="ts">
import { ref, computed } from 'vue';
import BaseSelect from "@/shared/ui/inputs/BaseSelect.vue";
import SuccessModal from "@/shared/ui/modals/SuccessModal.vue";
import { useRequestForm, type IRequestFormData } from '@/shared/composables/useRequestForm';

// Композабл для работы с заявками
const { 
  state: requestState, 
  submitRequest, 
  applyPhoneMask,
  timestamp 
} = useRequestForm();

// Реактивные данные формы
const formData = ref({
  phone: '',
  search: '',
  carType: '',
  vin: '',
  bodyNumber: '',
  brandModel: ''
});

// Состояния формы (используем из композабла)
const isSubmitting = ref(false);
const submitMessage = ref('');
const showSuccessModal = ref(false);

// Вычисляемое свойство для отображения соответствующего поля
const showCarField = computed(() => {
  switch (formData.value.carType) {
    case 'vin':
      return 'vin';
    case 'kuzov':
      return 'bodyNumber';
    case 'manual':
      return 'brandModel';
    default:
      return null;
  }
});

// Маска для VIN (17 символов: буквы и цифры, кроме I, O, Q)
const applyVinMask = (value: string): string => {
  // Убираем все символы кроме букв и цифр
  let cleaned = value.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
  
  // Убираем запрещенные символы I, O, Q
  cleaned = cleaned.replace(/[IOQ]/g, '');
  
  // Ограничиваем длину 17 символами
  return cleaned.substring(0, 17);
};

// Маска для номера кузова (8-12 символов: буквы и цифры)
const applyBodyNumberMask = (value: string): string => {
  // Убираем все символы кроме букв и цифр
  let cleaned = value.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
  
  // Ограничиваем длину 12 символами
  return cleaned.substring(0, 12);
};

// Обработчик изменения select
const handleSelectChange = (value: string) => {
  formData.value.carType = value;
  
  // Очищаем все поля автомобиля при смене типа
  formData.value.vin = '';
  formData.value.bodyNumber = '';
  formData.value.brandModel = '';
  
  // Очищаем ошибки
  clearErrors();
  
  console.log(`🚗 [${timestamp()}] QUESTION FORM - Car type changed to:`, value);
};

// Обработчик ввода VIN
const handleVinInput = (event: Event) => {
  const input = event.target as HTMLInputElement;
  const masked = applyVinMask(input.value);
  input.value = masked;
  formData.value.vin = masked;
  clearErrors();
  console.log(`🔢 [${timestamp()}] QUESTION FORM - VIN input:`, masked);
};

// Обработчик ввода номера кузова
const handleBodyNumberInput = (event: Event) => {
  const input = event.target as HTMLInputElement;
  const masked = applyBodyNumberMask(input.value);
  input.value = masked;
  formData.value.bodyNumber = masked;
  clearErrors();
  console.log(`🔢 [${timestamp()}] QUESTION FORM - Body number input:`, masked);
};

// Обработчик ввода марки и модели
const handleBrandModelInput = (event: Event) => {
  const input = event.target as HTMLInputElement;
  formData.value.brandModel = input.value;
  clearErrors();
  console.log(`🚙 [${timestamp()}] QUESTION FORM - Brand/Model input:`, input.value);
};

// Получаем значение выбранного поля автомобиля для отправки
const getCarInfoValue = (): string => {
  switch (formData.value.carType) {
    case 'vin':
      return `VIN: ${formData.value.vin}`;
    case 'kuzov':
      return `Номер кузова: ${formData.value.bodyNumber}`;
    case 'manual':
      return `Марка/Модель: ${formData.value.brandModel}`;
    default:
      return '';
  }
};

// Валидация поля автомобиля
const validateCarField = (): boolean => {
  if (!formData.value.carType) {
    return true; // Поле не обязательно
  }

  switch (formData.value.carType) {
    case 'vin':
      if (!formData.value.vin || formData.value.vin.length !== 17) {
        submitMessage.value = 'VIN должен содержать ровно 17 символов';
        return false;
      }
      break;
    case 'kuzov':
      if (!formData.value.bodyNumber || formData.value.bodyNumber.length < 8) {
        submitMessage.value = 'Номер кузова должен содержать минимум 8 символов';
        return false;
      }
      break;
    case 'manual':
      if (!formData.value.brandModel.trim()) {
        submitMessage.value = 'Пожалуйста, укажите марку и модель автомобиля';
        return false;
      }
      break;
  }
  
  return true;
};

// Очистка ошибок при изменении полей
const clearErrors = () => {
  if (submitMessage.value && !submitMessage.value.includes('успешно')) {
    submitMessage.value = '';
  }
};

// Обработчик отправки формы - НОВАЯ УЛУЧШЕННАЯ ВЕРСИЯ
const handleSubmit = async () => {
  console.log(`🚀 [${timestamp()}] QUESTION FORM - Form submission started`);
  console.log(`📋 [${timestamp()}] QUESTION FORM - Current form data:`, formData.value);

  if (isSubmitting.value) {
    console.log(`⏳ [${timestamp()}] QUESTION FORM - Already submitting, skipping`);
    return;
  }

  // Очистка предыдущих сообщений
  submitMessage.value = '';
  
  // Дополнительная валидация поля поиска
  if (!formData.value.search.trim()) {
    const errorMsg = 'Пожалуйста, укажите что вы ищете';
    submitMessage.value = errorMsg;
    console.log(`❌ [${timestamp()}] QUESTION FORM - Search field validation failed:`, errorMsg);
    return;
  }

  // Валидация поля автомобиля
  if (!validateCarField()) {
    console.log(`❌ [${timestamp()}] QUESTION FORM - Car field validation failed`);
    return;
  }
  
  try {
    isSubmitting.value = true;
    console.log(`🔄 [${timestamp()}] QUESTION FORM - Setting isSubmitting to true`);

    // Формируем данные для композабла
    const requestData: IRequestFormData = {
      phone: formData.value.phone,
      message: `Запрос: ${formData.value.search.trim()}${getCarInfoValue() ? ` | ${getCarInfoValue()}` : ''}`,
      source: 'question-form',
      carInfo: getCarInfoValue()
    };

    console.log(`📤 [${timestamp()}] QUESTION FORM - Prepared request data:`, requestData);

    // Отправляем через композабл
    const success = await submitRequest(requestData);

    if (success) {
      console.log(`🎉 [${timestamp()}] QUESTION FORM - Form submitted successfully!`);
      
      // Очищаем форму
      formData.value = {
        phone: '',
        search: '',
        carType: '',
        vin: '',
        bodyNumber: '',
        brandModel: ''
      };
      
      // Показываем красивый попап вместо текста
      showSuccessModal.value = true;
      
      console.log(`🧹 [${timestamp()}] QUESTION FORM - Form cleared, success modal shown`);
      
    } else {
      console.log(`❌ [${timestamp()}] QUESTION FORM - Form submission failed`);
      
      // Показываем ошибку из композабла или свою
      submitMessage.value = requestState.value.submitMessage || 'Произошла ошибка при отправке заявки';
      
      console.log(`🚨 [${timestamp()}] QUESTION FORM - Error message set:`, submitMessage.value);
    }

  } catch (error) {
    console.error(`💥 [${timestamp()}] QUESTION FORM - Unexpected error in handleSubmit:`, error);
    submitMessage.value = 'Произошла неожиданная ошибка при отправке заявки';
  } finally {
    isSubmitting.value = false;
    console.log(`🔄 [${timestamp()}] QUESTION FORM - Setting isSubmitting to false`);
  }
};

// Форматирование телефона при вводе с улучшенной маской
const formatPhoneInput = (event: Event) => {
  const input = event.target as HTMLInputElement;
  console.log(`📞 [${timestamp()}] QUESTION FORM - Phone input raw value:`, input.value);
  
  // Применяем маску российского номера
  const masked = applyPhoneMask(input.value);
  
  console.log(`🎭 [${timestamp()}] QUESTION FORM - Phone masked value:`, masked);
  
  input.value = masked;
  formData.value.phone = masked;
  
  // Очищаем ошибки при вводе
  if (requestState.value.errors.phone) {
    requestState.value.errors.phone = '';
    console.log(`✅ [${timestamp()}] QUESTION FORM - Phone error cleared`);
  }
  
  // Очищаем общие ошибки формы
  clearErrors();
};
</script>

<template>
	<section
		class="mt-[60px] lg:mt-[120px] m:pr-0 md:~md/lg:~px-[24px]/[100px] lg:~lg:~px-[100px]/[480px] l:pl-[185px] l:pr-[154px] l:mt-[138px] max-w-[1920px] xl:mx-auto xl:w-[1920px]"
	>
		<form
			class="moon-border border border-white pt-[30px] pb-[22px] px-[15px] m:pl-[24px] md:p-[50px] m:py-[40px] lg:p-[50px] xl:p-[65px] bg-cover bg-no-repeat flex flex-col items-start justify-center gap-[30px] h-[454px] m:h-[550px] xl:h-[800px] l:h-[700px] md:h-auto lg:h-auto w-full rounded-[15px] md:rounded-[30px]"
			style="background-image: url(&quot;/images/form-image.png&quot;)"
			@submit.prevent="handleSubmit"
		>
			<h2
				class="title tracking-wider text-white lg:text-[50px] xl:text-[69px] l:text-[64px] text-[25px]"
			>
				Есть вопросы?
			</h2>

			<div
				class="w-full flex flex-col ~/md:~gap-[15px]/[30px] xl:gap-[65px] l:max-w-[480px] md:max-w-[317px] sm:max-w-[290px]"
			>
				<div class="flex flex-col gap-[10px]">
					<label
						for="phone"
						class="font-normal text-xs leading-[1] tracking-wide uppercase flex items-center gap-[10px] text-white"
					>
						Мой Телефон
						<div class="relative block group">
							<img
								class="cursor-pointer"
								src="/images/info.svg"
								alt="info"
							/>
							<div
								class="hidden absolute top-full left-1/2 transform -translate-x-1/2 px-3 py-[10px] normal-case rounded-[10px] bg-[rgba(255,255,255,0.9)] backdrop-blur-md w-[250px] text-text text-[14px] group-hover:block z-10"
							>
								Укажите номер в формате +7 или 8. Если укажете только телефон, эксперт перезвонит
								и уточнит подробности в разговоре.
							</div>
						</div>
					</label>
					<div class="flex items-center border-b border-white">
						<img src="/images/phone-icon.svg" alt="phone" />
						<input
							id="phone"
							v-model="formData.phone"
							type="tel"
							placeholder="+7 (999) 999-99-99"
							class="~/md:~w-[250px]/[285px] text-sm leading-[16px] bg-transparent border-none outline-none text-white p-2 border-b border-white placeholder:text-white/50"
							@input="formatPhoneInput"
							maxlength="18"
						/>
					</div>
				</div>

				<div class="flex flex-col gap-[10px]">
					<label
						for="search"
						class="font-normal text-xs uppercase flex items-center gap-[10px] text-white"
					>
						Я ищу
						<div class="relative block group">
							<img
								class="cursor-pointer"
								src="/images/info.svg"
								alt="info"
							/>
							<div
								class="hidden absolute top-full left-1/2 transform-translate-x-1/2 px-3 py-[10px] normal-case rounded-[10px] bg-[rgba(255,255,255,0.9)] backdrop-blur-md w-[250px] text-text text-[14px] group-hover:block z-10"
							>
								Укажите необходимую запчасть. Если не знаете
								точного названия, напишите своими словами.
							</div>
						</div>
					</label>
					<div class="flex items-center border-b border-white">
						<img src="/images/search-detail.svg" alt="search" />
						<input
							id="search"
							v-model="formData.search"
							type="text"
							placeholder="Тормозные колодки"
							class="~/md:~w-[250px]/[285px] text-sm leading-[16px] bg-transparent border-none outline-none text-white p-2 border-b border-white placeholder:text-white/50"
							@input="clearErrors"
						/>
					</div>
				</div>

				<div
					class="w-full flex flex-col gap-[10px] border-b border-white pb-[13px]"
				>
					<label
						for="type"
						class="font-normal text-xs uppercase flex items-center gap-[10px] text-white"
					>
						Для автомобиля
						<div class="relative block group">
							<img
								class="cursor-pointer"
								src="/images/info.svg"
								alt="info"
							/>
							<div
								class="hidden absolute top-full left-1/2 transform -translate-x-1/2 px-3 py-[10px] normal-case rounded-[10px] bg-[rgba(255,255,255,0.9)] backdrop-blur-md w-[250px] text-text text-[14px] group-hover:block z-10"
							>
								По VIN автомобиля мы точно определим модель
								вашего авто и подберем только совместимые
								запчасти.
							</div>
						</div>
					</label>
					<div class="flex items-center w-full mt-[2px] md:mt-0">
						<BaseSelect
							v-model="formData.carType"
							:options="[
								{ id: 'vin', name: 'VIN' },
								{ id: 'kuzov', name: 'Номер кузова' },
								{ id: 'manual', name: 'Марка и модель' },
							]"
							placeholder="VIN, номер кузова или марка авто"
							placeholderClass="!text-white/50"
							arrowClass="!text-white"
							widthFull
							@select="handleSelectChange"
						/>
					</div>
				</div>

				<!-- Динамические поля для автомобиля -->
				<div v-if="showCarField === 'vin'" class="flex flex-col gap-[10px] car-field">
					<label
						for="vin"
						class="font-normal text-xs uppercase flex items-center gap-[10px] text-white"
					>
						VIN номер
						<div class="relative block group">
							<img
								class="cursor-pointer"
								src="/images/info.svg"
								alt="info"
							/>
							<div
								class="hidden absolute top-full left-1/2 transform -translate-x-1/2 px-3 py-[10px] normal-case rounded-[10px] bg-[rgba(255,255,255,0.9)] backdrop-blur-md w-[250px] text-text text-[14px] group-hover:block z-10"
							>
								VIN содержит 17 символов (буквы и цифры). 
								Находится на кузове, в документах или под капотом.
							</div>
						</div>
					</label>
					<div class="flex items-center border-b border-white">
						<img src="/images/search-detail.svg" alt="vin" class="w-5 h-5" />
						<input
							id="vin"
							v-model="formData.vin"
							type="text"
							placeholder="1HGBH41JXMN109186"
							class="~/md:~w-[250px]/[285px] text-sm leading-[17px] bg-transparent border-none outline-none text-white p-2 border-b border-white placeholder:text-white/50 font-mono tracking-wider"
							@input="handleVinInput"
							maxlength="17"
						/>
					</div>
					<div class="flex items-center justify-between text-xs">
						<span class="text-white/60">
							Введено: {{ formData.vin.length }}/17 символов
						</span>
						<span v-if="formData.vin.length === 17" class="text-green-400">
							✓ VIN готов
						</span>
						<span v-else-if="formData.vin.length > 0" class="text-yellow-400">
							⚠ Неполный VIN
						</span>
					</div>
				</div>

				<div v-if="showCarField === 'bodyNumber'" class="flex flex-col gap-[10px] car-field">
					<label
						for="bodyNumber"
						class="font-normal text-xs uppercase flex items-center gap-[10px] text-white"
					>
						Номер кузова
						<div class="relative block group">
							<img
								class="cursor-pointer"
								src="/images/info.svg"
								alt="info"
							/>
							<div
								class="hidden absolute top-full left-1/2 transform -translate-x-1/2 px-3 py-[10px] normal-case rounded-[10px] bg-[rgba(255,255,255,0.9)] backdrop-blur-md w-[250px] text-text text-[14px] group-hover:block z-10"
							>
								Номер кузова содержит 8-12 символов (буквы и цифры).
								Находится на кузове или в документах.
							</div>
						</div>
					</label>
					<div class="flex items-center border-b border-white">
						<img src="/images/search-detail.svg" alt="body" class="w-5 h-5" />
						<input
							id="bodyNumber"
							v-model="formData.bodyNumber"
							type="text"
							placeholder="ABC123456789"
							class="~/md:~w-[250px]/[285px] text-sm leading-[17px] bg-transparent border-none outline-none text-white p-2 border-b border-white placeholder:text-white/50 font-mono tracking-wider"
							@input="handleBodyNumberInput"
							maxlength="12"
						/>
					</div>
					<div class="flex items-center justify-between text-xs">
						<span class="text-white/60">
							Введено: {{ formData.bodyNumber.length }}/12 символов
						</span>
						<span v-if="formData.bodyNumber.length >= 8" class="text-green-400">
							✓ Номер готов
						</span>
						<span v-else-if="formData.bodyNumber.length > 0" class="text-yellow-400">
							⚠ Неполный номер
						</span>
					</div>
				</div>

				<div v-if="showCarField === 'brandModel'" class="flex flex-col gap-[10px] car-field">
					<label
						for="brandModel"
						class="font-normal text-xs uppercase flex items-center gap-[10px] text-white"
					>
						Марка и модель
						<div class="relative block group">
							<img
								class="cursor-pointer"
								src="/images/info.svg"
								alt="info"
							/>
							<div
								class="hidden absolute top-full left-1/2 transform -translate-x-1/2 px-3 py-[10px] normal-case rounded-[10px] bg-[rgba(255,255,255,0.9)] backdrop-blur-md w-[250px] text-text text-[14px] group-hover:block z-10"
							>
								Укажите марку и модель вашего автомобиля.
								Например: Toyota Camry, BMW X5, Lada Granta
							</div>
						</div>
					</label>
					<div class="flex items-center border-b border-white">
						<img src="/images/search-detail.svg" alt="brand" class="w-5 h-5" />
						<input
							id="brandModel"
							v-model="formData.brandModel"
							type="text"
							placeholder="Toyota Camry"
							class="~/md:~w-[250px]/[285px] text-sm leading-[17px] bg-transparent border-none outline-none text-white p-2 border-b border-white placeholder:text-white/50"
							@input="handleBrandModelInput"
						/>
					</div>
					<div class="flex items-center justify-between text-xs">
						<span class="text-white/60">
							Введите марку и модель
						</span>
						<span v-if="formData.brandModel.trim().length > 0" class="text-green-400">
							✓ Марка указана
						</span>
					</div>
				</div>
			</div>

			<!-- Сообщение об ошибке (только для ошибок) -->
			<div v-if="submitMessage && !submitMessage.includes('успешно')" class="w-full">
				<p class="text-sm p-3 rounded-lg border bg-red-100/90 text-red-800 border-red-300">
					{{ submitMessage }}
				</p>
			</div>

			<div
				class="w-full flex flex-col gap-[10px] xl:max-w-auto md:max-w-[317px] l:max-w-[480px] sm:gap-[5px]"
			>
				<button
					class="w-full flex justify-center items-center ~/md:~py-[16.5px]/[20px] ~/md:~px-[40px]/[55px] lg:px-[40px] lg:py-[20px] text-white bg-transparent outline-none border-2 border-white ~/md:~rounded-[8px]/[10px] gap-[5px] ~/md:~text-[14px]/[18px] ~/md:~leading-[16px]/[20px] font-normal uppercase cursor-pointer hover:opacity-70 transition-opacity duration-200 l:max-w-[480px] sm:max-w-[308px] disabled:opacity-50 disabled:cursor-not-allowed"
					type="submit"
					:disabled="isSubmitting"
				>
					<img
						src="/images/send-request.svg"
						alt="send"
						class="w-[19px] h-[19px]"
					/>
					{{ isSubmitting ? 'отправляется...' : 'отправить заявку' }}
				</button>

				<span class="text-white/80 text-xs leading-[1.42]">
					Отправляя свои данные, вы принимаете
					пользовательское соглашение
				</span>
			</div>
		</form>
		
		<!-- Красивый попап успеха -->
		<SuccessModal 
			:is-visible="showSuccessModal"
			@close="showSuccessModal = false"
		/>
	</section>
</template>

<style scoped>
/* Стили для моноширинного шрифта в VIN и номере кузова */
.font-mono {
  font-family: 'Courier New', Courier, monospace;
  letter-spacing: 0.1em;
}

/* Улучшенное отображение счетчика символов */
.text-white\/60 {
  color: rgba(255, 255, 255, 0.6);
}

/* Анимация появления полей */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Стили для полей ввода автомобиля */
.car-field {
  animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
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