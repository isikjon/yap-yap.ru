<template>
	<div
		v-if="loading && productCards.length === 0"
		class="text-center py-[40px]"
	>
		<BaseLoader size="large" show-text text="Загрузка товаров..." />
	</div>

	<div v-else-if="error" class="text-center py-[40px] text-red-500">
		{{ error }}
	</div>

	<div
		v-else-if="productCards.length === 0"
		class="text-center py-[40px] text-[#777]"
	>
		Товары не найдены
	</div>

	<div
		v-else-if="appStore.view == 2"
		class="mx-auto max-w-[1920px] grid grid-cols-2 md:grid md:grid-cols-3 lg:grid-cols-4 gap-[10px] md:gap-[20px]"
		style="padding: 0 20px;"
		ref="productsContainer"
	>
		<ProductCard
			v-for="(product, _) in productCards"
			:key="product.id"
			:product
		/>
	</div>
	<div v-else-if="appStore.view == 1">
		<div class="x-ident">
			<div class="flex flex-col md:flex-row min-h-screen bg-gray-50">
				<main class="flex-1">
					<div class="grid grid-cols-1 gap-25">
						<ProductItem
							v-for="(product, _) in productCards"
							:key="product.id"
							:product="product"
						/>
					</div>
				</main>
			</div>
		</div>
	</div>

	<div
		v-if="
			displayPagination &&
			(displayPagination.total_pages > 1 || canLoadMore)
		"
		class="w-full max-w-[300px] md:max-w-[1920px] mx-auto mt-[35px]"
		style="padding-left: 10px; padding-right: 15px;"
	>
		<CatalogPager
			:current-page="displayPagination.current_page"
			:total-pages="displayPagination.total_pages"
			:has-next="displayPagination.has_next"
			:has-prev="displayPagination.has_prev"
			:can-load-more="canLoadMore"
			:loading="loading && productCards.length > 0"
			:loading-text="'Загружаем еще товары...'"
			@go-to-page="handleGoToPage"
			@next-page="handleNextPage"
			@prev-page="handlePrevPage"
			@load-more="handleLoadMore"
		/>
	</div>
</template>

<script setup lang="ts">
import { ref, nextTick, computed } from "vue";
import { useAppStore } from "@/App/store/app";
import ProductCard from "@/widgets/cards/ProductCard.vue";
import CatalogPager from "@/widgets/catalog/CatalogPager.vue";
import ProductItem from "@/widgets/catalog/ProductItem.vue";
import { BaseLoader } from "@/shared/ui";
import { useCatalogFull } from "@/shared/composables/useCatalogFull";
import { onMounted, watch } from "vue";

interface Props {
	categoryId?: number | string;
	search?: string;
	filters?: Record<string, any>;
	isUcatsRoute?: boolean;
	isStandardRoute?: boolean;
	ucatsCatalogType?: string;
	ucatsGroup?: string;
	isToCatalog?: boolean;
	products?: any[];
	toParams?: {
		to_mark_id: string;
		to_model_id: string;
		to_type_id: string;
		limit: string;
	} | null;
}

const props = defineProps<Props>();
const emit = defineEmits<{
	"loading-changed": [loading: boolean];
}>();
const appStore = useAppStore();

const productsContainer = ref<HTMLElement>();

const ucatsParams = computed(() => ({
	isUcatsRoute: props.isUcatsRoute,
	isStandardRoute: props.isStandardRoute,
	catalogType: props.ucatsCatalogType,
	group: props.ucatsGroup,
}));

const {
	productCards,
	loading,
	error,
	canLoadMore,
	displayPagination,
	loadProducts,
	setCategory,
	setSearch,
	setFilters,
	setProducts,
	loadMore,
	nextPage,
	prevPage,
	goToPage,
} = useCatalogFull(ucatsParams);

const scrollToContainer = () => {
	if (productsContainer.value) {
		productsContainer.value.scrollIntoView({
			behavior: "smooth",
			block: "start",
		});
	}
};

const handleLoadMore = async () => {
	const currentItemsCount = productCards.value.length;
	await loadMore();

	await nextTick();
	if (productCards.value.length > currentItemsCount) {
		const newItemIndex = currentItemsCount;
		const newItemElement = productsContainer.value?.children[
			newItemIndex
		] as HTMLElement;
		if (newItemElement) {
			newItemElement.scrollIntoView({
				behavior: "smooth",
				block: "center",
			});
		}
	}
};

const handleGoToPage = async (page: number) => {
	await goToPage(page);
	await nextTick();
	scrollToContainer();
};

const handleNextPage = async () => {
	await nextPage();
	await nextTick();
	scrollToContainer();
};

const handlePrevPage = async () => {
	await prevPage();
	await nextTick();
	scrollToContainer();
};

onMounted(() => {
	if (props.products && props.products.length > 0) {
		setProducts(props.products);
		return;
	}

	if (props.isToCatalog && props.toParams) {
		const { to_mark_id, to_model_id, to_type_id, limit } = props.toParams;
		loadProducts({
			action: "get_to_products",
			to_mark_id,
			to_model_id,
			to_type_id,
			limit: parseInt(limit) || 8,
			page: 1,
		});
	} else if (props.isUcatsRoute && props.ucatsCatalogType) {
		setCategory(props.ucatsCatalogType);
	} else if (props.isStandardRoute && props.categoryId) {
		setCategory(props.categoryId);
	} else if (props.categoryId) {
		setCategory(props.categoryId);
	} else {
		loadProducts({
			search: props.search,
			limit: 8,
			page: 1,
			...props.filters,
		});
	}
});

watch(
	() => props.categoryId,
	(newCategoryId) => {
		console.log("CATEGORY ID WATCHER!", {
			newCategoryId,
			isUcatsRoute: props.isUcatsRoute,
			isStandardRoute: props.isStandardRoute,
			ucatsCatalogType: props.ucatsCatalogType,
			ucatsGroup: props.ucatsGroup,
			allProps: props,
		});

		if (props.isUcatsRoute) {
			console.log("Skipping categoryId watcher for ucats route");
			return;
		}

		if (props.products && props.products.length > 0) {
			return;
		}

		console.log("Processing categoryId change for standard route");
		if (newCategoryId) {
			setCategory(newCategoryId);
		} else {
			loadProducts({ page: 1, limit: 8 });
		}
	}
);

watch(
	() => [props.ucatsCatalogType, props.ucatsGroup],
	([newCatalogType, newGroup], [oldCatalogType, oldGroup]) => {
		console.log("UCATS PARAMS WATCHER!", {
			newCatalogType,
			newGroup,
			oldCatalogType,
			oldGroup,
		});

		if (!props.isUcatsRoute) {
			return;
		}

		if (newCatalogType !== oldCatalogType || newGroup !== oldGroup) {
			if (newCatalogType && newGroup) {
				loadProducts({
					catalog_type: newCatalogType,
					group: newGroup,
					page: 1,
					limit: 8,
				});
			} else if (newCatalogType) {
				loadProducts({
					catalog_type: newCatalogType,
					page: 1,
					limit: 8,
				});
			}
		}
	}
);

watch(
	() => props.products,
	(newProducts) => {
		if (newProducts && newProducts.length > 0) {
			setProducts(newProducts);
		}
	}
);

watch(
	() => props.search,
	(newSearch) => {
		if (newSearch !== undefined) {
			setSearch(newSearch);
		}
	}
);

watch(
	() => props.filters,
	(newFilters) => {
		if (newFilters) {
			setFilters(newFilters);
		}
	},
	{ deep: true }
);

watch(
	() => props.ucatsGroup,
	(newGroup, oldGroup) => {
		console.log("GROUP WATCHER TRIGGERED!", {
			newGroup,
			oldGroup,
			isUcatsRoute: props.isUcatsRoute,
			catalogType: props.ucatsCatalogType,
		});

		if (
			props.isUcatsRoute &&
			props.ucatsCatalogType &&
			newGroup !== oldGroup
		) {
			console.log("GROUP CHANGED - DIRECT API CALL!");

			const ucatsApiParams = {
				catalog_type: props.ucatsCatalogType,
				group: newGroup,
				page: 1,
				limit: 8,
			};

			console.log("GROUP CHANGE API call:", ucatsApiParams);
			loadProducts(ucatsApiParams);
		}
	}
);

watch(
	() => [props.isToCatalog, props.toParams],
	([newIsToCatalog, newToParams], [oldIsToCatalog, oldToParams]) => {
		console.log("TO PARAMS WATCHER TRIGGERED!", {
			newIsToCatalog,
			newToParams,
			oldIsToCatalog,
			oldToParams,
		});

		if (
			newIsToCatalog &&
			newToParams &&
			(oldIsToCatalog !== newIsToCatalog ||
				JSON.stringify(oldToParams) !== JSON.stringify(newToParams))
		) {
			console.log("TO params changed - RELOADING!");

			if (typeof newToParams === "object" && newToParams !== null) {
				const { to_mark_id, to_model_id, to_type_id, limit } =
					newToParams;
				loadProducts({
					action: "get_to_products",
					to_mark_id,
					to_model_id,
					to_type_id,
					limit: parseInt(limit) || 8,
					page: 1,
				});
			}
		}
	}
);

watch(loading, (newLoading) => {
	emit("loading-changed", newLoading);
});
</script>
