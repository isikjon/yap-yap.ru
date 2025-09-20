<?php
header('Content-Type: application/json;charset=utf-8;');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Логирование для отладки - теперь в файл И в response
function logDebug($message, $data = null) {
    $timestamp = date('H:i:s');
    $log_entry = "[$timestamp] SEARCH DEBUG: " . $message;
    if ($data !== null) {
        $log_entry .= " | DATA: " . json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    error_log($log_entry);
    
    // Также сохраняем для вывода в JSON
    global $debug_logs;
    if (!isset($debug_logs)) $debug_logs = [];
    $debug_logs[] = [
        'time' => $timestamp,
        'message' => $message,
        'data' => $data
    ];
}

logDebug("=== SEARCH API CALLED ===");

// Подключение к БД
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;

try {
	$db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
$db_link->query("SET NAMES utf8;");
    logDebug("Database connected successfully");
} catch (PDOException $e) {
    logDebug("Database connection failed: " . $e->getMessage());
    exit(json_encode(['list' => []]));
}

// Получаем поисковый запрос
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $request_object = json_decode($_GET['request_object'], true);
} else {
    $request_object = json_decode($_POST['request_object'], true);
}

$search_value = trim($request_object['value']);
logDebug("Search value: " . $search_value);

// ДЕМО-ДАННЫЕ ИЗ СТАРОГО ФАЙЛА (РАБОТАЮЩИЕ!)
$standart_list = array( 
    array('id'=>'1001', 'article'=>'C110', 'manufacturer'=>'DOLZ', 'name'=>'Насос водяной'),
    array('id'=>'1002', 'article'=>'12345', 'manufacturer'=>'FEBI', 'name'=>'Подвески для двигателя и передачи'),
    array('id'=>'1003', 'article'=>'S56545', 'manufacturer'=>'BREMBO', 'name'=>'Тормозные колодки'),
    array('id'=>'1004', 'article'=>'F5011', 'manufacturer'=>'MANN', 'name'=>'Фильтр масляный'),
    array('id'=>'1005', 'article'=>'T428646', 'manufacturer'=>'SKF', 'name'=>'Подшипник ступицы'),
    array('id'=>'1006', 'article'=>'1580816', 'manufacturer'=>'GATES', 'name'=>'Ремень ГРМ'),
    array('id'=>'1007', 'article'=>'528461', 'manufacturer'=>'DUNLOP', 'name'=>'К-кт колпаков декоративных для Dunlop Transit/Tourneo Connect 2014')
);

if (empty($search_value) || strlen($search_value) < 2) {
    logDebug("Search value too short, returning demo data");
    echo json_encode(['list' => $standart_list], JSON_UNESCAPED_UNICODE);
    exit();
}

logDebug("=== STARTING REAL DATABASE SEARCH FIRST ===");

// ПРОБУЕМ РЕАЛЬНУЮ БД С ПРАВИЛЬНЫМ SQL
try {
    logDebug("Trying real database search with correct SQL");
    
    // ПРАВИЛЬНЫЙ SQL НА ОСНОВЕ СТРУКТУРЫ БД
    $sql = "
        SELECT DISTINCT
            p.id,
            p.caption as product_name,
            art.value as article,
            mfg.value as manufacturer_name
        FROM shop_catalogue_products p
        LEFT JOIN shop_properties_values_text art ON (
            art.product_id = p.id AND 
            art.property_id IN (
                SELECT pm.id FROM shop_categories_properties_map pm 
                WHERE pm.category_id = p.category_id 
                AND pm.value = 'Артикул' 
                AND pm.property_type_id = 3
            )
        )
        LEFT JOIN shop_properties_values_list mfg_prop ON (
            mfg_prop.product_id = p.id AND 
            mfg_prop.property_id IN (
                SELECT pm.id FROM shop_categories_properties_map pm 
                WHERE pm.category_id = p.category_id 
                AND pm.value = 'Производитель' 
                AND pm.property_type_id = 5
            )
        )
        LEFT JOIN shop_line_lists_items mfg ON mfg.id = mfg_prop.value
        WHERE p.published_flag = 1 
        AND (
            art.value LIKE ? OR
            p.caption LIKE ? OR 
            mfg.value LIKE ?
        )
        AND (art.value IS NOT NULL AND art.value != '')
        ORDER BY 
            CASE 
                WHEN art.value = ? THEN 1
                WHEN art.value LIKE ? THEN 2
                WHEN p.caption LIKE ? THEN 3
                ELSE 4
            END
        LIMIT 15
    ";
    
    $search_param = '%' . $search_value . '%';
    $exact_param = $search_value;
    $like_param = $search_value . '%';
    
    $params = [
        $search_param,  // art.value LIKE ?
        $search_param,  // p.caption LIKE ?
        $search_param,  // mfg.value LIKE ?
        $exact_param,   // art.value = ? (exact match priority)
        $like_param,    // art.value LIKE ? (starts with priority)
        $search_param   // p.caption LIKE ? (name priority)
    ];
    
    logDebug("Executing real SQL with params: " . implode(', ', $params));

	$query = $db_link->prepare($sql);
    $query->execute($params);
    
    $results = [];
    while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
        if (!empty($row['article'])) {
            $results[] = [
                'id' => $row['id'],
                'article' => $row['article'],
                'manufacturer' => $row['manufacturer_name'] ?: 'Не указан',
                'name' => $row['product_name']
            ];
            logDebug("Found: ID=" . $row['id'] . ", " . $row['article'] . " - " . $row['product_name']);
        }
    }
    
    if (count($results) > 0) {
        logDebug("Found " . count($results) . " real database results - RETURNING DB DATA");
        echo json_encode(['list' => $results], JSON_UNESCAPED_UNICODE);
        exit();
    } else {
        logDebug("No real database results found, trying demo data fallback");
    }
    
} catch (Exception $e) {
    logDebug("Database error: " . $e->getMessage());
    logDebug("SQL error details: " . print_r($e, true));
    logDebug("Falling back to demo data due to database error");
}

// FALLBACK: ПОИСК ПО ДЕМО-ДАННЫМ
logDebug("=== FALLBACK TO DEMO DATA ===");
$demo_results = [];
foreach ($standart_list as $item) {
    if (stripos($item['article'], $search_value) !== false || 
        stripos($item['name'], $search_value) !== false || 
        stripos($item['manufacturer'], $search_value) !== false) {
        $demo_results[] = $item;
    }
}

if (count($demo_results) > 0) {
    logDebug("Found " . count($demo_results) . " demo results - RETURNING DEMO DATA", $demo_results);
    global $debug_logs;
    echo json_encode([
        'list' => $demo_results,
        'debug_logs' => $debug_logs,
        'source' => 'demo_data'
    ], JSON_UNESCAPED_UNICODE);
} else {
    logDebug("No demo results either, returning empty list");
    global $debug_logs;
    echo json_encode([
        'list' => [],
        'debug_logs' => $debug_logs,
        'source' => 'empty'
    ], JSON_UNESCAPED_UNICODE);
}
?>
