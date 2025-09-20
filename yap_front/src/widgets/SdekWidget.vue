<template>
  <div class="sdek-widget-container">
    <!-- Индикатор загрузки -->
    <div v-if="loading" class="flex justify-center items-center h-[200px]">
      <BaseLoader size="large" show-text text="Загрузка пунктов выдачи СДЭК..." />
    </div>
    
    <!-- Ошибка загрузки -->
    <div v-else-if="error" class="p-4 text-center text-red-500">
      {{ error }}
    </div>
    
    <!-- СДЭК виджет -->
    <div v-else>
      <div id="sdek_widget" style="height: 600px;" class="w-full"></div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { BaseLoader } from '@/shared/ui';
import type { ISdekPoint, ISdekSettings } from '@/shared/types';

interface Props {
  settings?: ISdekSettings;
}

interface Emits {
  (e: 'point-selected', point: ISdekPoint): void;
  (e: 'widget-ready'): void;
}

const props = withDefaults(defineProps<Props>(), {
  settings: () => ({
    defaultCity: 'Таганрог',
    cityFrom: 'Таганрог'
  })
});

const emit = defineEmits<Emits>();

const loading = ref(false);
const error = ref<string | null>(null);
const widget = ref<any>(null);

// Инициализация СДЭК виджета
const initWidget = async () => {
  loading.value = true;
  error.value = null;
  
  try {
    // Загружаем CSS для СДЭК виджета
    await loadSdekStyles();
    
    // Загружаем JS для СДЭК виджета
    await loadSdekScript();
    
    // Инициализируем виджет
    await createWidgetInstance();
    
  } catch (err) {
    error.value = 'Ошибка загрузки СДЭК виджета';
    console.error('SDEK widget error:', err);
  } finally {
    loading.value = false;
  }
};

const loadSdekStyles = async () => {
  if (!document.querySelector('#sdek-widget-css')) {
    const link = document.createElement('link');
    link.id = 'sdek-widget-css';
    link.rel = 'stylesheet';
    link.href = '/content/shop/obtaining_modes/sdek/widget/scripts/style.css';
    
    return new Promise((resolve, reject) => {
      link.onload = resolve;
      link.onerror = reject;
      document.head.appendChild(link);
    });
  }
};

const loadSdekScript = async () => {
  if (!window.ISDEKWidjet) {
    return new Promise((resolve, reject) => {
      const script = document.createElement('script');
      script.src = '/content/shop/obtaining_modes/sdek/widget/widjet.js';
      script.onload = resolve;
      script.onerror = reject;
      document.head.appendChild(script);
    });
  }
};

const createWidgetInstance = async () => {
  if (!window.ISDEKWidjet) {
    throw new Error('СДЭК виджет не загружен');
  }
  
  // Принудительно устанавливаем Москву, если настройки не загрузились
  const city = props.settings?.defaultCity || 'Москва';
  const cityFrom = props.settings?.cityFrom || 'Москва';
  
  console.log('🏗️ Создаем СДЭК виджет с настройками:', {
    defaultCity: city,
    cityFrom: cityFrom,
    props: props.settings
  });
  
  // Создаем экземпляр виджета
  widget.value = new window.ISDEKWidjet({
    showWarns: true,
    showErrors: true,
    showLogs: true,
    hideMessages: false,
    path: '/content/shop/obtaining_modes/sdek/widget/scripts/',
    choose: true,
    popup: true,
    country: 'Россия',
    defaultCity: city,
    cityFrom: cityFrom,
    link: 'sdek_widget',
    hidedress: true,
    hidecash: true,
    hidedelt: true,
    onReady: onWidgetReady,
    onChoose: onPointChoose
  });
  
  console.log('✅ СДЭК виджет создан с городом:', city);
};

const onWidgetReady = () => {
  console.log('СДЭК виджет готов');
  
  // Устанавливаем ширину виджета
  const widgetElement = document.getElementById('sdek_widget');
  if (widgetElement) {
    widgetElement.style.width = '100%';
  }
  
  emit('widget-ready');
};

const onPointChoose = (pointData: any) => {
  console.log('Выбран пункт СДЭК:', pointData);
  
  const selectedPoint: ISdekPoint = {
    point_id: pointData.id,
    point_name: pointData.PVZ.Name,
    city: pointData.cityName,
    address: pointData.PVZ.Address,
    work_time: pointData.PVZ.WorkTime,
    phone: pointData.PVZ.Phone
  };
  
  emit('point-selected', selectedPoint);
};

// Следим за изменением настроек
watch(() => props.settings, () => {
  if (widget.value) {
    // Пересоздаем виджет при изменении настроек
    initWidget();
  }
}, { deep: true });

onMounted(() => {
  initWidget();
});

onUnmounted(() => {
  // Очищаем виджет при размонтировании
  if (widget.value) {
    widget.value = null;
  }
});
</script>

<style scoped>
.sdek-widget-container {
  width: 100%;
}
</style>
