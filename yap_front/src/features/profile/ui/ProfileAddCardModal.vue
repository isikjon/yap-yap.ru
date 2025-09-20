<template>
  <BaseModal
    :is-open="isOpen"
    @close="emit('close')"
    modal-class="!max-w-[275px] box-border"
  >
    <div class="flex flex-col gap-8">
      <h1 class="text-xl text-black text-center">Введите данные карты</h1>
      <form class="flex flex-col gap-6" @submit.prevent="onSubmit">
        <label>
          <span class="uppercase text-grey-700 text-xs">номер карты</span>
          <BaseInput
            v-mask="'#### #### #### ####'"
            type="tel"
            v-model="cardNumber"
            v-bind="cardNumberAttrs"
            placeholder="хххх-хххх-хххх-хххх"
            :error="errors.cardNumber"
          />
        </label>
        <label>
          <span class="uppercase text-grey-700 text-xs">СРОК ДЕЙСТВИЯ</span>
          <BaseInput
            v-mask="'##/##'"
            type="tel"
            v-model="expirationDate"
            v-bind="expirationDateAttrs"
            placeholder="мм/гг"
            :error="errors.expirationDate"
          />
        </label>
        <label>
          <span class="uppercase text-grey-700 text-xs">cvv/cvc</span>
          <BaseInput
            v-mask="'###'"
            type="tel"
            v-model="cvv"
            v-bind="cvvAttrs"
            placeholder="cvv/cvc"
            :error="errors.cvv"
          />
        </label>
      </form>
      <div class="flex flex-col gap-3.5">
        <BaseButton type="submit" class="w-full" @click="onSubmit">
          <span class="text-lg">Добавить</span>
        </BaseButton>
      </div>
    </div>
  </BaseModal>
</template>

<script setup lang="ts">
import { BaseButton, BaseInput, BaseModal } from "@/shared/ui";
import { useForm } from "vee-validate";
import * as yup from "yup";

defineProps<{
  isOpen: boolean;
}>();

const emit = defineEmits<{
  close: [];
}>();

const schema = yup.object({
  cardNumber: yup.string().required("Номер карты обязательно"),
  expirationDate: yup.string().required("Срок действия обязательно"),
  cvv: yup.string().required("cvv/cvc обязательно"),
});

const { handleSubmit, defineField, errors } = useForm({
  validationSchema: schema,
});

const [cardNumber, cardNumberAttrs] = defineField("cardNumber");
const [expirationDate, expirationDateAttrs] = defineField("expirationDate");
const [cvv, cvvAttrs] = defineField("cvv");

const onSubmit = handleSubmit((values) => {
  console.log(values);
});
</script>
