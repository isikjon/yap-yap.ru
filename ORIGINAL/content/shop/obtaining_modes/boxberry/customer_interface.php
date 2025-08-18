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
	let HowGet = new Object;
	function callback_function(result){

		let offsetAction = jQuery("#how_get-action").offset();
		let goLink = parseInt(offsetAction.top)-100;

		alert("ПВЗ для Boxberry выбран. Продолжите оформление.");
		jQuery("html, body").animate({scrollTop:goLink},"slow");
		
		// console.log(result);
		
		//Объект способа доставки
		HowGet.type = "pickup";
		HowGet.city = encodeURIComponent(result['name']);
		HowGet.address = encodeURIComponent(result['address']);
		HowGet.id = encodeURIComponent(result['id']);
	}

	boxberry.openOnPage('boxberry_map');
	boxberry.open('callback_function', '<?=$api_key;?>','','', 199.5, 1000, 199.5, 1, 1, 1);

	let nextStep_boxberry = function(how_get) {

		if(HowGet.id == "" || HowGet.id == null || HowGet.id == "undefined")
		{
			alert("Ошибка определения пункта ПВЗ. Попробуйте выбрать другой пункт.");
			return false;
		}

		how_get.id = HowGet.id;
		how_get.address = HowGet.address;
		how_get.city = HowGet.city;
		how_get.type = HowGet.type;

		return true;
	}

	//Записываем в общий объект для обратного вызова
	if(callback_nextStep) {
		callback_nextStep.nextStep_<?= $current_obtain_mode; ?> = nextStep_boxberry;
	}
</script>