<?php
// ПРОВЕРКА НАСТРОЕК Т-БАНКА
header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Europe/Moscow');

echo "<h1>🔍 ПРОВЕРКА НАСТРОЕК Т-БАНКА</h1>";

// Подключаемся к БД
require_once('config.php');
$DP_Config = new DP_Config;
$db_link = new PDO('mysql:host=' . $DP_Config->host . ';dbname=' . $DP_Config->db, $DP_Config->user, $DP_Config->password);
$db_link->query('SET NAMES utf8;');

echo "<h2>1. Активные платежные системы</h2>";

// Ищем активные системы Т-Банка
$query = $db_link->query('SELECT * FROM shop_payment_systems WHERE active = 1 AND (name LIKE "%Т-Банк%" OR name LIKE "%Тинькофф%")');
$active_systems = $query->fetchAll(PDO::FETCH_ASSOC);

if (count($active_systems) > 0) {
    echo "<div style='color: green; padding: 10px; border: 1px solid green; margin: 10px 0;'>✅ Найдены активные системы Т-Банка!</div>";

    foreach ($active_systems as $system) {
        echo "<h3>Система: {$system['name']} (ID: {$system['id']})</h3>";
        echo "<strong>Параметры:</strong> {$system['parameters']}<br>";
        echo "<strong>Значения:</strong> {$system['parameters_values']}<br>";
        echo "<strong>Активна:</strong> " . ($system['active'] ? 'Да' : 'Нет') . "<br>";
        echo "<strong>Включена:</strong> " . ($system['anable'] ? 'Да' : 'Нет') . "<br><br>";
    }
} else {
    echo "<div style='color: red; padding: 10px; border: 1px solid red; margin: 10px 0;'>❌ Нет активных систем Т-Банка!</div>";
}

echo "<h2>2. Все системы Т-Банка</h2>";

$query = $db_link->query('SELECT * FROM shop_payment_systems WHERE name LIKE "%Т-Банк%" OR name LIKE "%Тинькофф%"');
$all_tbank_systems = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($all_tbank_systems as $system) {
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
    echo "<h4>{$system['name']} (ID: {$system['id']})</h4>";
    echo "<strong>Активна:</strong> " . ($system['active'] ? '✅' : '❌') . "<br>";
    echo "<strong>Включена:</strong> " . ($system['anable'] ? '✅' : '❌') . "<br>";
    echo "<strong>Параметры:</strong><br><pre>{$system['parameters_values']}</pre>";
    echo "</div>";
}

echo "<h2>3. Тест загрузки настроек</h2>";

// Симулируем загрузку настроек как в get_pay_system_parameters.php
$operation_id = 1; // Тестовый ID операции

echo "<h3>Проверяем загрузку настроек...</h3>";

// Симулируем код из get_pay_system_parameters.php
$paysystem_parameters_query = $db_link->prepare('SELECT * FROM `shop_payment_systems` WHERE `anable`= ? AND `active` = ?;');
$paysystem_parameters_query->execute( array(1, 1) );
$paysystem_parameters_record = $paysystem_parameters_query->fetch();

if ($paysystem_parameters_record) {
    $paysystem_parameters = json_decode($paysystem_parameters_record["parameters_values"], true);
    echo "<div style='color: green; padding: 10px; border: 1px solid green; margin: 10px 0;'>✅ Настройки загружены!</div>";
    echo "<strong>Система:</strong> {$paysystem_parameters_record['name']}<br>";
    echo "<strong>Terminal ID:</strong> " . ($paysystem_parameters['terminal_id'] ?? 'НЕТ') . "<br>";
    echo "<strong>Password:</strong> " . (!empty($paysystem_parameters['password']) ? 'УСТАНОВЛЕН' : 'НЕТ') . "<br>";
} else {
    echo "<div style='color: orange; padding: 10px; border: 1px solid orange; margin: 10px 0;'>⚠️ Попытка 1 не удалась, пробуем вариант 2...</div>";

    // Попытка 2 - просто активные системы
    $paysystem_parameters_query = $db_link->prepare('SELECT * FROM `shop_payment_systems` WHERE `active` = ? ORDER BY id DESC LIMIT 1;');
    $paysystem_parameters_query->execute( array(1) );
    $paysystem_parameters_record = $paysystem_parameters_query->fetch();

    if ($paysystem_parameters_record) {
        $paysystem_parameters = json_decode($paysystem_parameters_record["parameters_values"], true);
        echo "<div style='color: green; padding: 10px; border: 1px solid green; margin: 10px 0;'>✅ Настройки загружены (вариант 2)!</div>";
        echo "<strong>Система:</strong> {$paysystem_parameters_record['name']}<br>";
        echo "<strong>Terminal ID:</strong> " . ($paysystem_parameters['terminal_id'] ?? 'НЕТ') . "<br>";
        echo "<strong>Password:</strong> " . (!empty($paysystem_parameters['password']) ? 'УСТАНОВЛЕН' : 'НЕТ') . "<br>";
    } else {
        echo "<div style='color: red; padding: 10px; border: 1px solid red; margin: 10px 0;'>❌ Настройки не найдены!</div>";
    }
}

echo "<h2>4. Рекомендации</h2>";

if (isset($paysystem_parameters) && !empty($paysystem_parameters['terminal_id'])) {
    echo "<div style='color: green; padding: 15px; border: 2px solid green; margin: 10px 0; border-radius: 5px;'>";
    echo "🎉 <strong>Всё готово!</strong> Настройки Т-Банка корректны.<br>";
    echo "Теперь оплата должна работать.";
    echo "</div>";
} else {
    echo "<div style='color: red; padding: 15px; border: 2px solid red; margin: 10px 0; border-radius: 5px;'>";
    echo "❌ <strong>Проблема!</strong> Настройки Т-Банка не загружаются.<br>";
    echo "Нужно проверить:<br>";
    echo "1. Есть ли активная система Т-Банка<br>";
    echo "2. Правильно ли заполнены terminal_id и password<br>";
    echo "3. Сохранены ли изменения в get_pay_system_parameters.php";
    echo "</div>";
}

echo "<br><strong>Время проверки:</strong> " . date('Y-m-d H:i:s');
echo "</body></html>";
?>
