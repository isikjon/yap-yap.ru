<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");

// Проверяем подключение к БД
if (!isset($db_link)) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

if (!isset($DP_Config)) {
    http_response_code(500);
    echo json_encode(['error' => 'Configuration not found']);
    exit();
}

// Получаем параметры поиска
$query = trim($_GET['query'] ?? '');
$limit = min(100, max(1, (int)($_GET['limit'] ?? 20)));
$page = max(1, (int)($_GET['page'] ?? 1));

if (empty($query) || mb_strlen($query) < 2) {
    http_response_code(400);
    echo json_encode(['error' => 'Query must be at least 2 characters long']);
    exit();
}

try {
    $results = [];
    
    // 1. Поиск по локальной БД
    $local_results = searchLocalDatabase($query, $limit, $page);
    $results = array_merge($results, $local_results);
    
    // 2. Поиск по Docpart
    $docpart_results = searchDocpart($query, $limit);
    $results = array_merge($results, $docpart_results);
    
    // 3. Поиск по UCats (с исправленной логикой)
    $ucats_results = searchUcats($query, $limit);
    $results = array_merge($results, $ucats_results);
    
    // Убираем дубликаты и сортируем по релевантности
    $results = removeDuplicates($results);
    $results = sortByRelevance($results, $query);
    
    // Применяем пагинацию
    $total = count($results);
    $offset = ($page - 1) * $limit;
    $results = array_slice($results, $offset, $limit);
    
    echo json_encode([
        'success' => true,
        'data' => $results,
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'pages' => ceil($total / $limit)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

// Функция поиска по локальной БД
function searchLocalDatabase($query, $limit, $page) {
    global $db_link;
    
    $search_param = '%' . $query . '%';
    $offset = ($page - 1) * $limit;
    
    $sql = "
        SELECT DISTINCT
            p.id,
            p.caption as name,
            art.value as article,
            mfg.value as manufacturer,
            p.price,
            p.exist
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
        LIMIT ? OFFSET ?
    ";
    
    $stmt = $db_link->prepare($sql);
    $stmt->execute([
        $search_param, $search_param, $search_param,
        $query, $query . '%', $search_param,
        $limit, $offset
    ]);
    
    $results = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $results[] = [
            'id' => 'local_' . $row['id'],
            'name' => $row['name'],
            'article' => $row['article'],
            'manufacturer' => $row['manufacturer'],
            'price' => $row['price'],
            'exist' => $row['exist'],
            'source' => 'local',
            'url' => '/product/' . $row['id']
        ];
    }
    
    return $results;
}

// Функция поиска по Docpart
function searchDocpart($query, $limit) {
    global $db_link;
    
    $search_param = '%' . $query . '%';
    
    $sql = "
        SELECT DISTINCT
            id,
            name,
            article,
            manufacturer,
            price,
            exist
        FROM shop_docpart_prices_data 
        WHERE (
            article LIKE ? OR
            name LIKE ? OR 
            manufacturer LIKE ?
        )
        AND article IS NOT NULL 
        AND article != ''
        ORDER BY 
            CASE 
                WHEN article = ? THEN 1
                WHEN article LIKE ? THEN 2
                WHEN name LIKE ? THEN 3
                ELSE 4
            END
        LIMIT ?
    ";
    
    $stmt = $db_link->prepare($sql);
    $stmt->execute([
        $search_param, $search_param, $search_param,
        $query, $query . '%', $search_param,
        $limit
    ]);
    
    $results = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $results[] = [
            'id' => 'docpart_' . $row['id'],
            'name' => $row['name'],
            'article' => $row['article'],
            'manufacturer' => $row['manufacturer'],
            'price' => $row['price'],
            'exist' => $row['exist'],
            'source' => 'docpart',
            'url' => '/product/docpart_' . $row['id']
        ];
    }
    
    return $results;
}

// Функция поиска по UCats (исправленная)
function searchUcats($query, $limit) {
    global $DP_Config;
    
    if (empty($DP_Config->ucats_url) || empty($DP_Config->ucats_login) || empty($DP_Config->ucats_password)) {
        return [];
    }
    
    $catalog_types = ['shiny', 'disky', 'oil', 'accessories', 'akb', 'kolpaki', 'bolty_gayki_prostavki'];
    $all_results = [];
    
    foreach ($catalog_types as $catalog_type) {
        try {
            $results = searchUcatsCatalog($catalog_type, $query, min(10, $limit));
            if (!empty($results)) {
                $all_results = array_merge($all_results, $results);
            }
        } catch (Exception $e) {
            // Логируем ошибку, но продолжаем с другими типами
            error_log("UCats search error for $catalog_type: " . $e->getMessage());
            continue;
        }
    }
    
    return array_slice($all_results, 0, $limit);
}

// Функция поиска по конкретному каталогу UCats
function searchUcatsCatalog($catalog_type, $query, $limit) {
    global $DP_Config;
    
    $ucats_url = rtrim($DP_Config->ucats_url, '/');
    
    // Получаем поля для каталога
    $fields_url = $ucats_url . '/ucats/' . $catalog_type . '/get_group_fields.php?login=' . 
                  urlencode($DP_Config->ucats_login) . '&password=' . urlencode($DP_Config->ucats_password);
    
    $fields_response = makeUcatsRequest($fields_url);
    if (!$fields_response) {
        return [];
    }
    
    $fields_data = json_decode($fields_response, true);
    if (!$fields_data || !isset($fields_data['fields'])) {
        return [];
    }
    
    // Формируем запрос на поиск
    $products_query = [
        'fields' => [],
        'search' => $query
    ];
    
    // Добавляем поля для поиска
    foreach ($fields_data['fields'] as $field) {
        if (isset($field['name']) && isset($field['values']) && is_array($field['values'])) {
            $products_query['fields'][] = [
                'field' => $field['name'],
                'values' => $field['values']
            ];
        }
    }
    
    // Выполняем поиск
    $url = $ucats_url . '/ucats/' . $catalog_type . '/get_products.php';
    $post_data = 'login=' . urlencode($DP_Config->ucats_login) . 
                 '&password=' . urlencode($DP_Config->ucats_password) . 
                 '&products_query=' . urlencode(json_encode($products_query));
    
    $response = makeUcatsPostRequest($url, $post_data);
    if (!$response) {
        return [];
    }
    
    $data = json_decode($response, true);
    if (!$data || !isset($data['products'])) {
        return [];
    }
    
    // Преобразуем результаты
    $results = [];
    foreach ($data['products'] as $product) {
        if (isset($product['name']) && isset($product['code'])) {
            $results[] = [
                'id' => 'ucats_' . $catalog_type . '_' . $product['code'],
                'name' => $product['name']['value'] ?? $product['name'],
                'article' => $product['code'],
                'manufacturer' => $product['manufacturer']['value'] ?? 'UCats',
                'price' => 0,
                'exist' => 0,
                'source' => 'ucats',
                'catalog_type' => $catalog_type,
                'url' => '/product/ucats_' . $catalog_type . '_' . $product['code']
            ];
        }
    }
    
    return array_slice($results, 0, $limit);
}

// Исправленная функция для GET запросов к UCats
function makeUcatsRequest($url, $timeout = 30) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; DocPart UCats Client/1.0)');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        curl_close($ch);
        return false;
    }
    
    curl_close($ch);
    
    if ($http_code !== 200) {
        return false;
    }
    
    return $response;
}

// Исправленная функция для POST запросов к UCats
function makeUcatsPostRequest($url, $post_data, $timeout = 30) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; DocPart UCats Client/1.0)');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        curl_close($ch);
        return false;
    }
    
    curl_close($ch);
    
    if ($http_code !== 200) {
        return false;
    }
    
    return $response;
}

// Функция удаления дубликатов
function removeDuplicates($results) {
    $seen = [];
    $unique = [];
    
    foreach ($results as $result) {
        $key = $result['article'] . '_' . $result['manufacturer'];
        if (!isset($seen[$key])) {
            $seen[$key] = true;
            $unique[] = $result;
        }
    }
    
    return $unique;
}

// Функция сортировки по релевантности
function sortByRelevance($results, $query) {
    usort($results, function($a, $b) use ($query) {
        $a_score = calculateRelevanceScore($a, $query);
        $b_score = calculateRelevanceScore($b, $query);
        return $b_score - $a_score;
    });
    
    return $results;
}

// Функция расчета релевантности
function calculateRelevanceScore($result, $query) {
    $score = 0;
    $query_lower = mb_strtolower($query);
    
    // Точное совпадение артикула
    if (mb_strtolower($result['article']) === $query_lower) {
        $score += 100;
    }
    // Начинается с запроса
    elseif (mb_stripos($result['article'], $query) === 0) {
        $score += 50;
    }
    // Содержит запрос
    elseif (mb_stripos($result['article'], $query) !== false) {
        $score += 30;
    }
    
    // Точное совпадение названия
    if (mb_strtolower($result['name']) === $query_lower) {
        $score += 80;
    }
    // Содержит запрос в названии
    elseif (mb_stripos($result['name'], $query) !== false) {
        $score += 40;
    }
    
    // Точное совпадение производителя
    if (mb_strtolower($result['manufacturer']) === $query_lower) {
        $score += 60;
    }
    // Содержит запрос в производителе
    elseif (mb_stripos($result['manufacturer'], $query) !== false) {
        $score += 20;
    }
    
    // Приоритет локальных товаров
    if ($result['source'] === 'local') {
        $score += 10;
    }
    
    return $score;
}
?>
