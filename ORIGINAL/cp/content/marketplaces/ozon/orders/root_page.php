<?php
/**
*	Страничный скрипт для загрузки заказов на сайт с ozon через csv файл
*/
defined('_ASTEXE_') or die('No access');

//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getAdminSession();
?>



<?php

// Настройки сохраненные при прошлом запуске
$settings = null;
$file_path = $_SERVER["DOCUMENT_ROOT"]."/".$DP_Config->backend_dir.'/content/marketplaces/ozon/orders/.ht_settings_ozon.json';
if( file_exists($file_path) ){
	$file_handle = @fopen($file_path, "r");
	if($file_handle) 
	{
		$json = fgets($file_handle, 4096);
		$settings = json_decode($json, true);
	}
}

/*
echo '<pre>';
var_dump($settings);
echo '</pre>';
*/

?>





<div class="col-lg-12">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Разделы
		</div>
		<div class="panel-body">
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces/ozon">
				<div class="panel_a_img" style="background-color:#b9babb;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fas fa-chevron-left" style="color:#FFF;font-size:45px"></i></div>
				<div class="panel_a_caption">Назад</div>
			</a>
		</div>
	</div>
</div>





<form method="post" enctype="multipart/form-data" name="upload_form" action="/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/orders/ajax_checkout_create_orders.php">

	<div class="col-lg-6">
		<div class="hpanel">
			<div class="panel-heading hbuilt">
				Действия
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Функция загрузки заказов с ozon через .csv файл. Заказы добавляются в стандартную таблицу заказов сайта, имеют отличительный признак: Способ оплаты - OZON');"><i class="fa fa-info"></i></button>
			</div>
			<div class="panel-body">
			
				<div class="row">
					<div class="col-lg-8">
						
						<input type="hidden" name="action" value="csv_ozon" />
						<div class="input-group">
							<input type="file" name="price_file" id="price_file" class="form-control" />
							<span class="input-group-btn">
								<a class="btn btn-as btn-success" href="javascript:void(0);" onclick="submitForm_CSV_Ozon();">Загрузить</a>
								<span style="margin-left:5px;" id="create_prices_status"></span>
							</span>
						</div>
						
					</div>
				</div>
				
			</div>
		</div>
		
		<div class="hpanel">
			<div class="panel-heading hbuilt">
				Параметры
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Параметры выставляемые при создании заказа.');"><i class="fa fa-info"></i></button>
			</div>
			<div class="panel-body">
			
				<div class="row">
					<div class="col-lg-6" style="margin-bottom:5px;">
						<label>Магазин</label>
						<select id="office_select" name="office_id" class="form-control">
						<?php
						$query = $db_link->prepare("SELECT * FROM `shop_offices`;");
						$query->execute();
						$flag = true;
						while( $array = $query->fetch() )
						{
							$selected = '';
							if(isset($settings['office_id'])){
								if($array["id"] == $settings['office_id']){
									$selected = 'selected';
								}
							}else{
								if($flag){
									$selected = 'selected';
								}
							}
							?>
							<option <?php echo $selected; ?> value="<?=$array["id"];?>"><?=$array["caption"]." (ID ".$array["id"].")";?></option>
							<?php
							$flag = false;
						}//for($i)
						?>
						</select>
					</div>
					<div class="col-lg-6" style="margin-bottom:5px;">
						<label>Статус</label>
						<select id="status_select" name="status_id" class="form-control">
						<?php
						$query = $db_link->prepare("SELECT * FROM `shop_orders_statuses_ref` WHERE `for_inverse` != 1;");
						$query->execute();
						$st_id = 0;
						while( $row = $query->fetch() )
						{
							if($row["for_paid"] == 1){
								$st_id = $row["id"];
							}
							?>
							<option value="<?=$row["id"];?>"><?=$row["name"]." (ID ".$row["id"].")";?></option>
							<?php
						}//for($i)
						?>
						</select>
						<?php
						if(isset($settings['status_id'])){
						?>
						<script>
							document.getElementById("status_select").value = "<?php echo $settings['status_id']; ?>";
						</script>
						<?php
						}else if($st_id > 0){
						?>
						<script>
							document.getElementById("status_select").value = "<?php echo $st_id; ?>";
						</script>
						<?php
						}
						?>
					</div>
					<div class="col-lg-6">
						<?php
						$checked = false;
						if(isset($settings['order_paid']) && $settings['order_paid'] == 'on')
						{
							$checked = true;
						}
						?>
						<input style="width: 34px; display:inline-block;" <?=($checked)?'checked':'';?> class="form-control" type="checkbox" id="order_paid" name="order_paid">
						<label for="order_paid" style="position: relative; top: -12px; cursor:pointer;">Заказ оплачен</label>
					</div>
				</div>
				
			</div>
		</div>
	</div>

	<div class="col-lg-6">
		<div class="hpanel">
			<div class="panel-heading hbuilt">
				Настройки сопоставления
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Сопоставление номеров колонок в загружаемом .csv файле с необходимыми свойствами.');"><i class="fa fa-info"></i></button>
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-lg-6" style="margin-bottom:5px;">
						<label>Номер отправления</label>
						<input class="form-control" type="number" name="ozon_csv_fio" value="<?php echo (isset($settings['ozon_csv_fio'])) ? $settings['ozon_csv_fio'] : '2'; ?>" />
					</div>
					<div class="col-lg-6" style="margin-bottom:5px;">
						<label>Наименование товара</label>
						<input class="form-control" type="number" name="ozon_csv_name" value="<?php echo (isset($settings['ozon_csv_name'])) ? $settings['ozon_csv_name'] : '9'; ?>" />
					</div>
					<div class="col-lg-6" style="margin-bottom:5px;">
						<label>Артикул</label>
						<input class="form-control" type="number" name="ozon_csv_article" value="<?php echo (isset($settings['ozon_csv_article'])) ? $settings['ozon_csv_article'] : '11'; ?>" />
					</div>
					<div class="col-lg-6" style="margin-bottom:5px;">
						<label>Цена</label>
						<input class="form-control" type="number" name="ozon_csv_price" value="<?php echo (isset($settings['ozon_csv_price'])) ? $settings['ozon_csv_price'] : '12'; ?>" />
					</div>
					<div class="col-lg-6" style="margin-bottom:5px;">
						<label>Количество</label>
						<input class="form-control" type="number" name="ozon_csv_count" value="<?php echo (isset($settings['ozon_csv_count'])) ? $settings['ozon_csv_count'] : '14'; ?>" />
					</div>
					<div class="col-lg-6" style="margin-bottom:5px;">
						<label>Город доставки</label>
						<input class="form-control" type="number" name="ozon_csv_city" value="<?php echo (isset($settings['ozon_csv_city'])) ? $settings['ozon_csv_city'] : '26'; ?>" />
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
	
</form>
<script>
// Проверка формы
function submitForm_CSV_Ozon()
{
	var price_file = document.getElementById("price_file");
	
	if(price_file.value == "" || price_file.value == null)
	{
		alert("Выберите .CSV файл для загрузки");
		return;
	}
	
	// Отображаем индикатор загрузки
	document.getElementById('create_prices_status').innerHTML = '<img src="/content/files/images/ajax-loader-transparent.gif"/>';
	
	document.forms['upload_form'].submit();
}
</script>





