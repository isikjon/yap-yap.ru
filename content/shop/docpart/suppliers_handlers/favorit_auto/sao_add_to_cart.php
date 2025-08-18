<?php
/**
 * Добавление позиции в корзину поставщика
 */

$path_script = $_SERVER["DOCUMENT_ROOT"] . "/content/shop/docpart/suppliers_handlers/favorit_auto";

ob_start();

$sao_result = array(
    "status" => false,
    "message" => ""
);

/***** Учетные данные *****/
$key = urlencode($connection_options["key"]);
$developer = "20AE1C18-9201-4028-A25F-CCA2A6F6F541";
/***** Учетные данные *****/

$json_options = json_decode($order_item["t2_json_params"], true);

$goods = $json_options["goodsID"];
$Qty = $order_item["count_need"];
$Comment = ''; 
$warehouseGroup = $order_item["t2_storage"];

try {
    // Проверьте наличие обязательных параметров
    if (empty($goods) || empty($Qty) || empty($warehouseGroup)) {
        throw new Exception("Отсутствуют обязательные параметры.");
    }

    // Создайте URL с параметрами
    $query_params = http_build_query([
        'key' => $key,
        'goods' => $goods,
        'count' => $Qty,
        'warehouseGroup' => $warehouseGroup,
        'comment' => $Comment,
        'developerKey' => $developer
    ]);

    $api_url = "http://api.favorit-parts.ru/ws/v1/cart/add/?" . $query_params;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $curl_result = curl_exec($ch);
    
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Получаем код ответа HTTP

    if (curl_errno($ch)) {
        curl_close($ch);
        throw new Exception("Ошибка запроса к сервису!\n" . curl_error($ch));
    }

    curl_close($ch);

    if ($http_code !== 400) {
        //Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
    		$new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = 6;');
    		$new_status_query->execute();
     		$new_status_record	= $new_status_query->fetch();
    		$new_status 		= (int)$new_status_record["status_id"];
    		
				echo "<pre>";
    		print_r($new_status_record);
				echo "</pre>";
    
    		if($new_status > 0) {
    			//Отправляем запрос на изменение статуса позиции
    			$ch = curl_init();
    			$url = $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[{$order_item["id"]}]&status={$new_status}&key=".urlencode($DP_Config->tech_key);
    
    			curl_setopt( $ch, CURLOPT_URL, $url );
    			curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
    			curl_setopt( $ch, CURLOPT_HEADER, 0 );
    			$execute = curl_exec( $ch );
    			
					echo "<pre>";
					print_r($execute);
					echo "</pre>";
    			
    			curl_close( $ch );
    		}
    		$date_time = date("d-m-Y H:i:s");
    		$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_state_object` = :sao_state_object, `sao_robot` = :sao_robot, `sao_message` = :sao_message WHERE `id` = :id;');
    		$update_query->bindValue(':sao_state', 6);
    		$update_query->bindValue(':sao_state_object', '');
            $update_query->bindValue(':sao_robot', 1);  
    		$update_query->bindValue(':sao_message', 'Позиция добавлена в корзину<br/> '.$date_time);
    		$update_query->bindValue(':id', $order_item["id"]);
    		
    		
    		if( ! $update_query->execute() ) {
    			throw new QueryException( "Позиция добавлена в корзину поставщика, но произошёл сбой при смене SAO-Состояния!" );
    		}
    		//---------Успешно---------//
    		$sao_result["status"] = true;
    		$sao_result["message"] = "";
    		//---------Успешно---------//
    } else {
        throw new Exception("Ошибка ответа сервера. Код ответа: $http_code");
    }
} catch (Exception $e) {
    echo $e->getMessage();
    $sao_result["message"] = $e->getMessage();
}
file_put_contents($path_script . "/add_cart.log", ob_get_clean());
?>
