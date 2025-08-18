<?php
/**
 * Скрипт для тестирования таблицы кроссов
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
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir; ?>/shop/crosses">
				<div class="panel_a_img" style="background-color:#b9babb;width:96px;height:96px;display:table-cell;vertical-align:middle;"><i class="fas fa-chevron-left" style="color:#FFF;font-size:45px"></i></div>
				<div class="panel_a_caption">Назад</div>
			</a>
			<a class="panel_a" href="/<?php echo $DP_Config->backend_dir?>">
				<div class="panel_a_img" style="background: url('/<?php echo $DP_Config->backend_dir; ?>/templates/<?php echo $DP_Template->name; ?>/images/power_off.png') 0 0 no-repeat;"></div>
				<div class="panel_a_caption">Выход</div>
			</a>
		</div>
	</div>
</div>



<div class="col-lg-12">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Параметры запроса
		</div>
		<div class="panel-body">
			<div class="col-lg-3">
				<label>Артикул:</label>
				<input class="form-control" type="text" id="article" name="article" value="" />
				<div>
					<input style="width: 20px; display:inline-block;" class="form-control" type="checkbox" id="local_table">
					<label for="local_table" style="position: relative; top: -12px; cursor:pointer;">Искать только в локальной таблице</label>
				</div>
			</div>
			<div class="col-lg-9">
				<div class="row">
					<div class="col-lg-4 form-group">
						<label>Производитель:</label>
						<input style="background: #fff;" class="form-control" type="text" id="manufacturer" name="manufacturer" value="" onclick="get_search_manufacturer();" />
					</div>
					<div class="col-lg-4">
						<a style="margin-top: 23px;" id="btn_crosses_add" onclick="show_table_crosses();" class="btn btn-ar btn-primary"><i class="fa fa-search"></i> Запрос</a>
					</div>
				</div>
				<div style="max-height: 300px; overflow: auto; border: 1px solid #e4e5e7; border-radius: 5px; display:none;" id="manufacturer_table"></div>
			</div>
		</div>
	</div>
</div>




<div class="col-lg-12">
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Кроссы
		</div>
		<div class="panel-body">
			<div style="max-height: 500px; overflow: auto;" id="div_table_crosses">Сделайте запрос</div>
		</div>
		<div style="display:none;" id="footer-cnt" class="panel-footer strong"></div>
	</div>
	
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Антикроссы
		</div>
		<div class="panel-body">
			<div style="max-height: 500px; overflow: auto;" id="div_table_anticrosses">Нет</div>
		</div>
	</div>
	
	<div class="hpanel">
		<div class="panel-heading hbuilt">
			Иерархия связей в локальной таблице
		</div>
		<div class="panel-body">
			<div>
				<div style="padding:0 0 10px 0;">
					<button style="margin-right:5px;" onclick="catalogue_tree.openAll();" class="btn btn-ar btn-danger">Развернуть</button>
					<button onclick="catalogue_tree.closeAll();" class="btn btn-ar btn-info">Свернуть</button>
				</div>
			</div>
			
			<div id="container_A" style="height:700px;"></div>
			
		</div>
	</div>
</div>



<?php
// Фильтрация проценки
$sql = "SELECT * FROM `shop_docpart_filter`;";
$query = $db_link->prepare($sql);
$query->execute();

$brends_filtr = array();
while($rov = $query->fetch())
{
	if(empty($brends_filtr[$rov['manufacturer']])){
		$brends_filtr[$rov['manufacturer']] = array();
	}
	
	if($rov['article'] === ''){
		$brends_filtr[$rov['manufacturer']]['-'] = array('list_storages'=>json_decode($rov['list_storages'], true));
	}
}
?>
<script>
// Список брендов для фильтрации таблицы брендов
var brends_filtr = JSON.parse('<?=json_encode($brends_filtr);?>');
</script>



<script>
var article = '';// Артикул запроса
var ProductsManufacturers = new Array();// Все производители для выбора
var SelectedManufacturer = null;// Выбранный производитель в данный момент

// ---------------------------------------------------------------------------------

// Запрет ввода в поле input - производитель будет выбираться из выпадающего списка
document.getElementById('manufacturer').readOnly = true;

// ---------------------------------------------------------------------------------

// Функция запроса списка производителей
function get_search_manufacturer()
{
	// Отображаем блок для выбора производителя из списка
	document.getElementById("manufacturer_table").style.display = 'block';
	
	// Если артикул был изменен
	if(article != document.getElementById('article').value)
	{
		// Артикул запроса
		article = document.getElementById('article').value;
		
		// Индикатор запроса списка производителей
		document.getElementById("manufacturer_table").innerHTML = '<div style="padding:20px 0px; text-align: center;"><img src="/content/files/images/ajax-loader-transparent.gif"/></div>';
		
		// Обнуляем массив производителей
		SelectedManufacturer = null;
		ProductsManufacturers = new Array();
		
	}else{
		// Артикул запроса не изменился, если список брендов существует, просто отображаем его, не делая новый запрос
		if(SelectedManufacturer != null){
			return;
		}
	}
	
	// Делаем запрос с задержкой что бы успел отобразиться индикатор
	setTimeout("get_search_manufacturer_request()", 500);
}

function get_search_manufacturer_request()
{
	// Запрос списка производителей
	if(article.length >= 2)
	{
		// 1. Запрос к API и Ucats :
		
			// Флаг - поиск только по локальной таблице кроссов
			if(document.getElementById("local_table").checked == false)
			{
				// Список API складов для запроса производителей
				var request_storages = new Array();
				
				<?php
				// Для запроса списка производителей от API складов
				if(isset($DP_Config->storages_of_crosses) && $DP_Config->storages_of_crosses != '')
				{
					//Формирум объект описания точек выдачи и складов
					require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");//Получили $customer_offices
					
					$office_storage_bunches = array();
					
					// Склады с которых запрашиваются кроссы
					$storages_of_crosses = $DP_Config->storages_of_crosses;
					if(!empty($storages_of_crosses)){
						$storages_of_crosses = explode(',', $storages_of_crosses);
						if(is_array($storages_of_crosses)){
							foreach($storages_of_crosses as $my_storage){
								$my_storage = trim($my_storage);
								
								array_push($office_storage_bunches, array("office_id"=>(int)$customer_offices[0], "storage_id"=>(int)$my_storage, "sent" => 0, "protocol_version"=>2, "manufacturers_sent" => 0, "treelax_catalogue" => false));
							}
						}
					}
					
					if(!empty($office_storage_bunches)){
						?>
						request_storages = JSON.parse('<?php echo json_encode($office_storage_bunches); ?>');
						<?php
					}
				}
				?>
				
				// Добавляем в список складов - сервер Ucats
				var server = new Object;
					server.protocol_version = 'server';
					request_storages.push(server);
				
				// Если есть данные для запроса
				if(request_storages.length > 0)
				{
					var request_object = new Object;
						request_object.action = 'get_manufacturers';
						request_object.article = article;
						request_object.storages = request_storages;
						
						console.log('Запрос списка производителей API:');
						console.log('request_object:');
						console.log(request_object);
						
						jQuery.ajax({
							type: "POST",
							async: false, //Запрос асинхронный
							url: "/content/shop/docpart/ajax_asynchron.php",
							dataType: "json",//Тип возвращаемого значения
							data: "request_object="+encodeURIComponent(JSON.stringify(request_object)),
							success: function(answer)
							{
								console.log('Результат:');
								console.log(answer);
								
								if(answer.result == 1)//Запрос выполнен успешно
								{
									if(answer.data.length > 0){
										for(var i = 0; i < answer.data.length; i++){
											if(answer.data[i] != null){
												addManufacturersToList(answer.data[i].ProductsManufacturers);//Добавляем результат в общий объект
											}
										}
									}
								}
							},
							error: function (e, ajaxOptions, thrownError){
								console.log('Ошибка: '+ e.status +' - '+ thrownError);
							}
						});
				}
			}
		
		// 2. Запрос к локальной таблице :
		
			//Объект для запроса
			var request_object = new Object;
				request_object.action = 'get_search_manufacturer';
				request_object.article = encodeURIComponent(article);
				
				console.log('Запрос списка производителей из локальной таблице:');
				console.log('request_object:');
				console.log(request_object);
				
				jQuery.ajax({
					type: "POST",
					async: false,
					url: "/<?php echo $DP_Config->backend_dir; ?>/content/shop/crosses/ajax_operations.php",
					dataType: "json",//Тип возвращаемого значения
					data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
					success: function(answer)
					{
						console.log('Результат:');
						console.log(answer);
						
						if(answer.status == true)
						{
							if(answer.list_manufacturer){
								let list_manufacturer = JSON.parse(answer.list_manufacturer);
								if(list_manufacturer){
									let products_manufacturers_tmp = new Array();
									for(var i=0; list_manufacturer.length > i; i++){
										let manufacturer_tmp = new Object;
											manufacturer_tmp.manufacturer = list_manufacturer[i];
											manufacturer_tmp.manufacturer_show = list_manufacturer[i];
										products_manufacturers_tmp.push(manufacturer_tmp);
									}
									addManufacturersToList(products_manufacturers_tmp);//Добавляем результат в общий объект
								}
							}
						}
					}
				});
		
		// 3. Переотображаем таблицу производителей :
		
			manufacturersReview();
		
	}else{
		document.getElementById('manufacturer_table').innerHTML = '<div style="padding:20px;">Укажите артикул</div>';
	}
}

// ---------------------------------------------------------------------------------

// Функция добавления производителей полученных из запроса в общий список
function addManufacturersToList(products_manufacturers)
{
	for(var i=0; i < products_manufacturers.length; i++)
	{
		if(products_manufacturers[i]['manufacturer'] != null){
			
			// Проверка - фильтр брендов
			if(brends_filtr[products_manufacturers[i]['manufacturer_show']] !== undefined){
				var brends_filtr_this = brends_filtr[products_manufacturers[i]['manufacturer_show']];
				
				if(brends_filtr_this['-'] !== undefined){
					// Значит стоит ограничение на бренд без учета артикула
					var this_list_storages = brends_filtr_this['-']['list_storages'];
					// Проверяем бренд с учетом артикула
					if(this_list_storages === null || this_list_storages.indexOf(products_manufacturers[i]['storage_id']*1) !== -1 || products_manufacturers[i]['storage_id'] == 0){
						continue;
					}
				}
				
				if(brends_filtr_this[article] !== undefined){
					// Значит стоит ограничение на бренд и артикул
					var this_list_storages = brends_filtr_this[article]['list_storages'];
					// Проверяем бренд с учетом артикула
					if(this_list_storages === null || this_list_storages.indexOf(products_manufacturers[i]['storage_id']*1) !== -1 || products_manufacturers[i]['storage_id'] == 0){
						continue;
					}
				}
			}
			
			if(brends_filtr[article] !== undefined){
				continue;
			}
			
			// Добавляем в список
			ProductsManufacturers.push(products_manufacturers[i]);
		}
	}
	
	console.log('Список полученных производителей:');
	console.log(ProductsManufacturers);
}

// ---------------------------------------------------------------------------------

// Функция сортировки списка Производителей
function sortFunctionProductsManufacturers(a, b)
{
	if(a.manufacturer_show < b.manufacturer_show)return -1
	if(a.manufacturer_show > b.manufacturer_show)return 1
	return 0
}

// ---------------------------------------------------------------------------------

// Функция переотображения таблицы производителей
function manufacturersReview()
{
	if(ProductsManufacturers.length == 0)
	{
		document.getElementById('manufacturer_table').innerHTML = '<div style="padding:20px;">Производители не найдены</div>';
		return;
	}
	
	ProductsManufacturers.sort(sortFunctionProductsManufacturers);// Сортировка
	
	ProductsManufacturers_Shown = new Object();//Сбрасываем массив отображенных
	ProductsManufacturers_Shown_Count = 0;//Количество показанных производителей
	var not_name_text = 'Наименование не указано поставщиком';
	
	var html = "<div class=\"table-responsive\"><table cellpadding=\"1\" cellspacing=\"1\" class=\"table table-condensed table-striped\">";
	html += "<thead><tr> <th>Бренд</th> <th>Наименование</th> <th></th> </tr></thead><tbody>";
	
	for(var i=0; i < ProductsManufacturers.length; i++)
	{
		//Если это первый такой производитель - создаем для него массив всех объектов
		if( ProductsManufacturers_Shown[ProductsManufacturers[i].manufacturer_show] == undefined )
		{
			ProductsManufacturers_Shown[ProductsManufacturers[i].manufacturer_show] = new Array();
			
			// Если у первого элемента не было указано наименование, возьмем его из последующих
			if(ProductsManufacturers[i].name == null || ProductsManufacturers[i].name == '' || ProductsManufacturers[i].name == false || ProductsManufacturers[i].name == not_name_text || ProductsManufacturers[i].name == 'Деталь')
			{
				for(var j=0; j < ProductsManufacturers.length; j++)
				{
					if(ProductsManufacturers[i].manufacturer_show === ProductsManufacturers[j].manufacturer_show){
						if(ProductsManufacturers[j].name !== null && ProductsManufacturers[j].name !== '' && ProductsManufacturers[j].name !== false && ProductsManufacturers[j].name !== not_name_text && ProductsManufacturers[j].name !== 'Деталь')
						{
							ProductsManufacturers[i].name = ProductsManufacturers[j].name;
							break;
						}
					}
				}
			}
		}
		
		//Добавляем объект (будет потом использоваться при запросах поставщикам)
		//ProductsManufacturers_Shown[ProductsManufacturers[i].manufacturer_show][ProductsManufacturers[i].storage_id] = ProductsManufacturers[i];
		ProductsManufacturers_Shown[ProductsManufacturers[i].manufacturer_show].push(ProductsManufacturers[i]);
		//Если такой уже один отобразили - пропускаем
		if( ProductsManufacturers_Shown[ProductsManufacturers[i].manufacturer_show].length > 1 )
		{
			continue;
		}
		
		var a_tag = "<a href=\"javascript:void(0);\" onclick=\"onManufacturerSelected('"+ProductsManufacturers[i].manufacturer_show.replace(/'/g,"\\'")+"'); \" >";
		
		var button_tag = "<button onclick=\"onManufacturerSelected('"+ProductsManufacturers[i].manufacturer_show.replace(/'/g,"\\'")+"'); \" type=\"button\" class=\"btn btn-ar btn-primary\">";

		if(ProductsManufacturers[i].name == null || ProductsManufacturers[i].name == '' || ProductsManufacturers[i].name == false)
		{
			//ProductsManufacturers[i].name = not_name_text;
			ProductsManufacturers[i].name = '';
		}
		
		html += "<tr> <td>" + a_tag + ProductsManufacturers[i].manufacturer_show+"</a></td> <td>" + a_tag + ProductsManufacturers[i].name+"</a></td> <td class='text-right hidden-xs'>"+button_tag+"Выбрать</button></td> </tr>";
		ProductsManufacturers_Shown_Count ++;//Количество показанных производителей
	}

	html += "</tbody></table></div>";
	
	document.getElementById("manufacturer_table").innerHTML = html;
}

// ---------------------------------------------------------------------------------

// Функция выбора конкртеного производителя из списка
function onManufacturerSelected(manufacturer_show)
{	
	SelectedManufacturer = manufacturer_show;
	document.getElementById("manufacturer").value = manufacturer_show;
	document.getElementById("manufacturer_table").style.display = 'none';
}

// ---------------------------------------------------------------------------------

// Функция запроса таблицы кроссов
function show_table_crosses()
{
	//Объект для запроса
	var search_object = new Object;
	search_object.action = 'testing_crosses';
	search_object.article = encodeURIComponent(article);
	
	// Добавляем в запрос все синонимы выбранного производителя от каждого склада
	search_object.manufacturers = new Array();
	
	if(SelectedManufacturer != null){
		for(var m = 0; m < ProductsManufacturers_Shown[SelectedManufacturer].length; m++)
		{
			// Отфильтровываем строки из прайс листов, так как запрос аналогов нужно делать по производителю который был передан складом
			if(ProductsManufacturers_Shown[SelectedManufacturer][m].params){
				if(ProductsManufacturers_Shown[SelectedManufacturer][m].params.type === 'prices'){
					continue;
				}
			}
			// Флаг - поиск только по локальной таблице кроссов
			if(document.getElementById("local_table").checked == true)
			{
				if(ProductsManufacturers_Shown[SelectedManufacturer][m].valid){
					// Производитель получен от API - пропускаем
					continue;
				}
			}
			search_object.manufacturers.push(ProductsManufacturers_Shown[SelectedManufacturer][m]);//Добавляем сюда строку именно выбранную
		}
	}
	
	console.log('Запрос списка кроссов');
	console.log('search_object:');
	console.log(search_object);
	
	if(article == '' || document.getElementById("manufacturer").value == ''){
		alert('Отмена. Укажите параметры запроса.');
		return false;
	}
	
	if(search_object.manufacturers.length == 0){
		// Указанный бренд отсутствует в локальной таблице, но все равно сделаем запрос
		let manufacturer_tmp = new Object;
			manufacturer_tmp.manufacturer = document.getElementById("manufacturer").value;
			search_object.manufacturers.push(manufacturer_tmp);
	}
	
	document.getElementById('div_table_crosses').innerHTML = '';
	document.getElementById('div_table_anticrosses').innerHTML = 'Нет';
	document.getElementById('footer-cnt').style.display = 'none';
	catalogue_tree.clearAll();// Очищаем дерево
	
	setTimeout(function(){
		if(document.getElementById('div_table_crosses').innerHTML == ''){
			// Отображаем индикатор загрузки
			document.getElementById('div_table_crosses').innerHTML = '<div><img src="/content/files/images/ajax-loader-transparent.gif"/></div>';
		}
	}, 500);
	
	// Отправляем запрос
	jQuery.ajax({
		type: "POST",
		async: true,
		url: "/content/shop/docpart/ajax_getAnalogsList.php",
		dataType: "json",//Тип возвращаемого значения
		data: "search_object="+encodeURI(JSON.stringify(search_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
		success: function(answer)
		{
			console.log('Результат:');
			console.log(answer);
			
			if(answer.analogs.length == 0){
				document.getElementById('div_table_crosses').innerHTML = 'По вашему запросу кроссы не найдены.';
			}else{
				let html = '<table class="table">';
				html += '<tr><th>Артикул</th><th>Производитель</th><th>Источник</th><th>Действие</th></tr>';
				for(i=0; i<answer.analogs.length; i++){
					if(answer.analogs[i]['type'] == 'server'){
						answer.analogs[i]['type'] = 'Ucats';
					}
					html += '<tr><td>'+answer.analogs[i]['article']+'</td><td>'+answer.analogs[i]['manufacturer']+'</td><td>'+answer.analogs[i]['type']+'</td><td><a onclick="anticrosses_add(\''+answer.analogs[i]['article']+'\', \''+answer.analogs[i]['manufacturer']+'\');" class="btn btn-sm btn-danger" title="Добавить в антикроссы"><i class="fa fa-ban"></i></a></td></tr>';
				}
				html += '</table>';
				
				document.getElementById('div_table_crosses').innerHTML = html;
				document.getElementById('footer-cnt').innerHTML = 'Всего: ' + (answer.analogs.length);
				document.getElementById('footer-cnt').style.display = 'block';
				
				// Формируем дерево связей кроссов
				catalogue_tree.parse(answer.analogs_tree);
				//catalogue_tree.openAll();// Развернуть все элементы
				
				// Антикроссы
				show_table_anticrosses();
			}
		},
		error: function (e, ajaxOptions, thrownError){
			document.getElementById('div_table_crosses').innerHTML = 'Error: '+ e.status;
			console.log('Error: '+ e.status +' - '+ thrownError);
		}
	});
}

// ---------------------------------------------------------------------------------

// Функция отображает таблицу Антикроссов
function show_table_anticrosses(){
	document.getElementById('div_table_anticrosses').innerHTML = '';
	
	setTimeout(function(){ 
		if(document.getElementById('div_table_anticrosses').innerHTML == ''){
			// Отображаем индикатор загрузки
			document.getElementById('div_table_anticrosses').innerHTML = '<div class="panel-body text-center"><img src="/content/files/images/ajax-loader-transparent.gif"/></div>';
		}
	}, 500)

	//Объект для запроса
	var request_object = new Object;
	request_object.action = 'get_table_anticrosses_of_testing';
	request_object.article = encodeURIComponent(article);
	request_object.manufacturer = encodeURIComponent(document.getElementById("manufacturer").value);

	// Отправляем запрос
	jQuery.ajax({
		type: "POST",
		async: true,
		url: "/<?php echo $DP_Config->backend_dir; ?>/content/shop/crosses/anti_crosses/ajax_operations.php",
		dataType: "text",//Тип возвращаемого значения
		data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
		success: function(answer)
		{
			// Вставляем сформированный html на страницу
			document.getElementById('div_table_anticrosses').innerHTML = answer;
		}
	});
}

// Функция удаления Антикросса
function anticrosses_del(id){
	if(confirm('Вы действительно хотите удалить запись?')){
		//Объект для запроса
		var request_object = new Object;
		request_object.action = 'del_crosses';
		request_object.id = id;
	
		jQuery.ajax({
			type: "POST",
			async: false, //Запрос синхронный
			url: "/<?php echo $DP_Config->backend_dir; ?>/content/shop/crosses/anti_crosses/ajax_operations.php",
			dataType: "json",//Тип возвращаемого значения
			data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
			success: function(answer)
			{
				//console.log(answer);
				if(answer.status == true)
				{
					show_table_anticrosses();
				}
				else
				{
					alert("Ошибка удаления");
				}
			}
		});
	}
}

// Функция добавления в Антикроссы
function anticrosses_add(analog, manufacturer_analog){
	if(confirm('Вы действительно хотите добавить запись?')){

		//Объект для запроса
		var request_object = new Object;
		request_object.action = 'add_crosses';
		request_object.article = encodeURIComponent(article);
		request_object.manufacturer_article = encodeURIComponent(document.getElementById("manufacturer").value);
		request_object.analog = encodeURIComponent(analog);
		request_object.manufacturer_analog = encodeURIComponent(manufacturer_analog);
		
		console.log('Запрос на добавление записи в таблицу Антикроссов');
		console.log('request_object:');
		console.log(request_object);
		
		jQuery.ajax({
			type: "POST",
			async: true, //Запрос синхронный
			url: "/<?php echo $DP_Config->backend_dir; ?>/content/shop/crosses/anti_crosses/ajax_operations.php",
			dataType: "json",//Тип возвращаемого значения
			data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
			success: function(answer)
			{
				console.log('Результат:');
				console.log(answer);
				
				if(answer.status == true)
				{
				   show_table_anticrosses();
				}
				else
				{
					alert("Ошибка добавления. Возможно добавляемый аналог уже существует");
				}
			}
		});
	}
}

// ---------------------------------------------------------------------------------

/*ДЕРЕВО*/
	//Для редактируемости дерева
	webix.protoUI({
		name:"edittree"
	}, webix.EditAbility, webix.ui.tree);
	//Формирование дерева
	catalogue_tree = new webix.ui({
		editable:false,//не редактируемое
		container:"container_A",//id блока div для дерева
		view:"tree",
		select:true,//можно выделять элементы
		drag:false,//можно переносить
		//Шаблон элемента дерева
		template:function(obj, common)//Шаблон узла дерева
			{
				var folder = common.folder(obj, common);
				var value_text = "<span>" + obj.name + "</span>";//Вывод текста
				//var checkbox = common.checkbox(obj, common);
				return common.icon(obj, common) + folder + value_text;
			},//~template
	});
	webix.event(window, "resize", function(){ catalogue_tree.adjust(); });
/*ДЕРЕВО*/
</script>

<style>
.webix_tree {
    -moz-user-select: auto;
    -webkit-user-select: auto;
}
</style>