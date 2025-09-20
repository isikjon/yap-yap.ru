<template>
	<div class="flex items-center relative">
		<button class="block md:hidden" @click="isModalOpen = true">
			<img
				src="../../../public/images/catalog/filter_catalog_categories.svg"
				alt="filter"
			/>
		</button>
		<ModalFilter v-if="isModalOpen" @close="isModalOpen = false" />
		<div
			class="ml-0 lg:ml-0 rounded-l-[20px] overflow-auto max-w-[calc(100%-40px)] md:max-w-full lg:max-w-full w-full absolute left-[40px] md:left-0 top-[-1px] lg-static"
		>
			<ul class="flex gap-1 md:gap-3 mb-[15px]">
				<li
					v-for="(category, index) in categories"
					:key="index"
					class="flex-shrink-0 last:~/md:~pr-[20px]/[24px] last:m:pr-[15px] last:md:pr-0 mr-[10px]"
				>
					<button
						class="rounded-[20px] p-[5px_13px] md:p-[10px_26px] xl:px-[33px] whitespace-nowrap h-[34px] md:h-[44px] flex items-center justify-center leading-tight"
						:class="{
							'bg-[#0A49BC] text-white':
								selectedCategory === category,
							'moon-bg-dark bg-[#F5F5F5] text-[#0A49BC] hover:bg-[#0A49BC] hover:text-white':
								selectedCategory !== category,
						}"
						@click="handleCategoryClick(category)"
						:title="String(category)"
					>
						{{ category }}
					</button>
				</li>
			</ul>
		</div>
	</div>
</template>
<script setup lang="ts">
import { defineProps, defineEmits, ref } from "vue";
import ModalFilter from "./ModalFilter.vue";

defineProps({
	categories: {
		type: Array,
		required: true,
	},
	selectedCategory: {
		type: String,
		required: true,
	},
});

const emit = defineEmits(["category-selected"]);

const handleCategoryClick = (category: unknown) => {
	emit("category-selected", category as string);
};

const isModalOpen = ref(false);
</script>
