<?php

set_time_limit(600);
ini_set("memory_limit", "-1");
set_time_limit(0);


//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// Для отладки

//https://demointask.ru/cp/content/marketplaces/avito/upload_xml/ajax_operations.php



//$f = fopen('log.txt', 'w');
//fwrite($f, $_POST['request_object']);


//$_POST['request_object'] = '';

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
	// --------------------------------------------------------------------------------

	// Проверка доступа :

	// Проверяем право менеджера
	require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
	if( ! DP_User::isAdmin() )
	{
		$ansver = array('status'=>false);
		exit(json_encode($ansver));
	}

	// --------------------------------------------------------------------------------

	//Защита от CSRF-атак
	require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/stop_csrf.php");

	// --------------------------------------------------------------------------------
}


// Файл с шаблонами выставленных настроек выгрузки файла
$file_templates_settings_path = __dir__.'/.ht_templates_settings.json';

// Переданный на скрипт объект параметров
$request_object = json_decode($_POST['request_object'], true);

// Библиотека для XML
require_once('Array2XML.php');



// FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF


// Функция приобразования объекта в XML представление
function xml_init($shop){
	global $file;
	
	$converter = new Array2XML();
	$export_str = $converter->convert($shop);
	
	$export_str = str_replace('<Description>',"\n<Description>\n<![CDATA[\n",$export_str);
	$export_str = str_replace('</Description>',"\n]]>\n</Description>\n",$export_str);
	
	fwrite($file, $export_str."\n");
}



// --------------------------------------------------------------------------------



// Функция получения шаблонов настроек из файла
function get_templates_settings()
{
	global $file_templates_settings_path;
	
	
		if( file_exists($file_templates_settings_path) )
		{
			$json = file_get_contents($file_templates_settings_path);
			if($json === ''){
				$settings = array();
			}else{
				$settings = json_decode($json, true);
			}
			
			if(is_array($settings))
			{
				return $settings;// Возвращаем массив шаблонов
				
			}else{
				// Результат выполнения
				$answer = array();
				$answer["status"] = false;
				$answer["message"] = 'The settings could not be read out';// Настройки не удалось считать
				exit(json_encode($answer));
			}
		}else{
			// Результат выполнения
			$answer = array();
			$answer["status"] = false;
			$answer["message"] = 'No settings file';// Нет файла настроек
			exit(json_encode($answer));
		}
}



// --------------------------------------------------------------------------------



// Функция сохранения шаблонов настроек в файл
function set_templates_settings($settings)
{
	global $file_templates_settings_path;
	
	
		// Сохраняем
		$json = json_encode($settings);
		
		if( !empty($json) )
		{
			file_put_contents($file_templates_settings_path, $json);// Записываем в файл
			
			// Результат выполнения
			$answer = array();
			$answer["status"] = true;
			exit(json_encode($answer));
			
		}else{
			// Результат выполнения
			$answer = array();
			$answer["status"] = false;
			$answer["message"] = 'Failed to save settings';// Не удалось сохранить настройки
			exit(json_encode($answer));
		}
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
	global $db_link, $DP_Config, $shop_categories_properties_map, $request_object, $file, $products_images_dir, $categories_url, $table_postfix;
	
	
		$dop_price = (float) trim($request_object['dop_price']);// Дополнительная сумма к стоимости
		$dop_procent = (float) trim($request_object['dop_procent']);// Дополнительный % к стоимости
		
		// Получаем значения свойств товара
		$article = '';
		$manufacturer = '';
		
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
		
		// Стоп-бренды
		$stop_flag = false;
		$stop_brend = explode(',', $request_object['stop_brend']);
		if(is_array($stop_brend)){
			foreach($stop_brend as $itm){
				$str = trim(mb_strtoupper($itm, "UTF-8"));
				$brend = trim(mb_strtoupper($manufacturer, "UTF-8"));
				if( $str !== '' && $brend == $str ){
					$stop_flag = true;
				}
			}
			if($stop_flag === true){
				return;
			}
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
			
			// Доп. наценка %
			$work_price = $work_price + $work_price * ($dop_procent / 100);
			
			// Дополнительная сумма к стоимости
			$work_price = (float) $work_price + $dop_price;
			
			// Округление
			$work_price = price_rounding($work_price);
		
		// - $$$ ---
		
		$images = array();

		// Картинки
		if($product_record["file_name"] != ''){
			$tmp = explode(',', $product_record["file_name"]);
			if(is_array($tmp)){
				foreach($tmp as $itm){
					$itm = trim($itm);
					if($itm != ''){
						$images[] = array(
							'Image' => array(
								'#url' => $DP_Config->domain_path . $products_images_dir . $itm
							)
						); 
					}
				}
			}
		}
		
		// ФОРМИРУЕТСЯ ЭЛЕМЕНТ Ad
		
		$offer = array(
			"Ad"=>array(
				"Id"=>$uniqid,
				"Title"=>$product_record["caption"],
				"Price"=>$work_price
			)
		);
		
		// Параметры из свойств товаров
		$category_properties = $shop_categories_properties_map[$product_record["category_id"]];
		if(!empty($category_properties)){
			foreach($category_properties as $property_record)
			{
				if(!empty($property_record["avito_alias"])){
					if(isset($product_record["property_".$property_record["id"]])){
						$offer['Ad'][$property_record["avito_alias"]] = $product_record["property_".$property_record["id"]];
					}else{
						if($property_record["avito_value"] !== ''){
							$offer['Ad'][$property_record["avito_alias"]] = $property_record["avito_value"];
						}
					}
				}
			}
		}

		if(count($images)){
			$offer['Ad']['Images'] = $images;
		}
		
		// Параметры из настроек шаблона, если такие не были указаны в свойствах товара
		if( ! isset($offer['Ad']['Address']) ){
			$offer['Ad']['Address'] = urldecode($request_object["Address"]);
		}
		if( ! isset($offer['Ad']['ContactPhone']) ){
			$offer['Ad']['ContactPhone'] = urldecode($request_object["ContactPhone"]);
		}
		if( ! isset($offer['Ad']['Description']) )
		{
			$Description = '';
			
			if(!empty($product_record["content"])){
				$Description .= urldecode($product_record["content"]);
			}else{
				$Description .= urldecode($product_record["caption"]);
			}
			
			if(1)
			{
				//$product_record["product_id"] = 229293; 
				//$product_record["category_id"] = 142; 
				
				ob_start();
				
				$property_types_tables = array("1"=>"int", "2"=>"float", "3"=>"text", "4"=>"bool", "5"=>"list", "6"=>"tree_list");// Постфиксы таблиц свойств
				
				$text = '';
				
				$a_query = $db_link->prepare('SELECT `id` FROM `shop_properties_values_tree_list` WHERE `product_id` = ? LIMIT 1;');
				$a_query->execute(array($product_record["product_id"]));
				$a_record = $a_query->fetch();
				
				if(!empty($a_record))
				{
					//Свойства
					$properties = array();
					$product_id = $product_record["product_id"];

					//Получаем основные свойства товара по category_id
					$properties_query = $db_link->prepare('SELECT * FROM `shop_categories_properties_map` WHERE `category_id` = :category_id AND `value` = "Применимость";');
					$properties_query->bindValue(':category_id', $product_record["category_id"]);
					$properties_query->execute();
					while($property_record = $properties_query->fetch())
					{
						$property_caption = $property_record['value'];
						$property_value = '';
						
						$property_id = $property_record["id"];
						$list_id = $property_record["list_id"];//ID списка - если свойство списковое
						
						//Получаем значение данного свойства для товара:
						$table_postfix = $property_types_tables[(string)$property_record["property_type_id"]];//Постфикс таблицы
						$property_value_query = $db_link->prepare('SELECT COUNT(*) FROM `shop_properties_values_'.$table_postfix.'` WHERE `product_id` = :product_id AND `property_id` = :property_id;');
						$property_value_query->bindValue(':product_id', $product_id);
						$property_value_query->bindValue(':property_id', $property_id);
						$property_value_query->execute();
						$property_value_query_count = $property_value_query->fetchColumn();

						if($property_value_query_count > 0)
						{
							$property_value_query = $db_link->prepare('SELECT `id`, `value` FROM `shop_properties_values_'.$table_postfix.'` WHERE `product_id` = :product_id AND `property_id` = :property_id;');
							$property_value_query->bindValue(':product_id', $product_id);
							$property_value_query->bindValue(':property_id', $property_id);
							$property_value_query->execute();
							
							//Задаем значение
							switch($property_record["property_type_id"])
							{
								case 6:
									$list_property_items = array();
									while($property_value_record = $property_value_query->fetch())
									{
										array_push($list_property_items, (int)$property_value_record["value"]);
									}
									//Переводим в строку:
									$list_property_items = json_encode($list_property_items);
									$list_property_items = str_replace( array("[", "]") , "", $list_property_items);
									
									//Теперь формируем строку для отображения значения данного свойства
									//Данное свойство отображаем в виде цепочек для каждой ветви
									$property_variants = array();//Массив для всех цепочек данного свойства
									
									$tree_items_query = $db_link->prepare('SELECT `id`, `value`, `level`, `count`, `parent` FROM `shop_tree_lists_items` WHERE `id` IN ('.$list_property_items.') ORDER BY `level` DESC, `order` ASC;');
									$tree_items_query->execute();
									while( $tree_item = $tree_items_query->fetch() )
									{
										$has_added = false;
										for( $pv = 0 ; $pv < count($property_variants); $pv++)
										{
											if($property_variants[$pv][ 0 ]["parent"] == $tree_item["id"])
											{
												array_unshift($property_variants[$pv], array("value"=>$tree_item["value"], "level"=>$tree_item["level"], "count"=>$tree_item["count"], "parent"=>$tree_item["parent"], "id"=>$tree_item["id"]) );
												
												$has_added = true;
											}
										}
										if( ! $has_added )
										{
											array_unshift($property_variants, array());
											
											array_unshift($property_variants[ 0 ], array("value"=>$tree_item["value"], "level"=>$tree_item["level"], "count"=>$tree_item["count"], "parent"=>$tree_item["parent"], "id"=>$tree_item["id"]) );
										}
									}
									$property_value = $property_variants;
									break;
							}
							
							if($property_value !== ''){
								$properties[] = array('caption' => $property_caption, 'value' => $property_value);
							}
						}//~if() - есть значение свойства
					}
					
					
					foreach($properties as $item_property)
					{
						?>
						<tr>
							<td><?php echo $item_property['caption'];?></td>
							<td>
							<?php
							if(is_array($item_property['value'])){
								$property_variants = $item_property['value'];
								echo '<div style="">';
								for( $pv = 0 ; $pv < count($property_variants); $pv++)
								{
									if($pv > 0){echo "<br/>";}
									for( $pv_i = 0 ; $pv_i < count($property_variants[$pv]); $pv_i++)
									{
										if($pv_i > 0){echo " ";}
										if($pv_i == 0){echo "<b>";}
										if($pv_i == 2){echo '<br/><small style="position: relative; top: -5px;">';}
										
										echo html_entity_decode($property_variants[$pv][$pv_i]["value"]);
										
										if($pv_i == 0){echo "</b>";}
										if($pv_i == 2){echo "</small>";}
									}
								}
								echo "</div>";
							}else{
								echo $item_property['value'];
							}
							?>
							</td>
						</tr>
						<?php
					}
					
					
				}
				$text = ob_get_contents();
				ob_end_clean();
				
				if(!empty($text)){
					$Description .= '<br><br>'.$text;
				}
			}
			
			
			if(!empty($request_object["Description"])){
				$Description .= '<br><br>'.urldecode($request_object["Description"]);
			}
			
			$offer['Ad']['Description'] = $Description;
		}
	
	xml_init($offer);//Записываем в xml-файл
	
}

// FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF















////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// Основной Алгоритм :

switch($request_object['action'])
{
	case 'create_file':
	
		// Константы :
		$office_id = (int) $request_object['office_id'];// ID магазина
		$arr_category = $request_object['arr_category'];// ID категорий - Каталог наличия
		$arr_storages_catalog = $request_object['arr_storages_catalog'];// ID складов - Каталог наличия

		$group_id = (int) $request_object['group_id'];// Группа пользователей - для наценок

		$property_types_tables = array("1"=>"int", "2"=>"float", "3"=>"text", "4"=>"bool", "5"=>"list", "6"=>"tree_list");// Постфиксы таблиц свойств
		$products_images_dir = "content/files/images/products_images/";// Директория к изображениям товаров
		
		$alias = $request_object['alias'];
		if($alias == ''){
			$alias = 't_0';// Когда выгрузка формируется без шаблона
		}
		
		// -----------------------------------------------------------------------------------------------------
		
		// Формируем массив со свойствами товаров, используется при формировании SQL-кода
		$shop_categories_properties_map = array();
		$sql = "SELECT * FROM `shop_categories_properties_map` WHERE `category_id` IN(". implode(',', $arr_category) .") ORDER BY `order`;";
		$query = $db_link->prepare($sql);
		$query->execute();
		while($record = $query->fetch())
		{
			$shop_categories_properties_map[$record['category_id']][] = $record;
		}

		// -----------------------------------------------------------------------------------------------------
		
		// Создаем директорию для хранения формируемых файлов
		if( ! file_exists($_SERVER["DOCUMENT_ROOT"]."/content/files/Documents/avito/") )
		{
			mkdir($_SERVER["DOCUMENT_ROOT"]."/content/files/Documents/avito/");
		}

		// Файл в который выгружаем данные
		$file_url = 'content/files/Documents/avito/'.$alias.'_office_'.$office_id.'_group_'.$group_id.'.xml';
		$file = fopen($_SERVER["DOCUMENT_ROOT"].'/'.$file_url, 'w');
		fwrite($file, '<Ads formatVersion="3" target="Avito.ru">'."\n");
		
		// -----------------------------------------------------------------------------------------------------
		
		
		
		// 1. Обрабатываем позиции из Каталога наличия :
			if(!empty($arr_category))
			{
				$category = json_encode($arr_category);// Выбранные категории
				$category_list = str_replace(array('[',']','{','}'),'',$category);// Список ID категорий для выгрузки
				
				// Заполняем категории товаров
				$category_list_arr = array();//Массив для добавления ID категорий что бы ниже по ним отфильтровать товары, так как изначально список ID может содержать не опубликованные категории
				$categories_names = array();//Массив для добавления названий категорий в товары
				$categories_url = array();//Массив для добавления url категорий в товары

				$categories_query = $db_link->prepare("SELECT * FROM `shop_catalogue_categories` WHERE `id` IN($category_list) ORDER BY `order`, `level`");
				$categories_query->execute();
				while( $category_record = $categories_query->fetch() )
				{
					// Если не указан флаг выгрузки всех категорий то пропускаем не опубликованные
					if( $request_object['no_published_category_upload_flag'] == 0 && $category_record["published_flag"] == 0 ){
						continue;
					}
					
					$categories_names[(int)$category_record["id"]] = $category_record["value"];
					$categories_url[(int)$category_record["id"]] = $category_record["url"];
					if(in_array($category_record["id"], $arr_category)){
						array_push($category_list_arr, $category_record["id"]);//Добавляем в массив ID по которым будет фильтровать товары
					}
				}
				
				// -----------------------------------------------------------------------------------------------------

				$t1 = time();// Время начала обработки товаров
				$the_best_product = null;// Товар с наилучшим предложением, только он добавляется в файл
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
						
						$storages_id_in_office = array();
						$sql_storages = "SELECT DISTINCT `storage_id` FROM `shop_offices_storages_map` WHERE `office_id` = ? AND `storage_id` IN(SELECT `id` FROM `shop_storages` WHERE `interface_type` = 1);";
						$stmt = $db_link->prepare($sql_storages);
						$stmt->execute(array($office_id));
						while( $record = $stmt->fetch() ){
							if(in_array($record['storage_id'], $arr_storages_catalog)){
								$storages_id_in_office[] = $record['storage_id'];
							}
						}
						if(!count($storages_id_in_office)){
							$storages_id_in_office[] = "0";// Если к магазину не подключен не один склад то поставим 0 что бы не было ошибки в запросе, отобразим товары без цен
						}
						$storages_id_in_office = implode(",", $storages_id_in_office);
						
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
						
						$products_images_sql = "(SELECT GROUP_CONCAT(`file_name` SEPARATOR ',') AS 'file_name' FROM `shop_products_images` WHERE `product_id` = `shop_storages_data`.`product_id` LIMIT 1) AS file_name,";
						
						//----------------------------
						
						// Свойства товара
						
						$properties_all_sql = '';
						$category_properties = $shop_categories_properties_map[$category_id];
						if(!empty($category_properties)){
							foreach($category_properties as $property_record)
							{
								if($property_record["value"] != 'Артикул' && $property_record["value"] != 'Производитель' && $property_record["avito_alias"] == ''){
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
							$answer = array();
							$answer["status"] = false;
							$answer["message"] = 'Процесс привысил допустимое время выполнения и был остановлен принудительно. Рекомендации: уменьшите число выгружаемых категорий или товаров, сократите количество свойств товаров.';
							exit(json_encode($answer));
						}
						
						// Если не указан флаг выгрузки всех товаров то пропускаем не опубликованные
						if( $request_object['no_published_product_upload_flag'] == 0 && $product_record["published_flag"] == 0 ){
							continue;
						}
						
						// Проверка обязательных полей
						if(empty($product_record["customer_price"]) || empty($product_record["exist"])){
							continue;
						}
						
						// Стоп-слова
						$stop_flag = false;
						$stop_str = explode(',', $request_object['stop_str']);
						if(is_array($stop_str)){
							foreach($stop_str as $itm){
								$str = trim(mb_strtoupper($itm, "UTF-8"));
								$caption = trim(mb_strtoupper($product_record["caption"], "UTF-8"));
								if( $str !== '' && strpos($caption, $str) !== false ){
									$stop_flag = true;
								}
							}
							if($stop_flag === true){
								continue;
							}
						}
						
						// Цена
						if( ($request_object['min_price'] > 0) && ($product_record["customer_price"] < $request_object['min_price']) ){
							continue;
						}
						if( ($request_object['max_price'] > 0) && ($product_record["customer_price"] > $request_object['max_price']) ){
							continue;
						}
						
						// Наличие
						if(($request_object['min_exist'] > 0) && ($product_record["exist"] < $request_object['min_exist']) ){
							continue;
						}
						if( ($request_object['max_exist'] > 0) && ($product_record["exist"] > $request_object['max_exist']) ){
							$product_record["exist"] = (int) $request_object['max_exist'];
						}
						
						// Добавляем товар
						if($the_best_product != null && $the_best_product["product_id"] != $product_record["product_id"]){
							data_processing($the_best_product);
							$the_best_product = null;
						}
						
						// Определяем наилучший товар
						if( ($product_record["customer_price"] < $the_best_product["customer_price"]) || ($product_record["customer_price"] == $the_best_product["customer_price"] && $product_record["exist"] > $the_best_product["exist"]) || ($the_best_product == null) ){
							$the_best_product = $product_record;
						}
					}//while( $product_record = $products_query->fetch() )

					// Добавляем последний товар
					if($the_best_product != null){
						data_processing($the_best_product);
						$the_best_product = null;
					}
					
				}
			}
			
		// -----------------------------------------------------------------------------------------------------

		// После обработки данных закрываем сформированный файл
		fwrite($file, '</Ads>');
		fclose($file);
		
		// -----------------------------------------------------------------------------------------------------

		// Результат выполнения
		$answer = array();
		$answer["status"] = true;
		$answer["filename"] = $DP_Config->domain_path.$file_url;
		exit(json_encode($answer));
		
	break;
	case 'delete_template':
		
		$settings = get_templates_settings();// Получаем шаблоны
		
		$tmp = array();
		foreach($settings as $key => $item)
		{
			$settings[$key]['active_template'] = 0;// Снимаем пометку активного шаблона
			
			if($request_object['alias'] == $item['alias']){
				// Удаляем шаблон
			}else{
				$tmp[] = $settings[$key];
			}
		}
		$settings = $tmp;
		
		set_templates_settings($settings);// Сохраняем шаблоны

	break;
	case 'change_template':
		
		$settings = get_templates_settings();// Получаем шаблоны
		
		foreach($settings as $key => $item)
		{
			$settings[$key]['active_template'] = 0;// Снимаем пометку активного шаблона
			
			if($request_object['alias'] == $item['alias']){
				// Ставим пометку активного шаблона
				$settings[$key]['active_template'] = 1;
			}
		}
		
		set_templates_settings($settings);// Сохраняем шаблоны
		
	break;
	case 'create_template':
		
		// Сохраняем новый шаблон выгрузки
		$request_object['alias'] = 't_'.rand(100,999).'_'.time();// Идентификатор шаблона, используется в названии формируемого файла
		$request_object['active_template'] = 1;
		
		$settings = get_templates_settings();// Получаем шаблоны
		
		// Проверки
		// ............................................................................
		
		if($request_object['template_name'] == '' || $request_object['alias'] == ''){
			// Результат выполнения
			$answer = array();
			$answer["status"] = false;
			$answer["message"] = 'Specify the name';// Укажите название
			exit(json_encode($answer));
		}
		
		foreach($settings as $key => $item)
		{
			$settings[$key]['active_template'] = 0;// Снимаем пометку активного шаблона
			
			if($request_object['alias'] == $item['alias']){
				// Результат выполнения
				$answer = array();
				$answer["status"] = false;
				$answer["message"] = 'Such a name already exists';// Такое наименование уже существует
				exit(json_encode($answer));
			}
		}
		
		// ............................................................................
		
		// Сохраняем в массив новый шаблон
		$settings[] = $request_object;
		
		set_templates_settings($settings);// Сохраняем шаблоны
		
	break;
	case 'save_template':
		
		$settings = get_templates_settings();// Получаем шаблоны
		
		foreach($settings as $key => $item)
		{
			if($request_object['alias'] == $item['alias']){
				$settings[$key] = $request_object;// Сохраняем
			}
		}
		
		set_templates_settings($settings);// Сохраняем шаблоны
		
	break;
}


////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



exit('Forbiden');

?>