<?php 
	//Получаем данные по валюте магазина
	$currency_query = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = ?;');
	$currency_query->execute( array($DP_Config->shop_currency) );
	$currency_record = $currency_query->fetch();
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
	
	
	$user_id = DP_User::getUserId();
	if($user_id > 0)
	{
		//Поля для авторизованного пользователя
		$session_id = 0;
	}
	else
	{
		//Поля для НЕавторизованного пользователя
		$session_record = DP_User::getUserSession();
		if($session_record == false)
		{
			$result = array();
			$result["status"] = false;
			$result["code"] = "incorrect_session";
			$result["message"] = "Ошибка сессии";
			exit(json_encode($result));
		}
		
		$session_id = $session_record["id"];
	}
	
	//Получаем содержимое корзины
	$cart_records = array();//Список для id записей корзины
	$cart_records_query = $db_link->prepare('SELECT `id` FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?;');
	$cart_records_query->execute( array($user_id, $session_id) );
	while($cart_record = $cart_records_query->fetch() )
	{
		array_push($cart_records, $cart_record["id"]);
	}
	
	$price_total = 0;//Сумма заказа
	
	$items_for_order = [];
	
	for($i=0; $i < count($cart_records); $i++)
	{
		$cart_record_query = $db_link->prepare('SELECT * FROM `shop_carts` WHERE `id` = ? AND user_id = ? AND `checked_for_order` = 1;');
		$cart_record_query->execute( array($cart_records[$i], $user_id) );
		$cart_record = $cart_record_query->fetch();
		if( $cart_record == false )
		{
			continue;
		}
		
		$cart_object = $cart_record;
		
		$cart_object["name"] = $cart_record["t2_manufacturer"]." ".$cart_record["t2_article"]." ".$cart_record["t2_name"];
		$cart_object["name"] = trim($cart_object["name"]);
		
		//Срок поставки
		if($cart_record["t2_time_to_exe"] < $cart_record["t2_time_to_exe_guaranteed"]){
			$cart_object["time_to_exe"] = $cart_record["t2_time_to_exe"] .' - '. $cart_record["t2_time_to_exe_guaranteed"];
		}else{
			$cart_object["time_to_exe"] = $cart_record["t2_time_to_exe"];
		}
		if($cart_object["time_to_exe"] == 0){
			$cart_object["time_to_exe"] = 'На складе';
		}else{
			$cart_object["time_to_exe"] = $cart_object["time_to_exe"] . ' дн.';
		}
		
		//CSS подкласс для оформления
		$sub_css = "";
		if(count($cart_records) == 1)
		{
			$cart_object["sub_css"] = " product_div_single";
		}
		else if($i == 0)
		{
			$cart_object["sub_css"] = " product_div_first";
		}
		else if($i == count($cart_records) - 1)
		{
			$cart_object["sub_css"] = " product_div_last";
		}
		
		
		//Считаем деньги:
		$price = $cart_record["price"];//Цена позиции
		$price_sum = $price*$cart_record["count_need"];//Сумма по позиции
		$price_total = $price_total + $price_sum;//Сумма заказа
		$price_delivery = 0;
		
		
		//Строки с ценами:
		$price = number_format($price, 2, '.', ' ');
		$price_sum = number_format($price_sum, 2, '.', ' ');
		//Индикатор валюты перед ценой
		if($DP_Config->currency_show_mode == "sign_before")
		{
			$price = "<font class=\"currency\">$currency_indicator</font> <font class=\"price\">".$price."</font>";
			$price_sum = "<b><font class=\"currency\">$currency_indicator</font> <font class=\"price\">".$price_sum."</font></b>";
		}
		//Индикатор валюты после цены
		else if($DP_Config->currency_show_mode == "sign_after" || $DP_Config->currency_show_mode == "short_name_after")
		{
			$price = "<font class=\"price\">".$price."</font> <font class=\"currency\">$currency_indicator</font>";
			$price_sum = "<b><font class=\"price\">".$price_sum."</font> <font class=\"currency\">$currency_indicator</font></b>";
		}
		
		$cart_object["price_sum"] = $price_sum;
		$cart_object["price"] = $price;
		$items_for_order[] = $cart_object;
	}
	
	//Строка с суммой:
	$price_total_d = $price_total;
	$price_total = number_format($price_total, 2, '.', ' ');
	$price_delivery = number_format($price_delivery, 2, '.', ' ');
	//Индикатор валюты перед ценой
	if($DP_Config->currency_show_mode == "sign_before")
	{
		$price_total = "<font class=\"currency\">$currency_indicator</font> <font class=\"price\">".$price_total."</font>";
		$price_delivery = "<font class=\"currency\">$currency_indicator</font> <font class=\"price\">".$price_delivery."</font>";
	}
	//Индикатор валюты после цены
	else if($DP_Config->currency_show_mode == "sign_after" || $DP_Config->currency_show_mode == "short_name_after")
	{
		$price_total = "<font class=\"price\">".$price_total."</font> <font class=\"currency\">$currency_indicator</font>";
		$price_delivery = "<font class=\"price\">".$price_delivery."</font> <font class=\"currency\">$currency_indicator</font>";
	}
	
	if (count($items_for_order) == 1)
	{
		$bottom_header = 'Один товар';
		$header_items = 'Одна позиция в заказе';
	}
	else if (count($items_for_order) > 1 && count($items_for_order) < 5)
	{
		$header_items = count($items_for_order) .  ' позиции в заказе';
		$bottom_header = count($items_for_order) .  ' товара';
	}
	else
	{
		$bottom_header = count($items_for_order) .  ' товаров';
		$header_items = count($items_for_order) .  ' позиций в заказе';		
	}
		
	
?>