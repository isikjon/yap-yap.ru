<template>
	<div class="lg:pl-[15px] static">
		<div
			class="relative moon-bg-dark flex content-start md:flex-col lg:flex-row self-start items-start flex-wrap rounded-[10px] pt-[20px] l:pt-[25px] xl:pt-[30px] bg-[#F9F9F9]"
		>
			<button
				@click="activeFilter = 1"
				:class="{
					'bg-[#0A49BC] text-[#fff] hover:bg-[#083FA4]':
						activeFilter == 1,
					'bg-white': activeFilter !== 1,
				}"
				class="mt-0 border max-w-[280px] md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px] h-[48px] xl:h-[65px] l:h-[55px] xl:text-[20px] border-[#0A49BC] mb-[20px] l:mb-[30px] w-full mx-[10px] leading-none p-[14px_0] my-0 rounded-[10px] uppercase"
			>
				Поиск по vin
			</button>
			<button
				@click="activeFilter = 2"
				:class="{
					'bg-[#0A49BC] text-[#fff] hover:bg-[#083FA4]':
						activeFilter == 2,
					'bg-white text-[#0A49BC]': activeFilter !== 2,
				}"
				class="h-[48px] mt-0 border max-w-[280px] md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px] xl:h-[65px] l:h-[55px] xl:text-[20px] w-full mb-[20px] l:mb-[30px] border-[#0A49BC] leading-none p-[14px_0] mx-[10px] my-0 rounded-[10px] uppercase"
			>
				Поиск по марке
			</button>
			<button
				@click="activeFilter = 3"
				:class="{
					'bg-[#0A49BC] text-[#fff] hover:bg-[#083FA4]':
						activeFilter == 3,
					'bg-white text-[#0A49BC]': activeFilter !== 3,
				}"
				class="h-[48px] mt-0 border max-w-[280px] md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px] xl:h-[65px] l:h-[55px] xl:text-[20px] w-full mb-[20px] l:mb-[30px] border-[#0A49BC] leading-none p-[14px_0] mx-[10px] my-0 rounded-[10px] uppercase"
			>
				Поиск по артикулу
			</button>
			<div
				class="flex w-full max-w-[280px] md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px] mx-[10px]"
				v-if="activeFilter == 1"
			>
				<input
					class="bg-[#f0f0f0] h-[48px] xl:h-[65px] l:h-[55px] xl:text-[20px] md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px] w-[calc(100%-42px)] rounded-[12px_0_0_12px] px-[10px]"
					type="text"
					placeholder="VIN или номер кузова"
					value=""
				/>
				<button
					class="bg-[#0A49BC] w-[42px] h-[48px] xl:h-[65px] l:h-[55px] xl:w-[54px] rounded-[0_12px_12px_0] text-center cursor-pointer hover:bg-[#083FA4]"
				>
					<svg
						width="23"
						height="21"
						class="inline-block"
						viewBox="0 0 23 21"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M1.00082 10.6066H22.214M22.214 10.6066L12.4913 0.883883M22.214 10.6066L12.4913 20.3293"
							stroke="white"
							stroke-linecap="round"
							stroke-linejoin="round"
						/>
					</svg>
				</button>
			</div>
			<select
				class="w-full max-w-[280px] md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px] xl:h-[65px] l:h-[55px] xl:text-[20px] mb-[15px] mx-[10px] l:mb-[30px] border h-[48px] border-[#C9C9C9] rounded-[10px] px-[10px]"
				v-if="activeFilter == 2"
			>
				<option
					class="md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px]"
				>
					Марка авто
				</option>
				<option
					class="md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px]"
				>
					Марка авто
				</option>
				<option
					class="md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px]"
				>
					Марка авто
				</option>
				<option
					class="md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px]"
				>
					Марка авто
				</option>
			</select>
			<input
				class="w-full max-w-[280px] md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px] mb-[15px] mx-[10px] bg-[#f0f0f0] rounded-[10px] h-[48px] xl:h-[65px] l:h-[55px] xl:text-[20px] px-[10px]"
				type="text"
				placeholder="VIN или номер кузова"
				value=""
				v-if="activeFilter == 2"
			/>
			<div
				class="flex w-full max-w-[280px] md:max-w-[400px] mx-[10px]"
				v-if="activeFilter == 2"
			>
				<input
					class="bg-[#f0f0f0] h-[48px] md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px] xl:h-[65px] l:h-[55px] xl:text-[20px] rounded-[12px_0_0_12px] px-[10px] w-full"
					type="text"
					placeholder="Что ищем?"
					value=""
				/>
				<button
					class="bg-[#0A49BC] w-[42px] h-[48px] xl:h-[65px] l:h-[55px] xl:w-[54px] rounded-[0_12px_12px_0] text-center cursor-pointer hover:bg-[#083FA4]"
				>
					<svg
						width="23"
						height="21"
						class="inline-block"
						viewBox="0 0 23 21"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M1.00082 10.6066H22.214M22.214 10.6066L12.4913 0.883883M22.214 10.6066L12.4913 20.3293"
							stroke="white"
							stroke-linecap="round"
							stroke-linejoin="round"
						/>
					</svg>
				</button>
			</div>
			<div
				class="flex w-full max-w-[280px] md:max-w-[400px] lg:max-w-[257px] l:max-w-[300px] xl:max-w-[350px] mx-[10px]"
				v-if="activeFilter == 3"
			>
				<input
					class="bg-[#f0f0f0] h-[48px] w-[calc(100%-42px)] rounded-[12px_0_0_12px] px-[10px] xl:h-[65px] l:h-[55px] xl:text-[20px]"
					type="text"
					placeholder="Артикул"
					value=""
				/>
				<button
					class="bg-[#0A49BC] w-[42px] h-[48px] xl:h-[65px] xl:w-[54px] l:h-[55px] rounded-[0_12px_12px_0] text-center cursor-pointer hover:bg-[#083FA4]"
				>
					<svg
						width="23"
						height="21"
						class="inline-block"
						viewBox="0 0 23 21"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M1.00082 10.6066H22.214M22.214 10.6066L12.4913 0.883883M22.214 10.6066L12.4913 20.3293"
							stroke="white"
							stroke-linecap="round"
							stroke-linejoin="round"
						/>
					</svg>
				</button>
			</div>
		</div>
	</div>
</template>
<script setup lang="ts">
import { ref } from "vue";

const activeFilter = ref(1);
</script>
