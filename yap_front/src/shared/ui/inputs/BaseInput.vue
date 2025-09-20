<template>
  <div class="flex flex-col">
    <input
      :type="type || 'text'"
      :placeholder="placeholder"
      :name="name"
      :value="modelValue"
      :disabled="disabled"
      :maxlenght="maxLength"
      :autocomplete="autocomplete"
      class="input pl-1 h-8 border border-white border-b-grey-700"
      :class="{
        '!border-red-900': error,
      }"
      @input="updateInput($event)"
    />
    <span v-if="error" class="text-red-900 text-xs">{{ error }}</span>
  </div>
</template>

<script setup lang="ts">
const { error } = defineProps<{
  type?: string;
  name?: string;
  placeholder?: string;
  modelValue: string | number;
  disabled?: boolean;
  maxLength?: string;
  autocomplete?: string;
  error?: string;
}>();

const emit = defineEmits<{
  "update:modelValue": [string];
}>();

const updateInput = (event: Event) => {
  emit("update:modelValue", (event.target as HTMLInputElement).value);
};
</script>

<style scoped>
input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
  -webkit-appearance: none !important;
  margin: 0 !important;
}

input[type="number"] {
  -moz-appearance: textfield !important;
}

.input::-webkit-outer-spin-button,
.input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

.input {
  -moz-appearance: textfield;
}
</style>
