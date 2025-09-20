<template>
	<PageLayout>
		<BreadCrumbs :crumbs />
		<Warranty-Returns />
		<QuestionForm />
	</PageLayout>
</template>

<script setup lang="ts">

import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
import PageLayout from "@/App/layouts/PageLayout.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import WarrantyReturns from "@/widgets/WarrantyReturns.vue";


const crumbs = [{ path: "/warrany-returns", name: "Гарантии и условия возврата" }];
</script>

 
