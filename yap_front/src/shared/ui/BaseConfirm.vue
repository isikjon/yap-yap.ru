<template>
  <div>
    <Transition name="modal-fade" appear>
      <div
        v-if="isOpen"
        class="fixed inset-0 bg-black/50 z-[1000]"
        @click="emit('close')"
      />
    </Transition>

    <Transition name="modal-center" appear>
      <div
        v-if="isOpen"
        class="fixed inset-0 z-[1001] flex items-center justify-center"
        @click.self="emit('close')"
      >
        <div
          class="relative bg-white rounded-2xl shadow-xl p-5 min-w-[270px] max-w-[90vw] w-[400px]"
        >
          <Icon
            icon="CLOSE"
            class="absolute top-3 right-3 cursor-pointer"
            @click="emit('close')"
          />
          <div>
            <h1
              class="text-xl text-black text-center mb-2 h-[50px] flex items-center justify-center"
            >
              {{ title }}
            </h1>
            <p class="text-grey-700 text-sm text-center mb-8">
              {{ description }}
            </p>
            <div class="flex justify-center gap-4">
              <BaseButton @click="onConfirm" class="w-[150px] !bg-black">{{
                confirmText
              }}</BaseButton>
              <BaseButton
                @click="onCancel"
                class="w-[150px] !bg-transparent border border-black"
              >
                <span class="!text-black">{{ cancelText }}</span>
              </BaseButton>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import BaseButton from "./BaseButton.vue";
import Icon from "./Icon.vue";

defineProps<{
  isOpen: boolean;
  title: string;
  description: string;
  confirmText: string;
  cancelText: string;
}>();

const emit = defineEmits<{
  close: [];
  confirm: [];
}>();

const onConfirm = () => {
  emit("confirm");
  emit("close");
};

const onCancel = () => {
  emit("close");
};
</script>

<style scoped>
.modal-fade-enter-active,
.modal-fade-leave-active {
  transition: opacity 0.3s;
}
.modal-fade-enter-from,
.modal-fade-leave-to {
  opacity: 0;
}

.modal-center-enter-active,
.modal-center-leave-active {
  transition:
    opacity 0.3s,
    transform 0.3s;
}
.modal-center-enter-from,
.modal-center-leave-to {
  opacity: 0;
  transform: scale(0.95);
}
</style>
