<?php

/*ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);*/
/**
*/
ob_start();

$pathError		= $_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/suppliers_handlers/autonomia/update_state.log";

// --------------------------------------------------------------------------------------
//0. Структура результата
$sao_result = array();

/*********************************************************
	* Выполнение действия 

**********************************************************/

$login		      = $connection_options["user"];//Логин 
$password		  = $connection_options["password"];//Пароль 
$sao_state_object = json_decode($order_item["sao_state_object"], true);
$position_id = $sao_state_object['positionId'];


echo "<pre>";
echo date('Y-m-d H:i:s');
echo "</pre>";
echo "</br>";
echo "<pre>";


$auth_fields = array(
        'login' => $login,
        'password' => $password
    );

$auth_field_string = json_encode($auth_fields);

$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/api/User/authenticate");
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

$request_params = array(
    'positionId' => $position_id
); 

$request_params = json_encode($request_params);

$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/api/Position/getstatus");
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

$status_id = $curl_result['positionStatusList'][0]['stateId'];
$status_name = $curl_result['positionStatusList'][0]['stateName'];

echo "<pre>";
echo "Результат Получения Статуса позиции ";
echo "</pre>";
echo "</br>";
echo "<pre>";
print_r($curl_result);
echo "</pre>";
echo "</br>";
echo "<pre>";
echo "Текущий id статуса: ";
print_r($status_id);
echo "</pre>";
echo "</br>";
echo "<pre>";
echo "Текущий статус позиции: ";
print_r($status_name);
echo "</pre>";
echo "</br>";


try {
	if(!empty($curl_result['positionStatusList']) && isset($status_id) && isset($status_name))
	{
		 ////////////////////
		$relation_sql = "SELECT `relationship` FROM `shop_storages_statuses_relationship` WHERE storage_id = ?";		
		$relations_query = $db_link->prepare($relation_sql);
		$relations_query->execute(array($order_item["t2_storage_id"]));
		$relations_arr = $relations_query->fetchColumn();
		$relations_params = json_decode($relations_arr, true);
		
		$relations = array();
		
		foreach($relations_params as $relations_param) {
								
			$relation_info = array(
				"status_store" => $relations_param["status_store"],
				"description"  => $relations_param["description"]
			);
			
			$caption = strip_tags(trim($relations_param["status_supplier"]));
		
			$relations[$caption] = $relation_info;
		}
		////////////////////

		
		$item_state_id = $status_id;
		$item_state_name = $status_name;

		
		//ПОЛНЫЙ УСПЕХ
		//Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
	// 	$new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = :id;');
	// 	$new_status_query->bindValue(':id', $new_sao_state);
	// 	$new_status_query->execute();
	// 	$new_status_record = $new_status_query->fetch();
	// 	$new_status = $new_status_record["status_id"];

		////////////////////
		$new_status = $order_item["status"];
		$relation_field = $item_state_id;

		$current_relation_field = "";
		$caption_relation_field = trim($relation_field);
		
		if (!empty($relations[$caption_relation_field])) {
					
			$current_relation_field = $relations[$caption_relation_field];
			
			if(!empty($current_relation_field['status_store'])) $new_status = $current_relation_field['status_store'];
			
		}
		////////////////////

		if($new_status > 0 && $new_status != $order_item["status"])
		{
			//Отправляем запрос на изменение статуса позиции
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[".$order_item_id."]&status=".$new_status."&key=".urlencode($DP_Config->tech_key) );
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_HEADER, 0);
			$curl_result = curl_exec($ch);
			curl_close($ch);
		}

		$current_date = date( "d-m-Y H:i:s" );
		$sao_message = 'Обновлено состояние: '.date("d.m.Y H:i:s", time());
		$sao_message .= '<br />Статус: ' . $item_state_name;
		$sao_message .= '<br />Код статуса: ' . $item_state_id;
		$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_message` = :sao_message WHERE `id` = :id;');
		$update_query->bindValue(':sao_message', $sao_message);
		$update_query->bindValue(':id', $order_item["id"]);

		
		if( !$update_query->execute() )
		{	
			$sao_result["status"] = false;
			$sao_result["message"] = "Не удалось обновить состояние, обратитесь к инженеру Docpart";
		}
		else
		{
			$sao_result["status"] = true;
		}
		
	} // ~if($result->success)
	else
	{
		$error_message = "Ошибка при обновлении состояния";
		throw new Exception($error_message);
	}
}
catch (Exception $e)
{
	$sao_result["status"] = false;
	$sao_result["message"] = $e->getMessage();
}
	


$dump = ob_get_contents();
file_put_contents($pathError, $dump);
ob_end_clean();
?>