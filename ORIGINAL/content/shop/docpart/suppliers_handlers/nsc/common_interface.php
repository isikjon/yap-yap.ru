<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);//Предотвратить вывод сообщений об ошибках
//Класс продукта
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartProduct.php");
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;
//ЛОГ - ПОДКЛЮЧЕНИЕ КЛАССА
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartSuppliersAPI_Debug.php");
//Подключение к БД
try
{
	$db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
}
catch (PDOException $e) 
{
	$result = array();
	$result["status"] = false;
	$result["message"] = "No DB connect";
	exit(json_encode($result));
}
$db_link->query("SET NAMES utf8;");
class nsc_enclosure
{
	public $result;
	public $Products = array();//Список товаров
	public function __construct($article, $storage_options)
	{
	    global $db_link;
		//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
		$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
		$this->result = 0;//По умолчанию
		/*****Учетные данные*****/
        $login = $storage_options["login"];
        $password = $storage_options["password"];
        $token_time = $storage_options["token_time"];
		/*****Учетные данные*****/
		if($token_time < time())
		{
		    $url = "https://api.nsc.ae/api/v1/authentication/login";
    		$curl = curl_init();
    		curl_setopt_array($curl, array(
    		  CURLOPT_URL => $url,
    		  CURLOPT_RETURNTRANSFER => true,
    		  CURLOPT_ENCODING => '',
    		  CURLOPT_MAXREDIRS => 10,
    		  CURLOPT_TIMEOUT => 0,
    		  CURLOPT_FOLLOWLOCATION => true,
    		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    		  CURLOPT_CUSTOMREQUEST => 'POST',
    		  CURLOPT_POSTFIELDS =>'{
    		  "email": "'.$login.'",
    		  "password": "'.$password.'"
    		}',
    		  CURLOPT_HTTPHEADER => array(
    			'Content-Type: application/json-patch+json',
    			'accept: application/json'
    		  ),
    		));
    		$response = curl_exec($curl);
    		//ЛОГ [API-запрос] (вся информация о запросе)
    		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
    		{
    			$DocpartSuppliersAPI_Debug->log_api_request("Авторизация на сервисе по логину и паролю", $url, $response, print_r(json_decode($response, true), true) );
    		}
    		if(curl_errno($curl))
    		{
    			//ЛОГ - [СООБЩЕНИЕ С ОШИБКОЙ]
    			if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
    			{
    				$DocpartSuppliersAPI_Debug->log_error("CURL-ошибка", print_r(curl_error($curl), true) );
    			}
    		}
    		curl_close($curl);
    		$response = json_decode($response, true);
    		$token = $response["token"];
    		$storage_options["token"] = $token;
    		$storage_options["token_time"] = strtotime($response["tokenExpiryDate"]);
    		try{
    		    $sql = "UPDATE `shop_storages` SET `connection_options` = ? WHERE `interface_type` = 122";
            	$query = $db_link->prepare($sql);
            	$query->execute(array(json_encode($storage_options)));
    		}
    		catch(Exception $e)
    		{
    		    //ЛОГ - [СООБЩЕНИЕ С ОШИБКОЙ]
    			if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
    			{
    				$DocpartSuppliersAPI_Debug->log_error("Ошибка при обновлении базы данных", print_r($e->getMessage(), true) );
    			}
    		}
		}
		else{
		    $token = $storage_options["token"];
		}
		$url = "https://api.nsc.ae/api/v1/parts/search/" . $article;
		$curl = curl_init();
		curl_setopt_array($curl, array(
		  CURLOPT_URL => $url ,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'GET',
		  CURLOPT_HTTPHEADER => array(
			'accept: application/json',
			'Authorization: Bearer ' . $token
		  ),
		));
		$response = curl_exec($curl);
		//ЛОГ [API-запрос] (вся информация о запросе)
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_api_request("Получение списка предложений по артикулу ".$article ." с помощью токена ", $url, $response, print_r(json_decode($response, true), true) );
		}
		if(curl_errno($curl))
		{
			//ЛОГ - [СООБЩЕНИЕ С ОШИБКОЙ]
			if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
			{
				$DocpartSuppliersAPI_Debug->log_error("CURL-ошибка", print_r(curl_error($curl), true) );
			}
		}
		curl_close($curl);
		$products_array = json_decode($response, true);
		for($j=0; $j<count($products_array); $j++)
		{
			$price = $products_array[$j]["price"];
			//Наценка
			$markup = $storage_options["markups"][(int)$price];
			if($markup == NULL)//Если цена выше, чем максимальная точка диапазона - наценка определяется последним элементов в массиве
			{
				$markup = $storage_options["markups"][count($storage_options["markups"])-1];
			}
			//Создаем объек товара и добавляем его в список:
			$DocpartProduct = new DocpartProduct($products_array[$j]["brandName"],
				$products_array[$j]["articleCodeCleaned"],
				$products_array[$j]["articleNameRu"],
				$products_array[$j]["stock"],
				$price + $price*$markup,
				$products_array[$j]["expectedTime"] + $storage_options["additional_time"],
				$products_array[$j]["expectedTime"] + $storage_options["additional_time"],
				NULL,
				$products_array[$j]["qtyInPackage"],
				$storage_options["probability"],
				$storage_options["office_id"],
				$storage_options["storage_id"],
				$storage_options["office_caption"],
				$storage_options["color"],
				$storage_options["storage_caption"],
				$price,
				$markup,
				2,0,0,'',null,array("rate"=>$storage_options["rate"])
				);
			if($DocpartProduct->valid == true)
			{
				array_push($this->Products, $DocpartProduct);
			}
		}
		//ЛОГ [РЕЗУЛЬТИРУЮЩИЙ ОБЪЕКТ - ОСТАТКИ]
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_supplier_handler_result("Список остатков", print_r($this->Products, true) );
		}
		$this->result = 1;
	}//~function __construct($article)
};//~class nsc_enclosure
//Настройки подключения к складу
$storage_options = json_decode($_POST["storage_options"], true);
//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
//ЛОГ - ИНИЦИАЛИЗАЦИЯ ПАРАМЕТРОВ ОБЪЕКТА
$DocpartSuppliersAPI_Debug->init_object( array("storage_id"=>$storage_options["storage_id"], "api_script_name"=>__FILE__, "api_type"=>"CURL-HTTP-XML") );
//ЛОГ - СОЗДАНИЕ ФАЙЛА ЛОГА
$DocpartSuppliersAPI_Debug->start_log();
$ob = new nsc_enclosure($_POST["article"], $storage_options);
exit(json_encode($ob));
?>