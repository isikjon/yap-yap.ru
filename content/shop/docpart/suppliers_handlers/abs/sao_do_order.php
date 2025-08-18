<?php
/**
 * Оформление заказа у поставщика
 */

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$path_script = $_SERVER["DOCUMENT_ROOT"] . "/content/shop/docpart/suppliers_handlers/abs";

ob_start();

$sao_result = array(
    "status" => false,
    "message" => ""
);
 
/***** Учетные данные *****/
$login = $connection_options["user"];
$password = $connection_options["password"];
$ua_id = $connection_options["ua_id"];//ID договора
/***** Учетные данные *****/

$hash = mb_strtolower(md5($login . mb_strtolower(md5($password), 'utf-8')), 'utf-8');

$url = "https://absel.ru/api-get_user_context?auth=".$hash."&format=json";
try {
    $ch = curl_init();
    // установка URL и других необходимых параметров
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    // загрузка страницы и выдача её браузеру
    $curl_result = curl_exec($ch);
    // завершение сеанса и освобождение ресурсов
    curl_close($ch);

    $curl_result = json_decode($curl_result, true);
    $uda_id = $curl_result['user_delivery_addresses'][0]['uda_id'];// ID адреса доставки

} catch (Exception $e) {
    echo $e->getMessage();
    $sao_result["message"] = $e->getMessage();
}


//https://absel.ru/api-create_order?auth=4177ead1a326679b445aea7ebeb76068&dt_id=1&ua_id=15514&uda_id=33823&prods[103110]=2&prods[10003551]=3&desc=Примечание+к+заказу&p_desc[103110]=Примечание+к+позиции&initial_price[103110]=284&format=json
$url = "https://absel.ru/api-create_order";

$json_options = json_decode($order_item["t2_json_params"], true);

$Qty = $order_item["count_need"];

$prodId = $json_options["value"]["product_id"];

try {
    $ch = curl_init();  
    // Создаем URL с параметрами
    $url_with_params = $url . '?auth=' . $hash . '&dt_id=2&ua_id=' . $ua_id . '&uda_id=' . $uda_id . '&prods[' . $json_options["value"]["product_id"] . ']=' . $Qty . '&desc=Примечание+к+заказу&p_desc[' . $json_options["value"]["product_id"] . ']=Примечание+к+позиции&initial_price[' . $json_options["value"]["product_id"] . ']=' . $json_options["value"]["price"] . '&format=json';
    echo "URL: " . $url_with_params;
    curl_setopt($ch, CURLOPT_URL, $url_with_params);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPGET, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $response = curl_exec($ch);
    curl_close($ch);

    $response = json_decode($response, true);

		echo "<pre>";
    print_r($response);
		echo "</pre>";

    if (!empty($response) && isset($response['status'])) {
        if ($response['status'] === "OK") {

            // Обработка успешного заказа
            $order_data = $response['data'][$prodId];
            if (isset($order_data['status']['code']) && $order_data['status']['code'] === 0) {
                // Товар успешно добавлен в заказ
                $new_sao_state = 2; //Состояние "Заказано"

                //Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
                $new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = :id;');
                $new_status_query->bindValue(':id', $new_sao_state);
                $new_status_query->execute();
                $new_status_record = $new_status_query->fetch();
                $new_status = $new_status_record["status_id"];
                if((int)$new_status > 0)
                {
                    //Отправляем запрос на изменение статуса позиции
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[".$order_item["id"]."]&status=".$new_status."&key=".urlencode($DP_Config->tech_key) );
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    curl_setopt($ch, CURLOPT_HEADER, 0);
                    $curl_result = curl_exec($ch);
                    curl_close($ch);
                }

                $sao_message = "Заказ создан ". date("d-m-Y H:i:s") . "<br>ИД заказа: " . $order_data['order_id'];
                //Обновляем SAO-статус
                $update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_state_object` = :sao_state_object, `sao_robot` = :sao_robot WHERE `id` = :id;');
                //$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_robot` = :sao_robot WHERE `id` = :id;');
                $update_query->bindValue(':sao_state', $new_sao_state);
                $update_query->bindValue(':sao_message', $sao_message);
                $update_query->bindValue(':sao_robot', '');
                
                //Записать orderid
                $update_query->bindValue(':sao_state_object', $order_data['order_id']);
                $update_query->bindValue(':id', $order_item["id"]);

                print_r("Query: " . $update_query->queryString);
                if (!$update_query->execute()) {
                    throw new QueryException("Позиция заказана у поставщика, но произошёл сбой при смене SAO-Состояния!");
                }

                $sao_result["status"] = true;
                $sao_result["message"] = "Товар успешно добавлен в заказ. Номер заказа: " . $order_data['order_id'];
            } else {
                $sao_result["status"] = false;
                $sao_result["message"] = "Товар не был успешно добавлен в заказ: " . $order_data['status']['description'];
            }
        } else {
            // Обработка неудачного заказа
            $sao_result["status"] = false;
            $sao_result["message"] = "Некоторые позиции не могут быть заказаны. Заказ не произведён. Исправьте ошибки и повторите. " . $response['data'][$prodId]['status']['description'];
        }
    } else {
        $sao_result["status"] = false;
        $sao_result["message"] = "Не удалось получить данные";
    }
} catch (Exception $e) {
    echo $e->getMessage();
    $sao_result["message"] = $e->getMessage();
}
file_put_contents($path_script . "/do_order.log", ob_get_clean());
?>
