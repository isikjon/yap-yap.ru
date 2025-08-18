<?php
// Простой обработчик формы для DocPart
error_reporting(E_ALL);
ini_set('display_errors', 0); // Отключаем вывод ошибок в браузер

// Устанавливаем заголовки
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

// Логируем все запросы
error_log("Form handler called: " . $_SERVER['REQUEST_METHOD'] . " " . print_r($_POST, true));

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST method allowed'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Получение данных
    $phone = trim($_POST['phone'] ?? '');
    $search_query = trim($_POST['search_query'] ?? '');
    $car_info = trim($_POST['car_info'] ?? '');
    
    // Простая валидация
    if (empty($phone)) {
        echo json_encode(['error' => 'Не указан номер телефона'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    if (empty($search_query)) {
        echo json_encode(['error' => 'Не указано что ищете'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // Проверяем, существует ли DocpartMailer
    $docpart_mailer_path = $_SERVER['DOCUMENT_ROOT'] . '/docpart_mailer.php';
    $dp_core_path = $_SERVER['DOCUMENT_ROOT'] . '/dp_core.php';
    
    if (file_exists($docpart_mailer_path) && file_exists($dp_core_path)) {
        // Используем DocpartMailer
        require_once($dp_core_path);
        require_once($docpart_mailer_path);
        
        $DP_Config = new DP_Config();
        $mail = new DocpartMailer();
        
        // Настройки
        $mail->CharSet = 'UTF-8';
        $mail->isHTML(true);
        
        // Получатель
        $admin_email = property_exists($DP_Config, 'admin_email') && !empty($DP_Config->admin_email) 
            ? $DP_Config->admin_email 
            : $DP_Config->from_email;
            
        $mail->addAddress($admin_email);
        
        // Письмо
        $site_name = property_exists($DP_Config, 'site_name') && !empty($DP_Config->site_name) 
            ? $DP_Config->site_name 
            : 'Сайт автозапчастей';
            
        $mail->Subject = "Новая заявка с сайта {$site_name}";
        $mail->Body = "
        <h2>Новая заявка</h2>
        <p><strong>Телефон:</strong> {$phone}</p>
        <p><strong>Ищет:</strong> {$search_query}</p>
        <p><strong>Автомобиль:</strong> " . ($car_info ?: 'Не указано') . "</p>
        <p><strong>Дата:</strong> " . date('d.m.Y H:i:s') . "</p>
        ";
        
        $mail->send();
        
    } else {
        // Используем стандартную функцию mail()
        $to = 'admin@yap-yap.ru'; // Замените на ваш email
        $subject = 'Новая заявка с сайта';
        $message = "
        Новая заявка:
        Телефон: {$phone}
        Ищет: {$search_query}
        Автомобиль: " . ($car_info ?: 'Не указано') . "
        Дата: " . date('d.m.Y H:i:s');
        
        $headers = [
            'From: noreply@yap-yap.ru',
            'Content-Type: text/plain; charset=UTF-8'
        ];
        
        mail($to, $subject, $message, implode("\r\n", $headers));
    }
    
    // Логируем успех
    error_log("Form submitted successfully: Phone={$phone}, Query={$search_query}");
    
    // Успешный ответ
    echo json_encode([
        'success' => true,
        'message' => 'Заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.'
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    // Логируем ошибку
    error_log("Form handler error: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Ошибка отправки заявки: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>