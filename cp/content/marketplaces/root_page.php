<?php
/**
Страничный скрипт для раздела "Маркетплейсы"
*/
defined('_ASTEXE_') or die('No access');

//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getAdminSession();
?>



<div class="col-lg-12">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Маркетплейсы
		</div>
		<div class="panel-body">

			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/yandex-market">
				<div class="panel_a_img" style="background-color:#f8604a;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fa" style="color:#FFF;font-size:48px;font-family: inherit;">Я</i></div>
				<div class="panel_a_caption">Яндекс.Маркет</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/sbermegamarket">
				<div class="panel_a_img" style="background-color:#61a340;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fa" style="color:#FFF;font-size:48px;font-family: inherit;">М</i></div>
				<div class="panel_a_caption">МегаМаркет</div>
			</a>
			
			<a class="panel_a hidden" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/wildberries">
				<div class="panel_a_img" style="background-color:#dc32d4;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fa" style="color:#FFF;font-size:48px;font-family: inherit;">W</i></div>
				<div class="panel_a_caption">Wildberries</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/ozon">
				<div class="panel_a_img" style="background-color:#5a95ff;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fa" style="color:#FFF;font-size:48px;font-family: inherit;">O</i></div>
				<div class="panel_a_caption">Ozon</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/avito">
				<div class="panel_a_img" style="background-color:#ff4053;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fa" style="color:#FFF;font-size:48px;font-family: inherit;">A</i></div>
				<div class="panel_a_caption">Авито</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/zzap">
				<div class="panel_a_img" style="background-color:#b9cf07;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fa" style="color:#FFF;font-size:48px;font-family: inherit;">Z</i></div>
				<div class="panel_a_caption">ZZap</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/drom">
				<div class="panel_a_img" style="background-color:#d13a71;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fa" style="color:#FFF;font-size:48px;font-family: inherit;">D</i></div>
				<div class="panel_a_caption">Дром</div>
			</a>
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/csv">
				<div class="panel_a_img" style="background-color:#15cf63;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fa" style="color:#FFF;font-size:48px;font-family: inherit;">C</i></div>
				<div class="panel_a_caption">CSV-файл</div>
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
			<b>Маркетплейс</b> - это электронная торговая площадка, которая помогает продавцам и покупателям найти друг друга в интернете.
			<br/>
			<br/>
			Вы как продавец можете опубликовать свои предложения на одной из торговых площадок для увеличения клиентской базы.<br/>
			Для вас может быть выгодно размещать свои товары на маркетплейсе из-за большого количества потенциальных покупателей.
			<br/>
			<br/>
			Маркетплейсы подходят тем, кто хочет быстро начать торговлю в интернете, масштабировать бизнес или перейти к онлайн продажам.<br/>
			Каждый маркетплейс предлагает свои условия сотрудничества и требования к продавцам, изучите их перед началом работы с площадкой.
			</p>

		</div>
	</div>
</div>