<template>
    <PageLayout>
        <BreadCrumbs :crumbs="crumbs" />
        <CatalogMenu />
        <CatalogMenuFilter />
        <!-- <SeoText /> -->
        <QuestionForm />
    </PageLayout>
</template>

<script setup lang="ts">
import PageLayout from "@/App/layouts/PageLayout.vue";
import CatalogMenu from "@/widgets/CatalogMenu.vue";
import CatalogMenuFilter from "@/widgets/CatalogMenuFilter.vue";
// import SeoText from "@/widgets/SeoText.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";

const crumbs = [{ path: "/catalog_categories", name: "Каталог" }];

</script>