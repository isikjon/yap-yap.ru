<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;

try {
    $db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
    $db_link->query("SET NAMES utf8;");
    
    echo "<h1>🔧 Активация Т-Банка</h1>";
    
    // Активируем существующий Т-Банк (ID: 16)
    echo "<h2>1. Активация Т-Банка:</h2>";
    
    $activate_query = $db_link->prepare("UPDATE `shop_payment_systems` SET `active` = 1 WHERE `id` = 16;");
    $result = $activate_query->execute();
    
    if ($result) {
        echo "✅ Т-Банк активирован!<br>";
    } else {
        echo "❌ Ошибка активации<br>";
    }
    
    // Обновляем параметры на тестовые
    echo "<h2>2. Обновление параметров:</h2>";
    
    $tbank_params = json_encode(array(
        "terminal_id" => "1755513866087DEMO", // Тестовый терминал
        "password" => "G2FB2Qi9fy6nyrX5"
    ));
    
    $update_query = $db_link->prepare("UPDATE `shop_payment_systems` SET `parameters_values` = ? WHERE `id` = 16;");
    $result = $update_query->execute(array($tbank_params));
    
    if ($result) {
        echo "✅ Параметры обновлены!<br>";
        echo "Terminal ID: 1755513866087DEMO<br>";
        echo "Password: G2FB2Qi9fy6nyrX5<br>";
    } else {
        echo "❌ Ошибка обновления параметров<br>";
    }
    
    // Проверяем результат
    echo "<h2>3. Проверка результата:</h2>";
    
    $check_query = $db_link->prepare("SELECT * FROM `shop_payment_systems` WHERE `id` = 16;");
    $check_query->execute();
    $tbank = $check_query->fetch();
    
    if ($tbank) {
        echo "ID: {$tbank['id']}<br>";
        echo "Название: {$tbank['name']}<br>";
        echo "Активна: " . ($tbank['active'] ? 'Да' : 'Нет') . "<br>";
        echo "Параметры: <pre>" . htmlspecialchars($tbank['parameters_values']) . "</pre>";
    }
    
    echo "<hr>";
    echo "<strong>🎯 Т-Банк готов к работе!</strong><br>";
    echo "Теперь можно тестировать платежи на сайте.";
    
} catch (Exception $e) {
    echo "❌ Ошибка: " . $e->getMessage();
}
?>
