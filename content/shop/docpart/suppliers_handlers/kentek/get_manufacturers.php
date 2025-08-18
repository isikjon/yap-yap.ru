<?php 
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);//Предотвратить вывод сообщений об ошибках

require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");

//Класс бренда
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartManufacturer.php");


//ЛОГ - ПОДКЛЮЧЕНИЕ КЛАССА
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartSuppliersAPI_Debug.php");


class kentek_enclosure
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
    		'password' => $password,
    		'article' => $article
    		);
    		
    	$params = http_build_query($auth_fields);
        $url = "https://kentek.ru/api/search/?".$params;
        
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    
        $result = curl_exec( $ch );
        $curl_result = json_decode($result, true);

		//ЛОГ [API-запрос] (вся информация о запросе)
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_api_request("Получение списка брендов по артикулу ".$article, $url."<br>Метод GET", $result, print_r(json_decode($result, true), true) );
		}
		
		if(curl_errno($ch))
		{
			//ЛОГ - [СООБЩЕНИЕ С ОШИБКОЙ]
			if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
			{
				$DocpartSuppliersAPI_Debug->log_error("CURL-ошибка", print_r(curl_error($ch), true) );
			}
		}
		
        if($curl_result['result'] != 'error')
        {
            if($curl_result['result'] == 'parts')
            {
                $manufacturers = $curl_result['parts'];
                $manufacturer = $manufacturers[0]['brand_title'];
                
                $DocpartManufacturer = new DocpartManufacturer($manufacturer,
                	0,
                	'',
                	$storage_options["office_id"],
                	$storage_options["storage_id"],
                	true,
                	$manufacturers
                );
                
                
                array_push($this->ProductsManufacturers, $DocpartManufacturer);
            }
            else
            {
                $manufacturers = $curl_result['catalogs'];
                
                foreach($manufacturers as $manufacturer)
                {
                    $DocpartManufacturer = new DocpartManufacturer($manufacturer,
                    	0,
                    	'',
                    	$storage_options["office_id"],
                    	$storage_options["storage_id"],
                    	true
                    );
                    
                    
                    array_push($this->ProductsManufacturers, $DocpartManufacturer);
        		}
            }
            
    		
    
    		$this->status = 1;
    		
    		//ЛОГ [РЕЗУЛЬТИРУЮЩИЙ ОБЪЕКТ - БРЭНДЫ]
    		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
    		{
    			$DocpartSuppliersAPI_Debug->log_supplier_handler_result("Список брендов", print_r($this->ProductsManufacturers, true) );
		    }
        }
		
	}//~function __construct($article)
};//~class kentek_enclosure



//Настройки подключения к складу
$storage_options = json_decode($_POST["storage_options"], true);
//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
//ЛОГ - ИНИЦИАЛИЗАЦИЯ ПАРАМЕТРОВ ОБЪЕКТА
$DocpartSuppliersAPI_Debug->init_object( array("storage_id"=>$storage_options["storage_id"], "api_script_name"=>__FILE__, "api_type"=>"CURL-HTTP-JSON") );
//ЛОГ - СОЗДАНИЕ ФАЙЛА ЛОГА
$DocpartSuppliersAPI_Debug->start_log();


$ob = new kentek_enclosure($_POST["article"], $storage_options );
exit(json_encode($ob));
?>



