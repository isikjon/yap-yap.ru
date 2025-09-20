<?php
echo "<!DOCTYPE html>";
echo "<html lang='ru'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>🔧 Менеджер кеша - Исправление проблемы T-Bank API</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }";
echo ".container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }";
echo "h1, h2 { color: #333; }";
echo ".status { padding: 10px; margin: 10px 0; border-radius: 4px; }";
echo ".success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }";
echo ".error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }";
echo ".warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }";
echo ".info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }";
echo "button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; margin: 5px; }";
echo "button:hover { background: #0056b3; }";
echo "button.danger { background: #dc3545; }";
echo "button.danger:hover { background: #c82333; }";
echo "button.success { background: #28a745; }";
echo "button.success:hover { background: #218838; }";
echo ".grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin: 20px 0; }";
echo ".card { border: 1px solid #ddd; border-radius: 8px; padding: 15px; }";
echo ".card h3 { margin-top: 0; }";
echo "pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }";
echo ".action-buttons { margin: 20px 0; }";
echo "</style>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";

echo "<h1>🔧 МЕНЕДЖЕР КЕША - ИСПРАВЛЕНИЕ ПРОБЛЕМЫ T-BANK API</h1>";
echo "<p><strong>Текущая дата и время:</strong> " . date('Y-m-d H:i:s') . "</p>";

// Проверка статуса системы
echo "<h2>📊 СТАТУС СИСТЕМЫ</h2>";

// OpCache статус
echo "<div class='grid'>";
echo "<div class='card'>";
echo "<h3>🚀 OpCache</h3>";
if (function_exists('opcache_get_status')) {
    $status = opcache_get_status();
    if ($status && $status['opcache_enabled']) {
        echo "<div class='status success'>✅ Включен</div>";
        if (isset($status['opcache_statistics'])) {
            $stats = $status['opcache_statistics'];
            echo "<p><strong>Файлов в кеше:</strong> {$stats['num_cached_scripts']}</p>";
            echo "<p><strong>Хитрейт:</strong> " . round($stats['hits'] / ($stats['hits'] + $stats['misses']) * 100, 2) . "%</p>";
        }
    } else {
        echo "<div class='status error'>❌ Отключен</div>";
    }
} else {
    echo "<div class='status error'>❌ Не установлен</div>";
}
echo "</div>";

// MySQL статус
echo "<div class='card'>";
echo "<h3>🗄️ MySQL</h3>";
try {
    require_once('config.php');
    $DP_Config = new DP_Config;
    $pdo = new PDO('mysql:host=' . $DP_Config->host . ';dbname=' . $DP_Config->db, $DP_Config->user, $DP_Config->password);
    echo "<div class='status success'>✅ Подключение успешно</div>";

    $stmt = $pdo->query("SELECT VERSION() as version");
    $version = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Версия:</strong> {$version['version']}</p>";
} catch (Exception $e) {
    echo "<div class='status error'>❌ Ошибка подключения</div>";
}
echo "</div>";

// API статус
echo "<div class='card'>";
echo "<h3>🔗 API create_cart_order</h3>";
$apiFile = __DIR__ . '/api/create_cart_order.php';
if (file_exists($apiFile)) {
    echo "<div class='status success'>✅ Файл существует</div>";
    echo "<p><strong>Размер:</strong> " . filesize($apiFile) . " bytes</p>";
    echo "<p><strong>Изменен:</strong> " . date('Y-m-d H:i:s', filemtime($apiFile)) . "</p>";
} else {
    echo "<div class='status error'>❌ Файл не найден</div>";
}
echo "</div>";
echo "</div>";

// Действия
echo "<h2>🎯 ДОСТУПНЫЕ ДЕЙСТВИЯ</h2>";
echo "<div class='action-buttons'>";

echo "<button onclick=\"window.location.href='diagnose_cache_issue.php'\">🔍 Диагностика проблемы</button>";
echo "<button onclick=\"window.location.href='fix_cache_problem.php'\" class='success'>🚀 Исправить проблему</button>";
echo "<button onclick=\"window.location.href='test_api_after_fix.php'\">🧪 Протестировать API</button>";
echo "<button onclick=\"window.location.href='debug_deep_mysql.php'\">🗄️ Глубокий анализ MySQL</button>";
echo "<button onclick=\"window.location.href='debug_pdo_cache.php'\">⚙️ Анализ PDO и кеша</button>";

echo "</div>";

// Краткая инструкция
echo "<h2>📋 ИНСТРУКЦИЯ</h2>";
echo "<div class='status info'>";
echo "<ol>";
echo "<li><strong>Диагностика:</strong> Сначала запустите диагностику, чтобы понять текущую ситуацию</li>";
echo "<li><strong>Исправление:</strong> Запустите исправление проблемы (сброс кешей и перезапуск сервисов)</li>";
echo "<li><strong>Тестирование:</strong> Проверьте, работает ли API после исправления</li>";
echo "<li><strong>Финальная проверка:</strong> Создайте тестовый заказ через корзину сайта</li>";
echo "</ol>";
echo "</div>";

// Логи ошибок
echo "<h2>📄 ПОСЛЕДНИЕ ОШИБКИ (последние 10 строк)</h2>";
$logFile = '/var/www/yap/data/www/yap-yap.ru/logs/yap-yap.ru-backend.error.log';
if (file_exists($logFile)) {
    $logContent = file_get_contents($logFile);
    $lines = explode("\n", $logContent);
    $lastLines = array_slice($lines, -10);
    echo "<pre>" . implode("\n", $lastLines) . "</pre>";
} else {
    echo "<div class='status warning'>⚠️ Файл логов не найден</div>";
}

// Быстрые команды
echo "<h2>⚡ БЫСТРЫЕ КОМАНДЫ</h2>";
echo "<div class='grid'>";
echo "<div class='card'>";
echo "<h3>Перезапуск PHP-FPM</h3>";
echo "<pre>sudo systemctl restart php8.1-fpm</pre>";
echo "</div>";

echo "<div class='card'>";
echo "<h3>Перезапуск Apache</h3>";
echo "<pre>sudo systemctl restart apache2</pre>";
echo "</div>";

echo "<div class='card'>";
echo "<h3>Сброс OpCache</h3>";
echo "<pre>curl -X POST https://yap-yap.ru/cache_manager.php?reset_opcache=1</pre>";
echo "</div>";
echo "</div>";

// Обработка GET параметров
if (isset($_GET['reset_opcache'])) {
    echo "<h2>🔄 СБРОС OPcache</h2>";
    if (function_exists('opcache_reset')) {
        $result = opcache_reset();
        echo "<div class='status " . ($result ? 'success' : 'error') . "'>";
        echo $result ? '✅ OpCache успешно сброшен' : '❌ Ошибка сброса OpCache';
        echo "</div>";
    } else {
        echo "<div class='status error'>❌ Функция opcache_reset недоступна</div>";
    }
}

echo "</div>";
echo "</body>";
echo "</html>";
?>
