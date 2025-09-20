<template>
	<PageLayout>
		<BreadCrumbs :crumbs="crumbs" />
		<FilterTop 
			:title="getPageTitle()"
			:current-category="getCategoryForFilters()"
			:selected-subcategory-id="selectedSubcategoryId"
			@subcategory-selected="handleSubcategorySelected"
		/>
		
		<div v-if="catalogLoading || !catalogReady || isNavigating" class="text-center py-[40px]">
			<BaseLoader v-if="isNavigating" size="large" show-text text="Загрузка товаров..." />
			<BaseLoader v-else size="large" show-text text="Загрузка каталога..." />
		</div>
		
		<CatalogTiles 
			v-else
			:key="'catalog-tiles-' + (selectedSubcategoryId || 'main')"
			:category-id="effectiveCategoryId" 
			:is-ucats-route="isUcatsRoute"
			:is-standard-route="isStandardRoute"
			:ucats-catalog-type="catalogType"
			:ucats-group="group"
			:is-to-catalog="isToCatalogRoute"
			:to-params="toParams"
			:products="isStandardRoute ? undefined : ucatsCatalog.products.value"
			@loading-changed="handleLoadingChanged"
		/>
		<!-- <SeoText /> -->
		<QuestionForm />
	</PageLayout>
</template>

<script setup lang="ts">
import { computed, ref, watch, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import PageLayout from "@/App/layouts/PageLayout.vue";
import BreadCrumbs from "@/widgets/BreadCrumbs.vue";
import FilterTop from "@/widgets/catalog/FilterTop.vue";
import CatalogTiles from "@/widgets/catalog/CatalogTiles.vue";
import QuestionForm from "@/widgets/QuestionForm.vue";
// import SeoText from "@/widgets/SeoText.vue";
import { useCatalog, useStandardCatalog, useFavorites } from '@/shared/composables';
import { cleanCategoryName } from '@/shared/utils';
import { BaseLoader } from '@/shared/ui';
import type { ICatalogItem } from '@/shared/types/catalog';

const route = useRoute();
const router = useRouter();

const isUcatsRoute = computed(() => {
	const result = route.name === 'UcatsCategoryProducts' || route.name === 'UcatsMainCategoryProducts';
	console.log('🔍 isUcatsRoute check:', {
		routeName: route.name,
		routePath: route.path,
		result
	});
	return result;
});

const isStandardRoute = computed(() => {
	return route.name === 'StandardCategoryProducts';
});

const isToCatalogRoute = computed(() => route.name === 'ToCatalogProducts');
const catalogType = computed(() => route.params.catalogType as string);
const group = computed(() => route.params.group as string);
const toParams = computed(() => {
	if (isToCatalogRoute.value) {
		const limitValue = route.query.limit;
		return {
			to_mark_id: route.query.to_mark_id as string,
			to_model_id: route.query.to_model_id as string,
			to_type_id: route.query.to_type_id as string,
			limit: typeof limitValue === 'string' ? limitValue : '8'
		};
	}
	return null;
});

const ucatsCatalog = useCatalog(true);
const standardCatalog = useStandardCatalog(true);

const catalogItems = computed(() => {
	return isStandardRoute.value ? standardCatalog.catalogItems.value : ucatsCatalog.catalogItems.value;
});

const loadCatalog = async () => {
	if (isStandardRoute.value) {
		return standardCatalog.loadCatalog();
	} else {
		return ucatsCatalog.loadCatalog();
	}
};

const loadProducts = async (categoryId: number | string) => {
	try {
		if (isStandardRoute.value) {
			await standardCatalog.loadProducts(categoryId);
		} else if (isUcatsRoute.value) {
			await ucatsCatalog.loadProducts(categoryId);
		} else {
			await ucatsCatalog.loadProducts(categoryId);
		}

		isNavigating.value = false;
		catalogReady.value = true;
	} catch (error) {
		isNavigating.value = false;
	}
};

const catalogLoading = computed(() => {
	return isStandardRoute.value ? standardCatalog.loading.value : ucatsCatalog.loading.value;
});

const catalogReady = ref(false);

const isNavigating = ref(false);

const categoryId = computed<number | string | undefined>(() => {
	if (isUcatsRoute.value) {
		return group.value || catalogType.value;
	}
	
	const id = route.params.categoryId;
	if (typeof id === 'string') {
		const numId = Number(id);
		return isNaN(numId) ? id : numId;
	}
	return id ? Number(id) : undefined;
});

const effectiveCategoryId = computed(() => {
	return catalogReady.value ? categoryId.value : undefined;
});

const selectedSubcategoryId = ref<number | string | undefined>(undefined);

const currentCategory = ref<any>(null);
const parentCategory = ref<any>(null);

const getPageTitle = () => {
	if (isToCatalogRoute.value && toParams.value) {
		return 'Каталог ТО';
	} else if (parentCategory.value) {
		return parentCategory.value.title_tag || cleanCategoryName(parentCategory.value.name);
	} else if (currentCategory.value) {
		return currentCategory.value.title_tag || cleanCategoryName(currentCategory.value.name);
	}
	return 'Каталог товаров';
};

const getCategoryForFilters = () => {
	if (isToCatalogRoute.value) {
		return null;
	}
	return parentCategory.value || currentCategory.value;
};

const findCategoryById = (categories: any[], targetId: number | string): any => {
	let searchId = targetId;
	if (typeof targetId === 'string') {
		const numId = Number(targetId);
		if (!isNaN(numId)) {
			searchId = numId;
		}
	}
	
	for (const category of categories) {
		if (category.id === searchId || category.id === targetId) {
			return category;
		}
		
		if (category.subcategories && category.subcategories.length > 0) {
			const found = findCategoryById(category.subcategories, targetId);
			if (found) return found;
		}
	}
	return null;
};

const findParentCategory = (categories: any[], subcategoryId: number | string): any => {
	let searchId = subcategoryId;
	if (typeof subcategoryId === 'string') {
		const numId = Number(subcategoryId);
		if (!isNaN(numId)) {
			searchId = numId;
		}
	}
	
	for (const category of categories) {
		if (category.subcategories && category.subcategories.length > 0) {
			const subcategory = category.subcategories.find((sub: any) => 
				sub.id === searchId || sub.id === subcategoryId
			);
			
			if (subcategory) {
				return category;
			}
			
			const found = findParentCategory(category.subcategories, subcategoryId);
			if (found) return found;
		}
	}
	return null;
};

const buildBreadcrumbs = (category: any, parent?: any) => {
	const isStandard = isStandardRoute.value;
	const catalogPath = isStandard ? "/standard_catalog_categories" : "/catalog_categories";
	const catalogName = isStandard ? "Каталог товаров" : "Каталог";
	const crumbs = [{ path: catalogPath, name: catalogName }];
	
	if (isToCatalogRoute.value && toParams.value) {
		crumbs.push({ path: "/to_catalog", name: "Каталог ТО" });
		return crumbs;
	}
	
	if (parent) {
		if (isStandard) {
			crumbs.push({ 
				path: `/standard_catalog_products/${parent.id}`, 
				name: cleanCategoryName(parent.name)
			});
		} else if (typeof parent.id === 'string' && parent.hasOwnProperty('ucats_type')) {
			crumbs.push({ 
				path: `/catalog_ucats_products/${parent.alias}`, 
				name: cleanCategoryName(parent.name)
			});
		} else {
			crumbs.push({ 
				path: `/catalog_products/${parent.id}`, 
				name: cleanCategoryName(parent.name)
			});
		}
	}
	
	if (category) {
		if (parent && (category.id == parent.id)) {
			return crumbs;
		}
		
		let path: string;
		
		if (isStandard) {
			path = parent ? `/standard_catalog_products/${parent.id}/${category.id}` : `/standard_catalog_products/${category.id}`;
		} else if (parent && typeof parent.id === 'string' && parent.hasOwnProperty('ucats_type') && typeof category.id === 'string') {
			path = `/catalog_ucats_products/${parent.alias}/${category.id}`;
		} else if (typeof category.id === 'string' && category.hasOwnProperty('ucats_type')) {
			path = `/catalog_ucats_products/${category.alias}`;
		} else {
			path = `/catalog_products/${category.id}`;
		}
		
		crumbs.push({ 
			path,
			name: cleanCategoryName(category.name)
		});
	}
	
	return crumbs;
};

const crumbs = computed(() => {
	return buildBreadcrumbs(currentCategory.value, parentCategory.value);
});

const handleSubcategorySelected = async (subcategoryId: number | string | undefined) => {
	isNavigating.value = true;
	
	if (isStandardRoute.value) {
		if (subcategoryId) {
			selectedSubcategoryId.value = subcategoryId;
			
			const subcategory = findCategoryById(catalogItems.value, subcategoryId);
			if (subcategory) {
				currentCategory.value = subcategory;
			}
			
			await loadProducts(subcategoryId);
			
			if (parentCategory.value) {
				const url = `/standard_catalog_products/${parentCategory.value.id}/${subcategoryId}`;
				console.log('🔀 Обновляем URL на:', url);
				router.replace(url);
			}
		} else if (parentCategory.value) {
			selectedSubcategoryId.value = undefined;
			
			currentCategory.value = parentCategory.value;
			
			await loadProducts(parentCategory.value.id);
			
			const url = `/standard_catalog_products/${parentCategory.value.id}`;
			router.replace(url);
		}
		
		return;
	}
	
	if (subcategoryId) {
		if (isUcatsRoute.value && catalogType.value) {
			const url = `/catalog_ucats_products/${catalogType.value}/${subcategoryId}`;
			router.push(url);
		} else if (parentCategory.value) {
			if (typeof parentCategory.value.id === 'string' && parentCategory.value.hasOwnProperty('ucats_type')) {
				const url = `/catalog_ucats_products/${parentCategory.value.alias}/${subcategoryId}`;
				router.push(url);
			} else {
				const url = `/catalog_products/${subcategoryId}`;
				router.push(url);
			}
		} else {
			const url = `/catalog_products/${subcategoryId}`;
			router.push(url);
		}
	} else {
		if (isUcatsRoute.value && catalogType.value) {
			const url = `/catalog_ucats_products/${catalogType.value}`;
			router.push(url);
		} else if (parentCategory.value) {
			if (typeof parentCategory.value.id === 'string' && parentCategory.value.hasOwnProperty('ucats_type')) {
				const url = `/catalog_ucats_products/${parentCategory.value.alias}`;
				router.push(url);
			} else {
				const url = `/catalog_products/${parentCategory.value.id}`;
				router.push(url);
			}
		}
	}
};

const handleLoadingChanged = (loading: boolean) => {
	if (!loading) {
		isNavigating.value = false;
		catalogReady.value = true;
	}
};

const findCategory = (catalogItems: ICatalogItem[], idOrAlias: number | string): ICatalogItem | null => {
	for (const item of catalogItems) {
		if (item.id === idOrAlias || item.alias === idOrAlias) {
			return item;
		}
		
		if (item.subcategories && item.subcategories.length > 0) {
			const subcategory = findCategory(item.subcategories, idOrAlias);
			if (subcategory) {
				return subcategory;
			}
		}
	}
	return null;
};

const findParentCategoryForUcats = (catalogItems: ICatalogItem[], childIdOrAlias: string): ICatalogItem | null => {
	for (const item of catalogItems) {
		if (item.subcategories && item.subcategories.length > 0) {
			const subcategory = item.subcategories.find((sub: ICatalogItem) => 
				sub.id === childIdOrAlias || sub.alias === childIdOrAlias
			);
			if (subcategory) {
				return item; 
			}
		}
	}
	return null;
};

const updateCategory = async () => {
	if (!catalogItems.value.length) {
		await loadCatalog();
	}
	
	if (isUcatsRoute.value && catalogItems.value.length) {
		if (group.value) {
			const subcategory = findCategory(catalogItems.value, group.value);
			if (subcategory) {
				currentCategory.value = subcategory;
				const parent = findParentCategoryForUcats(catalogItems.value, group.value);
				if (parent) {
					parentCategory.value = parent;
					selectedSubcategoryId.value = subcategory.id;
				}
			}
		} else {
			const category = findCategory(catalogItems.value, catalogType.value);
			if (category) {
				currentCategory.value = category;
				parentCategory.value = null;
				selectedSubcategoryId.value = undefined;
			}
		}
		catalogReady.value = true;
		isNavigating.value = false; 
	} else if (isStandardRoute.value && categoryId.value && catalogItems.value.length) {
		const parent = findCategoryById(catalogItems.value, categoryId.value);
		if (parent) {
			parentCategory.value = parent;
			
			if (route.params.subcategoryId) {
				const subcategoryId = typeof route.params.subcategoryId === 'string' ? route.params.subcategoryId : '';
				let subcategory = null;
				
				if (parent.subcategories && parent.subcategories.length > 0) {
					
					subcategory = parent.subcategories.find((sub: any) => {
						const subIdNum = typeof sub.id === 'string' ? Number(sub.id) : sub.id;
						const targetIdNum = typeof subcategoryId === 'string' ? Number(subcategoryId) : subcategoryId;
						return sub.id == subcategoryId || subIdNum === targetIdNum;
					});
				}
				
				if (!subcategory) {
					subcategory = findCategoryById(catalogItems.value, subcategoryId);
				}
				
				if (subcategory) {
					currentCategory.value = subcategory;
					selectedSubcategoryId.value = subcategory.id;
					
					loadProducts(subcategory.id);
				} else {
					currentCategory.value = parent;
					selectedSubcategoryId.value = undefined;
					
					loadProducts(parent.id);
				}
			} else {
				currentCategory.value = parent;
				selectedSubcategoryId.value = undefined;
				
				loadProducts(parent.id);
			}
			
			catalogReady.value = true;
			isNavigating.value = false;
		} else {
			currentCategory.value = null;
			parentCategory.value = null;
			catalogReady.value = false;
			isNavigating.value = false;
		}
	} else if (categoryId.value && catalogItems.value.length) {
		const found = findCategoryById(catalogItems.value, categoryId.value);
		if (found) {
			currentCategory.value = found;
			
			const parent = findParentCategory(catalogItems.value, categoryId.value);
			if (parent) {
				parentCategory.value = parent;
				selectedSubcategoryId.value = categoryId.value;
			} else {
				parentCategory.value = null;
				selectedSubcategoryId.value = undefined;
			}
			
			catalogReady.value = true;
			isNavigating.value = false; 
		} else {
			console.warn('Категория не найдена:', categoryId.value);
			currentCategory.value = null;
			parentCategory.value = null;
			catalogReady.value = false;
			isNavigating.value = false; 
		}
	} else if (catalogItems.value.length) {
		catalogReady.value = true;
		isNavigating.value = false; 
	}
};

watch(categoryId, () => {
	selectedSubcategoryId.value = undefined;
	catalogReady.value = false;
	
	if (route.params.subcategoryId && isStandardRoute.value) {
		router.replace(`/standard_catalog_products/${categoryId.value}`);
	}
});

watch([categoryId, () => catalogItems.value.length, isStandardRoute], updateCategory, { immediate: true });

watch(() => route.params.subcategoryId, (newSubcategoryId) => {
  if (newSubcategoryId && typeof newSubcategoryId === 'string') {
    selectedSubcategoryId.value = newSubcategoryId;
  } else {
    selectedSubcategoryId.value = undefined;
  }
});

// Инициализация избранного для корректного отображения состояния сердечек
const { initFavorites } = useFavorites();

onMounted(async () => {
  console.log('🛍️ [CATALOG_PRODUCTS] Инициализация избранного для каталога...');
  try {
    await initFavorites();
    console.log('✅ [CATALOG_PRODUCTS] Избранное инициализировано');
  } catch (error) {
    console.warn('❌ [CATALOG_PRODUCTS] Ошибка инициализации избранного:', error);
  }
});
</script>