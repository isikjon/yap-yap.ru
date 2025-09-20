<template>
  <div class="flex gap-2 md:gap-5 justify-center">
    <input
      v-for="(_, index) in 4"
      :key="index"
      ref="inputs"
      v-model="code[index]"
      type="text"
      inputmode="numeric"
      pattern="[0-9]*"
      maxlength="1"
      class="w-12 h-16 md:w-[77px] md:h-[119px] text-2xl md:text-[81px] rounded-xl md:rounded-2xl text-center border border-grey-300 focus:border-blue outline-none"
      :class="{ '!border-red-900 bg-[#F5F5F55F]': error }"
      @input="handleInput($event, index)"
      @keydown="handleKeydown($event, index)"
      @paste="handlePaste"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from "vue";

const props = defineProps<{
  modelValue?: string;
  error?: string;
}>();

const emit = defineEmits<{
  "update:modelValue": [value: string];
}>();

const inputs = ref<(HTMLInputElement | null)[]>([]);
const code = ref<string[]>(Array(4).fill(""));

watch(
  () => props.modelValue,
  (newValue) => {
    console.log("🔍 [BaseInputCode] modelValue изменилось:", newValue);
    console.log("🔍 [BaseInputCode] Длина нового значения:", newValue?.length);
    console.log("🔍 [BaseInputCode] Текущий код:", code.value);
    
    if (newValue && newValue.length === 4) {
      console.log("⚠️ [BaseInputCode] АВТОЗАПОЛНЕНИЕ! Заполняем поля кода:", newValue);
      console.log("🚫 [BaseInputCode] Отменяем автозаполнение - пользователь должен вводить код сам!");
      // ОТКЛЮЧАЕМ АВТОЗАПОЛНЕНИЕ
      // code.value = newValue.split("");
    } else {
      console.log("✅ [BaseInputCode] Код не заполняется автоматически");
    }
  },
  { immediate: true }
);

watch(
  code,
  (newValue) => {
    const value = newValue.join("");
    emit("update:modelValue", value);
  },
  { deep: true }
);

const handleInput = (event: Event, index: number) => {
  const input = event.target as HTMLInputElement;
  const value = input.value;

  if (!/^\d*$/.test(value)) {
    input.value = "";
    code.value[index] = "";
    return;
  }

  if (value && index < 3) {
    inputs.value[index + 1]?.focus();
  }
};

const handleKeydown = (event: KeyboardEvent, index: number) => {
  const input = event.target as HTMLInputElement;

  if (event.key === "Backspace" && !input.value && index > 0) {
    inputs.value[index - 1]?.focus();
  }

  if (event.key === "ArrowLeft" && index > 0) {
    inputs.value[index - 1]?.focus();
  }
  if (event.key === "ArrowRight" && index < 3) {
    inputs.value[index + 1]?.focus();
  }
};

const handlePaste = (event: ClipboardEvent) => {
  event.preventDefault();
  const pastedData = event.clipboardData?.getData("text");

  if (!pastedData) return;

  const cleanData = pastedData.replace(/\D/g, "").slice(0, 4);

  cleanData.split("").forEach((digit, index) => {
    if (index < 4) {
      code.value[index] = digit;
    }
  });

  const nextEmptyIndex = cleanData.length < 4 ? cleanData.length : 3;
  inputs.value[nextEmptyIndex]?.focus();
};

onMounted(() => {
  inputs.value[0]?.focus();
});
</script>
