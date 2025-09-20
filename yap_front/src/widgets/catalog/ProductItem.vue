<template>
	<div
		class="flex border-b border-b-[#e4e4e4] flex-col md:flex-row items-center justify-between pb-[35px] l:pb-[55px] xl:pb-[77px] mb-[35px] relative"
	>
		<div class="w-full flex items-start lg:items-center">
			<img
				:src="product.image"
				style="object-fit: contain"
				class="max-w-[65px] lg:max-w-[173px] l:max-w-[200px] xl:max-w-[230px] w-full h-auto max-h-[65px] lg:max-h-[173px] l:max-h-[200px] xl:max-h-[230px] rounded-[15px] mr-[13px] md:mr-[24px] lg:mr-[20px]"
			/>
			<div
				class="w-[60%] md:w-[31%] xl:w-[37%] md:mb-[50px] lg:mr-[155px]"
			>
				<button
					class="whitespace-nowrap text-[#0A49BC] border border-[#0A49BC] rounded-[17px] mb-[25px] p-[6px_15px] text-[14px]"
				>
					Качество оригинала
				</button>
				<h3
					class="moon-white text-md text-[14px] md:text-[18px] text-[#1B1B1B] mb-10ox"
				>
					{{ product.name }}
				</h3>
				<p class="moon-white text-[#777] text-[16px]">
					{{ product.description }}
				</p>
			</div>
			<div class="w-[70%] md:w-[25%] hidden lg:block">
				<div
					v-if="product.inStock"
					class="flex items-center text-[#777] text-[14px] mb-[10px]"
				>
					<svg
						width="17"
						height="13"
						viewBox="0 0 17 13"
						class="mr-[7px]"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M5.7 12.5125L0 6.81255L1.425 5.38755L5.7 9.66255L14.875 0.487549L16.3 1.91255L5.7 12.5125Z"
							fill="#10E125"
						/>
					</svg>
					Товар в наличии
				</div>
				<div
					v-else-if="!product.inStock && !product.isForOrder"
					class="flex items-center text-[#777] text-[14px] xl:text-[18px] mb-[10px]"
				>
					<svg
						width="14"
						height="15"
						class="mr-[7px]"
						viewBox="0 0 14 15"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M1.4 14.5L0 13.1L5.6 7.5L0 1.9L1.4 0.5L7 6.1L12.6 0.5L14 1.9L8.4 7.5L14 13.1L12.6 14.5L7 8.9L1.4 14.5Z"
							fill="#0A49BC"
						/>
					</svg>
					Нет в наличии
				</div>
				<div
					v-else-if="product.isForOrder"
					class="flex items-center text-[#777] text-[14px] xl:text-[18px] mb-[10px]"
				>
					<svg
						width="14"
						height="15"
						class="mr-[7px]"
						viewBox="0 0 14 15"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M1.4 14.5L0 13.1L5.6 7.5L0 1.9L1.4 0.5L7 6.1L12.6 0.5L14 1.9L8.4 7.5L14 13.1L12.6 14.5L7 8.9L1.4 14.5Z"
							fill="#0A49BC"
						/>
					</svg>
					Товар под заказ
				</div>
				<div
					v-if="product.inStock"
					class="text-gray-500 text-sm xl:text-[18px]"
				>
					Забрать завтра <br />
					<div class="text-[#0A49BC] xl:text-[18px]">
						с 10:00 до 22:00
					</div>
				</div>
			</div>
		</div>
		<div
			class="w-full pl-[78px] md:pl-0 flex items-center justify-between gap-[50px] pr-[20px] md:pr-0"
		>
			<div
				class="w-[70%] md:w-[15%] md:mb-[10px] md:mr-[30px] flex flex-col md:flex-row items-start md:items-end ~/md:~gap-[5px]/[13px]"
			>
				<span
					v-if="product.oldPrice"
					class="text-[#777] text-[12px] md:text-[18px] xl:text-[20px] line-through mr-[10px] whitespace-nowrap"
				>
					{{ product.oldPrice }} ₽
				</span>
				<span
					v-if="product.price"
					class="text-[20px] md:text-[24px] font-bold whitespace-nowrap"
				>
					{{ product.price }} ₽
				</span>
				<span
					v-else
					class="text-[20px] md:text-[24px] font-bold whitespace-nowrap text-[#0A49BC]"
				>
					Узнать цену
				</span>
			</div>
			<div class="w-[39px] md:w-[50px] l:w-[60px] xl:w-[70px]">
				<button
					@click="handleToggleFavorite"
					:disabled="favoritesLoading"
					class="w-[50px] h-[50px] flex justify-center items-center bg-gray-200 hover:bg-gray-300 rounded-[15px] text-center disabled:opacity-50 transition-all duration-200"
				>
					<svg
						width="24"
						height="24"
						viewBox="0 0 51 50"
						xmlns="http://www.w3.org/2000/svg"
						:class="{
							'fill-red-500': isProductFavorite,
							'fill-gray-400': !isProductFavorite,
						}"
					>
						<path
							d="M18.075 11C13.0631 11 9 15.0174 9 19.9728C9 28.9456 19.725 37.1027 25.5 39C31.275 37.1027 42 28.9456 42 19.9728C42 15.0174 37.9369 11 32.925 11C29.856 11 27.1418 12.5066 25.5 14.8126C24.6632 13.6341 23.5515 12.6723 22.259 12.0086C20.9665 11.345 19.5314 10.999 18.075 11Z"
						/>
					</svg>
				</button>

				<RouterLink
					:to="productLink"
					class="flex justify-center items-center bg-[#0A49BC] hover:bg-[#083FA4] w-[39px] h-[39px] md:w-[50px] md:h-[50px] l:w-[60px] xl:w-[70px] l:h-[60px] xl:h-[70px] rounded-[5px] md:rounded-[15px] text-center"
				>
					<svg
						width="22"
						class="inline-block"
						height="22"
						viewBox="0 0 22 22"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M0.999559 11.0004H21.0004M21.0004 11.0004L11.8334 1.83337M21.0004 11.0004L11.8334 20.1675"
							stroke="white"
							stroke-width="2"
							stroke-linecap="round"
							stroke-linejoin="round"
						/>
					</svg>
				</RouterLink>
			</div>
		</div>
	</div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { useFavorites } from "@/shared/composables";
import { RouterLink } from "vue-router";

const props = defineProps({
	product: {
		type: Object,
		required: true,
	},
});

const {
	toggleFavorite,
	loading: favoritesLoading,
	favoriteIds,
} = useFavorites();

const productId = computed(() => {
	// Для UCats товаров возвращаем строковый ID как есть (НЕ парсим в число!)
	if (props.product.source === 'ucats') {
		if (props.product.id && props.product.id !== null && props.product.id !== undefined && props.product.id !== '') {
			const stringId = props.product.id.toString();
			return stringId;
		} else if (props.product.code) {
			// Используем code как идентификатор для UCats товаров
			const codeAsId = `ucats_${props.product.code}`;
			return codeAsId;
		}
	}
	
	// Для обычных товаров
	const result = typeof props.product.id === "string" ? parseInt(props.product.id) : props.product.id;
	return result;
});

const productLink = computed(() => {
	// Для UCats товаров используем тот же идентификатор что и в productId
	let linkId = props.product.id;
	
	if (props.product.source === 'ucats') {
		if (!props.product.id || props.product.id === null || props.product.id === undefined || props.product.id === '') {
			linkId = props.product.code || props.product.id;
		}
	}
	
	const link = `/product/${linkId}`;
	console.log(`🔗 [PRODUCT_ITEM] Product link:`, link);
	return link;
});

const isProductFavorite = computed(() => {
	return favoriteIds.value.includes(productId.value);
});

const handleToggleFavorite = async () => {
	console.log(`🖱️ [PRODUCT_ITEM] Нажата кнопка избранного для товара ID:`, productId.value);
	console.log(`📊 [PRODUCT_ITEM] Текущее состояние - в избранном:`, isProductFavorite.value);
	
	const result = await toggleFavorite(productId.value);
	
	console.log(`📋 [PRODUCT_ITEM] Результат операции:`, result);
	console.log(`📊 [PRODUCT_ITEM] Новое состояние - в избранном:`, isProductFavorite.value);
};
</script>
