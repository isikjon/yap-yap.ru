<template>
	<PageLayout>
		<Banners />
		<Catalog />
		<QuestionForm />
		<StandardCatalog />
		<Sales />
		<DeliveryBanner />
		<Features />
		<Questions />
		<SessionBanner/>
	</PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import Banners from "@/widgets/Banners.vue";
import Catalog from "@/widgets/Catalog.vue";
import StandardCatalog from "@/widgets/StandardCatalog.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import Sales from "@/widgets/Sales.vue";
import DeliveryBanner from "@/widgets/DeliveryBanner.vue";
import Features from "@/widgets/Features.vue";
import Questions from "@/widgets/Questions.vue";
import SessionBanner from "@/widgets/SessionBanner.vue";
</script>
