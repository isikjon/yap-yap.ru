<?php
header('Content-Type: text/html; charset=utf-8');
// error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

//Класс продукта
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartProduct.php");

//ЛОГ - ПОДКЛЮЧЕНИЕ КЛАССА
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/DocpartSuppliersAPI_Debug.php");

class autobodyekb_enclosure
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
        
		//ЛОГ - [СООБЩЕНИЕ] (простое сообщение в лог)
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_simple_message("Цикл по производителям");
		}
		
		$manufacturer = isset($manufacturers[0]['manufacturer']) ? urlencode($manufacturers[0]['manufacturer']) : '';
		
		$url = 'https://api-ekb.autobody.ru/api/get-article/';
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode(array(
        'login' => $login,
        'password' => $password,
        'article' => $article,
        'brand' => $manufacturer
    )));
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json'
    ));

		$curl_result = curl_exec($curl);

		//ЛОГ [API-запрос] (вся информация о запросе)
		if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
		{
			$DocpartSuppliersAPI_Debug->log_api_request("Получение остатков по артикулу ".$article." и производителю ".$manufacturer, 
			"https://api-ekb.autobody.ru/api/get-article/?login=$login&password=$password&article=$article&brand=$manufacturer", $curl_result, print_r(json_decode($curl_result, true), true) );
		}
		
		if( curl_errno($ch) )
		{
			//ЛОГ - [СООБЩЕНИЕ С ОШИБКОЙ]
			if($DocpartSuppliersAPI_Debug->suppliers_api_debug)
			{
				$DocpartSuppliersAPI_Debug->log_error("Ошибка CURL", print_r(curl_error($ch), true) );
			}
		}
		
		// завершение сеанса и освобождение ресурсов
		curl_close($ch);
		
		$response = json_decode($curl_result, true);

    if (isset($response['message']) && $response['message'] == 'Информация по товарам') {
      // Получение данных о товаре
      $article_data = $response['article_data_list'];

      // Извлечение необходимых данных
      foreach ($article_data as $key => $value) {
          $manufacturer = $value['brand'];
          $number = $value['article'];
          $name = $value['name'];
          $price = (float) $value['price'];
          $exist = (int) $value['quantity'];
          $min_order = 1;

          // Наценка
          $markup = $storage_options["markups"][$price];
          if ($markup === null) {
            $markup = end($storage_options["markups"]);
          }

          // Определение сроков поставки
          $time_to_exe = 0;

          // Создаем объект товара и добавляем его в список
          $DocpartProduct = new DocpartProduct($manufacturer,
            $number,
            $name,
            $exist,
            $price + $price * $markup,
            $time_to_exe + $storage_options["additional_time"],
            $time_to_exe + $storage_options["additional_time"],
            '',
            $min_order,
            $storage_options["probability"],
            $storage_options["office_id"],
            $storage_options["storage_id"],
            $storage_options["office_caption"],
            $storage_options["color"],
            $storage_options["storage_caption"],
            $price,
            $markup,
            2,
            0,
            0,
            '',
            '',
            array("rate" => $storage_options["rate"])
          );

          if ($DocpartProduct->valid == true) {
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
	}
};

//Настройки подключения к складу
$storage_options = json_decode($_POST["storage_options"], true);
//ЛОГ - СОЗДАНИЕ ОБЪЕКТА
$DocpartSuppliersAPI_Debug = DocpartSuppliersAPI_Debug::getInstance();
//ЛОГ - ИНИЦИАЛИЗАЦИЯ ПАРАМЕТРОВ ОБЪЕКТА
$DocpartSuppliersAPI_Debug->init_object( array("storage_id"=>$storage_options["storage_id"], "api_script_name"=>__FILE__, "api_type"=>"CURL-HTTP-JSON") );

$ob = new autobodyekb_enclosure($_POST["article"], $_POST["manufacturers"], $storage_options);
// $ob = new autobodyekb_enclosure("FDFOC11-9C0-R", "BodyParts", $storage_options);

exit(json_encode($ob));
?> 
