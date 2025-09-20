<template>
  <div class="fixed inset-0 z-50 bg-black/5 flex justify-start items-start">
      <button  @click="close" class="absolute top-4 right-[-4px] w-[48px] h-[46px]">
        <img src="../../../public/images/catalog/btn_modal_filter.svg" alt="close">
      </button>
    <div class="bg-white w-full max-w-[280px] rounded-br-[12px] rounded-tr-[12px] py-[30px] px-[20px] relative max-h-[640px] h-full">
      <h2 class="text-2xl font-bold mb-4">Фильтр</h2>
      <ul class="mb-6">
        <li v-for="category in categories" :key="category" class="mb-[10px]">
          <label class="flex items-center space-x-2">
            <input type="checkbox" v-model="selected" :value="category" class="block !w-5 !h-5 !border !border-red-500 !accent-white !appearance-auto" />
            <div class="w-5 h-5 border-2 border-black rounded flex items-center justify-center" :class="{ 'bg-white': selected.includes(category) }">
              <svg   v-if="selected.includes(category)" class="w-3 h-3 text-black" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.95898 11.0001L0.208984 6.25008L1.39648 5.06258L4.95898 8.62508L12.6048 0.979248L13.7923 2.16675L4.95898 11.0001Z" fill="black" />
              </svg>
            </div>
            <span class="text-sm">{{ category }}</span>
          </label>
        </li>
      </ul>
      <div class="flex gap-2">
        <button
          class="bg-[#0A49BC] text-white py-2 px-4 rounded w-full max-w-[101px]"
        >
          ПОКАЗАТЬ
        </button>
        <button
          class="border border-[#0A49BC] text-[#0A49BC] py-2 px-4 rounded w-full max-w-[101px]"
        >
          СБРОСИТЬ
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const categories = ['ВСЕ', 'АВТОКОСМЕТИКА ДЛЯ КУЗОВА', 'САЛОН', 'ОЧИСТИТЕЛИ ДЛЯ РУК']
const selected = ref<string[]>([])

const emit = defineEmits(['close'])

function close() {
  emit('close')
}
</script>
