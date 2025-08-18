<?php

ob_start();

$sao_result = array();

//Параметры склада из позиции:
$t2_json_params = json_decode($order_item["t2_json_params"], true);
$sao_state_object = json_decode($order_item["sao_state_object"], true);

$order_item_id = $order_item['id'];

$sao_state_result = isset($sao_state_object['result']) ? $sao_state_object['result'][0] : array();

$sao_state_orderId = null;

if(!empty($sao_state_result)) {
    $sao_state_orderId = $sao_state_result['id'];
}

$login 				= $connection_options["login"];
$key				= $connection_options["key"];

$url_request = "http://portal.moskvorechie.ru/portal.api?l={$login}&p={$key}&act=make_order_v2&oids={$sao_state_orderId}&cs=utf8";//Запрос на добавление в коризну

echo "</br>";
echo "<pre>";
echo "Адрес запроса";
echo "</pre>";
echo "</br>";
echo "<pre>";
print_r($url_request);
echo "</pre>";

try {
	
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url_request);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_HEADER, 0);

	$exec = curl_exec($ch);//Выполняем
	
		echo "</br>";
    echo "<pre>";
    echo "Результат";
    echo "</pre>";
    echo "</br>";
    echo "<pre>";
    print_r($exec);
    echo "</pre>";
	
	if ( ! $exec ) {
		
		var_dump($url_request);
		throw new Exception("Ошибка curl: " . curl_errno($ch));
		
	}
	
	curl_close($ch);
	
	
	
	$decode = json_decode($exec, true);
	
		echo "</br>";
    echo "<pre>";
    echo "Результат обработанный";
    echo "</pre>";
    echo "</br>";
    echo "<pre>";
    print_r($decode);
    echo "</pre>";
	
	if ( !$decode ) {
		throw new Exception("Ошибка json: " . json_last_error());
	}
	
	$action_result = $decode['result'];
	$action_result_item	= $action_result[0];
	
	if(isset($action_result['msg'])) {
	    throw new Exception($action_result['msg']);
	}
	
	$SQL = "
	UPDATE 
		`shop_orders_items` 
	SET 
		`sao_message` = ?
	WHERE 
		`id` = ?;
	";
	
	if(isset($action_result_item['id']) && !empty($action_result_item['id'])) {

		//Записываем данные в позицию (строку ответа от поставщика и отображаемый комментарий)
		if ( ! $db_link->prepare($SQL)->execute( array("Заказ: {$action_result_item['id']}<br/> Статус: {$action_result_item['status_txt']} <br/> Код статуса: {$action_result_item['status_id']} <br/> Обновлено: ".date("d.m.Y H:i:s", time())." <br/>", $order_item_id) ) )
		{	
			$error = "Позиция заказана, но произошёл сбой при обновлении sao-статуса!";
			throw new Exception($error);	
		}
		
		$sao_result["status"] = true;
	}

	
} catch (Exception $e) {
	
	echo  "\n" . $e->getMessage() . "\n";
	
	$sao_result["status"] = false;
	$sao_result["message"] = $e->getMessage();
	
}

$bufer = ob_get_contents();
ob_end_clean();

$f = fopen($_SERVER["DOCUMENT_ROOT"] . "/content/shop/docpart/suppliers_handlers/moskvorechie/sao_update_state.log", 'w');
fwrite($f, $bufer."\n");
fclose($f);


?>