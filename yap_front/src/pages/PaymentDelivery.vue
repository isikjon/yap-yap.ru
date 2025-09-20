<template>
	<PageLayout>
		<BreadCrumbs :crumbs />
		<PaymentMethods />
		<DeliveryMethods /> 
		<QuestionForm />
	</PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
import PaymentMethods from "@/widgets/PaymentMethods.vue";
import DeliveryMethods from "@/widgets/DeliveryMethods.vue";

const crumbs = [{ path: "/payment-delivery", name: "Оплата и доставка" }];
</script>
