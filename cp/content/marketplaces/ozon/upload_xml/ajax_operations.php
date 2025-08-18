<?php

ini_set("memory_limit", "-1");
set_time_limit(0);



//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// Для отладки

/*
$f = fopen('log.txt', 'w');
fwrite($f, $_POST['request_object']);
*/
/*
$_POST['request_object'] = '{"group_id":"3","id_storages_ozon":"1","name_storages_ozon":"Основной","office_id":"1","arr_storages":[],"arr_category":[1783],"storages":"1","action":"create_xml"}';
*/
//var_dump($_POST['request_object']);
//exit;

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



// Соединение с БД
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;
try
{
	$db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
}
catch (PDOException $e) 
{
    $result["status"] = false;
	$result["message"] = "DB connect error";
	$result["code"] = 502;
	exit(json_encode($result));
}
$db_link->query("SET NAMES utf8;");



// Настройка массовой выгрузки из базы
$sql = "SET SESSION SQL_BIG_SELECTS = 1";
$query = $db_link->prepare($sql);
$query->execute();



if( empty($_POST['key']) || $_POST['key'] != $DP_Config->tech_key )
{
	//Защита от CSRF-атак
	require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/stop_csrf.php");



	// Проверяем право менеджера
	require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
	if( ! DP_User::isAdmin() )
	{
		$ansver = array('status'=>false);
		exit(json_encode($ansver));
	}
}


// Библиотека для XML
require_once('Array2XML.php');










// FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF

// Функция приобразования объекта в XML представление
function xml_init($shop){
	global $file;
	
	$converter = new Array2XML();
	$export_str = $converter->convert($shop);
	
	fwrite($file, $export_str . "\n");
}



// --------------------------------------------------------------------------------



// Функция обработки - дополнительная нацена - калькулятор ozon
function ozon_volume_products($uniqid, $work_price){
	
	global $db_link, $request_object;
	
		// 1. Комиссия за размещение на площадке
		$work_price = $work_price + $work_price * ($request_object['oz_calc_1'] / 100);
		
		// 2. Комиссия за Эквайринг
		$work_price = $work_price + $work_price * ($request_object['oz_calc_2'] / 100);
		
		// 3. Комиссия за обработку отправления
		$work_price = (float) $work_price + $request_object['oz_calc_3'];
		
		// 4. Комиссия за Логистику
		$tmp_logistic = 0;// Используем в 6 и 7 пунктах
		$query = $db_link->prepare('SELECT `volume` FROM `ozon_volume_products` WHERE `uniqid` = ?;');
		$query->execute(array($uniqid));
		$record = $query->fetch();
		$volume = (float) $record['volume'];
		if($volume > 0 && $volume <= 5)
		{
			$work_price = $work_price + $request_object['oz_calc_4_1'];
			$tmp_logistic = $request_object['oz_calc_4_1'];
		}
		else if($volume > 5 && $volume <= 175)
		{
			$v = $volume - 5;
			if($v > (int)$v)
			{
				$v = (int)$v+1;
			}
			else
			{
				$v = (int)$v;
			}
			$work_price = ($work_price + $request_object['oz_calc_4_1'] + ($v * $request_object['oz_calc_4_2']));
			$tmp_logistic = $request_object['oz_calc_4_1'] + ($v * $request_object['oz_calc_4_2']);
		}
		else if($volume > 175)
		{
			$work_price = $work_price + $request_object['oz_calc_4_3'];
			$tmp_logistic = $request_object['oz_calc_4_3'];
		}
		
		// 5. Комиссия за Доставку
		$tmp = $work_price * ($request_object['oz_calc_5_1'] / 100);
		if($tmp < $request_object['oz_calc_5_2']){
			$work_price = $work_price + $tmp;
		}else{
			$work_price = $work_price + $request_object['oz_calc_5_2'];
		}
		
		// 6. Возврат или отмена, ровна логистики
		if($request_object['oz_calc_6'] == true){
			$work_price = (float) $work_price + $tmp_logistic;
		}
		
		// 7. Обратная логистика, ровна возврату
		if($request_object['oz_calc_7'] == true){
			$work_price = (float) $work_price + $tmp_logistic;
		}

	return $work_price;
}



// --------------------------------------------------------------------------------



// Функция округления цены
function price_rounding($work_price)
{
	global $DP_Config;
	
		$work_price = number_format($work_price, 2, '.', '');//Округление по умолчанию
	
		if($DP_Config->price_rounding == '1')//Без копеечной части
		{
			if($work_price > (int)$work_price)
			{
				$work_price = (int)$work_price+1;
			}
			else
			{
				$work_price = (int)$work_price;
			}
		}
		else if($DP_Config->price_rounding == '2')//До 5 руб
		{
			$work_price = (integer)$work_price;
			$price_str = (string)$work_price;
			$price_str_last_char = (integer)$price_str[strlen($price_str)-1];
			if($price_str_last_char > 0 && $price_str_last_char < 5)
			{
				$work_price = $work_price + (5 - $price_str_last_char);
			}
			else if($price_str_last_char > 5 && $price_str_last_char <= 9)
			{
				$work_price = $work_price + (10 - $price_str_last_char);
			}
		}
		else if($DP_Config->price_rounding == '3')//До 10 руб
		{
			$work_price = (integer)$work_price;
			$price_str = (string)$work_price;
			$price_str_last_char = (integer)$price_str[strlen($price_str)-1];
			if($price_str_last_char != 0)
			{
				$work_price = $work_price + (10 - $price_str_last_char);
			}
		}
	
	
	return $work_price;
}



// --------------------------------------------------------------------------------



// Функция обработки одного товара из каталога наличия
function data_processing($product_record)
{
	
	global $db_link, $DP_Config, $shop_categories_properties_map, $name_storages_ozon, $id_storages_ozon, $shop;
	
	
	// Получаем значения свойств товара
	$article = '';
	$manufacturer = '';
	$exist = $product_record["exist"];
	
	// Свойства товара
	$category_properties = $shop_categories_properties_map[$product_record["category_id"]];
	if(!empty($category_properties)){
		foreach($category_properties as $property_record)
		{
			if(!empty($product_record["property_".$property_record["id"]])){
				// Производитель
				if('Производитель' === $property_record["value"] && $property_record["property_type_id"] == 5){
					$manufacturer = $product_record["property_".$property_record["id"]];
				}
				// Артикул
				if('Артикул' === $property_record["value"] && $property_record["property_type_id"] == 3){
					$article = $product_record["property_".$property_record["id"]];
				}
			}
		}
	}
	
	$manufacturer = htmlentities(mb_strtoupper(trim($manufacturer), "UTF-8"), ENT_QUOTES, "UTF-8");
	$article = mb_strtoupper(preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]+/ui", "", $article), "UTF-8");
	
	if( empty($article) || empty($manufacturer) ){
		return;
	}
	
	$uniqid = '';
	if(!empty($article) && !empty($manufacturer)){
		$uniqid = $article.'_'.$manufacturer;
	}else{
		$uniqid = $article;
	}
	$uniqid = str_replace(' ', '_', $uniqid);
	
	
	
	// - $$$ ---
	
		// Цена
		$work_price = $product_record["customer_price"];
		
		// Дополнительная сумма к стоимости
		$work_price = (float) $work_price + $dop_price;
		
		// Доп. наценка
		$work_price = ozon_volume_products($uniqid, $work_price);
		
		// Округление
		$work_price = price_rounding($work_price);
	
	// - $$$ ---
	
	
	
	//ЗДЕСЬ ФОРМИРУЕТСЯ ЭЛЕМЕНТ OFFER
	$offer = array(
		"offer"=>array(
			"#id"=>$uniqid,
			
			"price"=>$work_price,
			"oldprice"=>($work_price + $work_price * 0.2),
			"premium_price"=>$work_price,
			
			"outlets"=>array("outlet" => array("#instock"=>$exist,"#warehouse_name"=>$name_storages_ozon))
		)
	);
	
	xml_init($offer);
	
}

// FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF










// Константы :
$shop = array();// Основной объект SHOP
$ansver = array('status'=>false);// Результат работы
$request_object = json_decode($_POST['request_object'], true);// Переданный на скрипт объект параметров

$office_id = (int) $request_object['office_id'];// ID магазина
$arr_storages = $request_object['arr_storages'];// ID складов - Прайс-листы
$arr_category = $request_object['arr_category'];// ID категорий - Каталог наличия
$arr_storages_catalog = $request_object['arr_storages_catalog'];// ID складов - Каталог наличия

$group_id = (int) $request_object['group_id'];// Группа пользователей - для наценок
$dop_price = (int) trim($request_object['dop_price']);// Дополнителья сумма к стоимости

$id_storages_ozon = (int) trim($request_object['id_storages_ozon']);
$name_storages_ozon = trim($request_object['name_storages_ozon']);

$property_types_tables = array("1"=>"int", "2"=>"float", "3"=>"text", "4"=>"bool", "5"=>"list", "6"=>"tree_list");// Постфиксы таблиц значений свойств - зависят от типа свойства
$products_images_dir = "content/files/images/products_images/";// Директория к изображениям товаров



// Формируем массив наценок
$markups = array();
// Проверяем настройку "Применять стандартную наценку группы"
if( (int) $request_object['standart_markups'] === 1 )
{
	foreach($arr_storages as $storage_id){
		$markups_query = $db_link->prepare('SELECT `min_point`, `max_point`, `markup`/100 AS `markup`, '.$storage_id.' AS `storage_id` FROM `shop_offices_storages_map` WHERE `office_id` = ? AND `storage_id` = ? AND `group_id`=? ORDER BY `min_point`;');
		$markups_query->execute( array($office_id, $storage_id, $group_id) );
		while( $markup = $markups_query->fetch() )
		{
			array_push($markups, $markup);
		}
	}
}

// Формируем массив со свойствами товаров, используется при формировании SQL-кода
$shop_categories_properties_map = array();
$sql = "SELECT * FROM `shop_categories_properties_map` ORDER BY `order`";
$query = $db_link->prepare($sql);
$query->execute();
while($record = $query->fetch())
{
	$shop_categories_properties_map[$record['category_id']][] = $record;
}












////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// Основной Алгоритм :

switch($request_object['action'])
{
	case 'test_markup':
		
		// Включаем буфер
		ob_start();
		
			$work_price = (float) trim($request_object['test_price']);
			$test_markups = (float) trim($request_object['test_markups']);
			
			$article = trim($request_object['test_article']);
			$article = mb_strtoupper(preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]+/ui", "", $article), "UTF-8");
			$manufacturer = trim($request_object['test_manufacturer']);
			$manufacturer = htmlentities(mb_strtoupper(trim($manufacturer), "UTF-8"), ENT_QUOTES, "UTF-8");
			
			$uniqid = '';
			if(!empty($article) && !empty($manufacturer)){
				$uniqid = $article.'_'.$manufacturer;
			}else{
				$uniqid = $article;
			}
			$uniqid = str_replace(' ', '_', $uniqid);
			
			// - $$$ ---
					
					//Исходная стоимость товара
					echo 'Исходная цена товара :';
					echo '<br/>';
					echo $work_price;
					echo '<br/>';
					echo '<br/>';
					
					//Стандартная наценка
					if($test_markups !== 0 && $request_object['standart_markups'] == true)
					{
						echo 'Стандартная наценка : '. $test_markups .'%';
						echo '<br/>';
						$tmp = $work_price + $work_price * ($test_markups / 100);
						echo $work_price .' + '. $work_price .' * ('. $test_markups .' / 100) = '. $tmp;
						echo '<br/>';
						echo '<br/>';
						
						$work_price = $work_price + $work_price * ($test_markups / 100);
					}
					
					// Дополнительная сумма к стоимости
					echo '0. Дополнительная стоимость : '. $dop_price .'';
					echo '<br/>';
					$tmp = (float) $work_price + $dop_price;
					echo $work_price .' + '. $dop_price .' = '. $tmp;
					echo '<br/>';
					echo '<br/>';
					$work_price = (float) $work_price + $dop_price;
					
					
					// Доп. наценка
					echo '1. Комиссия за размещение на площадке : '. $request_object['oz_calc_1'] .'%';
					echo '<br/>';
					$tmp = $work_price + $work_price * ($request_object['oz_calc_1'] / 100);
					echo $work_price .' + '. $work_price .' * ('. $request_object['oz_calc_1'] .' / 100) = '. $tmp;
					echo '<br/>';
					echo '<br/>';
					$work_price = $work_price + $work_price * ($request_object['oz_calc_1'] / 100);
					
					echo '2. Комиссия за Эквайринг : '. $request_object['oz_calc_2'] .'%';
					echo '<br/>';
					$tmp = $work_price + $work_price * ($request_object['oz_calc_2'] / 100);
					echo $work_price .' + '. $work_price .' * ('. $request_object['oz_calc_2'] .' / 100) = '. $tmp;
					echo '<br/>';
					echo '<br/>';
					$work_price = $work_price + $work_price * ($request_object['oz_calc_2'] / 100);
					
					echo '3. Комиссия за обработку отправления : '. $request_object['oz_calc_3'] .'';
					echo '<br/>';
					$tmp = (float) $work_price + $request_object['oz_calc_3'];
					echo $work_price .' + '. $request_object['oz_calc_3'] .' = '. $tmp;
					echo '<br/>';
					echo '<br/>';
					$work_price = (float) $work_price + $request_object['oz_calc_3'];
					
					$tmp_logistic = 0;// Используем в 6 и 7 пунктах
					echo '4. Комиссия за Логистику : объем '. $request_object['test_volume'] .'л.';
					echo '<br/>';
					$volume = (float) $request_object['test_volume'];
					if($volume > 0 && $volume <= 5)
					{
						$tmp = $work_price + $request_object['oz_calc_4_1'];
						echo $work_price .' + '. $request_object['oz_calc_4_1'] .' = '. $tmp;
						$work_price = $work_price + $request_object['oz_calc_4_1'];
						$tmp_logistic = $request_object['oz_calc_4_1'];
					}
					else if($volume > 5 && $volume <= 175)
					{
						$v = $volume - 5;
						if($v > (int)$v)
						{
							$v = (int)$v+1;
						}
						else
						{
							$v = (int)$v;
						}
						$tmp = $work_price + $request_object['oz_calc_4_1'] + ($v * $request_object['oz_calc_4_2']);
						echo $work_price .' + '. $request_object['oz_calc_4_1'] .' + ('. $v .' * '. $request_object['oz_calc_4_2'] .') = '. $tmp;
						$work_price = ($work_price + $request_object['oz_calc_4_1'] + ($v * $request_object['oz_calc_4_2']));
						$tmp_logistic = $request_object['oz_calc_4_1'] + ($v * $request_object['oz_calc_4_2']);
					}
					else if($volume > 175)
					{
						$tmp = $work_price + $request_object['oz_calc_4_3'];
						echo $work_price .' + '. $request_object['oz_calc_4_3'] .' = '. $tmp;
						$work_price = $work_price + $request_object['oz_calc_4_3'];
						$tmp_logistic = $request_object['oz_calc_4_3'];
					}
					echo '<br/>';
					echo '<br/>';
					
					echo '5. Комиссия за Доставку : '. $request_object['oz_calc_5_1'] .'%';
					echo '<br/>';
					$tmp = $work_price * ($request_object['oz_calc_5_1'] / 100);
					echo $work_price .' * ('. $request_object['oz_calc_5_1'] .' / 100) = '. $tmp;
					echo '<br/>';
					if($tmp < $request_object['oz_calc_5_2']){
						echo $work_price .' + '. $tmp .' = '. ($work_price + $tmp);
						$work_price = $work_price + $tmp;
					}else{
						echo $work_price .' + '. $request_object['oz_calc_5_2'] .' = '. ($work_price + $request_object['oz_calc_5_2']);
						$work_price = $work_price + $request_object['oz_calc_5_2'];
					}
					echo '<br/>';
					echo '<br/>';
					
					if($request_object['oz_calc_6'] == true){
						echo '6. Возврат или отмена, ровна логистики : '. $tmp_logistic .'';
						echo '<br/>';
						$tmp = $work_price + $tmp_logistic;
						echo $work_price .' + '. $tmp_logistic .' = '. $tmp;
						echo '<br/>';
						echo '<br/>';
						$work_price = (float) $work_price + $tmp_logistic;
					}
					
					if($request_object['oz_calc_7'] == true){
						echo '7. Обратная логистика, ровна возврату : '. $tmp_logistic .'';
						echo '<br/>';
						$tmp = $work_price + $tmp_logistic;
						echo $work_price .' + '. $tmp_logistic .' = '. $tmp;
						echo '<br/>';
						echo '<br/>';
						$work_price = (float) $work_price + $tmp_logistic;
					}
					
					// Округление
					$work_price = price_rounding($work_price);
					echo 'Округление : ';
					echo '<br/>';
					echo $work_price;
					echo '<br/>';
					echo '<br/>';
			
			// - $$$ ---
			
		// Сохраняем всё что есть в буфере в переменную $content
		$content = ob_get_contents();
		
		// Отключаем и очищаем буфер
		ob_end_clean();
		
		// Результат выполнения
		exit($content);
		
	break;
	case 'create_xml':
		
		// Сохраняем текущие выставленные настройки
		$file_path = $_SERVER["DOCUMENT_ROOT"]."/".$DP_Config->backend_dir.'/content/marketplaces/ozon/upload_xml/.ht_settings_ozon.json';
		if( (int) $request_object['save_flag'] === 1 )
		{
			if( ! file_exists($file_path) ){
				$f = fopen($file_path, 'w');
				fclose($f);
			}
			if( file_exists($file_path) ){
				$f = fopen($file_path, 'w');
				fwrite($f, $_POST['request_object']);
				fclose($f);
			}else{
				$_Erors_arr[] = "Ошибка сохранения настроек. Проверьте права доступа на сервере, для записи файлов в папке.";
			}
		}
		if( (int) $request_object['save_flag'] === 3 )
		{
			// Сбросить настройки
			$f = fopen($file_path, 'w');
			fclose($f);
		}

		// Создаем директорию для хранения формируемых файлов
		if( ! file_exists($_SERVER["DOCUMENT_ROOT"]."/content/files/Documents/ozon/") )
		{
			mkdir($_SERVER["DOCUMENT_ROOT"]."/content/files/Documents/ozon/");
		}

		// Файл в который выгружаем данные
		$file_url = 'content/files/Documents/ozon/ozon_feed_office_'.$office_id.'_group_'.$group_id.'.xml';
		$file = fopen($_SERVER["DOCUMENT_ROOT"].'/'.$file_url, 'w');
		fwrite($file, '<?xml version="1.0" encoding="UTF-8"?>'."\n");
		fwrite($file, '<yml_catalog date="'. date("Y-m-d H:i", time()) .'">'."\n");
		fwrite($file, '<shop>'."\n");
		fwrite($file, '<offers>'."\n");
		
		// 1. Обрабатываем выбранные прайс-листы :
		
		
		
			// Формируем список нужных id прайс листов
			$price_list = array();
			$price_list_for_storage = array();
			$query = $db_link->prepare('SELECT * FROM `shop_storages` WHERE id IN('.implode(',', $arr_storages).');');
			$query->execute();
			while( $storage = $query->fetch() )
			{
				$connection_options = json_decode($storage['connection_options'], 'true');
				if($connection_options['price_id'] > 0){
					array_push($price_list, $connection_options['price_id']);
					$price_list_for_storage[$connection_options['price_id']] = $storage['id'];
				}
			}
		
		
		
			// Выбираем позиции из прайс листов
			$query = $db_link->prepare('SELECT *, MAX(`price`) AS `min_price`, MAX(`exist`) AS `max_exist` FROM `shop_docpart_prices_data` WHERE `price_id` IN('.implode(',', $price_list).') GROUP BY `article`,`manufacturer`;');
			$query->execute();
			while( $row = $query->fetch() )
			{
				$article = trim($row['article']);
				$manufacturer = trim($row['manufacturer']);
				$work_price = trim($row['min_price']);
				$exist = trim($row['max_exist']);
				
				$manufacturer = htmlentities(mb_strtoupper(trim($manufacturer), "UTF-8"), ENT_QUOTES, "UTF-8");
				$article = mb_strtoupper(preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]+/ui", "", $article), "UTF-8");
				
				if( empty($article) || empty($manufacturer) ){
					continue;
				}
				
				$uniqid = '';
				if(!empty($article) && !empty($manufacturer)){
					$uniqid = $article.'_'.$manufacturer;
				}else{
					$uniqid = $article;
				}
				$uniqid = str_replace(' ', '_', $uniqid);
				
				// - $$$ ---
				
						//Стандартная наценка
						foreach( $markups AS $markup_range )
						{
							if( $price_list_for_storage[$row['price_id']] == $markup_range["storage_id"] && $work_price >= $markup_range["min_point"] && $work_price <= $markup_range["max_point"] )
							{
								//Добавили наценку
								$work_price = $work_price + $work_price*$markup_range["markup"];
								break;
							}
						}
						
						// Мин. цена
						if($work_price < $request_object['min_price']){
							continue;
						}
						
						// Мax. наличие
						if( ($request_object['max_exist'] !== 'all' && (int) $request_object['max_exist'] > 0) && ($exist > (int) $request_object['max_exist']) ){
							$exist = (int) $request_object['max_exist'];
						}
						
						// Дополнительная сумма к стоимости
						$work_price = (float) $work_price + $dop_price;
						
						// Доп. наценка
						$work_price = ozon_volume_products($uniqid, $work_price);
						
						// Округление
						$work_price = price_rounding($work_price);
				
				// - $$$ ---
				
				
				
				// ЗДЕСЬ ФОРМИРУЕТСЯ ЭЛЕМЕНТ OFFER
				$offer = array(
					"offer"=>array(
						"#id"=>$uniqid,
						
						"price"=>$work_price,
						"oldprice"=>($work_price + $work_price * 0.2),
						"premium_price"=>$work_price,
						
						"outlets"=>array("outlet" => array("#instock"=>$exist,"#warehouse_name"=>$name_storages_ozon))
					)
				);
				
				xml_init($offer);// Выгружаем объект в файл
			}
		
		
		
		
		
		
		
		
		
		
		// 2. Обрабатываем позиции из Каталога наличия :
		
			if(!empty($arr_category))
			{
				$category = json_encode($arr_category);// Выбранные категории
				$category_list = str_replace(array('[',']','{','}'),'',$category);// Список ID категорий для выгрузки
				
				// Заполняем категории товаров
				$category_list_arr = array();//Массив для добавления ID категорий что бы ниже по ним отфильтровать товары, так как изначально список ID может содержать не опубликованные категории
				$categories_names = array();//Массив для добавления названий категорий в товары

				$categories_query = $db_link->prepare("SELECT * FROM `shop_catalogue_categories` WHERE `id` IN($category_list) ORDER BY `order`, `level`");
				$categories_query->execute();
				while( $category_record = $categories_query->fetch() )
				{
					$categories_names[(int)$category_record["id"]] = $category_record["value"];
					if(in_array($category_record["id"], $arr_category)){
						array_push($category_list_arr, $category_record["id"]);//Добавляем в массив ID по которым будет фильтровать товары
					}
				}
				
				// -----------------------------------------------------------------------------------------------------

				$t1 = time();// Время начала обработки товаров
				$the_best_product = null;// Товар с наилучшим предложением, только он добавляется в YML
				
				$export_options = array();
				$export_options['offices'][] = $office_id;
				
				// Цикл по категориям
				foreach($category_list_arr as $category_id)
				{
					$SQL = "";// Единственный запрос для получения всех нужных товаров

					// По всем доступным магазинам
					for($office_iterator = 0; $office_iterator < count($export_options["offices"]); $office_iterator++)
					{
						$office_id = (int) trim($export_options["offices"][$office_iterator]);
						
						if($office_iterator > 0)
						{
							$SQL = $SQL . "UNION";
						}
						
						//----------------------------
						
						// Получаем список ID складов которые подключены к данному магазину, что бы не выбирать цены не подключенных складов
						
						$storages_id_in_office = "";
						$sql_storages = "SELECT DISTINCT `storage_id` FROM `shop_offices_storages_map` WHERE `office_id` = ? AND `storage_id` IN(SELECT `id` FROM `shop_storages` WHERE `interface_type` = 1);";
						$stmt = $db_link->prepare($sql_storages);
						$stmt->execute(array($office_id));
						while( $record = $stmt->fetch() ){
							if(in_array($record['storage_id'], $arr_storages_catalog)){
								if($storages_id_in_office != ''){
									$storages_id_in_office .= ',';
								}
								$storages_id_in_office .= $record['storage_id'];
							}
						}
						if($storages_id_in_office == ""){
							$storages_id_in_office = "0";// Если к магазину не подключен не один склад то поставим 0 что бы не было ошибки в запросе, отобразим товары без цен
						}
						
						//----------------------------
						
						// Определяем курс валюты для подключенных к данному магазину складов
						
						$currency_sql = "";
						$stmt = $db_link->prepare("SELECT `id`, (SELECT `rate` FROM `shop_currencies` WHERE `iso_code` = `currency`) AS `rate` FROM `shop_storages` WHERE `id` IN($storages_id_in_office);");
						$stmt->execute();
						while( $record = $stmt->fetch() ){
							$currency_sql .= "WHEN `shop_storages_data`.`storage_id` = ".$record['id']." THEN ".$record['rate']." ";
						}
						if($currency_sql != ""){
							$currency_sql = "(CASE ".$currency_sql."ELSE 1 END)";
						}else{
							$currency_sql = "1";// Склады не подключены, поставим 1 что бы не было ошибки в запросе
						}

						//----------------------------
						
						// Формируем ПРОДАЖНУЮ цену с наценкой
						
						$customer_price_sql = "";
						$stmt = $db_link->prepare("SELECT * FROM `shop_offices_storages_map` WHERE `office_id` = ? AND `group_id` = ? AND `storage_id` IN($storages_id_in_office)");
						$stmt->execute(array($office_id, $group_id));
						while( $record = $stmt->fetch() )
						{
							// Проверяем настройку "Применять стандартную наценку группы"
							if( (int) $request_object['standart_markups'] === 0 )
							{
								$record['markup'] = 0;// Обнуляем наценку группыпользователей
							}
							
							$customer_price_sql .= "
								WHEN
									`shop_storages_data`.`storage_id` = ".$record['storage_id']." AND `shop_storages_data`.`price` * $currency_sql >= ".$record['min_point']." AND `shop_storages_data`.`price` * $currency_sql < ".$record['max_point']."
								THEN
									`price` * $currency_sql + `price` * $currency_sql * (".$record['markup']." / 100)
							";
						}
						if($customer_price_sql != ""){
							$customer_price_sql = "CASE".$customer_price_sql."	ELSE
									`price` * $currency_sql + `price` * $currency_sql * (0 / 100)
							END AS `customer_price`
							";
						}else{
							$customer_price_sql = "`price` * $currency_sql AS `customer_price`
							";
						}
						
						//----------------------------
						
						// Формируем запрос картинки
						
						$products_images_sql = "(SELECT `file_name` FROM `shop_products_images` WHERE `product_id` = `shop_storages_data`.`product_id` LIMIT 1) AS file_name,";
						
						//----------------------------
						
						// Свойства товара
						
						$properties_all_sql = '';
						$category_properties = $shop_categories_properties_map[$category_id];
						if(!empty($category_properties)){
							foreach($category_properties as $property_record)
							{
								if($property_record["value"] != 'Артикул' && $property_record["value"] != 'Производитель'){
									continue;
								}
								
								// Получаем значение данного свойства для товара:
								$table_postfix = $property_types_tables[(string)$property_record["property_type_id"]];// Постфикс таблицы
								
								switch($property_record["property_type_id"])
								{
									case 1:
									case 2:
									case 3:
									case 4:
										$properties_all_sql .= "
										(SELECT `value` FROM `shop_properties_values_$table_postfix` WHERE `product_id` = `shop_catalogue_products`.`id` AND `property_id` = ".$property_record["id"]." LIMIT 1) AS 'property_".$property_record["id"]."', 
										";
										break;
									case 5:
										$properties_all_sql .= "
										(SELECT `value` FROM `shop_line_lists_items` WHERE `id` = (SELECT `value` FROM `shop_properties_values_list` WHERE `product_id` = `shop_catalogue_products`.`id` AND `property_id` = ".$property_record["id"]." LIMIT 1)) AS 'property_".$property_record["id"]."', 
										";
										break;
								}
							}
						}
						
						//----------------------------
						
						// Выбор всех товаров с конечной ценой покупателя удовлетворяющих фильтру
						
						$SQL = $SQL . "
						SELECT  
							`shop_catalogue_products`.`id` AS `product_id`, 
							`shop_catalogue_products`.`published_flag` AS `published_flag`, 
							`shop_catalogue_products`.`category_id` AS `category_id`, 
							`shop_catalogue_products`.`caption` AS `caption`, 
							`shop_catalogue_products`.`alias` AS `alias`, 
							
							(SELECT `content` FROM `shop_products_text` WHERE `product_id` = `shop_catalogue_products`.`id` LIMIT 1) AS `content`, 
							
							$products_images_sql
							$properties_all_sql
							
							'$office_id' AS 'office_id', 
							`shop_storages_data`.`storage_id` AS 'storage_id', 
							`shop_storages_data`.`id` AS `shop_storages_data_id`,
							`shop_storages_data`.`arrival_time` AS `arrival_time`,
							`shop_storages_data`.`time_to_exe` AS `time_to_exe`,
							`shop_storages_data`.`exist`,
							".$customer_price_sql."
						FROM `shop_catalogue_products` 

							LEFT OUTER JOIN `shop_storages_data` ON `shop_catalogue_products`.`id` = `shop_storages_data`.`product_id` AND `shop_storages_data`.`storage_id` IN($storages_id_in_office) AND `exist` > 0 AND `price` > 0
						
						WHERE `shop_catalogue_products`.`category_id` = $category_id
						
						ORDER BY `product_id` ASC
						";
					}
					//exit($SQL);
					//----------------------------
					
					// Выполняем выборку из базы товаров
					$products_query = $db_link->prepare($SQL);
					$products_query->execute();
					while( $product_record = $products_query->fetch() )
					{
						$t2 = time();
						$t3 = $t2 - $t1;// Время прошедшее с начала обработки товаров
						if($t3 > 600){
							$_Erors_arr[] = "Error Time: Процесс привысил допустимое время выполнения и был остановлен принудительно. Рекомендации: уменьшите число выгружаемых категорий или товаров, сократите количество свойств товаров.";
							break(2);
						}
						
						// Если не указан флаг выгрузки всех товаров то пропускаем не опубликованные
						if( $product_record["published_flag"] == 0 ){
							continue;
						}
						
						// Последняя проверка обязательных полей
						if(empty($product_record["customer_price"]) || empty($product_record["exist"])){
							continue;
						}
						
						// Мин. цена
						if($product_record["customer_price"] < $request_object['min_price']){
							continue;
						}
						
						// Мax. наличие
						if( ($request_object['max_exist'] !== 'all' && (int) $request_object['max_exist'] > 0) && ($product_record["exist"] > (int) $request_object['max_exist']) ){
							$product_record["exist"] = (int) $request_object['max_exist'];
						}
						
						// Добавляем товар в YML
						if($the_best_product != null && $the_best_product["product_id"] != $product_record["product_id"]){
							data_processing($the_best_product);
							$the_best_product = null;
						}
						
						// Определяем наилучший товар
						if( ($product_record["customer_price"] < $the_best_product["customer_price"]) || ($product_record["customer_price"] == $the_best_product["customer_price"] && $product_record["exist"] > $the_best_product["exist"]) || ($the_best_product == null) ){
							$the_best_product = $product_record;
						}
					}//while( $product_record = $products_query->fetch() )

					// Добавляем последний товар в YML
					if($the_best_product != null){
						data_processing($the_best_product);
						$the_best_product = null;
					}
					
				}
			}
			
		// -----------------------------------------------------------------------------------------------------

		// После обработки данных закрываем сформированный файл

		fwrite($file, "\n".'</offers>'."\n");
		fwrite($file, '</shop>'."\n");
		fwrite($file, '</yml_catalog>');
		fclose($file);	
		
		// -----------------------------------------------------------------------------------------------------

		// Результат выполнения
		$answer = array();
		$answer["status"] = true;
		$answer["filename"] = $DP_Config->domain_path.$file_url;
		exit(json_encode($answer));
		
	break;
}

// -----------------------------------------------------------------------------------------------------
exit('Forbiden');
// -----------------------------------------------------------------------------------------------------
?>