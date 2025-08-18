<?php
/**
 * Серверный скрипт для создания заказов с ozon
*/


if($_POST["action"] != "csv_ozon")
{
	$answer = array();
    $answer["result"] = 0;
    $answer["message"] = "Error";
    exit(json_encode($answer));
}


require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;//Конфигурация CMS


//--------------------------------------------------------------------------------------------------------

// Соединение с БД
try
{
	$db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
}
catch (PDOException $e) 
{
    $result["status"] = false;
	$result["message"] = "DB connect error";
	$result["code"] = 502;
	exit(json_encode($result));
}
$db_link->query("SET NAMES utf8;");


//Для работы с пользователями
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
$manager_id = DP_User::getAdminId();//ID менежера, который отображает эту страницу

if($manager_id <= 0){
	$answer = array();
    $answer["result"] = 0;
    $answer["message"] = "Error";
    exit(json_encode($answer));
}

//--------------------------------------------------------------------------------------------------------


//Защита от CSRF-атак
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/stop_csrf.php");


//--------------------------------------------------------------------------------------------------------

//Функция очистки каталога ($clear_only: true - только очистить, false - удалить и сам каталог)
function clear_dir($dir, $clear_only) 
{
	foreach(glob($dir . '/*') as $file) 
	{
		if(is_dir($file))
			clear_dir($file, false);
		else
			unlink($file);
	}
	if(!$clear_only)
	{
		rmdir($dir);
	}
}

//--------------------------------------------------------------------------------------------------------

// Создаем директорию для хранения tmp файлов
if( ! file_exists($_SERVER["DOCUMENT_ROOT"]."/content/files/tmp/") )
{
	mkdir($_SERVER["DOCUMENT_ROOT"]."/content/files/tmp/");
}

//Проверяем наличие временного каталога для загрузки. ПРИ НЕОБХОДИМОСТИ 0 СОЗДАЕМ
$treelax_tmp_dir = $_SERVER["DOCUMENT_ROOT"]."/content/files/tmp/ozon_orders";//Путь к каталогу для загрузки файлов прайс-листов
if(!is_dir($treelax_tmp_dir))
{
	if(!mkdir($treelax_tmp_dir))
	{
		$error_message = "Не удалось создать временный каталог для загрузки файла";
		?>
		<script>
			location="<?php echo $DP_Config->domain_path.$DP_Config->backend_dir;?>/marketplaces/ozon/orders?error_message=<?php echo $error_message;?>";
		</script>
		<?php
		exit;
	}
}
else//Каталог есть - предварительно очищаем его
{
	clear_dir($treelax_tmp_dir, true);//Функция очистки каталога (true - очистить, а сам каталог оставить)
}

//--------------------------------------------------------------------------------------------------------

//БРОСАЕМ В НЕГО ФАЙЛ

//Проверям на расширение из трех знаков (txt, csv, xls)
$file_format = substr($_FILES['price_file']['name'], strlen($_FILES['price_file']['name'])-4, 4);
$file_format = strtolower($file_format);//К нижнему регистру
if($file_format != ".csv")
{
	$error_message = "Не совместимый тип файла. Используйте файлы .CSV";
	?>
	<script>
		location="<?php echo $DP_Config->domain_path.$DP_Config->backend_dir;?>/marketplaces/ozon/orders?error_message=<?php echo $error_message;?>";
	</script>
	<?php
	exit;
}

//Загружаем файл
$uploaddir = $treelax_tmp_dir."/";
$uploadfile = $uploaddir . 'orders.csv';
if (! move_uploaded_file($_FILES['price_file']['tmp_name'], $uploadfile)) 
{
	$error_message = "Не удалось загрузить файл";
	?>
	<script>
		location="<?php echo $DP_Config->domain_path.$DP_Config->backend_dir;?>/marketplaces/ozon/orders?error_message=<?php echo $error_message;?>";
	</script>
	<?php
	exit;
}

//--------------------------------------------------------------------------------------------------------

// Сохраняем текущие выставленные настройки
$file_path = $_SERVER["DOCUMENT_ROOT"]."/".$DP_Config->backend_dir.'/content/marketplaces/ozon/orders/.ht_settings_ozon.json';
if( !empty($_POST) )
{
	if( ! file_exists($file_path) ){
		$f = fopen($file_path, 'w');
		fclose($f);
	}
	if( file_exists($file_path) ){
		$f = fopen($file_path, 'w');
		fwrite($f, json_encode($_POST));
		fclose($f);
	}else{
		$error_message = "Ошибка сохранения настроек. Проверьте права доступа на сервере, для записи файлов в папке.";
		?>
		<script>
			location="<?php echo $DP_Config->domain_path.$DP_Config->backend_dir;?>/marketplaces/ozon/orders?error_message=<?php echo $error_message;?>";
		</script>
		<?php
		exit;
	}
}

//--------------------------------------------------------------------------------------------------------



// Функция создания заказа
function create_order($SQL)
{
	global $DP_Config, $db_link, $manager_id;
	
	$query = $db_link->prepare($SQL);
	if($query->execute() != true)
	{
		$error_message = "SQL-ошибка создания записи заказа.";
		?>
		<script>
			location="<?php echo $DP_Config->domain_path.$DP_Config->backend_dir;?>/marketplaces/ozon/orders?error_message=<?php echo $error_message;?>";
		</script>
		<?php
		exit;
	}
	
	// Получаем ID созданной записи
	$order_id = $db_link->lastInsertId();
	
	//Пишем лог заказа
	$db_link->prepare("INSERT INTO `shop_orders_logs` (`order_id`,`time`,`user_id`,`is_manager`,`text`) VALUES (?,?,?,?,?);")->execute( array($order_id, time(), $manager_id, 1, 'Заказ создан из .csv OZON') );

	//Указываем, что заказ не просмотрен менеджером
	//Получаем список менеджеров данного офиса обслуживания
	$managers_query = $db_link->prepare('SELECT `users` FROM `shop_offices` WHERE `id` = ?;');
	$managers_query->execute( array($_POST['office_id']) );
	$managers_record = $managers_query->fetch();
	if( $managers_record != false )
	{
		//Список ID менеджеров
		$managers_list = json_decode($managers_record["users"], true);

		for($i=0; $i < count($managers_list); $i++)
		{
			//Проверяем что пользователь принадлежит группе с доступом в Бэкенд
			if( ! DP_User::isBackendGroupById($managers_list[$i]) ){
				continue;
			}
			
			//Ставим флаг "Не просмотрен" для данного менеджера
			$db_link->prepare('INSERT INTO `shop_orders_viewed` (`user_id`, `order_id`, `viewed_flag`) VALUES (?,?,?);')->execute( array((int)$managers_list[$i], $order_id, 0) );
		}
	}
	
	return $order_id;
}





// ПОЛУЧАЕМ ФАЙЛ
$file_handle = @fopen($_SERVER["DOCUMENT_ROOT"]."/content/files/tmp/ozon_orders/orders.csv", "r");
if ($file_handle) 
{
	// Пропускаем 1 строку
	$string = fgets($file_handle);
	$tmp_fio = '';// Строка "Номер отправления" последнего заказа (у разных заказов одного клиента она одинаковая поэтому объединяем товары в один заказ)
	$order_id = 0;
	
	$array_orders = array();
	
	// Читаем далее
    while (($string = fgets($file_handle)) !== false) 
	{
		$array_orders[] = $string;
	}
	
	// Пересортируем в обратный порядоу
	$reversed = array_reverse($array_orders);
	unset($array_orders);
	
	// Нопера колонок в файле
	$DP_Config->ozon_csv_fio = (int) $_POST['ozon_csv_fio'] - 1;
	$DP_Config->ozon_csv_name = (int) $_POST['ozon_csv_name'] - 1;
	$DP_Config->ozon_csv_article = (int) $_POST['ozon_csv_article'] - 1;
	$DP_Config->ozon_csv_price = (int) $_POST['ozon_csv_price'] - 1;
	$DP_Config->ozon_csv_count = (int) $_POST['ozon_csv_count'] - 1;
	$DP_Config->ozon_csv_city = (int) $_POST['ozon_csv_city'] - 1;
	
	foreach($reversed as $string)
	{
		//Работаем с записью
		$string_data = explode(";", $string);//Получаем массив из строки
		
		// Очистка значений
		if(is_array($string_data)){
			foreach($string_data as $k => $v){
				$string_data[$k] = trim(str_replace(array('"', "'", "\\"), '', $v));
			}
		}
		
		if(empty($string_data[$DP_Config->ozon_csv_fio])){
			continue;
		}
		
		
		// $string_data[1] = ФИО
		// $string_data[8] = Наименование (товарной позиции)
		// $string_data[10] = Артикул
		// $string_data[11] = Цена
		// $string_data[13] = Количество
		// $string_data[24] = Адрес
		// $string_data[25] = Город
		// $string_data[38] = Вариант доставки
		
		
		/*
		echo '<pre>';
		var_dump($string_data);
		echo '</pre>';
		*/
		
		
		// Свойства заказа
		$office_id = (int) $_POST['office_id'];//Магазин
		$user_id = 0;//Пользователь
		$time = time();//Время создания заказа 
		$successfully_created = 1;//Флаг - успешно создан
		$status = (int) $_POST['status_id'];// Статус = Комплектуется 
		
		$how_get = 2;
		$how_get_json = '{"mode":2,"variant":"OZON","country":"'.$string_data[0].'","city":"'.$string_data[$DP_Config->ozon_csv_city].'","adres":"","street":"OZON (Номер заказа) = '.$string_data[0].', OZON (Номер отправления) = '.$string_data[$DP_Config->ozon_csv_fio].'","house":"","flat_office":"","phone":"","fio":"'.$string_data[$DP_Config->ozon_csv_fio].'"}'; 
		
		if($_POST['order_paid'] == 'on'){
			$paid = '1';// Оплачен
		}else{
			$paid = '0';// Не оплачен
		}
		$paid_type = '4';// Тип оплаты из таб. shop_orders_paid_type = OZON
		$notify_settings = '';

		if(!is_numeric($string_data[$DP_Config->ozon_csv_price]) && !is_numeric($string_data[$DP_Config->ozon_csv_count])){
			continue;
		}

		// Создаем новый заказ
		$SQL = "INSERT INTO `shop_orders` (`user_id`, `time`, `successfully_created`, `status`, `paid`, `paid_type`, `how_get`, `how_get_json`, `office_id`) VALUES ($user_id, $time, $successfully_created, $status, $paid, $paid_type, $how_get, '$how_get_json', $office_id);";
		// Если в файле есть несколько строк подряд с одинаковой колонкой 2 (ФИО), то это позиции одного заказа. На самом деле в этом поле записан ID клиента на Озоне - не обращайте на это внимания, вписывайте его в поле ФИО, т.к. Озон не выдает нам информацию по данным клиента, поэтому придется идентифицировать его по ID.
		
		if($order_id == 0 || $tmp_fio != $string_data[$DP_Config->ozon_csv_fio]){
			$tmp_fio = $string_data[$DP_Config->ozon_csv_fio];
			$order_id = create_order($SQL);
		}
		
		
		
		
		
		
		
		
		// Свойства товара
		$product_type = 2; 
		$price = $string_data[$DP_Config->ozon_csv_price]; 
		$count_need = $string_data[$DP_Config->ozon_csv_count]; 
		$product_id = 0; 
		$for_created_status = 1;
		$t2_manufacturer = '';
		$t2_article = $string_data[$DP_Config->ozon_csv_article];
		$t2_article_show = $string_data[$DP_Config->ozon_csv_article];
		$t2_name = $string_data[$DP_Config->ozon_csv_name];
		$t2_exist = $string_data[$DP_Config->ozon_csv_count];
		$t2_time_to_exe = 0;
		$t2_time_to_exe_guaranteed = 0;
		$t2_storage = 0;// Склад для позиций заказа указывать № 17 (Liana.Market).
		$t2_min_order = 1;
		$t2_probability = 100;
		$t2_markup = 0;
		$t2_price_purchase = $string_data[$DP_Config->ozon_csv_price];
		$t2_office_id = $office_id;
		$t2_storage_id = 0;
		$t2_product_json = '';
		$sao_state = '0';
		$sao_robot = '0';
		$t2_json_params = '';
		
		// Создаем позиции
		$SQL_INSERT_ORDER_ITEM = "INSERT INTO `".$DP_Config->dbprefix."shop_orders_items` 
		(`order_id`, 
		`product_type`, 
		`price`, 
		`count_need`, 
		`product_id`, 
		`status`,
		`t2_manufacturer`,
		`t2_article`,
		`t2_article_show`,
		`t2_name`,
		`t2_exist`,
		`t2_time_to_exe`,
		`t2_time_to_exe_guaranteed`,
		`t2_storage`,
		`t2_min_order`,
		`t2_probability`,
		`t2_markup`,
		`t2_price_purchase`,
		`t2_office_id`,
		`t2_storage_id`,
		`t2_product_json`,
		`sao_state`,
		`sao_robot`,
		`t2_json_params`
		) 
		VALUES 
		($order_id, 
		$product_type, 
		$price, 
		$count_need, 
		$product_id, 
		$for_created_status,
		'$t2_manufacturer',
		'$t2_article',
		'$t2_article_show',
		'$t2_name',
		$t2_exist,
		$t2_time_to_exe,
		$t2_time_to_exe_guaranteed,
		'$t2_storage',
		$t2_min_order,
		$t2_probability,
		$t2_markup,
		$t2_price_purchase,
		$t2_office_id,
		$t2_storage_id,
		'$t2_product_json',
		$sao_state,
		$sao_robot,
		'$t2_json_params');";
		
		$stmt = $db_link->prepare($SQL_INSERT_ORDER_ITEM);
		if($stmt->execute() != true)
        {
			$f_er = fopen('log.eror.txt', 'w');
			fwrite($f_er, $SQL_INSERT_ORDER_ITEM);
			fclose($f_er);
			
			$error_message = "SQL-ошибка создания записи позиции заказа.";
			?>
			<script>
				location="<?php echo $DP_Config->domain_path.$DP_Config->backend_dir;?>/marketplaces/ozon/orders?error_message=<?php echo $error_message;?>";
			</script>
			<?php
			exit;
        }
	}
}












?>
<script>
	location="<?php echo $DP_Config->domain_path.$DP_Config->backend_dir;?>/marketplaces/ozon/orders?success_message=Файл+обработан, товары добавлены на стандартную страницу - Заказы";
</script>
<?php
exit;
?>