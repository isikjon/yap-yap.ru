<?php
defined('_ASTEXE_') or die('No access');
//Скрипт графического интерфеса покупателя

require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
require_once( $_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/Classes/Office.php");

if(!isset($customer_offices)) {
  $customer_offices = array();
}

//Массив для заполнения объектами, чтобы проверить выведен покупателю хотя бы один вариант
$check_customer_offices = array();

$apikey_yandex = !empty($DP_Config->apikey_yandex) ? '&apikey=' . $DP_Config->apikey_yandex : '';
?>

<?php if(!empty($customer_offices)) : ?>

    <script src="https://api-maps.yandex.ru/2.1/?load=package.standard&lang=ru-RU<?= $apikey_yandex ;?>"
            type="text/javascript"></script>
    <script>
        jQuery(document).ready(function() {
            ymaps.ready(MapInit);
        });
        let Maps = [];
        let Placemarks = [];
        function MapInit() {

            jQuery(".office-wrapper").each(function() {

                let office = jQuery(this);
                let officeData = office.data();

                let officeId = officeData.officeId;
                let officeCoord = officeData.officeCoordinates;
                let officeCaption = officeData.officeCaption;


                Maps[officeId] = new ymaps.Map (`office-map-${officeId}`, {
                    center: JSON.parse("["+officeCoord+"]"),
                    zoom: 14
                });

                Placemarks[officeId] = new ymaps.Placemark(JSON.parse("["+officeCoord+"]"), {balloonContent:
                    officeCaption}, {
                    iconImageHref: '/content/files/images/maps-marker.png',
                    iconImageSize: [27, 44],
                    iconImageOffset: [-13, -44]
                });

                Maps[officeId].geoObjects.add(Placemarks[officeId]);
                // Maps[officeId].controls.add(new ymaps.control.MapTools());
                // Maps[officeId].controls.add('typeSelector');
                Maps[officeId].controls.add('zoomControl');
            })
        }
    </script>

    <?php if(class_exists('DP_User') && DP_User::isAdmin() && empty($apikey_yandex)) : ?>

        <div class="order-notice order-notice--info">Для использования Yandex карт получите api-key по <a
                    href="https://yandex.ru/dev/jsapi-v2-1/doc/ru/" target="_blank">ссылке</a>.
            Добавьте его в общие Настройки интернет-магазина.</div>

    <?php endif; ?>

    <div><p class="lead">Выберите точку выдачи:</p></div>

    <div class="office-wrappers">
			<?php
				//Предварительно получаем содержимое корзины

				$cart_records = array();//Список записей корзины для этого пользователя
				if(!isset($session_id)) $session_id = 0;

				//Получаем содержимое его корзины из базы данных
				$cart_records_query = $db_link->prepare('SELECT * FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ? AND `checked_for_order` = 1;');
				$cart_records_query->execute( array($user_id, $session_id) );
				while($cart_record = $cart_records_query->fetch() )
				{
					array_push($cart_records, $cart_record);
				}

				//Проверяем ранее выбранный магазин
				$office_default = null;
				if(isset($_COOKIE["how_get"]) )
				{
					$how_get = json_decode($_COOKIE["how_get"], true);
					$how_get["mode"] = (int)$how_get["mode"];
					if($how_get["mode"] == 1)
					{
						$office_executer = (int)$how_get["office_id"];//Назначаем офис-исполнитель
						
						if( $office_executer > 0 )
						{
							$office_default = $office_executer;
						}
					}
				}
			?>

      <?php foreach($customer_offices as $customer_office_id) : ?>
	      <?php
				
					$Office = new Office($customer_office_id);
					$Office->checkAvailabilityOfGoods($cart_records);

					$office_can_execute_class = '';
					if($Office->can_execute == false) {
						$office_can_execute_class = 'warning';
					}

					//Проверяем настройку магазина
					if($Office->can_execute == false && $Office->delivery_pickup_permit == false) continue;

					$check_customer_offices[] = $Office->id;

				?>

        <div class="office-wrapper <?= (!empty($office_default) && $office_default == $Office->id) ? "selected" : "" ;?>"
						data-office-id="<?= $Office->id ;?>"
						data-office-coordinates="<?= $Office->coordinates ;?>"
						data-office-caption="<?= $Office->caption ;?>"
						>
					<div class="office-wrapper__inner">
	          <div class="office-content">
	            <div class="office-content__caption"><?= $Office->caption ;?></div>

	            <?php if(!empty($Office->timetable)) : ?>
	                <div class="office-content__worktime"><?= $Office->timetable ;?></div>
	            <?php endif; ?>

	            <?php if(!empty($Office->description)) : ?>
	                <div class="office-content__description"><?= $Office->description ;?></div>
	            <?php endif; ?>

	            <?php if(!empty($Office->phone)) : ?>
	                <div class="office-content__phone">
	                    <span class="office-content__icon">
	                        <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
	                            <path d="M3 4.80556C3 10.9881 8.01192 16 14.1944 16C14.4734 16 14.7499 15.9898 15.0238 15.9697C15.338 15.9467 15.4951 15.9352 15.6381 15.8529C15.7566 15.7847 15.8689 15.6638 15.9283 15.5407C16 15.392 16 15.2186 16 14.8719V12.8372C16 12.5456 16 12.3998 15.952 12.2748C15.9096 12.1644 15.8408 12.066 15.7515 11.9885C15.6504 11.9007 15.5134 11.8508 15.2393 11.7512L12.9233 10.909C12.6045 10.793 12.445 10.7351 12.2938 10.7449C12.1604 10.7536 12.0321 10.7991 11.923 10.8764C11.7993 10.964 11.7121 11.1095 11.5375 11.4004L10.9444 12.3889C9.03065 11.5222 7.47915 9.96863 6.61111 8.05556L7.59957 7.46248C7.89049 7.28793 8.03595 7.20065 8.12361 7.07699C8.2009 6.96795 8.24642 6.8396 8.2551 6.70623C8.26494 6.55497 8.20697 6.39555 8.09102 6.0767L7.24882 3.76065C7.14917 3.48661 7.09934 3.34958 7.01152 3.24851C6.93395 3.15924 6.83565 3.09039 6.72524 3.04799C6.60025 3 6.45444 3 6.16284 3H4.12812C3.78136 3 3.60797 3 3.45932 3.07168C3.3362 3.13105 3.21532 3.2434 3.14712 3.36186C3.06477 3.50488 3.05326 3.662 3.03025 3.97625C3.0102 4.25006 3 4.52662 3 4.80556Z"></path>
	                        </svg>
	                    </span>
	                    <span class="office-content__phone-text"><?= $Office->phone ;?></span>
	                </div>
	            <?php endif; ?>

	            <?php if(!empty($Office->email)) : ?>
	            <div class="office-content__email">
	                <span class="office-content__icon">
	                    <svg width="20" height="17" viewBox="0 0 20 17" fill="none" xmlns="http://www.w3.org/2000/svg">
	                        <path d="M1 6.3C1 4.61984 1 3.77976 1.32698 3.13803C1.6146 2.57354 2.07354 2.1146 2.63803 1.82698C3.27976 1.5 4.11984 1.5 5.8 1.5H14.2C15.8802 1.5 16.7202 1.5 17.362 1.82698C17.9265 2.1146 18.3854 2.57354 18.673 3.13803C19 3.77976 19 4.61984 19 6.3V10.7C19 12.3802 19 13.2202 18.673 13.862C18.3854 14.4265 17.9265 14.8854 17.362 15.173C16.7202 15.5 15.8802 15.5 14.2 15.5H5.8C4.11984 15.5 3.27976 15.5 2.63803 15.173C2.07354 14.8854 1.6146 14.4265 1.32698 13.862C1 13.2202 1 12.3802 1 10.7V6.3Z"></path>
	                        <path d="M1.02878 4.5L6.48356 8.145C7.76421 8.99627 8.40454 9.4219 9.09639 9.5873C9.7078 9.73347 10.3451 9.73347 10.9565 9.5873C11.6483 9.4219 12.2887 8.99627 13.5693 8.145L18.9736 4.54005M5.8 15.5H14.2C15.8802 15.5 16.7202 15.5 17.362 15.173C17.9265 14.8854 18.3854 14.4265 18.673 13.862C19 13.2202 19 12.3802 19 10.7V6.3C19 4.61984 19 3.77976 18.673 3.13803C18.3854 2.57354 17.9265 2.1146 17.362 1.82698C16.7202 1.5 15.8802 1.5 14.2 1.5H5.8C4.11984 1.5 3.27976 1.5 2.63803 1.82698C2.07354 2.1146 1.6146 2.57354 1.32698 3.13803C1 3.77976 1 4.61984 1 6.3V10.7C1 12.3802 1 13.2202 1.32698 13.862C1.6146 14.4265 2.07354 14.8854 2.63803 15.173C3.27976 15.5 4.11984 15.5 5.8 15.5Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
	                    </svg>
	                </span>
	                <span class="office-content__email-text"><?= $Office->email ;?></span>
	            </div>
	            <?php endif; ?>

	            <div class="office-content__action">
	                <div class="btn btn-ar btn-primary office-content__button animation-text js-office-selection"
	                     role="button"></div>
	            </div>
	          </div>
	          <div class="office-map">
	            <div class="office-map__container">
	                <div class="office-map__box" id="office-map-<?= $Office->id ;?>"></div>
	                <div class="office-map__address">
	                    <span><?= $Office->city ;?></span>, <span><?= $Office->address ;?></span>
	                </div>
	            </div>
	          </div>
					</div>

					<?php if(!empty($Office->office_delivery_info)) : ?>
						<div class="office-content__notify <?= $office_can_execute_class; ?>">
							<?= $Office->office_delivery_info ;?>
						</div>
					<?php endif; ?>
        </div>

    	<?php endforeach; ?>
    </div>

<?php endif; ?>


<?php if(empty($check_customer_offices)) : ?>

	<div class="order-empty">Доступных магазинов нет. <b>Свяжитесь с менеджером магазина или выберите другой способ доставки</b>
	.</div>

<?php endif; ?>

<script>
	let nextStep_get_in_office = function(how_get) {

		let office = jQuery(".office-wrapper.selected");
		let office_id = null;
		
		if(office != "undefined") office_id = office.data('officeId');

		if(office_id == "" || office_id == null || office_id == "undefined")
		{
			alert("Не выбран магазин для самовывоза.");
			return false;
		}

		how_get.office_id = office_id;

		return true;
	}

	//Записываем в общий объект для обратного вызова
	if(callback_nextStep) {
		callback_nextStep.nextStep_<?= $current_obtain_mode; ?> = nextStep_get_in_office;
	}

</script>
