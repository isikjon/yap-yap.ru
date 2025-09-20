<template>
	<section>
		<div class="flex items-center justify-between x-ident">
			<h1
				class="title text-[25px] md:text-[50px] xl:text-[64px] mt-[19px] md:mt-[30px] mb-[11px] md:mb-[37px] l:mb-[45px] xl:mb-[70px]"
			>
				{{ title || "Каталог товаров" }}
			</h1>
			<svg
				v-if="appStore.view == 1"
				@click="appStore.view = 2"
				class="svg1 w-[41px] h-[41px] l:w-[50px] l:h-[50px] flex lg:hidden"
				viewBox="0 0 41 41"
				fill="none"
				xmlns="http://www.w3.org/2000/svg"
				style="cursor: pointer"
			>
				<rect
					x="0.5"
					y="0.5"
					width="40"
					height="40"
					rx="9.5"
					stroke="#C9C9C9"
				/>
				<rect
					x="6.5"
					y="13.1992"
					class="rect"
					width="28"
					height="2"
					rx="1"
					fill="#C9C9C9"
				/>
				<rect
					x="6.5"
					y="19.9993"
					class="rect"
					width="28"
					height="2"
					rx="1"
					fill="#C9C9C9"
				/>
				<rect
					x="6.5"
					y="26.7993"
					class="rect"
					width="28"
					height="2"
					rx="1"
					fill="#C9C9C9"
				/>
			</svg>
			<svg
				class="w-[41px] h-[41px] l:w-[50px] l:h-[50px] flex lg:hidden"
				v-if="appStore.view == 2"
				@click="appStore.view = 1"
				viewBox="0 0 41 41"
				fill="none"
				xmlns="http://www.w3.org/2000/svg"
			>
				<rect
					x="0.5"
					y="0.5"
					width="40"
					height="40"
					rx="9.5"
					stroke="#C9C9C9"
				/>
				<rect
					x="7"
					y="7"
					width="13"
					height="13"
					rx="3"
					fill="#C9C9C9"
				/>
				<rect
					x="22"
					y="7"
					width="13"
					height="13"
					rx="3"
					fill="#C9C9C9"
				/>
				<rect
					x="7"
					y="22"
					width="13"
					height="13"
					rx="3"
					fill="#C9C9C9"
				/>
				<rect
					x="22"
					y="22"
					width="13"
					height="13"
					rx="3"
					fill="#C9C9C9"
				/>
			</svg>
		</div>

		<div
			class="~/md:~pl-[20px]/[24px] m:pl-[15px] md:~md/lg:~px-[24px]/[100px] l:pl-[185px] l:pr-[154px] lg:~lg:~px-[100px]/[480px] lg:mx-0 w-full xl:pl-[185px] xl:pr-[154px] max-w-[1920px] mx-auto xl:mx-auto block justify-between pb-[10px] max-w-[100%] overflow-hidden mb-[13px] md:pb-[54px] md:mb-[70px] lg:mb-0"
		>
			<CategoryList
				v-if="hasSubcategories"
				:categories="categoryNames"
				:selectedCategory="selectedCategoryName"
				@category-selected="handleCategorySelected"
				:key="'category-list-' + (props.selectedSubcategoryId || 'all')"
			/>

			<div
				class="items-center mb-[15px] hidden lg:flex float-right relative"
			>
				<a
					href="#"
					class="text-[#777] hover:text-[#1B1B1B] mr-[15px] flex items-center l:text-[20px] xl:text-[22px] l:mr-[35px]"
					@click="resetFilters"
				>
					Сбросить
					<svg
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M6.4 19L5 17.6L10.6 12L5 6.4L6.4 5L12 10.6L17.6 5L19 6.4L13.4 12L19 17.6L17.6 19L12 13.4L6.4 19Z"
							fill="black"
						/>
					</svg>
				</a>
				<svg
					v-if="appStore.view == 1"
					@click="appStore.view = 2"
					class="svg1 w-[41px] h-[41px] l:w-[50px] l:h-[50px]"
					viewBox="0 0 41 41"
					fill="none"
					xmlns="http://www.w3.org/2000/svg"
					style="cursor: pointer"
				>
					<rect
						x="0.5"
						y="0.5"
						width="40"
						height="40"
						rx="9.5"
						stroke="#C9C9C9"
					/>
					<rect
						x="6.5"
						y="13.1992"
						class="rect"
						width="28"
						height="2"
						rx="1"
						fill="#C9C9C9"
					/>
					<rect
						x="6.5"
						y="19.9993"
						class="rect"
						width="28"
						height="2"
						rx="1"
						fill="#C9C9C9"
					/>
					<rect
						x="6.5"
						y="26.7993"
						class="rect"
						width="28"
						height="2"
						rx="1"
						fill="#C9C9C9"
					/>
				</svg>

				<svg
					class="w-[41px] h-[41px] l:w-[50px] l:h-[50px]"
					v-if="appStore.view == 2"
					@click="appStore.view = 1"
					viewBox="0 0 41 41"
					fill="none"
					xmlns="http://www.w3.org/2000/svg"
				>
					<rect
						x="0.5"
						y="0.5"
						width="40"
						height="40"
						rx="9.5"
						stroke="#C9C9C9"
					/>
					<rect
						x="7"
						y="7"
						width="13"
						height="13"
						rx="3"
						fill="#C9C9C9"
					/>
					<rect
						x="22"
						y="7"
						width="13"
						height="13"
						rx="3"
						fill="#C9C9C9"
					/>
					<rect
						x="7"
						y="22"
						width="13"
						height="13"
						rx="3"
						fill="#C9C9C9"
					/>
					<rect
						x="22"
						y="22"
						width="13"
						height="13"
						rx="3"
						fill="#C9C9C9"
					/>
				</svg>
			</div>
		</div>
	</section>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { useAppStore } from "@/App/store/app";
import CategoryList from "@/widgets/catalog/CategoryList.vue";
import { cleanCategoryName } from "@/shared/utils";
import type { ICatalogItem } from "@/shared/types";

const appStore = useAppStore();

interface Props {
	title?: string;
	currentCategory?: ICatalogItem | null;
	selectedSubcategoryId?: number | string;
}

const props = defineProps<Props>();

const emit = defineEmits<{
	"subcategory-selected": [subcategoryId: number | string | undefined];
}>();

const hasSubcategories = computed(() => {
	return (
		props.currentCategory?.has_subcategories &&
		props.currentCategory?.subcategories &&
		props.currentCategory.subcategories.length > 0
	);
});

const categoryNames = computed(() => {
	if (!hasSubcategories.value) return [];

	const names = ["Все"];
	props.currentCategory!.subcategories.forEach((sub) => {
		names.push(cleanCategoryName(sub.name));
	});
	return names;
});

const selectedCategoryName = computed(() => {
	if (!hasSubcategories.value) return "Все";

	if (!props.selectedSubcategoryId) {
		return "Все";
	}

	const selectedSubcategory = props.currentCategory?.subcategories.find(
		(sub) => {
			if (
				typeof sub.id === "number" &&
				typeof props.selectedSubcategoryId === "string"
			) {
				return sub.id === Number(props.selectedSubcategoryId);
			} else if (
				typeof sub.id === "string" &&
				typeof props.selectedSubcategoryId === "number"
			) {
				return Number(sub.id) === props.selectedSubcategoryId;
			} else {
				return sub.id === props.selectedSubcategoryId;
			}
		}
	);

	if (selectedSubcategory) {
		return cleanCategoryName(selectedSubcategory.name);
	} else {
		return "Все";
	}
});

const handleCategorySelected = (categoryName: string) => {
	if (categoryName === "Все") {
		emit("subcategory-selected", undefined);
		return;
	}

	const subcategory = props.currentCategory?.subcategories.find(
		(sub) => cleanCategoryName(sub.name) === categoryName
	);

	if (subcategory) {
		emit("subcategory-selected", subcategory.id);
	} else {
		console.warn("Подкатегория не найдена для имени:", categoryName);
	}
};

const resetFilters = (e: Event) => {
	e.preventDefault();
	emit("subcategory-selected", undefined);
};
</script>

<style>
.svg1 {
	cursor: pointer;
}
.svg1:hover .rect {
	fill: #000;
}
</style>
