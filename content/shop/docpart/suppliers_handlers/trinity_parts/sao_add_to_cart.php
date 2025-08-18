<?php

/**
 * Добавление позиции в корзину поставщика для trinity-parts.ru
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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
print_r($connection_options);
// Подключение класса TrinityPartsWS
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/suppliers_handlers/trinity_parts/TrinityPartsWS.php");

// Создание экземпляра класса TrinityPartsWS
$ws = new TrinityPartsWS($ClientCode);

$json_options = json_decode($order_item["t2_json_params"], true);

$quantity = $order_item["count_need"];
print_r($order_item);
$comment = "Автозаказ";

$deliverydays = str_replace("-", "/", $json_options["deliverydays"]);

$item1 = new stdClass();
$item1->source = $json_options["source"];
$item1->product_code = $json_options["product_code"];
$item1->allowable_percent = $json_options["allowable_percent"];
$item1->bid = $json_options["bid"];
$item1->code = $json_options["code"];
$item1->producer = $json_options["producer"];
$item1->caption = $json_options["caption"];
$item1->supplier_id = $json_options["supplier_id"];
$item1->stock = $json_options["stock"];
$item1->price = $json_options["price"];
$item1->saled_price = $json_options["saled_price"];
$item1->quantity = $quantity;
$item1->comment = $comment;
$item1->deliverydays = $deliverydays;
$item1->minOrderCount = $json_options["minOrderCount"];
$item1->infokey = $json_options["infokey"];

try {   
    // Вызов метода addToCart для добавления товара в корзину
    $result = $ws->addToCart(array($item1), true); // true - добавить в корзину, false - проверить возможность добавления в корзину
    print_r($result); // Результат выполнения запроса
    if (isset($result['data'])) { // Проверка наличия данных в ответе
          //var_dump($response['data']); // Вывод данных
          $date_time = date("d-m-Y H:i:s");
          $update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_robot` = :sao_robot, `sao_state_object` = :sao_state_object, `sao_message` = :sao_message WHERE `id` = :id;');
          $update_query->bindValue(':sao_state', 6);
          $update_query->bindValue(':sao_robot', 1);
          $update_query->bindValue(':sao_state_object', json_encode($result['data']));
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
        // Обработка ошибки от веб-сервиса
        $error_message = $result;
        throw new Exception(json_encode($error_message), 0, null);
    }
} catch (Exception $e) {
    echo $e->getMessage();
    $sao_result["message"] = $e->getMessage();
}

file_put_contents($path_script . "/add_cart.log", ob_get_clean());
?>

