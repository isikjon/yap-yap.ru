<?php 
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);//Предотвратить вывод сообщений об ошибках

//Класс продукта
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartProduct.php");

//ЛОГ - ПОДКЛЮЧЕНИЕ КЛАССА
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartSuppliersAPI_Debug.php");

class etsgroup_enclosure {

    public $result;
	public $Products = array();//Список товаров

    public function __construct($article, $manufacturers, $storage_options) {
        //ЛОГ - СОЗДАНИЕ ОБЪЕКТА
		$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
        
        //Получаем данные
        $access_token = $storage_options["access_token"];
        $secret_key = $storage_options["secret_key"];
        
        //Для поля params
        $query = array("key" => $manufacturers[0]['manufacturer_id']);
        
		//Формируем подпись кодируя необходимые параметры
		$signature = md5(json_encode($query).$access_token.$secret_key);
		
		//url запроса
        $url = "https://siteapi.etsgroup.ru/offers/extGetOffers";
        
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
            $DocpartSuppliersAPI_Debug->log_api_request("Получение остатков по артикулу ".$article." и производителю ".$manufacturers[0]['manufacturer'], $url, $result, print_r(json_decode($result, true), true) );
        }
        
        $result = json_decode($result, true);
	    $result = $result['response'];

        if(!isset($result['errorMessage'])) {
            $products = $result['data'];

            foreach($products as $product) {

                //Наценка
				$markup = $storage_options["markups"][(int)$product['price']];
				if($markup == NULL)//Если цена выше, чем максимальная точка диапазона - наценка определяется последним элементов в массиве
				{
					$markup = $storage_options["markups"][count($storage_options["markups"])-1];
				}

                //Создаем объек товара и добавляем его в список:
                $DocpartProduct = new DocpartProduct(
                    $product['brand'],
                    $product['oem'],
                    $product['title'],
                    $product['rest'],
                    $product['price']*$markup,
                    $product['srok'] + $storage_options["additional_time"],
                    $product['srok'] + $storage_options["additional_time"],
                    '',
                    1,
					$storage_options["probability"],
                    $storage_options["office_id"],
                    $storage_options["storage_id"],
                    $storage_options["office_caption"],
                    $storage_options["color"],
                    $storage_options["storage_caption"],
                    $product['price'],
                    $markup,
                    2,
                    0,
                    0,
                    '',
                    NULL,
                    array("rate"=>$storage_options["rate"])
                );

                array_push($this->Products, $DocpartProduct);
            }

        }
        else
        {
            //ЛОГ - [СООБЩЕНИЕ С ОШИБКОЙ]
            if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
            {
                $DocpartSuppliersAPI_Debug->log_error("Есть ошибка", print_r($result, true) );
            }

            $this->result = 0;
            return;
        }

        //ЛОГ [РЕЗУЛЬТИРУЮЩИЙ ОБЪЕКТ - ОСТАТКИ]
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_supplier_handler_result("Список остатков", print_r($this->Products, true) );
        }
        
        $this->result = 1;
    }
}


//Настройки подключения к складу
$storage_options = json_decode($_POST["storage_options"], true);
//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
//ЛОГ - ИНИЦИАЛИЗАЦИЯ ПАРАМЕТРОВ ОБЪЕКТА
$DocpartSuppliersAPI_Debug->init_object( array("storage_id"=>$storage_options["storage_id"], "api_script_name"=>__FILE__, "api_type"=>"CURL-HTTP-JSON") );

$ob = new etsgroup_enclosure($_POST["article"], json_decode($_POST["manufacturers"], true), $storage_options);
exit(json_encode($ob));


?>