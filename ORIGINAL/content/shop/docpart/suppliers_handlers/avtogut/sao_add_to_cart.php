<?php
/**
 * Добавление позиции в корзину поставщика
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
 
$json_options = json_decode($order_item["t2_json_params"], true);

$Code = $json_options["code"];
$sid = $json_options["sid"];
$Qty = $order_item["count_need"];
$price = $json_options["price"];

// Prepare the request body
$request_data = array(
    "items" => array(
        array(
            "id" => $sid,
            "code" => $Code,
            "price" => $price,
            "amount" => $Qty
        )
    )
);

try {

    $url = "https://ws.shop.avtogut.ru/v2/basket";

    $headers = [
        'Accept: application/json',
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $execute = curl_exec($ch);

    if (curl_errno($ch)) {
        var_dump(curl_errno($ch));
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

    // Check response for errors
    foreach ($response["data"] as $item) {
        if ($item["result"] === 1) {
          $basket_id = $response['data']['basketId'];
          $resp_id = $response['data']['id'];
          //Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
          $new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = 6;');
          $new_status_query->execute();
          $new_status_record	= $new_status_query->fetch();
          $new_status = (int)$new_status_record["status_id"];

          if($new_status > 0) {
            //Отправляем запрос на изменение статуса позиции
            $ch = curl_init();
            $url = $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[{$order_item["id"]}]&status={$new_status}&key=".urlencode($DP_Config->tech_key);

            curl_setopt( $ch, CURLOPT_URL, $url );
            curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
            curl_setopt( $ch, CURLOPT_HEADER, 0 );
            $execute = curl_exec( $ch );

            curl_close( $ch );
          }

          $date_time = date("d-m-Y H:i:s");
          $update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_robot` = :sao_robot, `sao_state_object` = :sao_state_object, `sao_message` = :sao_message WHERE `id` = :id;');
          $update_query->bindValue(':sao_state', 6);
          $update_query->bindValue(':sao_robot', 1);
          $update_query->bindValue(':sao_state_object', json_encode($response['data']));
          $update_query->bindValue(':sao_message', 'Позиция добавлена в корзину<br/> '.$date_time);
          $update_query->bindValue(':id', $order_item["id"]);

          var_dump($cartResponse);
          if( ! $update_query->execute() ) {
            throw new QueryException( "Позиция добавлена в корзину поставщика, но произошёл сбой при смене SAO-Состояния!" );
          }

          //---------Успешно---------//
          $sao_result["status"] = true;
          $sao_result["message"] = "";
          //---------Успешно---------//
        } else {

            $sao_result["message"] = "Ошибка: " . implode(", ", $item["messages"]);

        }
    }

} catch (Exception $e) {
    echo $e->getMessage();
    $sao_result["message"] = $e->getMessage();
}
file_put_contents($path_script . "/add_cart.log", ob_get_clean());
?>
