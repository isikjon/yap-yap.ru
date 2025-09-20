<?php
// ФИНАЛЬНАЯ ВЕРСИЯ API С ПРАВИЛЬНЫМИ ПОЛЯМИ
// Исправлены все названия полей в БД

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Только POST запросы']);
    exit;
}

// Получаем данные
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Неверный JSON']);
    exit;
}

// Валидация
$required_fields = ['customer_name', 'customer_phone', 'delivery_method', 'payment_method', 'cart_items'];
foreach ($required_fields as $field) {
    if (!isset($input[$field]) || empty($input[$field])) {
        echo json_encode(['success' => false, 'message' => "Отсутствует обязательное поле: $field"]);
        exit;
    }
}

try {
    // Подключаемся к БД
    require_once('../config.php');
    $DP_Config = new DP_Config;
    $db_link = new PDO('mysql:host=' . $DP_Config->host . ';dbname=' . $DP_Config->db, $DP_Config->user, $DP_Config->password);
    $db_link->query('SET NAMES utf8;');

    // Получаем данные
    $customer_name = $input['customer_name'];
    $customer_phone = $input['customer_phone'];
    $customer_email = $input['customer_email'] ?? '';
    $order_comment = $input['order_comment'] ?? '';
    $delivery_method = $input['delivery_method'];
    $cart_items = $input['cart_items'];
    $session_token = $input['session_token'] ?? '';

    // Получаем/создаем сессию
    $session_id = 0;
    if (!empty($session_token)) {
        $session_query = $db_link->query("SELECT id FROM sessions WHERE session = '$session_token'");
        $session_data = $session_query->fetch(PDO::FETCH_ASSOC);
        if ($session_data) {
            $session_id = $session_data['id'];
        }
    }

    // Определяем user_id (0 для неавторизованных)
    $user_id = 0;

    // Преобразуем delivery_method в числовое значение
    $how_get = 1; // pickup по умолчанию
    if ($delivery_method === 'delivery') $how_get = 2;
    if ($delivery_method === 'sdek') $how_get = 3;

    // Создаем заказ БЕЗ prepared statements
    $current_time = time();
    $how_get_json = json_encode([
        'mode' => $delivery_method,
        'customer_name' => $customer_name,
        'customer_phone' => $customer_phone,
        'customer_email' => $customer_email,
        'order_comment' => $order_comment
    ], JSON_UNESCAPED_UNICODE);

    // ПРЯМОЙ SQL ЗАПРОС БЕЗ ПОЛЯ TIME
    $sql = "INSERT INTO `{$DP_Config->db}`.`shop_orders`
            (`user_id`, `session_id`, `successfully_created`, `status`, `paid`, `how_get`, `how_get_json`, `phone_not_auth`, `email_not_auth`)
            VALUES
            ($user_id, $session_id, 0, 1, 0, $how_get, '$how_get_json', '$customer_phone', '$customer_email')";

    $result = $db_link->query($sql);
    if (!$result) {
        throw new Exception('Ошибка создания заказа: ' . json_encode($db_link->errorInfo()));
    }

    $order_id = $db_link->lastInsertId();

    // Добавляем товары в заказ (БЕЗ ПОЛЯ TIME)
    foreach ($cart_items as $item) {
        $product_id = $item['product_id'];
        $price = $item['price'];
        $count = $item['count_need'];
        $manufacturer = $db_link->quote($item['t2_manufacturer'] ?? '');
        $article = $db_link->quote($item['t2_article'] ?? '');
        $name = $db_link->quote($item['t2_name'] ?? '');
        $product_json = $db_link->quote($item['t2_product_json'] ?? '{}');

        $item_sql = "INSERT INTO `{$DP_Config->db}`.`shop_orders_items`
                     (`order_id`, `product_type`, `product_id`, `price`, `count_need`, `status`,
                      `t2_manufacturer`, `t2_article`, `t2_article_show`, `t2_name`, `t2_exist`,
                      `t2_time_to_exe`, `t2_time_to_exe_guaranteed`, `t2_storage`, `t2_min_order`,
                      `t2_probability`, `t2_markup`, `t2_price_purchase`, `t2_office_id`, `t2_storage_id`,
                      `t2_product_json`, `t2_json_params`)
                     VALUES
                     ($order_id, 1, $product_id, $price, $count, 1,
                      $manufacturer, $article, $article, $name, 100,
                      0, 0, 'catalog', 1,
                      100, 0, $price, 0, 0,
                      $product_json, '{}')";

        $item_result = $db_link->query($item_sql);
        if (!$item_result) {
            error_log("Ошибка добавления товара: " . json_encode($db_link->errorInfo()));
        }
    }

    // Создаем операцию в shop_users_accounting (С ПРАВИЛЬНЫМИ ПОЛЯМИ)
    $total_amount = 0;
    foreach ($cart_items as $item) {
        $total_amount += $item['price'] * $item['count_need'];
    }

    // ПРАВИЛЬНЫЕ НАЗВАНИЯ ПОЛЕЙ: operation_code, amount, income, active
    $operation_sql = "INSERT INTO `{$DP_Config->db}`.`shop_users_accounting`
                      (`user_id`, `operation_code`, `amount`, `time`, `pay_orders`, `income`, `active`)
                      VALUES
                      ($user_id, 1, $total_amount, $current_time, $order_id, 1, 0)";

    error_log("DEBUG: Создаем операцию для заказа #$order_id, сумма: $total_amount");
    error_log("DEBUG: SQL операции: $operation_sql");

    $operation_result = $db_link->query($operation_sql);
    if ($operation_result) {
        $operation_id = $db_link->lastInsertId();
        error_log("DEBUG: Операция создана с ID: $operation_id");
    } else {
        error_log("DEBUG: Ошибка создания операции: " . json_encode($db_link->errorInfo()));
    }

    // УСПЕХ!
    echo json_encode([
        'success' => true,
        'message' => 'Заказ успешно создан',
        'order_id' => $order_id,
        'operation_id' => $operation_id ?? null,
        'total_amount' => $total_amount
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка: ' . $e->getMessage()
    ]);
}
?>
