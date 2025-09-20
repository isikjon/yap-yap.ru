<template>
  <div class="flex items-center py-2 group w-full">
    <div
      class="w-[40%] min-[465px]:w-[60%] min-[930px]:w-2/3 text-grey-700 text-sm md:text-base"
    >
      {{ label }}
    </div>
    <div
      class="w-[60%] min-[465px]:w-[40%] min-[930px]:w-1/3 whitespace-nowrap flex items-center gap-2 md:gap-4"
    >
      <div v-if="editing" class="w-full flex justify-between gap-2">
        <div class="relative">
          <input
            :type="type"
            v-model="localValue"
            class="bg-grey-10 rounded-lg pl-3 pr-5 py-1.5 w-full text-sm md:text-base focus:outline-none focus:border-blue"
          />
          <button
            class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 text-xl ml-1"
            @click="onCancel"
          >
            &times;
          </button>
        </div>
        <button
          class="hidden md:inline ml-auto text-blue text-sm font-medium hover:underline"
          @click="onDone"
        >
          Готово
        </button>
        <button class="md:hidden ml-2" @click="onDone">
          <Icon icon="CHECK" />
        </button>
      </div>
      <div v-else class="w-full flex justify-between">
        <span
          class="w-[145px] text-gray-900 md:text-base text-sm truncate overflow-hidden whitespace-nowrap"
          :class="{ 'opacity-50': disabled && !showChangeButton }"
        >
          {{ modelValue }}
        </span>
        <button
          v-if="!disabled || showChangeButton"
          class="text-blue md:text-sm text-xs font-medium hover:underline hidden md:inline ml-2"
          @click="onEdit"
        >
          Изменить
        </button>
        <button 
          v-if="!disabled || showChangeButton"
          class="md:hidden ml-2" 
          @click="onEdit"
        >
          <Icon icon="PENCIL" />
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { Icon } from "@/shared/ui";
import { ref, watch } from "vue";

const props = defineProps<{
  modelValue: string;
  label: string;
  type: string;
  editing: boolean;
  disabled?: boolean;
  showChangeButton?: boolean;
}>();
const emit = defineEmits(["update:modelValue", "edit", "done", "change"]);

const localValue = ref(props.modelValue);

watch(
  () => props.modelValue,
  (val) => {
    localValue.value = val;
  }
);

function onEdit() {
  if (props.disabled && props.showChangeButton) {
    emit("change");
  } else {
  emit("edit");
}
}

function onDone() {
  emit("update:modelValue", localValue.value);
  emit("done");
}

function onCancel() {
  localValue.value = props.modelValue;
  emit("done");
}
</script>
