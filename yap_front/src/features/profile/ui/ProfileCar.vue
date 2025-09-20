<template>
  <div class="p-5 border border-grey-300 rounded-2xl">
    <div class="mb-8 md:mb-0 flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-2xl font-bold text-blue md:mb-8">{{ car.caption }}</h2>
      <div class="md:hidden flex items-center gap-2">
        <!-- <div
          class="flex flex-col items-center justify-center py-1 px-0.5 border border-grey-700 rounded-lg"
        >
          <Icon icon="BOX" class="w-5 h-5" color="#777777" />
          <div class="lowercase text-xs text-grey-700">Заказы</div>
        </div>
        <div
          class="flex flex-col items-center justify-center py-1 px-0.5 border border-grey-700 rounded-lg"
        >
          <Icon icon="CHAT" class="w-5 h-5" />
          <div class="lowercase text-xs text-grey-700">Запрос</div>
        </div> -->
        <button
          class="flex flex-col items-center justify-center py-1 px-0.5 border border-grey-700 rounded-lg transition-colors group"
          :class="{
            'hover:bg-blue hover:text-white cursor-pointer': car.has_to_link && car.to_link,
            'opacity-50 cursor-not-allowed': !car.has_to_link || !car.to_link
          }"
          @click="openToCatalog"
          :disabled="!car.has_to_link || !car.to_link"
        >
          <Icon icon="INSTRUMENTS" class="w-5 h-5 group-hover:text-white transition-colors" />
          <div class="lowercase text-xs text-grey-700 group-hover:text-white transition-colors">Каталог ТО</div>
        </button>
      </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-7 gap-y-3.5">
      <div
        v-for="field in displayFields"
        :key="field"
        class="w-full border-b border-grey-300 pb-2"
      >
        <div class="flex w-full justify-between items-center gap-2">
          <span class="text-sm md:text-base text-grey-700">{{
            getFieldLabel(field)
          }}</span>
          <span class="text-sm md:text-base text-black">{{ getFieldValue(field) }}</span>
        </div>
      </div>
    </div>
    
    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
      <div class="flex flex-wrap justify-center gap-4">
        <BaseButton 
          class="md:w-[150px] !bg-black" 
          :disabled="loading"
          @click="emit('edit', car)"
        >
          <span class="text-white">Редактировать</span>
        </BaseButton>
        <BaseButton 
          class="md:w-[150px] !bg-transparent border border-black"
          :disabled="loading"
          @click="handleDelete"
        >
          <span class="text-black">Удалить</span>
        </BaseButton>
      </div>
      <div class="hidden md:flex items-center gap-2">
        <!-- <div
          class="h-[57px] box-border flex flex-col items-center justify-center py-2.5 px-1.5 border border-grey-700 rounded-lg"
        >
          <Icon icon="BOX" class="w-7 h-7" color="#777777" />
          <div class="uppercase text-xs text-grey-700">Заказы</div>
        </div>
        <div
          class="h-[57px] box-border flex flex-col items-center justify-center py-2.5 px-1.5 border border-grey-700 rounded-lg"
        >
          <Icon icon="CHAT" class="w-7 h-7" />
          <div class="uppercase text-xs text-grey-700">Запрос</div>
        </div> -->
        <button
          class="h-[57px] box-border flex flex-col items-center justify-center py-2.5 px-1.5 border border-grey-700 rounded-lg hover:bg-blue hover:text-white transition-colors cursor-pointer group"
          v-if="car.has_to_link && car.to_link"
          @click="openToCatalog"
          >
          <Icon icon="INSTRUMENTS" class="w-7 h-7 group-hover:text-white transition-colors" />
          <div class="uppercase text-xs text-grey-700 group-hover:text-white transition-colors">Каталог ТО</div>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import { useRouter } from "vue-router";
import { BaseButton, Icon } from "@/shared/ui";
import { useGarage } from "@/shared/composables";
import type { ICar } from "@/shared/types";

const props = defineProps<{
  car: ICar;
}>();

const emit = defineEmits<{
  edit: [ICar];
  delete: [number];
}>();

const { deleteCar } = useGarage();
const router = useRouter();
const loading = ref(false);

const displayFields = [
  "marka",
  "model", 
  "year",
  "body_type",
  "engine_value",
  "fuel_type",
  "transmission",
  "wheel",
  "color",
  "country",
  "vin",
  "frame"
] as const;

const getFieldLabel = (field: keyof ICar): string => {
  const fieldMap: Record<keyof ICar, string> = {
    id: "ID",
    caption: "Название",
    marka: "Марка",
    model: "Модель",
    year: "Год выпуска",
    body_type: "Тип кузова",
    engine_value: "Объем двигателя",
    fuel_type: "Тип топлива",
    vin: "VIN номер",
    frame: "Номер кузова",
    color: "Цвет",
    country: "Страна сборки",
    wheel: "Расположение руля",
    transmission: "Тип КПП",
    note: "Примечание",
    active: "Активный",
    to_link: "Привязка к ТО",
    has_to_link: "Есть привязка к ТО"
  };

  return fieldMap[field] || field;
};

const getFieldValue = (field: keyof ICar): string => {
  const value = props.car[field];
  
  if (value === undefined || value === null || value === '') {
    return '—';
  }
  
  switch (field) {
    case 'fuel_type':
      return value === 'gas' ? 'Бензин' : value === 'disel' ? 'Дизель' : String(value);
    case 'wheel':
      return value === 'left' ? 'Левый руль' : value === 'right' ? 'Правый руль' : String(value);
    case 'transmission':
      return value === 'akpp' ? 'АКПП' : value === 'mkpp' ? 'МКПП' : value === 'robot' ? 'Робот' : String(value);
    case 'engine_value':
      return value ? `${value}л` : '—';
    default:
      return String(value);
  }
};

const openToCatalog = () => {
  if (!props.car.has_to_link || !props.car.to_link) {
    console.warn('Car does not have TO link data');
    return;
  }

  const toLink = props.car.to_link;
  
  const params: any = {};
  
  if (toLink.mark_id !== undefined) {
    params.to_mark_id = toLink.mark_id.toString();
  }
  if (toLink.model_id !== undefined) {
    params.to_model_id = toLink.model_id.toString();
  }
  if (toLink.model_type_id !== undefined) {
    params.to_type_id = toLink.model_type_id.toString();
  }
  
  params.limit = '8';
  
  console.log('Navigating to TO catalog with params:', params);
  
  router.push({
    name: 'ToCatalogProducts',
    query: params
  });
};

const handleDelete = async () => {
  loading.value = true;
  
  try {
    const response = await deleteCar(props.car.id);
    
    if (response) {
      emit('delete', props.car.id);
    }
  } catch (error) {
    console.error('Error deleting car:', error);
  } finally {
    loading.value = false;
  }
};
</script>
