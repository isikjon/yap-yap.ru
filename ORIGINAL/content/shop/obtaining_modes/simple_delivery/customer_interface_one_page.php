<?php
defined('_ASTEXE_') or die('No access');
// Скрипт графического интерфеса покупателя. Используется на странице "Выбора способа получения товара" - frontend

$how_get = array("city"=>"", "street"=>"", "house"=>"", "block"=>"", "flat_office"=>"", "phone"=>"");

// Ранее заполненные данные доставки
if( isset($_COOKIE["how_get_simple_delivery"]) )
{
	$how_get = json_decode($_COOKIE["how_get_simple_delivery"], true);
}
?>
<style>
@media screen and (max-width: 767px) {
	.simple_delivery_table, .simple_delivery_table tbody, .simple_delivery_table tr, .simple_delivery_table th, .simple_delivery_table td{
		display:block;
		border:none !important;
		padding: 5px 0px 0px 0px !important;
	}
}
</style>

<p class="lead">Заполните данные о доставке:</p>

<table class="table simple_delivery_table">
<tr> <td>Город</td> <td><input class="form-control" id="city_input" type="text" value="<?=$how_get['city'];?>"/></td> </tr>
<tr> <td>Улица</td> <td><input class="form-control" id="street_input" type="text" value="<?=$how_get['street'];?>"/></td> </tr>
<tr> <td>Дом</td> <td><input class="form-control" id="house_input" type="text" value="<?=$how_get['house'];?>"/></td> </tr>
<tr> <td>Корпус</td> <td><input class="form-control" id="block_input" type="text" value="<?=$how_get['block'];?>"/></td> </tr>
<tr> <td>Квартира/Офис</td> <td><input class="form-control" id="flat_office_input" type="text" value="<?=$how_get['flat_office'];?>"/></td> </tr>
<tr> <td>Телефон</td> <td><input class="form-control" id="phone_input" type="text" value="<?=$how_get['phone'];?>"/></td> </tr>
</table>

