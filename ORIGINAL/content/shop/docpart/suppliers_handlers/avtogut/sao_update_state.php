<?php
/**
 * Проверить состояние заказа
 */

$path_script = $_SERVER["DOCUMENT_ROOT"] . "/content/shop/docpart/suppliers_handlers/avtogut";

ob_start();

$sao_result = array(
    "status" => false,
    "message" => ""
);

/***** Учетные данные *****/
$token = $connection_options["token"];
/***** Учетные данные *****/

$state_object = json_decode($order_item["sao_state_object"], true);

$url = "https://ws.shop.avtogut.ru/v2/position?id={$state_object['id']}";

try {
    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $execute = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        throw new Exception("Ошибка запроса к сервису!\n" . curl_errno($ch));
    }

    curl_close($ch);

    $response = json_decode($execute, true);

    if (!$response) {
        throw new Exception("Ошибка разбора ответа от сервиса!\n" . json_last_error());
    }

		echo "<pre>";
		print_r($response);
		echo "</pre>";

    if (!empty($response['data'])) {
        $action_status = $response['data'][0]['state_id'];
        $action_name = $response['data'][0]['state'];
        $date_time = date("d-m-Y H:i:s");

        $update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_message` = :sao_message WHERE `id` = :id;');
        // $update_query->bindValue(':sao_state', $action_status);
        $update_query->bindValue(':sao_message', 'Статус "'.$action_name.'" <br/>Обновлено в последний раз: '.$date_time);
        $update_query->bindValue(':id', $order_item["id"]);

        if (!$update_query->execute()) {
            throw new QueryException("Позиция обновлена, но произошёл сбой при обновлении SAO-Состояния!");
        }

        // Update SAO result
        $sao_result["status"] = true;
        $sao_result["message"] = "Статус '".$action_name."' успешно обновлен.";
    } else {
        throw new Exception("Ответ от сервиса не содержит данных о состоянии.");
    }

} catch (Exception $e) {
    echo $e->getMessage();
    $sao_result["message"] = $e->getMessage();
}

file_put_contents($path_script . "/state_order.log", ob_get_clean());
?>
