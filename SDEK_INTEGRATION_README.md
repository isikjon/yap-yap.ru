# 🚚 Интеграция СДЭК в Vue.js фронтенд

## 📋 Описание

Данная интеграция позволяет использовать полноценный СДЭК виджет в Vue.js приложении, аналогично тому, как он работает в legacy PHP системе.

## ✨ Возможности

- **Выбор пунктов выдачи СДЭК** с интерактивной картой
- **Список пунктов выдачи** справа от карты
- **Попап с деталями** при выборе пункта
- **Интеграция с заказами** - данные СДЭК сохраняются в заказе
- **Адаптивный дизайн** для мобильных и десктопных устройств
- **Умное отображение карт** - Яндекс карта скрывается для СДЭК доставки
- **Информация о доставке** - готовность заказа и стоимость доставки от СДЭК

## 🏗️ Архитектура

### Компоненты

1. **`SdekWidget.vue`** - основной компонент СДЭК виджета
2. **`Cart.vue`** - страница корзины с интеграцией СДЭК
3. **`useDeliveryModes.ts`** - composable для работы с доставкой

### API Endpoints

- **`GET /?action=get_sdek_settings`** - получение настроек СДЭК
- **`POST /?action=set_obtaining_mode`** - установка способа доставки с данными СДЭК

## 🚀 Установка и настройка

### 1. Проверьте наличие СДЭК модуля

Убедитесь, что в папке `content/shop/obtaining_modes/sdek/` присутствуют файлы:
- `widget/widjet.js` - основной скрипт виджета
- `widget/scripts/style.css` - стили виджета
- `widget/scripts/service.php` - сервис для работы с API СДЭК

### 2. Настройте способ доставки в админке

В панели управления (`/cp/shop/logistics/sposoby-polucheniya/`) настройте способ доставки СДЭК:
- **Handler**: `sdek`
- **Caption**: `Доставка ТК СДЭК`
- **Available**: `1` (включен)

### 3. Настройте параметры СДЭК

В настройках способа доставки СДЭК укажите:
- **defaultCity** - город по умолчанию (рекомендуется: Москва)
- **cityFrom** - город отправления (рекомендуется: Москва)

**Важно:** По умолчанию установлен город "Москва" для корректной работы в вашем регионе.

## 📱 Использование

### В компоненте Cart.vue

```vue
<template>
  <!-- СДЭК виджет показывается только для СДЭК доставки -->
  <div v-if="selectedMode?.handler === 'sdek'" class="mt-[20px]">
    <div class="title text-[18px] md:text-[25px] mb-[20px]">
      Выберите пункт выдачи СДЭК
    </div>
    
    <SdekWidget 
      :settings="sdekSettings"
      @point-selected="onSdekPointSelected"
      @widget-ready="onSdekWidgetReady"
    />
    
    <!-- Блок с информацией о доставке СДЭК -->
    <div v-if="selectedSdekPoint" class="bg-[#F5F5F5] p-[15px] mt-[15px] rounded-[10px]">
      <div class="text-[#1B1B1B] mb-[10px]">
        <strong>Доставка:</strong> <span class="text-[#777]">{{ selectedMode?.name }}</span>
      </div>
      
      <div class="text-[#1B1B1B] mb-[10px]">
        <strong>Пункт выдачи:</strong> <span class="text-[#777]">{{ selectedSdekPoint.point_name }}</span>
      </div>
      
      <div class="text-[#1B1B1B] mb-[10px]">
        <strong>Готовность заказа:</strong> <span class="text-[#777]">{{ sdekOrderReadiness }}</span>
      </div>
      
      <div class="text-[#1B1B1B]">
        <strong>Стоимость доставки:</strong> <span class="text-[#777]">{{ sdekDeliveryCost }} ₽</span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import SdekWidget from "./SdekWidget.vue";

// Настройки СДЭК
const sdekSettings = ref<ISdekSettings>({
  defaultCity: 'Москва',
  cityFrom: 'Москва'
});

// Обработчик выбора пункта
const onSdekPointSelected = (point: ISdekPoint) => {
  console.log('Выбран пункт СДЭК:', point);
  // Сохраняем выбранный пункт
  selectedSdekPoint.value = point;
};
</script>
```

### В composable useDeliveryModes.ts

```typescript
const confirmSelection = async (deliveryAddress?: string, additionalParams?: Record<string, any>) => {
  // ... существующий код ...
  
  // Добавляем данные СДЭК, если выбран СДЭК
  if (selectedMode.value?.handler === 'sdek' && selectedSdekPoint.value) {
    request.additional_params = {
      ...request.additional_params,
      sdek_point_id: selectedSdekPoint.value.point_id,
      sdek_point_name: selectedSdekPoint.value.point_name,
      sdek_city: selectedSdekPoint.value.city,
      sdek_address: selectedSdekPoint.value.address,
      sdek_work_time: selectedSdekPoint.value.work_time,
      sdek_phone: selectedSdekPoint.value.phone
    };
  }
  
  // ... остальной код ...
};
```

## 🔧 Настройка API

### Добавьте endpoint в desktop.php

```php
if (isset($_GET['action']) && $_GET['action'] === 'get_sdek_settings') {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
    
    try {
        // Получаем настройки СДЭК из базы данных
        $sdek_query = $db_link->prepare('SELECT `parameters_values` FROM `shop_obtaining_modes` WHERE `handler` = ? AND `available` = 1 LIMIT 1;');
        $sdek_query->execute(array('sdek'));
        $sdek_record = $sdek_query->fetch();
        
        $settings = [];
        if ($sdek_record && !empty($sdek_record['parameters_values'])) {
            $settings = json_decode($sdek_record['parameters_values'], true);
        }
        
        // Значения по умолчанию
        $defaultSettings = [
            'defaultCity' => 'Москва',
            'cityFrom' => 'Москва'
        ];
        
        // Объединяем с настройками из БД
        $finalSettings = array_merge($defaultSettings, $settings);
        
        echo json_encode([
            'success' => true,
            'settings' => $finalSettings
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'get_sdek_settings_failed',
            'message' => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit();
}
```

## 📊 Типы TypeScript

```typescript
// СДЭК типы
export interface ISdekPoint {
  point_id: string;
  point_name: string;
  city: string;
  address: string;
  work_time: string;
  phone: string;
}

export interface ISdekSettings {
  defaultCity: string;
  cityFrom: string;
}

export interface ISdekSettingsResponse {
  success: boolean;
  settings: ISdekSettings;
  error?: string;
  message?: string;
}

// Расширяем существующие типы
declare global {
  interface Window {
    ISDEKWidjet: any;
  }
}
```

## 🎯 Результат

После интеграции пользователи смогут:

1. **Выбрать СДЭК** как способ доставки
2. **Увидеть карту** с пунктами выдачи СДЭК
3. **Выбрать пункт выдачи** из списка справа
4. **Получить попап** с деталями выбранного пункта
5. **Завершить оформление** заказа с сохранением данных СДЭК

## 🔍 Отладка

### Проверьте консоль браузера

- Убедитесь, что СДЭК виджет загружается без ошибок
- Проверьте, что API endpoint `get_sdek_settings` работает
- Убедитесь, что данные СДЭК передаются при создании заказа

### Проверьте сеть

- Убедитесь, что файлы СДЭК виджета загружаются
- Проверьте, что API запросы проходят успешно

## 🚨 Возможные проблемы

1. **Виджет не загружается** - проверьте пути к файлам СДЭК
2. **Карта пустая** - убедитесь, что API СДЭК работает
3. **Ошибки CORS** - проверьте заголовки в API endpoint
4. **Данные не сохраняются** - проверьте передачу данных в `additional_params`

## 📞 Поддержка

При возникновении проблем:
1. Проверьте консоль браузера
2. Проверьте логи сервера
3. Убедитесь, что все файлы СДЭК присутствуют
4. Проверьте настройки в админке
