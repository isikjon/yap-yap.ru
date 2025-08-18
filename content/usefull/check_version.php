<?php
//Конфигурация CMS
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;

//Подключение к БД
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

//Базовая версия
$base_version_query = $db_link->prepare("SELECT * FROM `version_control` WHERE `is_basic` = 1 LIMIT 1;");
$base_version_query->execute();
$base_version_record = $base_version_query->fetch();
if( $base_version_record != false )
{
	$base_version = $base_version_record["version"];
	$base_version_time = $base_version_record["time"];
}
//Текущая версия версия
$current_version_query = $db_link->prepare("SELECT * FROM `version_control` ORDER BY `id` DESC LIMIT 1;");
$current_version_query->execute();
$current_version_record = $current_version_query->fetch();
if( $current_version_record != false )
{
	$current_version = $current_version_record["version"];
	$current_version_time = $current_version_record["time"];
}

exit(json_encode(array('base_version' => $base_version_record, 'current_version' => $current_version_record)));