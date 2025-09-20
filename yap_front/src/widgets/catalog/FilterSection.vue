<template>
  <div
    class="moon-bg-dark bg-[#fff] lg:bg-[#F5F5F5] p-[25px_18px] rounded-[10px] mb-[15px] relative"
  >
    <div
      class="absolute lg:block w-[21px] h-[21px] rounded-[20px] text-[#fff] bg-[#1B1B1B] top-[30px] right-[20px] text-center leading-[1.2] cursor-pointer"
      @click="toggleExpanded"
    >
      {{ isExpanded ? "—" : "+" }}
    </div>
    <div class="font-bold text-lg mb-4 text-[22px]">{{ title }}</div>
    <div v-if="isExpanded">
      <slot />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";

const props = defineProps({
  title: {
    type: String,
    required: true,
  },
  expanded: {
    type: Boolean,
    default: false,
    required: true,
  },
});

const isExpanded = ref(props.expanded);

const toggleExpanded = () => {
  isExpanded.value = !isExpanded.value;
};

onMounted(() => {
  isExpanded.value = props.expanded;
});
</script>
