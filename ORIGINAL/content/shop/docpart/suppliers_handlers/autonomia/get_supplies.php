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

    foreach ($manufacturers as $manufacturer)
    {
      $article_request = array('partNumber' => $article, 'catalogName' => $manufacturer["manufacturer"]);
      $article_str = json_encode($article_request);

      $headers = [
          'Content-type: application/json',
          'Authorization: Bearer '.$token,
      ];

      $ch = curl_init(); 
      curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/Spare/search");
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
          $DocpartSuppliersAPI_Debug->log_api_request("Получение списка предложений по артикулу ".$article." и производителю ".$manufacturer["manufacturer"], "https://api.autonomia.pro/Api/Spare/search"."<br>Метод POST", $result, print_r(json_decode($result, true), true) );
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
      $offers = $curl_result['spareOffers'];

      foreach($offers as $item)
      {
        $price = $item['price'];
        //Наценка
        $markup = $storage_options["markups"][(int)$price];
        if($markup == NULL)//Если цена выше, чем максимальная точка диапазона - наценка определяется последним элементов в массиве
        {
            $markup = $storage_options["markups"][count($storage_options["markups"])-1];
        }


        $sao_data = array( 'offerGuid' => $item["offerGuid"],
					'spareId' =>$item["spareId"]);

				$sao_json = json_encode($sao_data);

        $time_to_exe = isset($item['deliveryDays']) ? $item['deliveryDays'] : 0;
        $DocpartProduct = new DocpartProduct($item['catalogName'],
					$item['partNumber'],
					$item['partName'],
					$item['partCount'],
					$price+$price*$markup,
				    $time_to_exe + $storage_options["additional_time"],
					$time_to_exe + $storage_options["additional_time"],
					$item['warehouse'],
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
					array("rate"=>$storage_options["rate"]) );
					
				        				
        if($DocpartProduct->valid)
        {
            array_push($this->Products, $DocpartProduct);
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