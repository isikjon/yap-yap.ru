<?php
/**
Страничный скрипт для раздела "Маркетплейсы -> Ozon"
*/
defined('_ASTEXE_') or die('No access');

//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getAdminSession();
?>



<div class="col-lg-12">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Разделы
		</div>
		<div class="panel-body">
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces">
				<div class="panel_a_img" style="background-color:#b9babb;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fas fa-chevron-left" style="color:#FFF;font-size:45px"></i></div>
				<div class="panel_a_caption">Назад</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/ozon/upload_csv">
				<div class="panel_a_img" style="background: url('/<?php echo $DP_Config->backend_dir; ?>/templates/<?php echo $DP_Template->name; ?>/images/catalogue_import_csv.png') 0 0 no-repeat;"></div>
				<div class="panel_a_caption">Выгрузка CSV-прайса с товарами</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/ozon/upload_xml">
				<div class="panel_a_img" style="background: url('/<?php echo $DP_Config->backend_dir; ?>/templates/<?php echo $DP_Template->name; ?>/images/yml.png') 0 0 no-repeat;"></div>
				<div class="panel_a_caption">Выгрузка XML-фида с ценами</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/ozon/volume">
				<div class="panel_a_img" style="background: url('/<?php echo $DP_Config->backend_dir; ?>/templates/<?php echo $DP_Template->name; ?>/images/cargo.png') 0 0 no-repeat;"></div>
				<div class="panel_a_caption">Таблица объемов</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/ozon/orders">
				<div class="panel_a_img" style="background: url('/<?php echo $DP_Config->backend_dir; ?>/templates/<?php echo $DP_Template->name; ?>/images/store.png') 0 0 no-repeat;"></div>
				<div class="panel_a_caption">Заказы с ozon</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir?>">
				<div class="panel_a_img" style="background: url('/<?php echo $DP_Config->backend_dir; ?>/templates/<?php echo $DP_Template->name; ?>/images/power_off.png') 0 0 no-repeat;"></div>
				<div class="panel_a_caption">Выход</div>
			</a>
			
		</div>
	</div>
</div>



<div class="col-md-12">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			<i class="fa fa-info-circle"></i> Информация
		</div>
		<div class="panel-body">

			<p>
			
			<a class="btn btn-default" href="https://seller-edu.ozon.ru/work-with-goods/zagruzka-tovarov/creating-goods/cherez-xls-shablon#%D0%BA%D0%B0%D0%BA-%D0%B7%D0%B0%D0%B3%D1%80%D1%83%D0%B7%D0%B8%D1%82%D1%8C-%D0%B0%D0%B2%D1%82%D0%BE%D1%82%D0%BE%D0%B2%D0%B0%D1%80%D1%8B-%D0%BF%D0%BE-%D1%83%D0%BF%D1%80%D0%BE%D1%89%D0%B5%D0%BD%D0%BD%D0%BE%D0%BC%D1%83-%D1%88%D0%B0%D0%B1%D0%BB%D0%BE%D0%BD%D1%83" target="_blank">Как загрузить автотовары по упрощенному шаблону</a>

			<a class="btn btn-default" href="https://seller-edu.ozon.ru/work-with-goods/zagruzka-tovarov/created-goods/fidi#%D0%BA%D0%B0%D0%BA-%D0%B4%D0%BE%D0%B1%D0%B0%D0%B2%D0%B8%D1%82%D1%8C-%D1%84%D0%B8%D0%B4-%D0%B2-%D0%BB%D0%B8%D1%87%D0%BD%D0%BE%D0%BC-%D0%BA%D0%B0%D0%B1%D0%B8%D0%BD%D0%B5%D1%82%D0%B5" target="_blank">Как загрузить XML-фид в личный кабинет Ozon</a>

			</p>

			<p>
				<br/>
				<b>Краткая инструкция по загрузке товаров на Ozon:</b>
				<br/>
				<br/>
				1. На сайте Ozon в меню "Товары и цены" - "Загрузить товары через шаблон Ozon" выберите категорию "Автотовары", скачайте шаблон для этой категории по кнопке.
				<br/>
				<br/>
				<i>Шаблоны Ozon постоянно обновляются, поэтому мы не можем сделать для вас выгрузку непосредственно с сайта под какой то определенный шаблон, так как он может очень быстро измениться, поэтому процедуру загрузки по шаблону нельзя автоматизировать.</i>
				<br/>
				<i>Перед загрузкой новых товаров на Ozon скачивайте всегда актуальный шаблон заново, потому что если Ozon изменит шаблон то вы не сможете загрузить товары по старому шаблону.</i>
				<br/>
				<br/>
				<br/>
				2. Сформируйте и скачайте CSV прайс со своими товарами с вашего сайта.
				<br/>
				<br/>
				<br/>
				3. Откройте шаблон Ozon, перейдите на лист "Шаблон для поставщика". Заполните данными из вашего csv прайса с сайта скачанный шаблон Ozon по этой схеме:
				<br/>
				<br/>
				Артикул для ozon — в столбец Артикул шаблона<br/>
				Название — в столбец Название товара шаблона<br/>
				Цена — в столбец Цена, руб шаблона<br/>
				Производитель — в столбец Бренд шаблона<br/>
				Артикул — в столбец Партномер шаблона
				<br/>
				<br/>
				<br/>
				4. После заполнения шаблона вы можете загрузить его в кабинете Ozon в раздел Товары и цены — Загрузить товары через шаблон Ozon.
				<br/>
				<br/>
				<br/>
				5. После того как вы загрузите товары на ozon необходимо будет обновлять их цены, для этого используется XML-фида для Ozon.
				<br/>
				<br/>
				<i>XML-фид необходим для обновления цен и остатков по товарам загруженным на Ozon. После формирования XML-фида необходимо в личном кабинете Ozon на странице "Товары и цены" — "Обновить через фид" вставить полученную ссылку на фид и нажать кнопку "Добавить". После этого цены и наличие из XML-фида добавятся в карточки товаров Ozon.</i>

				<br/>
				<br/>

				<i>При формировании XML-фида в него выгружается максимальная цена и максимальное количество для конкретного артикула. То есть у вас в прайс листах могут быть несколько предложений с одинаковым артикулом, в XML-фид выгрузится только одна максимальная цена и максимальное количество для данного артикула.
			</p>

		</div>
	</div>
</div>