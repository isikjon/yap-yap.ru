<template>
  <div class="w-full">
    <div class="flex items-center justify-between mb-8">
      <h2 class="text-2xl font-bold" :class="{ '!text-blue': car }">
        {{ car ? car.caption : "Данные автомобиля" }}
      </h2>
      <div v-if="car" class="flex items-center cursor-pointer gap-1" @click="handleDelete">
        <span class="text-sm text-grey-700">Удалить авто</span>
        <Icon icon="CLOSE" />
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-7 gap-y-3.5">
      <div class="w-full">
        <BaseInput
          placeholder="Назовите автомобиль"
          v-model="formData.caption"
        />
      </div>

      <div class="w-full">
        <BaseInput
          placeholder="Марка автомобиля"
          v-model="formData.marka"
        />
      </div>

      <div class="w-full">
        <BaseInput
          placeholder="Модель"
          v-model="formData.model"
        />
      </div>

      <div class="w-full">
        <BaseInput
          placeholder="Год выпуска"
          v-model="formData.year"
        />
      </div>

      <div class="w-full">
        <BaseSelect
          placeholder="Кузов"
          :options="selectOptions.bodyTypes"
          v-model="formData.body_type"
          class="border-b border-white border-b-grey-700 pl-1 h-8 !text-initial [&_button_span]:text-base"
        />
      </div>

      <div class="w-full">
        <BaseSelect
          placeholder="Литраж двигателя"
          :options="selectOptions.engineValues"
          v-model="formData.engine_value"
          class="border-b border-white border-b-grey-700 pl-1 h-8 !text-initial [&_button_span]:text-base"
        />
      </div>

      <div class="w-full">
        <BaseSelect
          placeholder="Тип топлива"
          :options="selectOptions.fuelTypes"
          v-model="formData.fuel_type"
          class="border-b border-white border-b-grey-700 pl-1 h-8 !text-initial [&_button_span]:text-base"
        />
      </div>

      <div class="w-full">
        <BaseInput
          placeholder="VIN"
          v-model="formData.vin"
        />
      </div>

      <div class="w-full">
        <BaseInput
          placeholder="Страна сборки"
          v-model="formData.country"
        />
      </div>

      <div class="w-full">
        <BaseInput
          placeholder="Цвет"
          v-model="formData.color"
        />
      </div>

      <div class="w-full">
        <BaseSelect
          placeholder="Тип КПП"
          :options="selectOptions.transmissionTypes"
          v-model="formData.transmission"
          class="border-b border-white border-b-grey-700 pl-1 h-8 !text-initial [&_button_span]:text-base"
        />
      </div>

      <div class="w-full">
        <BaseSelect
          placeholder="Расположение руля"
          :options="selectOptions.wheelPositions"
          v-model="formData.wheel"
          class="border-b border-white border-b-grey-700 pl-1 h-8 !text-initial [&_button_span]:text-base"
        />
      </div>
    </div>

    <h2 class="text-2xl font-bold my-8">
      Привязка к каталогу ТО (Каталог технического обслуживания)
    </h2>
    <div class="mb-8 grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="w-full">
        <BaseSelect
          placeholder="Марка автомобиля"
          :options="markOptions"
          v-model="toFormData.to_mark"
          :disabled="toLoading"
          class="border-b border-white border-b-grey-700 pl-1 h-8 !text-initial [&_button_span]:text-base [&_div_ul]:max-h-48 [&_div_ul]:overflow-y-auto"
        />
      </div>
      <div class="w-full">
        <BaseSelect
          placeholder="Модель"
          :options="modelOptions"
          v-model="toFormData.to_model"
          :disabled="toLoading || !toFormData.to_mark"
          class="border-b border-white border-b-grey-700 pl-1 h-8 !text-initial [&_button_span]:text-base [&_div_ul]:max-h-48 [&_div_ul]:overflow-y-auto"
        />
      </div>
      <div class="w-full">
        <BaseSelect
          placeholder="Комплектация"
          :options="modelTypeOptions"
          v-model="toFormData.to_model_types"
          :disabled="toLoading || !toFormData.to_model"
          class="border-b border-white border-b-grey-700 pl-1 h-8 !text-initial [&_button_span]:text-base [&_div_ul]:max-h-48 [&_div_ul]:overflow-y-auto"
        />
      </div>
    </div>

    <div class="flex flex-wrap justify-center gap-4 mt-8">
      <BaseButton 
        class="md:w-[150px] !bg-black" 
        :disabled="loading || !isFormValid"
        @click="handleSave"
      >
        <span class="text-white">{{ loading ? 'Сохранение...' : 'Сохранить' }}</span>
      </BaseButton>
      <BaseButton
        class="md:w-[150px] !bg-transparent border border-black"
        :disabled="loading"
        @click="handleCancel"
      >
        <span class="text-black">Отменить</span>
      </BaseButton>
    </div>

    <div v-if="error" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
      <p class="text-red-700">{{ error }}</p>
    </div>
    
    <div v-if="toError" class="mt-4 p-4 bg-orange-50 border border-orange-200 rounded-lg">
      <p class="text-orange-700">Ошибка каталога ТО: {{ toError }}</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { reactive, computed, watch, onMounted } from "vue";
import { BaseInput, BaseSelect, BaseButton, Icon } from "@/shared/ui";
import { useGarage, useToService } from "@/shared/composables";
import type { ICar, ICarFormData, IToFormData } from "@/shared/types";

const props = defineProps<{
  car: ICar | null;
}>();

const emit = defineEmits<{
  save: [success: boolean];
  cancel: [];
}>();

const { 
  loading, 
  error, 
  selectOptions, 
  addCar,
  updateCarWithoutRefresh,
  deleteCar,
  carToFormData,
  formDataToCar,
  validateFormData,
  clearError,
  forceRefreshGarage 
} = useGarage();

const {
  loading: toLoading,
  error: toError,
  markOptions,
  modelOptions,
  modelTypeOptions,
  fetchToMarks,
  fetchToModels,
  fetchToModelTypes,
  updateCarToService,
  resetModels,
  resetModelTypes,
  clearError: clearToError
} = useToService();

const formData = reactive<ICarFormData>({
  caption: "",
  marka: "",
  model: "",
  year: "",
  body_type: "",
  engine_value: "",
  fuel_type: "",
  vin: "",
  frame: "",
  color: "",
  country: "",
  wheel: "",
  transmission: "",
  note: ""
});

const toFormData = reactive<IToFormData>({
  to_mark: "",
  to_model: "",
  to_model_types: ""
});

const isFormValid = computed(() => {
  return formData.caption.trim().length > 0;
});

const fillFormFromCar = async (car: ICar) => {
  const carData = carToFormData(car);
  Object.assign(formData, carData);
  
  if (car.to_link) {
    const markId = car.to_link.to_mark || car.to_link.mark_id;
    const modelId = car.to_link.to_model || car.to_link.model_id;
    const modelTypeId = car.to_link.to_model_types || car.to_link.model_type_id;
    
    toFormData.to_mark = markId?.toString() || "";
    toFormData.to_model = modelId?.toString() || "";
    toFormData.to_model_types = modelTypeId?.toString() || "";
    
    try {
      if (markId) {
        await fetchToModels(markId);
        
        if (modelId) {
          await fetchToModelTypes(modelId);
        }
      }
    } catch (error) {
      console.error('Error loading TO data for car:', error);
    }
  }
};

const clearForm = () => {
  Object.assign(formData, {
    caption: "",
    marka: "",
    model: "",
    year: "",
    body_type: "",
    engine_value: "",
    fuel_type: "",
    vin: "",
    frame: "",
    color: "",
    country: "",
    wheel: "",
    transmission: "",
    note: ""
  });
  
  Object.assign(toFormData, {
    to_mark: "",
    to_model: "",
    to_model_types: ""
  });
  
  resetModels();
  resetModelTypes();
};

const handleToMarkChange = async () => {
  if (toFormData.to_mark) {
    const markId = parseInt(toFormData.to_mark, 10);
    if (!isNaN(markId)) {
      await fetchToModels(markId);
    }
  } else {
    resetModels();
  }
  toFormData.to_model = "";
  toFormData.to_model_types = "";
};

const handleToModelChange = async () => {
  if (toFormData.to_model) {
    const modelId = parseInt(toFormData.to_model, 10);
    if (!isNaN(modelId)) {
      await fetchToModelTypes(modelId);
    }
  } else {
    resetModelTypes();
  }
  toFormData.to_model_types = "";
};

const handleSave = async () => {
  if (!isFormValid.value) {
    return;
  }

  clearError();
  clearToError();

  const validationError = validateFormData(formData);
  if (validationError) {
    error.value = validationError;
    return;
  }

  try {
    const carData = props.car 
      ? formDataToCar(formData)
      : formDataToCar(formData, toFormData);
    
    let response;

    if (props.car) {
      response = await updateCarWithoutRefresh({
        car_id: props.car.id,
        ...carData
      });
      
      if (response && (toFormData.to_mark || toFormData.to_model || toFormData.to_model_types)) {
        const toResponse = await updateCarToService(props.car.id, toFormData);
        
        if (toResponse) {
          await forceRefreshGarage();
        }
      } else if (response) {
        await forceRefreshGarage();
      }
    } else {
      response = await addCar(carData);
    }

    if (response) {
      emit('save', true);
    } else {
      emit('save', false);
    }
  } catch (err) {
    console.error('Error saving car:', err);
    emit('save', false);
  }
};

const handleCancel = () => {
  clearForm();
  emit('cancel');
};

const handleDelete = async () => {
  if (!props.car) return;

  try {
    const response = await deleteCar(props.car.id);
    
    if (response) {
      emit('cancel');
    }
  } catch (err) {
    console.error('Error deleting car:', err);
  }
};

watch(
  () => props.car,
  async (newCar) => {
    if (newCar) {
      await fillFormFromCar(newCar);
    } else {
      clearForm();
    }
  },
  { immediate: true }
);

watch(
  formData,
  () => {
    if (error.value) {
      clearError();
    }
  },
  { deep: true }
);

watch(
  () => toFormData.to_mark,
  async (newMarkId, oldMarkId) => {
    if (newMarkId !== oldMarkId) {
      await handleToMarkChange();
    }
  }
);

watch(
  () => toFormData.to_model,
  async (newModelId, oldModelId) => {
    if (newModelId !== oldModelId) {
      await handleToModelChange();
    }
  }
);

onMounted(async () => {
  await fetchToMarks();
  
  if (props.car) {
    await fillFormFromCar(props.car);
  }
});
</script>
