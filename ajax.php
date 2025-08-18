<?php
// AJAX обработчик для DocPart CMS
// Размещается как ajax.php в корневой папке

// Подключаем ядро DocPart
require_once('core/dp_core.php');

// Устанавливаем заголовки
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

// Обработка preflight запроса
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Проверяем, что это POST запрос
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Метод не разрешен'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Логируем входящий запрос
error_log("AJAX Handler - Action: " . ($_POST['action'] ?? 'none') . ", Data: " . print_r($_POST, true));

try {
    // Получаем действие
    $action = $_POST['action'] ?? '';
    
    // Обрабатываем форму вопросов
    if ($action === 'submit_question_form') {
        handleQuestionForm();
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Неизвестное действие'], JSON_UNESCAPED_UNICODE);
    }
    
} catch (Throwable $e) {
    error_log("AJAX Handler critical error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    http_response_code(500);
    echo json_encode([
        'error' => 'Произошла техническая ошибка',
        'debug' => [
            'error' => $e->getMessage(),
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ], JSON_UNESCAPED_UNICODE);
}

function handleQuestionForm() {
    global $DP_Config;
    
    // Получение и валидация данных
    $phone = trim($_POST['phone'] ?? '');
    $search_query = trim($_POST['search_query'] ?? '');
    $car_info = trim($_POST['car_info'] ?? '');
    $csrf_token = trim($_POST['csrf_token'] ?? '');
    
    $errors = [];
    
    if (empty($phone)) {
        $errors[] = 'Не указан номер телефона';
    }
    
    if (empty($search_query)) {
        $errors[] = 'Не указано что ищете';
    }
    
    // Валидация телефона
    if (!empty($phone)) {
        $phone_clean = preg_replace('/[^\d+]/', '', $phone);
        if (!preg_match('/^(\+7|8)\d{10}$/', $phone_clean)) {
            $errors[] = 'Неверный формат номера телефона';
        }
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['error' => implode(', ', $errors)], JSON_UNESCAPED_UNICODE);
        return;
    }
    
    $mail_sent = false;
    $mail_method = '';
    $admin_email = '';
    $site_name = $_SERVER['HTTP_HOST'] ?? 'Сайт автозапчастей';
    
    // Используем конфигурацию DocPart
    if (isset($DP_Config)) {
        if (property_exists($DP_Config, 'admin_email') && !empty($DP_Config->admin_email)) {
            $admin_email = $DP_Config->admin_email;
        } elseif (property_exists($DP_Config, 'from_email') && !empty($DP_Config->from_email)) {
            $admin_email = $DP_Config->from_email;
        }
        
        if (property_exists($DP_Config, 'site_name') && !empty($DP_Config->site_name)) {
            $site_name = $DP_Config->site_name;
        }
    }
    
    // Пробуем использовать DocPart маiler
    if (file_exists('lib/DocpartMailer/docpart_mailer.php')) {
        try {
            require_once('lib/DocpartMailer/docpart_mailer.php');
            
            $mail = new DocpartMailer();
            
            // Настройки письма
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            
            // Если email не найден в конфигурации
            if (empty($admin_email)) {
                $admin_email = 'admin@' . $_SERVER['HTTP_HOST'];
            }
            
            $mail->addAddress($admin_email, 'Администратор');
            $mail->Subject = "🚗 Новая заявка с сайта {$site_name}";
            
            // HTML тело письма
            $mail->Body = createEmailHTML($phone, $search_query, $car_info, $site_name);
            
            // Текстовая версия
            $mail->AltBody = createEmailText($phone, $search_query, $car_info, $site_name);
            
            $mail->send();
            $mail_sent = true;
            $mail_method = 'DocpartMailer';
            
        } catch (Exception $e) {
            error_log("DocpartMailer failed: " . $e->getMessage());
            $mail_method = 'DocpartMailer failed: ' . $e->getMessage();
        }
    }
    
    // Если DocPart mailer не сработал, используем обычную функцию mail()
    if (!$mail_sent) {
        try {
            if (empty($admin_email)) {
                $admin_email = 'admin@' . $_SERVER['HTTP_HOST'];
            }
            
            $subject = "🚗 Новая заявка с сайта {$site_name}";
            $message = createEmailText($phone, $search_query, $car_info, $site_name);
            
            $headers = [
                'From: noreply@' . $_SERVER['HTTP_HOST'],
                'Reply-To: ' . $admin_email,
                'Content-Type: text/plain; charset=UTF-8',
                'X-Mailer: DocPart CMS'
            ];
            
            $mail_sent = mail($admin_email, $subject, $message, implode("\r\n", $headers));
            $mail_method = $mail_sent ? "PHP mail() to {$admin_email}" : 'PHP mail() failed';
            
        } catch (Exception $e) {
            error_log("PHP mail() failed: " . $e->getMessage());
            $mail_method = 'PHP mail() failed: ' . $e->getMessage();
        }
    }
    
    // Логируем результат
    error_log("Question form - Phone: {$phone}, Method: {$mail_method}, Success: " . ($mail_sent ? 'YES' : 'NO'));
    
    // Возвращаем результат
    if ($mail_sent) {
        echo json_encode([
            'success' => true,
            'message' => 'Заявка успешно отправлена! Наш специалист свяжется с вами в ближайшее время.',
            'debug' => [
                'method' => $mail_method,
                'email_to' => $admin_email,
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Не удалось отправить заявку. Попробуйте позже или свяжитесь с нами по телефону.',
            'debug' => [
                'method' => $mail_method,
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ], JSON_UNESCAPED_UNICODE);
    }
}

function createEmailHTML($phone, $search_query, $car_info, $site_name) {
    $current_time = date('d.m.Y в H:i:s');
    $client_ip = $_SERVER['REMOTE_ADDR'] ?? 'Неизвестен';
    $car_display = empty($car_info) ? 'Не указан' : htmlspecialchars($car_info, ENT_QUOTES, 'UTF-8');
    
    return "
    <html>
    <head><meta charset='UTF-8'></head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
        <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px 10px 0 0; text-align: center;'>
                <h1 style='margin: 0; font-size: 24px;'>🚗 Новая заявка на автозапчасти</h1>
            </div>
            
            <div style='background: #fff3cd; border: 1px solid #ffeaa7; padding: 20px; margin: 0;'>
                <h2 style='color: #856404; margin-top: 0; font-size: 18px;'>🔥 СРОЧНО! Клиент ждет звонка:</h2>
                <p style='font-size: 22px; font-weight: bold; color: #155724; margin: 10px 0; background: #d4edda; padding: 15px; border-radius: 5px; text-align: center;'>
                    📞 " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "
                </p>
            </div>
            
            <div style='background: #f8f9fa; padding: 20px; border: 1px solid #dee2e6;'>
                <table style='width: 100%; border-collapse: collapse;'>
                    <tr>
                        <td style='padding: 12px; border: 1px solid #dee2e6; background: #e9ecef; font-weight: bold; width: 30%;'>
                            🔍 Что ищет:
                        </td>
                        <td style='padding: 12px; border: 1px solid #dee2e6; background: white;'>
                            " . htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8') . "
                        </td>
                    </tr>
                    <tr>
                        <td style='padding: 12px; border: 1px solid #dee2e6; background: #e9ecef; font-weight: bold;'>
                            🚗 Автомобиль:
                        </td>
                        <td style='padding: 12px; border: 1px solid #dee2e6; background: white;'>
                            {$car_display}
                        </td>
                    </tr>
                    <tr>
                        <td style='padding: 12px; border: 1px solid #dee2e6; background: #e9ecef; font-weight: bold;'>
                            📅 Дата заявки:
                        </td>
                        <td style='padding: 12px; border: 1px solid #dee2e6; background: white;'>
                            {$current_time}
                        </td>
                    </tr>
                </table>
            </div>
            
            <div style='background: #d1ecf1; border: 1px solid #bee5eb; padding: 20px; border-radius: 0 0 10px 10px;'>
                <h3 style='color: #0c5460; margin-top: 0;'>⚡ Рекомендуемые действия:</h3>
                <ol style='color: #0c5460;'>
                    <li><strong>Позвонить клиенту в течение 5-10 минут</strong></li>
                    <li>Уточнить модель и год автомобиля</li>
                    <li>Подобрать нужные запчасти</li>
                    <li>Сделать коммерческое предложение</li>
                </ol>
            </div>
        </div>
    </body>
    </html>
    ";
}

function createEmailText($phone, $search_query, $car_info, $site_name) {
    $current_time = date('d.m.Y H:i:s');
    $car_display = !empty($car_info) ? $car_info : 'Не указан';
    
    return "
🚗 НОВАЯ ЗАЯВКА НА АВТОЗАПЧАСТИ

🔥 СРОЧНО! КЛИЕНТ ЖДЕТ ЗВОНКА!
Телефон: {$phone}

Что ищет: {$search_query}
Автомобиль: {$car_display}
Дата: {$current_time}

Рекомендации:
1. Позвонить клиенту в течение 5-10 минут
2. Уточнить модель и год автомобиля
3. Подобрать нужные запчасти
4. Сделать коммерческое предложение

Отправлено с сайта: {$site_name}
    ";
}
?>