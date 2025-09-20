<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

function logDebug($message, $data = null) {
    $timestamp = date('Y-m-d H:i:s');
    if ($data !== null) {
        error_log("[{$timestamp}] AJAX FORMS: {$message} " . print_r($data, true));
    } else {
        error_log("[{$timestamp}] AJAX FORMS: {$message}");
    }
}

function getRequestData($key, $default = '') {
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

// Support both POST and GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed'], JSON_UNESCAPED_UNICODE);
    exit();
}

logDebug("=== AJAX FORMS START ===");
logDebug("REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD']);
logDebug("REQUEST_URI: " . $_SERVER['REQUEST_URI']);
logDebug("GET data", $_GET);
logDebug("POST data", $_POST);

try {
    $action = getRequestData('action');
    logDebug("Received action: " . $action);
    
    if ($action === 'submit_request_form') {
        handleRequestForm();
    } else {
        logDebug("Unknown action: " . $action);
        echo json_encode([
            'success' => false,
            'error' => 'Неизвестное действие: ' . $action
        ], JSON_UNESCAPED_UNICODE);
    }
} catch (Throwable $e) {
    logDebug("Fatal error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => 'Внутренняя ошибка сервера',
        'debug' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

function handleRequestForm() {
    logDebug("=== HANDLING REQUEST FORM ===");
    
    $phone = trim(getRequestData('phone'));
    $message = trim(getRequestData('message'));
    $source = getRequestData('source', 'unknown');
    $car_info = trim(getRequestData('car_info'));
    $csrf_token = getRequestData('csrf_token');
    $timestamp = getRequestData('timestamp');
    
    logDebug("Form data received", [
        'phone' => $phone,
        'message' => $message,
        'source' => $source,
        'car_info' => $car_info,
        'csrf_token' => substr($csrf_token, 0, 10) . '...',
        'timestamp' => $timestamp
    ]);
    
    // Validation
    if (empty($phone)) {
        logDebug("Validation error: phone is empty");
        echo json_encode([
            'success' => false,
            'error' => 'Не указан номер телефона'
        ], JSON_UNESCAPED_UNICODE);
        return;
    }
    
    if (empty($message)) {
        logDebug("Validation error: message is empty");
        echo json_encode([
            'success' => false,
            'error' => 'Не указано сообщение'
        ], JSON_UNESCAPED_UNICODE);
        return;
    }
    
    logDebug("Validation passed, preparing email");
    
    // Prepare email data
    $site_name = 'YAP-YAP.RU';
    $admin_email = 'feechkasacha@mail.ru';
    $subject = "Новая заявка с сайта {$site_name}";
    
    $source_display = getSourceDisplayName($source);
    $user_ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $current_time = date('d.m.Y H:i:s');
    
    // Create email content
    $email_html = createRequestEmailHTML($phone, $message, $source_display, $car_info, $site_name, $current_time, $user_ip, $user_agent);
    $email_text = createRequestEmailText($phone, $message, $source_display, $car_info, $site_name, $current_time, $user_ip, $user_agent);
    
    logDebug("Email content prepared");
    
    // Try to send email
    $email_sent = false;
    $email_error = '';
    
    // Try native PHP mail function
    try {
        $headers = [
            'From: noreply@yap-yap.ru',
            'Reply-To: noreply@yap-yap.ru',
            'Content-Type: text/html; charset=UTF-8',
            'X-Mailer: PHP/' . phpversion()
        ];
        
        logDebug("Sending email via mail()", [
            'to' => $admin_email,
            'subject' => $subject
        ]);
        
        $email_sent = mail($admin_email, $subject, $email_html, implode("\r\n", $headers));
        
        if ($email_sent) {
            logDebug("Email sent successfully via mail()");
        } else {
            logDebug("Failed to send email via mail()");
            $email_error = 'Ошибка отправки email';
        }
    } catch (Exception $e) {
        logDebug("Email sending error: " . $e->getMessage());
        $email_error = 'Ошибка отправки email: ' . $e->getMessage();
    }
    
    if ($email_sent) {
        logDebug("Form processing completed successfully");
        echo json_encode([
            'success' => true,
            'message' => 'Заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.'
        ], JSON_UNESCAPED_UNICODE);
    } else {
        logDebug("Form processing failed: " . $email_error);
        echo json_encode([
            'success' => false,
            'error' => 'Ошибка при отправке заявки: ' . $email_error
        ], JSON_UNESCAPED_UNICODE);
    }
    
    logDebug("=== REQUEST FORM HANDLING COMPLETE ===");
}

function getSourceDisplayName($source) {
    $sources = [
        'question-form' => 'Форма "Есть вопросы?"',
        'footer-mobile' => 'Футер (мобильная версия)',
        'footer-desktop' => 'Футер (десктопная версия)',
        'search-menu' => 'Меню поиска',
        'search' => 'Поиск',
        'catalog' => 'Каталог',
        'product' => 'Страница товара'
    ];
    
    return $sources[$source] ?? $source;
}

function createRequestEmailHTML($phone, $message, $source, $car_info, $site_name, $timestamp, $user_ip, $user_agent) {
    $html = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Новая заявка с сайта {$site_name}</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .header { background: #0A49BC; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; }
            .field { margin: 15px 0; }
            .label { font-weight: bold; color: #0A49BC; }
            .value { margin-left: 10px; }
            .footer { background: #f8f9fa; padding: 15px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class='header'>
            <h1>Новая заявка с сайта {$site_name}</h1>
        </div>
        <div class='content'>
            <div class='field'>
                <span class='label'>Телефон:</span>
                <span class='value'>{$phone}</span>
            </div>
            <div class='field'>
                <span class='label'>Сообщение:</span>
                <div class='value'>" . nl2br(htmlspecialchars($message)) . "</div>
            </div>
            <div class='field'>
                <span class='label'>Источник:</span>
                <span class='value'>{$source}</span>
            </div>";
    
    if (!empty($car_info)) {
        $html .= "
            <div class='field'>
                <span class='label'>Информация об автомобиле:</span>
                <span class='value'>{$car_info}</span>
            </div>";
    }
    
    $html .= "
        </div>
        <div class='footer'>
            <p><strong>Дата и время:</strong> {$timestamp}</p>
            <p><strong>IP адрес:</strong> {$user_ip}</p>
            <p><strong>User Agent:</strong> {$user_agent}</p>
            <p>Письмо отправлено автоматически с сайта {$site_name}</p>
        </div>
    </body>
    </html>";
    
    return $html;
}

function createRequestEmailText($phone, $message, $source, $car_info, $site_name, $timestamp, $user_ip, $user_agent) {
    $text = "Новая заявка с сайта {$site_name}\n\n";
    $text .= "Телефон: {$phone}\n";
    $text .= "Сообщение: {$message}\n";
    $text .= "Источник: {$source}\n";
    
    if (!empty($car_info)) {
        $text .= "Информация об автомобиле: {$car_info}\n";
    }
    
    $text .= "\n---\n";
    $text .= "Дата и время: {$timestamp}\n";
    $text .= "IP адрес: {$user_ip}\n";
    $text .= "User Agent: {$user_agent}\n";
    $text .= "\nПисьмо отправлено автоматически с сайта {$site_name}";
    
    return $text;
}

logDebug("=== AJAX FORMS END ===");
?>
