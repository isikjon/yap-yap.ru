<template>
	<section
		class="px-[10px] m:pl-[15px] m:pr-0 md:~md/lg:~px-[24px]/[100px] md:pl-0 l:pl-[185px] l:pr-[154px] lg:~lg:~px-[100px]/[480px] lg:mx-0 w-full xl:pl-[185px] xl:pr-[154px] max-w-[1920px] mx-auto xl:mx-auto mt-[60px] lg:mt-[120px] l:mt-[140px]"
	>
		<div
			class="overflow-auto pb-[30px] ml-[-15px] custom-scroll md:ml-0 w-[calc(100%+30px)] md-w-full"
		>
			<div
				class="w-[206%] md:w-[150%] md:ml-0 lg:w-full grid grid-cols-4 lg:grid-cols-4 gap-[20px]"
			>
				<div
					v-for="(item, index) in salesItems"
					:key="index"
					class="border border-[#E5E5E5] ~/md:~rounded-[15px]/[20px] overflow-hidden hover:shadow-md transition-all duration-200 group pb-[45px]"
				>
					<div
						class="flex justify-between ~/md:~p-[10px]/[15px] l:py-[30px] l:px-[10px]"
					>
						<div
							v-if="item.labels.length > 0 || item.discount"
							class="flex items-center gap-2 text-[#0A49BC] font-bold"
						>
							<span
								v-if="item.discount"
								class="~/md:~w-[45px]/[55px] ~/md:~h-[25px]/[35px] flex justify-center items-center text-[#FFFFFF] bg-blue ~/md:~rounded-[4px]/[5px]"
								>-{{ item.discount }}%</span
							>
							{{ item.labels.join(", ") }}
						</div>
						<button
							class="w-[19px] h-[17px] md:~w-[25px]/[33px] md:~h-[20px]/[28px] group-hover:scale-110 transition-transform duration-200"
						>
							<svg
								viewBox="0 0 33 28"
								fill="none"
								xmlns="http://www.w3.org/2000/svg"
							>
								<path
									d="M9.075 2.24049e-06C4.06313 2.24049e-06 0 4.01736 0 8.97279C0 17.9456 10.725 26.1027 16.5 28C22.275 26.1027 33 17.9456 33 8.97279C33 4.01736 28.9369 2.24049e-06 23.925 2.24049e-06C20.856 2.24049e-06 18.1418 1.50662 16.5 3.81262C15.6632 2.63409 14.5515 1.67228 13.259 1.00861C11.9665 0.344952 10.5314 -0.00101585 9.075 2.24049e-06Z"
									fill="#F2F2F2"
								/>
							</svg>
						</button>
					</div>

					<div class="flex justify-center ~/md:~p-[10px]/[15px]">
						<img
							src="/images/battery-product.png"
							alt="item"
							class="group-hover:scale-105 transition-transform duration-200 max-w-[100px] md:max-w-[183px] l:max-w-[220px] xl:max-w-[260px]"
						/>
					</div>

					<div
						class="flex items-center text-[10px] md:text-[12px] ~/md:~gap-[5px]/[10px] ~/md:~px-[12px]/[20px] text-[#777777]"
					>
						<svg
							v-if="!item.inStock"
							width="14"
							height="15"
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
							width="17"
							height="13"
							viewBox="0 0 17 13"
							fill="none"
							xmlns="http://www.w3.org/2000/svg"
						>
							<path
								d="M5.7 12.5125L0 6.81255L1.425 5.38755L5.7 9.66255L14.875 0.487549L16.3 1.91255L5.7 12.5125Z"
								fill="#10E125"
							/>
						</svg>

						{{ item.inStock ? "Товар в наличии" : "Нет в наличии" }}
					</div>

					<div
						class="text-[12px] md:text-[20px] ~/md:~mt-[10px]/[15px] ~/md:~px-[15px]/[20px] group-hover:text-[#0A49BC] transition-colors duration-200 font-bold"
					>
						{{ item.name }}
					</div>

					<div
						class="text-[12px] md:text-[16px] ~/md:~mt-[5px]/[10px] text-gray-500 ~/md:~px-[15px]/[20px]"
					>
						{{ item.code }}
						{{ item.brand ? " • " + item.brand : "" }}
					</div>

					<div
						class="flex items-center justify-between ~/md:~px-[15px]/[20px]"
					>
						<div
							v-if="item.price"
							class="~/md:~text-[16px]/[20px] l:text-[28px] font-bold"
						>
							{{ item.price }}₽
						</div>
						<div
							v-else
							class="~/md:~text-[16px]/[20px] text-[#0A49BC] font-medium"
						>
							{{ item.isForOrder ? "Заказать" : "Узнать цену" }}
						</div>

						<button
							class="~/md:~w-[35px]/[45px] ~/md:~h-[35px]/[45px] l:h-[55px] l:w-[55px] bg-[#1C1C1C] flex justify-center items-center ~/md:~rounded-[8px]/[10px] hover:opacity-80 transition-opacity duration-200"
						>
							<svg
								width="20"
								height="20"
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
				</div>
			</div>
		</div>
		<div class="flex flex-col items-center gap-2 ~/md:~mt-[30px]/[0]">
			<RouterLink
				to="/catalog_products"
				class="rounded-[10px] mt-0 m:mt-[30px] w-[190px] md:w-[254px l:w-[304px] xl:w-[350px] text-[14px] md:text-[20px] text-[#0A49BC] uppercase mb-[5px] mx-auto text-center leading-[47px] md:leading-[67px] block border-[2px] border-solid border-[#0A49BC]"
				>Смотреть все</RouterLink
			>
			<div
				class="rounded-[10px] text-[#777] text-center text-[16px] l:text-[18px] xl:text-[20px] md:mb-[35px]"
			>
				Ещё 11 товаров по акции
			</div>
		</div>
	</section>
</template>

<script setup lang="ts">
import { ref } from "vue";

const salesItems = ref([
	{
		name: "Аккумулятор",
		code: "Обозначение",
		brand: null,
		inStock: true,
		isForOrder: false,
		price: 1544,
		discount: 10,
		labels: [],
	},
	{
		name: "Аккумулятор",
		code: "Обозначение",
		brand: null,
		inStock: true,
		isForOrder: false,
		price: 1544,
		discount: 10,
		labels: [],
	},
	{
		name: "Аккумулятор",
		code: "Обозначение",
		brand: null,
		inStock: true,
		isForOrder: false,
		price: 1544,
		discount: 10,
		labels: [],
	},
	{
		name: "Аккумулятор",
		code: "Обозначение",
		brand: null,
		inStock: true,
		isForOrder: false,
		price: 1544,
		discount: 10,
		labels: [],
	},
]);
</script>
