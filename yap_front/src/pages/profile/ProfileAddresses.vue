<template>
  <div class="w-full">
    <h1 class="title md:px-0">Адреса</h1>
    <div class="my-8 flex flex-col gap-8">
      <div
        v-for="{ id, name } in addresses"
        :key="id"
        class="flex justify-between border border-grey-300 rounded-2xl p-5 box-border"
      >
        <div>
          <div class="text-xs md:text-base text-grey-700 mb-[15px]">
            Адрес доставки
          </div>
          <div class="text-sm md:text-xl font-bold">{{ name }}</div>
        </div>
        <BaseButton
          class="min-w-11 min-h-11 w-11 h-11 !p-1 !bg-black"
          @click="openConfirm"
        >
          <Icon icon="CLOSE" class="w-6 h-6" color="white" />
        </BaseButton>
      </div>
    </div>
    <BaseButton
      class="w-full min-[930px]:w-[270px] uppercase"
      @click="openModal"
      ><span class="text-lg">Добавить адрес</span></BaseButton
    >
  </div>

  <ProfileAddAddressModal :is-open="isModalOpen" @close="closeModal" />
  <BaseConfirm
    :is-open="isConfirmOpen"
    title="Подтвержаете удаление адреса?"
    description="Москва,  ул. Московская, д.42"
    confirm-text="Да"
    cancel-text="Назад"
    @close="closeConfirm"
    @confirm="onConfirm"
  />
</template>

<script setup lang="ts">
import ProfileAddAddressModal from "@/features/profile/ui/ProfileAddAddressModal.vue";
import { BaseButton, BaseConfirm, Icon } from "@/shared/ui";
import { ref } from "vue";

const addresses = [
  {
    id: 1,
    name: "Москва,  ул. Московская, д.42",
  },
];

const isModalOpen = ref(false);
const isConfirmOpen = ref(false);

const openModal = () => {
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
};

const onConfirm = () => {
  console.log("confirm");
};

const openConfirm = () => {
  isConfirmOpen.value = true;
};

const closeConfirm = () => {
  isConfirmOpen.value = false;
};
</script>
