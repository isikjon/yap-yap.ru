<template>
	<RouterLink
		:to="productLink"
		class="m:px-0 shrink-0 flex flex-col border border-[#E5E5E5] ~/md:~rounded-[15px]/[20px] overflow-hidden hover:shadow-md transition-all duration-200 group cursor-pointer xl:pt-[23px] xl:pl-[27px] relative"
		:class="[
			isHome
				? 'w-[calc(50vw-7px)] md:w-full md:max-w-[400px] lg:max-w-[400px]'
				: '',
			isFavorite
				? 'max-w-[100%] w-full lg:max-w-[270px] l:max-w-[400px]'
				: '',
		]"
	>
		<div
			class="flex relative items-center ~/md:~p-[14px]/[15px] lg:p-[20px_11px_10px_23px] ~/md:~h-[40px]/[64px] sm:pb-[10px]"
			:class="{
				'justify-between': product.labels.length,
				'justify-end': !product.labels.length,
			}"
		>
			<div
				v-if="
					(product.labels.length > 0 || product.discount) &&
					!product.isToProduct
				"
				class="flex items-center gap-2 text-blue font-bold ~/md:~text-[8px]/[14px] ~/md:~leading-[10px]/[17px]"
			>
				<span
					v-if="product.discount"
					class="~/md:~w-[39px]/[50px] ~/md:~h-[20px]/[28px] flex justify-center items-center text-white bg-blue rounded-[5px] ~/md:~text-[12px]/[14px] ~/md:~leading-[14px]/[17px] xl:text-[16px] xl:h-[38px] xl:w-[60px]"
					>-{{ product.discount }}%</span
				>
				<span class="max-w-[61%] md:max-w-full xl:text-[16px]">{{
					product.labels.join(", ")
				}}</span>
			</div>
			<button
				v-if="!product.isToProduct"
				@click.prevent="handleToggleFavorite"
				:disabled="favoritesLoading"
				class="~/md:~w-[19px]/[51px] ~/md:~h-[17px]/[50px] transition-transform duration-200 disabled:opacity-50"
			>
				<svg
					viewBox="0 0 51 50"
					xmlns="http://www.w3.org/2000/svg"
					class="svg"
					:style="{ fill: isProductFavorite ? '#0A49BC' : '#F2F2F2' }"
				>
					<path
						d="M18.075 11C13.0631 11 9 15.0174 9 19.9728C9 28.9456 19.725 37.1027 25.5 39C31.275 37.1027 42 28.9456 42 19.9728C42 15.0174 37.9369 11 32.925 11C29.856 11 27.1418 12.5066 25.5 14.8126C24.6632 13.6341 23.5515 12.6723 22.259 12.0086C20.9665 11.345 19.5314 10.999 18.075 11Z"
					/>
				</svg>
			</button>
		</div>

		<div
			class="~/md:~mt-[10px]/[15px] lg:mt-0 flex justify-center ~/md:~p-[10px]/[15px]"
		>
			<div class="m:h-[200px] lg:h-[155px] h-[85px] xl:h-[215px]">
				<img
					:src="product.image || 'https://kadotex.ru/images/products/no-photo.jpg'"
					alt="item"
					class="w-[100%] h-[100%] group-hover:scale-105 transition-transform duration-200"
					style="object-fit: contain"
				/>
			</div>
		</div>

		<div
			class="flex items-center ~/md:~gap-[5px]/[10px] ~/md:~px-[15px]/[20px] text-[#777777] ~/md:~text-[10px]/[14px] ~/md:~leading-[12px]/[17px] xl:text-[20px]"
		>
			<svg
				v-if="!product.inStock"
				class="~/md:~w-[12px]/[16px] ~/md:~h-[9px]/[12px]"
				viewBox="0 0 14 15"
				fill="none"
				xmlns="http://www.w3.org/2000/svg"
			>
				<path
					d="M1.4 14.5L0 13.1L5.6 7.5L0 1.9L1.4 0.5L7 6.1L12.6 0.5L14 1.9L8.4 7.5L14 13.1L12.6 14.5L7 8.9L1.4 14.5Z"
					fill="#0A49BC"
				/>
			</svg>

			<svg
				v-else
				class="~/md:~w-[12px]/[16px] ~/md:~h-[9px]/[12px]"
				viewBox="0 0 17 13"
				fill="none"
				xmlns="http://www.w3.org/2000/svg"
			>
				<path
					d="M5.7 12.5125L0 6.81255L1.425 5.38755L5.7 9.66255L14.875 0.487549L16.3 1.91255L5.7 12.5125Z"
					fill="#10E125"
				/>
			</svg>

			{{ product.inStock ? "Товар в наличии" : "Нет в наличии" }}
		</div>

		<div
			class="mt-2 ~/md:~text-[12px]/[18px] ~/md:~leading-[14px]/[22px] ~/md:~px-[15px]/[20px] group-hover:text-blue transition-colors duration-200 font-bold"
		>
			{{ product.name }}
		</div>

		<div
			class="mt-2 grow text-gray-500 ~/md:~px-[15px]/[20px] ~/md:~text-[10px]/[16px] ~/md:~leading-[12px]/[19px] mb-[80px]"
		>
			{{ product.code }} • {{ product.brand }}
		</div>

		<div
			v-if="!product.isToProduct"
			class="absolute bottom-[20px] left-0 right-0 flex items-center justify-between ~/md:~px-[15px]/[20px]"
		>
			<div
				v-if="product.price"
				class="flex flex-col md:flex-row items-start md:items-end ~/md:~gap-[5px]/[13px]"
			>
				<div
					v-if="product.oldPrice"
					class="text-[#8F8F8F] translate-y-[-2px] line-through ~/md:~text-[12px]/[18px] ~/md:~leading-[18px]/[22px] xl:text-[23px]"
				>
					{{ product.oldPrice }}₽
				</div>
				<div
					class="md:-order-1 ~/md:~text-[20px]/[25px] ~/md:~leading-[24px]/[30px] xl:text-[30px] font-bold"
				>
					{{ product.price }}₽
				</div>
			</div>

			<div v-else class="~/md:~text-[12px]/[18px] text-[#0A49BC] font-medium">
				{{ product.isForOrder ? "Заказать" : "Узнать цену" }}
			</div>

			<button
				@click.prevent="addToCart"
				:disabled="isAdding || !product.price || !product.inStock"
				class="~/md:~w-[28px]/[50px] ~/md:~h-[28px]/[50px] xl:w-[60px] xl:h-[60px] bg-black flex justify-center items-center ~/md:~rounded-[8px]/[10px] hover:opacity-80 transition-opacity duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
			>
				<BaseLoader
					v-if="isAdding"
					size="small"
					image-class="w-[60%] h-[60%]"
				/>
				<svg
					v-else
					class="w-[60%] h-[60%]"
					viewBox="0 0 20 20"
					fill="none"
					xmlns="http://www.w3.org/2000/svg"
				>
					<path
						d="M6 16C4.9 16 4.01 16.9 4.01 18C4.01 19.1 4.9 20 6 20C7.1 20 8 19.1 8 18C8 16.9 7.1 16 6 16ZM0 0V2H2L5.6 9.59L4.25 12.04C4.09 12.32 4 12.65 4 13C4 14.1 4.9 15 6 15H18V13H6.42C6.28 13 6.17 12.89 6.17 12.75L6.2 12.63L7.1 11H14.55C15.3 11 15.96 10.59 16.3 9.97L19.88 3.48C19.96 3.34 20 3.17 20 3C20 2.45 19.55 2 19 2H4.21L3.27 0H0ZM16 16C14.9 16 14.01 16.9 14.01 18C14.01 19.1 14.9 20 16 20C17.1 20 18 19.1 18 18C18 16.9 17.1 16 16 16Z"
						fill="white"
					/>
				</svg>
			</button>
		</div>

		<div
			v-if="product.isToProduct"
			class="grow ~/md:~mt-[5px]/[10px] ~/md:~mb-[5px]/[10px]"
		></div>
	</RouterLink>
</template>

<script setup lang="ts">
import { computed, ref } from "vue";
import type { IProductCard } from "@/shared/utils/productAdapter";
import { useFavorites } from "@/shared/composables";
import { useFavoritesStore } from "@/App/store/favorites";
import { useCartStore } from '@/App/store/cart';
import { BaseLoader } from "@/shared/ui";
import type {
	IProductDetailed,
	IUcatsProductDetailed,
} from "@/shared/types/product";

const props = defineProps<{
	product: IProductCard;
	isHome?: boolean;
	isFavorite?: boolean;
}>();

const cartStore = useCartStore();
const addProductToCart = cartStore.addProductToCart;
const error = cartStore.error;
const clearError = () => { cartStore.error = null; };
const {
	toggleFavorite,
	loading: favoritesLoading,
	favoriteIds,
} = useFavorites();
const isAdding = ref(false);

const productLink = computed(() => {
	// Для UCats товаров используем тот же идентификатор что и в productId
	let linkId = props.product.id;
	
	if (props.product.source === 'ucats') {
		if (!props.product.id || props.product.id === null || props.product.id === undefined || props.product.id === '') {
			linkId = props.product.code || props.product.id;
		}
	}
	
	const link = `/product/${linkId}`;
	console.log(`🔗 [PRODUCT_CARD] Product link:`, link);
	return link;
});

const productId = computed(() => {
	console.log(`🔍 [PRODUCT_CARD] Анализ ID товара:`, {
		id: props.product.id,
		code: props.product.code,
		source: props.product.source,
		fullProduct: props.product
	});
	
	// Для UCats товаров возвращаем строковый ID как есть (НЕ парсим в число!)
	if (props.product.source === 'ucats') {
		if (props.product.id && props.product.id !== null && props.product.id !== undefined && props.product.id !== '') {
			const stringId = props.product.id.toString();
			console.log(`✅ [PRODUCT_CARD] UCats товар с ID:`, stringId);
			return stringId;
		} else if (props.product.code) {
			// Используем code (article) как идентификатор для UCats товаров
			const codeAsId = `ucats_${props.product.code}`;
			console.log(`🔄 [PRODUCT_CARD] UCats товар без ID, используем code:`, codeAsId);
			return codeAsId;
		}
	}
	
	// Для обычных товаров
	const result = typeof props.product.id === "string" ? parseInt(props.product.id) : props.product.id;
	console.log(`📦 [PRODUCT_CARD] Обычный товар ID:`, result);
	return result;
});

const isProductFavorite = computed(() => {
	return favoriteIds.value.some(id => id === productId.value);
});

const handleToggleFavorite = async () => {
	const wasFavorite = isProductFavorite.value;
	const result = await toggleFavorite(productId.value);
	
	// Если товар добавлен в избранное и это UCats товар, кешируем его данные
	if (result && !wasFavorite && props.product.source === 'ucats') {
		const ucatsProduct = convertToProductFormat(props.product) as IUcatsProductDetailed;
		// Кешируем в store для мгновенного отображения в избранном
		const favoritesStore = useFavoritesStore();
		(favoritesStore as any).cacheUcatsProduct(String(productId.value), ucatsProduct);
	}
};

const convertToProductFormat = (
	productCard: IProductCard
): IProductDetailed | IUcatsProductDetailed => {
	if (productCard.source === "ucats") {
		return {
			id: productCard.id as string,
			name: productCard.name,
			alias: "",
			url: "",
			description: "",
			article: productCard.code,
			manufacturer: productCard.brand,
			category: { id: "", name: "", url: "" },
			meta: { title: "", description: "", keywords: "", robots: "" },
			images: productCard.image
				? [{ id: 1, url: productCard.image, filename: "" }]
				: [],
			properties: [],
			stickers: [],
			price_offers: [],
			related_products: [],
			reviews: { stats: { count: 0, average_rating: 0 }, items: [] },
			published: true,
			source: "ucats",
			ucats_data: {
				catalog_type: productCard.catalogType || "",
				group: productCard.group || "",
				endpoint: "",
				resolved_group: productCard.group || "",
				product_index: 0,
			},
		} as IUcatsProductDetailed;
	} else {
		return {
			id: productCard.id as number,
			name: productCard.name,
			alias: "",
			url: "",
			description: "",
			article: productCard.code,
			manufacturer: productCard.brand,
			category: { id: 1, name: "", url: "" },
			meta: { title: "", description: "", keywords: "", robots: "" },
			images: productCard.image
				? [{ id: 1, url: productCard.image, filename: "" }]
				: [],
			properties: [],
			stickers: [],
			price_offers: productCard.price
				? [
						{
							office_id: 1,
							storage_id: 1,
							storage_record_id: 1,
							price: productCard.price,
							price_formatted: `${productCard.price}₽`,
							price_crossed_out: productCard.oldPrice || 0,
							price_crossed_out_formatted: productCard.oldPrice
								? `${productCard.oldPrice}₽`
								: "",
							discount_percent: productCard.discount || 0,
							exist: productCard.inStock ? 1 : 0,
							time_to_exe: 1,
							reserved: 0,
							issued: 0,
						},
					]
				: [],
			related_products: [],
			reviews: { stats: { count: 0, average_rating: 0 }, items: [] },
			published: true,
		} as IProductDetailed;
	}
};

const addToCart = async () => {
	if (isAdding.value || !props.product.price) return;

	isAdding.value = true;
	clearError();

	try {
		const product = convertToProductFormat(props.product);
		const success = await addProductToCart(product, 1, "add");
		if (success) {
			await cartStore.fetchCartInfo();
			console.log("Товар успешно добавлен в корзину");
		} else {
			console.error(
				"Ошибка при добавлении товара в корзину:",
				error
			);
		}
	} catch (err) {
		console.error("Произошла ошибка:", err);
	} finally {
		isAdding.value = false;
	}
};

// const isHome = ref(false);
// const isFavorite = ref(false);
</script>

<style>
.svg:hover {
	fill: #0a49bc;
}
</style>
