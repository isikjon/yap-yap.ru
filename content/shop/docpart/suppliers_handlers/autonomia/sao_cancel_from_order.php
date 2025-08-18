<?php
ob_start();

$pathError		= $_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/suppliers_handlers/autonomia/cancel_from_order.log";

// --------------------------------------------------------------------------------------
//0. Структура результата
$sao_result = array();

/*********************************************************
	* Выполнение действия 

**********************************************************/

$login		      = $connection_options["login"];//Логин 
$password		  = $connection_options["password"];//Пароль 
$sao_state_object = json_decode($order_item["sao_state_object"], true);
$numberPublic     = $sao_state_object['numberPublic'];
$position_id      = $sao_state_object['positionId'];
$count_need       = $order_item["count_need"];

echo "<pre>";
echo date('Y-m-d H:i:s');
echo "</pre>";
echo "</br>";
echo "<pre>";

try{ 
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

	$request_params = array(
		'positionId' => $position_id,
		'numberPublic' => $numberPublic,
		'partCount' => $count_need
	); 

	$request_params = json_encode($request_params);

	$ch = curl_init(); 
	curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/Position/cancel");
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

	echo "<pre>";
	echo "Результат процесса отмены позиции ";
	echo "</pre>";
	echo "</br>";
	echo "<pre>";
	print_r($curl_result);
	echo "</pre>";
	echo "</br>";
  
	if( isset($curl_result['positionId']) && isset($curl_result['numberPublic']) ) {
		
		//Отправляем запрос на изменение статуса позиции
		// $ch = curl_init();
		// curl_setopt($ch, CURLOPT_URL, $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[".$order_item["id"]."]&status=".$new_status."&key=".urlencode($DP_Config->tech_key) );
		// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		// curl_setopt($ch, CURLOPT_HEADER, 0);
		// $curl_result = curl_exec($ch);
		// curl_close($ch);
		

		$sao_result["status"] = true;

		$sao_state["numberPublic"] = $numberPublic;
		$sao_state["positionId"] = $position_id;
		$sao_state['order_cancel'] = true;

		$sao_state_obj = json_encode($sao_state);
				
		$sao_message = "Обновление ". date("d-m-Y H:i:s") ."<br/>Статус: Запрос на отмену";
		//Обновляем SAO-статус
		$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_state_object` = :sao_state_object, `sao_message` = :sao_message  WHERE `id` = :id;');
		$update_query->bindValue(':sao_state', 2);
		$update_query->bindValue(':sao_state_object', $sao_state_obj);
		$update_query->bindValue(':sao_message', $sao_message);
		$update_query->bindValue(':id', $order_item["id"]);
		$update_query->execute();
	
			
	} else {
		
		echo date("d-m-Y H:i:s")."\n";
		echo "Ошибка обновления SAO-статуса\n";
		echo mysqli_error($db_link)."\n";
		echo $UPDATE_SAO_STATUS."\n";
		echo "=======================================================\n";
		
		$sao_result["status"] = false;
		$sao_result["message"] = "Заказ не может быть отменен. Обратитесь к инженеру поддрежки";
		
	}

} catch ( Exception $e ) {
	
	$sao_result['status'] = false;
	$sao_result['message'] = $e->getMessage();
	
}

$dump = ob_get_contents();
file_put_contents($pathError, $dump);
ob_end_clean();
?>