<?php
/**
 * Оформление заказа из корзины поставщика для autobodyekb
 */
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$path_script = $_SERVER["DOCUMENT_ROOT"] . "/content/shop/docpart/suppliers_handlers/autobodyekb";

ob_start();

$sao_result = array(
  "status" => false,
  "message" => ""
);

/***** Учетные данные *****/
$login = $connection_options["login"];
$password = $connection_options["password"];
$delivery = $connection_options["delivery"];
if ($delivery == 1) {
    $delivery = 2;
} else {
    $delivery = 1;
}
// print_r($connection_options);
/***** Учетные данные *****/
// print_r($connection_options);


try {
    // print_r($order_item);
    $curl = curl_init('https://api-ekb.autobody.ru/api/create-order/');
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode(array(
        'login' => $login,
        'password' => $password,
        'delivery' => $delivery,
        'order' => array(
            array(
                'article' => $order_item["t2_article_show"],
                'quantity' => $order_item["count_need"]
            )
        )
    )));
    curl_setopt($curl, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json'
    ));
    $curl_result = curl_exec($curl);
    // $curl_info = curl_getinfo($curl);
    curl_close($curl);

    $result = json_decode($curl_result, true);
    // {
    //     "code":"0","message": "Ok",
    //     "order_id": "12345"
    //   }

    $order_id = $result["order_id"];
    $order_id = array(
        "order_id" => $order_id
    );
    if ($result["code"] !== "0") {
        throw new Exception("Ошибка при создании заказа: " . $result["message"]);
    }

    // Меняем SAO-Состояние
    $new_sao_state = 2; // Состояние "Заказано"

    // Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
    $new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = :id;');
    $new_status_query->bindValue(':id', $new_sao_state);
    $new_status_query->execute();
    $new_status_record = $new_status_query->fetch();
    $new_status = $new_status_record["status_id"];
    if ((int)$new_status > 0) {
        // Отправляем запрос на изменение статуса позиции
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $DP_Config->domain_path . "content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[" . $order_item["id"] . "]&status=" . $new_status . "&key=" . urlencode($DP_Config->tech_key));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        $curl_result = curl_exec($ch);
        curl_close($ch);
    }

    $sao_message = "Заказ создан " . date("d-m-Y H:i:s");

    // Обновляем SAO-статус
    $update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state_object` = :order_id, `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_robot` = :sao_robot WHERE `id` = :id;');
    $update_query->bindValue(':order_id', json_encode($order_id));
    $update_query->bindValue(':sao_state', $new_sao_state);
    $update_query->bindValue(':sao_message', $sao_message);
    $update_query->bindValue(':sao_robot', 2);
    $update_query->bindValue(':id', $order_item["id"]);

    if (!$update_query->execute()) {
        throw new Exception("Ошибка обновления SAO-статуса");
    }

    // Заказ размещен успешно
    $sao_result["status"] = true;
    $sao_result["message"] = "Заказ успешно размещен.";
    // $sao_result["message"] = $result["order_id"];
} catch (Exception $e) {
    echo $e->getMessage();
    $sao_result["message"] = $e->getMessage();
}

file_put_contents($path_script . "/confirm_order_cart.log", $connection_options);
?>