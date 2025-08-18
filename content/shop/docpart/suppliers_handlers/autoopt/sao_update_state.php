<?php

ob_start();

	$supplier_dir = $_SERVER['DOCUMENT_ROOT'] . '/content/shop/docpart/suppliers_handlers/autoopt';

	//Структура результата 
	$sao_result = array();
	$sao_result_message = '';

	$orderIds = array();
	$orderIdsItems = array();

	if(isset($multi_order) && $multi_order === true) {

		foreach($order_items as $order_item) {
	
			$sao_state_object = json_decode($order_item["sao_state_object"], true);
	
			$orderId = isset($sao_state_object['orderId']) ? $sao_state_object['orderId'] : null;
	
			if(!empty($orderId)) {

				$orderIdsItems[$orderId][] = $order_item['id'];

				if(!in_array($orderId, $orderIds)) {
					$orderIds[] = $orderId;
				}
			}
			else {
				$sao_result_message .= "У позиции ID" . $order_item['id'] . " отсутствует номер заказа поставщика. ";
			}
		}
	}
	else
	{
		
		$sao_state_object = json_decode($order_item["sao_state_object"], true);
	
		$orderId = isset($sao_state_object['orderId']) ? $sao_state_object['orderId'] : null;
	
		if(!empty($orderId)) {
			$orderIds[] = $orderId;
			$orderIdsItems[$orderId][] = $order_item['id'];
		}
	}

	if(empty($orderIds)) {
		    
		$sao_result["status"] = false;
		$sao_result["message"] = 'Отсутствует номер заказа для отправки поставщику';
	
	} else {
		
		foreach ($orderIds as $orderId) {

			$url = 'https://beta.autoopt.ru/api/v2/order/detail/' . $orderId;
			$curl = curl_init();
		
			curl_setopt_array($curl, array(
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_USERAGENT => '123',
				CURLOPT_HTTPHEADER => array(
				'Authorization: Bearer ' . $connection_options['token'],
				'Content-Type: application/x-www-form-urlencoded',
				),
			));
		
			$response = curl_exec($curl);
		
			curl_close($curl);

			$orderData = json_decode($response, true);

			echo "Результат";
			echo "</br>";
			echo "<pre>";
			print_r($response);
			echo "</pre>";
			echo "</br>";
			echo "<pre>";
			print_r($orderData);
			echo "</pre>";
			echo "</br>";
			echo "<pre>";
			print_r($orderIdsItems);
			echo "</pre>";
			echo "</br>";
			
			$status_string = 'Номер заказа на сайте: '. $orderData['site_order_id'] . '<br>';
			$status_string .= 'Заказ создан: '. $orderData['created_at'] . '<br>';
			$status_string .= 'Статус заказа: '. $orderData['site_status_name'] . '<br>';
			
			if(isset($orderIdsItems[$orderId]) && !empty($orderIdsItems[$orderId])) {

				foreach ($orderIdsItems[$orderId] as $orderIdsItems_One_Id) {
					
					$current_date = date( "d-m-Y H:i:s" );
					$sao_message = $status_string;
					$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_message` = :sao_message WHERE `id` = :id;');
					$update_query->bindValue(':sao_message', $sao_message);
					$update_query->bindValue(':id', $orderIdsItems_One_Id);
				
				
					if( !$update_query->execute() )
					{	
						$sao_result_message .= "Не удалось обновить состояние для позиции ID-{$orderIdsItems_One_Id}, обратитесь к инженеру Docpart. ";
					}
					else
					{
						$sao_result_message .= "Получено актуальное состояние для позиции ID-{$orderIdsItems_One_Id}. ";
					}
				}
			}

		}

		$sao_result["status"] = true;
		$sao_result["message"] = $sao_result_message;
	}




	file_put_contents( $supplier_dir . "/dump_update.log", ob_get_clean() );
?>