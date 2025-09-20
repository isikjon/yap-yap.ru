<?php
// БЫСТРЫЙ ТЕСТ ПРОЦЕССА ОПЛАТЫ
header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Europe/Moscow');

echo "<!DOCTYPE html><html><head><title>Быстрый тест оплаты</title></head><body>";
echo "<h1>⚡ БЫСТРЫЙ ТЕСТ ОПЛАТЫ Т-БАНКА</h1>";
echo "<p>Тестируем обновленный API с правильными названиями полей</p>";

// Подключаемся к БД
require_once('config.php');
$DP_Config = new DP_Config;
$db_link = new PDO('mysql:host=' . $DP_Config->host . ';dbname=' . $DP_Config->db, $DP_Config->user, $DP_Config->password);
$db_link->query('SET NAMES utf8;');

// Тестовые данные
$testData = [
    "customer_name" => "Тест Быстрый",
    "customer_phone" => "+7(999)111-22-33",
    "customer_email" => "quick@test.com",
    "order_comment" => "Быстрый тест оплаты",
    "delivery_method" => "pickup",
    "payment_method" => "tbank",
    "session_token" => "quick_test_" . time(),
    "cart_items" => [
        [
            "product_type" => 1,
            "product_id" => 87,
            "price" => 500,
            "count_need" => 1,
            "t2_manufacturer" => "Castrol",
            "t2_article" => "",
            "t2_name" => "Castrol EDGE 5W-30 1L",
            "t2_exist" => 100,
            "t2_time_to_exe" => 0,
            "t2_storage" => "catalog",
            "t2_product_json" => '{"id":87,"name":"Castrol EDGE 5W-30 1L","price":"500.00"}'
        ]
    ]
];

echo "<h2>1️⃣ ШАГ 1: Создание заказа</h2>";

// Отправляем запрос к ОБНОВЛЕННОМУ API
$ch = curl_init('https://yap-yap.ru/api/create_cart_order_simple.php');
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
            $order_id = $json['order_id'];
            $operation_id = $json['operation_id'];

            echo "<div style='color: green; padding: 15px; border: 2px solid green; margin: 10px 0; border-radius: 5px;'>";
            echo "✅ <strong>УСПЕХ!</strong><br>";
            echo "📦 Заказ ID: <strong>$order_id</strong><br>";
            echo "💰 Операция ID: <strong>$operation_id</strong><br>";
            echo "💵 Сумма: <strong>{$json['total_amount']} ₽</strong>";
            echo "</div>";

            echo "<h2>2️⃣ ШАГ 2: Проверка данных в БД</h2>";

            // Проверяем заказ
            $query = $db_link->query("SELECT * FROM `{$DP_Config->db}`.`shop_orders` WHERE id = $order_id");
            $order = $query->fetch(PDO::FETCH_ASSOC);

            if ($order) {
                echo "<div style='background: #f0f8ff; padding: 10px; margin: 5px 0; border-radius: 3px;'>";
                echo "✅ Заказ найден: {$order['id']} - {$order['phone_not_auth']}";
                echo "</div>";
            }

            // Проверяем товары
            $query = $db_link->query("SELECT COUNT(*) as count FROM `{$DP_Config->db}`.`shop_orders_items` WHERE order_id = $order_id");
            $items_count = $query->fetch()['count'];

            echo "<div style='background: #f0fff0; padding: 10px; margin: 5px 0; border-radius: 3px;'>";
            echo "✅ Товаров в заказе: $items_count";
            echo "</div>";

            // Проверяем операцию
            if ($operation_id) {
                $query = $db_link->query("SELECT * FROM `{$DP_Config->db}`.`shop_users_accounting` WHERE id = $operation_id");
                $operation = $query->fetch(PDO::FETCH_ASSOC);

                if ($operation) {
                    echo "<div style='background: #fffacd; padding: 10px; margin: 5px 0; border-radius: 3px;'>";
                    echo "✅ Операция найдена: {$operation['id']} - Код операции: {$operation['operation_code']} - {$operation['amount']} ₽";
                    echo "</div>";
                }
            }

            echo "<h2>3️⃣ ШАГ 3: Инициация оплаты Т-Банка</h2>";

            // Пытаемся инициализировать оплату
            $payment_data = ['order_id' => $order_id];
            $ch = curl_init('https://yap-yap.ru/content/shop/finance/payment_systems/tinkoff/initiate_payment.php');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payment_data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            $payment_response = curl_exec($ch);
            $payment_http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            echo "<strong>HTTP Код оплаты:</strong> $payment_http_code<br>";
            if ($payment_response) {
                $payment_json = json_decode($payment_response, true);
                if ($payment_json && isset($payment_json['success'])) {
                    if ($payment_json['success']) {
                        echo "<div style='color: green; padding: 15px; border: 2px solid green; margin: 10px 0; border-radius: 5px;'>";
                        echo "🎉 <strong>ОПЛАТА ИНИЦИИРОВАНА!</strong><br>";
                        echo "🔗 <a href='{$payment_json['payment_url']}' target='_blank'>Открыть платежную форму</a>";
                        echo "</div>";
                    } else {
                        echo "<div style='color: red; padding: 15px; border: 2px solid red; margin: 10px 0; border-radius: 5px;'>";
                        echo "❌ Ошибка оплаты: {$payment_json['message']}";
                        echo "</div>";
                    }
                } else {
                    echo "<div style='color: orange; padding: 15px; border: 2px solid orange; margin: 10px 0; border-radius: 5px;'>";
                    echo "⚠️ Ответ оплаты: <pre>" . htmlspecialchars($payment_response) . "</pre>";
                    echo "</div>";
                }
            }

        } else {
            echo "<div style='color: red; padding: 15px; border: 2px solid red; margin: 10px 0; border-radius: 5px;'>";
            echo "❌ Ошибка создания заказа: {$json['message']}";
            echo "</div>";
        }
    } else {
        echo "<div style='color: orange; padding: 15px; border: 2px solid orange; margin: 10px 0; border-radius: 5px;'>";
        echo "⚠️ Ответ API: <pre>" . htmlspecialchars($response) . "</pre>";
        echo "</div>";
    }
} else {
    echo "<div style='color: red; padding: 10px; border: 1px solid red; margin: 10px 0;'>❌ Нет ответа от API</div>";
}

echo "<h2>📊 СТАТИСТИКА</h2>";

// Количество заказов
$query = $db_link->query("SELECT COUNT(*) as count FROM `{$DP_Config->db}`.`shop_orders`");
$orders_count = $query->fetch()['count'];

$query = $db_link->query("SELECT COUNT(*) as count FROM `{$DP_Config->db}`.`shop_users_accounting`");
$operations_count = $query->fetch()['count'];

echo "<div style='background: #f8f9fa; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
echo "<strong>Всего заказов в БД:</strong> $orders_count<br>";
echo "<strong>Всего операций в БД:</strong> $operations_count";
echo "</div>";

echo "<div style='background: #e8f4f8; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
echo "<strong>📋 Следующие шаги:</strong><br>";
echo "1. Если оплата инициализирована - откройте ссылку<br>";
echo "2. Протестируйте оплату тестовой картой Т-Банка<br>";
echo "3. Проверьте логи для отладки<br>";
echo "4. <a href='debug_database.php'>🔍 Проверить данные в БД</a>";
echo "</div>";

echo "<br><strong>Время теста:</strong> " . date('Y-m-d H:i:s');
echo "</body></html>";
?>
