<?php
/**
 * Получение профиля покупателя
 */
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
header("Content-Type: application/json");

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
$Comment = ''; 
$warehouseGroup = $order_item["t2_storage"];
/////////////////Show cart//////////////
try {
    $cart_url = "https://api.favorit-parts.ru/ws/v1/cart/?key={$key}&developerKey={$developer}";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $cart_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $cart_result = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        throw new Exception("Ошибка запроса к сервису корзины!\n" . curl_error($ch));
    }

    curl_close($ch);

    // Обработка ответа сервиса корзины
    $cart_data = json_decode($cart_result, true);

    // Найти цену товара в корзине по goods

    foreach ($cart_data["cart"] as $cart_item) {
        if ($cart_item['goods'] == $goods) {
            $priceSup = $cart_item['price'];
            $warehouseGroup = $cart_item['warehouseGroup'];
            $date_ship = $cart_item['dateShipment'];
            break;
        }
    }
    // Преобразуйте $price и $order_item['t2_price_purchase'] в одинаковый формат с двумя десятичными знаками
    $priceSup = number_format($priceSup, 2, '.', ''); // Преобразовать $price в два десятичных знака
    $orderPrice = number_format($order_item['t2_price_purchase'], 2, '.', ''); // Преобразовать $order_item['t2_price_purchase'] в два десятичных знака

    print_r("PRICE: " . $priceSup . " MY PRICE: " . $orderPrice. "\n");

    if ($orderPrice <= $priceSup) {

    } else {
        throw new Exception("Цена товара в корзине больше цены закупки.");
        exit();
    }

    $profile_url = "http://api.favorit-parts.ru/ws/v1/references/profile/?key={$key}&developerKey={$developer}";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $profile_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    $profile_result = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        throw new Exception("Ошибка запроса к сервису профиля!\n" . curl_error($ch));
    }

    curl_close($ch);

    // Обработка ответа сервиса профиля
    $profile_data = json_decode($profile_result, true);

    //print_r($profile_data);

    if (empty($profile_data)) {
        throw new Exception("Ошибка получения данных профиля.");
    }


    $Qty = $order_item["count_need"];

    // Исправлено: присвоение значений переменным
    $shipmentDate = $json_options["warehouses"]["shipmentDate"];
    $warehouseShipping = $json_options["warehouses"]["warehouseShipping"];

    // Создание нового заказа
    $order_data = [
        "WarehouseShipping" => $warehouseShipping,
        "ShippingDate" => $date_ship, 
        "TradePoint" => $profile_data["tradePointDef"],
        "PaymentType" => $profile_data["paymentType"],
        "DeliveryType" => $profile_data["deliveryType"],
        "TransportType" => $profile_data["transportType"],
        "Comment" => $Comment,
        "GoodsList" => []
    ];

    // Добавление товаров в заказ

    if (!empty($goods) && !empty($Qty)) {
        $order_data["GoodsList"][] = [
            "Goods" => $goods,
            "WarehouseGroup" => $warehouseGroup,
            "Count" => $Qty,
            "Comment" => $Comment
        ];
    }

    //print_r($order_data);

    // Отправка запроса на создание нового заказа
    $order_url = "http://api.favorit-parts.ru/ws/v1/order/?key={$key}&developerKey={$developer}";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $order_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($order_data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

    $order_result = curl_exec($ch);

    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        curl_close($ch);
        throw new Exception("Ошибка запроса к сервису заказа!\n" . curl_error($ch));
    }

    curl_close($ch);
    $response_data = json_decode($order_result, true);
    //print_r($response_data); // Вывод ответа от сервера

    echo "KEY: " . $response_data[0];

    if ($http_code === 200) {
    
    //Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
                $new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = 2;');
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

                    curl_close( $ch );
                }
                

                
                
                $date_time = date("d-m-Y H:i:s");
                $update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_state_object` = :sao_state_object, `sao_robot` = :sao_robot, `sao_message` = :sao_message WHERE `id` = :id;');
                $update_query->bindValue(':sao_state', 2);
                $update_query->bindValue(':sao_state_object', $response_data[0]);
                $update_query->bindValue(':sao_robot', 2);
                $update_query->bindValue(':sao_message', 'Оформлен заказ '.$response_data[0].'.<br/> '.$date_time);
                $update_query->bindValue(':id', $order_item["id"]);
                
                
                if( ! $update_query->execute() ) {
                    throw new QueryException( "Заказ оформлен, но произошёл сбой при смене SAO-Состояния!" );
                }
                //---------Успешно---------//
                $sao_result["status"] = true;
                $sao_result["message"] = "";
                //---------Успешно---------//
    } else {
        throw new Exception("Ошибка создания заказа. Код ответа: $http_code");
    }
} catch(Exception $e) {
	echo $e->getMessage();
	$sao_result["message"] = $e->getMessage();
}
file_put_contents( $path_script . "/dump_do_order.log", ob_get_clean(), FILE_APPEND );

?>
