<?php
/**
 * Скрипт для добавления кода операции оплаты корзины
 * Запускается один раз для настройки системы
 */

require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;

echo "<h1>🔧 Настройка кода операции для Т-Банка</h1>";

try {
    $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
    $db_link->query("SET NAMES utf8;");
    echo "✅ Подключение к БД успешно<br>";
} catch (PDOException $e) {
    echo "❌ Ошибка подключения к БД: " . $e->getMessage() . "<br>";
    exit;
}

// Проверяем код операции cart_payment
echo "<h2>1. Проверка кода операции</h2>";
$code_query = $db_link->prepare("SELECT * FROM `shop_accounting_codes` WHERE `key` = ?;");
$code_query->execute(array('cart_payment'));
$code_record = $code_query->fetch();

if ($code_record) {
    echo "✅ Код операции 'cart_payment' уже существует (ID: {$code_record['id']})<br>";
} else {
    echo "❌ Код операции 'cart_payment' НЕ найден<br>";
    
    // Проверяем структуру таблицы
    echo "<h3>2. Проверка структуры таблицы</h3>";
    try {
        $table_query = $db_link->query("DESCRIBE `shop_accounting_codes`;");
        $columns = $table_query->fetchAll(PDO::FETCH_ASSOC);
        
        echo "📋 Структура таблицы shop_accounting_codes:<br>";
        foreach ($columns as $column) {
            echo "&nbsp;&nbsp;&nbsp;&nbsp;{$column['Field']} - {$column['Type']} ({$column['Null']})<br>";
        }
        
        // Пробуем добавить код операции
        echo "<h3>3. Добавление кода операции</h3>";
        $insert_query = $db_link->prepare("INSERT INTO `shop_accounting_codes` (`key`, `name`, `system`) VALUES (?, ?, ?);");
        $result = $insert_query->execute(array(
            'cart_payment',
            'Оплата корзины через Т-Банк',
            0  // system = 0 (не системный)
        ));
        
        if ($result) {
            echo "✅ Код операции 'cart_payment' успешно добавлен в базу данных<br>";
            
            // Проверяем, что действительно добавился
            $check_query = $db_link->prepare("SELECT * FROM `shop_accounting_codes` WHERE `key` = ?;");
            $check_query->execute(array('cart_payment'));
            $new_record = $check_query->fetch();
            
            if ($new_record) {
                echo "✅ Подтверждение: код операции найден с ID: {$new_record['id']}<br>";
            } else {
                echo "⚠️ Код операции не найден после добавления<br>";
            }
        } else {
            echo "❌ Ошибка при добавлении кода операции<br>";
            
            // Получаем детали ошибки
            $error_info = $insert_query->errorInfo();
            echo "🔍 Детали ошибки: " . json_encode($error_info) . "<br>";
        }
        
    } catch (Exception $e) {
        echo "❌ Ошибка при работе с таблицей: " . $e->getMessage() . "<br>";
    }
}

// Проверяем права доступа к таблице
echo "<h2>4. Проверка прав доступа</h2>";
try {
    $user_query = $db_link->query("SELECT USER() as current_user;");
    $user_record = $user_query->fetch();
    echo "👤 Текущий пользователь БД: {$user_record['current_user']}<br>";
    
    $grants_query = $db_link->query("SHOW GRANTS FOR CURRENT_USER();");
    $grants = $grants_query->fetchAll(PDO::FETCH_COLUMN);
    
    echo "🔑 Права пользователя:<br>";
    foreach ($grants as $grant) {
        echo "&nbsp;&nbsp;&nbsp;&nbsp;{$grant}<br>";
    }
    
} catch (Exception $e) {
    echo "⚠️ Не удалось проверить права: " . $e->getMessage() . "<br>";
}

echo "<br><hr>";
echo "<small>Скрипт выполнен: " . date('Y-m-d H:i:s') . "</small>";
?>
