<?php 
	defined('_ASTEXE_') or die('No access');
	
	//$user_id, $user_session, $session_id, $user_profile, $disabled - для input, $phone_field_regexp, $email_field_regexp, $with_value
	require_once $_SERVER["DOCUMENT_ROOT"]."/content/shop/create_order_single_page/php_functions/check_and_prepare_user.php";
	
	//getObtainingModes, getPaidTypes
	require_once $_SERVER["DOCUMENT_ROOT"]."/content/shop/create_order_single_page/php_functions/helper.php";
	
	//Получение способов доставки
	$obtain_modes = getObtainingModes();
	
	//$items_for_order, $price_total, $header_items, $bottom_header, $price_total_d
	require_once $_SERVER["DOCUMENT_ROOT"]."/content/shop/create_order_single_page/php_functions/items_to_order.php";
	
	//Получение способов оплаты
	$paid_types = getPaidTypes($user_id, $price_total_d);
	
	//Подключаем шаблон для вывода страницы
	require_once $_SERVER["DOCUMENT_ROOT"]."/content/shop/create_order_single_page/blades/index.php";
	
	//Подключаем скрипты
	require_once $_SERVER["DOCUMENT_ROOT"]."/content/shop/create_order_single_page/assets/script.js.php";
	require_once $_SERVER["DOCUMENT_ROOT"]."/content/shop/create_order_single_page/assets/script_obtaining_modes_function.js.php";
	require_once $_SERVER["DOCUMENT_ROOT"]."/content/shop/create_order_single_page/assets/script_create_order.js.php";
	require_once $_SERVER["DOCUMENT_ROOT"]."/content/shop/create_order_single_page/assets/script_user_field.js.php";
	require_once $_SERVER["DOCUMENT_ROOT"]."/content/shop/create_order_single_page/assets/script_pay_before.js.php";
?>
		