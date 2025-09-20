<template>
	<PageLayout>
		<BreadCrumbs :crumbs />
		<Banners />
		<Productions />
		<SummerBunner />
		<StatisticsPromotions />
		<QuestionForm />
	</PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import Banners from "@/widgets/Banners.vue";
import Productions from "@/widgets/Productions.vue";
import SummerBunner from "@/widgets/SummerBunner.vue";
import StatisticsPromotions from "@/widgets/StatisticsPromotions.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";

const crumbs = [{ path: "/promotions", name: "Акции" }];
</script>
