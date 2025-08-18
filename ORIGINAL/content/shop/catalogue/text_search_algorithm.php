<?php
/**
 * Шаблон скрипта для подбора товаров по текстовой строке
 * 
 * Данный скрипт заполняет массив $products_list номерами товаров, которые удовлетворяют поисковому запросу.
 * 
 * Этот скрипт нужно включать в соответствующие места скриптов, где должен использоваться этот массив
 * 
*/
$searsch_str = $search_string;
$like = '1 = 1';
$like_2 = '1 = 1';
$bind_array = array();
$iter = 0;
if(!empty($searsch_str))
{
	$searsch_str = trim($searsch_str);
	$searsch_str = explode(' ',$searsch_str);
	if(!empty($searsch_str))
	{
		$tmp_str = '';
		$tmp_str_2 = '';
		foreach($searsch_str as $item_str)
		{
			$item_str = trim($item_str);
			if(mb_strlen($item_str, 'utf-8') < 2)
			{
				continue;
			}
			
			$param_name = ':name'.$iter;
			$iter++;
			array_push($bind_array, array('value' => '%'.$item_str.'%', 'name'=>$param_name) );
			
			// Поиск по названию
			if($tmp_str != '')
			{
				$tmp_str .= ' AND ';
			}
			$tmp_str .= '((`caption` LIKE '.$param_name.')';
			//$tmp_str .= '((`caption` LIKE \'%OZ%\')';
			
			// Поиск по описанию
			if($tmp_str_2 != '')
			{
				$tmp_str_2 .= ' AND ';
			}
			$tmp_str_2 .= '((`content` LIKE '.$param_name.')';
			
			
			
			$tmp_str .= ')';
			$tmp_str_2 .= ')';
		}
		$like = '('.$tmp_str.')';
		$like_2 = '('.$tmp_str_2.')';
	}
}


$products_list = array();


//Поиск по наименованию
$sql = "SELECT `id` FROM `shop_catalogue_products` WHERE ".$like.";";
$products_list_query = $db_link->prepare($sql);
for( $i=0; $i < count($bind_array); $i++ )
{
	$products_list_query->bindValue($bind_array[$i]['name'], $bind_array[$i]['value'], PDO::PARAM_STR);
}
$products_list_query->execute();
while( $product_record = $products_list_query->fetch() )
{
    array_push($products_list, (int)$product_record["id"]);
}


//Поиск по текстовому описанию
$sql = "SELECT `product_id` FROM `shop_products_text` WHERE ".$like_2.";";
$products_list_query = $db_link->prepare($sql);
for( $i=0; $i < count($bind_array); $i++ )
{
	$products_list_query->bindValue($bind_array[$i]['name'], $bind_array[$i]['value'], PDO::PARAM_STR);
}
$products_list_query->execute();
while( $product_record = $products_list_query->fetch() )
{
    array_push($products_list, (int)$product_record["product_id"]);
}


//Поиск по артикулу
$sql = "SELECT `product_id` FROM `shop_properties_values_text` WHERE `property_id` IN(SELECT `id` FROM `shop_categories_properties_map` WHERE `value` = 'Артикул' AND `property_type_id` = 3) AND `value` = '". mb_strtoupper(preg_replace("/[^a-zA-Z0-9А-Яа-яёЁ]+/ui", "", $search_string), "UTF-8") ."';";
$products_list_query = $db_link->prepare($sql);
$products_list_query->execute();
while( $product_record = $products_list_query->fetch() )
{
    array_push($products_list, (int)$product_record["product_id"]);
}


// ------------------------------------------------------------------------------------------------ //

// Поиск по наименованию с учетом выбранного автомобиля в специальном поиске :
// Этот код используется только при AJAX запросе количества подходяхих условиям фильтра товаров, когда в левом фильтре выбирается какой то элемент
// Подобный код для фильтрации уже самих товаров при отображении находится в файле printProducts_2.php
if(isset($properties_list)){
	for($i=0; $i < count($properties_list); $i++)
	{
		
		// Применимость :
		
		if((int)$properties_list[$i]["property_id"] === -1 && $properties_list[$i]["current_value"] > 0)
		{
			$sql = "SELECT `product_id` FROM `shop_properties_values_tree_list` WHERE `value` = ? AND `product_id` IN(".implode(',', $products_list).");";
			$products_list_query = $db_link->prepare($sql);
			$products_list_query->execute(array( (int) $properties_list[$i]["current_value"]));
			
			$products_list = array();
			
			while( $product_record = $products_list_query->fetch() )
			{
				array_push($products_list, (int)$product_record["product_id"]);
			}
			
			$propucts_request["products_ids_str"] = implode(',', $products_list);
			$products_ids_str = implode(',', $products_list);
		}
		
		// Производитель :
		
		if((int)$properties_list[$i]["property_id"] === -2 && count($properties_list[$i]["list_options"]) > 0)
		{
			// Формируем список выбранных производителей
				
			$list_options = $properties_list[$i]["list_options"];
			$list_values = array();
			
			for($o=0; $o < count($list_options); $o++)
			{
				if( isset($list_options[$o]["value"]) )
				{
					if($list_options[$o]["value"] == true)
					{
						array_push($list_values, $list_options[$o]["id"]);
					}
				}
			}
			if( ! empty($list_values))
			{
				$sql = "SELECT `product_id` FROM `shop_properties_values_list` WHERE `value` IN(".implode(',', $list_values).") AND `product_id` IN(".implode(',', $products_list).");";
				$products_list_query = $db_link->prepare($sql);
				$products_list_query->execute();
				
				$products_list = array();
				
				while( $product_record = $products_list_query->fetch() )
				{
					array_push($products_list, (int)$product_record["product_id"]);
				}
				
				$propucts_request["products_ids_str"] = implode(',', $products_list);
				$products_ids_str = implode(',', $products_list);
			}
		}
		
	}
}

// ------------------------------------------------------------------------------------------------ //


?>