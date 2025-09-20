<?php
echo "<h1>⚡ БЫСТРЫЙ СБРОС КЕША</h1>";
echo "<p><strong>Время начала:</strong> " . date('Y-m-d H:i:s') . "</p>";

$results = [];

// 1. Сброс OpCache
echo "<h2>1. Сброс OpCache</h2>";
if (function_exists('opcache_reset')) {
    $start = microtime(true);
    $result = opcache_reset();
    $time = round((microtime(true) - $start) * 1000, 2);

    if ($result) {
        echo "✅ <strong>OpCache сброшен успешно</strong> ($time ms)<br>";
        $results[] = "OpCache сброшен";
    } else {
        echo "❌ <strong>Ошибка сброса OpCache</strong><br>";
        $results[] = "Ошибка OpCache";
    }
} else {
    echo "⚠️ <strong>Функция opcache_reset недоступна</strong><br>";
    $results[] = "OpCache недоступен";
}

// 2. Проверка статуса OpCache после сброса
echo "<h2>2. Проверка статуса OpCache</h2>";
if (function_exists('opcache_get_status')) {
    $status = opcache_get_status();
    if ($status && isset($status['opcache_statistics'])) {
        $stats = $status['opcache_statistics'];
        echo "<strong>Файлов в кеше:</strong> {$stats['num_cached_scripts']}<br>";
        echo "<strong>Хитов:</strong> {$stats['hits']}<br>";
        echo "<strong>Промахов:</strong> {$stats['misses']}<br>";
    }
}

// 3. Краткая информация о системе
echo "<h2>3. Системная информация</h2>";
echo "<strong>PHP Version:</strong> " . phpversion() . "<br>";
echo "<strong>Время на сервере:</strong> " . date('H:i:s') . "<br>";
echo "<strong>Память:</strong> " . round(memory_get_peak_usage() / 1024 / 1024, 2) . " MB<br>";

echo "<h2>🎯 РЕЗУЛЬТАТ</h2>";
if (in_array("OpCache сброшен", $results)) {
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 4px;'>";
    echo "✅ <strong>Кеш успешно сброшен!</strong><br>";
    echo "<p>Теперь попробуйте создать заказ:</p>";
    echo "<p><a href='https://yap-yap.ru/cart' target='_blank'>https://yap-yap.ru/cart</a></p>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb; border-radius: 4px;'>";
    echo "❌ <strong>Проблемы со сбросом кеша</strong><br>";
    echo "<p>Попробуйте выполнить полное исправление:</p>";
    echo "<p><a href='fix_cache_problem.php'>🔧 Полное исправление</a></p>";
    echo "</div>";
}

echo "<hr>";
echo "<p><strong>Время завершения:</strong> " . date('Y-m-d H:i:s') . "</p>";

// Редирект через 5 секунд если успешно
if (in_array("OpCache сброшен", $results)) {
    echo "<script>";
    echo "setTimeout(function() {";
    echo "  if (confirm('Кеш сброшен успешно! Перейти к тестированию API?')) {";
    echo "    window.location.href = 'test_api_after_fix.php';";
    echo "  }";
    echo "}, 2000);";
    echo "</script>";
}
?>
