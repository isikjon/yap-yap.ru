<template>
	<div
		class="md:~md/lg:~px-[24px]/[100px] l:pl-[185px] l:pr-[154px] lg:~lg:~px-[100px]/[480px] lg:mx-0 w-full xl:pl-[185px] xl:pr-[154px] max-w-[1920px] mx-auto xl:mx-auto"
	>
		<h1
			class="text-[25px] l:text-[64px] xl:text-[69px] md:text-[51px] font-bold mb-[15px] md:mb-[32px] mt-[1rem] ml-[15px] md:ml-[0] md:tracking-[1.8px]"
		>
			Гарантии и условия возврата
		</h1>

		<div class="warranty-section">
			<div
				class="warranty-intro m-[0_15px] l:mb-[50px] md:ml-[0] text-[16px] l:text-[18px] xl:text-20px"
			>
				<p class="intro-subtitle">
					Мы уверены в качестве наших товаров и поэтому предоставляем
					официальную гарантию на все запчасти, представленные в нашем
					интернет-магазине.
				</p>
			</div>

			<div class="warranty-content">
				<div class="warranty-card">
					<h2 class="warranty-card-title">Что это значит для вас?</h2>
					<div class="warranty-list">
						<div class="warranty-item">
							<div class="warranty-check"></div>
							<p>
								Все детали проходят тщательную проверку перед
								отправкой.
							</p>
						</div>

						<div class="warranty-item">
							<div class="warranty-check"></div>
							<p>
								Мы сотрудничаем только с проверенными
								поставщиками и производителями, чтобы исключить
								контрафакт.
							</p>
						</div>

						<div class="warranty-item">
							<div class="warranty-check"></div>
							<p>
								В случае обнаружения заводского брака или
								несоответствия заявленным характеристикам, вы
								можете вернуть или обменять товар в рамках
								гарантийного срока.
							</p>
						</div>
					</div>
				</div>

				<div class="warranty-card-with-bg">
					<h2 class="warranty-card-title">Условия гарантии:</h2>
					<div class="warranty-list">
						<div class="warranty-item">
							<div class="warranty-check"></div>
							<p>
								Гарантия распространяется на срок, указанный в
								документах к товару.
							</p>
						</div>

						<div class="warranty-item">
							<div class="warranty-check"></div>
							<p>
								Для оформления возврата или обмена сохраняйте
								чек и упаковку товара.
							</p>
						</div>

						<div class="warranty-item">
							<div class="warranty-check"></div>
							<p>
								Гарантия не покрывает повреждения, вызванные
								неправильной установкой или эксплуатацией.
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="payment-return-container">
			<div class="warranty-return-block">
				<div class="payment-methods-info"></div>

				<div class="payment-background">
					<img src="/images/payment-bg.jpg" alt="Оплата" />
				</div>
			</div>

			<div class="return-guarantee-card">
				<div class="return-guarantee-icons">
					<img
						src="/images/box-icon.svg"
						alt="Коробка"
						class="box-icon"
					/>
					<img
						src="/images/refund-icon.svg"
						alt="Возврат"
						class="refund-icon"
					/>
				</div>
				<h3 class="return-guarantee-title">Гарантия возврата</h3>
				<p class="return-guarantee-text">
					Если вы ошиблись с подбором запчасти или просто передумали,
					мы примем её обратно в магазине, где была совершена покупка.
				</p>
			</div>
			<img src="/public/images/mob.png" class="garantee-mob" alt="" />
		</div>
	</div>
</template>

<style scoped>
.warranty-section {
	margin: 50px 0 40px;
}

.warranty-intro {
	margin-bottom: 30px;
}

.warranty-intro .intro-subtitle {
	font-size: 16px;
	line-height: 1.4;
	color: #1b1b1b;
	max-width: 560px;
	margin: 0;
}
.warranty-content {
	display: flex;
	gap: 60px;
}

.warranty-card {
	background: url("/images/warranty-card-dark-bg.svg") no-repeat center;
	background-size: cover;
	border-radius: 30px;
	padding: 50px;
	border: 1px solid #e5e5e5;
	width: 100%;
	min-height: 433px;
	box-sizing: border-box;
}

.warranty-card-with-bg {
	background: url("/images/warranty-card-bg.svg") no-repeat center;
	background-size: cover;
	border-radius: 30px;
	padding: 50px;
	width: 100%;
	/* min-height: 433px; */
	box-sizing: border-box;
}

.warranty-card-title {
	font-size: 25px;
	font-weight: 700;
	line-height: 1.2;
	margin: 0 0 35px 0;
	color: #ffffff;
	width: 90%;
}

.warranty-card-with-bg .warranty-card-title {
	color: #ffffff;
	font-size: 25px;
	font-weight: 700;
	line-height: 1.2;
	margin: 0 0 35px 0;
	width: 90%;
}

.warranty-list {
	display: flex;
	flex-direction: column;
	gap: 35px;
}

.warranty-item {
	display: flex;
	align-items: flex-start;
	gap: 15px;
	width: 90%;
}

.warranty-check {
	flex-shrink: 0;
	width: 20px;
	height: 20px;
	background: url("/images/warranty-check.svg") no-repeat center;
	background-size: contain;
	margin-top: 2px;
}

.warranty-card-with-bg .warranty-check {
	background: url("/images/warranty-check.svg") no-repeat center;
	background-size: contain;
}

.warranty-item p {
	font-size: 16px;
	line-height: 1.4;
	margin: 0;
	color: #ffffff;
}

.warranty-card-with-bg .warranty-item p {
	color: #ffffff;
	font-size: 16px;
	line-height: 1.4;
}

/* Dark theme adjustments for warranty */
body.dark-theme .warranty-card {
	background: #2a2a2a;
	border-color: #404040;
}

body.dark-theme .warranty-intro .intro-subtitle {
	color: #ffffff;
}

body.dark-theme .warranty-card-title {
	color: #ffffff;
}

body.dark-theme .warranty-item p {
	color: #ffffff;
}
.garantee-mob {
	display: none;
}
/* Responsive warranty section */
@media (max-width: 1920px) {
	.warranty-intro {
		margin-bottom: 73px;
	}
	.warranty-card,
	.warranty-card-with-bg {
		padding: 71px;
	}

	.warranty-card-title,
	.warranty-card-with-bg .warranty-card-title {
		font-size: 36px;
	}
	.warranty-item p,
	.warranty-card-with-bg .warranty-item p {
		font-size: 20px;
	}
	.warranty-check,
	.warranty-card-with-bg .warranty-check {
		width: 30px;
		height: 30px;
	}
}
@media (max-width: 1700px) {
	.warranty-content {
		gap: 15px;
	}
	/* .warranty-card-with-bg {
		min-height: 495px;
	} */
	.warranty-card,
	.warranty-card-with-bg {
		padding: 50px;
	}

	.warranty-card-title,
	.warranty-card-with-bg .warranty-card-title {
		font-size: 25px;
	}
	.warranty-item p,
	.warranty-card-with-bg .warranty-item p {
		font-size: 18px;
	}
	.warranty-check,
	.warranty-card-with-bg .warranty-check {
		width: 30px;
		height: 30px;
	}
}
@media (max-width: 1024px) {
	.warranty-content {
		flex-direction: column;
	}
}
@media (max-width: 768px) {
	.warranty-content {
		grid-template-columns: 1fr;
		gap: 30px;
	}

	.warranty-card,
	.warranty-card-with-bg {
		padding: 30px 20px;
		width: 100%;
		height: auto;
	}

	.warranty-card-title,
	.warranty-card-with-bg .warranty-card-title {
		font-size: 20px;
		margin-bottom: 25px;
		width: 100%;
	}

	.warranty-list {
		gap: 25px;
	}

	.warranty-item {
		width: 100%;
	}
	.garantee-mob {
		display: block;
	}
	.payment-methods-info {
		display: none;
	}
	.warranty-section {
		margin-top: 10px;
	}
	.warranty-item p {
		font-size: 15px;
	}
	.warranty-card {
		min-height: 413px;
	}
	.warranty-card-with-bg {
		min-height: 377px;
		margin-bottom: 13px;
	}
}
@media (max-width: 576px) {
	.warranty-intro {
		margin-bottom: 22px;
	}
	.warranty-check,
	.warranty-card-with-bg .warranty-check {
		width: 20px;
		height: 20px;
	}
}

.payment-return-container {
	position: relative;
	height: 556px;
	border-radius: 30px;
	overflow: hidden;
	width: 100%;
	margin: 0 auto;
}

.warranty-return-block {
	position: relative;
	width: 100%;
	height: 100%;
}

.payment-methods-info {
	position: absolute;
	top: 0;
	left: 0;
	z-index: 2;
	padding: 50px;
	width: 100%;
	box-sizing: border-box;
}

.payment-methods-title {
	font-size: 25px;
	font-weight: 700;
	line-height: 1.2;
	color: #ffffff;
	margin: 0;
}

.payment-methods-list {
	display: flex;
	gap: 41px;
	align-items: flex-start;
}

.payment-method-item {
	display: flex;
	flex-direction: column;
	gap: 25px;
	max-width: 372px;
}

.payment-method-icon {
	width: 76px;
	height: 76px;
	background: #1b1b1b;
	border-radius: 10px;
	display: flex;
	align-items: center;
	justify-content: center;
	padding: 9px;
	box-sizing: border-box;
}

.payment-method-icon img {
	max-width: 58px;
	max-height: 58px;
	object-fit: contain;
}

.payment-method-item p {
	font-size: 16px;
	line-height: 1.4;
	color: #1b1b1b;
	margin: 0;
}

.payment-background {
	position: absolute;
	left: 0;
	width: 100%;
	max-height: 435px;
	height: 100%;
	z-index: 1;
}

.payment-background img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	border-radius: 30px;
}

.return-guarantee-card {
	position: absolute;
	top: 94px;
	left: 77px;
	width: 560px;
	background: rgba(245, 245, 245, 0.95);
	border-radius: 10px;
	padding: 30px;
	box-sizing: border-box;
	box-shadow: 0px 4px 19.2px 0px rgba(0, 0, 0, 0.13);
	z-index: 3;
	display: flex;
	flex-direction: column;
	gap: 10px;
}

.return-guarantee-icons {
	width: 77px;
	height: 62.62px;
	position: relative;
	margin-bottom: 10px;
}

.box-icon {
	position: absolute;
	top: 0;
	left: 0;
	width: 62.62px;
	height: 62.62px;
}

.refund-icon {
	position: absolute;
	top: 0;
	right: 0;
	width: 35.78px;
	height: 35.78px;
}

.return-guarantee-title {
	font-size: 25px;
	font-weight: 700;
	line-height: 1.2;
	color: #1b1b1b;
	margin: 0;
}

.return-guarantee-text {
	font-size: 16px;
	line-height: 1.4;
	color: #1b1b1b;
	margin: 0;
}

/* Dark theme support */
body.dark-theme .payment-methods-title,
body.dark-theme .payment-method-item p,
body.dark-theme .return-guarantee-title,
body.dark-theme .return-guarantee-text {
	color: #ffffff;
}

body.dark-theme .payment-method-icon {
	background: #2a2a2a;
}

body.dark-theme .return-guarantee-card {
	background: rgba(42, 42, 42, 0.7);
}

/* Responsive styles */
@media (max-width: 1920px) {
	.payment-background {
		max-height: 600px;
	}
	.return-guarantee-card {
		top: 132px;
		left: 134px;
		width: 750px;
		padding: 50px;
	}
	.return-guarantee-title {
		font-size: 35px;
	}
	.return-guarantee-text {
		font-size: 20px;
	}
	.box-icon {
		width: 73px;
		height: 76px;
	}
}
@media (max-width: 1700px) {
	.payment-background {
		max-height: 540px;
	}
	.return-guarantee-card {
		top: 137px;
		left: 93px;
		width: 670px;
		padding: 38px;
	}
	.return-guarantee-title {
		font-size: 25px;
	}
	.return-guarantee-text {
		font-size: 18px;
	}
}
@media (max-width: 1365px) {
	.warranty-card,
	.warranty-card-with-bg {
		padding: 40px;
	}
	.warranty-card-title {
		font-size: 25px;
	}
}
@media (max-width: 1024px) {
	.payment-methods-list {
		flex-direction: column;
		gap: 30px;
	}

	.payment-method-item {
		max-width: 100%;
	}

	.return-guarantee-card {
		position: static;
		width: 100%;
		margin-top: 30px;
	}

	.payment-return-container {
		height: auto;
	}

	.payment-methods-info {
		position: static;
		padding: 30px;
	}
	.return-guarantee-card {
		display: none;
	}
	.garantee-mob {
		display: block;
		width: 100%;
	}
	.payment-background {
		display: none;
	}
}

@media (max-width: 768px) {
	.payment-methods-info {
		padding: 20px;
	}

	.payment-methods-title {
		font-size: 22px;
		margin-bottom: 25px;
	}

	.payment-method-icon {
		width: 60px;
		height: 60px;
	}

	.payment-method-icon img {
		max-width: 42px;
		max-height: 42px;
	}

	.return-guarantee-card {
		padding: 20px;
		display: none;
	}

	.return-guarantee-title {
		font-size: 20px;
	}
}
</style>
