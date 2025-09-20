<template>
    <PageLayout>
        <BreadCrumbs :crumbs />
        <FilterTopWithTitle />
        <CatalogList />
        <!-- <SeoText /> -->
        <QuestionForm />
    </PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
import FilterTopWithTitle from "@/widgets/catalog/FilterTopWithTitle.vue";
import CatalogList from "@/widgets/catalog/CatalogList.vue";
// import SeoText from "@/widgets/SeoText.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
const crumbs = [{ path: "/catalog_categories", name: "Каталог" }, { path: "/catalog_categories", name: "Автохимия и косметика" }, { path: "/catalog_categories", name: "Автохимия" }];
</script>
