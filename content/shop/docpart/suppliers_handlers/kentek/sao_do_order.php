<?php

/*ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);*/


ob_start();

$pathError		= $_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/suppliers_handlers/kentek/do_order.log";

// --------------------------------------------------------------------------------------
//0. Структура результата
$sao_result = array();

/*********************************************************
	* Выполнение действия 

**********************************************************/

$jsonParams = json_decode($order_item["t2_json_params"], true);
$login = $connection_options["login"];
$password = $connection_options["password"];
$part[] = $jsonParams['part'];

$postfields = array('parts' => $part);

$auth_fields = array(
	'login' => $login,
	'password' => $password
);

$params = http_build_query($auth_fields);
$url = "https://kentek.ru/api/order/?".$params;

echo "<pre>";
echo date('Y-m-d H:i:s');
echo "</pre>";
echo "</br>";
echo "<pre>";
echo "Данные для запроса:";
echo "</pre>";
echo "</br>";
echo "<pre>";
print_r($url);
echo "</pre>";
echo "</br>";
echo "<pre>";
print_r($postfields);
echo "</pre>";
echo "</br>";

$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postfields));
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

$response = curl_exec($ch);

curl_close($ch);

$answer = json_decode( $response, true );


echo "<pre>";
echo "Результат";
echo "</pre>";
echo "</br>";
echo "<pre>";
print_r($answer);
echo "</pre>";
echo "</br>";


if($answer['result'] != 'error' && !isset($answer['error'])) 
{
	//Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
	$new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = :id;');
	$new_status_query->bindValue(':id', 2);
	
	if ( ! $new_status_query->execute() )
		throw new Exception( "Товар заказан у поставщика, но произошёл сбой при смене статуса позиции!" );

	$new_status_record = $new_status_query->fetch();
	$new_status = $new_status_record["status_id"];

	if( $new_status > 0 ) 
	{
		//Отправляем запрос на изменение статуса позиции
		$ch = curl_init();

		$url = $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[".$order_item["id"]."]&status={$new_status}&key=".urlencode($DP_Config->tech_key);
		curl_setopt( $ch, CURLOPT_URL, $url );
		curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
		curl_setopt( $ch, CURLOPT_HEADER, 0 );
		$execute = curl_exec( $ch );
		curl_close( $ch );
	}
	
	$orderId = [];
	$orderId["order_id"] = $answer['order_id'];
	$state_object = json_encode( $orderId );
	
	$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_state_object` = :sao_state_object WHERE `id` = :id;');
	$update_query->bindValue(':sao_state', 2);
	$update_query->bindValue(':sao_message', 'Товар заказан у поставщика<br />Номер заказа: ' . $answer['order_id']);
	$update_query->bindValue(':sao_state_object', $state_object);
	$update_query->bindValue(':id', $order_item["id"]);
		
	if( ! $update_query->execute() ) 
	{
		throw new Exception( "Товар заказан у поставщика, но произошёл сбой при смене SAO-Состояния!" );
	}

	$sao_result["status"] = true;
	$sao_result["message"] = "";
}


$dump = ob_get_contents();
file_put_contents($pathError, $dump);
ob_end_clean();
?>