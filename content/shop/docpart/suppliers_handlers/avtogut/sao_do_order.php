<?php
/**
 * Оформление заказа у поставщика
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

$url = "https://ws.shop.avtogut.ru/v2/order";

$state_object = json_decode($order_item["sao_state_object"], true);

$request_data = array(
    "items" => array($state_object[0]['basket_id']),
);

try {
    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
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

    if (!empty($response)) {
      //Меняем SAO-Состояние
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

      $sao_message = "Заказ создан ". date("d-m-Y H:i:s");
      //Обновляем SAO-статус
      //$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_state_object` = :sao_state_object, `sao_robot` = :sao_robot WHERE `id` = :id;');
      $update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_robot` = :sao_robot WHERE `id` = :id;');
      $update_query->bindValue(':sao_state', $new_sao_state);
      $update_query->bindValue(':sao_message', $sao_message);
      $update_query->bindValue(':sao_robot', 2);
      //$update_query->bindValue(':sao_state_object', json_encode($result));
      $update_query->bindValue(':id', $order_item["id"]);


      if( ! $update_query->execute() )
      {
        echo date("d-m-Y H:i:s")."\n";
        echo "Ошибка обновления SAO-статуса\n";
        echo "=======================================================\n";

        $sao_result["status"] = false;
        $sao_result["message"] = "Заказ создан, но при обновлении SAO-состояния возникли ошибки, обратитесь к инженеру поддрежки";
      }
      else
      {
        $sao_result["status"] = true;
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
