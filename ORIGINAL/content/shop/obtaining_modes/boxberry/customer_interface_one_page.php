<?php
//Скрипт для вывода интерфейса покупателя при выборе способа получения.

//Получаем настройки системы Boxberry
$parameters_values_query = $db_link->prepare('SELECT `parameters_values` FROM `shop_obtaining_modes` WHERE `handler` = ?;');
$parameters_values_query->execute( array('boxberry') );
$parameters_values = $parameters_values_query->fetch();
$parameters_values = json_decode($parameters_values["parameters_values"], true);
$api_key = $parameters_values["api_key"];
?>

<script type="text/javascript"src="https://points.boxberry.ru/js/boxberry.js?v=<?= $DP_Config->cache_version ;?>" /></script>

<div id="boxberry_map"></div>

<script>
function callback_function(result){
	
	console.log(result);
	 var how_get = new Object;
	how_get.mode = current_obtaining_mode;
	how_get.type = "pickup";
	how_get.city = encodeURIComponent(result['name']);
	how_get.address = encodeURIComponent(result['address']);
	how_get.id = encodeURIComponent(result['id']);
   
}

boxberry.openOnPage('boxberry_map');
boxberry.open('callback_function', '<?=$api_key;?>','','', 199.5, 1000, 199.5, 1, 1, 1);
</script>