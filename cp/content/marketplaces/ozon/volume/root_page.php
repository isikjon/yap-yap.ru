<?php
/**
 * Скрипт для управления таблицей
*/
defined('_ASTEXE_') or die('No access');


//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getAdminSession();

//Определяем текущую сортировку и обозначаем ее:
$table_sort = null;
if( isset($_COOKIE["table_sort_volume_ozon"]) )
{
	$table_sort = $_COOKIE["table_sort_volume_ozon"];
}
$sort_field = "uniqid";
$sort_asc_desc = "asc";
if($table_sort != NULL)
{
	$table_sort = json_decode($table_sort, true);
	$sort_field = $table_sort["field"];
	$sort_asc_desc = $table_sort["asc_desc"];
}

if( strtolower($sort_asc_desc) == "asc" )
{
	$sort_asc_desc = "asc";
}
else
{
	$sort_asc_desc = "desc";
}

if( array_search($sort_field, array('uniqid', 'volume')) === false )
{
	$sort_field = "uniqid";
}
?>
<style>
	.panel-body > div{
		padding-left:0px;
		padding-right:10px;
	}
	.panel-body > div:last-child{
		padding-right:0px;
	}
	@media screen and (max-width: 1200px) {
		.panel-body > div{
			padding-right:0px;
		}
	}
	.panel-footer .btn{
		margin-right: 5px;
	}
	.table_table td:last-child, .table_table th:last-child{
		text-align:right;
	}
	.pagination_box{
		text-align:center;
	}
	.pagination_box a{
		font-size: 14px;
		display: inline-block;
		background: #eee;
		border-radius: 2px;
		color: #333;
		padding: 2px 8px;
		margin-right:2px;
		border:1px solid #333;
	}
	.pagination_active{
		background: #34495e !important;
		color: #fff !important;
	}
	#div_table_table > .panel-footer{
		color: inherit;
		border: 1px solid #e4e5e7;
		border-top: none;
		font-size: 90%;
		background: #f7f9fa;
		padding: 10px 15px;
	}
	#div_table_table > .panel-body{
		overflow-x: auto;
	}
	#div_table_table .table tr:hover td, #div_table_table .table tr:hover + tr + tr td{
		border-color: #000;
	}
	.table_table{
		margin-bottom:0px;
	}
</style>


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


<div class="row" style="margin: 0;">
	<div class="col-lg-8">
		<div class="hpanel">
			<div class="panel-heading hbuilt">
				Добавить данные в ручную
			</div>
			<div class="panel-body">
				<div class="col-lg-3"><label>Артикул:</label><input class="form-control" type="text" id="new_article" name="article"/></div>
				<div class="col-lg-3"><label>Объем:</label><input class="form-control" type="number" id="new_volume" name="volume"/></div>
			</div>
			<div class="panel-footer text-right">
				<img id="img_table_add" style="height: 31px; margin-right: 5px;" class="hidden" src="/content/files/images/ajax-loader-transparent.gif"/><a id="btn_table_add" onclick="table_add();" class="btn btn-ar btn-primary"><i class="fa fa-plus"></i> Добавить</a>
			</div>
		</div>
	</div>




	<div class="col-lg-4">
		<div class="hpanel">
			<div class="panel-heading hbuilt" style="position:relative;">
				Добавить данные из .csv файла
				<a style="position:absolute; right:20px;" href="/<?=$DP_Config->backend_dir;?>/content/marketplaces/ozon/volume/table.csv?v=<?php echo time(); ?>" download title="Скачать шаблон .csv файла для загрузки">Скачать шаблон <i class="fa fa-file"></i></a>
			</div>
			<div class="panel-body">
				<label>Выберете файл:</label><input class="form-control" type="file" id="file_csv" name="file"/>
			</div>
			<div class="panel-footer text-right">
				<img id="img_table_add_of_csv" style="height: 31px; margin-right: 5px;" class="hidden" src="/content/files/images/ajax-loader-transparent.gif"/><a id="btn_table_add_of_csv" onclick="table_add_of_csv();" class="btn btn-ar btn-primary"><i class="fa fa-plus"></i> Добавить</a>
			</div>
		</div>
	</div>
</div>




<div class="row" style="margin: 0;">
	<div class="col-lg-4 col-lg-push-8">
		<div class="hpanel">
			<div class="panel-heading hbuilt">
				Фильтр
			</div>
			<div class="panel-body">
				<div class="col-lg-12">
					<label>Введите артикул</label>
					<input class="form-control" type="text" id="search_article" name="uniqid"/>
				</div>
				
				<div class="col-lg-12">
					<table>
						<tr>
							<td><label for="search_exact" style="margin: 0; padding-right: 10px;">Поиск по точному совпадению</label></td>
							<td><input style="width:25px;" class="form-control" type="checkbox" id="search_exact" name="exact"/></td>
						</tr>
					</table>
				</div>
				
				<div class="col-lg-12">
					<table>
						<tr>
							<td><br/><label style="margin: 0; padding-right: 10px;">Объем</label></td>
							<td>от<input style="width:125px;" class="form-control" type="number" id="search_volume_from" name="null"/></td>
							<td> &nbsp; </td>
							<td>до<input style="width:125px;" class="form-control" type="number" id="search_volume_before" name="null"/></td>
						</tr>
					</table>
				</div>
				
				<div class="col-lg-12">
					<table>
						<tr>
							<td><br/><label style="margin: 0; padding-right: 42px;">ID</label></td>
							<td>от<input style="width:125px;" class="form-control" type="number" id="search_id_from" name="null"/></td>
							<td> &nbsp; </td>
							<td>до<input style="width:125px;" class="form-control" type="number" id="search_id_before" name="null"/></td>
						</tr>
					</table>
				</div>
				
				<div class="col-lg-6" style="margin-top:15px;">
					<label>Дата загрузки</label>
					<select id="search_dt" class="form-control">
						<option value="-1">Все</option>
						<?php
						$sql = "SELECT DISTINCT `dt` FROM `marketplaces_ozon_volume` ORDER BY `dt` DESC;";		
						$query = $db_link->prepare($sql);
						$query->execute($binding_values);
						while($rov = $query->fetch())
						{
							echo '<option value="'.$rov['dt'].'">'.date("d.m.Y H:i:s", $rov['dt']).'</option>';
						}
						?>
					</select>
				</div>
			</div>
			
			<div class="panel-footer text-right">
				<a onclick="clear_search();" class="btn btn-ar btn-default"><i class="fa fa-eraser"></i> Сбросить</a>
				<a onclick="show_table();" class="btn btn-ar btn-primary"><i class="fa fa-search"></i> Поиск</a>
			</div>
		</div>
		
		<div class="hpanel">
			<div class="panel-heading hbuilt">
				Удаление
			</div>
			<div class="panel-body">
				<div class="col-lg-12">
					<div class="">
						<div class="text-left">
							<a onclick="del_search_table();" class="btn btn-ar btn-danger">Удалить записи с учетом поиска</a> <img id="img_table_del" style="height: 31px; margin-right: 5px;" class="hidden" src="/content/files/images/ajax-loader-transparent.gif"/>
							<br/>
							<br/>
							<small>Будут удалены все отображаемые записии которые удовлетворяют выставленному фильтру. <br/> Если фильтр не задан тогда будут удалены абсолютно все записии.</small>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>




	<div class="col-lg-8 col-lg-pull-4">
		<div class="hpanel">
			<div class="panel-heading hbuilt" style="position:relative;">
				Таблица
				<a style="position:absolute; right:20px;" onclick="download_table();" title="Скачать таблицу в .csv файле">Скачать список <i class="fa fa-file"></i></a>
			</div>
			<div id="div_table_table"></div>
		</div>
	</div>
</div>




<script>
	var page = 1;// Текущая страница таблицы
	
	// Функция перехода по страницам таблицы
	function go_to_page(p){
		page = p;
		show_table(1);
	}
	
	// Функция отображает таблицу с условиями фильтрации
	function show_table(flag){
		document.getElementById('div_table_table').innerHTML = '';
		
		setTimeout(function(){ 
			if(document.getElementById('div_table_table').innerHTML == ''){
				// Отображаем индикатор загрузки
				document.getElementById('div_table_table').innerHTML = '<div class="panel-body text-center"><img src="/content/files/images/ajax-loader-transparent.gif"/></div>';
			}
		}, 500)
		
		if(flag != 1){
			page = 1;//Если происходит новый поиск тогда сбрасываем счетчик страниц
		}
		
		//Объект для запроса
        var request_object = new Object;
		request_object.action = 'get_table';
		request_object.page = page;
		
		// Ограничения фильтрации
		request_object = add_filter_table(request_object);

		// Отправляем запрос
		jQuery.ajax({
            type: "POST",
            async: true,
            url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/volume/ajax_operations.php",
            dataType: "text",//Тип возвращаемого значения
            data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
            success: function(answer)
            {
				// Вставляем сформированный html на страницу
				document.getElementById('div_table_table').innerHTML = answer;
				
				let sort_field = "id";
				let sort_asc_desc = "desc";
				
				//Берем из куки текущий вариант сортировки
				var current_sort_cookie = getCookie("table_sort_volume_ozon");
				if(current_sort_cookie != undefined)
				{
					current_sort_cookie = JSON.parse(getCookie("table_sort_volume_ozon"));
					sort_field = current_sort_cookie.field;
					sort_asc_desc = current_sort_cookie.asc_desc;
				}
				
				if(document.getElementById(sort_field +"_sorter"))
				{
					document.getElementById(sort_field +"_sorter").innerHTML += "<img src=\"/content/files/images/sort_"+ sort_asc_desc +".png\" style=\"width:15px\" />";
				}
		    }
        });
	}
	
	
	
	// Функция добавления в оъект запроса ограничения фильтрации
	function add_filter_table(request_object){
		
		//Артикул
		request_object.article = encodeURIComponent(document.getElementById("search_article").value);
		
		//Точное совпадение
		request_object.exact = 0;
		if(document.getElementById("search_exact").checked){
			request_object.exact = 1;
		}
		
		//Объем
		request_object.volume_from = 'null';
		if(document.getElementById("search_volume_from").value){
			request_object.volume_from = document.getElementById("search_volume_from").value;
		}
		request_object.volume_before = 'null';
		if(document.getElementById("search_volume_before").value){
			request_object.volume_before = document.getElementById("search_volume_before").value;
		}
		
		//ID
		request_object.id_from = 'null';
		if(document.getElementById("search_id_from").value){
			request_object.id_from = document.getElementById("search_id_from").value;
		}
		request_object.id_before = 'null';
		if(document.getElementById("search_id_before").value){
			request_object.id_before = document.getElementById("search_id_before").value;
		}
		
		//Дата
		request_object.dt = document.getElementById("search_dt").options[document.getElementById("search_dt").options.selectedIndex].value;
		
		return request_object;
	}
	
	
	
	// Функция ручного добавления
	function table_add(){
		var article = document.getElementById('new_article').value;
		var volume = document.getElementById('new_volume').value;

		if(article === '' || volume === ''){
			alert("Заполните все поля");
			return;
		}
		
		// Очищаем форму
		document.getElementById("new_article").value = '';
		document.getElementById("new_volume").value = '';
		
		$('#btn_table_add').addClass('disabled');// Блокируем кнопку
		$('#img_table_add').removeClass('hidden');// Отображаем индикатор загрузки
		
		//Объект для запроса
        var request_object = new Object;
		request_object.action = 'add';
		request_object.article = encodeURIComponent(article);
		request_object.volume = encodeURIComponent(volume);
    
        jQuery.ajax({
            type: "POST",
            async: true, //Запрос синхронный
            url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/volume/ajax_operations.php",
            dataType: "json",//Тип возвращаемого значения
            data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
            success: function(answer)
            {
                $('#btn_table_add').removeClass('disabled');// Разблокируем кнопку
				$('#img_table_add').addClass('hidden');// Убираем индикатор загрузки
				
				//console.log(answer);
                if(answer.status == true)
                {
                   show_table();
                }
                else
                {
					alert("Ошибка добавления. Возможно добавляемый артикул уже существует");
                }
            }
        });
	}
	
	

	// Функция загрузки из csv файла
	function table_add_of_csv(){
		
		//Проверка наличия файла
		var csv_file = document.getElementById("file_csv").value;
		if( csv_file == "" )
		{
			alert("Выберите .csv файл для загрузки");
			return;
		}
		
		//Отправляем файл на сервер
		var csv_file = $("#file_csv");//Input с файлом
		var formData = new FormData;//Объект данных формы
		formData.append('csv_file', csv_file.prop('files')[0]);//Добавляем в объект формы - файл
		formData.append('csrf_guard_key', '<?php echo $user_session["csrf_guard_key"]; ?>');
		
		document.getElementById("file_csv").value = '';// Очищаем форму
		$('#btn_table_add_of_csv').addClass('disabled');// Блокируем кнопку
		$('#img_table_add_of_csv').removeClass('hidden');// Отображаем индикатор загрузки
		
		$.ajax({
			url: '/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/volume/ajax_upload_file_to_tmp.php',
			data: formData,
			processData: false,
			contentType: false,
			type: 'POST',
			dataType: "json",//Тип возвращаемого значения
			success: function (result) 
			{
				if( result.status != true )
				{
					alert("Не удалось загрузить файл");
					$('#btn_table_add_of_csv').removeClass('disabled');// Разблокируем кнопку
					$('#img_table_add_of_csv').addClass('hidden');// Убираем индикатор загрузки
				}
				else//Файл загружен, запускаем импорт
				{
					//Создаем объект с параметрами импорта
					var import_options = new Object;
					import_options.file_full_path = result.file_full_path;//Полный путь к файлу
					
					//Передаем запрос на сервер для запуска процесса
					jQuery.ajax({
						type: "POST",
						async: true,
						url: '/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/volume/ajax_handle_file.php',
						dataType: "json",//Тип возвращаемого значения
						data: "import_options="+encodeURI( JSON.stringify(import_options) )+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
						success: function(result)
						{
							$('#btn_table_add_of_csv').removeClass('disabled');// Разблокируем кнопку
							$('#img_table_add_of_csv').addClass('hidden');// Убираем индикатор загрузки
							
							if(result.status != true)
							{
								alert("Ошибка. "+result.message);
							}
							else
							{
								alert("Успешно");
								go_to_page(1);
							}
						}
					});
				}
			}
		});
	}


	
	
	// Функция отображает форму редактирования
	function edit(id){
        $('#show_line_'+id).addClass('hidden');
        $('#edit_line_'+id).removeClass('hidden');
	}

	// Функция отменяет редактирование
	function edit_otmena(id){
        $('#edit_line_'+id).addClass('hidden');
		$('#show_line_'+id).removeClass('hidden');
	}

	// Функция сохранения редактируемой записи
	function edit_save(id){
		let article = document.getElementById('article_edit_'+id).value;
		let volume = document.getElementById('volume_edit_'+id).value;
		
		if(article === '' || volume === ''){
			alert("Заполните все поля");
			return;
		}
		
		//Объект для запроса
        var request_object = new Object;
		request_object.action = 'save';
		request_object.id = id;
		request_object.article = encodeURIComponent(article);
		request_object.volume = encodeURIComponent(volume);
    
        jQuery.ajax({
            type: "POST",
            async: false, //Запрос синхронный
            url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/volume/ajax_operations.php",
            dataType: "json",//Тип возвращаемого значения
            data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
            success: function(answer)
            {
                if(answer.status == true)
                {
                    show_table();
                }
                else
                {
					alert("Ошибка сохранения. Возможно редактируемый аналог уже существует");
                }
            }
        });
	}
	
	// Функция удаления
	function del(id){
        if(confirm('Вы действительно хотите удалить запись?')){
			//Объект для запроса
			var request_object = new Object;
			request_object.action = 'del';
			request_object.id = id;
		
			jQuery.ajax({
				type: "POST",
				async: false, //Запрос синхронный
				url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/volume/ajax_operations.php",
				dataType: "json",//Тип возвращаемого значения
				data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
				success: function(answer)
				{
					if(answer.status == true)
					{
						show_table();
					}
					else
					{
						alert("Ошибка удаления");
					}
				}
			});
		}
	}
	
	// Функция удаления с учетом поиска
	function del_search_table(){
        if(confirm('Вы действительно хотите удалить найденные записи?')){
			if(confirm('Все записи с учетом фильтра будут удалены. Продолжить?')){
				
				//Объект для запроса
				var request_object = new Object;
				request_object.action = 'del_search';
				
				// Ограничения фильтрации
				request_object = add_filter_table(request_object);
				
				$('#img_table_del').removeClass('hidden');// Отображаем индикатор

				jQuery.ajax({
					type: "POST",
					async: true, //Запрос синхронный
					url: "/<?php echo $DP_Config->backend_dir; ?>/content/marketplaces/ozon/volume/ajax_operations.php",
					dataType: "json",//Тип возвращаемого значения
					data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
					success: function(answer)
					{
						if(answer.status == true)
						{
							show_table();
						}
						else
						{
							alert("Ошибка удаления");
						}
						
						$('#img_table_del').addClass('hidden');// Убираем индикатор
					}
				});
			}
		}
	}
	
	
	
	// Функция сбрасывает фильтры поиска
	function clear_search(){
		page = 1;
		document.getElementById('search_article').value = '';
		document.getElementById('search_exact').checked = false;
		document.getElementById('search_volume_from').value = '';
		document.getElementById('search_volume_before').value = '';
		document.getElementById('search_id_from').value = '';
		document.getElementById('search_id_before').value = '';
		document.getElementById("search_dt").options.selectedIndex = 0;
		show_table();
	}

	
	
	// Скачать файл
	function download_table(){
		window.open('/<?=$DP_Config->backend_dir;?>/content/marketplaces/ozon/volume/download.php?csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>', '_blank');
	}
	
	
	 // ------------------------------------------------------------------------------------------------
    //Установка куки сортировки заказов
    function sortTable(field)
    {
        var asc_desc = "asc";//Направление по умолчанию
        
        //Берем из куки текущий вариант сортировки
        var current_sort_cookie = getCookie("table_sort_volume_ozon");
        if(current_sort_cookie != undefined)
        {
            current_sort_cookie = JSON.parse(getCookie("table_sort_volume_ozon"));
            //Если поле это же - обращаем направление
            if(current_sort_cookie.field == field)
            {
                if(current_sort_cookie.asc_desc == "asc")
                {
                    asc_desc = "desc";
                }
                else
                {
                    asc_desc = "asc";
                }
            }
        }
        
        
        var table_sort = new Object;
        table_sort.field = field;//Поле, по которому сортировать
        table_sort.asc_desc = asc_desc;//Направление сортировки
        
        //Устанавливаем cookie (на полгода)
        var date = new Date(new Date().getTime() + 15552000 * 1000);
        document.cookie = "table_sort_volume_ozon="+JSON.stringify(table_sort)+"; path=/; expires=" + date.toUTCString();
        
        //Обновляем страницу
        go_to_page(1);
    }
    // ------------------------------------------------------------------------------------------------
	
	// возвращает cookie с именем name, если есть, если нет, то undefined
    function getCookie(name) 
    {
        var matches = document.cookie.match(new RegExp(
            "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
        ));
        return matches ? decodeURIComponent(matches[1]) : undefined;
    }
	
    // ------------------------------------------------------------------------------------------------
	

	// После открытия страницы отображаем таблицу
	show_table();
</script>