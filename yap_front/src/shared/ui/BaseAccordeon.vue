<template>
  <div
    class="relative max-h-full overflow-hidden border border-grey-300 p-5 rounded-2xl"
  >
    <div
      class="flex items-center justify-between ~/md:~text-[14px]/[22px] ~/md:~leading-[20px]/[28px] cursor-pointer"
      @click="toggleAccordeon"
    >
      <slot name="title" />

      <button
        :class="[
          '~/md:~w-[28px]/[45px] ~/md:~h-[28px]/[45px] flex items-center justify-center outline-none ~/md:~rounded-[8px]/[10px] cursor-pointer transition-all duration-200 shrink-0 ml-4',
          isActive ? 'bg-transparent border border-[#0A49BC]' : 'bg-blue',
        ]"
        class="absolute top-5 right-5"
      >
        <svg
          width="15"
          height="17"
          viewBox="0 0 15 17"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
          :class="[
            'transition-transform duration-200',
            isActive ? 'rotate-180' : '',
          ]"
        >
          <path
            d="M7.49924 1.42893V15.5711M7.49924 15.5711L13.9811 9.08926M7.49924 15.5711L1.01743 9.08926"
            :stroke="isActive ? '#0A49BC' : 'white'"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      </button>
    </div>

    <div
      class="overflow-hidden transition-all duration-300"
      :style="{ height: contentHeight }"
    >
      <div ref="contentRef" class="~/md:~pt-[20px]/[18px]">
        <slot name="content" />
      </div>
    </div>

    <div>
      <slot name="footer" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { nextTick, onMounted, onUnmounted, ref, watch } from "vue";

const props = defineProps<{
  modelValue?: boolean;
}>();

const emit = defineEmits<{
  "update:modelValue": [value: boolean];
}>();

const isActive = ref(props.modelValue || false);
const contentRef = ref<HTMLElement | null>(null);
const contentHeight = ref("0px");

watch(
  () => props.modelValue,
  (newValue) => {
    isActive.value = newValue || false;
  }
);

const updateContentHeight = async () => {
  await nextTick();
  if (contentRef.value) {
    contentHeight.value = isActive.value
      ? `${contentRef.value.scrollHeight}px`
      : "0px";
  }
};

const toggleAccordeon = () => {
  isActive.value = !isActive.value;
  emit("update:modelValue", isActive.value);
};

defineExpose({
  toggleAccordeon,
});

watch(isActive, updateContentHeight);

onMounted(() => {
  updateContentHeight();
  window.addEventListener("resize", updateContentHeight);
});

onUnmounted(() => {
  window.removeEventListener("resize", updateContentHeight);
});
</script>
