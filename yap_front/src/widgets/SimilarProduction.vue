<template>
	<section class="~mt-[60px]/[120px] w-screen overflow-hidden">
		<div
			class="x-ident flex items-center justify-between gap-10 ~/md:~mb-[30px]/[50px]"
		>
			<h2 class="title">Похожие</h2>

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
			class="md:~md/lg:~px-[24px]/[100px] lg:~lg:~px-[100px]/[150px] mx-auto md:max-w-[1920px] w-full max-w-full flex overflow-auto custom-scroll md:grid md:grid-cols-3 lg:grid-cols-4 gap-[10px] md:gap-[20px]"
			style="padding: 0 12px;"
		>
			<ProductCard
				v-for="(product, index) in salesItems"
				:key="index"
				:product
			/>
		</div>
	</section>
</template>

<script setup lang="ts">
import { ref } from "vue";
import ProductCard from "./cards/ProductCard.vue";
import Icon from "@/shared/ui/Icon.vue";
import type { IProductCard } from "@/shared/utils/productAdapter";

const salesItems = ref<IProductCard[]>([
	{
		id: 1,
		name: "Лампа H1 12V 100W P14.5S",
		code: "L10100",
		brand: "LYNXauto",
		inStock: false,
		isForOrder: false,
		price: null,
		discount: null,
		labels: [],
	},
	{
		id: 2,
		name: "Лампа H1 12V 100W P14.5S",
		code: "L10100",
		brand: "LYNXauto",
		inStock: false,
		isForOrder: true,
		price: null,
		discount: null,
		labels: ["Товар под заказ"],
	},
	{
		id: 3,
		name: "Лампа H1 12V 100W P14.5S",
		code: "L10100",
		brand: "LYNXauto",
		inStock: true,
		isForOrder: false,
		price: 144,
		discount: null,
		labels: [],
	},
	{
		id: 4,
		name: "Лампа H1 12V 100W P14.5S",
		code: "L10100",
		brand: "LYNXauto",
		inStock: false,
		isForOrder: false,
		price: null,
		discount: 10,
		labels: ["Новинка"],
	},
]);
</script>

<style scoped>
/* Отступы для блока x-ident: 
   - >=900px: clamp-паддинги слева/справа
   - <900px: фиксированный padding 0 12px
*/
@media (min-width: 900px) {
	.x-ident {
		padding-left: clamp(100px, -836.97px + 68.59vw, 480px);
		padding-right: clamp(100px, -836.97px + 68.59vw, 480px);
	}
}

@media (max-width: 899.98px) {
	.x-ident {
		padding: 0 12px;
	}
}
</style>
