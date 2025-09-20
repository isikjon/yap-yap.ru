<?php
/**
 * Скрипт для инициации платежа через Т-Банк для корзины
 * Создает платеж и возвращает URL для модального окна
 */

require_once("include.php"); //Необходимые библиотеки

// Документация Т-Банка:
// https://www.tbank.ru/kassa/dev/payments/#tag/Opisanie-dopolnitelnyh-obuektov

header('Content-Type: application/json;charset=utf-8;');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

// Обработка preflight запроса
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Только POST запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Только POST запросы'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Получаем данные из POST запроса
$input_data = json_decode(file_get_contents('php://input'), true);

if (!$input_data) {
    $input_data = $_POST;
}

// Отладочная информация
error_log("initiate_payment.php: Получены данные: " . json_encode($input_data));

// Валидация входных данных - поддерживаем как operation_id, так и order_id
if (empty($input_data['operation_id']) && empty($input_data['order_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Не указан ID операции или заказа'], JSON_UNESCAPED_UNICODE);
    exit;
}

$operation_id = null;
$order_id = null;

if (!empty($input_data['operation_id'])) {
    $operation_id = (int)$input_data['operation_id'];
} elseif (!empty($input_data['order_id'])) {
    $order_id = (int)$input_data['order_id'];

    // Отладка: проверим все операции для этого заказа
    error_log("DEBUG: Ищем операцию для заказа #$order_id");
    $debug_query = $db_link->prepare('SELECT id, pay_orders, active, amount FROM `shop_users_accounting` WHERE `pay_orders` = ?;');
    $debug_query->execute([$order_id]);
    $debug_data = $debug_query->fetchAll(PDO::FETCH_ASSOC);
    error_log("DEBUG: Найденные операции: " . json_encode($debug_data));

    // Находим operation_id по order_id (уберем условие active = 0)
    $operation_query = $db_link->prepare('SELECT id FROM `shop_users_accounting` WHERE `pay_orders` = ? ORDER BY id DESC LIMIT 1;');
    $operation_query->execute([$order_id]);
    $operation_data = $operation_query->fetch(PDO::FETCH_ASSOC);

    if ($operation_data) {
        $operation_id = $operation_data['id'];
        error_log("DEBUG: Найдена операция ID: $operation_id");
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Операция оплаты не найдена для заказа #' . $order_id . '. Проверьте логи для деталей.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// Получаем данные операции (уберем условие active = 0)
$operation_query = $db_link->prepare('SELECT * FROM `shop_users_accounting` WHERE `id` = ?;');
$operation_query->execute(array($operation_id));
$operation = $operation_query->fetch();

error_log("DEBUG: Данные операции: " . json_encode($operation));

if (!$operation) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Операция не найдена или уже активна'], JSON_UNESCAPED_UNICODE);
    exit;
}

//Общий скрипт получения настроек платежной системы.
require_once($_SERVER['DOCUMENT_ROOT'].'/content/shop/finance/get_pay_system_parameters.php');

error_log("DEBUG: Загруженные параметры платежной системы: " . json_encode($paysystem_parameters));

$terminal_id = $paysystem_parameters["terminal_id"] ?? '';
$password = $paysystem_parameters["password"] ?? '';

error_log("DEBUG: Terminal ID: $terminal_id, Password: " . (empty($password) ? 'EMPTY' : 'SET'));

if (empty($terminal_id) || empty($password)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Не настроены параметры Т-Банка',
        'debug' => [
            'terminal_id' => $terminal_id,
            'password_set' => !empty($password),
            'all_params' => $paysystem_parameters
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Формирование данных по клиенту
$fio = '';
$email = '';
$phone = '';

if ($operation["user_id"] > 0) {
    // Клиент зарегистрирован
    $main_field_query = $db_link->prepare("SELECT * FROM `users` WHERE `user_id` = ?");
    $main_field_query->execute(array($operation["user_id"]));
    $main_field_record = $main_field_query->fetch();
    $email = trim($main_field_record["email"]);
    $phone = trim($main_field_record["phone"]);
    
    if (!empty($phone)) {
        $phone = str_replace(array(' ', '+7', '(', ')', '-', '_'), '', $phone);
        if (strlen($phone) == 11) {
            $phone = substr($phone, 1);
        }
        $phone = '+7'.$phone;
    }
    
    $userProfile = DP_User::getUserProfile();
    $fio = $userProfile['surname'];
    if (!empty($userProfile['name'])) {
        $fio .= ' '. $userProfile['name'];
    }
    if (!empty($userProfile['patronymic'])) {
        $fio .= ' '. $userProfile['patronymic'];
    }
} else {
    // Клиент без регистрации, берем данные из операции
    $email = trim($operation["email_not_auth"]);
    $phone = trim($operation["phone_not_auth"]);
    if (!empty($phone)) {
        $phone = str_replace(array(' ', '+7', '(', ')', '-', '_'), '', $phone);
        if (strlen($phone) == 11) {
            $phone = substr($phone, 1);
        }
        $phone = '+7'.$phone;
    }
}

// Берем дополнительные данные клиента из запроса, если они есть
if (!empty($input_data['customer_name'])) {
    $fio = $input_data['customer_name'];
}
if (!empty($input_data['customer_email'])) {
    $email = $input_data['customer_email'];
}
if (!empty($input_data['customer_phone'])) {
    $phone = $input_data['customer_phone'];
}

// Формирование корзины для чека
$cart = array();
$is_cart_payment = false;

// Проверяем, является ли это операцией корзины
if ($operation["operation_code"] > 0) {
    $code_query = $db_link->prepare('SELECT `key` FROM `shop_accounting_codes` WHERE `id` = ?;');
    $code_query->execute(array($operation["operation_code"]));
    $code_record = $code_query->fetch();
    if ($code_record && $code_record["key"] === 'cart_payment') {
        $is_cart_payment = true;
    }
}

if ($is_cart_payment) {
    // Для операций корзины получаем товары из заказа
    if (!empty($operation["pay_orders"])) {
        $order_id = (int)$operation["pay_orders"];
        
        $order_items_query = $db_link->prepare("SELECT * FROM `shop_orders_items` WHERE `order_id` = ?;");
        $order_items_query->execute(array($order_id));
        
        while ($order_items_record = $order_items_query->fetch()) {
            // Получаем наименование товара
            $name = '';
            if ($order_items_record['product_type'] == 1) {
                $product_id = (int)$order_items_record['product_id'];
                $product_query = $db_link->prepare('SELECT `caption` FROM `shop_catalogue_products` WHERE `id` = ?;');
                $product_query->execute(array($product_id));
                $caption = $product_query->fetch();
                $caption = $caption['caption'];
                $name = mb_substr($caption, 0, 49, 'UTF-8');
            } else {
                $name = $order_items_record['t2_manufacturer'] .' - '. $order_items_record['t2_article'];
            }
            
            if ($name == '') {
                $name = 'Автозапчасть';
            }
            
            $cart[] = array(
                'id' => $order_items_record["id"], 
                'name' => $name, 
                'price' => ($order_items_record["price"] * 100), // В копейках
                'quantity' => $order_items_record['count_need'], 
                'sum' => (($order_items_record["price"] * $order_items_record['count_need']) * 100),
                'PaymentMethod' => 'full_prepayment',
                'PaymentObject' => 'commodity',
                'Tax' => 'none'
            );
        }
    }
} else {
    // Авансовый платеж
    $cart[] = array(
        'id' => $operation_id, 
        'name' => "Авансовый платеж", 
        'price' => ($operation["amount"] * 100), 
        'quantity' => 1, 
        'sum' => ($operation["amount"] * 100),
        'PaymentMethod' => 'advance',
        'PaymentObject' => 'payment',
        'Tax' => 'none'
    );
}

// Формируем чек
$items = array();
$receipt = '';
if (!empty($cart)) {
    foreach ($cart as $item_cart) {
        $items[] = array(
            'Name' => $item_cart['name'],
            'Price' => $item_cart['price'],
            'Quantity' => $item_cart['quantity'],
            'Amount' => $item_cart['sum'],
            'PaymentMethod' => $item_cart['PaymentMethod'],
            'PaymentObject' => $item_cart['PaymentObject'],
            'Tax' => $item_cart['Tax']
        );
    }
    
    $receipt = json_encode(array(
        'Email' => $email, 
        'Phone' => $phone, 
        'Items' => $items, 
        'Taxation' => 'usn_income'
    ));
}

// Подготавливаем данные для запроса к Т-Банку
$tbank_data = array(
    'TerminalKey' => $terminal_id,
    'Amount' => ($operation["amount"] * 100), // В копейках
    'OrderId' => $operation_id,
    'Description' => $operation["description"],
    'CustomerKey' => $operation["user_id"] > 0 ? $operation["user_id"] : $operation["session_id"],
    'RedirectDueDate' => date('Y-m-d\TH:i:s', time() + 3600), // +1 час
    'Language' => 'ru'
);

// Добавляем данные клиента, если есть
if (!empty($fio)) {
    $tbank_data['DATA'] = array('Name' => $fio);
}

if (!empty($email)) {
    $tbank_data['DATA']['Email'] = $email;
}

if (!empty($phone)) {
    $tbank_data['DATA']['Phone'] = $phone;
}

// Добавляем чек, если есть
if (!empty($receipt)) {
    $tbank_data['Receipt'] = $receipt;
}

// Добавляем пароль и генерируем токен
$tbank_data['Password'] = $password;
$token = genHash($tbank_data);
unset($tbank_data['Password']); // Убираем пароль из данных
$tbank_data['Token'] = $token;

// Отправляем запрос к Т-Банку
$tbank_url = 'https://securepay.tinkoff.ru/v2/Init';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $tbank_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($tbank_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Accept: application/json'
));
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

// Логируем запрос и ответ
error_log("Т-Банк запрос: " . json_encode($tbank_data));
error_log("Т-Банк ответ: HTTP {$http_code} - {$response}");

if ($curl_error) {
    error_log("CURL ошибка: " . $curl_error);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Ошибка соединения с Т-Банком'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($http_code !== 200) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => "Ошибка Т-Банка: HTTP {$http_code}"], JSON_UNESCAPED_UNICODE);
    exit;
}

$tbank_response = json_decode($response, true);

if (!$tbank_response) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Некорректный ответ от Т-Банка'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$tbank_response['Success']) {
    $error_message = $tbank_response['Message'] ?? 'Неизвестная ошибка';
    error_log("Ошибка Т-Банка: " . $error_message);
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => "Ошибка Т-Банка: {$error_message}"], JSON_UNESCAPED_UNICODE);
    exit;
}

// Успешный ответ
echo json_encode([
    'success' => true,
    'payment_url' => $tbank_response['PaymentURL'],
    'payment_id' => $tbank_response['PaymentId'],
    'operation_id' => $operation_id,
    'amount' => $operation["amount"]
], JSON_UNESCAPED_UNICODE);
?>