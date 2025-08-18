<?php
ob_start();
$supplier_dir = $_SERVER['DOCUMENT_ROOT'] . '/content/shop/docpart/suppliers_handlers/abcp';

//Структура результата 
$sao_result = array();
$sao_result_message = '';

$login = $connection_options["login"];
$password = md5( $connection_options["password"] );
$subdomain = $connection_options["subdomain"];

$auth_params = http_build_query( array( 'userlogin' => $login, 
											'userpsw' => $password ));
											
$url_request = "http://{$subdomain}.public.api.abcp.ru/orders/list?{$auth_params}";

$orderIds = array();

$ordersBase = array();

if(isset($multi_order) && $multi_order === true) {
    
    foreach($order_items as $order_item) {
        
        $state_object = json_decode($order_item["sao_state_object"], true);
        $abcp_order_id = $state_object['orderId'];
        $abcp_order_position_id = $state_object['positionId'];
        
        $ordersBase[$abcp_order_id][$abcp_order_position_id] = $state_object['itemId'];
        
        if( in_array($abcp_order_id, $orderIds) == false) {
            $orderIds[] = $abcp_order_id;
        }
    }
    
} else {
    
    $state_object = json_decode($order_item["sao_state_object"], true);
    $abcp_order_id = $state_object['orderId'];
    $abcp_order_position_id = $state_object['positionId'];
        
    $ordersBase[$abcp_order_id][$abcp_order_position_id] = $state_object['itemId'];
        
    if( in_array($abcp_order_id, $orderIds) == false) {
        $orderIds[] = $abcp_order_id;
    }
}

$param_order = http_build_query(array("orders" => $orderIds));

$url_request .= "&{$param_order}";

echo "<pre>";
print_r( $url_request );
echo "</pre>";
echo "\n";

$ch = curl_init();
curl_setopt( $ch, CURLOPT_HEADER, false );
curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, true );
curl_setopt( $ch, CURLOPT_URL, $url_request );

try {
	
	$exec = curl_exec($ch);

	if (curl_errno($ch)) {
		throw new Exception ( "Ошибка curl: " . curl_errno( $ch ) );
	}

	$decode = json_decode($exec, true);

	echo "<pre>";
    print_r($decode);
    echo "</pre>";
    echo "\n";

	if (is_null($decode)) {
		throw new Exception ("Ошибка json: " . json_last_error());
	}

	if (isset($decode['errorCode']) ) {
		throw new Exception ("Ошибка от поставщика: " . $decode['errorMessage']);
	}
	
	if(!empty($decode)) {
	    
	    foreach($decode as $order_id => $order_data_positions) {
	        
	        $order_positions = $order_data_positions['positions'];
	        
	        if(!empty($order_positions)) {
	            
	            foreach($order_positions as $order_position) {
	                
	                
	                echo "<pre>";
                    print_r( $order_position );
                    echo "</pre>";
                    echo "\n";
	                
	                $order_position_id = $order_position['positionId'];
	                $order_position_status = $order_position['status'];
	                
	                $sao_message = "Обновление ". date("d-m-Y H:i:s") ."<br/>Номер заказа: {$order_id}<br />Статус позиции: {$order_position_status}";
	                
	                $itemId = isset($ordersBase[$order_id][$order_position_id]) ? $ordersBase[$order_id][$order_position_id] : null;
	                
	                if(!empty($itemId)) {
	                    
	                   	//Обновляем SAO-статус
                    	$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_message` = :sao_message  WHERE `id` = :id;');
                    	$update_query->bindValue(':sao_message', $sao_message);
                    	$update_query->bindValue(':id', $itemId);
                    	
                    	if( $update_query->execute() != true) {
                    			
                    		echo date("d-m-Y H:i:s")."\n";
                    		echo "Ошибка обновления SAO-статуса\n";
                    		echo "=======================================================\n";
                    		
                    		$sao_result_message .= "При обновлении SAO-состояния позиции ID-$itemId (заказ $order_id) возникли ошибки, обратитесь к инженеру поддержки. ";	
                    	}
                    	else
                    	{
                    	    $sao_result_message .= "Получено актуальное состояние для позиции ID-$itemId. ";
                    	}
	                }
	                else
	                {
	                    $sao_result_message .= "Ошибка ответа по заказу $order_id. Не нашли идентификатор позиции в Базе данных магазина. ";
	                }

	            }
	        }
	        else
	        {
	           $sao_result_message .= "Ошибка ответа по заказу $order_id. В ответе отсутствуют позиции. "; 
	        }
	    }
	    
	    $sao_result["status"] = true;
	    $sao_result["message"] = $sao_result_message;
	}
	else
	{
	    $sao_result_message .= "Ошибка ответа. Нет данных от поставщика. ";
	    $sao_result['status'] = false;
	}
	
} catch ( Exception $e ) {
	
	$sao_result['status'] = false;
	$sao_result['message'] = $e->getMessage();
	
}

file_put_contents( $supplier_dir . "/dump_update.log", ob_get_clean() );
?>