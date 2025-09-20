<template>
  <PageLayout>
    <BreadCrumbs />
    <CatalogWithLeftFilter />
    <!-- <SeoText /> -->
    <QuestionForm />
  </PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
// import SeoText from "@/widgets/SeoText.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import CatalogWithLeftFilter from "@/widgets/catalog/CatalogWithLeftFilter.vue";
</script>
