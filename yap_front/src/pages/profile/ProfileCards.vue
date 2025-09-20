<template>
  <div class="w-full">
    <h1 class="title md:px-0">Способы оплаты</h1>
    <div class="my-8 flex flex-col gap-8">
      <div
        v-for="card in cards"
        :key="card.id"
        class="flex justify-between border border-grey-300 rounded-2xl p-5 box-border"
      >
        <div>
          <div class="text-xs md:text-base text-grey-700 mb-[15px] flex items-center gap-4">
            <span>Карта:</span>
            <span>{{ card.name }}</span>
          </div>
          <div class="text-sm text-blue">{{ card.isMain ? "Основной" : "Сделать основной" }}</div>
        </div>
        <BaseButton
          class="min-w-11 min-h-11 w-11 h-11 !p-1 !bg-black"
          @click="openConfirm(card)"
        >
          <Icon icon="CLOSE" class="w-6 h-6" color="white" />
        </BaseButton>
      </div>
    </div>
    <BaseButton
      class="w-full min-[930px]:w-[270px] uppercase"
      @click="openModal"
      ><span class="text-lg">добавить способ оплаты</span></BaseButton
    >
  </div>

  <ProfileAddCardModal :is-open="isModalOpen" @close="closeModal" />
  <BaseConfirm
    :is-open="isConfirmOpen"
    title="Подтвержаете удаление карты?"
    :description="selectedCard?.name ?? 'Карта не выбрана'"
    confirm-text="Да"
    cancel-text="Назад"
    @close="closeConfirm"
    @confirm="onConfirm"
  />
</template>

<script setup lang="ts">
import ProfileAddCardModal from "@/features/profile/ui/ProfileAddCardModal.vue";
import { BaseButton, BaseConfirm, Icon } from "@/shared/ui";
import { ref } from "vue";

interface ICard {
  id: number;
  isMain: boolean;
  name: string;
}

const cards: ICard[] = [
  {
    id: 1,
    isMain: true,
    name: "**** 5555",
  },
  {
    id: 2,
    isMain: false,
    name: "**** 7777",
  },
];

const isModalOpen = ref(false);
const isConfirmOpen = ref(false);
const selectedCard = ref<ICard | null>(null);

const openModal = () => {
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
};

const onConfirm = () => {
  console.log("confirm");
};

const openConfirm = (card: ICard) => {
  selectedCard.value = card;
  isConfirmOpen.value = true;
};

const closeConfirm = () => {
  isConfirmOpen.value = false;
};
</script>
