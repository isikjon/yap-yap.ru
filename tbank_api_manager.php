<?php
// Устанавливаем кодировку и таймзону
header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Europe/Moscow');

// Определяем действие
$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

echo "<!DOCTYPE html>";
echo "<html lang='ru'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>🎯 T-Bank API Manager - Все в одном</title>";
echo "<style>";
echo "body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }";
echo ".container { max-width: 1400px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }";
echo "h1, h2, h3 { color: #2c3e50; margin-bottom: 20px; }";
echo "h1 { background: linear-gradient(45deg, #3498db, #2980b9); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-align: center; font-size: 2.5em; margin-bottom: 10px; }";
echo ".status { padding: 15px; margin: 15px 0; border-radius: 10px; border-left: 5px solid; }";
echo ".success { background: linear-gradient(45deg, #d4edda, #c3e6cb); color: #155724; border-color: #28a745; }";
echo ".error { background: linear-gradient(45deg, #f8d7da, #f5c6cb); color: #721c24; border-color: #dc3545; }";
echo ".warning { background: linear-gradient(45deg, #fff3cd, #ffeaa7); color: #856404; border-color: #ffc107; }";
echo ".info { background: linear-gradient(45deg, #d1ecf1, #bee5eb); color: #0c5460; border-color: #17a2b8; }";
echo "button, .btn { background: linear-gradient(45deg, #3498db, #2980b9); color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; margin: 8px; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-block; transition: all 0.3s ease; }";
echo "button:hover, .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4); }";
echo "button.danger { background: linear-gradient(45deg, #e74c3c, #c0392b); }";
echo "button.danger:hover { box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4); }";
echo "button.success { background: linear-gradient(45deg, #27ae60, #229954); }";
echo "button.success:hover { box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4); }";
echo ".grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px; margin: 25px 0; }";
echo ".card { border: 2px solid #ecf0f1; border-radius: 12px; padding: 20px; background: #f8f9fa; transition: all 0.3s ease; }";
echo ".card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); border-color: #3498db; }";
echo ".card h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }";
echo "pre { background: #2c3e50; color: #ecf0f1; padding: 15px; border-radius: 8px; overflow-x: auto; font-family: 'Courier New', monospace; font-size: 12px; }";
echo ".action-buttons { text-align: center; margin: 30px 0; }";
echo ".navbar { background: rgba(255,255,255,0.9); padding: 15px; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }";
echo ".navbar a { color: #2c3e50; text-decoration: none; margin: 0 15px; padding: 8px 15px; border-radius: 6px; transition: all 0.3s ease; }";
echo ".navbar a:hover, .navbar a.active { background: #3498db; color: white; }";
echo ".progress { width: 100%; height: 20px; background: #ecf0f1; border-radius: 10px; overflow: hidden; margin: 15px 0; }";
echo ".progress-bar { height: 100%; background: linear-gradient(45deg, #3498db, #2980b9); transition: width 0.5s ease; }";
echo ".stats { display: flex; justify-content: space-around; margin: 20px 0; }";
echo ".stat { text-align: center; padding: 15px; background: #f8f9fa; border-radius: 8px; flex: 1; margin: 0 5px; }";
echo ".stat-number { font-size: 2em; font-weight: bold; color: #3498db; }";
echo ".stat-label { color: #7f8c8d; font-size: 0.9em; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<div class='container'>";

// Навигация
echo "<div class='navbar'>";
echo "<a href='?action=dashboard' class='" . ($action == 'dashboard' ? 'active' : '') . "'>📊 Дашборд</a>";
echo "<a href='?action=diagnose' class='" . ($action == 'diagnose' ? 'active' : '') . "'>🔍 Диагностика</a>";
echo "<a href='?action=fix' class='" . ($action == 'fix' ? 'active' : '') . "'>🔧 Исправление</a>";
echo "<a href='?action=test' class='" . ($action == 'test' ? 'active' : '') . "'>🧪 Тестирование</a>";
echo "<a href='?action=logs' class='" . ($action == 'logs' ? 'active' : '') . "'>📄 Логи</a>";
echo "</div>";

echo "<h1>🎯 T-BANK API MANAGER</h1>";
echo "<p style='text-align: center; color: #7f8c8d; margin-bottom: 30px;'><strong>Текущее время:</strong> " . date('Y-m-d H:i:s') . "</p>";

// Функции для каждого действия
function showDashboard() {
    echo "<div class='stats'>";
    echo "<div class='stat'>";
    echo "<div class='stat-number'>";

    // Проверка OpCache
    if (function_exists('opcache_get_status')) {
        $status = opcache_get_status();
        echo $status && $status['opcache_enabled'] ? "✅" : "❌";
    } else {
        echo "❌";
    }

    echo "</div>";
    echo "<div class='stat-label'>OpCache</div>";
    echo "</div>";

    echo "<div class='stat'>";
    echo "<div class='stat-number'>";

    // Проверка MySQL
    try {
        require_once('config.php');
        $DP_Config = new DP_Config;
        $pdo = new PDO('mysql:host=' . $DP_Config->host . ';dbname=' . $DP_Config->db, $DP_Config->user, $DP_Config->password);
        echo "✅";
    } catch (Exception $e) {
        echo "❌";
    }

    echo "</div>";
    echo "<div class='stat-label'>MySQL</div>";
    echo "</div>";

    echo "<div class='stat'>";
    echo "<div class='stat-number'>";
    echo file_exists('api/create_cart_order.php') ? "✅" : "❌";
    echo "</div>";
    echo "<div class='stat-label'>API File</div>";
    echo "</div>";

    echo "</div>";

    echo "<div class='grid'>";

    echo "<div class='card'>";
    echo "<h3>🚀 Быстрые действия</h3>";
    echo "<p>Нажми кнопку для быстрого выполнения:</p>";
    echo "<button onclick=\"window.location.href='?action=diagnose'\">🔍 Диагностика</button>";
    echo "<button onclick=\"window.location.href='?action=fix&quick=1'\" class='success'>⚡ Быстрый сброс</button>";
    echo "<button onclick=\"window.location.href='?action=fix'\" class='danger'>🔧 Полное исправление</button>";
    echo "<button onclick=\"window.location.href='?action=test'\">🧪 Тест API</button>";
    echo "</div>";

    echo "<div class='card'>";
    echo "<h3>📋 Статус системы</h3>";
    echo "<strong>PHP Version:</strong> " . phpversion() . "<br>";
    echo "<strong>Сервер:</strong> " . (isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : 'Unknown') . "<br>";
    echo "<strong>Время работы:</strong> " . date('H:i:s') . "<br>";
    echo "</div>";

    echo "<div class='card'>";
    echo "<h3>🎯 Следующие шаги</h3>";
    echo "<ol>";
    echo "<li>Запусти <strong>диагностику</strong> для проверки системы</li>";
    echo "<li>Выполни <strong>быстрый сброс</strong> кеша</li>";
    echo "<li><strong>Протестируй</strong> API</li>";
    echo "<li>Создай заказ в <strong>корзине</strong></li>";
    echo "</ol>";
    echo "</div>";

    echo "</div>";
}

function showDiagnose() {
    echo "<h2>🔍 ДИАГНОСТИКА СИСТЕМЫ</h2>";

    echo "<div class='grid'>";

    // OpCache диагностика
    echo "<div class='card'>";
    echo "<h3>🚀 OpCache Статус</h3>";
    if (function_exists('opcache_get_status')) {
        $status = opcache_get_status();
        if ($status && $status['opcache_enabled']) {
            echo "<div class='status success'>✅ OpCache включен</div>";
            if (isset($status['opcache_statistics'])) {
                $stats = $status['opcache_statistics'];
                echo "<strong>Файлов в кеше:</strong> {$stats['num_cached_scripts']}<br>";
                echo "<strong>Хитрейт:</strong> " . round($stats['hits'] / ($stats['hits'] + $stats['misses']) * 100, 2) . "%<br>";
                echo "<strong>Память:</strong> " . round($status['memory_usage']['used_memory'] / 1024 / 1024, 2) . " MB<br>";
            }
        } else {
            echo "<div class='status error'>❌ OpCache отключен</div>";
        }
    } else {
        echo "<div class='status error'>❌ OpCache не установлен</div>";
    }
    echo "</div>";

    // MySQL диагностика
    echo "<div class='card'>";
    echo "<h3>🗄️ MySQL Статус</h3>";
    try {
        require_once('config.php');
        $DP_Config = new DP_Config;
        $pdo = new PDO('mysql:host=' . $DP_Config->host . ';dbname=' . $DP_Config->db, $DP_Config->user, $DP_Config->password);
        echo "<div class='status success'>✅ Подключение успешно</div>";

        $stmt = $pdo->query("SELECT VERSION() as version");
        $version = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<strong>Версия:</strong> {$version['version']}<br>";

        // Проверка таблицы shop_orders
        $stmt = $pdo->query("DESCRIBE shop_orders");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $timeExists = false;
        foreach ($columns as $col) {
            if ($col['Field'] === 'time') {
                $timeExists = true;
                break;
            }
        }
        echo "<strong>Поле 'time':</strong> " . ($timeExists ? '✅ Есть' : '❌ Отсутствует') . "<br>";

    } catch (Exception $e) {
        echo "<div class='status error'>❌ Ошибка: " . $e->getMessage() . "</div>";
    }
    echo "</div>";

    // Файлы диагностика
    echo "<div class='card'>";
    echo "<h3>📁 Проверка файлов</h3>";
    $files = [
        'api/create_cart_order.php' => 'API создания заказа',
        'config.php' => 'Конфигурация',
        'content/shop/finance/payment_systems/tinkoff/notification.php' => 'Webhook обработчик'
    ];

    foreach ($files as $file => $desc) {
        $exists = file_exists($file);
        echo "<strong>$desc:</strong> " . ($exists ? '✅' : '❌') . "<br>";
        if ($exists) {
            echo "<small>Размер: " . filesize($file) . " bytes, Изменен: " . date('H:i:s', filemtime($file)) . "</small><br>";
        }
    }
    echo "</div>";

    echo "</div>";

    echo "<div class='action-buttons'>";
    echo "<button onclick=\"window.location.href='?action=fix'\" class='success'>🔧 Исправить найденные проблемы</button>";
    echo "<button onclick=\"window.location.href='?action=dashboard'\">⬅️ Назад</button>";
    echo "</div>";
}

function showFix() {
    $quick = isset($_GET['quick']) && $_GET['quick'] == '1';

    if ($quick) {
        echo "<h2>⚡ БЫСТРЫЙ СБРОС КЕША</h2>";
    } else {
        echo "<h2>🔧 ПОЛНОЕ ИСПРАВЛЕНИЕ ПРОБЛЕМЫ</h2>";
    }

    echo "<div class='progress'><div class='progress-bar' style='width: 0%'></div></div>";

    echo "<div id='results'>";

    if ($quick) {
        // Быстрый сброс OpCache
        echo "<h3>1. Сброс OpCache</h3>";
        if (function_exists('opcache_reset')) {
            $result = opcache_reset();
            echo "<div class='status " . ($result ? 'success' : 'error') . "'>";
            echo $result ? '✅ OpCache сброшен успешно' : '❌ Ошибка сброса OpCache';
            echo "</div>";
        } else {
            echo "<div class='status error'>❌ Функция opcache_reset недоступна</div>";
        }
    } else {
        // Полное исправление
        echo "<h3>1. Сброс OpCache</h3>";
        if (function_exists('opcache_reset')) {
            $result = opcache_reset();
            echo "<div class='status " . ($result ? 'success' : 'error') . "'>";
            echo $result ? '✅ OpCache сброшен' : '❌ Ошибка сброса OpCache';
            echo "</div>";
        } else {
            echo "<div class='status warning'>⚠️ Функция opcache_reset недоступна - возможно, OpCache отключен</div>";
        }

        echo "<h3>1.5. Проверка файла API</h3>";
        $api_file = '/var/www/yap/data/www/yap-yap.ru/api/create_cart_order.php';
        if (file_exists($api_file)) {
            $file_time = date('H:i:s', filemtime($api_file));
            $file_size = filesize($api_file);
            echo "<div class='status info'>📄 Файл API найден: размер {$file_size} байт, изменен {$file_time}</div>";
        } else {
            echo "<div class='status error'>❌ Файл API не найден!</div>";
        }

        echo "<h3>2. Перезапуск PHP-FPM</h3>";
        $output = [];
        $returnCode = 0;
        exec("sudo systemctl restart php8.1-fpm 2>&1", $output, $returnCode);
        echo "<div class='status " . ($returnCode === 0 ? 'success' : 'error') . "'>";
        echo $returnCode === 0 ? '✅ PHP-FPM перезапущен' : '❌ Ошибка перезапуска PHP-FPM';
        if (!empty($output)) echo "<br><small>" . implode('<br>', $output) . "</small>";
        echo "</div>";

        echo "<h3>3. Перезапуск Apache</h3>";
        $output = [];
        $returnCode = 0;
        exec("sudo systemctl restart apache2 2>&1", $output, $returnCode);
        echo "<div class='status " . ($returnCode === 0 ? 'success' : 'error') . "'>";
        echo $returnCode === 0 ? '✅ Apache перезапущен' : '❌ Ошибка перезапуска Apache';
        if (!empty($output)) echo "<br><small>" . implode('<br>', $output) . "</small>";
        echo "</div>";

        echo "<h3>4. Перезапуск MySQL</h3>";
        $output = [];
        $returnCode = 0;
        exec("sudo systemctl restart mysql 2>&1", $output, $returnCode);
        echo "<div class='status " . ($returnCode === 0 ? 'success' : 'error') . "'>";
        echo $returnCode === 0 ? '✅ MySQL перезапущен' : '❌ Ошибка перезапуска MySQL';
        if (!empty($output)) echo "<br><small>" . implode('<br>', $output) . "</small>";
        echo "</div>";
    }

    echo "</div>";

    echo "<div class='action-buttons'>";
    echo "<button onclick=\"window.location.href='?action=test'\" class='success'>🧪 Протестировать API</button>";
    echo "<button onclick=\"window.location.href='?action=dashboard'\">⬅️ Назад</button>";
    echo "</div>";
}

function showTest() {
    echo "<h2>🧪 ТЕСТИРОВАНИЕ API</h2>";

    // Тестовые данные
    $testData = [
        "customer_name" => "Тестовый Пользователь",
        "customer_phone" => "79999999999",
        "customer_email" => "test@example.com",
        "order_comment" => "Тестовый заказ после исправления",
        "delivery_method" => "pickup",
        "payment_method" => "tbank",
        "session_token" => "test_" . time() . "_" . rand(1000, 9999),
        "cart_items" => [
            [
                "product_type" => 1,
                "product_id" => 87,
                "price" => 500,
                "count_need" => 1,
                "t2_manufacturer" => "Test Manufacturer",
                "t2_article" => "",
                "t2_name" => "Тестовый товар",
                "t2_exist" => 100,
                "t2_time_to_exe" => 0,
                "t2_storage" => "catalog",
                "t2_product_json" => "{\"id\":87,\"name\":\"Тестовый товар\",\"price\":\"500.00\",\"exist\":\"100\",\"time_to_exe\":\"0\",\"article\":\"\",\"manufacturer\":\"Test Manufacturer\",\"source\":\"catalog\",\"image_url\":null,\"url\":null}"
            ]
        ]
    ];

    echo "<div class='grid'>";

    echo "<div class='card'>";
    echo "<h3>📤 Тестовые данные</h3>";
    echo "<pre>" . json_encode($testData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
    echo "</div>";

    echo "<div class='card'>";
    echo "<h3>🔗 Результат тестирования</h3>";

    // Вызов API
    $ch = curl_init('https://yap-yap.ru/api/create_cart_order.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    echo "<strong>HTTP Код:</strong> $httpCode<br>";
    if ($curlError) {
        echo "<strong>Ошибка cURL:</strong> $curlError<br>";
    }

    if ($response) {
        $decodedResponse = json_decode($response, true);
        if ($decodedResponse) {
            echo "<pre>" . json_encode($decodedResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
        } else {
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
        }
    } else {
        echo "<div class='status error'>❌ Пустой ответ от API</div>";
    }

    echo "</div>";

    echo "</div>";

    // Результат
    echo "<h3>🎯 Вывод</h3>";
    if ($httpCode === 200) {
        echo "<div class='status success'>✅ API работает корректно! Теперь можно тестировать через корзину.</div>";
    } elseif ($httpCode === 500) {
        echo "<div class='status error'>❌ API возвращает ошибку 500. Попробуй выполнить исправление еще раз.</div>";
    } else {
        echo "<div class='status warning'>⚠️ Неожиданный HTTP код: $httpCode. Проверь логи сервера.</div>";
    }

    echo "<div class='action-buttons'>";
    echo "<a href='https://yap-yap.ru/cart' target='_blank' class='btn success'>🛒 Тестировать в корзине</a>";
    echo "<button onclick=\"window.location.href='?action=fix'\">🔧 Повторить исправление</button>";
    echo "<button onclick=\"window.location.href='?action=dashboard'\">⬅️ Назад</button>";
    echo "</div>";
}

function showLogs() {
    echo "<h2>📄 ЛОГИ СЕРВЕРА</h2>";

    echo "<div class='grid'>";

    // Логи ошибок
    echo "<div class='card'>";
    echo "<h3>❌ Последние ошибки (error.log)</h3>";
    $errorLog = '/var/www/yap/data/www/yap-yap.ru/logs/yap-yap.ru-backend.error.log';
    if (file_exists($errorLog)) {
        $logContent = file_get_contents($errorLog);
        $lines = array_slice(explode("\n", $logContent), -20);
        echo "<pre>" . htmlspecialchars(implode("\n", $lines)) . "</pre>";
    } else {
        echo "<div class='status warning'>Файл логов не найден</div>";
    }
    echo "</div>";

    // Логи доступа
    echo "<div class='card'>";
    echo "<h3>📊 Последние запросы (access.log)</h3>";
    $accessLog = '/var/www/yap/data/www/yap-yap.ru/logs/yap-yap.ru-backend.access.log';
    if (file_exists($accessLog)) {
        $logContent = file_get_contents($accessLog);
        $lines = array_slice(explode("\n", $logContent), -10);
        echo "<pre>" . htmlspecialchars(implode("\n", $lines)) . "</pre>";
    } else {
        echo "<div class='status warning'>Файл логов не найден</div>";
    }
    echo "</div>";

    echo "</div>";

    echo "<div class='action-buttons'>";
    echo "<button onclick=\"window.location.href='?action=dashboard'\">⬅️ Назад</button>";
    echo "</div>";
}

// Отображаем соответствующую страницу
switch ($action) {
    case 'diagnose':
        showDiagnose();
        break;
    case 'fix':
        showFix();
        break;
    case 'test':
        showTest();
        break;
    case 'logs':
        showLogs();
        break;
    default:
        showDashboard();
        break;
}

echo "</div>";
echo "</body>";
echo "</html>";
?>
