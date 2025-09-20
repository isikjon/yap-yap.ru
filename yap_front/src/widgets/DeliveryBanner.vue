<template>
	<section
		class="~/md:~px-[0]/[24px] md:~md/lg:~px-[24px]/[100px] m:px-0 lg:~lg:~px-[100px]/[480px] ~/md:~mt-[32px]/[60px] l:pl-[185px] l:pr-[154px] l:mt-[190px] max-w-[1920px] xl:mx-auto"
	>
		<div
			class="bg-black ~/md:~pt-[30px]/[50px] pb-[50px] md:pb-7 ~/md:~pl-[15px]/[50px] ~/md:~pr-[3px]/[26px] text-white flex flex-col lg:flex-row gap-[25px] lg:gap-0 items-end lg:items-start ~/md:~rounded-[20px]/[30px] overflow-hidden h-[660px] md:h-auto lg:h-auto xl:h-[650px] l:h-[580px]"
		>
			<div class="flex-1 pr-3 xl:pt-[35px] xl:pl-[20px]">
				<h2 class="moon-white title xl:text-[69px] l:text-[64px]">
					Доставим по всей России
				</h2>

				<div
					class="moon-white ~/md:~text-[14px]/[16px] font-normal ~/md:~my-[30px]/[50px] sm:mb-[50px] l:text-[24px] l:mt-[80px] xl:mb-[56px] l:mb-[41px] l:w-[650px]"
				>
					Быстро доставим товар в любой магазин «Росско» или пункт
					выдачи транспортной компании СДЭК. Скорость обеспечена
					отгрузками с локальных складов, расположенных в вашем
					населённом пункте.
				</div>

				<div
					class="flex ~/md:~gap-[21px]/[20px] xl:gap-[38px] l:gap-[20px]"
				>
					<img
						src="/images/sdek.svg"
						alt="sdek"
						class="block l:hidden ~/md:~h-[40px]/[50px] sm:h-[49px] sm:w-[120px]"
					/>
					<img
						src="/images/sdek_test.png"
						alt="sdek"
						class="hidden l:block ~/md:~h-[40px]/[50px] sm:h-[49px] sm:w-[120px] xl:w-[155px] xl:h-[65px] l:w-[145px] l:h-[55px]"
					/>
					<img
						src="/images/boxberry.png"
						alt="boxberry"
						class="~/md:~h-[40px]/[50px] sm:h-[49px] sm:w-[100px] xl:w-[130px] xl:h-[65px]"
					/>
				</div>
			</div>

			<div class="relative">
				<div
					class="lg:relative lg:left-[125px] lg:top-[10px] xl:top-[18px] xl:left-[185px] lg:w-[250px] xl:w-[339px] lg:leading-5 ~/md:~p-[12px]/[17px] lg:translate-y-[40%] bg-[#F5F5F5] ~/md:~rounded-[8px]/[10px] inline-block text-[#606060] ~/md:~text-[14px]/[18px] font-normal xl:text-[20px] xl:leading-[32px]"
				>
					Наши склады<br />
					и магазины открыты<br />
					<span class="text-[#0A49BC]">в 145 городах</span> страны
				</div>

				<div class="with-gradient">
					<img
						src="/images/car-yap.png"
						alt="car"
						class="max-w-full md:max-w-[560px] xl:max-w-[790px] relative z-[2]"
					/>
				</div>
			</div>
		</div>
	</section>
</template>

<style lang="scss">
.with-gradient::after {
	content: "";
	position: absolute;
	inset: 0;
	background: radial-gradient(
		ellipse at center,
		rgba(255, 255, 255, 0.4),
		rgba(255, 255, 255, 0) 70%
	);
	pointer-events: none;
}
</style>
