<?php
// ПРОСТОЙ ТЕСТ API ПОСЛЕ ИСПРАВЛЕНИЙ
header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Europe/Moscow');

echo "<!DOCTYPE html><html><head><title>Т-Банк API Тест</title></head><body>";
echo "<h1>🧪 Т-Банк API Тест (без поля time)</h1>";

// Тест 1: Проверка структуры таблицы
echo "<h2>1. Проверка структуры таблицы</h2>";
try {
    require_once('config.php');
    $DP_Config = new DP_Config;
    $pdo = new PDO('mysql:host=' . $DP_Config->host . ';dbname=' . $DP_Config->db, $DP_Config->user, $DP_Config->password);
    $pdo->query('SET NAMES utf8;');

    $result = $pdo->query("DESCRIBE `{$DP_Config->db}`.`shop_orders`");
    $columns = $result->fetchAll(PDO::FETCH_COLUMN, 0);

    echo "<div style='color: green;'>✅ Подключение к БД успешно</div>";
    echo "<strong>Доступные поля:</strong> " . implode(', ', $columns) . "<br>";
    echo "<strong>Поле time:</strong> " . (in_array('time', $columns) ? '✅ Есть' : '❌ Отсутствует') . "<br>";
} catch (Exception $e) {
    echo "<div style='color: red;'>❌ Ошибка БД: " . $e->getMessage() . "</div>";
}

// Тест 2: Прямой INSERT без time
echo "<h2>2. Тест INSERT без поля time</h2>";
try {
    $sql = "INSERT INTO `{$DP_Config->db}`.`shop_orders`
            (`user_id`, `session_id`, `successfully_created`, `status`, `paid`, `how_get`, `how_get_json`, `phone_not_auth`, `email_not_auth`)
            VALUES (0, 99999, 0, 1, 0, 1, '{\"test\":\"simple\"}', '79999999999', 'test@test.com')";

    $result = $pdo->query($sql);
    if ($result) {
        $orderId = $pdo->lastInsertId();
        echo "<div style='color: green;'>✅ INSERT успешен! ID заказа: $orderId</div>";

        // Удаляем тестовый заказ
        $pdo->query("DELETE FROM `{$DP_Config->db}`.`shop_orders` WHERE id = $orderId");
        echo "<div style='color: blue;'>🗑️ Тестовый заказ удален</div>";
    } else {
        echo "<div style='color: red;'>❌ INSERT не удался</div>";
    }
} catch (Exception $e) {
    echo "<div style='color: red;'>❌ Ошибка INSERT: " . $e->getMessage() . "</div>";
}

// Тест 3: Вызов API
echo "<h2>3. Тест API</h2>";
$testData = [
    "customer_name" => "Тестовый Пользователь",
    "customer_phone" => "79999999999",
    "customer_email" => "test@example.com",
    "order_comment" => "Тест без time",
    "delivery_method" => "pickup",
    "payment_method" => "tbank",
    "session_token" => "simple_test_" . time(),
    "cart_items" => [
        [
            "product_type" => 1,
            "product_id" => 87,
            "price" => 500,
            "count_need" => 1,
            "t2_manufacturer" => "Test",
            "t2_article" => "",
            "t2_name" => "Тестовый товар",
            "t2_exist" => 100,
            "t2_time_to_exe" => 0,
            "t2_storage" => "catalog",
            "t2_product_json" => "{}"
        ]
    ]
];

$ch = curl_init('https://yap-yap.ru/api/create_cart_order.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<strong>HTTP Код:</strong> $httpCode<br>";
if ($response) {
    $json = json_decode($response, true);
    if ($json && isset($json['success'])) {
        if ($json['success']) {
            echo "<div style='color: green; padding: 10px; border: 2px solid green; margin: 10px 0; border-radius: 5px;'>";
            echo "🎉 <strong>УСПЕХ!</strong> API работает без поля time!<br>";
            echo "Теперь оплата в корзине должна работать.";
            echo "</div>";
        } else {
            echo "<div style='color: red; padding: 10px; border: 2px solid red; margin: 10px 0; border-radius: 5px;'>";
            echo "❌ API вернул ошибку: " . ($json['message'] ?? 'Неизвестная ошибка');
            echo "</div>";
        }
    } else {
        echo "<div style='color: orange; padding: 10px; border: 2px solid orange; margin: 10px 0; border-radius: 5px;'>";
        echo "⚠️ Ответ API: <pre>" . htmlspecialchars($response) . "</pre>";
        echo "</div>";
    }
} else {
    echo "<div style='color: red;'>❌ Нет ответа от API</div>";
}

// Итог
echo "<h2>🎯 РЕЗУЛЬТАТ:</h2>";
if ($httpCode === 200) {
    echo "<div style='color: green; font-size: 18px; font-weight: bold;'>✅ ВСЁ РАБОТАЕТ! Можно тестировать оплату в корзине.</div>";
    echo "<br><a href='https://yap-yap.ru/cart' target='_blank' style='background: green; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🛒 Тестировать в корзине</a>";
} else {
    echo "<div style='color: red; font-size: 18px; font-weight: bold;'>❌ Ещё есть проблемы. Проверьте логи.</div>";
}

echo "<br><br><strong>Время теста:</strong> " . date('Y-m-d H:i:s');
echo "</body></html>";
?>
