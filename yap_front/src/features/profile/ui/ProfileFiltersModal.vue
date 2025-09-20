<template>
  <div
    v-if="isOpen"
    class="fixed top-0 left-0 w-full h-full bg-black/50 z-[1000]"
  >
    <div class="w-full h-full flex items-center justify-center">
      <div class="w-full max-w-[840px] h-full bg-white p-5">
        <Icon
          icon="CLOSE"
          class="absolute top-2 right-2 cursor-pointer"
          @click="onClose"
        />
        <h1 class="text-2xl font-bold text-black mb-5">Фильтры</h1>
        <div class="input-size flex flex-wrap items-center gap-2 mb-3.5">
          <input
            v-model="localFilters.dateFrom"
            type="date"
            placeholder="Дата с"
            class="w-full sm:w-[calc(50%-0.5rem)] bg-grey-10 rounded-lg pl-3 pr-5 py-1.5 text-sm md:text-base"
          />
          <input
            v-model="localFilters.dateTo"
            type="date"
            placeholder="Дата по"
            class="w-full sm:w-[calc(50%-0.5rem)] bg-grey-10 rounded-lg pl-3 pr-5 py-1.5 text-sm md:text-base"
          />
        </div>
        <div class="flex flex-col gap-3.5">
          <label>
            <span class="text-sm font-bold">Номер заказа</span>
            <input
              v-model="localFilters.orderNumber"
              type="number"
              placeholder="Введите номер заказа"
              class="mt-2 bg-grey-10 rounded-lg pl-3 pr-5 py-1.5 w-full text-sm md:text-base h-[32px]"
            />
          </label>
          <label>
            <span class="text-sm font-bold">Оплата заказа</span>
            <BaseSelect
              :options="paymentOptions"
              :model-value="localFilters.payment"
              class="mt-2 bg-grey-10 rounded-lg pl-3 pr-5 w-full text-sm md:text-base [&_button_span]:text-base"
              button-class="h-[32px]"
              @update:model-value="localFilters.payment = ($event as string) || ''"
            />
          </label>
          <label>
            <span class="text-sm font-bold">Статус заказа</span>
            <BaseSelect
              :options="statusOptions"
              :model-value="localFilters.status"
              class="mt-2 bg-grey-10 rounded-lg pl-3 pr-5 w-full text-sm md:text-base [&_button_span]:text-base"
              button-class="h-[32px]"
              @update:model-value="localFilters.status = ($event as string) || ''"
            />
          </label>
          <label>
            <span class="text-sm font-bold">Автомобиль</span>
            <BaseSelect
              :options="carOptions"
              :model-value="localFilters.car"
              class="mt-2 bg-grey-10 rounded-lg pl-3 pr-5 w-full text-sm md:text-base [&_button_span]:text-base"
              button-class="h-[32px]"
              @update:model-value="localFilters.car = ($event as string) || ''"
            />
          </label>
        </div>
        <div class="mt-5 flex flex-col sm:flex-row items-center gap-2">
          <BaseButton class="w-full sm:w-auto" @click="onApplyFilters">
            <span class="uppercase">Показать</span>
          </BaseButton>
          <BaseButton class="w-full sm:w-auto border border-blue bg-transparent" @click="onClearFilters">
            <span class="uppercase text-blue">Сбросить</span>
          </BaseButton>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { BaseButton, BaseSelect, Icon } from "@/shared/ui";
import { reactive, computed, watch } from "vue";
import type { IOrderStatus } from "@/shared/types";

interface Props {
  isOpen: boolean;
  filters: {
    dateFrom: string;
    dateTo: string;
    orderNumber: string;
    payment: string;
    status: string;
    car: string;
  };
  availableStatuses: IOrderStatus[];
}

const props = defineProps<Props>();

const emit = defineEmits<{
  close: [];
  applyFilters: [filters: typeof props.filters];
  clearFilters: [];
}>();

const localFilters = reactive({
  dateFrom: "",
  dateTo: "",
  orderNumber: "",
  payment: "",
  status: "",
  car: "",
});

const paymentOptions = computed(() => [
  { id: "", name: "Все" },
  { id: "0", name: "Не оплачен" },
  { id: "1", name: "Оплачен" },
  { id: "2", name: "Частично оплачен" }
]);

const statusOptions = computed(() => [
  { id: "", name: "Все" },
  ...props.availableStatuses.map(status => ({
    id: status.id.toString(),
    name: status.name
  }))
]);

const carOptions = computed(() => [
  { id: "", name: "Все" }
]);

const onClose = () => {
  emit("close");
};

const onApplyFilters = () => {
  emit("applyFilters", { ...localFilters });
};

const onClearFilters = () => {
  localFilters.dateFrom = "";
  localFilters.dateTo = "";
  localFilters.orderNumber = "";
  localFilters.payment = "";
  localFilters.status = "";
  localFilters.car = "";
  emit("clearFilters");
};

watch(() => props.isOpen, (isOpen) => {
  if (isOpen) {
    Object.assign(localFilters, props.filters);
  }
});
</script>

<style scoped></style>
