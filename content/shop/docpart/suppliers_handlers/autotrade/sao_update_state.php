<?php

ob_start();

$pathError		= $_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/suppliers_handlers/autotrade/upd_state.log";

$sao_result = array();
$sao_state_object = json_decode($order_item["sao_state_object"] ,true );

$hash_auth = $connection_options["api_key"];
$order_number = $sao_state_object['order_number'];

$address = "https://api2.autotrade.su/?json"; // Адрес для запроса

//Получаем список брендов
$query_string = 'data={
    "auth_key":"'. $hash_auth .'",
    "method":"getOrdersItems",
    "params":{
        "number":"'.$order_number.'",
        "page": "1",  
        "limit": "2"
    }}';

echo "<pre>";
echo date('Y-m-d H:i:s');
echo "</pre>";
echo "</br>";
echo "Запрос:";
echo "<pre>";
print_r($query_string);
echo "</pre>";
echo "</br>";
echo "<pre>";

$ch = curl_init($address);
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $query_string);
$response = curl_exec($ch);

echo "Ответ:";
echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";

$response = json_decode($response, true);

if($response['code'] == 0) {
    
    foreach($response['items'] as $key => $value)
    {
        $order = $value[0];
    }
    
    $order_obj = $order['order'];
    $order_number_answered = $order_obj['number'];
    
    $status_obj = $order['status'];
    $status_id = $status_obj['id'];
    $status_name = $status_obj['name'];
	
	$current_date = date( "d-m-Y H:i:s" );
	$sao_message = "Номер заказа: <br />" . $order_number_answered . "<br />ID Статуса: " . $status_id . "<br />Статус: " . $status_name . "<br />Обновлено: " . $current_date;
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
}
else
{
    $sao_result["status"] = false;
    $sao_result["message"] = "Ошибка. Обратитесь к специалисту для уточнения причины. ";
}

//Лог
$dump = ob_get_contents();
file_put_contents($pathError, $dump);
ob_end_clean();
?>