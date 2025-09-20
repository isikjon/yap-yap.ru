<template>
  <div
    class="relative w-full text-gray"
    @click="toggleDropdown"
    ref="outsideTarget"
    :class="$attrs.class"
  >
    <button
      type="button"
      class="group w-full flex items-center gap-[6px] max-w-full overflow-hidden"
      :class="buttonClass"
      v-bind="buttonAttrs"
      :aria-expanded="isOpen"
      :aria-controls="placeholder || label"
    >
      <span
        class="moon-white text-start text-sm leading-[17px] line-clamp-1 grow transition-opacity duration-100 fine:duration-300 group-active:opacity-70 fine:group-hover:opacity-70"
        :class="placeholderClass"
      >
        {{ selectedLabel || placeholder }}
      </span>

      <Icon
        icon="ARROW"
        class="transition-[transform,opacity] duration-100 fine:duration-300 group-active:opacity-70 fine:group-hover:opacity-70"
        :class="[
          isOpen && options.length ? 'rotate-180' : 'rotate-0',
          arrowClass,
        ]"
      />
    </button>

    <Transition name="fade">
      <div
        v-if="isOpen && options.length"
        class="moon-bg-dark absolute bg-white rounded-lg shadow-lg z-10 p-3 ~/md:max-h-[214px]/[254px]"
        :class="[
          {
            'w-full': widthFull,
            'bottom-full mb-2': dropdownPosition === 'up',
            'top-full mt-2 ': dropdownPosition === 'down',
          },
        ]"
        :id="placeholder || label"
      >
        <ul class="overflow-y-auto grid gap-3 ~/md:max-h-[190px]/[230px]">
          <li
            v-for="option in options"
            :key="option.id"
            class="cursor-pointer text-sm leading-[17px] whitespace-nowrap transition-[background-color,opacity] duration-100 fine:duration-300"
            :class="liClass"
            @click.stop="selectOption(option)"
          >
            {{ option.name }}
          </li>
        </ul>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import type { TOption } from "@/shared/types/option";
import { onClickOutside } from "@vueuse/core";
import { ref, computed, useAttrs } from "vue";
import Icon from "@/shared/ui/Icon.vue";

defineOptions({
  inheritAttrs: false,
});

const props = defineProps<{
  placeholder?: string;
  label?: string;
  options: TOption[];
  placeholderClass?: string;
  arrowClass?: string;
  liClass?: string;
  widthFull?: boolean;
  buttonClass?: string;
}>();

const emit = defineEmits(["select", "touch", "reset"]);
const attrs = useAttrs();

const buttonAttrs = computed(() => {
  const { class: _, ...rest } = attrs;
  return rest;
});

const model = defineModel<string | number | number[]>();

const isOpen = ref(false);
const outsideTarget = ref<HTMLElement | null>(null);
const dropdownPosition = ref<"down" | "up">("down");

onClickOutside(outsideTarget, () => {
  if (isOpen.value) {
    isOpen.value = false;
  }
});

const selectedLabel = computed(() => {
  const selectedOption = props.options?.find(
    (option) => option.id === model.value
  );
  return selectedOption?.name;
});

const toggleDropdown = async () => {
  isOpen.value = !isOpen.value;
};

const selectOption = (option: TOption) => {
  model.value = option.id;
  isOpen.value = false;
};
</script>
