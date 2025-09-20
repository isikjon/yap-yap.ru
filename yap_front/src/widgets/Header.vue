<template>
	<header class="x-ident">
		<div
			class="flex py-[10px] md:py-[13px] l:py-[20px] xl:py-[21px] justify-between items-center lg:border-b lg:border-b-black/20"
		>
			<div
				class="flex gap-[74px] md:gap-[17px] xl:gap-[105px] items-center"
			>
				<RouterLink to="/">
					<img
						src="/images/logo.svg"
						alt="YAP"
						class="logo max-w-[85px] w-full l:hidden md:max-w-[170px]"
					/>
					<img
						src="/images/logo_big.svg"
						alt="YAP"
						class="logo hidden l:block xl:max-w-[222px] xl:w-full l:max-w-[200px] lg:max-w-[170px]"
					/>
					<img
						src="/images/logo_moon.svg"
						alt="YAP"
						class="moon-logo ~/md:~w-[85px]/[170px]"
					/>
				</RouterLink>

				<div v-if="!appStore.isMobile">
					<BaseSelect
						:options="CITIES_OPTIONS"
						v-model="city"
						placeholder="Город"
					/>
				</div>
			</div>

			<div
				class="flex items-center gap-[16px] lg:gap-[15px] xl:gap-[20px]"
			>
				<div
					v-if="!appStore.isMobile"
					class="flex items-center text-gray text-sm leading-[20px] lg:whitespace-nowrap l:text-[18px] xl:text-[20px]"
				>
					<span
						class="w-[30px] h-[30px] xl:w-[40px] xl:h-[40px] flex justify-center items-center"
					>
						<Icon icon="CALENDAR" />
					</span>

					<span>График с пн-вс c 10:00-19:00</span>
				</div>

				<a
					href="https://wa.me/79999676429"
					class="flex items-center whitespace-nowrap"
				>
					<Icon
						icon="WHATSAPP"
						class="w-[26px] h-[26px] l:w-[44px] l:h-[45px] lg:w-[35px] lg:h-[36px] xl:w-[50px] xl:h-[50px]"
					/>
					<span
						class="~/md:~text-[12px]/[22px] md:text-[18px] l:text-[28px] xl:text-[30px] ~/md:~leading-[20px]/[24.2px] text-blue font-bold"
					>
						+7 999 967 6429
					</span>
				</a>
				<label class="switch">
					<input type="checkbox" id="checkbox" @change="setTheme" />
					<span class="slider round"></span>
				</label>
			</div>
		</div>
	</header>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";
import { useAppStore } from "@/App/store/app";
import BaseSelect from "@/shared/ui/inputs/BaseSelect.vue";
import { CITIES_OPTIONS } from "@/shared/mocks/mocks";
import Icon from "@/shared/ui/Icon.vue";

const appStore = useAppStore();
const city = ref("moscow");

// Функция для создания CSRF токена
function initCSRFToken() {
	// Проверяем, есть ли уже мета-тег с CSRF токеном
	let csrfMeta = document.querySelector('meta[name="csrf-token"]');
	
	if (!csrfMeta) {
		// Создаем новый мета-тег
		csrfMeta = document.createElement('meta');
		csrfMeta.setAttribute('name', 'csrf-token');
		
		// Генерируем токен
		const token = generateCSRFToken();
		csrfMeta.setAttribute('content', token);
		
		// Добавляем в head
		document.head.appendChild(csrfMeta);
		
		console.log('CSRF токен создан:', token);
	} else {
		console.log('CSRF токен уже существует:', csrfMeta.getAttribute('content'));
	}
}

// Функция генерации CSRF токена
function generateCSRFToken(): string {
	// Создаем криптографически стойкий токен
	const array = new Uint8Array(32);
	crypto.getRandomValues(array);
	return Array.from(array, byte => byte.toString(16).padStart(2, '0')).join('');
}

// Функция переключения темы
function setTheme() {
	const checkbox = document.getElementById("checkbox") as HTMLInputElement;
	if (checkbox && checkbox.checked) {
		document.getElementsByTagName("body")[0].classList.add("moon");
		localStorage.setItem("moon", "1");
	} else {
		document.getElementsByTagName("body")[0].classList.remove("moon");
		localStorage.setItem("moon", "0");
	}
}

onMounted(() => {
	// Инициализируем CSRF токен при монтировании компонента
	initCSRFToken();
	
	// Восстанавливаем тему из localStorage
	if (localStorage.getItem("moon") == "1") {
		const checkbox = document.getElementById("checkbox") as HTMLInputElement;
		if (checkbox) {
			document.getElementsByTagName("body")[0].classList.add("moon");
			checkbox.checked = true;
		}
	}
});
</script>

<style>
/* The switch - the box around the slider */
.switch {
	position: relative;
	display: inline-block;
	width: 60px;
	height: 30px;
	@media (max-width: 1920px) {
		width: 89px;
		height: 40px;
	}
	@media (max-width: 1700px) {
		width: 70px;
		height: 35px;
	}
	@media (max-width: 1440px) {
		width: 60px;
		height: 30px;
	}
	@media (max-width: 320px) {
		width: 49px;
		height: 25px;
	}
}

/* Hide default HTML checkbox */
.switch input {
	display: none;
}

/* The slider */
.slider {
	position: absolute;
	cursor: pointer;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: #fff url(/public/images/moon.png) no-repeat 90% 50%;
	background-size: 16px auto;
	border: 1px solid #0a49bc;
	-webkit-transition: 0.4s;
	transition: 0.4s;
	@media (max-width: 1920px) {
		background-size: 24px auto;
	}
	@media (max-width: 1700px) {
		background-size: 16px auto;
	}
	@media (max-width: 1440px) {
		background-size: 16px auto;
	}
	@media (max-width: 320px) {
		background-size: 15px auto;
	}
}

.slider:before {
	position: absolute;
	content: "";
	height: 22px;
	width: 22px;
	left: 4px;
	top: 50%;
	transform: translateY(-50%);
	background-color: white;
	-webkit-transition: 0.4s;
	transition: 0.4s;
	background: #0a49bc;
	@media (max-width: 1920px) {
		width: 28px;
		height: 28px;
		left: 6px;
	}
	@media (max-width: 1700px) {
		height: 22px;
		width: 22px;
		left: 6px;
	}
	@media (max-width: 1440px) {
		left: 4px;
	}
	@media (max-width: 320px) {
		width: 15px;
		height: 15px;
		left: 5px;
	}
}

input:checked + .slider {
	background: #0a49bc url(/public/images/sun.png) no-repeat 6px 50%;
	background-size: 16px auto;
	@media (max-width: 1920px) {
		background-size: 24px auto;
	}
	@media (max-width: 1700px) {
		background-size: 16px auto;
	}
	@media (max-width: 1440px) {
		background-size: 16px auto;
	}
	@media (max-width: 320px) {
		background-size: 15px auto;
	}
}

input:focus + .slider {
	box-shadow: 0 0 1px #2196f3;
}

input:checked + .slider:before {
	-webkit-transform: translateX(26px) translateY(-50%);
	-ms-transform: translateX(26px) translateY(-50%);
	transform: translateX(26px) translateY(-50%);
	background: #fff;
	@media (max-width: 1920px) {
		transform: translateX(49px) translateY(-50%);
	}
	@media (max-width: 1700px) {
		transform: translateX(37px) translateY(-50%);
	}
	@media (max-width: 1440px) {
		transform: translateX(26px) translateY(-50%);
	}
	@media (max-width: 320px) {
		transform: translateX(20px) translateY(-50%);
	}
}

/* Rounded sliders */
.slider.round {
	border-radius: 34px;
}

.slider.round:before {
	border-radius: 50%;
}
</style>