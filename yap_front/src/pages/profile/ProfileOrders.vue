<template>
  <div class="w-full">
    <h1 class="title md:px-0 mb-3.5 md:mb-8">Мои заказы</h1>
    
    <!-- Состояние загрузки -->
    <div v-if="loading" class="flex justify-center items-center py-[100px]">
      <BaseLoader size="large" show-text text="Загрузка заказов..." />
    </div>
    
    <!-- Ошибка загрузки -->
    <div v-else-if="error" class="text-center py-[100px]">
      <div class="text-red-500 text-[18px] mb-[20px]">{{ error }}</div>
      <BaseButton @click="refreshOrders" class="bg-[#0A49BC] hover:bg-[#083FA4] text-white px-[20px] py-[10px] rounded-[10px]">
        Попробовать снова
      </BaseButton>
    </div>
    
    <!-- Контент -->
    <div v-else>
      <!-- Фильтры для десктопа -->
      <div class="mb-8 hidden min-[840px]:grid grid-cols-6 gap-6">
        <label v-for="field in filterFields" :key="field.name">
          <span class="uppercase text-grey-700 text-xs">{{ field.label }}</span>
          <input
            v-if="field.type === 'input' && field.inputType === 'date'"
            v-model="filters[field.name as keyof typeof filters]"
            :type="field.inputType"
            class="pl-1 h-8 border border-white border-b-grey-700"
            @change="handleFilterChange"
          />
          <BaseInput
            v-else-if="field.type === 'input'"
            v-model="filters[field.name as keyof typeof filters]"
            :type="field.inputType || 'text'"
            @blur="handleFilterChange"
            @keydown.enter="handleFilterChange"
          />
          <BaseSelect
            v-else
            :options="field.options || []"
            :model-value="filters[field.name as keyof typeof filters]"
            class="border-b border-white border-b-grey-700 pl-1 h-8 !text-initial [&_button_span]:text-base"
            @update:model-value="updateFilter(field.name, $event)"
          />
        </label>
      </div>
      
      <!-- Мобильная версия фильтров -->
      <div class="min-[840px]:hidden flex items-center gap-2 mb-3.5">
        <BaseButton
          class="w-8 h-8 !p-1 !bg-transparent border border-blue rounded-lg"
          @click="onOpenFilters"
        >
          <Icon icon="FILTER" class="w-4 h-4" />
        </BaseButton>
        <div class="relative w-full">
          <input
            v-model="search"
            class="rounded-lg pr-10 p-3.5 w-full h-8 border-2 border-purple-10 text-sm md:text-base box-border"
            placeholder="Поиск по номеру заказа"
            @input="handleSearch"
          />
          <button
            v-if="search"
            class="absolute right-5 top-1/2 -translate-y-1/2 text-blue text-xl ml-1"
            @click="onErase"
          >
            &times;
          </button>
        </div>
      </div>
      
      <!-- Информация о фильтрах и общем количестве -->
      <div v-if="totalOrders > 0" class="mb-4 text-sm text-grey-700">
        Найдено заказов: {{ totalOrders }}
        <button v-if="hasActiveFilters" @click="clearAllFilters" class="ml-4 text-blue underline">
          Сбросить фильтры
        </button>
      </div>
      
      <!-- Пустое состояние -->
      <div v-if="!hasOrders && !loading" class="text-center py-[100px]">
        <div class="text-[#777] text-[18px] mb-[20px]">
          {{ hasActiveFilters ? 'По вашему запросу заказы не найдены' : 'У вас пока нет заказов' }}
        </div>
        <BaseButton v-if="hasActiveFilters" @click="clearAllFilters" class="bg-[#0A49BC] hover:bg-[#083FA4] text-white px-[20px] py-[10px] rounded-[10px]">
          Показать все заказы
        </BaseButton>
      </div>
      
      <!-- Список заказов -->
      <div v-else>
        <ProfileOrder :accordeon-items="accordeonItems" />
        
        <!-- Пагинация -->
        <div v-if="totalPages > 1" class="mt-8 flex items-center justify-center gap-4">
          <BaseButton 
            :disabled="!hasPrevPage"
            @click="loadPrevPage"
            class="px-4 py-2 rounded-lg border border-grey-300 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Назад
          </BaseButton>
          
          <div class="flex items-center gap-2">
            <span class="text-sm text-grey-700">
              Страница {{ currentPage }} из {{ totalPages }}
            </span>
          </div>
          
          <BaseButton 
            :disabled="!hasNextPage"
            @click="loadNextPage"
            class="px-4 py-2 rounded-lg border border-grey-300 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Далее
          </BaseButton>
        </div>
      </div>
    </div>
  </div>
  
  <ProfileFiltersModal 
    :is-open="isFiltersOpen" 
    :filters="filters"
    :available-statuses="availableStatuses"
    @close="onCloseFilters"
    @apply-filters="applyMobileFilters"
    @clear-filters="clearAllFilters"
  />
</template>

<script setup lang="ts">
import ProfileFiltersModal from "@/features/profile/ui/ProfileFiltersModal.vue";
import ProfileOrder from "@/features/profile/ui/ProfileOrder.vue";
import { BaseButton, BaseInput, BaseSelect, Icon, BaseLoader } from "@/shared/ui";
import { useOrderHistory } from "@/shared/composables";
import { getImageUrl } from "@/shared/config/api";
import { reactive, ref, computed, onMounted, watch } from "vue";

interface FilterField {
  name: keyof typeof filters;
  label: string;
  type: "input" | "select";
  inputType?: string;
  options?: Array<{ id: string; name: string }>;
}

const {
  loading,
  error,
  orders,
  totalOrders,
  currentPage,
  totalPages,
  hasNextPage,
  hasPrevPage,
  hasOrders,
  availableStatuses,
  fetchOrderHistory,
  loadNextPage,
  loadPrevPage,
  clearFilters,
  refreshOrders
} = useOrderHistory();

const search = ref("");
const isFiltersOpen = ref(false);
const searchTimeout = ref<number | null>(null);
const filters = reactive({
  dateFrom: "",
  dateTo: "",
  orderNumber: "",
  payment: "",
  status: "",
  car: "",
});

const hasActiveFilters = computed(() => {
  return search.value || 
         filters.dateFrom || 
         filters.dateTo || 
         filters.orderNumber || 
         filters.payment || 
         filters.status || 
         filters.car;
});

const statusOptions = computed(() => {
  return availableStatuses.value.map(status => ({
    id: status.id.toString(),
    name: status.name
  }));
});

const paymentOptions = computed(() => [
  { id: "", name: "Все" },
  { id: "0", name: "Не оплачен" },
  { id: "1", name: "Оплачен" },
  { id: "2", name: "Частично оплачен" }
]);

const filterFields = computed((): FilterField[] => [
  {
    name: "dateFrom",
    label: "Дата с",
    type: "input",
    inputType: "date",
  },
  {
    name: "dateTo",
    label: "Дата по",
    type: "input",
    inputType: "date",
  },
  {
    name: "orderNumber",
    label: "Номер заказа",
    type: "input",
    inputType: "number",
  },
  {
    name: "payment",
    label: "Оплата заказа",
    type: "select",
    options: paymentOptions.value,
  },
  {
    name: "status",
    label: "Статус заказа",
    type: "select",
    options: [
      { id: "", name: "Все" },
      ...statusOptions.value
    ],
  },
  {
    name: "car",
    label: "Автомобиль",
    type: "select",
    options: [
      { id: "", name: "Все" }
    ],
  },
]);

const accordeonItems = computed(() => {
  return orders.value.map(order => ({
    date: order.date_formatted,
    sum: order.total_sum,
    status: order.status_name,
    statusColor: order.status_color,
    paidStatus: order.paid_status,
    orderId: order.id,
    items: order.items.map(item => ({
      image: item.image_src ? getImageUrl(item.image_src) : '/images/product-2.png',
      name: item.t2_name,
      description: `${item.t2_manufacturer} | Артикул: ${item.t2_article} | В наличии: ${item.t2_exist} шт | Срок поставки: ${item.t2_time_to_exe} дн.`,
      price: item.price,
      quantity: item.count_need,
      isForOrder: false
    }))
  }));
});

const handleSearch = () => {
  if (searchTimeout.value) {
    clearTimeout(searchTimeout.value);
  }
  
  searchTimeout.value = setTimeout(() => {
    applyCurrentFilters();
  }, 500);
};

const handleFilterChange = () => {
  applyCurrentFilters();
};

const updateFilter = (fieldName: string, value: string | number | number[] | undefined) => {
  (filters as any)[fieldName] = value || "";
  applyCurrentFilters();
};

const applyCurrentFilters = () => {
  const filterParams: any = { page: 1, limit: 20 };
  
  if (filters.dateFrom) {
    const dateFrom = new Date(filters.dateFrom);
    filterParams.time_from = Math.floor(dateFrom.getTime() / 1000);
  }
  
  if (filters.dateTo) {
    const dateTo = new Date(filters.dateTo);
    dateTo.setHours(23, 59, 59, 999);
    filterParams.time_to = Math.floor(dateTo.getTime() / 1000);
  }
  
  if (filters.orderNumber && !isNaN(Number(filters.orderNumber))) {
    filterParams.order_id = Number(filters.orderNumber);
  }
  
  if (search.value && !isNaN(Number(search.value))) {
    filterParams.order_id = Number(search.value);
  }
  
  if (filters.payment) {
    filterParams.paid = Number(filters.payment) as 0 | 1 | 2;
  }
  
  if (filters.status) {
    filterParams.status = Number(filters.status);
  }
  
  fetchOrderHistory(filterParams);
};

const applyMobileFilters = (mobileFilters: typeof filters) => {
  Object.assign(filters, mobileFilters);
  applyCurrentFilters();
  onCloseFilters();
};

const clearAllFilters = () => {
  search.value = "";
  filters.dateFrom = "";
  filters.dateTo = "";
  filters.orderNumber = "";
  filters.payment = "";
  filters.status = "";
  filters.car = "";
  
  clearFilters();
};

const onErase = () => {
  search.value = "";
  applyCurrentFilters();
};

const onOpenFilters = () => {
  isFiltersOpen.value = true;
};

const onCloseFilters = () => {
  isFiltersOpen.value = false;
};

onMounted(() => {
  fetchOrderHistory({ page: 1, limit: 20 });
});

watch(search, () => {
  if (!search.value) {
    if (searchTimeout.value) {
      clearTimeout(searchTimeout.value);
    }
    applyCurrentFilters();
  }
});
</script>
