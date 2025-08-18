<?php

/**
 * Серверный скрипт для получения всей необходимой информации о товаре.
 * 
 * Только для страницы товара
*/

require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;//Конфигурация CMS

//Подключение к БД
try
{
	$db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
}
catch (PDOException $e) 
{
    exit("No DB connect");
}
$db_link->query("SET NAMES utf8;");


$product_meta = array();
$category_id = 0;

//Получаем все данные товара
$product_query = $db_link->prepare('SELECT * FROM `shop_catalogue_products` WHERE `id` = ?;');
$product_query->execute(array($product_id));
$product_record = $product_query->fetch();
if( $product_record != false )
{
	$product_meta["caption"] = $product_record["caption"];
	$category_id = $product_record["category_id"];
}


//Получаем описание
$text_content_query = $db_link->prepare('SELECT `content` FROM `shop_products_text` WHERE `product_id` = ?;');
$text_content_query->execute(array($product_id));
$text_content_record = $text_content_query->fetch();
if( $text_content_record != false )
{
	$product_meta["description"] = $text_content_record["content"];
}


//Получаем изображение
$image_query = $db_link->prepare("SELECT `id`, `file_name` FROM `shop_products_images` WHERE `product_id` = ? ORDER BY `id` ASC LIMIT 1;");
$image_query->execute( array($product_id) );
$image_record = $image_query->fetch();
$image_record["file_name"] = trim($image_record["file_name"]);
if( !empty($image_record["file_name"]) )
{
	if(file_exists($_SERVER["DOCUMENT_ROOT"]."/content/files/images/products_images/".$image_record["file_name"])){
		$product_meta["image"] = $DP_Config->domain_path . "content/files/images/products_images/".$image_record["file_name"];
	}
	
}



//Получаем свойство Производитель
$product_manufacturer_query = $db_link->prepare("SELECT `value` FROM `shop_line_lists_items` WHERE `id` = (SELECT `value` FROM `shop_properties_values_list` WHERE `product_id` = ? AND `property_id` = (SELECT `id` FROM `shop_categories_properties_map` WHERE `category_id` = ? AND `value` = 'Производитель' AND `property_type_id` = 5))");
$product_manufacturer_query->execute(array($product_id,$category_id));
$product_manufacturer_record = $product_manufacturer_query->fetch();
$product_manufacturer = trim($product_manufacturer_record['value']);
if(!empty($product_manufacturer)){
	$product_meta["manufacturer"] = $product_manufacturer;
}


//Получаем стоимость
$product_price_query = $db_link->prepare("SELECT * FROM `shop_storages_data` WHERE  `product_id` = ? AND `category_id` = ? AND `exist` > 0;");
$product_price_query->execute(array($product_id,$category_id));
$product_price_record = $product_price_query->fetch();

if($product_price_record != false){
	$product_meta["price"] = $product_price_record["price"];
	$product_meta["exist"] = $product_price_record["exist"];
}


//Получаем систему рейтинга
$mark_query = $db_link->prepare('SELECT COUNT(`id`) AS `marks_count`, ROUND(SUM(`mark`)/COUNT(`id`)) AS `general_mark` FROM `shop_products_evaluations` WHERE `product_id` = ?;');
$mark_query->execute(array($product_id));
$mark_record = $mark_query->fetch(PDO::FETCH_ASSOC);

if($mark_record != false){
	$product_meta["reviews_count"] = $mark_record["marks_count"];
	$product_meta["reviews_total"] = $mark_record["general_mark"];
}


//Получаем все отзывы
// ФИО
$SELECT_surname = "(SELECT `data_value` FROM `users_profiles` WHERE `user_id` = `shop_products_evaluations`.`user_id` AND `data_key` = 'surname')";
$SELECT_name = "(SELECT `data_value` FROM `users_profiles` WHERE `user_id` = `shop_products_evaluations`.`user_id` AND `data_key` = 'name')";
$SELECT_patronymic = "(SELECT `data_value` FROM `users_profiles` WHERE `user_id` = `shop_products_evaluations`.`user_id` AND `data_key` = 'patronymic')";
$SELECT_fio = "(CONCAT(IFNULL($SELECT_surname,''), ' ', IFNULL($SELECT_name,''), ' ', IFNULL($SELECT_patronymic,'')))";

$SQL_reviews = "SELECT
    `shop_products_evaluations`.`id` AS `review_id`,
    `shop_products_evaluations`.`product_id` AS `product_id`,
    `shop_products_evaluations`.`mark` AS `mark`,
    `shop_products_evaluations`.`text_plus` AS `text_plus`,
    `shop_products_evaluations`.`text` AS `text`,
    `shop_products_evaluations`.`user_id` AS `user_id`,
    `shop_products_evaluations`.`time` AS `time`,
    $SELECT_fio as `author`
    FROM `shop_products_evaluations`
    WHERE  `shop_products_evaluations`.`product_id` = ?
";
	
$reviews_query = $db_link->prepare($SQL_reviews);
$reviews_query->execute(array($product_id));
while($reviews_record = $reviews_query->fetch(PDO::FETCH_ASSOC)){
    $review_id = $reviews_record["review_id"];
	$product_meta['reviews'][$review_id] = $reviews_record;
}




// echo "</pre>";
// print_r($product_meta);
// echo "</pre>";

?>