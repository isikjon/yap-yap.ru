<template>
  <div class="w-full">
    <div
      class="flex flex-col md:flex-row items-start md:items-center gap-3.5 md:gap-10 mb-9"
    >
      <h1 class="title md:px-0">Гараж</h1>
      <div class="relative w-full">
        <input
          v-model="searchQuery"
          class="rounded-lg pr-10 p-3.5 w-full h-[50px] border-2 border-purple-10 text-sm md:text-base box-border"
          placeholder="Поиск по гаражу"
        />
        <button
          v-if="searchQuery"
          class="absolute right-5 top-1/2 -translate-y-1/2 text-blue text-3xl ml-1"
          @click="clearSearch"
        >
          &times;
        </button>
      </div>
    </div>
    <div v-if="loading" class="flex justify-center items-center py-8">
      <BaseLoader />
    </div>

    <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
      <p class="text-red-700">{{ error }}</p>
      <BaseButton 
        class="mt-3 !bg-red-600 hover:!bg-red-700"
        @click="loadGarageCars"
      >
        <span class="text-white">Попробовать снова</span>
      </BaseButton>
    </div>

    <ProfileAddCar 
      v-if="isAddCarFormOpen" 
      :car="selectedCar" 
      @save="handleCarSave"
      @cancel="closeAddCarForm"
    />

    <div v-if="!isAddCarFormOpen" class="flex items-center justify-between mb-8">
      <BaseButton
        class="w-full min-[930px]:w-[270px] uppercase"
        :disabled="loading"
        @click="openAddCarForm"
      >
        <span class="text-lg">Добавить автомобиль</span>
      </BaseButton>
    </div>

    <div v-if="!isAddCarFormOpen">
      <div v-if="filteredCars.length > 0" class="mt-8 flex flex-col gap-3.5">
        <ProfileCar
          v-for="car in filteredCars"
          :key="car.id"
          :car="car"
          @edit="openEditCarForm"
        />
      </div>
      
      <div v-else-if="!loading && hasCars" class="text-center py-8">
        <p class="text-grey-500">Автомобили не найдены по запросу "{{ searchQuery }}"</p>
      </div>
      
      <div v-else-if="!loading && !hasCars" class="text-center py-8">
        <p class="text-grey-500">У вас пока нет автомобилей в гараже</p>
        <p class="text-grey-400 text-sm mt-2">Добавьте первый автомобиль</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from "vue";
import ProfileAddCar from "@/features/profile/ui/ProfileAddCar.vue";
import ProfileCar from "@/features/profile/ui/ProfileCar.vue";
import { BaseButton, BaseLoader } from "@/shared/ui";
import { useGarage } from "@/shared/composables";
import type { ICar } from "@/shared/types";

const {
  loading,
  error,
  cars,
  selectedCar,
  hasCars,
  fetchGarageCars,
  selectCar,
  clearError,
} = useGarage();

const searchQuery = ref("");
const isAddCarFormOpen = ref(false);

const filteredCars = computed(() => {
  if (!searchQuery.value.trim()) {
    return cars.value;
  }
  
  const query = searchQuery.value.toLowerCase().trim();
  return cars.value.filter(car => 
    car.caption.toLowerCase().includes(query) ||
    car.marka?.toLowerCase().includes(query) ||
    car.model?.toLowerCase().includes(query) ||
    car.year?.toString().includes(query) ||
    car.vin?.toLowerCase().includes(query)
  );
});

const clearSearch = () => {
  searchQuery.value = "";
};


const loadGarageCars = async () => {
  clearError();
  await fetchGarageCars();
};

const openAddCarForm = () => {
  selectCar(null);
  isAddCarFormOpen.value = true;
};

const openEditCarForm = (car: ICar) => {
  selectCar(car);
  isAddCarFormOpen.value = true;
};

const closeAddCarForm = () => {
  isAddCarFormOpen.value = false;
  selectCar(null);
};


const handleCarSave = async (success: boolean) => {
  if (success) {
    closeAddCarForm();
  }
};

onMounted(() => {
  loadGarageCars();
});
</script>
