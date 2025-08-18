<?php 
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

//Класс продукта
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartProduct.php");

//ЛОГ - ПОДКЛЮЧЕНИЕ КЛАССА
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartSuppliersAPI_Debug.php");


class autonomia_enclosure
{
	public $result;
	public $Products = array();//Список товаров
	
	public function __construct($article, $manufacturers, $storage_options)
	{
		//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
		$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
		
		$this->result = 0;//По умолчанию
		
		/*****Учетные данные*****/
        $login = $storage_options["login"];
        $password = $storage_options["password"];
		/*****Учетные данные*****/
        
        foreach ($manufacturers as $manufacturer)
        {
            if(isset($manufacturer['params']))
            {
                $offers = $manufacturer['params'];
                
                foreach($offers as $item)
                    {
                        $price = $item['price_src'];
                        //Наценка
                        $markup = $storage_options["markups"][(int)$price];
                        if($markup == NULL)//Если цена выше, чем максимальная точка диапазона - наценка определяется последним элементов в массиве
                        {
                            $markup = $storage_options["markups"][count($storage_options["markups"])-1];
                        }
                        
                        
                        $sao_data = array( 'part' => $item);
                        
                        $sao_json = json_encode($sao_data);
                        
                        $time_to_exe = $item['delivery_time'];
                        $DocpartProduct = new DocpartProduct($item['brand_title'],
                			$item['article'],
                			$item['title'],
                			$item['quantity'],
                			$price+$price*$markup,
                		    $time_to_exe + $storage_options["additional_time"],
                			$time_to_exe + $storage_options["additional_time"],
                			$item['supplier_title'],
                			1,
                			$storage_options["probability"],
                			$storage_options["office_id"],
                			$storage_options["storage_id"],
                			$storage_options["office_caption"],
                			$storage_options["color"],
                			$storage_options["storage_caption"],
                			$price,
                			$markup ,
                			2,
                			0,
                			0,
                			'',
                			$sao_json,
                			array("rate"=>$storage_options["rate"]) 
                		);
                        			
                        		        				
                        if($DocpartProduct->valid)
                        {
                            array_push($this->Products, $DocpartProduct);
                        }
                    }
            }
            else
            {
                $auth_fields = array(
        		'login' => $login,
        		'password' => $password,
        		'article' => $article,
        		'brand_title'=> $manufacturer["manufacturer"]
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
                  $DocpartSuppliersAPI_Debug->log_api_request("Получение списка предложений по артикулу ".$article." и производителю ".$manufacturer["manufacturer"], $url."<br>Метод POST", $result, print_r(json_decode($result, true), true) );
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
                    $offers = $curl_result['parts'];
            
                    foreach($offers as $item)
                    {
                        $price = $item['price_src'];
                        //Наценка
                        $markup = $storage_options["markups"][(int)$price];
                        if($markup == NULL)//Если цена выше, чем максимальная точка диапазона - наценка определяется последним элементов в массиве
                        {
                            $markup = $storage_options["markups"][count($storage_options["markups"])-1];
                        }
                        
                        
                        $sao_data = array( 'part' => $item);
                        
                        $sao_json = json_encode($sao_data);
                        
                        $time_to_exe = $item['delivery_time'];
                        $DocpartProduct = new DocpartProduct($item['brand_title'],
                			$item['article'],
                			$item['title'],
                			$item['quantity'],
                			$price+$price*$markup,
                		    $time_to_exe + $storage_options["additional_time"],
                			$time_to_exe + $storage_options["additional_time"],
                			$item['supplier_title'],
                			1,
                			$storage_options["probability"],
                			$storage_options["office_id"],
                			$storage_options["storage_id"],
                			$storage_options["office_caption"],
                			$storage_options["color"],
                			$storage_options["storage_caption"],
                			$price,
                			$markup ,
                			2,
                			0,
                			0,
                			'',
                			$sao_json,
                			array("rate"=>$storage_options["rate"]) 
                		);
                        			
                        		        				
                        if($DocpartProduct->valid)
                        {
                            array_push($this->Products, $DocpartProduct);
                        }
                    }
                }
            }
        }

    	//ЛОГ [РЕЗУЛЬТИРУЮЩИЙ ОБЪЕКТ - ОСТАТКИ]
        if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
        {
            $DocpartSuppliersAPI_Debug->log_supplier_handler_result("Список остатков", print_r($this->Products, true) );
        }
            
        $this->result = 1;
	}//~function __construct($article)
};//~class autonomia_enclosure

//Настройки подключения к складу
$storage_options = json_decode($_POST["storage_options"], true);
//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
//ЛОГ - ИНИЦИАЛИЗАЦИЯ ПАРАМЕТРОВ ОБЪЕКТА
$DocpartSuppliersAPI_Debug->init_object( array("storage_id"=>$storage_options["storage_id"], "api_script_name"=>__FILE__, "api_type"=>"CURL-HTTP-JSON") );


$ob = new autonomia_enclosure($_POST["article"], json_decode($_POST["manufacturers"], true), $storage_options );
exit(json_encode($ob));
?>