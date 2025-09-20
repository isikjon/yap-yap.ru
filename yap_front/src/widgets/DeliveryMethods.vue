<template>
	<section class="x-ident mb-[-40px] md:mb-[-26px]">
		<h2
			class="moon-white font-bold text-[18px] md:text-[25px] l:text-[35px] leading-[1.2] text-black mb-[35px] l:mb-[46px] xl:mb-[64px] m-0"
		>
			Способы доставки
		</h2>
		<div
			class="flex gap-[18px] md-gap-[48px] items-start md:flex-row flex-col"
		>
			<div class="flex-1 md:max-w-[50%] flex flex-col">
				<div
					class="flex flex-col ~/md:~gap-[2px]/[16px] order-2 md:order-[-1] md:mb-[30px]"
				>
					<div
						class="flex items-center ~/md:~gap-[12px]/[31px] mb-[35px] l:mb-[50px] xl:mb-[71px]"
					>
						<div
							class="md:w-[186px] l:w-[220px] xl:w-[240px] h-[59px] w-auto md:h-[76px] l:h-[90px] xl:h-[98px] bg-white rounded-[23px] flex items-center justify-center"
						>
							<img
								src="/images/sdek.svg"
								class="w-[100%] h-full md:ml-[-20px] object-cover"
								alt="CDEK"
							/>
						</div>
						<div
							class="w-[122px] md:w-[156px] l:w-[200px] xl:w-[220px] h-[59px] md:h-[76px] l:h-[90px] xl:h-[98px] rounded-[23px]"
						>
							<img
								src="/images/pickup-point.png"
								class="w-[100%] h-full md:ml-[-5px] rounded-[20px] md:rounded-[25px] object-cover"
								alt="Пункт самовывоза"
							/>
						</div>
					</div>
				</div>

				<p
					class="moon-white font-normal text-[16px] l:text-[18px] xl:text-[20px] leading-[1.4] text-black mb-[12px] l:mb-[30px] mb:mt-[24px]"
				>
					Сроки доставки зависят от вашего местоположения и выбранного
					способа. Мы всегда стараемся отправить заказ в день его
					оформления, чтобы вы получили свои запчасти как можно
					скорее.
				</p>
				<p
					class="moon-white font-normal text-[16px] l:text-[18px] xl:text-[20px] leading-[1.4] text-black mb-[15px]"
				>
					Вы всегда можете забрать свой заказ самовывозом по адресу:
				</p>

				<div
					class="flex items-center gap-[8px] text-[16px] l:text-[18px] xl:text-[20px order-3 md-order-1"
				>
					<svg
						width="14"
						height="20"
						viewBox="0 0 14 20"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M7 1.0625C3.58398 1.0625 0.8125 3.70035 0.8125 6.94922C0.8125 10.6875 4.9375 16.6116 6.45215 18.6578C6.51502 18.7441 6.59742 18.8144 6.69264 18.8629C6.78785 18.9114 6.89317 18.9366 7 18.9366C7.10683 18.9366 7.21215 18.9114 7.30737 18.8629C7.40258 18.8144 7.48498 18.7441 7.54785 18.6578C9.0625 16.6125 13.1875 10.6905 13.1875 6.94922C13.1875 3.70035 10.416 1.0625 7 1.0625Z"
							stroke="#0A49BC"
							stroke-linecap="round"
							stroke-linejoin="round"
						/>
						<path
							d="M7 9.3125C8.13909 9.3125 9.0625 8.38909 9.0625 7.25C9.0625 6.11091 8.13909 5.1875 7 5.1875C5.86091 5.1875 4.9375 6.11091 4.9375 7.25C4.9375 8.38909 5.86091 9.3125 7 9.3125Z"
							stroke="#0A49BC"
							stroke-linecap="round"
							stroke-linejoin="round"
						/>
					</svg>
					<a href="#" class="text-[#0A49BC] font-medium text-[14px]"
						>Адрес пункта самовывоза</a
					>
				</div>
			</div>

			<div class="md:mt-0 mt-[30px] md:w-[50%]">
				<div>
					<img
						src="/images/delivery-van.png"
						alt="Доставка"
						class="w-[100%] mt-[-20px] mb-[70px] md:mt-[-50px] md:mb-[25px] object-contain"
					/>
				</div>
			</div>
		</div>
	</section>
</template>
