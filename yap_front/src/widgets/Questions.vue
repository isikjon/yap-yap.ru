<template>
	<section class="x-ident mt-[60px] lg:mt-[120px]">
		<h2
			class="title ~/md:~mb-[30px]/[50px] xl:mb-[80px] l:mb-[60px] text-[50px] hidden md:block xl:text-[69px] l:text-[64px]"
		>
			Вопросы и ответы
		</h2>
		<h2 class="title ~/md:~mb-[35px]/[50px] md:hidden">Частые вопросы</h2>

		<div
			class="flex flex-col ~/md:~gap-[20px]/[20px] xl:gap-[30px] l:gap-[20px]"
		>
			<div
				v-for="(item, index) in questions"
				:key="index"
				:class="[
					'moon-bg-dark lg:bg-[#F5F5F5] lg:p-[30px] xl:pt-[39px] l:pt-[29px] xl:pr-[45px] l:pr-[35px] ~/md:~mb-[30px]/[20px] box-border lg:rounded-[15px] text-[#1E2028] font-normal ~/md:~text-[15px]/[16px] overflow-hidden transition-all duration-200',
					{ active: activeIndex === index },
				]"
				:style="
					activeIndex === index
						? { height: itemHeights[index] + 'px' }
						: { height: nameHeight + 'px' }
				"
			>
				<div class="max-h-full overflow-hidden">
					<div
						class="flex items-center justify-between font-bold md:font-normal ~/md:~pb-[20px]/[18px] ~/md:~text-[14px]/[22px] ~/md:~leading-[20px]/[28px] cursor-pointer ~/md:~h-[49px]/[63px]"
						@click="toggleQuestion(index)"
					>
						{{ item.question }}

						<button
							:class="[
								'svg ~/md:~w-[28px]/[45px] ~/md:~h-[28px]/[45px] l:h-[45px] l:w-[45px] xl:h-[60px] xl:w-[60px] xl:mt-[15px] l:mt-0 flex items-center justify-center outline-none ~/md:~rounded-[8px]/[10px] cursor-pointer transition-all duration-200 shrink-0 ml-4',
								activeIndex === index
									? 'bg-transparent border border-[#0A49BC]'
									: 'bg-blue hover:bg-transparent hover:border hover:border-[#0A49BC]',
							]"
						>
							<svg
								width="15"
								height="17"
								viewBox="0 0 15 17"
								xmlns="http://www.w3.org/2000/svg"
								:class="[
									'transition-transform duration-200 fill-[white] hover:fill-[#0A49BC]',
									activeIndex === index
										? 'rotate-180 fill-[#0A49BC]'
										: '',
								]"
							>
								<path
									d="M7.49924 1.42893V15.5711M7.49924 15.5711L13.9811 9.08926M7.49924 15.5711L1.01743 9.08926"
									:stroke="
										activeIndex === index
											? '#0A49BC'
											: 'white'
									"
									stroke-width="1.5"
									stroke-linecap="round"
									stroke-linejoin="round"
								/>
							</svg>
						</button>
					</div>

					<div
						id="questions__text"
						class="moon-white text-[#1E2028]/80 font-normal pb-[10px] ~/md:~mr-[60px]/[0] ~/md:~text-[12px]/[16px] ~/md:~leading-[15px]/[19px] xl:text-[20px] xl:mt-[27px] l:mt-[10px]"
					>
						{{ item.answer }}
					</div>
				</div>
			</div>
		</div>
	</section>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, nextTick, watch } from "vue";
import { useAppStore } from "@/App/store/app";

const appStore = useAppStore();

const questions = ref([
	{
		question: "Как найти нужную запчасть на сайте?",
		answer: "Используйте поиск по названию, артикулу или VIN-коду автомобиля. Если возникнут сложности, наши менеджеры помогут подобрать подходящую деталь.",
	},
	{
		question: "Как узнать срок доставки?",
		answer: "Срок доставки зависит от вашего региона и выбранного способа доставки. Мы работаем с такими компаниями как СДЭК, Boxberry и Почта России. Срок доставки указан на странице товара.",
	},
	{
		question: "Могу ли я вернуть товар если он не подошел?",
		answer: 'Да, вы можете вернуть товар в течение 14 дней с момента покупки, если он не был в использовании и сохранены все документы. Подробнее о возврате читайте в разделе "Гарантии и условия возврата".',
	},
	{
		question: "Как проверить подлинность запчастей?",
		answer: "Все запчасти проходят тщательную проверку на подлинность. Мы работаем только с официальными дилерами и поставщиками. Вы можете проверить подлинность запчасти на нашем сайте.",
	},
	{
		question: "Что делать если я получил бракованную деталь?",
		answer: "Если вы получили бракованную деталь, свяжитесь с нами и мы поможем вам ее заменить. Мы гарантируем качество всех запчастей и готовы помочь в любой ситуации.",
	},
]);

const activeIndex = ref<number | null>(null);
const itemHeights = ref<number[]>([]);

onMounted(async () => {
	await nextTick();
	calculateHeights();
	window.addEventListener("resize", calculateHeights);
});

watch(activeIndex, async () => {
	await nextTick();
	calculateHeights();
});

const nameHeight = computed(() => {
	const vw = appStore.width;
	const minHeight = 50;
	const maxHeight = 65;

	if (appStore.isDesktop && appStore.isLg) return 140;

	if (appStore.width === 1700) return 130;

	if (appStore.isLg) return 105;

	if (appStore.isMd) return 65;

	return minHeight + ((vw - 320) / (768 - 320)) * (maxHeight - minHeight);
});

// console.log(appStore.width);

const calculateHeights = () => {
	const elements = document.querySelectorAll("#questions__text");

	itemHeights.value = Array.from(elements).map((el) => {
		const textHeight = (el as HTMLElement).clientHeight;

		if (appStore.isDesktop && appStore.isLg) {
			return nameHeight.value + textHeight + 40;
		} else if (appStore.isLg) {
			return nameHeight.value + textHeight + 18;
		} else {
			return nameHeight.value + textHeight + 10;
		}
	});
};

const toggleQuestion = (index: number) => {
	if (activeIndex.value === index) {
		activeIndex.value = null;
	} else {
		activeIndex.value = index;
	}
};
</script>
<style>
.svg:hover path {
	stroke: #0a49bc;
}
</style>
