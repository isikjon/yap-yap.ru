<template>
	<PageLayout>
		<BreadCrumbs :crumbs />
		<YandexReviews />
		<QuestionForm />
	</PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import YandexReviews from "@/widgets/YandexReviews.vue";
const crumbs = [{ path: "/reviews", name: "Отзывы на Яндекс" }];
</script>