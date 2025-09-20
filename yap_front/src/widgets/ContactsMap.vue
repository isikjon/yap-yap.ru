<template>
	<div
		class="relative w-full rounded-0 lg:rounded-[30px] h-[449px] lg:h-auto flex flex-col shadow-[0_4px_24px_0_rgba(0,0,0,0.07)]"
	>
		<div
			class="absolute top-0 left-0 w-full h-full xl:max-h-[835px] l:max-h-[740px] lg:h-max-h-[619px] rounded-0 lg:rounded-[30px]"
			style="overflow: hidden"
		>
			<a
				href="https://yandex.ru/maps/org/magazinavtozapchastey_rus/1450206948/?utm_medium=mapframe&utm_source=maps"
				style="
					color: #eee;
					font-size: 12px;
					position: absolute;
					top: 0px;
				"
				>Магазинавтозапчастей. рус</a
			><a
				href="https://yandex.ru/maps/1/moscow-and-moscow-oblast/category/auto_parts_and_auto_goods_store/184105320/?utm_medium=mapframe&utm_source=maps"
				style="
					color: #eee;
					font-size: 12px;
					position: absolute;
					top: 14px;
				"
				>Магазин автозапчастей и автотоваров в Москве и Московской
				области</a
			><a
				href="https://yandex.ru/maps/1/moscow-and-moscow-oblast/category/autocosmetics_auto_chemical_goods/184105294/?utm_medium=mapframe&utm_source=maps"
				style="
					color: #eee;
					font-size: 12px;
					position: absolute;
					top: 28px;
				"
				>Автокосметика, автохимия в Москве и Московской области</a
			>
			<iframe
				src="https://yandex.ru/map-widget/v1/org/magazinavtozapchastey_rus/1450206948/?azimuth=5.699259159198653&ll=37.147699%2C55.981318&z=18.1"
				width="100%"
				:height="appStore.isLg ? 1000 : 835"
				frameborder="1"
				allowfullscreen="true"
				class="relative transition-[filter] duration-300"
				:class="
					colorMap ? 'grayscale-0' : 'grayscale hover:grayscale-0'
				"
			></iframe>
		</div>
		<div
			class="w-screen md:~md/lg:~w-[600px]/[777px] l:w-full no-scroll overflow-auto flex items-center ~gap-[10px]/[30px] l:gap-[44px] mt-[20px] xl:gap-[33px] pl-[15px] l:pl-[53px] xl:pl-[62px] py-[30px]"
			style="z-index: 10"
			@mouseover="colorMap = true"
			@mouseout="colorMap = false"
		>
			<button
				@click="buildRoute"
				class="flex items-center gap-[9px] bg-white text-[#1E2028] border border-[#1E2028] rounded-[10px] text-sm lg:text-[16px] l:text-[18px] xl:text-[20px] font-normal leading-[1.5em] cursor-pointer transition-all duration-300 text-left hover:bg-[#f8f8f8] hover:translate-y-[-2px] p-[15px_20px] l:p-[20px_40px] xl:px-[60px] h-[55px] l:h-[60px] xl:h-[73px]"
			>
				<div class="relative w-[21px] h-[21px]">
					<img
						src="/images/map-icon.svg"
						alt="Map"
						class="absolute left-[3px] top-0 w-[18px] h-[21px]"
					/>
					<img
						src="/images/location-icon.svg"
						alt="Location"
						class="absolute left-[1px] top-0 w-[20px] h-[21px]"
					/>
				</div>
				<span class="whitespace-nowrap text-black"
					>Построить маршрут</span
				>
			</button>
			<button
				@click="callTaxi"
				class="flex min-w-[160px] l:min-w-[235px] items-center gap-[9px] bg-white text-[#1E2028] border border-[#1E2028] rounded-[5px] text-sm lg:text-[16px] l:text-[18px] xl:text-[20px] font-normal leading-[1.5em] cursor-pointer transition-all duration-300 text-left hover:bg-[#f8f8f8] hover:translate-y-[-2px] p-[15px_20px] l:p-[20px_40px] xl:px-[60px] h-[55px] l:h-[60px] xl:h-[73px]"
			>
				<img
					src="/images/taxi-icon.png"
					alt="Taxi"
					class="w-[25px] h-[25px]"
				/>
				<span class="whitespace-nowrap text-black">Вызвать такси</span>
			</button>

			<button
				@click="showDirections"
				class="flex mr-[15px] l:mr-0 items-center justify-center gap-[10px] p-[20px_30px] xl:px-[50px] h-[55px] l:h-[60px] xl:h-[73px] min-w-[150px] l:min-w-[200px] bg-[#1B1B1B] xl:text-[20px] border-none rounded-[10px] cursor-pointer transition-all duration-300 hover:bg-[#2a2a2a] hover:translate-y-[-2px] text-white"
			>
				<span class="whitespace-nowrap">Как добраться</span>
			</button>
		</div>

		<div class="hidden">
			<iframe
				src="https://yandex.ru/map-widget/v1/?um=constructor%3A5bacf60a9ffb6f796a59e20ed57087c98e20ed830214f226bcad1c267277b550&amp;source=constructor"
				width="750"
				height="620"
				frameborder="0"
				allowfullscreen
			></iframe>
			<div
				class="absolute left-1/2 top-1/2 transform translate-x-[-50%] translate-y-[-50%] bg-white rounded-[12px] shadow-[0_2px_8px_0_rgba(0,0,0,0.08)] flex items-center gap-[8px] p-[10px_18px] text-sm lg:text-[16px] font-medium text-black"
			>
				<svg
					width="24"
					height="24"
					viewBox="0 0 24 24"
					fill="none"
					xmlns="http://www.w3.org/2000/svg"
					class="w-[24px] h-[24px]"
				>
					<path
						d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"
						fill="#1B1B1B"
					/>
				</svg>
				<span>деревня Алабино, 1А</span>
			</div>
		</div>
	</div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import { useAppStore } from "@/App/store";

const appStore = useAppStore();

const colorMap = ref(false);

// Координаты магазина
const SHOP_COORDINATES = {
	latitude: 55.981318,
	longitude: 37.147699,
	address: "Московская область, городской округ Солнечногорск, рабочий посёлок Андреевка, с27М/1"
};

// Построить маршрут в Яндекс.Картах
const buildRoute = () => {
	const url = `https://yandex.ru/maps/?rtext=~${SHOP_COORDINATES.latitude},${SHOP_COORDINATES.longitude}&rtt=auto`;
	window.open(url, '_blank');
};

// Вызвать такси через Яндекс.Такси
const callTaxi = () => {
	const url = `https://taxi.yandex.ru/?from=${encodeURIComponent(SHOP_COORDINATES.address)}`;
	window.open(url, '_blank');
};

// Показать как добраться (открыть Яндекс.Карты с маршрутом)
const showDirections = () => {
	const url = `https://yandex.ru/maps/?pt=${SHOP_COORDINATES.longitude},${SHOP_COORDINATES.latitude}&z=18&l=map`;
	window.open(url, '_blank');
};
</script>
