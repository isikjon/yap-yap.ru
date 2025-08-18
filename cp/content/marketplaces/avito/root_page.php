<?php
/**
Страничный скрипт для раздела "Маркетплейсы -> Авито"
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
			
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/avito/upload_xml">
				<div class="panel_a_img" style="background: url('/<?php echo $DP_Config->backend_dir; ?>/templates/<?php echo $DP_Template->name; ?>/images/yml.png') 0 0 no-repeat;"></div>
				<div class="panel_a_caption">Выгрузка XML-файла</div>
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
			
			<a class="btn btn-default" href="https://www.avito.ru/autoload/documentation" target="_blank">Как загружать автотовары на Авито</a>
			<a class="btn btn-default" href="https://www.avito.ru/autoload/documentation/templates" target="_blank">Правила формирования XML-файла</a>
			<a class="btn btn-default" href="https://autoload.avito.ru/format/xmlcheck/" target="_blank">Проверка созданного XML-файла</a>
			
			</p>
			
		</div>
	</div>
</div>



<div class="col-md-12">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Краткая инструкция
		</div>
		<div class="panel-body">

			<p>
			
			У вас должен быть аккаунт на сайте avito.ru с расширенным или максимальным тарифом, так как загрузка объявлений из файла доступна только на этих тарифах.
			<br/>
			Изучите особенности и ограничения указанные в документации площадки. У каждой категории объявлений есть свои особенности и обязательные свойства, которые должны быть указаны для объявлений. 
			<br/>
			Из-за большего числа обязательных параметров, требуемых площадкой для заполнения, с нашей стороны доступны к выгрузке только товары стандартного каталога наличия. Товары прайс-листов не выгружаются так как не имеют необходимых свойств. 
			<br/>
			<br/>
			Перед созданием XML-файла выгрузки необходимо корректно заполнить карточки товаров каталога что бы они имели необходимые параметры, требуемые площадкой avito.
			<br/>
			Для этого необходимо при создании категории товаров в редакторе каталога, указать для создаваемых свойств категории сопоставление с параметрами avito.
			<br/>
			Тогда при выгрузке товаров из этой категории для нужных параметров avito будут взяты значения из этих свойств каталога. 
			<br/>
			<br/>
			Некоторые параметры avito могут быть одинаковыми для всех товаров, поэтому в редакторе свойств категории существует поле для указания значения по умолчанию, которое и будет подставлено в параметр avito при отсутствии значения связанного свойства у конкретного товара.
			<br/>
			<br/>
			Так как подобные параметры avito носят технический характер и не должны быть представлены обычным посетителям вашего сайта, в параметрах настройки свойства категории вы можете скрыть данные свойства от обычных пользователей сайта. Такие свойства не будут отображаться на клиентской стороне, но будут присутствовать в карточках товаров в панели управления и могут быть использованы для выгрузки avito. 
			<br/>
			<br/>
			После того как вами будет создан XML-файл с объявлениями для avito его необходимо проверить на корректность и соответствие всем правилам avito. Для этого перейдите на страницу тестирования файла на сайте avito, ссылка на которую размещена выше, и протестируйте созданный файл, перед его загрузкой на площадку.
			<br/>
			<br/>
			Список обязательных параметров для выгрузки смотрите в документации на сайте avito. 
			<br/>
			Пример заполнения свойств категории, необходимых для работы выгрузки avito:
			<br/>
			<br/>
			
			<div class="text-center">
				<img style="max-width:100%;" src="/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/avito/1.jpg"/>
			</div>
			
			</p>
			
		</div>
	</div>
</div>