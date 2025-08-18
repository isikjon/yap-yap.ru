<?php
/**
 * Оформление заказа из корзины поставщика для trinity-parts.ru
 */
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$path_script = $_SERVER["DOCUMENT_ROOT"] . "/content/shop/docpart/suppliers_handlers/trinity_parts";

ob_start();

$sao_result = array(
    "status" => false,
    "message" => ""
);

/***** Учетные данные *****/
$login = $connection_options["login"];
$password = $connection_options["password"];
$ClientCode = $connection_options["сlient_сode"];
/***** Учетные данные *****/

try {
    // Подключение класса TrinityPartsWS
    require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/suppliers_handlers/trinity_parts/TrinityPartsWS.php");

    // Создание экземпляра класса TrinityPartsWS
    $ws = new TrinityPartsWS($ClientCode);

    // Получение списка товаров в корзине
    $cartGoods = $ws->getCart();

		echo "<pre>";
    print_r($cartGoods);
		echo "</pre>";

    // Поиск товара по артикулу в корзине
    $articleToFind = $order_item["t2_article_show"];
    $itemsToOrder = 0;

    foreach ($cartGoods['data'] as $item) {
        if ($item['code'] === $articleToFind) {
            $itemsToOrder = $item['id']; // Use [] to append to the array
        }
    }

    if (empty($itemsToOrder)) {
        throw new Exception("Товар с артикулом {$articleToFind} не найден в корзине.");
    }

    $checkCart = $ws->checkCart(array($itemsToOrder));

		echo "<pre>";
    print_r($checkCart);
		echo "</pre>";

    // Размещение заказа из корзины на основе выбранных товаров $result = $ws->sendToOrder(array('91648004'));
    $orderNumber = $ws->sendToOrder(array($itemsToOrder), false); 

		echo "<pre>";
    print_r($orderNumber);
		echo "</pre>";

    if ($orderNumber) {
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
        //$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_state_object` = :sao_state_object, `sao_robot` = :sao_robot WHERE `id` = :id;');
        $update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_robot` = :sao_robot WHERE `id` = :id;');
        $update_query->bindValue(':sao_state', $new_sao_state);
        $update_query->bindValue(':sao_message', $sao_message);
        $update_query->bindValue(':sao_robot', 2);
        //$update_query->bindValue(':sao_state_object', json_encode($result));
        $update_query->bindValue(':id', $order_item["id"]);

        if (!$update_query->execute()) {
            echo date("d-m-Y H:i:s") . "\n";
            echo "Ошибка обновления SAO-статуса\n";
            echo "=======================================================\n";

            $sao_result["status"] = false;
            $sao_result["message"] = "Заказ создан, но при обновлении SAO-состояния возникли ошибки, обратитесь к инженеру поддержки";
        }
        // Заказ размещен успешно
        $sao_result["status"] = true;
        $sao_result["message"] = "Заказ успешно размещен.";
    } else {
        // Обработка ошибки - не удалось разместить заказ
        throw new Exception("Не удалось разместить заказ.");
    }
} catch (Exception $e) {
    echo $e->getMessage();
    $sao_result["message"] = $e->getMessage();
}

file_put_contents($path_script . "/confirm_order_cart.log", ob_get_clean());
?>