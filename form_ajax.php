<?php
// Обработчик формы интегрированный с DocPart CMS
// Разместите в корневой папке как form_ajax.php

// Проверяем, что это AJAX запрос к нашей форме
if (isset($_POST['action']) && $_POST['action'] === 'submit_question_form') {
    
    // Подключаем DocPart Core
    require_once('core/dp_core.php');
    
    // Устанавливаем заголовки для JSON
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
    
    try {
        // Получение и валидация данных
        $phone = trim($_POST['phone'] ?? '');
        $search_query = trim($_POST['search_query'] ?? '');
        $car_info = trim($_POST['car_info'] ?? '');
        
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
            exit;
        }
        
        $mail_sent = false;
        $mail_method = '';
        
        // Пробуем использовать DocPart маiler
        if (file_exists('lib/DocpartMailer/docpart_mailer.php')) {
            try {
                require_once('lib/DocpartMailer/docpart_mailer.php');
                
                $DP_Config = new DP_Config();
                $mail = new DocpartMailer();
                
                // Настройки письма
                $mail->CharSet = 'UTF-8';
                $mail->isHTML(true);
                
                // Получатель
                $admin_email = property_exists($DP_Config, 'admin_email') && !empty($DP_Config->admin_email) 
                    ? $DP_Config->admin_email 
                    : (property_exists($DP_Config, 'from_email') ? $DP_Config->from_email : 'admin@' . $_SERVER['HTTP_HOST']);
                    
                $mail->addAddress($admin_email, 'Администратор');
                
                // Название сайта
                $site_name = property_exists($DP_Config, 'site_name') && !empty($DP_Config->site_name) 
                    ? $DP_Config->site_name 
                    : 'Сайт автозапчастей';
                    
                $mail->Subject = "🚗 Новая заявка с сайта {$site_name}";
                
                // HTML тело письма
                $mail->Body = createQuestionFormEmail($phone, $search_query, $car_info, $site_name);
                
                // Текстовая версия
                $mail->AltBody = createQuestionFormEmailText($phone, $search_query, $car_info, $site_name);
                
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
            $to = 'admin@' . $_SERVER['HTTP_HOST'];
            $subject = 'Новая заявка с сайта';
            $message = createQuestionFormEmailText($phone, $search_query, $car_info, $_SERVER['HTTP_HOST']);
            
            $headers = [
                'From: noreply@' . $_SERVER['HTTP_HOST'],
                'Content-Type: text/plain; charset=UTF-8'
            ];
            
            $mail_sent = mail($to, $subject, $message, implode("\r\n", $headers));
            $mail_method = $mail_sent ? 'PHP mail()' : 'mail() failed';
        }
        
        // Возврат результата
        if ($mail_sent) {
            echo json_encode([
                'success' => true,
                'message' => 'Заявка успешно отправлена! Наш специалист свяжется с вами в ближайшее время.',
                'debug' => ['method' => $mail_method, 'timestamp' => date('Y-m-d H:i:s')]
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'error' => 'Не удалось отправить заявку. Попробуйте позже.',
                'debug' => ['method' => $mail_method]
            ], JSON_UNESCAPED_UNICODE);
        }
        
    } catch (Exception $e) {
        error_log("Form handler error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'error' => 'Произошла техническая ошибка. Попробуйте позже.'
        ], JSON_UNESCAPED_UNICODE);
    }
    
    exit; // Важно! Останавливаем выполнение, чтобы DocPart не продолжил обработку
}

// Функции для создания писем
function createQuestionFormEmail($phone, $search_query, $car_info, $site_name) {
    return "
    <html>
    <head><meta charset='UTF-8'></head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
        <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
            <h2 style='color: #333; border-bottom: 2px solid #0066cc; padding-bottom: 10px;'>
                🚗 Новая заявка на автозапчасти
            </h2>
            
            <div style='background: #f9f9f9; padding: 20px; margin: 20px 0; border-radius: 5px;'>
                <h3 style='color: #d9534f; margin-top: 0;'>🔥 СРОЧНО! Клиент ждет звонка:</h3>
                <p style='font-size: 18px; font-weight: bold; color: #28a745;'>{$phone}</p>
            </div>
            
            <table style='width: 100%; border-collapse: collapse;'>
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>
                        🔍 Что ищет:
                    </td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>
                        " . htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8') . "
                    </td>
                </tr>
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>
                        🚗 Автомобиль:
                    </td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>
                        " . (empty($car_info) ? 'Не указан' : htmlspecialchars($car_info, ENT_QUOTES, 'UTF-8')) . "
                    </td>
                </tr>
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>
                        📅 Дата заявки:
                    </td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>
                        " . date('d.m.Y в H:i:s') . "
                    </td>
                </tr>
            </table>
            
            <div style='margin-top: 20px; padding: 15px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px;'>
                <h4 style='color: #155724; margin-top: 0;'>⚡ Рекомендуемые действия:</h4>
                <ol style='color: #155724;'>
                    <li>Позвонить клиенту в течение 5-10 минут</li>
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

function createQuestionFormEmailText($phone, $search_query, $car_info, $site_name) {
    return "
Новая заявка с сайта {$site_name}

СРОЧНО! КЛИЕНТ ЖДЕТ ЗВОНКА!
Телефон: {$phone}

Что ищет: {$search_query}
Автомобиль: " . ($car_info ?: 'Не указан') . "
Дата: " . date('d.m.Y H:i:s') . "

Рекомендации:
1. Позвонить клиенту в течение 5-10 минут
2. Уточнить модель и год автомобиля
3. Подобрать нужные запчасти
4. Сделать коммерческое предложение
    ";
}

// Если это не наша форма, позволяем DocPart продолжить обычную обработку
?>