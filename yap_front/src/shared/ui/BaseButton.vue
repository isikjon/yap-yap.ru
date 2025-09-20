<template>
  <component
    :is="to ? (external ? 'a' : 'RouterLink') : 'button'"
    :to="!external ? to : null"
    :href="external ? to : null"
    :target="external ? '_blank' : null"
    :rel="external ? 'noopener noreferrer' : null"
    class="group flex p-[19px] gap-2 justify-center items-center text-sm leading-[17px] uppercase rounded-[10px] transition-colors duration-100 fine:duration-300"
    :class="{
      'w-full': widthFull,
      'opacity-50': disabled,
      'bg-blue hover:bg-[#083FA4] text-white': variant === 'blue',
      'bg-[#1C1C1C] hover:bg-[#000] text-white': variant === 'black',
    }"
    :disabled
  >
    <slot></slot>
  </component>
</template>

<script setup lang="ts">
withDefaults(
  defineProps<{
    to?: string;
    external?: boolean;
    widthFull?: boolean;
    variant?: "blue" | "black";
    disabled?: boolean;
  }>(),
  { variant: "blue" }
);
</script>
