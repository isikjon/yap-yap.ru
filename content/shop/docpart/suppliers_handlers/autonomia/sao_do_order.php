<?php 
ob_start();

$supplier_dir = $_SERVER['DOCUMENT_ROOT'] . '/content/shop/docpart/suppliers_handlers/autonomia';

//Конфигурация
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
//Соединение с основной БД
$DP_Config = new DP_Config;//Конфигурация CMS

//Подключение к БД
try
{
	$db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
}
catch (PDOException $e) 
{
    exit("No DB connect");
}
$db_link->query("SET NAMES utf8;");

//Инициализируем переменные
$login		      = $connection_options["login"];//Логин 
$password		  = $connection_options["password"];//Пароль 
$t2_json_params   = json_decode($order_item["t2_json_params"], true); //Специальные параметры
$offer_guid = $t2_json_params['offerGuid'];//Идентификатор предложения
$count            = $order_item["count_need"];//Количество
$delivery_address = $connection_options["delivery_item"];//Адрес доставки
$delivery_type    = $connection_options["delivery_type"];//Тип доставки

$sao_result	= array();//Результат работы API
$sao_result["status"] = false;	

$sao_object = array(); //Тех параметры для SAO
$data = ""; //Время создания заказа

echo "<pre>";
echo date('Y-m-d H:i:s');
echo "</pre>";
echo "</br>";
echo "<pre>";
echo "Параметры";
echo "</pre>";
echo "</br>";
echo "<pre>";
print_r($t2_json_params);
echo "</pre>";
echo "</br>";
echo "<pre>";
print_r($connection_options);
echo "</pre>";
echo "</br>";
//******************************************************************************************************************************************************

try{
    
    if(empty($login) || empty($password)) {
            throw new Exception("Отсутствует логин или пароль. Укажите данные для подключения в настройках склада.");
        }
    if(empty($delivery_address)) {
            throw new Exception("Не указан адрес доставки");
        }
    if(empty($delivery_type)) {
            throw new Exception("Не указан тип доставки");
        }
        
        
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
        throw new Exception("Ошибка при получении токена доступа");
    }

    $headers = [
                'Content-type: application/json',
                'Authorization: Bearer '.$token,
            ];

    $orderPosition = array(
        'partCount' => $count,
        'offerGuid' => $offer_guid
    );

    $request_params = array(
        'orderPositions' => array(),
        'deliveryItemId' => $delivery_address,
        'deliveryTypeId' => $delivery_type,
        'comment' => 'Позиция '.$order_item["id"]
    ); 

    $request_params['orderPositions'][0] = array(
        'partCount' => $count,
        'offerGuid' => $offer_guid
        );

    echo "<pre>";
    print_r($request_params);
    echo "</pre>";
    echo "</br>";

    $request_params = json_encode($request_params);
    

    $ch = curl_init(); 
    curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/Order/create");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $request_params);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $result = curl_exec( $ch );
    curl_close($ch);

    $curl_result = json_decode($result, true);
    $numberPublic = $curl_result['numberPublic'];
		
    echo "<pre>";
    print_r($curl_result);
    echo "</pre>";
    echo "</br>";
    
    $request_params = array(
    'numberPublicList' => array()
    ); 

    $request_params['numberPublicList'][0] = $numberPublic;

    $request_params = json_encode($request_params);

    $ch = curl_init(); 
    curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/Order/getOrderList");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $request_params);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $result = curl_exec( $ch );
    curl_close($ch);

    $curl_result = json_decode($result, true);

    $position_id = $curl_result['orders'][0]['orderPositions'][0]['positionId'];
    $position_status_name = $curl_result['orders'][0]['orderPositions'][0]['positionStatusList'][0]['stateName'];
    echo "<pre>";
    print_r($curl_result);
    echo "</pre>";
    echo "</br>";
}
catch (Exception $e)
{
	$sao_result["status"] = false;
	$sao_result["message"] = $e->getMessage();
}

try {
	if(isset($numberPublic) && isset($position_id))
	{
		$sao_obj["numberPublic"] = $numberPublic;
		$sao_obj["positionId"] = $position_id;
		$sao_obj = json_encode($sao_obj);
		
		//Меняем SAO-Состояние
		$new_sao_state = 2; //Состояние "Заказано"
		
		//Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
		$new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = :id;');
		$new_status_query->bindValue(':id', $new_sao_state);
		$new_status_query->execute();
		$new_status_record = $new_status_query->fetch();
		$new_status = $new_status_record["status_id"];
		if((int)$new_status > 0)
		{
			//Отправляем запрос на изменение статуса позиции
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[".$order_item["id"]."]&status=".$new_status."&key=".urlencode($DP_Config->tech_key) );
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_HEADER, 0);
			$curl_result = curl_exec($ch);
			curl_close($ch);
		}

		$sao_message = "Заказ создан ". date("d-m-Y H:i:s") ."<br/>Статус позиции:" . $position_status_name;
		//Обновляем SAO-статус
		$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_state_object` = :sao_state_object, `sao_robot` = :sao_robot WHERE `id` = :id;');
		$update_query->bindValue(':sao_state', $new_sao_state);
		$update_query->bindValue(':sao_message', $sao_message);
		$update_query->bindValue(':sao_robot', 2);
		$update_query->bindValue(':sao_state_object', $sao_obj);
		$update_query->bindValue(':id', $order_item["id"]);
		
		
		if( ! $update_query->execute() )
		{
			echo date("d-m-Y H:i:s")."\n";
			echo "Ошибка обновления SAO-статуса\n";
			echo $UPDATE_SAO_STATUS."\n";
			echo "=======================================================\n";
			
			$sao_result["status"] = false;
			$sao_result["message"] = "Заказ создан, но при обновлении SAO-состояния возникли ошибки, обратитесь к инженеру поддрежки";
		}
		else
		{
			$sao_result["status"] = true;
		}
		
	} // ~if($result->success)
	else
	{
		$error_message = "Ошибка при оформлении заказа!!!";
		throw new Exception($error_message);
	}
}
catch (Exception $e)
{
	$sao_result["status"] = false;
	$sao_result["message"] = $e->getMessage();
}


file_put_contents( $supplier_dir . "/dump_do_order.log", ob_get_clean() );
?>