<template>
  <section class="x-ident">
    <h1 class="title text-[50px] mt-[30px] mb-[37px]">Автохимия</h1>

    <div class="block justify-between pb-[15px] max-w-[100%] overflow-hidden mb-[70px] lg:mb-0">

      <div class="ml-0 lg:ml-0 overflow-auto max-w-[100%] absolute lg-static">
        <ul class="flex gap-1 md:gap-3 mb-[15px] min-w-[1200px]">
          <li v-for="(category, index) in categories" :key="index"
            :class="{'moon-bg-dark bg-[#0A49BC] text-white' : selectedCategory === category, 'bg-[#F5F5F5] text-[#0A49BC] hover:bg-[#0A49BC] hover:text-white' : selectedCategory !== category}"
            class="rounded-[20px] mr-[10px]">
            <button class="p-[5px_13px] md:p-[10px_18px]" @click="selectCategory(category)">{{ category }}</button>
          </li>
        </ul>
      </div>

      <div class="items-center mb-[15px] hidden lg:flex float-right relative">
        <a href="#" class="text-[#777]  hover:text-[#1B1B1B] mr-[15px] flex items-center">Сбросить
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
              d="M6.4 19L5 17.6L10.6 12L5 6.4L6.4 5L12 10.6L17.6 5L19 6.4L13.4 12L19 17.6L17.6 19L12 13.4L6.4 19Z"
              fill="black" />
          </svg>
        </a>
        <svg width="41" height="41" class="svg" viewBox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg" style="cursor: pointer">
          <rect x="0.5" y="0.5" width="40" height="40" rx="9.5" stroke="#C9C9C9" />
          <rect x="6.5" y="13.1992" class="rect" width="28" height="2" rx="1"  fill="#C9C9C9" />
          <rect x="6.5" y="19.9993" class="rect" width="28" height="2" rx="1" fill="#C9C9C9" />
          <rect x="6.5" y="26.7993" class="rect" width="28" height="2" rx="1" fill="#C9C9C9" />
        </svg>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue';

const categories = ref(['Все', 'Автокосметика для кузова', 'Салон', 'Стекла', 'Очистители для рук']);
const selectedCategory = ref('Все');

function selectCategory(category: string) {
  selectedCategory.value = category;
}
</script>
<style>
.svg {cursor: pointer;}
.svg:hover .rect { fill: #000}
</style>