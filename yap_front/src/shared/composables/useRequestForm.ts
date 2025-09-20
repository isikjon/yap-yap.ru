import { ref } from 'vue';

// Типы для заявок
export interface IRequestFormData {
  phone: string;
  message?: string;
  source?: string;
  carInfo?: string;
}

export interface IRequestFormState {
  isSubmitting: boolean;
  submitMessage: string;
  isSuccess: boolean;
  errors: Record<string, string>;
}

// Универсальный composable для работы с заявками
export const useRequestForm = () => {
  // Состояние формы
  const state = ref<IRequestFormState>({
    isSubmitting: false,
    submitMessage: '',
    isSuccess: false,
    errors: {}
  });

  // Функция для логирования с временем
  const timestamp = () => {
    const now = new Date();
    const time = now.toLocaleTimeString('ru-RU', { 
      hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit'
    } as any);
    const ms = now.getMilliseconds().toString().padStart(3, '0');
    return `${time}.${ms}`;
  };

  // Получение CSRF токена
  const getCSRFToken = (): string => {
    const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (metaToken) {
      console.log(`🔑 [${timestamp()}] CSRF токен найден в meta теге`);
      return metaToken;
    }
    
    // Резервный токен
    const fallbackToken = Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
    console.warn(`⚠️ [${timestamp()}] CSRF токен не найден, используем резервный:`, fallbackToken);
    return fallbackToken;
  };

  // Валидация российского номера телефона
  const validatePhone = (phone: string): boolean => {
    if (!phone || phone.trim() === '') {
      console.log(`❌ [${timestamp()}] Телефон пустой`);
      return false;
    }

    // Убираем все символы кроме цифр и +
    const cleanPhone = phone.replace(/[^\d+]/g, '');
    console.log(`🔍 [${timestamp()}] Очищенный телефон:`, cleanPhone);
    
    // Проверяем российские номера: +7XXXXXXXXXX или 8XXXXXXXXXX
    const phoneRegex = /^(\+7|8)\d{10}$/;
    const isValid = phoneRegex.test(cleanPhone);
    
    console.log(`✅ [${timestamp()}] Валидация телефона:`, isValid ? 'УСПЕХ' : 'ОШИБКА');
    return isValid;
  };

  // Форматирование телефона для отправки
  const formatPhoneForSubmit = (phone: string): string => {
    let clean = phone.replace(/[^\d+]/g, '');
    
    // Заменяем 8 на +7 в начале
    if (clean.startsWith('8')) {
      clean = '+7' + clean.substring(1);
    }
    
    console.log(`📞 [${timestamp()}] Форматированный телефон для отправки:`, clean);
    return clean;
  };

  // Применение маски российского номера при вводе
  const applyPhoneMask = (value: string): string => {
    // Удаляем все символы кроме цифр
    let cleaned = value.replace(/\D/g, '');
    
    // Если начинается с 7, добавляем +
    if (cleaned.startsWith('7')) {
      cleaned = '+7' + cleaned.substring(1);
    }
    // Если начинается с 8, заменяем на +7
    else if (cleaned.startsWith('8')) {
      cleaned = '+7' + cleaned.substring(1);
    }
    // Если пустое или начинается не с 7/8, добавляем +7
    else if (cleaned.length > 0 && !cleaned.startsWith('7') && !cleaned.startsWith('8')) {
      cleaned = '+7' + cleaned;
    }
    // Если пустое, начинаем с +7
    else if (cleaned.length === 0) {
      cleaned = '+7';
    }

    // Применяем маску: +7 (XXX) XXX-XX-XX
    if (cleaned.length >= 2) {
      let formatted = cleaned.substring(0, 2); // +7
      
      if (cleaned.length > 2) {
        formatted += ' (' + cleaned.substring(2, 5); // +7 (XXX
        
        if (cleaned.length > 5) {
          formatted += ') ' + cleaned.substring(5, 8); // +7 (XXX) XXX
          
          if (cleaned.length > 8) {
            formatted += '-' + cleaned.substring(8, 10); // +7 (XXX) XXX-XX
            
            if (cleaned.length > 10) {
              formatted += '-' + cleaned.substring(10, 12); // +7 (XXX) XXX-XX-XX
            }
          }
        }
      }
      
      console.log(`🎭 [${timestamp()}] Применена маска телефона:`, value, '->', formatted);
      return formatted;
    }
    
    return cleaned;
  };

  // Валидация формы
  const validateForm = (formData: IRequestFormData): boolean => {
    state.value.errors = {};
    let isValid = true;

    console.log(`🔍 [${timestamp()}] Начинаем валидацию формы:`, formData);

    // Проверка телефона
    if (!formData.phone || formData.phone.trim() === '') {
      state.value.errors.phone = 'Пожалуйста, укажите номер телефона';
      isValid = false;
      console.log(`❌ [${timestamp()}] Ошибка валидации: телефон пустой`);
    } else if (!validatePhone(formData.phone)) {
      state.value.errors.phone = 'Пожалуйста, введите корректный номер телефона в формате +7 (XXX) XXX-XX-XX';
      isValid = false;
      console.log(`❌ [${timestamp()}] Ошибка валидации: некорректный формат телефона`);
    }

    console.log(`✅ [${timestamp()}] Результат валидации формы:`, isValid ? 'УСПЕХ' : 'ЕСТЬ ОШИБКИ');
    return isValid;
  };

  // Отправка заявки
  const submitRequest = async (formData: IRequestFormData): Promise<boolean> => {
    console.log(`🚀 [${timestamp()}] ========== НАЧАЛО ОТПРАВКИ ЗАЯВКИ ==========`);
    console.log(`📋 [${timestamp()}] Данные формы:`, formData);

    if (state.value.isSubmitting) {
      console.log(`⏳ [${timestamp()}] Заявка уже отправляется, пропускаем`);
      return false;
    }

    // Сброс состояния
    state.value.isSubmitting = true;
    state.value.submitMessage = '';
    state.value.isSuccess = false;
    state.value.errors = {};

    // Валидация
    if (!validateForm(formData)) {
      state.value.isSubmitting = false;
      console.log(`❌ [${timestamp()}] Валидация не пройдена, отправка отменена`);
      return false;
    }

    try {
      // Подготовка данных для отправки
      const submitData = {
        action: 'submit_request_form',
        phone: formatPhoneForSubmit(formData.phone),
        message: formData.message || '',
        source: formData.source || 'website',
        car_info: formData.carInfo || '',
        csrf_token: getCSRFToken(),
        timestamp: new Date().toISOString()
      };

      console.log(`📡 [${timestamp()}] Отправляем запрос на /ajax_forms.php с данными:`, submitData);

      const startTime = performance.now();
      
      // ОСНОВНОЙ ФАЙЛ: Используем ajax_forms.php для реальной отправки email (без CMS ядра)
      const urlParams = new URLSearchParams(submitData);
      const response = await fetch(`/ajax_forms.php?${urlParams.toString()}`, {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const endTime = performance.now();
      const duration = (endTime - startTime).toFixed(2);
      
      console.log(`📨 [${timestamp()}] Ответ получен за ${duration}ms, статус:`, response.status);

      // Проверяем тип контента
      const contentType = response.headers.get('content-type');
      console.log(`🔍 [${timestamp()}] Content-Type ответа:`, contentType);

      let result;
      
      if (!contentType || !contentType.includes('application/json')) {
        const textResponse = await response.text();
        console.log(`📄 [${timestamp()}] Получен не-JSON ответ:`, textResponse.substring(0, 500));
        
        // Пытаемся найти JSON в ответе
        const jsonMatch = textResponse.match(/\{.*\}/);
        if (jsonMatch) {
          try {
            result = JSON.parse(jsonMatch[0]);
            console.log(`✅ [${timestamp()}] JSON извлечен из ответа:`, result);
          } catch (e) {
            console.error(`❌ [${timestamp()}] Ошибка парсинга извлеченного JSON:`, e);
            throw new Error('Сервер вернул некорректный ответ');
          }
        } else {
          throw new Error('Сервер вернул некорректный ответ (нет JSON)');
        }
      } else {
        result = await response.json();
        console.log(`📋 [${timestamp()}] JSON ответ:`, result);
      }

      if (response.ok && result.success) {
        // Успешная отправка
        state.value.isSuccess = true;
        state.value.submitMessage = result.message || 'Заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.';
        
        console.log(`🎉 [${timestamp()}] ЗАЯВКА УСПЕШНО ОТПРАВЛЕНА:`, state.value.submitMessage);
        
        // Автоматически убираем сообщение через 5 секунд
        setTimeout(() => {
          state.value.submitMessage = '';
          state.value.isSuccess = false;
        }, 5000);
        
        return true;
        
      } else {
        // Ошибка от сервера
        const errorMessage = result.error || 'Произошла ошибка при отправке заявки. Попробуйте еще раз.';
        state.value.submitMessage = errorMessage;
        
        console.log(`❌ [${timestamp()}] ОШИБКА ОТ СЕРВЕРА:`, errorMessage);
        
        if (result.debug) {
          console.log(`🐛 [${timestamp()}] Debug информация:`, result.debug);
        }
        
        return false;
      }

    } catch (error) {
      console.error(`💥 [${timestamp()}] КРИТИЧЕСКАЯ ОШИБКА при отправке заявки:`, error);
      
      let errorMessage = 'Произошла ошибка при отправке заявки. Попробуйте еще раз.';
      
      if (error instanceof Error) {
        if (error.message.includes('некорректный ответ')) {
          errorMessage = 'Сервер вернул некорректный ответ. Проверьте настройки сервера.';
        } else if (error.name === 'TypeError' && error.message.includes('Failed to fetch')) {
          errorMessage = 'Ошибка подключения к серверу. Проверьте интернет-соединение.';
        } else if (error.message.includes('нет JSON')) {
          errorMessage = 'Сервер не готов обрабатывать заявки. Попробуйте позже.';
        }
      }
      
      state.value.submitMessage = errorMessage;
      console.log(`🚨 [${timestamp()}] Итоговое сообщение об ошибке:`, errorMessage);
      
      return false;
      
    } finally {
      state.value.isSubmitting = false;
      console.log(`🏁 [${timestamp()}] ========== КОНЕЦ ОТПРАВКИ ЗАЯВКИ ==========`);
    }
  };

  return {
    state,
    submitRequest,
    validatePhone,
    applyPhoneMask,
    formatPhoneForSubmit,
    validateForm,
    timestamp
  };
};
