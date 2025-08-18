<?php

ob_start();

	$supplier_dir = $_SERVER['DOCUMENT_ROOT'] . '/content/shop/docpart/suppliers_handlers/autoopt';

	$sao_result = array();
	$sao_result["status"] = false;
	$sao_result_message = "";

	try {
		$items = [];

		if(isset($multi_order) && $multi_order === true) 
		{
			foreach ($order_items as $order_item) {

				$json_params = json_decode($order_item["t2_json_params"], true);

				$items[] = [
					'code' => $json_params['code'],
					'quantity' => $order_item['count_need'],
					'comment' => $order_item['id']
				];
			}
	
		}
		else {
			$json_params = json_decode($order_item["t2_json_params"], true);

			$items[] = [
				'code' => $json_params['code'],
				'quantity' => $order_item['count_need'],
				'comment' => $order_item['id']
			];
		}

		$param_str = http_build_query(array('items' => $items));
		

		echo "<pre>";
    echo date('Y-m-d H:i:s');
    echo "</pre>";
    echo "</br>";
    echo "<pre>";
    echo "Данные";
    echo "</pre>";
    echo "</br>";
    echo "<pre>";
    echo "https://beta.autoopt.ru/api/v2/order/items";
    echo "</pre>";
    echo "</br>";
		echo "<pre>";
    print_r($param_str);
    echo "</pre>";
    echo "</br>";

		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://beta.autoopt.ru/api/v2/order/items',
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'POST',
		  CURLOPT_USERAGENT => '123',
		  CURLOPT_POSTFIELDS => $param_str,
		  CURLOPT_HTTPHEADER => array(
			'Authorization: Bearer ' . $connection_options['token'],
			'Content-Type: application/x-www-form-urlencoded',
		  ),
		));

		$response = curl_exec($curl);

		echo "<pre>";
    echo date('Y-m-d H:i:s');
    echo "</pre>";
    echo "</br>";
    echo "<pre>";
    echo "Результат";
    echo "</pre>";
    echo "</br>";
    echo "<pre>";
    print_r($response);
    echo "</pre>";
    echo "</br>";
		
		curl_close($curl);
		
		$result = json_decode($response, true);
		
		$response_status = $result['status'];
		$response_message = $result['message'];
		$response_orderId = $result['orderId'];
		$response_items = $result['items'];
		
		if ($response_status != 200)
		{
			$message = is_null($result['message']) ? $result['text'] : $result['message'];
			if (is_null($message))
				$message = 'Серверная ошибка.';
			
			throw new Exception($message);
		}
			
		//Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
		$new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = 2;');
		$new_status_query->execute();
		$new_status_record = $new_status_query->fetch();
		$new_status = $new_status_record["status_id"];
		
		//Если массовый заказ, то для каждой позиции записываем id созданного заказа и обновляем статус
		if(isset($result['items']) && !empty($result['items'])){
			foreach ($result['items'] as $result_item) 
			{
				$order_sao_id = isset($result_item['comment']) ? $result_item['comment'] : null;
				if ($new_status > 0)
				{
					//Отправляем запрос на изменение статуса позиции
					$ch = curl_init();
					curl_setopt($ch, CURLOPT_URL, $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[".$order_sao_id."]&status=".$new_status."&key=".urlencode($DP_Config->tech_key) );
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
					curl_setopt($ch, CURLOPT_HEADER, 0);
					$curl_result = curl_exec($ch);
					curl_close($ch);
				}
				
					$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = 2, `sao_robot` = 2, `sao_state_object`= :sao_state_object, `sao_message` = :sao_message WHERE `id` = :id;');
    			$update_query->bindValue(':sao_state_object', json_encode($result));
    			$update_query->bindValue(':sao_message', 'Заказано: '.date("d.m.Y H:i:s", time()));
    			$update_query->bindValue(':id', $order_sao_id);
    			
    			if( !$update_query->execute() )
					{
						$sao_result_message .= "Заказ для позиции $order_sao_id создан, но при обновлении SAO-состояния возникли ошибки, обратитесь к инженеру поддержки. ";
					}
					else
					{
						$sao_result_message .= " Заказ для позиции id-". $order_sao_id." создан.";
					}
			}
		}
		//Иначе обновляем информацию только для единственной позиции
		else {
			
			$sao_result_message .= " \n Для заказа нет данных по позициям. ";
		}
		
		$sao_result["status"] = true;
		$sao_result["message"] = $sao_result_message;
		
	}
	catch (Exception $e) {
		$sao_result["status"] = false;
		$sao_result["message"] = $e->getMessage();
	}

	file_put_contents( $supplier_dir . "/dump_do_order.log", ob_get_clean() );
	
?>