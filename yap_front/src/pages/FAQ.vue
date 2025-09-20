<template>
	<PageLayout>
		<BreadCrumbs :crumbs />
		<Questions />
		<QuestionForm />
	</PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import Questions from "@/widgets/Questions.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";

const crumbs = [{ path: "/faq", name: "Вопросы и ответы" }];
</script>
