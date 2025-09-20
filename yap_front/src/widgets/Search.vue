<template>
	<div class="x-ident min-h-[52px] lg:min-h-[159px]">
		<section
			class="~/md:~pt-[10px]/[15px] xl:pt-[20px] flex ~/md:~gap-[10px]/[15px]"
			:class="{
				'~/md:~px-[20px]/[24px] md:~md/lg:~px-[24px]/[100px] l:pl-[185px] l:pr-[154px] lg:~lg:~px-[100px]/[480px] xl:pl-[187px] xl:pr-[177px] mx-auto xl:mx-auto':
					scroll,
			}"
			id="menu"
		>
			<button
				@click="MenuToggle"
				type="button"
				class="button lg:mt-[39px] l:w-[80px] l:h-[81px] xl:w-[90px] xl:h-[91px] hover:bg-[#083FA4] ~/md:~w-[42px]/[70px] ~/md:~h-[42px]/[70px] flex justify-center items-center ~/md:~rounded-[5px]/[10px] bg-blue text-white"
			>
				<Icon icon="MENU" class="w-6 h-6" v-if="!menu" />

				<svg
					class="md:w-[28px] md:h-[28px] w-[20px] h-[20px]"
					viewBox="0 0 28 28"
					v-if="menu"
					fill="none"
					xmlns="http://www.w3.org/2000/svg"
				>
					<path
						d="M2.8 28L0 25.2L11.2 14L0 2.8L2.8 0L14 11.2L25.2 0L28 2.8L16.8 14L28 25.2L25.2 28L14 16.8L2.8 28Z"
						fill="white"
					/>
				</svg>
			</button>
			<div
				class="moon-bg-dark absolute mt-[80px] md:mt-[127px] bg-[#fff] shadow-[0_0_3px_2px_rgba(0,0,0,0.14)] max-w-[calc(100%-30px)] md:max-w-[80%] lg:max-w-[90%] w-[1141px] rounded-[15px]"
				style="z-index: 100"
				v-if="menu"
			>
				<div
					class="flex flex-wrap lg:flex-nowrap pt-[25px] md:pt-0 md:pl-0"
				>
					<div class="md:flex w-[40%] mx-[10px] md:mx-0 md:w-auto">
						<div class="md:p-[22px] md:mr-[20px] mb-[20px]">
							<div
								class="text-[14px] md:text-[18px] font-bold m-[7px] uppercase"
							>
								Магазин
							</div>
							<RouterLink
								to="/catalog_products"
								class="inline-block m-[5px] text-[14px] md:text-[16px]"
								>Каталог</RouterLink
							><br />
							<RouterLink
								to="/promotions"
								class="inline-block m-[5px] text-[14px] md:text-[16px]"
								>Акции</RouterLink
							>
						</div>
						<div class="md:p-[22px]">
							<div
								class="text-[14px] md:text-[18px] font-bold m-[7px] uppercase md:whitespace-nowrap"
							>
								Личный кабинет
							</div>
							<RouterLink
								to="/profile"
								class="inline-block m-[5px]"
								>Аккаунт</RouterLink
							><br />
							<RouterLink
								to="/profile/favorites"
								class="inline-block m-[5px] text-[14px] md:text-[16px]"
								>Избранное</RouterLink
							><br />
							<RouterLink
								to="/cart"
								class="inline-block m-[5px] text-[14px] md:text-[16px]"
								>Корзина</RouterLink
							>
						</div>
					</div>
					<div class="md:flex w-[45%] md:w-auto">
						<div class="md:p-[22px_22px_22px_38px]">
							<div
								class="text-[14px] md:text-[18px] font-bold m-[7px] uppercase"
							>
								Информация
							</div>
							<RouterLink
								to="/payment-delivery"
								class="inline-block m-[5px] text-[14px] md:text-[16px]"
								>Оплата и доставка</RouterLink
							><br />
							<RouterLink
								to="/warranty-returns"
								class="inline-block m-[5px] md:whitespace-nowrap text-[14px] md:text-[16px]"
								>Гарантии и условия возврата</RouterLink
							><br />
							<RouterLink
								to="/faq"
								class="inline-block m-[5px] text-[14px] md:text-[16px]"
								>Вопросы и ответы</RouterLink
							>
						</div>
						<div class="md:p-[22px_22px_22px_48px]">
							<div
								class="text-[14px] md:text-[18px] font-bold m-[7px] uppercase whitespace-nowrap"
							>
								О компании
							</div>
							<RouterLink
								to="/about"
								class="inline-block m-[5px] text-[14px] md:text-[16px]"
								>О нас</RouterLink
							><br />
							<RouterLink
								to="/contacts"
								class="inline-block m-[5px] text-[14px] md:text-[16px]"
								>Контакты</RouterLink
							><br />
							<RouterLink
								to="/reviews"
								class="inline-block m-[5px] text-[14px] md:text-[16px]"
								>Отзывы</RouterLink
							>
						</div>
					</div>
					<div
						class="p-[15px] md:p-[25px] text-right w-full md:w-[auto]"
					>
						<a
							to="tel:+79999676429"
							class="hidden md:inline-block text-[22px] text-[#0A49BC] whitespace-nowrap mr-[15px]"
							>+7 999 967 6429</a
						>
						<button
							@click="openRequestModal('search-menu')"
							class="w-full bg-[#0A49BC] md:mt-[50px] text-[14px] h-[48px] text-[#fff] uppercase mr-[15px] rounded-[10px] md:w-[165px]"
						>
							отправить заявку
						</button>
					</div>
				</div>
			</div>

			<div class="grow flex flex-col gap-[15px] xl:gap-[20px]">
				<ul
					v-if="appStore.isLg"
					class="no-scrolled-text flex gap-[35px]"
				>
					<li v-for="(option, key) in SEARCH_OPTIONS">
						<button
							type="button"
							class="text-sm leading-[17px] xl:text-[20px]"
							:class="{
								'text-blue font-bold': key === selected,
								'text-gray': key !== selected,
							}"
							@click="selectOption(key)"
						>
							{{ option }}
						</button>
					</li>
				</ul>

				<div class="flex gap-[10px] lg:gap-2 items-center">
					<div
						v-if="selected != 1"
						class="bg-gray_light/10 grow ~/md:~rounded-[5px]/[15px] flex items-center ~/md:~pr-[10px]/[15px] relative"
					>
						<input
							v-if="selected == 0"
							v-model="articleSearchQuery"
							@input="onArticleSearchInput"
							@focus="onArticleSearchFocus"
							@blur="onArticleSearchBlur"
							type="text"
							class="w-full bg-transparent ~/md:~py-[15px]/[24px] ~/md:~px-[10px]/[35px] xl:px-[70px] xl:py-[35px] l:py-[30px] xl:text-[20px] ~/md:~text-[10px]/[18px] ~/md:~leading-[12px]/[22px] text-gray_dark placeholder:text-gray_dark outline-none"
							:placeholder="
								appStore.isLg
									? 'Название детали или артикул'
									: 'Поиск'
							"
						/>
						<!-- <input
							v-if="selected == 0"
							type="text"
							class="w-full bg-transparent ~/md:~py-[15px]/[24px] ~/md:~px-[10px]/[35px] ~/md:~text-[10px]/[18px] l:py-[30px] xl:px-[70px] xl:py-[35px] xl:text-[20px] ~/md:~leading-[12px]/[22px] text-gray_dark placeholder:text-gray_dark outline-none"
							:placeholder="
								appStore.isLg ? 'VIN или номер кузова' : 'Поиск'
							"
						/> -->
						<button
							type="submit"
							class="~/md:~w-[20px]/[46px] ~/md:~h-[20px]/[46px] flex justify-center items-center text-gray"
						>
							<Icon icon="SEARCH" class="l:w-[40px] l:h-[40px]" />
						</button>
						<div
							v-if="
								selected == 0 &&
								isDropdownVisible &&
								(hasResults ||
									loading ||
									(searchResults && !hasResults))
							"
							class="absolute top-full left-0 right-0 bg-white shadow-lg rounded-lg mt-1 z-50 max-h-96 overflow-y-auto"
						>
							<div
								v-if="loading"
								class="p-4 text-center text-gray-500"
							>
								Поиск...
							</div>

							<div v-else-if="hasResults" class="py-2">
								<div
									v-for="result in displayResults"
									:key="`${result.source}-${result.id}`"
									@click="selectSearchResult(result)"
									class="px-4 py-3 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0"
								>
									<div class="flex-1 min-w-0">
										<h4 class="text-sm font-medium text-gray-900 truncate">
											{{ result.name }}
										</h4>
										<p class="text-xs text-gray-500 mt-1">
											{{ result.article }}
											<span v-if="result.manufacturer"> • {{ result.manufacturer }}</span>
											<span class="ml-2 text-xs text-blue-600">
												{{ 
													result.source === 'catalog' ? 'Каталог' : 
													result.source === 'docpart' ? 'Docpart' : 
													result.source === 'ucats' ? 'UCats' : 
													result.source === 'additional' ? 'Дополнительно' : 'API'
												}}
											</span>
										</p>
									</div>
								</div>
							</div>

							<div v-else class="p-4 text-center text-gray-500">
								Товары не найдены
							</div>
						</div>
					</div>

					<div
						v-if="selected == 1"
						class="grow ~/md:~rounded-[5px]/[15px] flex items-center ~/md:~pr-[10px]/[15px] ~/md:~h-[42px]/[70px] md:h-[70px] l:h-[81px] xl:h-[91px]"
					>
						<a href="https://wa.me/79999676429" class="block h-full"
							><img
								src="/public/images/whatsapp.png"
								class="h-full w-full object-cover"
								alt="whatsapp"
						/></a>
					</div>

					<nav class="shrink-0 l:w-[15%]">
						<ul class="flex sm:gap-[12px] lg:gap-3 xl:gap-[18px]">
							<li v-for="item in navItems">
								<component
									:is="item.action ? 'button' : RouterLink"
									:to="item.action ? undefined : item.path"
									:type="item.action ? 'button' : undefined"
									class="flex gap-[2px] items-center relative"
									@click.prevent="
										handleClick(item.action ?? '')
									"
								>
									<div class="relative">
										<Icon
											v-if="item.icon"
											:icon="item.icon"
											class="~/md:~w-[20px]/[30px] ~/md:~h-[20px]/[30px] xl:w-[40px] xl:h-[40px]"
										/>

										<div
											v-if="
												item.icon === 'CART' &&
												cartTotalItems > 0
											"
											class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center min-w-[20px]"
											:title="`DEBUG: cartTotalItems = ${cartTotalItems}`"
										>
											{{
												cartTotalItems > 99
													? "99+"
													: cartTotalItems
											}}
										</div>

										<div
											v-if="
												item.icon === 'HEART' &&
												totalFavorites > 0
											"
											class="absolute -top-2 -right-2 bg-blue text-white text-xs rounded-full w-5 h-5 flex items-center justify-center min-w-[20px]"
										>
											{{
												totalFavorites > 99
													? "99+"
													: totalFavorites
											}}
										</div>
									</div>
									<span
										v-if="item.name"
										class="hidden md:block"
										>{{ item.name }}
									</span>
								</component>
							</li>
						</ul>
					</nav>
				</div>

				<!-- <button
					v-if="appStore.isLg"
					type="button"
					class="no-scrolled-text w-fit text-base leading-[19px] text-gray border-b border-dashed ml-[40px] l:ml-[50px] l:text-[20px] xl:ml-[50px] l:leading-[30px]"
				>
					Что такое VIN?
				</button> -->
			</div>
		</section>
	</div>
	
	<!-- Модальное окно для заявок -->
	<RequestModal 
		:is-visible="isRequestModalVisible" 
		:source="requestModalSource"
		@close="closeRequestModal"
		@success="handleRequestSuccess"
	/>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, watchEffect } from "vue";
import { useAppStore, useModalStore } from "@/App/store";
import {
	useArticleSearch,
	useAuth,
	useFavorites,
} from "@/shared/composables";
import { useCartStore } from '@/App/store/cart';
import { Icon } from "@/shared/ui";
import { SEARCH_NAV } from "@/shared/mocks/mocks";
import { RouterLink, useRouter } from "vue-router";
import type { TIcon } from "@/shared/types/icons";
import RequestModal from '@/widgets/RequestModal.vue';

const SEARCH_OPTIONS = ["Поиск по товару", "Чат с экспертом"];

const appStore = useAppStore();
const modalStore = useModalStore();
const router = useRouter();
const menu = ref(false);

// Состояние модального окна для заявок
const isRequestModalVisible = ref(false);
const requestModalSource = ref('search');

// Функция для логирования с временем
const timestamp = () => {
  const now = new Date();
  const time = now.toLocaleTimeString('ru-RU', { 
    hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit'
  } as any);
  const ms = now.getMilliseconds().toString().padStart(3, '0');
  return `${time}.${ms}`;
};

// Открытие модального окна для заявок
const openRequestModal = (source: string) => {
  console.log(`🚀 [${timestamp()}] SEARCH - Opening request modal from source:`, source);
  requestModalSource.value = source;
  isRequestModalVisible.value = true;
};

// Закрытие модального окна
const closeRequestModal = () => {
  console.log(`🚪 [${timestamp()}] SEARCH - Closing request modal`);
  isRequestModalVisible.value = false;
};

// Обработчик успешной отправки
const handleRequestSuccess = () => {
  console.log(`✅ [${timestamp()}] SEARCH - Request submitted successfully!`);
};

const cartStore = useCartStore();
const cartTotalItems = computed(() => {
	console.log(`🛒 [SEARCH] РЕАКТИВНОЕ обновление счетчика корзины: ${cartStore.cartTotalItems}`);
	return cartStore.cartTotalItems;
});
const fetchCartInfo = cartStore.fetchCartInfo;
onMounted(() => {
	fetchCartInfo(false);
});
const { isTokenValid, initFromStorage } = useAuth();
const { totalFavorites, isAutoSyncActive } = useFavorites();

// Логируем статус избранного для отладки
watchEffect(() => {
	console.log(`🔵 [SEARCH] Количество избранного: ${totalFavorites.value}, автосинхронизация: ${isAutoSyncActive.value}`);
});

// СУПЕР ПОДРОБНОЕ логирование счетчика корзины
watchEffect(() => {
	console.log(`🛒 [SEARCH] WatchEffect - Счетчик корзины изменился на: ${cartTotalItems.value}`);
	console.log(`📊 [SEARCH] Стор cartStore.cartTotalItems: ${cartStore.cartTotalItems}`);
	console.log(`📈 [SEARCH] Показывать значок: ${cartTotalItems.value > 0 ? 'ДА' : 'НЕТ'}`);
});

const {
	searchQuery: articleSearchQuery,
	searchResults,
	loading,
	isDropdownVisible,
	hasResults,
	displayResults,
	updateQuery,
	hideDropdown,
	showDropdown,
} = useArticleSearch();

function MenuToggle() {
	menu.value = !menu.value;
}

const handleClick = (action: string) => {
	if (action === "login") {
		if (isTokenValid()) {
			router.push("/profile");
		} else {
			if (window.innerWidth < 550) {
				router.push("/auth");
			} else {
				modalStore.openSideModal();
			}
		}
	} else if (action === "profile") {
		router.push("/profile");
	}
};

const navItems = computed(() => {
	return SEARCH_NAV.map((item) => {
		if (item.name === "Войти" && isTokenValid()) {
			return {
				...item,
				name: "Профиль",
				icon: "USER" as TIcon,
				action: "profile",
			};
		}
		return item;
	});
});

const onArticleSearchInput = (event: Event) => {
	const target = event.target as HTMLInputElement;
	updateQuery(target.value);
};

const onArticleSearchFocus = () => {
	showDropdown();
};

const onArticleSearchBlur = () => {
	setTimeout(() => {
		hideDropdown();
	}, 200);
};

const selectSearchResult = async (result: any) => {
	const now = new Date();
	const time = now.toLocaleTimeString('ru-RU', { 
		hour12: false, 
		hour: '2-digit', 
		minute: '2-digit', 
		second: '2-digit'
	} as any);
	const ms = now.getMilliseconds().toString().padStart(3, '0');
	const timestamp = `${time}.${ms}`;
	
	console.log(`🖱️ [${timestamp}] SEARCH RESULT CLICKED:`, result);
	console.log(`🔍 [${timestamp}] Navigating to product page with ID:`, result.id, 'source:', result.source);
	
	// Навигация в зависимости от источника товара
	if (result.id) {
		let productUrl: string;
		
		switch (result.source) {
			case 'catalog':
				productUrl = `/product/${result.id}`;
				break;
			case 'docpart':
				// Для Docpart товаров используем специальный формат URL
				productUrl = `/product/docpart_${result.id}`;
				break;
			case 'ucats':
				// Для UCats товаров используем специальный формат URL
				productUrl = `/product/ucats_${result.id}`;
				break;
			case 'additional':
				// Для дополнительных товаров используем специальный формат URL
				productUrl = `/product/additional_${result.id}`;
				break;
			default:
				productUrl = `/product/${result.id}`;
		}
		
		console.log(`✅ [${timestamp}] NAVIGATION to:`, productUrl);
		router.push(productUrl);
	} else {
		console.log(`❌ [${timestamp}] No product ID, fallback to catalog`);
		router.push(`/catalog?search=${encodeURIComponent(result.article)}`);
	}

	hideDropdown();
};

let throttled = false;

const scroll = ref(false);
const handleScroll = () => {
	const scrollPosition = window.scrollY;
	scroll.value = scrollPosition > 100;
};
onMounted(() => {
	fetchCartInfo();
	initFromStorage();
	window.addEventListener("scroll", handleScroll);
});

onUnmounted(() => {
	window.removeEventListener("scroll", handleScroll);
});

window.addEventListener("scroll", function () {
	const myDiv = document.getElementById("menu");
	if (!throttled && myDiv) {
		const scrollPosition = window.scrollY;
		if (scrollPosition > 100) {
			myDiv.classList.add("scrolled");
		} else {
			myDiv.classList.remove("scrolled");
		}

		throttled = true;

		setTimeout(function () {
			throttled = false;
		}, 1);
	}
});
var selected = ref(0);
function selectOption(key: number) {
	selected.value = key;
}

onMounted(() => {
	fetchCartInfo();
	initFromStorage();
});
</script>
<style>
.scrolled {
	position: fixed;
	top: 0;
	left: 0;
	width: 100%;
	z-index: 150;
	background: #f6f5f5;
	box-shadow: 0 0 5px 5px #0000001f;
}
.scrolled .no-scrolled-text {
	display: none;
}
.scrolled .button {
	margin-top: 0;
	margin-bottom: 15px;
}
</style>
