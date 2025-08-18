<template>
  <section class="mt-[60px] lg:mt-[120px] m:pr-0 md:~md/lg:~px-[24px]/[100px] lg:~lg:~px-[100px]/[480px] l:pl-[185px] l:pr-[154px] l:mt-[138px] max-w-[1920px] xl:mx-auto xl:w-[1920px]">
    <form 
      @submit="handleSubmit"
      class="moon-border border border-white pt-[30px] pb-[22px] px-[15px] m:pl-[24px] md:p-[50px] m:py-[40px] lg:p-[50px] xl:p-[65px] bg-cover bg-no-repeat flex flex-col items-start justify-center gap-[30px] h-[454px] m:h-[550px] xl:h-[800px] l:h-[700px] md:h-auto lg:h-auto w-full rounded-[15px] md:rounded-[30px]"
      :style="{ backgroundImage: 'url(\"/images/form-image.png\")' }"
    >
      <h2 class="title tracking-wider text-white lg:text-[50px] xl:text-[69px] l:text-[64px] text-[25px]">
        Есть вопросы?
      </h2>
      
      <div class="w-full flex flex-col ~/md:~gap-[15px]/[30px] xl:gap-[65px] l:max-w-[480px] md:max-w-[317px] sm:max-w-[290px]">
        
        <!-- Поле телефона -->
        <div class="flex flex-col gap-[10px]">
          <label 
            for="phone" 
            class="font-normal text-xs leading-[1] tracking-wide uppercase flex items-center gap-[10px] text-white"
          >
            Мой Телефон
            <div class="relative block group">
              <img class="cursor-pointer" :src="infoIcon" alt="info">
              <div class="hidden absolute top-full left-1/2 transform -translate-x-1/2 px-3 py-[10px] normal-case rounded-[10px] bg-[rgba(255,255,255,0.9)] backdrop-blur-md w-[250px] text-text text-[14px] group-hover:block z-10">
                Если укажете только телефон, эксперт перезвонит и уточнит подробности в разговоре.
              </div>
            </div>
          </label>
          <div class="flex items-center border-b border-white">
            <img :src="phoneIcon" alt="phone">
            <input 
              id="phone" 
              v-model="formData.phone"
              type="tel" 
              placeholder="+7 999 999-99-99" 
              class="~/md:~w-[250px]/[285px] text-sm leading-[16px] bg-transparent border-none outline-none text-white p-2 placeholder:text-white/50"
              :class="{ '!border-red-500': errors.phone }"
              @input="clearError('phone')"
            >
          </div>
          <span v-if="errors.phone" class="text-red-400 text-xs">{{ errors.phone }}</span>
        </div>

        <!-- Поле поиска -->
        <div class="flex flex-col gap-[10px]">
          <label 
            for="search" 
            class="font-normal text-xs uppercase flex items-center gap-[10px] text-white"
          >
            Я ищу
            <div class="relative block group">
              <img class="cursor-pointer" :src="infoIcon" alt="info">
              <div class="hidden absolute top-full left-1/2 transform -translate-x-1/2 px-3 py-[10px] normal-case rounded-[10px] bg-[rgba(255,255,255,0.9)] backdrop-blur-md w-[250px] text-text text-[14px] group-hover:block z-10">
                Укажите необходимую запчасть. Если не знаете точного названия, напишите своими словами.
              </div>
            </div>
          </label>
          <div class="flex items-center border-b border-white">
            <img :src="searchIcon" alt="search">
            <input 
              id="search" 
              v-model="formData.searchQuery"
              type="text" 
              placeholder="Тормозные колодки" 
              class="~/md:~w-[250px]/[285px] text-sm leading-[16px] bg-transparent border-none outline-none text-white p-2 placeholder:text-white/50"
              :class="{ '!border-red-500': errors.searchQuery }"
              @input="clearError('searchQuery')"
            >
          </div>
          <span v-if="errors.searchQuery" class="text-red-400 text-xs">{{ errors.searchQuery }}</span>
        </div>

        <!-- Выбор типа автомобиля -->
        <div class="w-full flex flex-col gap-[10px] border-b border-white pb-[13px]">
          <label 
            for="carType" 
            class="font-normal text-xs uppercase flex items-center gap-[10px] text-white"
          >
            Для автомобиля
            <div class="relative block group">
              <img class="cursor-pointer" :src="infoIcon" alt="info">
              <div class="hidden absolute top-full left-1/2 transform -translate-x-1/2 px-3 py-[10px] normal-case rounded-[10px] bg-[rgba(255,255,255,0.9)] backdrop-blur-md w-[250px] text-text text-[14px] group-hover:block z-10">
                По VIN автомобиля мы точно определим модель вашего авто и подберем только совместимые запчасти.
              </div>
            </div>
          </label>
          <div class="flex items-center w-full mt-[2px] md:mt-0">
            <BaseSelect
              v-model="formData.carType"
              :options="carTypeOptions"
              placeholder="VIN или номер кузова"
              placeholder-class="!text-white/50"
              arrow-class="!text-white"
              width-full
              @update:modelValue="clearError('carType')"
            />
          </div>
          <span v-if="errors.carType" class="text-red-400 text-xs">{{ errors.carType }}</span>
        </div>
        
        <!-- Поле для VIN/номера кузова -->
        <div v-if="formData.carType" class="flex flex-col gap-[10px]">
          <label 
            :for="formData.carType" 
            class="font-normal text-xs uppercase flex items-center gap-[10px] text-white"
          >
            {{ formData.carType === 'vin' ? 'VIN номер' : 'Номер кузова' }}
          </label>
          <div class="flex items-center border-b border-white">
            <input 
              :id="formData.carType"
              v-model="formData.carIdentifier"
              type="text" 
              :placeholder="formData.carType === 'vin' ? 'WVWZZZ1JZ3W386752' : '12345678'"
              class="~/md:~w-[250px]/[285px] text-sm leading-[16px] bg-transparent border-none outline-none text-white p-2 w-full placeholder:text-white/50"
              @input="clearError('carIdentifier')"
            >
          </div>
          <span v-if="errors.carIdentifier" class="text-red-400 text-xs">{{ errors.carIdentifier }}</span>
        </div>
      </div>

      <!-- Кнопка отправки и согласие -->
      <div class="w-full flex flex-col gap-[10px] xl:max-w-auto md:max-w-[317px] l:max-w-[480px] sm:gap-[5px]">
        <button 
          type="submit" 
          :disabled="isSubmitting"
          class="w-full flex justify-center items-center ~/md:~py-[16.5px]/[20px] ~/md:~px-[40px]/[55px] lg:px-[40px] lg:py-[20px] text-white bg-transparent outline-none border-2 border-white ~/md:~rounded-[8px]/[10px] gap-[5px] ~/md:~text-[14px]/[18px] ~/md:~leading-[16px]/[20px] font-normal uppercase cursor-pointer hover:opacity-70 transition-opacity duration-200 l:max-w-[480px] sm:max-w-[308px] disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <img v-if="!isSubmitting" :src="sendIcon" alt="send" class="w-[19px] h-[19px]">
          <div v-else class="w-[19px] h-[19px] border-2 border-white border-t-transparent rounded-full animate-spin"></div>
          {{ isSubmitting ? 'отправляется...' : 'отправить заявку' }}
        </button>
        <span class="text-white/80 text-xs leading-[1.42]">
          Отправляя свои данные, вы принимаете<br>
          пользовательское соглашение
        </span>
      </div>

      <!-- Сообщения об успехе/ошибке -->
      <div v-if="submitMessage.text" class="w-full">
        <div 
          :class="[
            'p-4 rounded-lg text-sm',
            submitMessage.type === 'success' ? 'bg-green-500/20 text-green-300 border border-green-500/30' : 'bg-red-500/20 text-red-300 border border-red-500/30'
          ]"
        >
          {{ submitMessage.text }}
        </div>
      </div>
    </form>
  </section>
</template>

<script setup>
import { ref, reactive } from 'vue'
import BaseSelect from './BaseSelect.vue'

// Импорт изображений
const infoIcon = '/images/info.svg'
const phoneIcon = '/images/phone-icon.svg'
const searchIcon = '/images/search-detail.svg'
const sendIcon = '/images/send-request.svg'

// Реактивные данные формы
const formData = reactive({
  phone: '',
  searchQuery: '',
  carType: '',
  carIdentifier: ''
})

// Опции для селекта
const carTypeOptions = [
  { id: 'vin', name: 'VIN' },
  { id: 'kuzov', name: 'Номер кузова' }
]

// Ошибки валидации
const errors = reactive({
  phone: '',
  searchQuery: '',
  carType: '',
  carIdentifier: ''
})

// Состояние отправки
const isSubmitting = ref(false)
const submitMessage = reactive({
  text: '',
  type: '' // 'success' или 'error'
})

// Функция очистки ошибки
const clearError = (field) => {
  errors[field] = ''
  if (submitMessage.text) {
    submitMessage.text = ''
    submitMessage.type = ''
  }
}

// Валидация телефона
const validatePhone = (phone) => {
  const phoneRegex = /^[\+]?[1-9][\d]{10,14}$/
  return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''))
}

// Валидация VIN
const validateVIN = (vin) => {
  return /^[A-HJ-NPR-Z0-9]{17}$/i.test(vin)
}

// Валидация формы
const validateForm = () => {
  let isValid = true

  // Очистка всех ошибок
  Object.keys(errors).forEach(key => errors[key] = '')

  // Проверка телефона
  if (!formData.phone.trim()) {
    errors.phone = 'Укажите номер телефона'
    isValid = false
  } else if (!validatePhone(formData.phone)) {
    errors.phone = 'Укажите корректный номер телефона'
    isValid = false
  }

  // Проверка поискового запроса
  if (!formData.searchQuery.trim()) {
    errors.searchQuery = 'Укажите что ищете'
    isValid = false
  }

  // Проверка типа автомобиля
  if (!formData.carType) {
    errors.carType = 'Выберите тип идентификации автомобиля'
    isValid = false
  }

  // Проверка VIN/номера кузова (опционально)
  if (formData.carType === 'vin' && formData.carIdentifier && !validateVIN(formData.carIdentifier)) {
    errors.carIdentifier = 'VIN должен содержать 17 символов (латинские буквы и цифры)'
  }

  return isValid
}

// Обработка отправки формы
const handleSubmit = async (event) => {
  event.preventDefault()
  
  // Очищаем предыдущие сообщения
  submitMessage.text = ''
  submitMessage.type = ''
  
  // Валидация
  if (!validateForm()) {
    return
  }

  isSubmitting.value = true

  try {
    // Отправляем данные на сервер
    const response = await fetch('/question-form.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        phone: formData.phone,
        searchQuery: formData.searchQuery,
        carType: formData.carType,
        carIdentifier: formData.carIdentifier,
        timestamp: new Date().toISOString(),
        userAgent: navigator.userAgent,
        url: window.location.href
      })
    })

    const result = await response.json()

    if (response.ok && result.success) {
      submitMessage.text = 'Заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.'
      submitMessage.type = 'success'
      
      // Очищаем форму
      formData.phone = ''
      formData.searchQuery = ''
      formData.carType = ''
      formData.carIdentifier = ''
    } else {
      throw new Error(result.message || 'Ошибка сервера')
    }
    
  } catch (error) {
    console.error('Ошибка отправки формы:', error)
    submitMessage.text = 'Произошла ошибка при отправке заявки. Попробуйте еще раз или свяжитесь с нами по телефону.'
    submitMessage.type = 'error'
  } finally {
    isSubmitting.value = false
  }
}
</script>