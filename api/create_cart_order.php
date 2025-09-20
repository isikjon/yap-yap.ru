<?php
/**
 * API эндпоинт для создания заказа с корзиной и инициации оплаты через Т-Банк
 * Объединяет создание заказа и подготовку к оплате в одном запросе
 */

error_log("=== CREATE CART ORDER API STARTED ===");
error_log("Request method: " . $_SERVER['REQUEST_METHOD']);
error_log("Request URI: " . $_SERVER['REQUEST_URI']);
error_log("Document root: " . ($_SERVER["DOCUMENT_ROOT"] ?? 'NOT_SET'));
error_log("Script filename: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'NOT_SET'));

header('Content-Type: application/json; charset=utf-8');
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

// Подключаем DocPart конфигурацию
error_log("Loading configuration files...");

// Определяем путь к корню сайта
$document_root = $_SERVER["DOCUMENT_ROOT"] ?? dirname(__DIR__);
error_log("Using document root: " . $document_root);

// Попробуем несколько вариантов путей
$possible_paths = [
    $document_root . "/config.php",
    dirname(__DIR__) . "/config.php", 
    dirname(dirname(__DIR__)) . "/config.php",
    "/var/www/yap/data/www/yap-yap.ru/config.php"
];

$config_path = null;
$dp_user_path = null;

foreach ($possible_paths as $path) {
    if (file_exists($path)) {
        $config_path = $path;
        $dp_user_path = dirname($path) . "/content/users/dp_user.php";
        error_log("Found config at: " . $config_path);
        break;
    }
}

if (!$config_path) {
    error_log("ERROR: config.php not found in any of these paths:");
    foreach ($possible_paths as $path) {
        error_log("  - " . $path . " (exists: " . (file_exists($path) ? 'YES' : 'NO') . ")");
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Конфигурационный файл не найден'], JSON_UNESCAPED_UNICODE);
    exit;
}

error_log("Config path: " . $config_path);
error_log("DP User path: " . $dp_user_path);

if (!file_exists($dp_user_path)) {
    error_log("ERROR: dp_user.php not found at " . $dp_user_path);
    error_log("Available files in " . dirname($dp_user_path) . ":");
    if (is_dir(dirname($dp_user_path))) {
        $files = scandir(dirname($dp_user_path));
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                error_log("  - " . $file);
            }
        }
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Файл пользователя не найден'], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once($config_path);
require_once($dp_user_path);

error_log("Creating DP_Config instance...");
try {
    $DP_Config = new DP_Config;
    error_log("DP_Config created successfully");
    
    // Проверяем, что объект создан корректно
    if (!isset($DP_Config->host) || !isset($DP_Config->db) || !isset($DP_Config->user)) {
        throw new Exception("DP_Config object is incomplete");
    }
    
    error_log("DP_Config properties: host=" . $DP_Config->host . ", db=" . $DP_Config->db . ", user=" . $DP_Config->user);
} catch (Exception $e) {
    error_log("Error creating DP_Config: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Ошибка создания конфигурации: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Подключение к БД
    error_log("Attempting to connect to database: host={$DP_Config->host}, db={$DP_Config->db}, user={$DP_Config->user}");
    
    // Проверяем, что все параметры БД установлены
    if (empty($DP_Config->host) || empty($DP_Config->db) || empty($DP_Config->user)) {
        throw new Exception("Database configuration incomplete: host=" . ($DP_Config->host ?? 'NULL') . ", db=" . ($DP_Config->db ?? 'NULL') . ", user=" . ($DP_Config->user ?? 'NULL'));
    }
    
    $dsn = 'mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db;
    error_log("DSN: " . $dsn);
    
    $db_link = new PDO($dsn, $DP_Config->user, $DP_Config->password);
    $db_link->query("SET NAMES utf8;");
    $db_link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Явно выбираем базу данных для предотвращения проблем с кешем
    $db_link->query("USE {$DP_Config->db}");
    error_log("Database selected: {$DP_Config->db}");
    error_log("Database connection successful");
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Ошибка подключения к БД: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit;
} catch (Exception $e) {
    error_log("Configuration error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Ошибка конфигурации: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit;
}

// Получаем данные из POST
$raw_input = file_get_contents('php://input');
error_log("=== CREATE CART ORDER DEBUG ===");
error_log("Raw input length: " . strlen($raw_input));
error_log("Raw input: " . $raw_input);
error_log("POST data: " . json_encode($_POST, JSON_UNESCAPED_UNICODE));
error_log("Content-Type header: " . ($_SERVER['HTTP_CONTENT_TYPE'] ?? 'NOT_SET'));

// Пытаемся декодировать JSON
$input = null;
if (!empty($raw_input)) {
    error_log("Attempting to decode JSON...");
    $input = json_decode($raw_input, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON decode error: " . json_last_error_msg());
        error_log("JSON last error: " . json_last_error());
    } else {
        error_log("JSON decoded successfully");
    }
}

// Если JSON не удалось декодировать, используем POST
if (!$input || !is_array($input)) {
    error_log("Using POST data instead of JSON");
    $input = $_POST;
}

// Логируем финальные данные
error_log("Final input data: " . json_encode($input, JSON_UNESCAPED_UNICODE));
error_log("Input is array: " . (is_array($input) ? 'YES' : 'NO'));
if (is_array($input)) {
    error_log("Input keys: " . json_encode(array_keys($input)));
}

// Валидация входных данных
error_log("=== VALIDATION START ===");
error_log("Required fields check for: " . json_encode(['customer_name', 'customer_phone', 'delivery_method', 'payment_method']));

$required_fields = ['customer_name', 'customer_phone', 'delivery_method', 'payment_method'];
foreach ($required_fields as $field) {
    $field_value = $input[$field] ?? 'NOT_SET';
    error_log("Checking field '{$field}': " . json_encode($field_value) . " (type: " . gettype($field_value) . ")");
    
    if (empty($input[$field])) {
        $error_message = "Поле {$field} обязательно";
        error_log("Validation error: " . $error_message);
        error_log("Field value: " . json_encode($input[$field] ?? 'not_set'));
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => $error_message], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

error_log("=== VALIDATION PASSED ===");

// Проверяем, что выбран Т-Банк
if ($input['payment_method'] !== 'tbank') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Поддерживается только оплата через Т-Банк'], JSON_UNESCAPED_UNICODE);
    exit;
}

$customer_name = trim($input['customer_name']);
$customer_phone = trim($input['customer_phone']);
$customer_email = trim($input['customer_email'] ?? '');
$order_comment = trim($input['order_comment'] ?? '');
$delivery_method = $input['delivery_method'];
$session_token = $input['session_token'] ?? '';

error_log("=== PROCESSED CUSTOMER DATA ===");
error_log("Customer name: " . $customer_name);
error_log("Customer phone: " . $customer_phone);
error_log("Customer email: " . ($customer_email ?: 'NOT_SET'));
error_log("Order comment: " . ($order_comment ?: 'NOT_SET'));
error_log("Delivery method: " . $delivery_method);
error_log("Session token: " . ($session_token ?: 'NOT_SET'));

// Определяем пользователя
$user_id = DP_User::getUserId();
$session_id = 0;

if ($user_id == 0) {
    // Неавторизованный пользователь - используем session_token из запроса
    if (!isset($input['session_token']) || empty($input['session_token'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Отсутствует session_token'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $session_token = trim($input['session_token']);

    // Ищем сессию в БД по session_token
    $session_query = $db_link->prepare("SELECT id FROM sessions WHERE session = ?");
    $session_query->execute([$session_token]);
    $session_record = $session_query->fetch();

    if (!$session_record) {
        // Если сессия не найдена, создаем новую
        error_log("Сессия не найдена, создаем новую для token: " . $session_token);
        $create_session_query = $db_link->prepare("INSERT INTO sessions (session, user_id, time) VALUES (?, 0, ?)");
        $create_session_query->execute([$session_token, time()]);
        $session_id = $db_link->lastInsertId();
    } else {
        $session_id = $session_record['id'];
    }

    error_log("Неавторизованный пользователь, session_id: " . $session_id . ", token: " . $session_token);
} else {
    error_log("Авторизованный пользователь user_id: " . $user_id);
}

// Получаем товары из корзины или из запроса
$cart_items = [];

// Если переданы товары в запросе (для неавторизованных пользователей)
if (!empty($input['cart_items'])) {
    $cart_items = $input['cart_items'];
    error_log("Using cart items from request: " . count($cart_items) . " items");
} else {
    // Ищем товары в базе данных (только для авторизованных пользователей)
    if ($user_id > 0) {
        $cart_query = $db_link->prepare('SELECT * FROM `shop_carts` WHERE `user_id` = ? AND `checked_for_order` = 1;');
        $cart_query->execute(array($user_id));
        
        while ($item = $cart_query->fetch()) {
            $cart_items[] = $item;
        }
        error_log("Using cart items from database for user_id {$user_id}: " . count($cart_items) . " items");
    } else {
        error_log("Неавторизованный пользователь без товаров в запросе - корзина пуста");
    }
}

if (empty($cart_items)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Корзина пуста или не переданы товары'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Рассчитываем общую сумму заказа
$total_amount = 0;
foreach ($cart_items as $item) {
    $total_amount += $item['price'] * $item['count_need'];
}

// Формируем данные для способа получения
$how_get_data = [
    'mode' => $delivery_method,
    'customer_name' => $customer_name,
    'customer_phone' => $customer_phone,
    'customer_email' => $customer_email,
    'order_comment' => $order_comment
];

// Если выбрана доставка, добавляем дополнительные поля
if ($delivery_method === 'delivery' && !empty($input['delivery_address'])) {
    $how_get_data['delivery_address'] = $input['delivery_address'];
}

if ($delivery_method === 'sdek' && !empty($input['sdek_point_id'])) {
    $how_get_data['sdek_point_id'] = $input['sdek_point_id'];
}

// Получаем код операции для оплаты корзины
$code_query = $db_link->prepare('SELECT `id` FROM `shop_accounting_codes` WHERE `key` = ?;');
$code_query->execute(array('cart_payment'));
$code_record = $code_query->fetch();

if (!$code_record) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Код операции cart_payment не найден'], JSON_UNESCAPED_UNICODE);
    exit;
}

$operation_code_id = $code_record['id'];

// Начинаем транзакцию
$db_link->beginTransaction();

try {
    // 1. Создаем операцию оплаты
    $operation_query = $db_link->prepare('
        INSERT INTO `shop_users_accounting` 
        (`user_id`, `time`, `income`, `amount`, `operation_code`, `active`, `pay_orders`) 
        VALUES (?, ?, ?, ?, ?, 0, "")
    ');

    $operation_description = "Оплата корзины (сумма: {$total_amount} руб.)";
    $operation_query->execute([
        $user_id,
        time(),
        $operation_description,
        $total_amount,
        $operation_code_id
    ]);
    
    $operation_id = $db_link->lastInsertId();
    
    if (!$operation_id) {
        throw new Exception('Ошибка создания операции оплаты');
    }
    
    error_log("=== CREATING ORDER ===");
    error_log("User ID: " . $user_id);
    error_log("Session ID: " . $session_id);
    error_log("Delivery method: " . $delivery_method);

    // Сначала проверим структуру таблицы
    $table_info = $db_link->query('DESCRIBE shop_orders')->fetchAll(PDO::FETCH_ASSOC);
    $available_fields = array_column($table_info, 'Field');

    error_log("Available fields in shop_orders: " . json_encode($available_fields));

    // Проверяем наличие обязательных полей
    $missing_required_fields = [];
    if (!in_array('user_id', $available_fields)) $missing_required_fields[] = 'user_id';
    if (!in_array('session_id', $available_fields)) $missing_required_fields[] = 'session_id';
    // Проверка поля time убрана, так как мы его больше не используем

    if (!empty($missing_required_fields)) {
        throw new Exception('Отсутствуют обязательные поля в таблице shop_orders: ' . implode(', ', $missing_required_fields));
    }

    // Определяем обязательные поля
    $required_fields = [];
    $optional_fields = [];

    // Обязательные поля
    $required_fields['user_id'] = $user_id;
    $required_fields['session_id'] = $session_id;
    // Поле time убрано, так как вызывает проблемы с кешем

    // Опциональные поля
    if (in_array('successfully_created', $available_fields)) $optional_fields['successfully_created'] = 0;
    if (in_array('status', $available_fields)) $optional_fields['status'] = 1;
    if (in_array('paid', $available_fields)) $optional_fields['paid'] = 0;

    // Преобразуем delivery_method в числовое значение
    $how_get_numeric = 1; // по умолчанию pickup
    if ($delivery_method === 'delivery') {
        $how_get_numeric = 2;
    } elseif ($delivery_method === 'sdek') {
        $how_get_numeric = 3;
    }

    if (in_array('how_get', $available_fields)) $optional_fields['how_get'] = $how_get_numeric;
    if (in_array('how_get_json', $available_fields)) $optional_fields['how_get_json'] = json_encode($how_get_data, JSON_UNESCAPED_UNICODE);
    if (in_array('phone_not_auth', $available_fields)) $optional_fields['phone_not_auth'] = $user_id == 0 ? $customer_phone : '';
    if (in_array('email_not_auth', $available_fields)) $optional_fields['email_not_auth'] = $user_id == 0 ? $customer_email : '';

    // Объединяем все поля
    $all_fields = array_merge($required_fields, $optional_fields);

    // Создаем SQL запрос
    $field_names = array_keys($all_fields);
    $placeholders = array_fill(0, count($field_names), '?');

    // Явно указываем базу данных для избежания конфликтов
    $db_name = $DP_Config->db;
    $sql = sprintf(
        'INSERT INTO `%s`.`shop_orders` (%s) VALUES (%s)',
        $db_name,
        '`' . implode('`, `', $field_names) . '`',
        implode(', ', $placeholders)
    );

    error_log("Generated SQL: " . $sql);
    error_log("Field values: " . json_encode(array_values($all_fields)));
    error_log("Using database: " . $db_name);
    error_log("Fields array: " . json_encode($field_names));
    error_log("Required fields: " . json_encode(array_keys($required_fields)));
    error_log("Optional fields: " . json_encode(array_keys($optional_fields)));
    error_log("All fields: " . json_encode(array_keys($all_fields)));

    // Проверяем структуру таблицы перед выполнением
    $check_table_query = $db_link->query("DESCRIBE `{$db_name}`.`shop_orders`");
    $table_columns = $check_table_query->fetchAll(PDO::FETCH_COLUMN, 0);
    error_log("Table structure check: " . json_encode($table_columns));

    // Проверяем, что все нужные поля существуют (исключая time, так как мы его убрали)
    $missing_fields = [];
    foreach ($field_names as $field) {
        if ($field === 'time') continue; // Пропускаем поле time, так как мы его не используем
        if (!in_array($field, $table_columns)) {
            $missing_fields[] = $field;
        }
    }

    if (!empty($missing_fields)) {
        error_log("CRITICAL ERROR: Missing fields in table: " . json_encode($missing_fields));
        throw new Exception("Поля отсутствуют в таблице: " . implode(', ', $missing_fields));
    }

    // Небольшая задержка для предотвращения проблем с кешем
    usleep(10000); // 10ms

    $order_query = $db_link->prepare($sql);

    // Проверяем, что prepared statement создан успешно
    if (!$order_query) {
        throw new Exception('Ошибка подготовки SQL запроса');
    }

    $result = $order_query->execute(array_values($all_fields));

    if (!$result) {
        $error_info = $order_query->errorInfo();
        throw new Exception('Ошибка выполнения SQL запроса: ' . $error_info[2]);
    }
    
    $order_id = $db_link->lastInsertId();
    
    if (!$order_id) {
        throw new Exception('Ошибка создания заказа');
    }
    
    // 3. Переносим товары из корзины в заказ
    foreach ($cart_items as $cart_item) {
        $order_item_query = $db_link->prepare('
            INSERT INTO `shop_orders_items` 
            (`order_id`, `product_type`, `product_id`, `price`, `count_need`, `status`, `time`, 
             `t2_manufacturer`, `t2_article`, `t2_article_show`, `t2_name`, `t2_exist`, 
             `t2_time_to_exe`, `t2_time_to_exe_guaranteed`, `t2_storage`, `t2_min_order`, 
             `t2_probability`, `t2_markup`, `t2_price_purchase`, `t2_office_id`, `t2_storage_id`,
             `t2_product_json`, `t2_json_params`) 
            VALUES (?, ?, ?, ?, ?, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        
        $order_item_query->execute([
            $order_id,
            $cart_item['product_type'],
            $cart_item['product_id'],
            $cart_item['price'],
            $cart_item['count_need'],
            time(),
            $cart_item['t2_manufacturer'] ?? '',
            $cart_item['t2_article'] ?? '',
            $cart_item['t2_article_show'] ?? ($cart_item['t2_article'] ?? ''),
            $cart_item['t2_name'] ?? '',
            $cart_item['t2_exist'] ?? 0,
            $cart_item['t2_time_to_exe'] ?? 0,
            $cart_item['t2_time_to_exe_guaranteed'] ?? 0,
            $cart_item['t2_storage'] ?? '',
            $cart_item['t2_min_order'] ?? 1,
            $cart_item['t2_probability'] ?? 100,
            $cart_item['t2_markup'] ?? 0,
            $cart_item['t2_price_purchase'] ?? $cart_item['price'],
            $cart_item['t2_office_id'] ?? 0,
            $cart_item['t2_storage_id'] ?? 0,
            $cart_item['t2_product_json'] ?? '',
            $cart_item['t2_json_params'] ?? ''
        ]);
        
        error_log("Added order item: product_id={$cart_item['product_id']}, name={$cart_item['t2_name']}");
    }
    
    // 4. Связываем операцию с заказом
    $update_operation_query = $db_link->prepare('UPDATE `shop_users_accounting` SET `pay_orders` = ? WHERE `id` = ?;');
    $update_operation_query->execute(array($order_id, $operation_id));
    
    // 5. Очищаем корзину (только для авторизованных пользователей)
    if ($user_id > 0) {
        $clear_cart_query = $db_link->prepare('DELETE FROM `shop_carts` WHERE `user_id` = ?;');
        $clear_cart_query->execute(array($user_id));
        error_log("Корзина очищена для user_id: " . $user_id);
    } else {
        // Для неавторизованных пользователей корзина хранится только на фронтенде
        // Очистка произойдет автоматически при успешном создании заказа
        error_log("Неавторизованный пользователь - корзина очищается на фронтенде");
    }
    
    // Подтверждаем транзакцию
    $db_link->commit();
    
    // Возвращаем успешный результат с данными для инициации платежа
    echo json_encode([
        'success' => true,
        'message' => 'Заказ успешно создан',
        'data' => [
            'order_id' => $order_id,
            'operation_id' => $operation_id,
            'total_amount' => $total_amount,
            'customer_name' => $customer_name,
            'customer_phone' => $customer_phone,
            'customer_email' => $customer_email
        ]
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    // Откатываем транзакцию при ошибке
    if ($db_link && $db_link->inTransaction()) {
        $db_link->rollBack();
    }
    
    error_log("Create cart order error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Ошибка создания заказа: ' . $e->getMessage(),
        'debug_info' => [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    // Особая обработка ошибок базы данных
    if ($db_link && $db_link->inTransaction()) {
        $db_link->rollBack();
    }
    
    error_log("PDO error in create_cart_order: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Ошибка базы данных: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    // Ловим все остальные ошибки
    error_log("Fatal error in create_cart_order: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Критическая ошибка: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
