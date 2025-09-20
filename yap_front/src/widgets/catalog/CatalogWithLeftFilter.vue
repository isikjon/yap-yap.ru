<template>
  <div class="x-ident">
    <h1
      class="flex justify-between title text-[25px] md:text-[50px] mt-[20px] md:mt-[30px] mb-[10px] md:mb-[37px]"
    >
      Масла
      <svg
        width="41"
        height="41"
        class="lg:hidden"
        viewBox="0 0 41 41"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
      >
        <rect
          x="0.5"
          y="0.5"
          width="40"
          height="40"
          rx="9.5"
          stroke="#C9C9C9"
        />
        <rect x="6.5" y="13.1992" width="28" height="2" rx="1" fill="#C9C9C9" />
        <rect x="6.5" y="19.9993" width="28" height="2" rx="1" fill="#C9C9C9" />
        <rect x="6.5" y="26.7993" width="28" height="2" rx="1" fill="#C9C9C9" />
      </svg>
    </h1>

    <div class="block justify-between pb-[15px] max-w-[100%] overflow-hidden">
      <svg
        @click="showFilter"
        width="32"
        height="32"
        class="float-left lg:hidden md:mt-[8px] cursor-pointer"
        viewBox="0 0 32 32"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
      >
        <rect
          x="0.5"
          y="0.5"
          width="31"
          height="31"
          rx="4.5"
          stroke="#0A49BC"
        />
        <path
          d="M8.88889 8H23.1111C23.3469 8 23.573 8.09514 23.7397 8.26448C23.9064 8.43383 24 8.66351 24 8.903V10.3352C23.9999 10.5746 23.9063 10.8043 23.7396 10.9736L18.0382 16.7654C17.8715 16.9347 17.7778 17.1644 17.7778 17.4038V23.0972C17.7777 23.2344 17.7469 23.3698 17.6877 23.493C17.6285 23.6163 17.5424 23.7242 17.436 23.8087C17.3296 23.8931 17.2057 23.9518 17.0736 23.9803C16.9415 24.0088 16.8048 24.0064 16.6738 23.9732L14.896 23.5217C14.7036 23.4729 14.5328 23.3602 14.4107 23.2015C14.2886 23.0428 14.2223 22.8472 14.2222 22.6458V17.4038C14.2222 17.1644 14.1285 16.9347 13.9618 16.7654L8.26044 10.9736C8.09373 10.8043 8.00005 10.5746 8 10.3352V8.903C8 8.66351 8.09365 8.43383 8.26035 8.26448C8.42705 8.09514 8.65314 8 8.88889 8Z"
          stroke="#0A49BC"
          stroke-width="1.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>

      <div
        class="ml-[40px] lg:ml-0 overflow-auto custom-scroll max-w-[100%] absolute lg-static"
      >
        <ul class="flex gap-1 md:gap-3 mb-[15px] min-w-[1200px]">
          <li
            v-for="(category, index) in categories"
            :key="index"
            :class="{
              'bg-[#0A49BC] text-[#fff]': selectedCategory === category,
              'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC]': selectedCategory !== category,
            }"
            class="p-[5px_13px] md:p-[10px_18px] rounded-[20px] mr-[10px]"
          >
            <button @click="selectCategory(category)">{{ category }}</button>
          </li>
        </ul>
      </div>

      <div
        class="items-center mb-[15px] hidden lg:flex float-right relative  "
      >
        <a href="#" class="moon-white text-[#777] hover:text-[#1B1B1B] mr-[15px] flex items-center"
          >Сбросить
          <svg
            width="24"
            height="24"
            viewBox="0 0 24 24"
            class="fill-black"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M6.4 19L5 17.6L10.6 12L5 6.4L6.4 5L12 10.6L17.6 5L19 6.4L13.4 12L19 17.6L17.6 19L12 13.4L6.4 19Z"
            
            />
          </svg>
        </a>
        <svg
          width="41"
          height="41"
          viewBox="0 0 41 41"
          class="svg"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <rect
            x="0.5"
            y="0.5"
            width="40"
            height="40"
            rx="9.5"
            stroke="#C9C9C9"
          />
          <rect
            x="6.5"
            y="13.1992"
            class="rect"
            width="28"
            height="2"
            rx="1"
            fill="#C9C9C9"
          />
          <rect
            x="6.5"
            y="19.9993"
            class="rect"
            width="28"
            height="2"
            rx="1"
            fill="#C9C9C9"
          />
          <rect
            x="6.5"
            y="26.7993"
            class="rect"
            width="28"
            height="2"
            rx="1"
            fill="#C9C9C9"
          />
        </svg>
      </div>
    </div>

    <div
      class="flex flex-col md:flex-row min-h-screen bg-gray-50 mt-[30px] lg:mt-[0]"
    >
      <aside
        class="moon-bg-dark w-[267px] absolute lg:static top-0 left-0 bg-[#fff] shadow-[0_0_5px_3px_#cccc] lg:shadow-none z-[100]"
        :class="{ hidden: !filter }"
      >
        <svg
          width="28"
          height="26"
          viewBox="0 0 28 26"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
          class="lg:hidden bg-[#fff] absolute left-[265px] top-[10px] shadow-[0_0_5px_3px_#cccc] cursor-pointer"
          @click="hideFilter"
        >
          <path
            d="M9.2 19L8 17.8L12.8 13L8 8.2L9.2 7L14 11.8L18.8 7L20 8.2L15.2 13L20 17.8L18.8 19L14 14.2L9.2 19Z"
            fill="#0A49BC"
          />
        </svg>

        <FilterSection title="Производитель" :expanded="true">
          <input
            type="text"
            class="hidden lg:block mb-[13px] w-[227px] h-[50px] pl-[15px] rounded-[10px]"
            placeholder="Поиск"
            value=""
          />
          <div
            v-for="(manufacturer, index) in manufacturers"
            :key="index"
            class="flex items-center mb-[10px]"
          >
            <label
              class="flex items-center ms-2 text-sm font-[16px] text-gray-900 dark:text-gray-300"
            >
              <input
                type="checkbox"
                value=""
                style="display: block"
                class="mr-[10px] w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
              />
              {{ manufacturer }} (6)
            </label>
          </div>
          <a
            href="#"
            class="text-blue-500 text-sm text-[#0A49BC] border-b border-dashed border-blue-800"
            >Посмотреть все</a
          >
        </FilterSection>

        <FilterSection title="Состав" :expanded="true">
          <div
            v-for="(composition, index) in compositions"
            :key="index"
            class="flex items-center mb-[10px]"
          >
            <label
              class="flex items-center ms-2 text-sm font-[16px] text-gray-900 dark:text-gray-300"
            >
              <input
                type="checkbox"
                value=""
                style="display: block"
                class="mr-[10px] w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
              />
              {{ composition }} (6)
            </label>
          </div>
        </FilterSection>

        <FilterSection title="Вязкость" :expanded="true">
          <input
            type="text"
            class="hidden lg:block mb-[13px] w-[227px] h-[50px] pl-[15px] rounded-[10px]"
            placeholder="Поиск"
            value=""
          />
          <div
            v-for="(viscosity, index) in viscosities"
            :key="index"
            class="flex items-center mb-[10px]"
          >
            <label
              class="flex items-center ms-2 text-sm font-[16px] text-gray-900 dark:text-gray-300"
            >
              <input
                type="checkbox"
                value=""
                style="display: block"
                class="mr-[10px] w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
              />
              {{ viscosity }} (6)
            </label>
          </div>
          <a
            href="#"
            class="text-blue-500 text-sm text-[#0A49BC] border-b border-dashed border-blue-800"
            >Посмотреть все</a
          >
        </FilterSection>

        <FilterSection title="Объём" :expanded="true">
          <div
            v-for="(volume, index) in volumes"
            :key="index"
            class="flex items-center mb-[10px]"
          >
            <label
              class="flex items-center ms-2 text-sm font-[16px] text-gray-900 dark:text-gray-300"
            >
              <input
                type="checkbox"
                value=""
                style="display: block"
                class="mr-[10px] w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
              />
              {{ volume }} (6)
            </label>
          </div>
        </FilterSection>

        <FilterSection title="Классификация ЮAPI" :expanded="false" />
        <FilterSection title="Классификация ACEA" :expanded="false" />
        <FilterSection title="Классификация JASO" :expanded="false" />
        <CFilterSection title="Допуск производителя" :expanded="false" />
      </aside>

      <main class="flex-1 lg:pl-[20px]">
        <div class="grid grid-cols-1 gap-25">
          <ProductItem
            v-for="(product, index) in products"
            :key="index"
            :product="product"
          />

          <CatalogPager 
            :current-page="1"
            :total-pages="5"
            :has-next="true"
            :has-prev="false"
          />
        </div>
      </main>
    </div>
  </div>
</template>
<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";

// Import Components
import FilterSection from "@/widgets/catalog/FilterSection.vue";
import ProductItem from "@/widgets/catalog/ProductItem.vue";
import CatalogPager from "@/widgets/catalog/CatalogPager.vue";
const resolution = ref(window.innerWidth);
const filter = ref(0);

const categories = ref([
  "Все",
  "Моторные масла",
  "Трансмиссионные масла",
  "Гидравлические масла",
]);
const selectedCategory = ref("Все");

const manufacturers = ref([
  "LECAR",
  "HAVENS",
  "Aveno",
  "Seiken",
  "Carville Racing",
  "Rheinol",
]);
const compositions = ref(["Синтетическое", "Минеральное", "Полусинтетическое"]);
const viscosities = ref(["10W-60", "15W-40", "15W-50", "15W-20"]);
const volumes = ref(["1", "4", "5"]);

const products = ref([
  {
    image: "/images/image.png",
    quality: "Качество оригинала",
    name: "320039 BARDAHL",
    description: "XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039",
    inStock: true,
    originalPrice: 4116,
    discountedPrice: 3116,
  },
  {
    image: "/images/image.png",
    quality: "Качество оригинала",
    name: "320039 BARDAHL",
    description: "XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039",
    inStock: false,
  },
  {
    image: "/images/image.png",
    quality: "Качество оригинала",
    name: "320039 BARDAHL",
    description: "XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039",
    inStock: "onOrder",
  },
  {
    image: "/images/image.png",
    quality: "Качество оригинала",
    name: "320039 BARDAHL",
    description: "XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039",
    inStock: true,
    originalPrice: 4116,
    discountedPrice: 3116,
  },
  {
    image: "/images/image.png",
    quality: "Качество оригинала",
    name: "320039 BARDAHL",
    description: "XTC C60 15W50 MOTO (синт. моторное масло) 1L BARDAHL 320039",
    inStock: true,
    originalPrice: 4116,
    discountedPrice: 3116,
  },
]);
const threshold = 1200;

const checkResolution = () => {
  resolution.value = window.innerWidth;
};

onMounted(() => {
  window.addEventListener("resize", checkResolution);
  checkResolution();

  if (resolution.value < threshold) {
    filter.value = 0;
  } else {
    filter.value = 1;
  }
});

onUnmounted(() => {
  window.removeEventListener("resize", checkResolution);
});

function showFilter() {
  filter.value = 1;
}

function hideFilter() {
  filter.value = 0;
}

function selectCategory(category: string) {
  selectedCategory.value = category;
}
</script>
<style>
.svg {cursor: pointer;}
.svg:hover .rect { fill: #000}
</style>