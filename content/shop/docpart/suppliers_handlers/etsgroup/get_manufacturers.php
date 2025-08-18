<?php 
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);//Предотвратить вывод сообщений об ошибках

//Класс бренда
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartManufacturer.php");

//ЛОГ - ПОДКЛЮЧЕНИЕ КЛАССА
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartSuppliersAPI_Debug.php");

class etsgroup_enclosure {

    
    public $status;
    public $ProductsManufacturers = array();

    public function __construct($article, $storage_options) {

        //ЛОГ - СОЗДАНИЕ ОБЪЕКТА
		$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
        
        //Получаем данные
        $access_token = $storage_options["access_token"];
        $secret_key = $storage_options["secret_key"];
        
        //Для поля params
        $query = array("query" => $article);
        
		//Формируем подпись кодируя необходимые параметры
		$signature = md5(json_encode($query).$access_token.$secret_key);
		
		//url запроса
        $url = "https://siteapi.etsgroup.ru/offers/extFindByNumber";
        
		//Загаловки
        $headers = array(
			"Content-Type" => "application/json"
        );
		
		//Тело запроса
		$postdata = array(
		    "accessToken"=> $access_token,
            "api_version"=> "1.3",
            "params"=>$query,
            "signature"=> $signature
		);
		
		$postdata = json_encode($postdata);
        
        $ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url );
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true );
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        $result = curl_exec($ch);

        //ЛОГ [API-запрос] (вся информация о запросе)
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_api_request("Получение списка брендов по артикулу ".$article, $url, $result, print_r(json_decode($result, true), true) );
        }

        $result = json_decode($result, true);
	    $result = $result['response'];
	    
		if(!empty($result['data'])) {
		    
            $products = $result['data'];

            foreach($products as $product) {
                $DocpartManufacturer = new DocpartManufacturer(
                    $product['brand'],
                    $product['key'],
                    $product['title'],
                    $storage_options["office_id"],
                    $storage_options["storage_id"],
                    true,
                    null
                );

                array_push($this->ProductsManufacturers, $DocpartManufacturer);
            }
        }
		else 
		{
            //ЛОГ - [СООБЩЕНИЕ С ОШИБКОЙ]
            if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
            {
                $DocpartSuppliersAPI_Debug->log_error("Есть ошибка", print_r($result, true) );
            }

            $this->status = 0;
            return;
        }
        
        //ЛОГ [РЕЗУЛЬТИРУЮЩИЙ ОБЪЕКТ - БРЭНДЫ]
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_supplier_handler_result("Список брендов", print_r($this->ProductsManufacturers, true) );
		}
	    
	    $this->status = 1;	
    }
}

//Настройки подключения к складу
$storage_options = json_decode($_POST["storage_options"], true);
//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
//ЛОГ - ИНИЦИАЛИЗАЦИЯ ПАРАМЕТРОВ ОБЪЕКТА
$DocpartSuppliersAPI_Debug->init_object( array("storage_id"=>$storage_options["storage_id"], "api_script_name"=>__FILE__, "api_type"=>"CURL-HTTP-JSON") );
//ЛОГ - СОЗДАНИЕ ФАЙЛА ЛОГА
$DocpartSuppliersAPI_Debug->start_log();

$ob = new etsgroup_enclosure($_POST["article"], $storage_options);
exit(json_encode($ob));
?>