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
          class="relative bg-white rounded-2xl shadow-xl p-5"
          :class="modalClass"
        >
          <Icon
            icon="CLOSE"
            class="absolute top-2 right-2 cursor-pointer"
            @click="emit('close')"
          />
          <slot></slot>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import Icon from "./Icon.vue";

defineProps<{
  isOpen: boolean;
  modalClass?: string;
}>();

const emit = defineEmits<{
  close: [];
}>();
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
