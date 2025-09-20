<template>
    <PageLayout>
        <BreadCrumbs :crumbs="crumbs" />
        <CatalogMenu :is-standard-catalog="isStandardCatalog" />
        <!-- <SeoText /> -->
        <QuestionForm />
    </PageLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import PageLayout from "@/App/layouts/PageLayout.vue";
import CatalogMenu from "@/widgets/CatalogMenu.vue";
// import SeoText from "@/widgets/SeoText.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";

const route = useRoute();
const isStandardCatalog = computed(() => route.name === 'StandardCatalogCategories');

const crumbs = computed(() => {
    if (isStandardCatalog.value) {
        return [{ path: "/standard_catalog_categories", name: "Каталог товаров" }];
    }
    if (route.name === 'CatalogCategoriesTO') {
        return [{ path: "/catalog_categories", name: "Каталог" }];
    }
    return [{ path: "/catalog_categories", name: "Каталог" }];
});
</script>