<?php
header('Content-Type: text/html; charset=utf-8');

error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);//Предотвратить вывод сообщений об ошибках

//Класс бренда
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartProduct.php");


//ЛОГ - ПОДКЛЮЧЕНИЕ КЛАССА
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartSuppliersAPI_Debug.php");

class mrsv_enclosure
{
	public $status;
	
	public $Products = array();//Список товаров
	
	public function __construct($article, $storage_options)
	{
		//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
		$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
		
		$this->result = 0;//По умолчанию
		
		/*****Учетные данные*****/
        $api_key = $storage_options["key"];
		/*****Учетные данные*****/
        
		
        // --------------------------------------------------------------------------------------
        //Делаем запрос товаров по артикулу
        $curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://market.mrsv.ru/api/search/?s='.$article.'&api_key=' . $api_key,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'GET',
		  CURLOPT_SSL_VERIFYPEER => false,
		  CURLOPT_SSL_VERIFYHOST => false
		));
		
		$response = curl_exec($curl);
		
		//ЛОГ [API-запрос] (вся информация о запросе)
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_api_request("Получение товаров", 'https://market.mrsv.ru/api/search/?s='.$article.'&api_key=' . $api_key, $response, print_r(json_decode($response, true), true) );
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
		
		
		$url = 'https://market.mrsv.ru/api/product/allinfo/?api_key='.$api_key.'&id=';
		$result = json_decode($response);
		
		$products_sub = [];
		
		foreach ($result as $products)
			foreach ($products as $product)
			{
				$curl = curl_init();
				
				curl_setopt_array($curl, array(
				  CURLOPT_URL => $url . $product->id,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => 'GET',
				  CURLOPT_SSL_VERIFYPEER => false,
				  CURLOPT_SSL_VERIFYHOST => false
				));

				$response = curl_exec($curl);
				curl_close($curl);
				
				$newProduct = json_decode($response)->allinfo[0];
				
				$products_sub[] = $newProduct;
				
				$price = (float)$newProduct->price;
			
			
				//Наценка
				$markup = $storage_options["markups"][(int)$price];
				if($markup == NULL)//Если цена выше, чем максимальная точка диапазона - наценка определяется последним элементов в массиве
				{
					$markup = $storage_options["markups"][count($storage_options["markups"])-1];
				}
				$time_to_exe = 0;
				$time_arrive = new DateTime( $product->shipment );//Время поступления
				$time_now = new DateTime();
				$time_now->setTime( 0, 0 ); //Устанавливаем 00:00
				$time_interval = $time_arrive->diff( $time_now ); //Разница между датой поступления и текущей датой.
				$time_to_exe = $time_interval->days; //Получаем дни (int)
				
				//Создаем объек товара и добавляем его в список:
				$DocpartProduct = new DocpartProduct($newProduct->manufacturer,
					$newProduct->number,
					$newProduct->name,
					$newProduct->quantity,
					$price + $price*$markup,
					$time_to_exe + $storage_options["additional_time"] ,
					$time_to_exe + $storage_options["additional_time"],
					"",
					1,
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
        $this->result = 1;
		
		
		//ЛОГ [РЕЗУЛЬТИРУЮЩИЙ ОБЪЕКТ - ОСТАТКИ]
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_supplier_handler_result("Список остатков", print_r($products_sub, true) );
		}
		//ЛОГ [РЕЗУЛЬТИРУЮЩИЙ ОБЪЕКТ - ОСТАТКИ]
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_supplier_handler_result("Список остатков (есть цена и количество)", print_r($this->Products, true) );
		}
	}//~function __construct($article)
};//~class mxgroup_enclosure



//Настройки подключения к складу
$storage_options = json_decode($_POST["storage_options"], true);
//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
//ЛОГ - ИНИЦИАЛИЗАЦИЯ ПАРАМЕТРОВ ОБЪЕКТА
$DocpartSuppliersAPI_Debug->init_object( array("storage_id"=>$storage_options["storage_id"], "api_script_name"=>__FILE__, "api_type"=>"CURL-HTTP-JSON") );
//ЛОГ - СОЗДАНИЕ ФАЙЛА ЛОГА
$DocpartSuppliersAPI_Debug->start_log();


$ob = new mrsv_enclosure($_POST["article"], $storage_options);
exit(json_encode($ob));
?>