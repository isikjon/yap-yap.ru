<?php

ob_start();

$pathError		= $_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/suppliers_handlers/autotrade/do_order.log";

$sao_result = array();
$sao_params = json_decode($order_item["t2_json_params"] ,true );

$hash_auth = $connection_options["api_key"];
$contract_id = $connection_options["contract_id"];
$contract_id = str_replace("#", "_", $contract_id);
$payment_type = $connection_options["payment_type"];
$address_delivery = $connection_options["address_delivery"];

$address = "https://api2.autotrade.su/?json"; // Адрес для запроса

//Получаем список брендов
$query_string = 'data={
    "auth_key":"'. $hash_auth .'",
    "method":"createDocUnconfirmedOrder",
    "params":{
        "items":[
            {
               "article": "'. $order_item['t2_article'] .'",
               "brand": "'. $order_item['t2_manufacturer'] .'",
               "quantity_unpacked": "'. $order_item['count_need'] .'",
               "id_group_stocks": "'. $sao_params['id_group_stocks'] .'",
               "type_receipt_item":"3",
               "comment":""
            }],
        "from_basket": "2",  
        "contract_id": "'. $contract_id .'",
        "payment_type": "'. $payment_type .'",
        "comment":"",
        "address_delivery": "'. $address_delivery .'"
        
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
print_r($response);
echo "</pre>";

$response = json_decode($response, true);

if($response['code'] == 0) {
    
    foreach($response['order_numbers'] as $key => $value)
    {
        $order_number =$value;
    }
    
    foreach($response['order_code'] as $key => $value)
    {
        $order_code = $value;
    }
    
	$sao_obj = json_encode(array('order_number' => $order_number, 'order_code' => $order_code));
	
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

	$sao_message = "Заказ создан ". date("d-m-Y H:i:s") ."<br/>Номер заказа: ". json_encode($order_number, JSON_UNESCAPED_UNICODE);
	//Обновляем SAO-статус
	$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_state_object` = :sao_state_object, `sao_robot` = :sao_robot WHERE `id` = :id;');
	$update_query->bindValue(':sao_state', $new_sao_state);
	$update_query->bindValue(':sao_message', $sao_message);
	$update_query->bindValue(':sao_robot', 2);
	$update_query->bindValue(':sao_state_object', $sao_obj);
	$update_query->bindValue(':id', $order_item["id"]);
	$update_query->execute();
	
	$sao_result["status"] = true;
}
else
{
    $sao_result["status"] = false;
    $sao_result["message"] = "Ошибка. Обратитесь к специалисту для уточнения причины. ";
    
    //Отправляем запрос на изменение статуса позиции
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[".$order_item["id"]."]&status=6&key=".urlencode($DP_Config->tech_key) );
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_HEADER, 0);
	$curl_result = curl_exec($ch);
	curl_close($ch);
}

//Лог
$dump = ob_get_contents();
file_put_contents($pathError, $dump);
ob_end_clean();
?>