<?php
defined('_ASTEXE_') or die('No access');
// Скрипт графического интерфеса покупателя. Используется на странице "Выбора способа получения товара" - frontend


// Получаем настройки системы
$parameters_values_query = $db_link->prepare('SELECT `parameters_values` FROM `shop_obtaining_modes` WHERE `handler` = ?;');
$parameters_values_query->execute( array('sdek') );
$parameters_values = $parameters_values_query->fetch();
$parameters_values = json_decode($parameters_values["parameters_values"], true);
?>


<script type="text/javascript" src="/content/shop/obtaining_modes/sdek/widget/widjet.js?v=<?= $DP_Config->cache_version ;?>" id="ISDEKscript" ></script>


<script>
	let HowGet = new Object;

	let widjet = new ISDEKWidjet({
	   showWarns: true,
	   showErrors: true,
	   showLogs: true,
	   hideMessages: false,
	   path: '/content/shop/obtaining_modes/sdek/widget/scripts/',
	   // servicepath: '/content/shop/obtaining_modes/sdek/widget/scripts/service.php', //ссылка на файл service.php на вашем сайте
	   // templatepath: '/content/shop/obtaining_modes/sdek/widget/scripts/template.php',
	   choose: true,
	   popup: true,
	   country: 'Россия',
	   defaultCity: '<?=$parameters_values['defaultCity']?>',
	   cityFrom: '<?=$parameters_values['cityFrom']?>', //Город, откуда будет совершаться доставка (Добавить этот пункт в настройки виджета)
	   link: 'sdek_widget',
	   hidedress: true,
	   hidecash: true,
	   hidedelt: true,
	   onReady: onReady,
	   onChoose: onChoose
	});

	function onReady() {
	   jQuery("#sdek_widget").css({width:"100%"});
	}

	function onChoose( wat ) {
		
		HowGet.point_id = encodeURIComponent(wat.id);
		HowGet.point_name = encodeURIComponent(wat.PVZ.Name);
		HowGet.city = encodeURIComponent(wat.cityName);
		HowGet.address = encodeURIComponent(wat.PVZ.Address);
		HowGet.work_time = encodeURIComponent(wat.PVZ.WorkTime);
		HowGet.phone = encodeURIComponent(wat.PVZ.Phone);
		
		let offsetAction = jQuery("#how_get-action").offset();
		let goLink = parseInt(offsetAction.top)-100;

		alert("ПВЗ для CDEK выбран. Продолжите оформление.");
		jQuery("html, body").animate({scrollTop:goLink},"slow");

		// console.log( HowGet );
		// console.log( wat );
	}

	let nextStep_sdek = function(how_get) {

		if(HowGet.point_id == "" || HowGet.point_id == null || HowGet.point_id == "undefined")
		{
			alert("Ошибка определения пункта ПВЗ. Попробуйте выбрать другой пункт.");
			return false;
		}

		how_get.point_id = HowGet.point_id;
		how_get.point_name = HowGet.point_name;
		how_get.city = HowGet.city;
		how_get.address = HowGet.address;
		how_get.work_time = HowGet.work_time;
		how_get.phone = HowGet.phone;

		return true;
	}

	//Записываем в общий объект для обратного вызова
	if(callback_nextStep) {
		callback_nextStep.nextStep_<?= $current_obtain_mode; ?> = nextStep_sdek;
	}

</script>


<style>
.CDEK-widget__choose{
	background: rgba(80, 166, 49, 0.6);
}
</style>

<p class="lead">Выберете точку получения товара:</p>

<div id="sdek_widget" style="height: 600px;" ></div>