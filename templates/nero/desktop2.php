<?php
defined('_ASTEXE_') or die('No access');

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getUserSession();

//Переменные для подстановки в input модулей поисковых строк
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/search_strs_for_inputs.php");
//Для работы с пользователем
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");

// Получаем информацию об офисе
$customer_office_info = array();
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
if($customer_offices[0] > 0){
	$customer_office_query = $db_link->prepare('SELECT * FROM `shop_offices` WHERE `id` = ?;');
	$customer_office_query->execute(array($customer_offices[0]));
	$customer_office_info = $customer_office_query->fetch(PDO::FETCH_ASSOC);
}

$ws_uri_parts = explode('?', $_SERVER['REQUEST_URI'], 2);
$ws_uri_protocol = 'https://';
$ws_uri_canonical = $ws_uri_protocol . $_SERVER['HTTP_HOST'] . $ws_uri_parts[0];
$ws_path_canonical = $ws_uri_parts[0];
$ws_param_pref = '?';
if(isset($_REQUEST['page']) && !empty($_REQUEST['page']) && intval($_REQUEST['page']) > 1){
	$ws_uri_canonical .= $ws_param_pref.'page='.intval($_REQUEST['page']);
	$ws_param_pref = '&';
	$DP_Content->title_tag .= ' → Страница '.intval($_REQUEST['page']);
}

//Получаем данные по валюте магазина
$stmt = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = :iso_code;');
$stmt->bindValue(':iso_code', $DP_Config->shop_currency);
$stmt->execute();
$currency_record = $stmt->fetch(PDO::FETCH_ASSOC);
$currency_sign = $currency_record["sign"];
//Строка для обозначения валюты
if($DP_Config->currency_show_mode == "no")
{
	$currency_indicator = "";
}
else if($DP_Config->currency_show_mode == "sign_before" || $DP_Config->currency_show_mode == "sign_after")
{
	$currency_indicator = $currency_sign;
}
else
{
	$currency_indicator = $currency_record["caption_short"];
}

$mainContent_container_class = 'container';
if(isset($DP_Template->data_value->template_mainContent_fluid) && $DP_Template->data_value->template_mainContent_fluid == 1) {
	$mainContent_container_class = 'container-fluid';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<base href="/templates/nero/"/>
  <meta charset="UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no"/>

	<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="0" />

	<!-- Canonical -->
	<?php
	$ws_uri_parts = explode('?', $_SERVER['REQUEST_URI'], 2);
	if(!empty($generator_pages_settings) && !empty($REQUEST_URI_STR))
	{
		$ws_uri_parts = explode('?', $REQUEST_URI_STR, 2);//Получаем актуальный адрес из генератора страницы
	}
	$canonical_url = $DP_Config->domain_path;
	if($ws_uri_parts[0] != '/')
	{
		$ws_uri_parts = explode('/', $ws_uri_parts[0], 2);
		$canonical_url .= $ws_uri_parts[1];
	}
	?>
	<link rel="canonical" href="<?php echo $canonical_url; ?>"/>
	<link href="/favicon.ico" rel="shortcut icon"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
	<link href="css/style.css?v=53241243123" rel="stylesheet" type="text/css"/>

</head>
<body>
    <div class="container">
        <nav class="nav-top">
            <div class="nav-top__logo">
                <img src="<?=$DP_Template->data_value->logo_file;?>?v=<?=(int)$DP_Template->data_value->version;?>" alt="logotype"/>
            </div>
			<div class="nav-top__cities">
				Москва

				<svg width="13" height="8" viewBox="0 0 13 8" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path fill-rule="evenodd" clip-rule="evenodd" d="M0.878981 0.556331C1.21372 0.214622 1.75643 0.214622 2.09116 0.556331L6.62793 5.18761L11.1647 0.556331C11.4994 0.214622 12.0421 0.214622 12.3768 0.556331C12.7116 0.898039 12.7116 1.45206 12.3768 1.79377L7.23402 7.04377C6.89929 7.38548 6.35657 7.38548 6.02184 7.04377L0.878981 1.79377C0.544246 1.45206 0.544246 0.898039 0.878981 0.556331Z" fill="#1B1B1B" fill-opacity="0.5"/>
				</svg>
			</div>
			<div class="nav-top__right">
                <div class="nav-top__time">
                    <img src="img/time.svg" alt="time">
                    График с пн-вс c 10:00-19:00
                </div>
                <div class="nav-top__phone">
                    <a href="tel:+79175066901">
                        <img src="img/phone.svg" alt="phone">
                        +7 (917) 506-69-01
                    </a>
                </div>

                <button class="nav-top__theme">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="10" cy="10" r="10" fill="#0A49BC"/>
                    </svg>
                    <svg width="17" height="19" viewBox="0 0 17 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.73376 0.428589C8.98389 1.13983 10.0225 2.17054 10.7434 3.41517C11.4642 4.6598 11.8413 6.07364 11.836 7.51192C11.836 11.9825 8.27209 15.6072 3.87638 15.6072C2.71674 15.6072 1.61376 15.3542 0.620071 14.9009C2.24924 17.1695 4.88323 18.6429 7.8562 18.6429C12.8014 18.6429 16.8105 14.5649 16.8105 9.53573C16.8105 4.50657 12.8014 0.428589 7.8562 0.428589H7.73376Z" fill="#0A49BC"/>
                    </svg>
                </button>
            </div>
        </nav>

		<div class="search">
            <div class="search__types">
                <button class="search__type active">
                    Поиск по автомобилю
                </button>
                <button class="search__type">
                    По товару
                </button>
                <button class="search__type">
                    Чат с экспертом
                </button>
            </div>

            <div class="search__middle">
                <button class="search__catalog">
                    <svg width="26" height="23" viewBox="0 0 26 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0.948242 0.955078H25.0508M0.948242 11.4999H25.0508M0.948242 22.0448H12.9995" stroke="white" stroke-width="1.15385" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div class="search__input">
                    <input type="text" placeholder="VIN или номер кузова">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30.0476 31.6285L18.0454 19.6263C17.0871 20.4428 15.985 21.0747 14.7392 21.5219C13.4933 21.9691 12.2411 22.1927 10.9825 22.1927C7.91328 22.1927 5.31556 21.1302 3.18933 19.0053C1.06311 16.8804 0 14.2833 0 11.214C0 8.14483 1.06183 5.54646 3.1855 3.41896C5.30917 1.29146 7.90561 0.226437 10.9748 0.223882C14.0441 0.221326 16.6431 1.28444 18.7718 3.41321C20.9006 5.54199 21.965 8.14035 21.965 11.2083C21.965 12.5397 21.7292 13.8284 21.2577 15.0742C20.7862 16.32 20.1665 17.3857 19.3986 18.2712L31.4007 30.2715L30.0476 31.6285ZM10.9844 20.2741C13.5272 20.2741 15.6739 19.3989 17.4244 17.6483C19.175 15.8977 20.0503 13.7504 20.0503 11.2064C20.0503 8.66232 19.175 6.51566 17.4244 4.76638C15.6739 3.0171 13.5272 2.14183 10.9844 2.14055C8.44164 2.13927 6.29433 3.01455 4.5425 4.76638C2.79067 6.51821 1.91539 8.66488 1.91667 11.2064C1.91794 13.7479 2.79322 15.8945 4.5425 17.6464C6.29178 19.3982 8.43844 20.2735 10.9825 20.2722" fill="#777777" fill-opacity="0.5"/>
                    </svg>
                </div>
                <button class="basket">
                    <img src="img/basket.svg" alt="basket">
                </button>
                <button class="heart">
                    <img src="img/heart.svg" alt="heart">
                </button>
                <button class="login">
                    <img src="img/user.svg" alt="user">
                    Войти
                </button>
            </div>

            <div class="search__bottom">
                <a href="JavaScript:void(0)">
                    Что такое VIN?
                </a>
            </div>
        </div>
		<!-- Slider main container -->
        <div class="swiper">
            <!-- Additional required wrapper -->
            <div class="swiper-wrapper">
                <!-- Slides -->
                <div class="swiper-slide">
                    <div class="text">
                        <div class="title">Скидка 15% на все</div>
                        <div class="subtitle">здесь условия акции</div>
                        <button>в акции</button>
                    </div>
                    <img src="img/car.png" alt="car">
                </div>
                <div class="swiper-slide">
                    <div class="text">
                        <div class="title">Скидка 15% на все</div>
                        <div class="subtitle">здесь условия акции</div>
                        <button>в акции</button>
                    </div>
                    <img src="img/car.png" alt="car">
                </div>
                <div class="swiper-slide">
                    <div class="text">
                        <div class="title">Скидка 15% на все</div>
                        <div class="subtitle">здесь условия акции</div>
                        <button>в акции</button>
                    </div>
                    <img src="img/car.png" alt="car">
                </div>
                ...
            </div>
            <!-- If we need pagination -->
            <div class="swiper-pagination"></div>

            <!-- If we need navigation buttons -->
            <div class="swiper-button-prev">
                <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.29642 10L10.7884 1.27303C10.8583 1.2027 10.9136 1.1192 10.951 1.02737C10.9885 0.935541 11.0073 0.837197 11.0065 0.738032C11.0057 0.638867 10.9852 0.54085 10.9462 0.449653C10.9073 0.358456 10.8506 0.275889 10.7796 0.206732C10.7085 0.137574 10.6244 0.0831989 10.5322 0.0467521C10.4399 0.0103053 10.3414 -0.00748911 10.2423 -0.0056014C10.1431 -0.00371369 10.0453 0.0178187 9.95453 0.0577496C9.86376 0.0976806 9.78181 0.155217 9.71342 0.22703L0.713416 9.47703C0.577194 9.61704 0.500977 9.80468 0.500977 10C0.500977 10.1954 0.577194 10.383 0.713416 10.523L9.71342 19.773C9.78181 19.8448 9.86376 19.9024 9.95453 19.9423C10.0453 19.9822 10.1431 20.0038 10.2423 20.0057C10.3414 20.0075 10.4399 19.9898 10.5322 19.9533C10.6244 19.9169 10.7085 19.8625 10.7796 19.7933C10.8506 19.7242 10.9073 19.6416 10.9462 19.5504C10.9852 19.4592 11.0057 19.3612 11.0065 19.262C11.0073 19.1629 10.9885 19.0645 10.951 18.9727C10.9136 18.8809 10.8583 18.7974 10.7884 18.727L2.29642 10Z" fill="#777777"/>
                </svg>
            </div>
            <div class="swiper-button-next">
                <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.71042 10L0.21842 1.27303C0.148504 1.2027 0.0932302 1.1192 0.0557957 1.02737C0.0183611 0.935541 -0.000490189 0.837197 0.000333786 0.738032C0.00115776 0.638867 0.0216398 0.54085 0.0605946 0.449653C0.0995493 0.358456 0.156203 0.275889 0.227278 0.206732C0.298352 0.137574 0.382437 0.0831989 0.474665 0.0467521C0.566893 0.0103053 0.665435 -0.00748911 0.764585 -0.0056014C0.863736 -0.00371369 0.961528 0.0178187 1.0523 0.0577496C1.14307 0.0976806 1.22503 0.155217 1.29342 0.22703L10.2934 9.47703C10.4296 9.61704 10.5059 9.80468 10.5059 10C10.5059 10.1954 10.4296 10.383 10.2934 10.523L1.29342 19.773C1.22503 19.8448 1.14307 19.9024 1.0523 19.9423C0.961528 19.9822 0.863736 20.0038 0.764585 20.0057C0.665435 20.0075 0.566893 19.9898 0.474665 19.9533C0.382437 19.9169 0.298352 19.8625 0.227278 19.7933C0.156203 19.7242 0.0995493 19.6416 0.0605946 19.5504C0.0216398 19.4592 0.00115776 19.3612 0.000333786 19.262C-0.000490189 19.1629 0.0183611 19.0645 0.0557957 18.9727C0.0932302 18.8809 0.148504 18.7974 0.21842 18.727L8.71042 10Z" fill="#777777"/>
                </svg>
            </div>
        </div>

        <div class="catalog">
            <div class="catalog__title">
                Каталог
            </div>

            <div class="catalog__items">
                <div class="catalog__item">
                    <div class="catalog__bg"></div>
                    <div class="catalog__item-title">
                       <div class="span">
                           Масла и<br>
                           технические<br>
                           жидкости
                       </div>

                        <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <img src="img/catalog/item.png" alt="item">
                </div>

                <div class="catalog__item">
                    <div class="catalog__bg"></div>
                    <div class="catalog__item-title">
                        <div class="span">
                            Масла и<br>
                            технические<br>
                            жидкости
                        </div>

                        <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <img src="img/catalog/item.png" alt="item">
                </div>

                <div class="catalog__item">
                    <div class="catalog__bg"></div>
                    <div class="catalog__item-title">
                        <div class="span">
                            Масла и<br>
                            технические<br>
                            жидкости
                        </div>

                        <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <img src="img/catalog/item.png" alt="item">
                </div>

                <div class="catalog__item">
                    <div class="catalog__bg"></div>
                    <div class="catalog__item-title">
                        <div class="span">
                            Масла и<br>
                            технические<br>
                            жидкости
                        </div>

                        <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <img src="img/catalog/item.png" alt="item">
                </div>

                <div class="catalog__item">
                    <div class="catalog__bg"></div>
                    <div class="catalog__item-title">
                        <div class="span">
                            Масла и<br>
                            технические<br>
                            жидкости
                        </div>

                        <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <img src="img/catalog/item.png" alt="item">
                </div>

                <div class="catalog__item">
                    <div class="catalog__bg"></div>
                    <div class="catalog__item-title">
                        <div class="span">
                            Масла и<br>
                            технические<br>
                            жидкости
                        </div>

                        <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <img src="img/catalog/item.png" alt="item">
                </div>

                <div class="catalog__item">
                    <div class="catalog__bg"></div>
                    <div class="catalog__item-title">
                        <div class="span">
                            Масла и<br>
                            технические<br>
                            жидкости
                        </div>

                        <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <img src="img/catalog/item.png" alt="item">
                </div>

                <div class="catalog__item-add">
                    Смотреть все
                    <svg width="24" height="22" viewBox="0 0 24 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.69223 11H22.9054M22.9054 11L13.1827 1.27728M22.9054 11L13.1827 20.7227" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>

            <div class="question-form" style="background: url('img/form-image.png') no-repeat;">
                <div class="question-form__title">
                    Есть вопросы?
                </div>
                <div class="question-form__group">
                    <label for="phone">
                        Мой Телефон
                        <img src="img/info.svg" alt="info">
                    </label>
                    <div class="question-form__input">
                        <img src="img/phone-icon.svg" alt="phone">
                        <input id="phone" type="text" placeholder="+7 999 999-99-99">
                    </div>
                </div>
                <div class="question-form__group">
                    <label for="search">
                        Я ищу
                        <img src="img/info.svg" alt="info">
                    </label>
                    <div class="question-form__input">
                        <img src="img/search-detail.svg" alt="search">
                        <input id="search" type="text" placeholder="Тормозные колодки">
                    </div>
                </div>
                <div class="question-form__group">
                    <label for="type">
                        Для автомобиля
                        <img src="img/info.svg" alt="info">
                    </label>
                    <div class="question-form__input">
                        <img src="img/search-detail.svg" alt="search">
                        <select name="type" id="type">
                            <option selected>VIN или номер кузова</option>
                        </select>
                    </div>
                </div>

                <button class="question-form__btn">
                    <img src="img/send-request.svg" alt="send">
                    отправить заявку
                </button>

                <span class="question-form__text">
                    Отправляя свои данные, вы принимаете<br>
                    пользовательское соглашение
                </span>
            </div>

            <div class="sales">
                <div class="sales__title">
                    Товары по скидке

                    <a href="JavaScript:void(0)">
                        Смотреть все
                        <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.786953 11H22.0002M22.0002 11L12.2774 1.27726M22.0002 11L12.2774 20.7227" stroke="#0A49BC" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>

                <div class="sales__items">
                    <div class="sales__item">
                        <div class="sales__item-header">
                            <div class="sales__item-top">
                            </div>
                            <button class="sales__item-heart">
                                <svg width="33" height="28" viewBox="0 0 33 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.075 2.24049e-06C4.06313 2.24049e-06 0 4.01736 0 8.97279C0 17.9456 10.725 26.1027 16.5 28C22.275 26.1027 33 17.9456 33 8.97279C33 4.01736 28.9369 2.24049e-06 23.925 2.24049e-06C20.856 2.24049e-06 18.1418 1.50662 16.5 3.81262C15.6632 2.63409 14.5515 1.67228 13.259 1.00861C11.9665 0.344952 10.5314 -0.00101585 9.075 2.24049e-06Z" fill="#F2F2F2"/>
                                </svg>
                            </button>
                        </div>

                        <div class="sales__item-image">
                            <img src="img/item.png" alt="item">
                        </div>

                        <div class="sales__item-exist">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.4 14.5L0 13.1L5.6 7.5L0 1.9L1.4 0.5L7 6.1L12.6 0.5L14 1.9L8.4 7.5L14 13.1L12.6 14.5L7 8.9L1.4 14.5Z" fill="#0A49BC"/>
                            </svg>
                            Нет в наличии
                        </div>

                        <div class="sales__item-name">
                            Лампа H1 12V 100W P14.5S
                        </div>

                        <div class="sales__item-category">
                            L10100 • LYNXauto
                        </div>

                        <div class="sales__item-button">
                            Узнать цену
                            <button>
                                <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.692227 10.6065H21.9054M21.9054 10.6065L12.1827 0.883761M21.9054 10.6065L12.1827 20.3292" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="sales__item">
                        <div class="sales__item-header">
                            <div class="sales__item-top">
                                Товар под заказ
                            </div>
                            <button class="sales__item-heart">
                                <svg width="33" height="28" viewBox="0 0 33 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.075 2.24049e-06C4.06313 2.24049e-06 0 4.01736 0 8.97279C0 17.9456 10.725 26.1027 16.5 28C22.275 26.1027 33 17.9456 33 8.97279C33 4.01736 28.9369 2.24049e-06 23.925 2.24049e-06C20.856 2.24049e-06 18.1418 1.50662 16.5 3.81262C15.6632 2.63409 14.5515 1.67228 13.259 1.00861C11.9665 0.344952 10.5314 -0.00101585 9.075 2.24049e-06Z" fill="#F2F2F2"/>
                                </svg>
                            </button>
                        </div>

                        <div class="sales__item-image">
                            <img src="img/item.png" alt="item">
                        </div>

                        <div class="sales__item-exist">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.4 14.5L0 13.1L5.6 7.5L0 1.9L1.4 0.5L7 6.1L12.6 0.5L14 1.9L8.4 7.5L14 13.1L12.6 14.5L7 8.9L1.4 14.5Z" fill="#0A49BC"/>
                            </svg>
                            Нет в наличии
                        </div>

                        <div class="sales__item-name">
                            Лампа H1 12V 100W P14.5S
                        </div>

                        <div class="sales__item-category">
                            L10100 • LYNXauto
                        </div>

                        <div class="sales__item-button">
                            Узнать цену
                            <button>
                                <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.692227 10.6065H21.9054M21.9054 10.6065L12.1827 0.883761M21.9054 10.6065L12.1827 20.3292" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="sales__item">
                        <div class="sales__item-header">
                            <div class="sales__item-top">
                            </div>
                            <button class="sales__item-heart">
                                <svg width="33" height="28" viewBox="0 0 33 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.075 2.24049e-06C4.06313 2.24049e-06 0 4.01736 0 8.97279C0 17.9456 10.725 26.1027 16.5 28C22.275 26.1027 33 17.9456 33 8.97279C33 4.01736 28.9369 2.24049e-06 23.925 2.24049e-06C20.856 2.24049e-06 18.1418 1.50662 16.5 3.81262C15.6632 2.63409 14.5515 1.67228 13.259 1.00861C11.9665 0.344952 10.5314 -0.00101585 9.075 2.24049e-06Z" fill="#F2F2F2"/>
                                </svg>
                            </button>
                        </div>

                        <div class="sales__item-image">
                            <img src="img/item.png" alt="item">
                        </div>

                        <div class="sales__item-exist">
                            <svg width="17" height="13" viewBox="0 0 17 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.7 12.5125L0 6.81255L1.425 5.38755L5.7 9.66255L14.875 0.487549L16.3 1.91255L5.7 12.5125Z" fill="#10E125"/>
                            </svg>

                            Товар в наличии
                        </div>

                        <div class="sales__item-name">
                            Лампа H1 12V 100W P14.5S
                        </div>

                        <div class="sales__item-category">
                            L10100 • LYNXauto
                        </div>

                        <div class="sales__item-button">
                            <div class="sales__item-cost">
                                144₽
                            </div>
                            <button>
                                <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.692227 10.6065H21.9054M21.9054 10.6065L12.1827 0.883761M21.9054 10.6065L12.1827 20.3292" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="sales__item">
                        <div class="sales__item-header">
                            <div class="sales__item-top">
                                <span>-10%</span>
                                Новинка
                            </div>
                            <button class="sales__item-heart">
                                <svg width="33" height="28" viewBox="0 0 33 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.075 2.24049e-06C4.06313 2.24049e-06 0 4.01736 0 8.97279C0 17.9456 10.725 26.1027 16.5 28C22.275 26.1027 33 17.9456 33 8.97279C33 4.01736 28.9369 2.24049e-06 23.925 2.24049e-06C20.856 2.24049e-06 18.1418 1.50662 16.5 3.81262C15.6632 2.63409 14.5515 1.67228 13.259 1.00861C11.9665 0.344952 10.5314 -0.00101585 9.075 2.24049e-06Z" fill="#F2F2F2"/>
                                </svg>
                            </button>
                        </div>

                        <div class="sales__item-image">
                            <img src="img/item.png" alt="item">
                        </div>

                        <div class="sales__item-exist">
                            <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.4 14.5L0 13.1L5.6 7.5L0 1.9L1.4 0.5L7 6.1L12.6 0.5L14 1.9L8.4 7.5L14 13.1L12.6 14.5L7 8.9L1.4 14.5Z" fill="#0A49BC"/>
                            </svg>
                            Нет в наличии
                        </div>

                        <div class="sales__item-name">
                            Лампа H1 12V 100W P14.5S
                        </div>

                        <div class="sales__item-category">
                            L10100 • LYNXauto
                        </div>

                        <div class="sales__item-button">
                            Узнать цену
                            <button>
                                <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.692227 10.6065H21.9054M21.9054 10.6065L12.1827 0.883761M21.9054 10.6065L12.1827 20.3292" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="banner">
                <div class="banner__left">
                    <div class="banner__name">
                        Доставим по всей<br>
                        России
                    </div>

                    <div class="banner__text">
                        Быстро доставим товар в любой магазин «Росско» или пункт выдачи транспортной компании СДЭК. Скорость обеспечена отгрузками с локальных складов, расположенных в вашем населённом пункте.
                    </div>

                    <div class="banner__logo">
                        <img src="img/sdek.svg" alt="sdek">
                        <img src="img/boxberry.png" alt="boxberry">
                    </div>
                </div>

                <div class="banner__right">
                    <div class="banner__right-text">
                        Наши склады<br>
                        и магазины открыты<br>
                        <span>в 145 городах</span> страны
                    </div>

                    <img src="img/car-yap.png" alt="car">
                </div>
            </div>

            <div class="features">
                <div class="features__title">
                    Наши преимущества
                </div>

                <div class="features__inner">
                    <div class="features__left">
                        <div class="features__icon">
                            <svg width="52" height="41" viewBox="0 0 52 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M33 3H42L51 12V40H1V12" stroke="white" stroke-width="2"/>
                                <path d="M14 22L1 7.13894L4.74904 0H23.251L27 7.13894L14 22ZM9.59985 6.5821H18.4002L15.6354 1.31642H12.3646L9.59985 6.5821ZM13.3088 19.1671V7.89852H3.48277L13.3088 19.1671ZM14.6912 19.1671L24.5172 7.89852H14.6912V19.1671ZM19.9332 6.5821H25.1393L22.3745 1.31642H17.1684L19.9332 6.5821ZM2.8607 6.5821H8.06678L10.8316 1.31642H5.62548L2.8607 6.5821Z" fill="white"/>
                                <path d="M29.5 17H42.5M42.5 25H6M42.5 32.5H6" stroke="white" stroke-width="2"/>
                            </svg>
                        </div>

                        <div class="features__name">
                            Без контрафакта
                        </div>

                        <div class="features__text">
                            Мы заключили прямые контракты со всеми производителями, поэтому подделок запчастей у нас нет.
                        </div>

                        <div class="features__icon">
                            <svg width="76" height="63" viewBox="0 0 76 63" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M31.3095 54.791V33.9182M31.3095 54.791L15.2323 43.3057C14.16 42.5413 13.6251 42.1577 13.3355 41.5968C13.0459 41.0358 13.0459 40.3757 13.0459 39.0608V20.8728M31.3095 54.791L47.3894 43.3057C48.4591 42.5413 48.994 42.1577 49.2836 41.5968C49.5732 41.0358 49.5732 40.3757 49.5732 39.0608V20.8728M31.3095 33.9182L13.0459 20.8728M31.3095 33.9182L49.5732 20.8728M13.0459 20.8728L28.2778 9.99287C29.7389 8.94923 30.4746 8.4248 31.3095 8.4248C32.1444 8.4248 32.8776 8.94662 34.3413 9.99287L49.5732 20.8728" stroke="white" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M47.181 11.9272L46.6532 12.4549L46.127 11.9272L46.6532 11.3994L47.181 11.9272ZM54.6356 29.0726C54.4379 29.0726 54.2483 28.9941 54.1085 28.8543C53.9687 28.7145 53.8901 28.5249 53.8901 28.3272C53.8901 28.1294 53.9687 27.9398 54.1085 27.8C54.2483 27.6602 54.4379 27.5817 54.6356 27.5817L54.6356 29.0726ZM54.1078 19.9095L46.6532 12.4549L47.7088 11.3994L55.1634 18.8539L54.1078 19.9095ZM46.6532 11.3994L54.1078 3.94482L55.1634 5.00039L47.7088 12.4549L46.6532 11.3994ZM47.181 11.1817L62.8356 11.1817L62.8356 12.6726L47.181 12.6726L47.181 11.1817ZM62.8356 29.0726L54.6356 29.0726L54.6356 27.5817L62.8356 27.5817L62.8356 29.0726ZM71.781 20.1272C71.781 22.4996 70.8386 24.7749 69.161 26.4525C67.4834 28.1301 65.2081 29.0726 62.8356 29.0726L62.8356 27.5817C64.8126 27.5817 66.7087 26.7963 68.1067 25.3983C69.5047 24.0003 70.2901 22.1042 70.2901 20.1272L71.781 20.1272ZM62.8356 11.1817C65.2081 11.1817 67.4834 12.1242 69.161 13.8018C70.8386 15.4794 71.781 17.7547 71.781 20.1272L70.2901 20.1272C70.2901 18.1501 69.5047 16.254 68.1067 14.856C66.7087 13.458 64.8126 12.6726 62.8356 12.6726L62.8356 11.1817Z" fill="white"/>
                            </svg>
                        </div>

                        <div class="features__name">
                            Гарантия возврата
                        </div>

                        <div class="features__text">
                            Если вы ошиблись с подбором запчасти или просто передумали, мы примем ее обратно в магазине, где была совершена покупка.
                        </div>
                    </div>

                    <div class="features__right">
                        <img src="img/features.png" alt="features">
                    </div>
                </div>
            </div>

            <div class="questions">
                <div class="questions__title">
                    Вопросы и ответы
                </div>

                <div class="questions__inner">
                    <div class="questions__item">
                        <div class="questions__name">
                            Как найти нужную запчасть на сайте?

                            <button>
                                <svg width="15" height="17" viewBox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.49924 1.42893V15.5711M7.49924 15.5711L13.9811 9.08926M7.49924 15.5711L1.01743 9.08926" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>

                        <div class="questions__text">
                            Используйте поиск по названию, артикулу или VIN-коду автомобиля. Если возникнут сложности, наши менеджеры помогут подобрать подходящую деталь.
                        </div>
                    </div>
                    <div class="questions__item">
                        <div class="questions__name">
                            Как найти нужную запчасть на сайте?

                            <button>
                                <svg width="15" height="17" viewBox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.49924 1.42893V15.5711M7.49924 15.5711L13.9811 9.08926M7.49924 15.5711L1.01743 9.08926" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>

                        <div class="questions__text">
                            Используйте поиск по названию, артикулу или VIN-коду автомобиля. Если возникнут сложности, наши менеджеры помогут подобрать подходящую деталь.
                        </div>
                    </div>
                    <div class="questions__item">
                        <div class="questions__name">
                            Как найти нужную запчасть на сайте?

                            <button>
                                <svg width="15" height="17" viewBox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.49924 1.42893V15.5711M7.49924 15.5711L13.9811 9.08926M7.49924 15.5711L1.01743 9.08926" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>

                        <div class="questions__text">
                            Используйте поиск по названию, артикулу или VIN-коду автомобиля. Если возникнут сложности, наши менеджеры помогут подобрать подходящую деталь.
                        </div>
                    </div>
                    <div class="questions__item">
                        <div class="questions__name">
                            Как найти нужную запчасть на сайте?

                            <button>
                                <svg width="15" height="17" viewBox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.49924 1.42893V15.5711M7.49924 15.5711L13.9811 9.08926M7.49924 15.5711L1.01743 9.08926" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>

                        <div class="questions__text">
                            Используйте поиск по названию, артикулу или VIN-коду автомобиля. Если возникнут сложности, наши менеджеры помогут подобрать подходящую деталь.
                        </div>
                    </div>
                    <div class="questions__item">
                        <div class="questions__name">
                            Как найти нужную запчасть на сайте?

                            <button>
                                <svg width="15" height="17" viewBox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.49924 1.42893V15.5711M7.49924 15.5711L13.9811 9.08926M7.49924 15.5711L1.01743 9.08926" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>

                        <div class="questions__text">
                            Используйте поиск по названию, артикулу или VIN-коду автомобиля. Если возникнут сложности, наши менеджеры помогут подобрать подходящую деталь.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer__inner">
                <div class="footer__block">
                    <svg width="132" height="40" viewBox="0 0 132 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.9989 14.7632H0L7.99302 24.3513H18.8217L22.8803 19.4775L18.9989 14.7632Z" fill="white"/>
                        <path d="M60.5944 24.3513L52.6013 14.7632H42.0208L31.4048 27.5414L31.2275 27.7186L40.7979 39.1676H53.0267L40.6738 24.3513H60.5944Z" fill="white"/>
                        <path d="M30.4835 26.7793L36.6334 19.4597L52.8144 0H40.6387L30.4835 12.1402L20.3992 0H8.17039L24.4046 19.4597L7.99316 39.1499H20.222L30.4835 26.7793Z" fill="#0A49BC"/>
                        <path d="M94.8005 6.64624L87.9062 24.3691H94.0738L95.2967 20.8777H103.148C103.68 22.2778 104.087 23.4475 104.406 24.3691H110.787L103.857 6.64624H94.8005ZM96.7323 17.085C97.8488 14.0899 98.6818 11.8568 99.2666 10.368C99.2666 10.368 101.163 15.3836 101.783 17.085H96.7323Z" fill="white"/>
                        <path d="M130.068 8.40066C128.792 7.24867 126.523 6.68154 123.262 6.68154L112.097 6.66382C112.238 9.81849 112.238 21.232 112.097 24.3867H118.158V20.08H123.28C125.531 20.08 127.285 19.7965 128.561 19.2293C129.837 18.6622 130.741 17.8824 131.237 16.8899C131.751 15.8974 131.999 14.6746 131.999 13.239C131.999 11.1654 131.361 9.55265 130.068 8.40066ZM126.027 14.6391C125.761 14.9227 125.283 15.0999 124.591 15.224C123.9 15.3303 122.89 15.3835 121.525 15.3835H118.14V11.5199H121.525C122.925 11.5199 123.953 11.5731 124.644 11.6617C125.336 11.7503 125.796 11.9452 126.045 12.2111C126.293 12.4769 126.435 12.8846 126.435 13.4162C126.435 13.9479 126.31 14.3555 126.027 14.6391Z" fill="white"/>
                        <path d="M89.8375 6.64624H89.5717H83.7763C83.1737 7.58555 78.9556 14.143 78.2822 15.2596C77.8037 14.4443 73.3907 7.621 72.7704 6.64624H66.6914C67.3117 7.63872 74.4186 18.6092 75.0212 19.8321V24.3691H81.4368V20.2397C81.7736 19.5308 82.1635 18.7864 82.5711 18.0243C84.751 14.5507 89.3413 7.44377 89.8375 6.64624Z" fill="white"/>
                        <path d="M127.002 34.9849C126.435 34.9849 125.868 34.79 125.566 34.5064L125.761 34.0811C126.045 34.3292 126.523 34.5241 127.002 34.5241C127.658 34.5241 127.924 34.276 127.924 33.9393C127.924 33.0177 125.637 33.6025 125.637 32.2024C125.637 31.6176 126.08 31.1213 127.073 31.1213C127.516 31.1213 127.977 31.2454 128.278 31.4581L128.101 31.8834C127.782 31.6708 127.41 31.5821 127.073 31.5821C126.435 31.5821 126.151 31.848 126.151 32.1847C126.151 33.1063 128.438 32.5214 128.438 33.9038C128.473 34.5064 128.012 34.9849 127.002 34.9849Z" fill="white"/>
                        <path d="M123.121 34.9496V31.6532H121.827V31.1924H124.946V31.6532H123.653V34.9496H123.121Z" fill="white"/>
                        <path d="M121.189 34.9495H120.604L119.789 33.7975C119.718 33.7975 119.63 33.8152 119.559 33.8152H118.637V34.9672H118.105V31.21H119.576C120.551 31.21 121.154 31.7062 121.154 32.5215C121.154 33.1063 120.853 33.5139 120.321 33.7089L121.189 34.9495ZM119.541 33.3544C120.232 33.3544 120.587 33.0354 120.587 32.5037C120.587 31.9721 120.232 31.653 119.541 31.653H118.619V33.3544H119.541Z" fill="white"/>
                        <path d="M116.528 34.9496L116.12 34.0103H114.117L113.71 34.9496H113.16L114.862 31.1924H115.393L117.095 34.9496H116.528ZM114.312 33.585H115.943L115.127 31.7418L114.312 33.585Z" fill="white"/>
                        <path d="M111.123 31.1924C112.098 31.1924 112.701 31.6886 112.701 32.5039C112.701 33.3191 112.116 33.8154 111.123 33.8154H110.202V34.9496H109.67V31.1924H111.123ZM111.105 33.3368C111.797 33.3368 112.151 33.0356 112.151 32.4862C112.151 31.9545 111.797 31.6355 111.105 31.6355H110.184V33.3191H111.105V33.3368Z" fill="white"/>
                        <path d="M104.53 34.9849C103.378 34.9849 102.527 34.1697 102.527 33.0531C102.527 31.9543 103.378 31.1213 104.53 31.1213C105.682 31.1213 106.533 31.9366 106.533 33.0531C106.533 34.1697 105.682 34.9849 104.53 34.9849ZM104.53 34.5064C105.363 34.5064 105.983 33.8861 105.983 33.0531C105.983 32.2202 105.363 31.5999 104.53 31.5999C103.679 31.5999 103.059 32.2202 103.059 33.0531C103.059 33.9038 103.697 34.5064 104.53 34.5064Z" fill="white"/>
                        <path d="M100.046 34.9496V31.6532H98.752V31.1924H101.871V31.6532H100.577V34.9496H100.046Z" fill="white"/>
                        <path d="M96.2347 34.985C95.2422 34.985 94.6396 34.4178 94.6396 33.319V31.1746H95.1713V33.3013C95.1713 34.1343 95.5612 34.5065 96.2347 34.5065C96.9082 34.5065 97.2981 34.1343 97.2981 33.3013V31.1746H97.8121V33.319C97.8298 34.4178 97.2449 34.985 96.2347 34.985Z" fill="white"/>
                        <path d="M93.2043 34.9496L92.7966 34.0103H90.794L90.3863 34.9496H89.8369L91.5383 31.1924H92.07L93.7714 34.9496H93.2043ZM90.9889 33.585H92.6194L91.8042 31.7418L90.9889 33.585Z" fill="white"/>
                        <path d="M87.2849 34.9495H86.7001L85.8848 33.7975C85.814 33.7975 85.7253 33.8152 85.6545 33.8152H84.7329V34.9672H84.2012V31.21H85.6722C86.6469 31.21 87.2495 31.7062 87.2495 32.5215C87.2495 33.1063 86.9482 33.5139 86.4165 33.7089L87.2849 34.9495ZM85.6367 33.3544C86.3279 33.3544 86.6824 33.0354 86.6824 32.5037C86.6824 31.9721 86.3279 31.653 85.6367 31.653H84.7151V33.3544H85.6367Z" fill="white"/>
                        <path d="M81.0648 34.985C80.0723 34.985 79.4697 34.4178 79.4697 33.319V31.1746H80.0014V33.3013C80.0014 34.1343 80.3913 34.5065 81.0648 34.5065C81.7383 34.5065 82.1282 34.1343 82.1282 33.3013V31.1746H82.6421V33.319C82.6599 34.4178 82.0573 34.985 81.0648 34.985Z" fill="white"/>
                        <path d="M76.2615 34.9849C75.1095 34.9849 74.2588 34.1697 74.2588 33.0531C74.2588 31.9543 75.1095 31.1213 76.2615 31.1213C77.4135 31.1213 78.2642 31.9366 78.2642 33.0531C78.2464 34.1697 77.3957 34.9849 76.2615 34.9849ZM76.2615 34.5064C77.0945 34.5064 77.7148 33.8861 77.7148 33.0531C77.7148 32.2202 77.0945 31.5999 76.2615 31.5999C75.4108 31.5999 74.7905 32.2202 74.7905 33.0531C74.7905 33.9038 75.4108 34.5064 76.2615 34.5064Z" fill="white"/>
                        <path d="M73.7455 31.1924L72.2567 33.6559V34.9496H71.725V33.6381L70.2363 31.1924H70.8035L72.0086 33.1773L73.2138 31.1924H73.7455Z" fill="white"/>
                    </svg>

                    <a href="JavaScript:void(0)" class="phone">
                        <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M1.67748 14.4289L1.24698 17.4513C1.22765 17.587 1.35414 17.6977 1.48557 17.66L4.50737 16.7941L6.41185 17.3289C11.5092 18.7604 16.6294 15.1283 16.9815 9.83101C17.1464 7.34971 16.2019 4.92348 14.4043 3.21069L14.1628 2.98063C10.6998 -0.318917 5.19241 -0.0555426 2.05812 3.55949C-0.170247 6.12965 -0.633222 9.79394 0.885505 12.8403L1.67748 14.4289ZM4.50744 6.34491L4.848 5.49854C5.08992 4.89732 5.81422 4.72526 6.27368 5.15986L7.01871 5.86559C7.30846 6.13966 7.39911 6.57847 7.24656 6.95761L7.14131 7.21527C6.97381 7.63155 6.69699 8.47725 6.93978 8.84929C7.12986 9.14055 7.70962 9.79605 7.94364 10.0174C8.14532 10.2082 8.76776 10.7172 9.02946 10.8718C9.46803 11.1309 10.3082 10.6775 10.694 10.3365C11.0379 10.0323 11.5408 10.0474 11.8684 10.3716L12.4624 10.9749C12.9065 11.4142 12.8242 12.1854 12.299 12.5073L11.5243 12.9821C10.9223 13.3511 10.2271 13.5353 9.55799 13.3357C8.75424 13.096 7.59326 12.5888 6.46478 11.5214C5.3363 10.4539 4.72665 9.28636 4.40855 8.46494C4.14372 7.7811 4.23393 7.02466 4.50744 6.34491Z" fill="white"/>
                        </svg>
                        +7 (917) 506-69-01
                    </a>
                </div>
                <div class="footer__block">
                    <a href="JavaScript:void(0)" class="footer__title">Магазин</a>
                    <a href="JavaScript:void(0)">Каталог</a>
                    <a href="JavaScript:void(0)">Акции</a>
                </div>
                <div class="footer__block">
                    <a href="JavaScript:void(0)" class="footer__title">Личный кабинет</a>
                    <a href="JavaScript:void(0)">Аккаунт</a>
                    <a href="JavaScript:void(0)">Избранное</a>
                    <a href="JavaScript:void(0)">Корзина</a>
                </div>
                <div class="footer__block">
                    <a href="JavaScript:void(0)" class="footer__title">Информация</a>
                    <a href="JavaScript:void(0)">Доставка и оплата</a>
                    <a href="JavaScript:void(0)">Гарантия и условия возврата</a>
                    <a href="JavaScript:void(0)">Вопросы и ответы</a>
                </div>
                <div class="footer__block">
                    <a href="JavaScript:void(0)" class="footer__title">О компании</a>
                    <a href="JavaScript:void(0)">О нас</a>
                    <a href="JavaScript:void(0)">Контакты</a>
                    <a href="JavaScript:void(0)">Отзывы</a>
                </div>
                <div class="footer__block">
                    <a href="mailto:esipka@mail.ru" class="mail">
                        <svg width="19" height="21" viewBox="0 0 19 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.625 16.625V4.375H16.375V16.625H0.625ZM8.5 10.6015L1.5 6.02438V15.75H15.5V6.02438L8.5 10.6015ZM8.5 9.625L15.2305 5.25H1.7695L8.5 9.625ZM1.5 6.02438V5.25V15.75V6.02438Z" fill="white"/>
                        </svg>
                        esipka@mail.ru
                    </a>
                    <span>Пн-Вс c 10:00-19:00</span>

                    <button>отправить заявку</button>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/main.js" type="module"></script>
</body>
</html>