<?php

exit();

	//--------------------------------------------------------

//Конфигурация
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
//Соединение с основной БД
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

// $min_geo_id_query = $db_link->prepare('DELETE FROM `sessions` WHERE `user_id` = 0;');
// $min_geo_id_query = $db_link->prepare('SELECT COUNT(*) AS `id` FROM `sessions` WHERE `user_id` = 0;');
$min_geo_id_query = $db_link->prepare('SELECT COUNT(*) AS `id` FROM `sessions`;');
$min_geo_id_query->execute();
$min_geo_id_record = $min_geo_id_query->fetchColumn();

print_r($min_geo_id_record);
?>