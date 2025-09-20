<template>
  <div class="flex flex-col">
    <input
      v-mask="
        modelValue.startsWith('8') ? '8 9## ### ## ##' : '+7 9## ### ## ##'
      "
      :value="modelValue"
      type="tel"
      inputmode="numeric"
      :disabled="disabled"
      class="pl-1 h-8 border border-white border-b-grey-700"
      :class="{ '!border-red-900': error }"
      :autocomplete="autocomplete"
      @input="updateInput($event)"
      placeholder="+7 999 999 99 99"
    />
    <span v-if="error" class="text-red-900 text-xs">
      {{ error }}
    </span>
  </div>
</template>

<script setup lang="ts">
withDefaults(
  defineProps<{
    label?: string;
    modelValue: string;
    name?: string;
    error?: string;
    disabled?: boolean;
    autocomplete?: string;
  }>(),
  {
    modelValue: "",
  }
);

const emit = defineEmits<{
  "update:modelValue": [string];
}>();

const updateInput = (event: Event) => {
  const value = (event.target as HTMLInputElement).value;
  const cleanValue = value.replace(/[^\d+]/g, "");
  emit("update:modelValue", cleanValue);
};
</script>

<style scoped></style>
