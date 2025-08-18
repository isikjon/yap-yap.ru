<?php 
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);//Предотвратить вывод сообщений об ошибках

require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");

//Класс бренда
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartManufacturer.php");


//ЛОГ - ПОДКЛЮЧЕНИЕ КЛАССА
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartSuppliersAPI_Debug.php");


class autonomia_enclosure
{
	public $status;
	public $ProductsManufacturers = array();//Список товаров
	
	public function __construct($article, $storage_options)
	{
		//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
		$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
		
		$this->status = 0;//По умолчанию
		
		/*****Учетные данные*****/
    $login = $storage_options["login"];
    $password = $storage_options["password"];
		/*****Учетные данные*****/
    
    $auth_fields = array(
		'login' => $login,
		'password' => $password
		);
	
    $auth_field_string = json_encode($auth_fields);

    $ch = curl_init(); 
    curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/User/authenticate");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $auth_field_string);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

    $result = curl_exec( $ch );
    $curl_result = json_decode($result, true);

    if(!empty($curl_result['tokenValue'])) {
			$token = $curl_result['tokenValue'];
		} else {
			//ЛОГ - [СООБЩЕНИЕ С ОШИБКОЙ]
			if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
			{
				$DocpartSuppliersAPI_Debug->log_error("Ошибка получения Token", print_r($curl_result, true) );
			}
		}
		
		//ЛОГ [API-запрос] (вся информация о запросе)
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_api_request("CURL-запрос на авторизацию", "https://api.autonomia.pro/Api/User/authenticate"."<br>", $result, "Полученный токен: " . $token);
		}

    $article_request = array('partNumber' => $article);
    $article_str = json_encode($article_request);

    $headers = [
        'Content-type: application/json',
        'Authorization: Bearer '.$token,
    ];

    $ch = curl_init(); 
    curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/Spare/getsparecatalogsapplicability");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $article_str);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $result = curl_exec( $ch );

		//ЛОГ [API-запрос] (вся информация о запросе)
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_api_request("Получение списка брендов по артикулу ".$article, "https://api.autonomia.pro/Api/Spare/getsparecatalogsapplicability"."<br>Метод GET", $result, print_r(json_decode($result, true), true) );
		}
		
		if(curl_errno($ch))
		{
			//ЛОГ - [СООБЩЕНИЕ С ОШИБКОЙ]
			if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
			{
				$DocpartSuppliersAPI_Debug->log_error("CURL-ошибка", print_r(curl_error($ch), true) );
			}
		}

    $curl_result = json_decode($result, true);
		$manufacturers = $curl_result['spareCatalogs'];

		foreach($manufacturers as $manufacturer)
		{
			$brand = $manufacturer['name'];
			
			$DocpartManufacturer = new DocpartManufacturer($brand,
				0,
				'',
				$storage_options["office_id"],
				$storage_options["storage_id"],
				true
			);
			
			
			array_push($this->ProductsManufacturers, $DocpartManufacturer);
		}

		$this->status = 1;
		
		//ЛОГ [РЕЗУЛЬТИРУЮЩИЙ ОБЪЕКТ - БРЭНДЫ]
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_supplier_handler_result("Список брендов", print_r($this->ProductsManufacturers, true) );
		}
	}//~function __construct($article)
};//~class autonomia_enclosure



//Настройки подключения к складу
$storage_options = json_decode($_POST["storage_options"], true);
//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
//ЛОГ - ИНИЦИАЛИЗАЦИЯ ПАРАМЕТРОВ ОБЪЕКТА
$DocpartSuppliersAPI_Debug->init_object( array("storage_id"=>$storage_options["storage_id"], "api_script_name"=>__FILE__, "api_type"=>"CURL-HTTP-JSON") );
//ЛОГ - СОЗДАНИЕ ФАЙЛА ЛОГА
$DocpartSuppliersAPI_Debug->start_log();


$ob = new autonomia_enclosure($_POST["article"], $storage_options );
exit(json_encode($ob));
?>



