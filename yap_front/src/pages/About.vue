<template>
	<PageLayout>
		<BreadCrumbs :crumbs />
		<AboutCompany />
		<Statistics />
		<Advantages />
		<AboutBanner />
		<!--<Production />-->
		<QuestionForm />
	</PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
//import Production from "@/widgets/SimilarProduction.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
import AboutCompany from "@/widgets/AboutCompany.vue";
import Statistics from "@/widgets/Statistics.vue";
import Advantages from "@/widgets/Advantages.vue";
import AboutBanner from "@/widgets/AboutBanner.vue";

const crumbs = [{ path: "/about", name: "О компании" }];
</script>
