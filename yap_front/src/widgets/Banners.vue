<template>
	<section
		class="md:~md/lg:~px-[24px]/[100px] md:mx-auto lg:mx-0 w-full max-w-[1920px] ~md/lg:~pt-[27px]/[35px] xl:pt-[49px] lg:~lg:~px-[100px]/[480px] l:pl-[185px] l:pr-[154px] mx-auto xl:mx-auto"
	>
		<CommonSwiper
			:navigation="{
				nextEl: 'banners-next',
				prevEl: 'banners-prev',
			}"
			buttonPrevClass="!text-gray"
			pagination
		>
			<SwiperSlide v-for="item in promotions" :key="item.id">
				<div
					class="md:rounded-[15px] lg:rounded-[30px] relative ~/md:~h-[315px]/[383px] xl:h-[520px] l:h-[470px] overflow-hidden after:content-[''] after:absolute after:inset-0 after:z-[-1] after:bg-[linear-gradient(170deg,_white_0%,_transparent_70%)]"
				>
					<img
						:src="item.src"
						alt="banner"
						class="absolute z-[-1] right-0 w-full h-full object-cover object-[63%,0]"
					/>

					<div
						class="relative ~/md:~px-[15px]/[36px] ~/md:~py-[30px]/[45px] max-w-full md:max-w-[80%] h-full flex flex-col justify-between xl:justify-start xl:pl-[70px] xl:pt-[60px] l:py-[85px]"
					>
						<div>
							<h3
								class="title text-blue"
								v-html="item.title"
							></h3>

							<p
								class="text-[#000] ~/md:~mt-[15px]/[20px] ~/md:~text-[14px]/[21px] ~/md:~leading-[20px]/[30px]"
							>
								{{ item.description }}
							</p>
						</div>

						<BaseButton
							v-if="$route.path !== '/promotions'"
							to="/promotions"
							type="button"
							class="mb-[17px] lg:mb-[44px] ~/md:~w-[210px]/[254px] l:w-[350px] l:text-[24px] ~/md:~text-[14px]/[20px] ~/md:!~leading-[17px]/[29px] xl:p-[30px]"
							variant="black"
						>
							в акции
						</BaseButton>
					</div>
				</div>
			</SwiperSlide>
		</CommonSwiper>
	</section>
</template>

<script setup lang="ts">
import { PROMOTIONS } from "@/shared/mocks/mocks";
import type { IPRomotion } from "@/shared/types/promotion";
import BaseButton from "@/shared/ui/BaseButton.vue";
import CommonSwiper from "@/shared/ui/CommonSwiper.vue";
import { SwiperSlide } from "swiper/vue";
// import { ref } from 'vue';

// const images = ref(["/images/main/banner.png", "/images/v2.png", "/images/v3.png"]);

const promotions: IPRomotion[] = PROMOTIONS;
</script>
