<template>
	<section class="x-ident ~/md:~mt-[30px]/[60px] lg:mt-[120px]">
		<div
			class="title ~mb-[30px]/[60px] xl:mb-[81px] md:text-[50px] xl:text-[69px] l:text-[64px] text-[25px]"
		>
			Каталог поставщиков
		</div>

		<div v-if="loading" class="text-center py-8">
			<BaseLoader size="large" show-text text="Загрузка каталога..." />
		</div>

		<div v-else-if="error" class="text-center py-8 text-red-500">
			<div class="text-lg xl:text-xl">
				Ошибка загрузки каталога: {{ error }}
			</div>
		</div>

		<div
			v-else
			class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 ~/md:~gap-[10px]/[20px] lg:gap-5 xl:gap-[33px] sm:gap-x-[10px] sm:gap-y-[15px]"
		>
			<RouterLink
				v-for="item in displayedCategories"
				:key="item.id"
				:to="getCategoryPath(item)"
				class="moon-bg-dark bg-[#F1F1F1] bg-[url(/images/catalog/card-bg-test.png)] bg-contain bg-right bg-no-repeat w-full aspect-square max-h-[357px] ~/md:~rounded-[15px]/[30px] box-border ~/md:~p-[10px]/[20px] relative overflow-hidden cursor-pointer group"
			>
				<div
					class="absolute w-full h-full top-0 left-0 px-5 pb-2 flex flex-col items-end content-end justify-end bg-[#0A4ABFAD] text-white z-[5] opacity-0 fine:group-hover:opacity-100 transition-all duration-200"
				>
					<ul
						v-if="
							item.has_subcategories &&
							item.subcategories.length > 0
						"
						class="flex flex-wrap items-end content-end justify-end gap-2"
					>
						<li
							v-for="subcategory in item.subcategories.slice(
								0,
								8
							)"
							:key="subcategory.id"
							class="text-xs leading-[10px] inline whitespace-nowrap"
						>
							<RouterLink
								:to="getCategoryPath(subcategory, item)"
							>
								<span
									v-html="
										formatCategoryName(
											subcategory.name,
											true
										)
									"
								></span>
								({{ subcategory.count }})
							</RouterLink>
						</li>
					</ul>
					<RouterLink
						:to="getCategoryPath(item)"
						class="text-xs leading-[20px] font-bold mt-[3px] inline-block"
					>
						{{
							item.has_subcategories
								? "Смотреть все"
								: `Смотреть все (${item.count})`
						}}
					</RouterLink>
				</div>

				<div
					class="flex justify-between gap-3 items-start z-10 relative fine:group-hover:text-white duration-200 transition-colors"
				>
					<div
						class="~/md:~text-[12px]/[20px] xl:text-[28px] whitespace-pre-line"
						v-html="formatCategoryName(item.name, true)"
					></div>

					<Icon
						icon="ARROW_FULL"
						class="mt-[0.3em] ~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-blue fine:group-hover:text-white shrink-0 transition-colors"
					/>
				</div>

				<img
					:src="getImageUrl(item.image)"
					:alt="item.name"
					class="max-h-[220px] sm:~sm/md:~max-h-[100px]/[260px] md:~md/lg:~max-h-[160px]/[220px] absolute right-0 bottom-0 object-contain"
				/>
			</RouterLink>

			<RouterLink
				to="/catalog_categories"
				class="bg-blue hover:bg-[#083FA4] w-full aspect-square max-h-[357px] ~/md:~rounded-[20px]/[30px] box-border flex gap-[10px] items-center justify-center text-white ~/md:~text-[12px]/[20px] cursor-pointer"
			>
				<span>Смотреть все</span>

				<Icon
					icon="ARROW_FULL"
					class="~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-white shrink-0"
				/>
			</RouterLink>
		</div>
	</section>
</template>

<script setup lang="ts">
import { computed, onMounted } from "vue";
import Icon from "@/shared/ui/Icon.vue";
import { BaseLoader } from "@/shared/ui";
import { useCatalog, useImage } from "@/shared/composables";
import { formatCategoryName, getCategoryPath } from "@/shared/utils";

const { catalogItems, loading, error, loadCatalog } = useCatalog();
const { getImageUrl } = useImage();

const displayedCategories = computed(() => {
	return catalogItems.value.slice(0, 7);
});

onMounted(() => {
	loadCatalog();
});
</script>

<style scoped>
/* Специальное правило для изображения аксессуаров */
img[src*="accessories.png"] {
	max-height: unset !important;
}
</style>
