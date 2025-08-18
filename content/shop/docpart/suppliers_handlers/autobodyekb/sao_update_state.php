<?php
/**
 * Добавление позиции в корзину поставщика
 */

$path_script = $_SERVER["DOCUMENT_ROOT"] . "/content/shop/docpart/suppliers_handlers/autobodyekb";

ob_start();

$sao_result = array(
  "status" => false,
  "message" => ""
);

/***** Учетные данные *****/
$login = $connection_options["login"];
$password = $connection_options["password"];
/***** Учетные данные *****/

$order_js_object = $order_item["sao_state_object"]; 
$order_object = json_decode($order_js_object, true);
$order_id = $order_object["order_id"];

try {
    $curl = curl_init('https://api-ekb.autobody.ru/api/order-details/');
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode(array(
        'login' => $login,
        'password' => $password,
        'order_id' => $order_id
    )));
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json'
    ));
    $curl_result = curl_exec($curl);
    curl_close($curl);

    $result = json_decode($curl_result, true);

    $order_items = $result["order_items"];
    $order_items = $order_items[0];
    $current_date = date( "d-m-Y H:i:s" );

    $sao_message = "Номер заказа: " . $order_id . "<br />Статус: " . $order_items["name_status"] . "<br />Обновлено: " . $current_date;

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


} catch (Exception $e) {
    echo $e->getMessage();
    $sao_result["message"] = $e->getMessage();
}
file_put_contents($path_script . "/info_order.log", ob_get_clean());
?>
