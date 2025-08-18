<?php
/**
*	Страничный скрипт для создания прайс-листов для zzap
*/
defined('_ASTEXE_') or die('No access');

//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getAdminSession();
?>



<?php

// Шаблоны сохраненных настроек
$templates = null;// Массив сохраненных шаблонов настроек
$settings = null;// Текущий активный шаблон настроек
$file_path = $_SERVER["DOCUMENT_ROOT"]."/".$DP_Config->backend_dir.'/content/marketplaces/zzap/.ht_templates_settings.json';
if( file_exists($file_path) ){
	$json = file_get_contents($file_path);
	$templates = json_decode($json, true);
	if(is_array($templates)){
		foreach($templates as $item){
			if( (int) $item['active_template'] === 1 ){
				$settings = $item;// Текущий активный шаблон
			}
		}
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
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/marketplaces">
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
					<button onclick="start_template_all();" class="btn w-xs btn-warning">Обработать все шаблоны</button>
				</div>
				<div id="create_prices_status_0"></div>
			</div>
			
			<?php
				$arr_files = array();
				if( file_exists($_SERVER["DOCUMENT_ROOT"]."/content/files/Documents/zzap") )
				{
					$files = scandir($_SERVER["DOCUMENT_ROOT"]."/content/files/Documents/zzap");
					foreach($files as $file) {
						if($file == '.' || $file == '..')
						{
							continue;
						}
						$tmp = explode('.', $file);
						if($tmp[1] == 'csv')
						{
							$arr_files[] = $DP_Config->domain_path.'content/files/Documents/zzap/'.$file;
						}
					}
				}
				if(!empty($arr_files))
				{
					?>
					<div class="col-lg-7">
						<div><b>Список ранее сформированных файлов:</b></div>
						<table class="table">
						<?php
						foreach($arr_files as $file){
							$tmp = explode('_', $file);
							$tmp_template_alias = 't_'.$tmp[1].'_'.$tmp[2];
							$tmp_template_name = '';
							if(is_array($templates)){
								foreach($templates as $item){
									if($item['alias'] === $tmp_template_alias ){
										$tmp_template_name = $item['template_name'];
									}
								}
							}
							echo '<tr><td style="word-break: break-word;">'.$file.'</td><td>'.$tmp_template_name.'</td><td>'.date("d.m.Y H:i:s",filemtime($_SERVER["DOCUMENT_ROOT"] . str_replace($DP_Config->domain_path,"/",$file))).'</td><td><a href="'.$file.'" download class="btn btn-ar btn-success">Скачать</a></td></tr>';
						}
						?>
						</table>
					</div>
					<?php
				}
			?>
			
		</div>
	</div>
</div>









<div class="col-lg-12">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Шаблоны выгрузки
		</div>
		<div class="panel-body">
			
			<div class="col-lg-6">
			<?php
			if( !empty($templates) ){
				?>
				<label>Выбрать шаблон настроек</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Выбранный шаблон настроек будет применен для выгрузки данных, если изменить настройки после выбора шаблона, выгрузка их учтет в качестве приоритетных.');"><i class="fa fa-info"></i></button>
				<div class="input-group">
					<select id="templates_select" class="form-control" onChange="change_templates_select();">
						<option value="-1">Нет</option>
						<?php
						foreach($templates as $item){
							if($item['active_template'] == 1){
								echo '<option selected value="'.$item['alias'].'">'.$item['template_name'].'</option>';// Текущий активный шаблон
							}else{
								echo '<option value="'.$item['alias'].'">'.$item['template_name'].'</option>';// Просто шаблон
							}
						}
						?>
					</select>
					<span class="input-group-btn">
						<a class="btn btn-ar btn-success" onclick="create_prices();">Сформировать файл</a>
					</span>
				</div>
				<div id="create_prices_status_1"></div>
				<?php
				if(!empty($settings)){
				?>
				<br/>
				<br/>
				<a class="btn btn-ar btn-danger" onclick="del_template('<?php echo $settings['alias']; ?>');">Удалить шаблон</a>
				<a class="btn btn-ar btn-warning" onclick="save_template('<?php echo $settings['alias']; ?>');">Сохранить изменения</a>
				<?php
				}
			}else{
				echo 'Нет ранее созданных шаблонов';
			}
			?>
			</div>
			
			<div class="col-lg-6">
				
				<label>Создать новый шаблон</label>
				<div class="input-group">
					<input value="" type="text" class="form-control" placeholder="Наименование шаблона" id="new_template" />
					<span class="input-group-btn">
						<a class="btn btn-ar btn-info" onclick="create_template();">Создать</a>
					</span>
				</div>
			</div>
			
		</div>
	</div>
</div>









<div class="col-lg-6">
	
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Настройки формирования файла
		</div>
		<div class="panel-body">
			
			<div class="col-lg-6">
				<label>Кодировка файла</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Формат кодировки выгружаемого файла. Кодировка UTF-8 чаще используется в файлах, которые загружаются на сторонние площадки либо в какие-то программы. Но при просмотре такого файла в excel вы увидите некорректно отображаемые кириллические символы. То есть, наименование товара может отображаться некорректно, его нельзя будет прочитать. Но это не является ошибкой. В самом файле наименование будет записано правильно, проблема в самом excel, который не может распознать кириллические символы в этой кодировке. Поэтому если вы формируете файл для загрузки на стороннею площадку лучше выбирать кодировку UTF-8 а если вы собираетесь просматривать данные из файла в excel тогда лучше выбрать кодировку Windows-1251 (ANSI).');"><i class="fa fa-info"></i></button>
				<select id="encoding_file" class="form-control">
					<option value="utf-8">UTF-8</option>
					<option value="cp1251">Windows-1251 (ANSI)</option>
				</select>
				<?php
				if(isset($settings['encoding_file'])){
				?>
				<script>
					document.getElementById("encoding_file").value = "<?php echo $settings['encoding_file']; ?>";
				</script>
				<?php
				}
				?>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-12">
				<label>Стоп-слова</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('В данном поле можно перечислить несколько слов или словосочетаний через запятую. Подстрока в наименовании товара при наличии которой товар будет пропущен при формировании выгрузки. Учитывается именно подстрока, а не целое слово, при написании запрещены кавычки и спец. символы, регистр не важен. Например, если вы укажите такие стоп-слова: maz, gaz. Тогда товары со словами: mazda или gazlift будут пропущены так как указанная вами подстрока присутствует в общей строке наименования, учитывайте этот момент при составлении списка стоп-слов. Наличие пробела в стоп-слове допускается, в отличии от запятой, так как символ запятая используется для разделения самих стоп-слов.');"><i class="fa fa-info"></i></button>
				<input id="stop_str" name="stop_str" class="form-control" value="<?php echo (isset($settings['stop_str'])) ? $settings['stop_str'] : ''; ?>"/>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-12">
				<label>Стоп-бренды</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('В данном поле можно перечислить несколько производителей через запятую. Наименование производителя, товары которого не будут попадать в формируемый файл. Например: kamaz, kia. При написании запрещены кавычки и спец. символы, регистр не важен.');"><i class="fa fa-info"></i></button>
				<input id="stop_brend" name="stop_brend" class="form-control" value="<?php echo (isset($settings['stop_brend'])) ? $settings['stop_brend'] : ''; ?>"/>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-6">
				<label>Минимальное наличие, шт.</label>
				<input id="min_exist" name="min_exist" type="number" class="form-control" value="<?php echo (isset($settings['min_exist']) && $settings['min_exist'] > 0) ? (int) $settings['min_exist'] : ''; ?>"/>
			</div>
			
			<div class="col-lg-6">
				<label>Максимальное наличие, шт.</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Ограничение максимального наличия для выгружаемых данных. Если у товара наличие больше указанного в этом параметре он будет выгружен в файл но с наличием указанным в этом параметре.');"><i class="fa fa-info"></i></button>
				<input id="max_exist" name="max_exist" type="number" class="form-control" value="<?php echo (isset($settings['max_exist']) && $settings['max_exist'] > 0) ? (int) $settings['max_exist'] : ''; ?>"/>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-6">
				<label>Минимальная цена</label>
				<input id="min_price" name="min_price" type="number" class="form-control" value="<?php echo (isset($settings['min_price']) && (int) $settings['min_price'] > 0) ? (int) $settings['min_price'] : ''; ?>"/>
			</div>
			
			<div class="col-lg-6">
				<label>Максимальная цена</label>
				<input id="max_price" name="max_price" type="number" class="form-control" value="<?php echo (isset($settings['max_price']) && (int) $settings['max_price'] > 0) ? (int) $settings['max_price'] : ''; ?>"/>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-6">
				<label>Выгрузка категорий</label>
				<select id="no_published_category_upload_flag" class="form-control">
					<option value="1">Выгружать все выбранные категории</option>
					<option selected value="0">Только опубликованные категории</option>
				</select>
				<?php
				if(isset($settings['no_published_category_upload_flag'])){
				?>
				<script>
					document.getElementById("no_published_category_upload_flag").value = "<?php echo $settings['no_published_category_upload_flag']; ?>";
				</script>
				<?php
				}
				?>
			</div>
			
			<div class="col-lg-6">
				<label>Выгрузка товаров</label>
				<select id="no_published_product_upload_flag" class="form-control">
					<option value="1">Выгружать все товары</option>
					<option selected value="0">Только опубликованные товары</option>
				</select>
				<?php
				if(isset($settings['no_published_product_upload_flag'])){
				?>
				<script>
					document.getElementById("no_published_product_upload_flag").value = "<?php echo $settings['no_published_product_upload_flag']; ?>";
				</script>
				<?php
				}
				?>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-6">
				<label>Состояние товаров</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Данный показатель выгружается в формируемый файл в отдельную колонку под названием used и в зависимости от состояния имеет следующие значения: новые товары помечаются значением 0 а б.у. товары помечаются значением 1 в колонке used. ');"><i class="fa fa-info"></i></button>
				<select id="bu_product_upload_flag" class="form-control">
					<option value="0">Новые товары</option>
					<option value="1">Б/У товары</option>
					<option value="2">Разные</option>
				</select>
				<?php
				if(isset($settings['bu_product_upload_flag'])){
				?>
				<script>
					document.getElementById("bu_product_upload_flag").value = "<?php echo $settings['bu_product_upload_flag']; ?>";
				</script>
				<?php
				}
				?>
			</div>
			
			<div class="col-lg-6">
				<label>Наименование Б/У свойства</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Используется только при одновременной выгрузке новых и Б/У товаров для стандартного каталога наличия. Укажите наименование свойства как оно указано в каталоге, для определения Б/У товара. Значение свойства должно быть 1 / 0 или Да / Нет');"><i class="fa fa-info"></i></button>
				<input id="bu_product_property_name" name="bu_product_property_name" type="text" class="form-control" value="<?php echo (isset($settings['bu_product_property_name'])) ? trim($settings['bu_product_property_name']) : ''; ?>"/>
			</div>
			
			<div class="hr-line-dashed col-lg-12"></div>
			
			<div class="col-lg-6">
				<label>Выгружать картинки</label>
				<select id="img_product_upload_flag" class="form-control">
					<option value="0">Нет</option>
					<option value="1">Да</option>
				</select>
				<?php
				if(isset($settings['img_product_upload_flag'])){
				?>
				<script>
					document.getElementById("img_product_upload_flag").value = "<?php echo $settings['img_product_upload_flag']; ?>";
				</script>
				<?php
				}
				?>
			</div>
			
			<div class="col-lg-6">
				<label>Выгружать ссылку на карточку</label>
				<select id="url_product_upload_flag" class="form-control">
					<option value="0">Нет</option>
					<option value="1">Да</option>
				</select>
				<?php
				if(isset($settings['url_product_upload_flag'])){
				?>
				<script>
					document.getElementById("url_product_upload_flag").value = "<?php echo $settings['url_product_upload_flag']; ?>";
				</script>
				<?php
				}
				?>
			</div>
			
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
			
			<div class="col-lg-6">
				<label>Дополнительный % от стоимости</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Дополнительный % от стоимости товара прибавляемый к цене, после применения стандартной наценки.');"><i class="fa fa-info"></i></button>
				<input id="dop_procent" name="dop_procent" class="form-control" type="number" value="<?php echo (isset($settings['dop_procent']) && (float) $settings['dop_procent'] > 0) ? (float) $settings['dop_procent'] : ''; ?>"/>
			</div>
			
			<div class="col-lg-6">
				<label>Дополнительная стоимость, руб.</label>
				<button class="btn btn-xs btn-info btn-circle" type="button" onclick="show_hint('Дополнительная стоимость прибавляемая к цене, после применения стандартной и дополнительной наценки в процентах.');"><i class="fa fa-info"></i></button>
				<input id="dop_price" name="dop_price" class="form-control" type="number" value="<?php echo (isset($settings['dop_price']) && (float) $settings['dop_procent'] > 0) ? (float) $settings['dop_price'] : ''; ?>"/>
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
	
</div>
























<script>
// Формируем объект настроек
function create_object_settings(settings_object)
{
	let request_object = new Object;
		
		// Когда просто сохраняем изменения шаблона не нужно создавать объект, будем изменять уже созданный ранее
		if(settings_object)
		{
			request_object = settings_object;
		}
	
		//Стандартная наценка
		request_object.office_id = document.getElementById("office_select").value;//Получаем выбранный магазин
		request_object.group_id = document.getElementById("group_select").value;//Получаем группу пользователей
		request_object.standart_markups = document.getElementById("standart_markups_input").checked;//Применять стандартную наценку
		
		//Настройки формирования файла
		request_object.encoding_file = document.getElementById("encoding_file").value;
		
		request_object.stop_str = document.getElementById("stop_str").value;
		request_object.stop_brend = document.getElementById("stop_brend").value;
		
		request_object.max_exist = document.getElementById("max_exist").value;//Максимальное наличие 
		request_object.min_exist = document.getElementById("min_exist").value;//Минимальное наличие 
		
		request_object.max_price = document.getElementById("max_price").value;//Максимальная цена 
		request_object.min_price = document.getElementById("min_price").value;//Минимальная цена 
		
		request_object.no_published_category_upload_flag = document.getElementById("no_published_category_upload_flag").value;//Опубликованные категории
		request_object.no_published_product_upload_flag = document.getElementById("no_published_product_upload_flag").value;//Опубликованные товары
		
		request_object.bu_product_upload_flag = document.getElementById("bu_product_upload_flag").value;//Б/У товары
		request_object.bu_product_property_name = document.getElementById("bu_product_property_name").value;//Б/У свойство товара
		
		request_object.img_product_upload_flag = document.getElementById("img_product_upload_flag").value;//Картинки
		request_object.url_product_upload_flag = document.getElementById("url_product_upload_flag").value;//URL карточки товара
		
		//Дополнительная наценка
		// %
		request_object.dop_procent = document.getElementById("dop_procent").value;
		// р
		request_object.dop_price = document.getElementById("dop_price").value;
		
		//Получаем выбранные склады - Прайс-листов
		request_object.arr_storages = getCheckedElements();
	
		//Получаем выбранные категории товаров
		request_object.arr_category = catalogue_tree.getChecked();
		
		//Получаем выбранные склады - Каталога
		request_object.arr_storages_catalog = getCheckedElements_catalog();
		
	return request_object;
}
	
//Обработка нажатия кнопки "Сформировать файл"
function create_prices()
{
	//Настройки
	let request_object = JSON.parse('<?php echo json_encode($settings); ?>');
	request_object = create_object_settings(request_object);
	request_object.action = "create_file";
	
	if(request_object.arr_storages.length == 0 && request_object.arr_storages_catalog == 0)
	{
		alert("Необходимо выбрать хотя бы один склад");
		return;
	}
	
	// Отображаем индикатор загрузки
	document.getElementById('create_prices_status_1').innerHTML = '<div class="text-left"><img src="/content/files/images/ajax-loader-transparent.gif"/></div>';
	
	// Отправляем запрос
	jQuery.ajax({
		type: "POST",
		async: true,
		url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/zzap/ajax_operations.php",
		dataType: "json",//Тип возвращаемого значения
		data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
		success: function(answer)
		{
			if(answer.status == true)
			{
			   document.getElementById('create_prices_status_1').innerHTML = '<br/><br/>Файл сформирован и доступен по ссылке:<br/>'+answer.filename+'';
			}
			else
			{
				document.getElementById('create_prices_status_1').innerHTML = '<br/><br/>Error: '+answer.message;
			}
		},
		error: function (e, ajaxOptions, thrownError){
			document.getElementById('create_prices_status_1').innerHTML = '<br/><br/>Error: '+e.status+'';
			console.log('Error: '+ e.status +' - '+ thrownError);
		}
	});
}

//Обработка нажатия кнопки "Создать новый шаблон"
function create_template()
{
	//Настройки
	let request_object = create_object_settings();
	request_object.action = "create_template";
	request_object.template_name = document.getElementById('new_template').value;
	
	if(request_object.template_name == '')
	{
		alert("Необходимо указать наименование нового шаблона.");
		return;
	}
	if(request_object.arr_storages.length == 0 && request_object.arr_storages_catalog == 0)
	{
		alert("Необходимо выбрать хотя бы один склад");
		return;
	}
	
	// Отправляем запрос
	jQuery.ajax({
		type: "POST",
		async: true,
		url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/zzap/ajax_operations.php",
		dataType: "json",//Тип возвращаемого значения
		data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
		success: function(answer)
		{
			if(answer.status == true)
			{
				location.reload();//Перезагружаем страницу
			}
			else
			{
				alert(answer.message);
			}
		},
		error: function (e, ajaxOptions, thrownError){
			alert('Error');
			console.log('Error: '+ e.status +' - '+ thrownError);
		}
	});
}

//Обработка нажатия кнопки "Сохранить текущий шаблон"
function save_template()
{
	//Настройки
	let request_object = JSON.parse('<?php echo json_encode($settings); ?>');
	request_object = create_object_settings(request_object);
	request_object.action = "save_template";
	
	if(request_object.arr_storages.length == 0 && request_object.arr_storages_catalog == 0)
	{
		alert("Необходимо выбрать хотя бы один склад");
		return;
	}

	// Отправляем запрос
	jQuery.ajax({
		type: "POST",
		async: true,
		url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/zzap/ajax_operations.php",
		dataType: "json",//Тип возвращаемого значения
		data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
		success: function(answer)
		{
			if(answer.status == true)
			{
				location.reload();//Перезагружаем страницу
			}
			else
			{
				alert(answer.message);
			}
		},
		error: function (e, ajaxOptions, thrownError){
			alert('Error');
			console.log('Error: '+ e.status +' - '+ thrownError);
		}
	});
}

//Обработка выбора шаблона из списка
function change_templates_select()
{
	//Настройки
	let request_object = new Object;
	request_object.action = "change_template";
	request_object.alias = document.getElementById("templates_select").value;
	
	// Отправляем запрос
	jQuery.ajax({
		type: "POST",
		async: true,
		url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/zzap/ajax_operations.php",
		dataType: "json",//Тип возвращаемого значения
		data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
		success: function(answer)
		{
			if(answer.status == true)
			{
				location.reload();//Перезагружаем страницу
			}
			else
			{
				alert(answer.message);
			}
		},
		error: function (e, ajaxOptions, thrownError){
			alert('Error');
			console.log('Error: '+ e.status +' - '+ thrownError);
		}
	});
}

//Удалить выбранный шаблон из списка
function del_template(alias)
{
	if(alias != document.getElementById("templates_select").value){
		alert('Error');
		return false;
	}
	
	if( !confirm("Выбранный шаблон будет удален. Продолжить?") )
	{
		return;
	}
	
	//Настройки
	let request_object = new Object;
	request_object.action = "delete_template";
	request_object.alias = alias;
	
	// Отправляем запрос
	jQuery.ajax({
		type: "POST",
		async: true,
		url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/zzap/ajax_operations.php",
		dataType: "json",//Тип возвращаемого значения
		data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
		success: function(answer)
		{
			if(answer.status == true)
			{
				location.reload();//Перезагружаем страницу
			}
			else
			{
				alert(answer.message);
			}
		},
		error: function (e, ajaxOptions, thrownError){
			alert('Error');
			console.log('Error: '+ e.status +' - '+ thrownError);
		}
	});
}

//Запустить процесс обработки всех созданных шаблонов сразу
function start_template_all()
{
	if( !confirm("Будет запущен процесс обработки всех созданных шаблонов. Продолжить?") )
	{
		return;
	}
	
	//Шаблоны
	let templates = JSON.parse('<?php echo json_encode($templates); ?>');
	let processing_text = '';
	
	// Отображаем индикатор загрузки
	document.getElementById('create_prices_status_0').innerHTML = '<div class="text-left"><img src="/content/files/images/ajax-loader-transparent.gif"/></div>';
	
	for(i=0; i<templates.length; i++)
	{
		processing_text = processing_text + '<br/><br/>Обработка шаблона: <b>'+templates[i]['template_name']+'</b>';
		document.getElementById('create_prices_status_0').innerHTML = document.getElementById('create_prices_status_0').innerHTML + processing_text;
		
		//Настройки
		let request_object = templates[i];
		request_object.action = "create_file";
		
		if(request_object.arr_storages.length == 0 && request_object.arr_storages_catalog == 0)
		{
			alert("Необходимо выбрать хотя бы один склад");
			return;
		}

		// Отправляем запрос
		jQuery.ajax({
			type: "POST",
			async: false,
			url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/zzap/ajax_operations.php",
			dataType: "json",//Тип возвращаемого значения
			data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
			success: function(answer)
			{
				if(answer.status == true)
				{
					processing_text = processing_text + '<br/>Файл сформирован и доступен по ссылке:<br/>'+answer.filename+'';
				}
				else
				{
					processing_text = processing_text + '<br/>Error: '+answer.message+'';
				}
			},
			error: function (e, ajaxOptions, thrownError){
				console.log('Error: '+ e.status +' - '+ thrownError);
				processing_text = processing_text + '<br/>Error: '+e.status+'';
			}
		});
		
		document.getElementById('create_prices_status_0').innerHTML = '<div class="text-left"><img src="/content/files/images/ajax-loader-transparent.gif"/></div>' + processing_text;
	}
	
	document.getElementById('create_prices_status_0').innerHTML = processing_text;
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