<template>
	<section
		class="~/md:~mt-[30px]/[60px] lg:mt-[120px] md:~md/lg:~px-[24px]/[100px] lg:~lg:~px-[100px]/[480px] m:px-0 l:pl-[185px] l:pr-[154px] mx-auto max-w-[1920px] xl:mx-auto"
	>
		<div
			class="flex ~/md:~px-[20px]/[24px] m:px-[15px] md:px-0 items-center justify-between gap-10 ~/md:~mb-[30px]/[50px] xl:mb-[72px]"
		>
			<h2
				class="title text-[17px] md:text-[50px] xl:text-[69px] l:text-[64px]"
			>
				Товары по скидке
			</h2>

			<RouterLink
				to="/catalog_products"
				class="shrink-0 flex items-center ~/md:~gap-[5px]/[10px] ~/md:~text-[12px]/[16px] ~/md:~leading-[17px]/[19px] text-blue"
			>
				<span>Смотреть все</span>
				<Icon
					icon="ARROW_FULL"
					class="~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px]"
				/>
			</RouterLink>
		</div>

		<div
			class="md:max-w-[1920px] w-[100vw] px-[2px] md:w-full max-w-full flex overflow-auto custom-scroll md:grid md:grid-cols-3 lg:grid-cols-4 gap-[10px] md:gap-[20px]"
		>
			<div v-if="loading" class="col-span-full text-center py-8">
				<BaseLoader size="large" show-text text="Загрузка товаров..." />
			</div>
			<div
				v-else-if="error"
				class="col-span-full text-center py-8 text-red-500"
			>
				{{ error }}
			</div>
			<ProductCard
				v-else
				v-for="(product, index) in salesItems"
				:key="index"
				:product
				:isHome="true"
			/>
		</div>
	</section>
</template>

<script setup lang="ts">
import Icon from "@/shared/ui/Icon.vue";
import { computed } from "vue";
import ProductCard from "./cards/ProductCard.vue";
import { useDiscountProducts } from "@/shared/composables/useDiscountProducts";
import { adaptProductForCard } from "@/shared/utils/productAdapter";
import { BaseLoader } from "@/shared/ui";

const { products, loading, error } = useDiscountProducts();

const salesItems = computed(() =>
	products.value.map((product) => adaptProductForCard(product))
);
</script>
