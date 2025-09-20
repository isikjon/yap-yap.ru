<template>
  <a 
    v-if="canLoadMore && !loading"
    @click="$emit('load-more')"
    class="border border-[#C9C9C9] rounded-[10px] hover:opacity-[0.8] text-[#777] text-center p-[10px] uppercase block mt-[25px] w-full"
  >
    Смотреть еще
  </a>
  <div class="flex flex-col items-center mt-4 space-y-4 w-full">
    <div v-if="loading" class="text-center py-[20px]">
      <BaseLoader size="medium" show-text :text="loadingText" />
    </div>
    
    <div class="flex items-center justify-center w-full space-x-2">
      <button
        @click="$emit('prev-page')"
        :disabled="!hasPrev"
        :class="{
          'border border-[#C9C9C9] text-[#C9C9C9] cursor-not-allowed': !hasPrev,
          'border border-[#777] text-[#777] hover:opacity-[0.8] cursor-pointer': hasPrev
        }"
        class="rounded-[10px] px-4 py-2 bg-gray-100 uppercase max-w-[77px] md:max-w-[97px] w-full">
        Назад
      </button>
      
      <button
        v-for="page in visiblePages"
        :key="page"
        @click="$emit('go-to-page', page)"
        :class="{
          'bg-[#0A49BC] text-white': page === currentPage,
          'border border-[#777] text-[#777] hover:bg-[#0A49BC] hover:text-white': page !== currentPage
        }"
        class="rounded-[20px] w-[27px] h-[27px] text-center flex items-center justify-center text-sm cursor-pointer">
        {{ page }}
      </button>
      
      <button
        @click="$emit('next-page')"
        :disabled="!hasNext"
        :class="{
          'border border-[#C9C9C9] text-[#C9C9C9] cursor-not-allowed': !hasNext,
          'border border-[#777] text-[#777] hover:opacity-[0.8] cursor-pointer': hasNext
        }"
        class="rounded-[10px] px-4 py-2 bg-gray-100 uppercase max-w-[77px] md:max-w-[97px] w-full">
        Вперед
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { BaseLoader } from '@/shared/ui';

interface Props {
  currentPage: number;
  totalPages: number;
  hasNext: boolean;
  hasPrev: boolean;
  canLoadMore?: boolean;
  loading?: boolean;
  loadingText?: string;
}

const props = withDefaults(defineProps<Props>(), {
  canLoadMore: false,
  loading: false,
  loadingText: 'Загрузка...'
});

defineEmits<{
  'go-to-page': [page: number];
  'next-page': [];
  'prev-page': [];
  'load-more': [];
}>();

const visiblePages = computed(() => {
  const pages: number[] = [];
  const { currentPage, totalPages } = props;
  
  let start = Math.max(1, currentPage - 2);
  let end = Math.min(totalPages, currentPage + 2);
  
  if (end - start < 4) {
    if (start === 1) {
      end = Math.min(totalPages, start + 4);
    } else {
      start = Math.max(1, end - 4);
    }
  }
  
  for (let i = start; i <= end; i++) {
    pages.push(i);
  }
  
  return pages;
});
</script>