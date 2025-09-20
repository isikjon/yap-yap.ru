<template>
  <BaseModal
    :is-open="isOpen"
    @close="emit('close')"
    modal-class="!max-w-[275px] box-border"
  >
    <div class="flex flex-col gap-8">
      <h1 class="text-xl text-black text-center">
        Введите новый адрес доставки
      </h1>
      <form class="flex flex-col gap-6">
        <label>
          <span class="uppercase text-grey-700 text-xs">Город</span>
          <BaseInput
            v-model="city"
            v-bind="cityAttrs"
            placeholder="Москва"
            :error="errors.city"
          />
        </label>
        <label>
          <span class="uppercase text-grey-700 text-xs"
            >Улица, дом, квартира</span
          >
          <BaseInput
            v-model="address"
            v-bind="addressAttrs"
            placeholder="ул."
            :error="errors.address"
          />
        </label>
      </form>
      <div class="flex flex-col gap-3.5">
        <BaseButton class="w-full" @click="onSubmit">
          <span class="text-lg">Добавить адрес</span>
        </BaseButton>
        <p class="text-grey-700 text-xs text-center">
          Отправляя свои данные, вы принимаете
          <RouterLink to="/" class="text-blue"
            >пользовательское соглашение</RouterLink
          >
        </p>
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
  city: yup.string().required("Город обязательно"),
  address: yup.string().required("Улица, дом, квартира обязательно"),
});

const { handleSubmit, defineField, errors } = useForm({
  validationSchema: schema,
});

const [city, cityAttrs] = defineField("city");
const [address, addressAttrs] = defineField("address");

const onSubmit = handleSubmit((values) => {
  console.log(values);
});
</script>
