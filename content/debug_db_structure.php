<?php
// ДИАГНОСТИКА ПОИСКА ТОВАРОВ - ТОЛЬКО СТАТИСТИКА И ПОИСК
header('Content-Type: text/html; charset=utf-8');

// Функция детального логирования
function debugLog($message, $data = null) {
    $timestamp = date('H:i:s.u');
    echo "<div style='background: #f0f8ff; border-left: 4px solid #007acc; padding: 8px; margin: 5px 0; font-family: monospace; font-size: 12px;'>";
    echo "<strong>[$timestamp] DEBUG:</strong> $message";
    if ($data !== null) {
        echo "<pre style='background: #f5f5f5; padding: 8px; margin: 8px 0; overflow: auto; max-height: 200px; font-size: 11px;'>";
        if (is_array($data) || is_object($data)) {
            echo htmlspecialchars(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        } else {
            echo htmlspecialchars($data);
        }
        echo "</pre>";
    }
    echo "</div>";
    
    // Принудительно отправляем данные в браузер
    if (ob_get_level()) ob_flush();
    flush();
}

echo "<h1>🔍 ДИАГНОСТИКА ПОИСКА ТОВАРОВ</h1>";
echo "<style>
    body { font-family: monospace; margin: 20px; }
    table { border-collapse: collapse; margin: 20px 0; width: 100%; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background: #f0f0f0; font-weight: bold; }
    .search-form { background: #f9f9f9; padding: 15px; margin: 20px 0; border-radius: 5px; }
    .search-input { width: 300px; padding: 8px; font-size: 14px; }
    .search-button { padding: 8px 12px; font-size: 14px; background: #007acc; color: white; border: none; cursor: pointer; }
    .clear-button { padding: 8px 12px; font-size: 14px; background: #ccc; color: black; text-decoration: none; margin-left: 10px; }
</style>";

debugLog("=== НАЧАЛО ДИАГНОСТИКИ ПОИСКА ===");

// Подключение к БД
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;

try {
    $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
    $db_link->query("SET NAMES utf8;");
    debugLog("✅ Подключение к БД успешно", [
        'host' => $DP_Config->host,
        'database' => $DP_Config->db,
        'user' => $DP_Config->user
    ]);
} catch (PDOException $e) {
    debugLog("❌ Ошибка подключения к БД", $e->getMessage());
    exit();
}

// 1. ОБЩАЯ СТАТИСТИКА ТОВАРОВ
echo "<h2>📊 Общая статистика товаров</h2>";

try {
    debugLog("Запрос статистики товаров");
    
    $count_sql = "SELECT COUNT(*) as total FROM shop_catalogue_products WHERE published_flag = 1";
    debugLog("SQL для подсчета всех товаров", $count_sql);
    
    $count_query = $db_link->query($count_sql);
    $total_products = $count_query->fetch(PDO::FETCH_ASSOC)['total'];
    debugLog("Всего опубликованных товаров", $total_products);
    
    $count_with_articles_sql = "
        SELECT COUNT(DISTINCT p.id) as total_with_articles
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
        WHERE p.published_flag = 1 
        AND art.value IS NOT NULL 
        AND art.value != ''
    ";
    debugLog("SQL для подсчета товаров с артикулами", $count_with_articles_sql);
    
    $count_articles_query = $db_link->query($count_with_articles_sql);
    $total_with_articles = $count_articles_query->fetch(PDO::FETCH_ASSOC)['total_with_articles'];
    debugLog("Товаров с артикулами", $total_with_articles);
    
    echo "<ul style='font-size: 16px; line-height: 1.6;'>";
    echo "<li><strong>Всего опубликованных товаров:</strong> $total_products</li>";
    echo "<li><strong>Товаров с артикулами:</strong> $total_with_articles</li>";
    echo "<li><strong>Товаров без артикулов:</strong> " . ($total_products - $total_with_articles) . "</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    debugLog("❌ Ошибка подсчета статистики", $e->getMessage());
}

// 2. ПОИСК ПО ВСЕМ ТОВАРАМ
echo "<h2>📋 Поиск по всем товарам</h2>";

echo "<div class='search-form'>";
echo "<form method='get'>";
echo "<input type='text' name='search_all' placeholder='Поиск по всем товарам' value='" . ($_GET['search_all'] ?? '') . "' class='search-input'>";
echo "<button type='submit' class='search-button'>🔍 Найти</button>";
if (!empty($_GET['search_all'])) {
    echo "<a href='?' class='clear-button'>Очистить</a>";
}
echo "</form>";
echo "</div>";

if (!empty($_GET['search_all'])) {
    $search_value = trim($_GET['search_all']);
    debugLog("=== ПОИСК ПО ВСЕМ ТОВАРАМ ===");
    debugLog("Поисковый запрос", $search_value);
    
    try {
        $search_condition = "AND (art.value LIKE ? OR p.caption LIKE ? OR mfg.value LIKE ?)";
        $search_param = '%' . $search_value . '%';
        $search_params = [$search_param, $search_param, $search_param];
        
        debugLog("Параметры поиска", [
            'search_value' => $search_value,
            'search_param' => $search_param,
            'params_array' => $search_params
        ]);
        
        // Основной запрос поиска
        $search_sql = "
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
            AND art.value IS NOT NULL 
            AND art.value != ''
            $search_condition
            ORDER BY p.id DESC
            LIMIT 20
        ";
        
        debugLog("SQL запрос для поиска", $search_sql);
        
        $search_query = $db_link->prepare($search_sql);
        debugLog("Выполнение SQL с параметрами", $search_params);
        
        $search_query->execute($search_params);
        $search_results = $search_query->fetchAll(PDO::FETCH_ASSOC);
        
        debugLog("Результаты поиска получены", [
            'count' => count($search_results),
            'results' => $search_results
        ]);
        
        echo "<p>🔍 Поиск по запросу: <strong>" . htmlspecialchars($search_value) . "</strong></p>";
        echo "<p><strong>Найдено товаров: " . count($search_results) . "</strong></p>";
        
        if ($search_results) {
            echo "<table>";
            echo "<tr><th>ID</th><th>Артикул</th><th>Производитель</th><th>Название</th></tr>";
            
            foreach ($search_results as $product) {
                echo "<tr>";
                echo "<td>{$product['id']}</td>";
                echo "<td><strong>" . htmlspecialchars($product['article']) . "</strong></td>";
                echo "<td>" . htmlspecialchars($product['manufacturer_name'] ?: 'Не указан') . "</td>";
                echo "<td>" . htmlspecialchars($product['product_name']) . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        } else {
            debugLog("❌ Товары не найдены в результатах");
            echo "<p>❌ Товары не найдены</p>";
        }
        
    } catch (Exception $e) {
        debugLog("❌ Ошибка поиска по всем товарам", [
            'error_message' => $e->getMessage(),
            'error_code' => $e->getCode(),
            'search_value' => $search_value
        ]);
    }
}

// 3. ТЕСТ ПОИСКА КАК В ОСНОВНОМ ФАЙЛЕ
echo "<h2>🧪 Тест поиска (точно как в основном файле)</h2>";

echo "<div class='search-form'>";
echo "<form method='get'>";
echo "<input type='text' name='test_search' placeholder='Тест точно как в поиске' value='" . ($_GET['test_search'] ?? '') . "' class='search-input'>";
echo "<button type='submit' class='search-button'>🔍 Тестировать</button>";
if (!empty($_GET['test_search'])) {
    echo "<a href='?' class='clear-button'>Очистить</a>";
}
echo "</form>";
echo "</div>";

if (!empty($_GET['test_search'])) {
    $test_value = trim($_GET['test_search']);
    
    debugLog("=== ТЕСТ ПОИСКА КАК В ОСНОВНОМ ФАЙЛЕ ===");
    debugLog("Тестовый поисковый запрос", $test_value);
    
    echo "<p>🔍 Тест поиска по запросу: <strong>" . htmlspecialchars($test_value) . "</strong></p>";
    
    // ТОЧНО ТАКОЙ ЖЕ SQL КАК В ОСНОВНОМ ФАЙЛЕ
    $test_sql = "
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
    
    $search_param = '%' . $test_value . '%';
    $exact_param = $test_value;
    $like_param = $test_value . '%';
    
    $test_params = [
        $search_param,  // art.value LIKE ?
        $search_param,  // p.caption LIKE ?
        $search_param,  // mfg.value LIKE ?
        $exact_param,   // art.value = ? (exact match priority)
        $like_param,    // art.value LIKE ? (starts with priority)
        $search_param   // p.caption LIKE ? (name priority)
    ];
    
    debugLog("SQL запрос для тестирования (ТОЧНО КАК В ОСНОВНОМ ФАЙЛЕ)", $test_sql);
    debugLog("Параметры для SQL", [
        'search_param' => $search_param,
        'exact_param' => $exact_param,
        'like_param' => $like_param,
        'all_params' => $test_params
    ]);
    
    try {
        debugLog("🔥 ВЫПОЛНЕНИЕ SQL ЗАПРОСА...");
        
        $test_query = $db_link->prepare($test_sql);
        $test_query->execute($test_params);
        $test_results = $test_query->fetchAll(PDO::FETCH_ASSOC);
        
        debugLog("✅ SQL запрос выполнен успешно", [
            'results_count' => count($test_results),
            'all_results' => $test_results
        ]);
        
        echo "<p><strong>Найдено результатов: " . count($test_results) . "</strong></p>";
        
        if ($test_results) {
            echo "<table>";
            echo "<tr><th>ID</th><th>Артикул</th><th>Производитель</th><th>Название</th></tr>";
            foreach ($test_results as $row) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td><strong>" . htmlspecialchars($row['article']) . "</strong></td>";
                echo "<td>" . htmlspecialchars($row['manufacturer_name'] ?: 'Не указан') . "</td>";
                echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            echo "<h3>📋 JSON результат (как возвращает API):</h3>";
            $json_results = [];
            foreach ($test_results as $row) {
                $json_results[] = [
                    'article' => $row['article'],
                    'manufacturer' => $row['manufacturer_name'] ?: 'Не указан',
                    'name' => $row['product_name']
                ];
            }
            
            $final_json = ['list' => $json_results];
            debugLog("🎯 ФИНАЛЬНЫЙ JSON РЕЗУЛЬТАТ", $final_json);
            
            echo "<pre style='background: #f5f5f5; padding: 10px; overflow: auto; border: 1px solid #ccc;'>";
            echo htmlspecialchars(json_encode($final_json, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            echo "</pre>";
            
        } else {
            debugLog("❌ Результаты НЕ НАЙДЕНЫ для запроса: " . $test_value);
            echo "<p>❌ Результаты не найдены</p>";
        }
        
    } catch (Exception $e) {
        debugLog("💥 КРИТИЧЕСКАЯ ОШИБКА выполнения тестового запроса", [
            'error_message' => $e->getMessage(),
            'error_code' => $e->getCode(),
            'error_file' => $e->getFile(),
            'error_line' => $e->getLine(),
            'test_value' => $test_value,
            'sql_query' => $test_sql,
            'parameters' => $test_params
        ]);
        echo "<p>❌ Ошибка тестирования: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}

debugLog("=== ДИАГНОСТИКА ЗАВЕРШЕНА ===");

echo "<hr>";
echo "<p style='text-align: center; color: #666;'>🔧 Файл для диагностики: content/debug_db_structure.php</p>";
?>