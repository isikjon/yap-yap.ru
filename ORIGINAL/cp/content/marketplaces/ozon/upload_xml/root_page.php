<?php
/**
*	Страничный скрипт для страницы экспорта каталога в xml для формирования фида ozon
*/
defined('_ASTEXE_') or die('No access');

//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getAdminSession();
?>



<?php

// Настройки сохраненные при прошлом запуске
$settings = null;
$file_path = $_SERVER["DOCUMENT_ROOT"]."/".$DP_Config->backend_dir.'/content/marketplaces/ozon/upload_xml/.ht_settings_ozon.json';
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







<div class="col-lg-12">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Действия
		</div>
		<div class="panel-body">
			<div class="col-lg-5">
				<div style="padding:0 0 10px 0;">
					<button onclick="create_prices();" class="btn w-xs btn-success">Сформировать фид xml-файл</button>
				</div>
				<div id="create_prices_status"></div>
			</div>
			
			<?php
				$arr_files = array();
				if( file_exists($_SERVER["DOCUMENT_ROOT"]."/content/files/Documents/ozon") )
				{
					$files = scandir($_SERVER["DOCUMENT_ROOT"]."/content/files/Documents/ozon");
					foreach($files as $file) {
						if($file == '.' || $file == '..')
						{
							continue;
						}
						$tmp = explode('.', $file);
						if($tmp[1] == 'xml')
						{
							$arr_files[] = $DP_Config->domain_path.'content/files/Documents/ozon/'.$file;
						}
					}
				}
				if(!empty($arr_files))
				{
					?>
					<div class="col-lg-7">
					<div class="col-lg-12"><b>Список ранее сформированных файлов:</b></div>
					<div class="col-lg-12">
					<table class="table">
					<?php
					foreach($arr_files as $file){
						echo '<tr><td style="word-break: break-word;">'.$file.'</td><td>'.date("d.m.Y H:i:s",filemtime($_SERVER["DOCUMENT_ROOT"] . str_replace($DP_Config->domain_path,"/",$file))).'</td><td><a href="'.$file.'" download class="btn btn-ar btn-success">Скачать</a></td></tr>';
					}
					?>
					</table>
					</div>
					</div>
					<?php
				}
			?>
			
		</div>
	</div>
</div>









<div class="col-lg-6">
	
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Настройки формирования xml файла
		</div>
		<div class="panel-body">
			
			<div class="col-lg-6">
				<label>Название склада на ozon</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Название вашего склада в личном кабинете Ozon, на который будут загружаться цены (если у вас только 1 склад поле можно оставить пустым)');"><i class="fa fa-info"></i></button>
				<input id="name_storages_ozon" name="name_storages_ozon" class="form-control" value="<?php echo (isset($settings['name_storages_ozon'])) ? $settings['name_storages_ozon'] : ''; ?>"/>
			</div>
			<div class="col-lg-6">
				<label>Запомнить текущие настройки после нажатия кнопки</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Указанные вами настройки формирования файла могут быть сохранены и выставлены автоматически при повторном открытии страницы в будущем.');"><i class="fa fa-info"></i></button>
				<select id="save_flag" class="form-control">
					<option selected value="1">Да</option>
					<option value="0">Нет</option>
					<option value="3">Сбросить настройки после выгрузки</option>
				</select>
				<?php
				if(isset($settings['save_flag'])){
				?>
				<script>
					document.getElementById("save_flag").value = "<?php echo $settings['save_flag']; ?>";
				</script>
				<?php
				}
				?>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-6">
				<label>Максимальное наличие, шт.</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Ограничение максимального наличия для выгружаемых данных. Например, на сайте у товара может быть указано гораздо больше товаров в наличии, а для выгрузки вы это число можете ограничить.');"><i class="fa fa-info"></i></button>
				<select id="max_exist" class="form-control">
					<?php
					$max_exist_arr = array('all',1,2,3,4,5,6,7,8,9,10,20,30,40,50,100);
					foreach($max_exist_arr as $itm)
					{
						if($itm == 'all'){
							echo '<option value="all">Все</option>';
						}else{
							echo '<option value="'.$itm.'">'.$itm.'</option>';
						}
					}
					?>
				</select>
				<?php
				if(isset($settings['max_exist'])){
				?>
				<script>
					document.getElementById("max_exist").value = "<?php echo $settings['max_exist']; ?>";
				</script>
				<?php
				}
				?>
			</div>
			
			<div class="col-lg-6">
				<label>Минимальная цена</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Ограничение на минимальную стоимость товара. Товары с ценой ниже, указанного значения не попадут в формируемый файл. Проверяется после применения стандартной наценки.');"><i class="fa fa-info"></i></button>
				<input id="min_price" name="min_price" type="number" class="form-control" value="<?php echo (isset($settings['min_price'])) ? (int) $settings['min_price'] : '0'; ?>"/>
			</div>
			
		</div>
	</div>
	
	
	
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Склады прайс-листов
		</div>
		<div class="panel-body" style="min-height: 165px; max-height: 765px; overflow-y: auto;">
			<div class="table-responsive">
				<table cellpadding="1" cellspacing="1" class="table table-condensed table-striped">
					<thead> 
						<tr> 
							<th><input checked type="checkbox" id="check_uncheck_all" name="check_uncheck_all" onchange="on_check_uncheck_all();"/></th>
							<th>ID</th>
							<th>Название</th>
							<th>Кол-во записей</th>
							<th>Тип интерфейса</th>
						</tr>
					</thead>
					<tbody>
					<?php
					
					//Массивы для JS с id элементов и с чекбоксами элементов
					$for_js = "var elements_array = new Array();\n";//Выведем массив для JS с чекбоксами элементов
					$for_js = $for_js."var elements_id_array = new Array();\n";//Выведем массив для JS с ID элементов
					

					$elements_query = $db_link->prepare("SELECT SQL_CALC_FOUND_ROWS *, (SELECT `name` FROM `shop_storages_interfaces_types` WHERE `id` = `shop_storages`.`interface_type`) AS `interface_type_name` FROM `shop_storages` WHERE `interface_type` = -1 OR `interface_type` = 2;");
					$elements_query->execute();
					
					
					$elements_count_rows_query = $db_link->prepare('SELECT FOUND_ROWS();');
					$elements_count_rows_query->execute();
					$elements_count_rows = $elements_count_rows_query->fetchColumn();
					
					
					for($i=0; $i<$elements_count_rows; $i++)
					{
						$element_record = $elements_query->fetch();
						
						$connection_options = json_decode($element_record['connection_options'], 'true');
						$price_id = $connection_options['price_id'];
						$query = $db_link->prepare("SELECT COUNT(`id`) AS `records_count` FROM `shop_docpart_prices_data` WHERE `price_id` = ?;");
						$query->execute(array($price_id));
						$record = $query->fetch();
						
						//Для Javascript
						$for_js = $for_js."elements_array[elements_array.length] = \"checked_".$element_record["id"]."\";\n";//Добавляем элемент для JS
						$for_js = $for_js."elements_id_array[elements_id_array.length] = ".$element_record["id"].";\n";//Добавляем элемент для JS
						?>
					
					
						<tr>
							<td><input checked type="checkbox" onchange="on_one_check_changed('checked_<?php echo $element_record["id"];?>');" id="checked_<?php echo $element_record["id"];?>" name="checked_<?php echo $element_record["id"];?>"/></td>
							<td><?php echo $element_record["id"]; ?></td>
							<td><?php echo $element_record["name"]; ?></td>
							<td><?php echo $record["records_count"]; ?></td>
							<td><?php echo $element_record["interface_type_name"]; ?></td>
						</tr>
					<?php
					}//for
					?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
	
	
	
	<?php
	require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/catalogue/dp_category_record.php");//Определение класса записи категории
	require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/catalogue/get_catalogue_tree.php");//Получение объекта иерархии существующих категорий для вывода в дерево-webix
	?>
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Категории товаров каталога наличия
		</div>
		<div class="panel-body">
			<div>
				<div style="padding:0 0 10px 0;">
				<button onclick="catalogue_tree.checkAll();" class="btn w-xs btn-success">Отметить все</button>
				<button onclick="catalogue_tree.uncheckAll();" class="btn w-xs btn-primary2">Снять все</button>
				
				<button style="float: right; margin-left:5px;" onclick="catalogue_tree.openAll();" class="btn btn-ar btn-danger">Развернуть</button>
				<button style="float: right;" onclick="catalogue_tree.closeAll();" class="btn btn-ar btn-info">Свернуть</button>
				</div>
			</div>
			
			<div id="container_A" style="height:700px;"></div>
			
		</div>
	</div>
	
	
	
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Склады каталога наличия
		</div>
		<div class="panel-body" style="min-height: 165px; max-height: 765px; overflow-y: auto;">
			
			<div class="table-responsive">
				<table cellpadding="1" cellspacing="1" class="table table-condensed table-striped">
					<thead> 
						<tr> 
							<th><input checked type="checkbox" id="check_uncheck_all_catalog" name="check_uncheck_all_catalog" onchange="on_check_uncheck_all_catalog();"/></th>
							<th>ID</th>
							<th>Название</th>
							<th>Тип интерфейса</th>
						</tr>
					</thead>
					<tbody>
					<?php
					//Массивы для JS с id элементов и с чекбоксами элементов
					$for_js_catalog = "var elements_array_catalog = new Array();\n";//Выведем массив для JS с чекбоксами элементов
					$for_js_catalog = $for_js_catalog."var elements_id_array_catalog = new Array();\n";//Выведем массив для JS с ID элементов
					

					$elements_query = $db_link->prepare("SELECT SQL_CALC_FOUND_ROWS *, (SELECT `name` FROM `shop_storages_interfaces_types` WHERE `id` = `shop_storages`.`interface_type`) AS `interface_type_name` FROM `shop_storages` WHERE `interface_type` = 1;");
					$elements_query->execute();
					
					
					$elements_count_rows_query = $db_link->prepare('SELECT FOUND_ROWS();');
					$elements_count_rows_query->execute();
					$elements_count_rows = $elements_count_rows_query->fetchColumn();
					
					
					for($i=0; $i<$elements_count_rows; $i++)
					{
						$element_record = $elements_query->fetch();
						
						//Для Javascript
						$for_js_catalog = $for_js_catalog."elements_array_catalog[elements_array_catalog.length] = \"checked_".$element_record["id"]."_catalog\";\n";//Добавляем элемент для JS
						$for_js_catalog = $for_js_catalog."elements_id_array_catalog[elements_id_array_catalog.length] = ".$element_record["id"].";\n";//Добавляем элемент для JS
						?>
					
					
						<tr>
							<td><input checked type="checkbox" onchange="on_one_check_changed_catalog('checked_<?php echo $element_record["id"];?>_catalog');" id="checked_<?php echo $element_record["id"];?>_catalog" name="checked_<?php echo $element_record["id"];?>_catalog"/></td>
							<td><?php echo $element_record["id"]; ?></td>
							<td><?php echo $element_record["name"]; ?></td>
							<td><?php echo $element_record["interface_type_name"]; ?></td>
						</tr>
					<?php
					}//for
					?>
					</tbody>
				</table>
			</div>
			
		</div>
	</div>
</div>















<div class="col-lg-6">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Стандартная наценка
			<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Параметры применения стандартной наценки платформы, которую вы настраиваете в разделе Склады и наценки, для каждого склада и группы пользователей. В параметрах ниже вы указываете конкретную группу, и магазин от которых будет выбираться стандартная наценка для применения ее к выгружаемым ценам с указанных складов.');"><i class="fa fa-info"></i></button>
		</div>
		<div class="panel-body">
			
			<div class="col-lg-6">
				<label>Магазин</label>
				<select id="office_select" name="office_select" class="form-control">
				<?php
				$query = $db_link->prepare("SELECT * FROM `shop_offices`");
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
			
			<div class="col-lg-6">
				<label>Группа пользователей</label>
				<select class="form-control" id="group_select">
				<?php
				$groups_query = $db_link->prepare("SELECT * FROM `groups` WHERE `id` != 1 ORDER BY `id`;");
				$groups_query->execute();
				$flag = true;
				while( $group = $groups_query->fetch() )
				{
					$selected = '';
					if(isset($settings['group_id'])){
						if($group["id"] == $settings['group_id']){
							$selected = 'selected';
						}
					}else{
						if($flag){
							$selected = 'selected';
						}
					}
					?>
					<option <?php echo $selected; ?> value="<?php echo $group["id"]; ?>"><?php echo $group["value"]." (ID ".$group["id"].")"; ?></option>
					<?php
					$flag = false;
				}
				?>
				</select>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>

			<div class="col-lg-12">
				<?php
				$checked = true;
				if(isset($settings['standart_markups']))
				{
					$checked = (bool) $settings['standart_markups'];
				}
				?>
				<input style="width: 34px; display:inline-block;" <?=($checked)?'checked':'';?> class="form-control" type="checkbox" id="standart_markups_input">
				<label for="standart_markups_input" style="position: relative; top: -12px; cursor:pointer;">Применять стандартную наценку группы</label>
			</div>

		</div>
	</div>
	
	
	
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Дополнительная наценка
			<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Может применяться при необходимости добавить к исходной стоимости дополнительную сумму покрывающею комиссию торговой площадки или стоимость доставки.');"><i class="fa fa-info"></i></button>
		</div>
		<div class="panel-body">
			
			<div class="col-lg-12">
				<label>0. Дополнительная стоимость прибавляемая к начальной цене, после применения стандартной наценки, руб.</label>
				<input id="dop_price" name="dop_price" class="form-control" type="number" value="<?php echo (isset($settings['dop_price'])) ? $settings['dop_price'] : '0'; ?>"/>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-6">
				<label>1. Комиссия за размещение на площадке, % от стоимости товара</label>
				<input id="oz_calc_1" name="oz_calc_1" class="form-control" type="number" value="<?php echo (isset($settings['oz_calc_1'])) ? $settings['oz_calc_1'] : '17'; ?>"/>
			</div>
			
			<div class="col-lg-6">
				<label>2. Комиссия за Эквайринг, % от стоимости товара</label>
				<input id="oz_calc_2" name="oz_calc_2" class="form-control" type="number" value="<?php echo (isset($settings['oz_calc_2'])) ? $settings['oz_calc_2'] : '1.5'; ?>"/>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-6">
				<label>3. Комиссия за обработку отправления, руб.</label>
				<input id="oz_calc_3" name="oz_calc_3" class="form-control" type="number" value="<?php echo (isset($settings['oz_calc_3'])) ? $settings['oz_calc_3'] : '30'; ?>"/>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-12">
				<div class="row">
				<div class="col-lg-12">
					<label>4. Комиссия за Логистику, руб.:</label>
				</div>
				</div>
				
				<div class="col-lg-6">
					<label>4.1 Стоимость доставки одного товара при объёме: от 0,1 до 5 литров включительно</label>
					<input id="oz_calc_4_1" name="oz_calc_4_1" class="form-control" type="number" value="<?php echo (isset($settings['oz_calc_4_1'])) ? $settings['oz_calc_4_1'] : '76'; ?>"/>
				</div>
				
				<div class="col-lg-6">
					<label>4.2 За каждый дополнительный литр свыше объёма 5л до 175 литров включительно</label>
					<input id="oz_calc_4_2" name="oz_calc_4_2" class="form-control" type="number" value="<?php echo (isset($settings['oz_calc_4_2'])) ? $settings['oz_calc_4_2'] : '9'; ?>"/>
				</div>
				
				<div class="col-lg-6">
					<label>4.3 От 175,1 литров и выше</label>
					<input id="oz_calc_4_3" name="oz_calc_4_3" class="form-control" type="number" value="<?php echo (isset($settings['oz_calc_4_3'])) ? $settings['oz_calc_4_3'] : '1615'; ?>"/>
				</div>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-12">
				<div class="row">
				<div class="col-lg-12">
					<label>5. Комиссия за Доставку:</label>
				</div>
				</div>
				
				<div class="col-lg-6">
					<label>5.1 % от стоимости товара</label>
					<input id="oz_calc_5_1" name="oz_calc_5_1" class="form-control" type="number" value="<?php echo (isset($settings['oz_calc_5_1'])) ? $settings['oz_calc_5_1'] : '5.5'; ?>"/>
				</div>
				
				<div class="col-lg-6">
					<label>5.2 Максимальная стоимость, руб.</label>
					<input id="oz_calc_5_2" name="oz_calc_5_2" class="form-control" type="number" value="<?php echo (isset($settings['oz_calc_5_2'])) ? $settings['oz_calc_5_2'] : '500'; ?>"/>
				</div>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-6">
				<label>6. Возврат или отмена, ровна стоимости расчитанной логистики</label>
				<?php
				$checked = true;
				if(isset($settings['oz_calc_6']))
				{
					$checked = (bool) $settings['oz_calc_6'];
				}
				?>
				<div>
					<input style="width: 34px; display:inline-block;" <?=($checked)?'checked':'';?> class="form-control" type="checkbox" id="oz_calc_6">
					<label for="oz_calc_6" style="position: relative; top: -12px; cursor:pointer;">Применять</label>
				</div>
			</div>
			
			<div class="col-lg-6">
				<label>7. Обратная логистика, ровна возврату или отмене товара</label>
				<?php
				$checked = true;
				if(isset($settings['oz_calc_7']))
				{
					$checked = (bool) $settings['oz_calc_7'];
				}
				?>
				<div>
					<input style="width: 34px; display:inline-block;" <?=($checked)?'checked':'';?> class="form-control" type="checkbox" id="oz_calc_7">
					<label for="oz_calc_7" style="position: relative; top: -12px; cursor:pointer;">Применять</label>
				</div>
			</div>
			
			
		</div>
	</div>
	
	
	
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Тестирование настроек наценок
		</div>
		<div class="panel-body">
			
			<div class="col-lg-4">
				<label>Исходная стоимость товара</label>
				<input id="test_price" name="test_price" class="form-control" type="number" value="<?php echo (isset($settings['test_price'])) ? $settings['test_price'] : '100'; ?>"/>
			</div>
			<div class="col-lg-4">
				<label>Стандартная наценка, %</label>
				<input id="test_markups" name="test_markups" class="form-control" type="number" value="<?php echo (isset($settings['test_markups'])) ? $settings['test_markups'] : '10'; ?>"/>
			</div>
			<div class="col-lg-4">
				<label>Объем, л.</label>
				<input id="test_volume" name="test_volume" class="form-control" type="number" value="<?php echo (isset($settings['test_volume'])) ? $settings['test_volume'] : '4'; ?>"/>
			</div>
			<div class="col-lg-12 text-right">
				<button onclick="test_price_markup();" class="btn w-xs btn-success">Рассчитать</button>
			</div>
			
			<div class="col-lg-12" id="res_test"></div>
			
			<script>
			//Функция тестирования
			function test_price_markup(){
				//Настройки
				let request_object = create_object_settings();
				
					request_object.action = "test_markup";
					request_object.test_price = document.getElementById("test_price").value;
					request_object.test_markups = document.getElementById("test_markups").value;
					request_object.test_volume = document.getElementById("test_volume").value;
				
				if(request_object.test_price <= 0)
				{
					alert("Необходимо указать исходную стоимость товара");
					return;
				}
				
				console.log('request_object :');
				console.log(request_object);
				//alert("Ведутся тех. работы. Функция отключена.");
				//return;
				
				// -----------------------------------------------------------
				
				//Отображаем индикатор загрузки
				document.getElementById('res_test').innerHTML = '<label>Расчет конечной цены</label><div class="panel-body text-center"><img src="/content/files/images/ajax-loader-transparent.gif"/></div>';
				
				//Отправляем запрос
				jQuery.ajax({
					type: "POST",
					async: true,
					url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/upload_xml/ajax_operations.php",
					dataType: "text",//Тип возвращаемого значения
					data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
					success: function(answer)
					{
						document.getElementById('res_test').innerHTML = '<label>Расчет конечной цены</label><div class="panel-body text-left">'+answer+'</div>';
					},
					error: function (e, ajaxOptions, thrownError)
					{
						document.getElementById('res_test').innerHTML = '<label>Расчет конечной цены</label><div class="panel-body text-center">Ошибка: '+e.status+'</div>';
					}
				});
			}
			</script>
			
		</div>
	</div>
</div>
























<script>
// Формируем объект настроек
function create_object_settings()
{
	let request_object = new Object;
	
		//Стандартная наценка
		request_object.office_id = document.getElementById("office_select").value;//Получаем выбранный магазин
		request_object.group_id = document.getElementById("group_select").value;//Получаем группу пользователей
		request_object.standart_markups = document.getElementById("standart_markups_input").checked;//Применять стандартную наценку
		
		//Настройки формирования xml файла
		request_object.name_storages_ozon = document.getElementById("name_storages_ozon").value;//Название склада ozon
		request_object.max_exist = document.getElementById("max_exist").value;//Максимальное наличие 
		request_object.min_price = document.getElementById("min_price").value;//Минимальная цена 
		
		
		
		//Дополнительная наценка
		// 0
		request_object.dop_price = document.getElementById("dop_price").value;
		// 1
		request_object.oz_calc_1 = document.getElementById("oz_calc_1").value;
		// 2
		request_object.oz_calc_2 = document.getElementById("oz_calc_2").value;
		// 3
		request_object.oz_calc_3 = document.getElementById("oz_calc_3").value;
		// 4
		request_object.oz_calc_4_1 = document.getElementById("oz_calc_4_1").value;
		request_object.oz_calc_4_2 = document.getElementById("oz_calc_4_2").value;
		request_object.oz_calc_4_3 = document.getElementById("oz_calc_4_3").value;
		// 5
		request_object.oz_calc_5_1 = document.getElementById("oz_calc_5_1").value;
		request_object.oz_calc_5_2 = document.getElementById("oz_calc_5_2").value;
		// 6
		request_object.oz_calc_6 = document.getElementById("oz_calc_6").checked;
		// 7
		request_object.oz_calc_7 = document.getElementById("oz_calc_7").checked;
		
	
	
		//Получаем выбранные склады - Прайс-листов
		request_object.arr_storages = getCheckedElements();
	
		//Получаем выбранные категории товаров
		request_object.arr_category = catalogue_tree.getChecked();
		
		//Получаем выбранные склады - Каталога
		request_object.arr_storages_catalog = getCheckedElements_catalog();
		
		//Сохранение настроек
		request_object.save_flag = document.getElementById("save_flag").value;
	
	return request_object;
}
	
//Обработка нажатия кнопки "Сформировать прайс лист"
function create_prices()
{
	//Настройки
	let request_object = create_object_settings();
	request_object.action = "create_xml";
	
	if(request_object.arr_storages.length == 0 && request_object.arr_storages_catalog == 0)
	{
		alert("Необходимо выбрать хотя бы один склад");
		return;
	}
	
	/*
	console.log('request_object :');
	console.log(request_object);
	alert("Ведутся тех. работы. Функция отключена.");
	return;
	*/
	
	// -----------------------------------------------------------
	// Отправляем запрос на формирование прайсов. 
	// Отображаем индикатор загрузки
	document.getElementById('create_prices_status').innerHTML = '<div class="panel-body text-left"><img src="/content/files/images/ajax-loader-transparent.gif"/></div>';
	
	// Отправляем запрос
	jQuery.ajax({
		type: "POST",
		async: true,
		url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/upload_xml/ajax_operations.php",
		dataType: "json",//Тип возвращаемого значения
		data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
		success: function(answer)
		{
			console.log(answer);
			
			if(answer.status == true)
			{
				//Получаем группу пользователей
				let group_id = document.getElementById("group_select").value;
			   document.getElementById('create_prices_status').innerHTML = 'XML файл сформирован и доступен по ссылке:<br/>'+answer.filename+'';
			}
			else
			{
				alert("Ошибка формирования файла");
				document.getElementById('create_prices_status').innerHTML = '';
			}
		}
	});
}
</script>


















<script>
<?php
echo $for_js;//Выводим массив с чекбоксами для элементов - Склады прайс-листов
echo $for_js_catalog;//Выводим массив с чекбоксами для элементов - Склады каталога
?>
// ФУНКЦИИ ПО РАБОТЕ С СПИСКОМ СКЛАДОВ - Прайс-листы :

		//Обработка переключения Выделить все/Снять все
		function on_check_uncheck_all()
		{
			var state = document.getElementById("check_uncheck_all").checked;
			
			for(var i=0; i<elements_array.length;i++)
			{
				document.getElementById(elements_array[i]).checked = state;
			}
		}//~function on_check_uncheck_all()



		//Обработка переключения одного чекбокса
		function on_one_check_changed(id)
		{
			//Если хотя бы один чекбокс снят - снимаем общий чекбокс
			for(var i=0; i<elements_array.length;i++)
			{
				if(document.getElementById(elements_array[i]).checked == false)
				{
					document.getElementById("check_uncheck_all").checked = false;
					break;
				}
			}
		}//~function on_one_check_changed(id)



		//Получение массива id отмеченых элементов
		function getCheckedElements()
		{
			var checked_ids = new Array();
			//По массиву чекбоксов
			for(var i=0; i<elements_array.length;i++)
			{
				if(document.getElementById(elements_array[i]).checked == true)
				{
					checked_ids.push(elements_id_array[i]);
				}
			}
			
			return checked_ids;
		}


// ФУНКЦИИ ПО РАБОТЕ С СПИСКОМ СКЛАДОВ - Каталог :


		//Обработка переключения Выделить все/Снять все
		function on_check_uncheck_all_catalog()
		{
			var state = document.getElementById("check_uncheck_all_catalog").checked;
			
			for(var i=0; i<elements_array_catalog.length;i++)
			{
				document.getElementById(elements_array_catalog[i]).checked = state;
			}
		}



		//Обработка переключения одного чекбокса
		function on_one_check_changed_catalog(id)
		{
			//Если хотя бы один чекбокс снят - снимаем общий чекбокс
			for(var i=0; i<elements_array_catalog.length;i++)
			{
				if(document.getElementById(elements_array_catalog[i]).checked == false)
				{
					document.getElementById("check_uncheck_all_catalog").checked = false;
					break;
				}
			}
		}



		//Получение массива id отмеченых элементов
		function getCheckedElements_catalog()
		{
			var checked_ids = new Array();
			//По массиву чекбоксов
			for(var i=0; i<elements_array_catalog.length;i++)
			{
				if(document.getElementById(elements_array_catalog[i]).checked == true)
				{
					checked_ids.push(elements_id_array_catalog[i]);
				}
			}
			
			return checked_ids;
		}


/*ДЕРЕВО КАТАЛОГА ТОВАРОВ*/
	//Для редактируемости дерева
	webix.protoUI({
		name:"edittree"
	}, webix.EditAbility, webix.ui.tree);
	//Формирование дерева
	catalogue_tree = new webix.ui({
		editable:false,//не редактируемое
		container:"container_A",//id блока div для дерева
		view:"tree",
		select:false,//можно выделять элементы
		drag:false,//можно переносить
		//Шаблон элемента дерева
		template:function(obj, common)//Шаблон узла дерева
			{
				var folder = common.folder(obj, common);
				var value_text = "<span>" + obj.value + "</span>";//Вывод текста
				var checkbox = common.checkbox(obj, common);
				return common.icon(obj, common) + checkbox + folder + value_text;
			},//~template
	});
	webix.event(window, "resize", function(){ catalogue_tree.adjust(); });

	var saved_catalogue = <?php echo $catalogue_tree_dump_JSON;?>;
	catalogue_tree.parse(saved_catalogue);
	catalogue_tree.openAll();
/*~ДЕРЕВО*/

<?php
//Выставляем сохраненые настройки категорий каталога наличия
if(!empty($settings['arr_category']))
{
	foreach($settings['arr_category'] as $item){
		?>
		if(catalogue_tree.exists(<?php echo $item; ?>)){
			catalogue_tree.checkItem(<?php echo $item; ?>);
		}
		<?php
	}
}
else
{
	?>
	//catalogue_tree.checkAll();
	<?php
}
?>
</script>



<?php
//Выставляем сохраненые настройки складов прайс-листов
if(isset($settings['arr_storages']))
{
	echo '<script>';
	echo 'document.getElementById("check_uncheck_all").checked = false;';
	echo 'on_check_uncheck_all();';
	foreach($settings['arr_storages'] as $storage_id){
		echo 'document.getElementById("checked_'.$storage_id.'").checked = true;';
	}
	echo '</script>';
}

//Выставляем сохраненые настройки складов каталога
if(isset($settings['arr_storages_catalog']))
{
	echo '<script>';
	echo 'document.getElementById("check_uncheck_all_catalog").checked = false;';
	echo 'on_check_uncheck_all_catalog();';
	foreach($settings['arr_storages_catalog'] as $storage_id){
		echo 'document.getElementById("checked_'.$storage_id.'_catalog").checked = true;';
	}
	echo '</script>';
}
?>