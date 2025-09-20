/// <reference types="vite/client" />

declare module "vue-the-mask";
declare module "swiper/vue" {
	import { DefineComponent } from "vue";
	export const Swiper: DefineComponent;
	export const SwiperSlide: DefineComponent;
}
