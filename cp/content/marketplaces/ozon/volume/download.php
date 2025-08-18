<?php
/*
	Скрипт делает выгрузку таблицы в .csv файл
*/

//Соединение с БД
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;
try
{
	$db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
}
catch (PDOException $e) 
{
    $answer = array();
	$answer["status"] = false;
	$answer["message"] = "No DB connect";
	exit( json_encode($answer) );
}
$db_link->query("SET NAMES utf8;");

// -------------------------------------------------------------------------------
//Защита от CSRF-атак
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/stop_csrf.php");
// -------------------------------------------------------------------------------

//Проверяем право менеджера
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
if( ! DP_User::isAdmin())
{
	$ansver = array('status'=>false);
	exit(json_encode($ansver));
}

// Выводим HTTP-заголовки
header ( "Expires: Mon, 1 Apr 1974 05:00:00 GMT" );
header ( "Last-Modified: " . gmdate("D,d M YH:i:s") . " GMT" );
header ( "Cache-Control: no-cache, must-revalidate" );
header ( "Pragma: no-cache" );
header ( "Content-type: application/vnd.ms-excel" );
header ( "Content-Disposition: attachment; filename=marketplaces_ozon_volume.csv" );

//Выводим файл
echo iconv("UTF-8", "WINDOWS-1251","Артикул;Объем, л.\r\n");

$tmp_id = 0;
$sql = "SELECT * FROM `marketplaces_ozon_volume` WHERE `id` > ? ORDER BY `id` ASC LIMIT 50000;";
$query = $db_link->prepare($sql);

do
{
	$query->execute(array($tmp_id));
	$tmp_id = 0;
	while($rov = $query->fetch() ){
		$tmp_id = $rov['id'];
		
		$article = $rov['uniqid'];
		$volume = $rov['volume'];
		
		$article = iconv("UTF-8", "WINDOWS-1251", $article);
		$volume = (float) $volume;
		
		echo $article.';'.$volume."\r\n";
	}
}while( $tmp_id > 0 );
?>