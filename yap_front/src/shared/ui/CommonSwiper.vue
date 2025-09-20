<template>
	<div class="relative grid w-full group">
		<button
			v-if="navigation"
			class="absolute z-[20] -left-[10px] md:left-0 top-1/2 -translate-y-1/2 flex shrink-0 justify-center items-center w-10 h-10 text-white rounded-full disabled:opacity-70 disabled:pointer-events-none transition-[background-color,opacity] duration-100 fine:duration-300"
			:class="[navigation.prevEl, buttonPrevClass]"
			type="button"
		>
			<Icon icon="ARROW" class="w-[50%] h-[50%] rotate-90" />
		</button>

		<Swiper
			:modules="swiperModules"
			:pagination="swiperPagination"
			:initialSlide
			:speed="autoplay ? 10000 : undefined"
			:autoplay="autoplay ? autoplayOptions : false"
			:navigation="swiperNavigation"
			:breakpoints="swiperProperties"
			:grabCursor="true"
			:loop
			@swiper="onSwiper"
			@slideChange="onSlideChange"
			class="w-full"
		>
			<slot></slot>
		</Swiper>

		<button
			v-if="navigation"
			class="absolute z-[20] -right-[10px] md:right-0 top-1/2 -translate-y-1/2 flex shrink-0 justify-center items-center w-10 h-10 text-white rounded-full disabled:opacity-70 disabled:pointer-events-none transition-[background-color,opacity] duration-100 fine:duration-300"
			:class="[navigation.nextEl, buttonNextClass]"
			type="button"
		>
			<Icon icon="ARROW" class="w-[50%] h-[50%] rotate-[-90deg]" />
		</button>
	</div>
</template>

<script setup lang="ts">
import { Swiper } from "swiper/vue";
import type { AutoplayOptions, SwiperModule } from "swiper/types";
import { Navigation, Autoplay, Thumbs, Pagination } from "swiper/modules";
import { ref } from "vue";
//@ts-ignore
import "swiper/css";
import Icon from "@/shared/ui/Icon.vue";

const props = withDefaults(
	defineProps<{
		autoplay?: boolean;
		sliderClass?: string;
		initialSlide?: number;
		properties?: object;
		navigation?: {
			nextEl: string;
			prevEl: string;
		};
		buttonNextClass?: string;
		buttonPrevClass?: string;
		pagination?: object | boolean;
		thumbs?: { swiper: typeof Swiper };
		loop?: boolean;
		init?: (swiper: typeof Swiper) => void;
	}>(),
	{
		initialSlide: 0,
	}
);

const emit = defineEmits<{
	(event: "slideChange", index: number): void;
}>();

const swiperPagination = ref(
	props.pagination === true ? { clickable: true } : false
);
const swiperNavigation = ref(
	props.navigation
		? {
				nextEl: `.` + props.navigation.nextEl,
				prevEl: `.` + props.navigation.prevEl,
			}
		: false
);

const swiperProperties = ref(
	props.properties || {
		1366: {
			spaceBetween: 24,
			slidesPerView: "auto",
		},
		320: {
			spaceBetween: 16,
			slidesPerView: "auto",
		},
	}
);

const swiperModules: SwiperModule[] = [];
if (props.autoplay) swiperModules.push(Autoplay);
if (props.navigation) swiperModules.push(Navigation);
if (props.pagination) swiperModules.push(Pagination);
if (props.thumbs) swiperModules.push(Thumbs);

const autoplayOptions: AutoplayOptions = {
	disableOnInteraction: false,
	delay: 0,
};

const onSwiper = (swiperInstance: typeof Swiper) => {
	if (props.init) props.init(swiperInstance);
};

const onSlideChange = (swiperInstance: typeof Swiper) => {
	const currentIndex = swiperInstance.activeIndex;
	emit("slideChange", currentIndex);
};
</script>

<style lang="scss">
.swiper-pagination {
	@apply absolute z-[20] ~/md:~bottom-[8.82px]/[15px] left-1/2 -translate-x-[calc(50%+5px)] flex ~/md:~gap-[6.9px]/[9px];

	&-bullet {
		@apply block w-[5.5px] h-[5.5px] md:w-[7px] md:h-[7px] shrink-0 rounded-full border border-blue transition-[transform,background-color] cursor-pointer;
	}

	&-bullet-active {
		@apply block scale-[1.8] bg-blue;
	}
}
</style>
