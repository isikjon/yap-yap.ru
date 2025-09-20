<template>
	<section
		class="px-[10px] m:px-0 m:pl-[15px] m:pr-0 md:~md/lg:~px-[24px]/[100px] md:pl-0 l:pl-[185px] l:pr-[154px] lg:~lg:~px-[100px]/[480px] lg:mx-0 w-full xl:pl-[185px] xl:pr-[154px] max-w-[1920px] mx-auto xl:mx-auto mt-[60px] lg:mt-[120px]"
	>
		<div
			class="overflow-auto pb-[52px] ml-[-15px] custom-scroll md:ml-0 w-[calc(100%+30px)] md-w-full"
		>
			<div
				class="md:max-w-[1920px] w-[100vw] md:w-full max-w-full flex overflow-auto custom-scroll md:grid md:grid-cols-3 lg:grid-cols-4 gap-[10px] md:gap-[20px]"
			>
				<div v-if="loading" class="col-span-full text-center py-8">
					<BaseLoader
						size="large"
						show-text
						text="Загрузка товаров..."
					/>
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
		</div>
		<RouterLink
			to="/catalog_products"
			class="text-[#0A49BC] uppercase rounded-[10px] mt-[30px] w-[190px] md:w-[254px] l:w-[300px] xl:w-[350px] text-[14px] md:text-[20px] mb-[12px] mx-auto text-center leading-[47px] md:leading-[67px] block border-[2px] border-solid border-[#0A49BC]"
			>Смотреть все</RouterLink
		>
		<div
			class="rounded-[10px] color-[#777] text-center text-[16px] md:text-[16px] l:text-[18px] xl:text-[20px]"
		>
			Ещё 11 товаров по акции
		</div>
	</section>
</template>

<script setup lang="ts">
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
