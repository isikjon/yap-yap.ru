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
$order_id = $order_item["sao_state_object"];
try {

    // Создайте URL с параметрами
    $query_params = http_build_query([
        'key' => $key,
        'developerKey' => $developer
    ]);

    $api_url = "https://api.favorit-parts.ru/ws/v1/order/". $order_id ."/?" . $query_params;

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
    print_r($curl_result);
    curl_close($ch);

    $response = json_decode($curl_result, true);

		if ($http_code !== 400) {
        $supplier_statuses = array(
        // 
            0 => array("action" => "2", "name" => "Записан"), // Ожидается поступление
            1 => array("action" => "2", "name" => "Обработан"), // Ожидается поступление
            2 => array("action" => "2", "name" => "В сборке"), // Ожидается поступление
            3 => array("action" => "2", "name" => "Собран"), // Ожидается поступление
            4 => array("action" => "2", "name" => "Отгружен"), // Ожидается поступление
            5 => array("action" => "4", "name" => "Закрыт"), // В точке выдачи
            6 => array("action" => "6", "name" => "Отменен"), // Отмена
            7 => array("action" => "6", "name" => "Приостановлен"), // Отмена
            8 => array("action" => "6", "name" => "Не выполнено"), // Отмена
        );
        //Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
    		$new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = :id;');
            $new_status_query->bindValue(':id', $supplier_statuses[$response["status"]["id"]]["action"]);        
            $new_status_query->execute();
            $new_status_record = $new_status_query->fetch(PDO::FETCH_ASSOC);            
            $new_status =  $supplier_statuses[$response["status"]["id"]]["action"];          
            

    		
    		
    		var_dump($new_status);
    

    		$date_time = date("d-m-Y H:i:s");
    		$current_date = date( "d-m-Y H:i:s" );
            $sao_message = "Номер заказа: <br />" . $order_id . "<br />Статус: " . $response["status"]["name"] . "<br />Обновлено: " . $current_date;
            $update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_message` = :sao_message WHERE `id` = :id;');
            $update_query->bindValue(':sao_message', $sao_message);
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
file_put_contents($path_script . "/info_order.log", ob_get_clean());
?>
