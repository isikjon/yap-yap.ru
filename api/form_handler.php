<?php
// Обработчик формы для DocPart CMS - размещается в папке /api/

// Отключаем вывод ошибок в браузер
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Устанавливаем заголовки
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

// Обработка preflight запроса
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Логируем все запросы для отладки
error_log("API Form Handler - Method: " . $_SERVER['REQUEST_METHOD'] . ", Data: " . print_r($_POST, true));

try {
    // Проверка метода запроса
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'Разрешен только POST запрос'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Получение данных из POST
    $phone = trim($_POST['phone'] ?? '');
    $search_query = trim($_POST['search_query'] ?? '');
    $car_info = trim($_POST['car_info'] ?? '');
    $csrf_token = trim($_POST['csrf_token'] ?? '');
    
    // Простая валидация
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
    
    // Проверка CSRF токена (базовая проверка на наличие)
    if (empty($csrf_token)) {
        $errors[] = 'Отсутствует токен безопасности';
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['error' => implode(', ', $errors)], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // Определяем пути к файлам DocPart
    $root_path = dirname(__DIR__); // Поднимаемся на уровень выше из папки api
    
    // Основные пути для вашей структуры
    $docpart_mailer_path = $root_path . '/lib/DocpartMailer/docpart_mailer.php';
    $dp_core_path = $root_path . '/core/dp_core.php';
    
    // Альтернативные пути (если файлы в другой структуре)
    $alt_paths = [
        $root_path . '/docpart_mailer.php',
        $root_path . '/includes/docpart_mailer.php',
        $root_path . '/lib/docpart_mailer.php',
        $root_path . '/core/docpart_mailer.php',
        $root_path . '/system/docpart_mailer.php'
    ];
    
    $mail_sent = false;
    $mail_method = '';
    $config_data = [];
    
    // Пробуем использовать DocpartMailer
    $docpart_found = false;
    if (file_exists($docpart_mailer_path) && file_exists($dp_core_path)) {
        $docpart_found = true;
    } else {
        // Проверяем альтернативные пути
        foreach ($alt_paths as $alt_path) {
            $alt_core = str_replace('docpart_mailer.php', 'dp_core.php', $alt_path);
            // Для случая lib/DocpartMailer нужно особый путь к core
            if (strpos($alt_path, 'lib/DocpartMailer') !== false) {
                $alt_core = $root_path . '/core/dp_core.php';
            }
            if (file_exists($alt_path) && file_exists($alt_core)) {
                $docpart_mailer_path = $alt_path;
                $dp_core_path = $alt_core;
                $docpart_found = true;
                break;
            }
        }
    }
    
    if ($docpart_found) {
        try {
            require_once($dp_core_path);
            require_once($docpart_mailer_path);
            
            $DP_Config = new DP_Config();
            $mail = new DocpartMailer();
            
            // Сохраняем данные конфигурации для отладки
            $config_data = [
                'admin_email' => property_exists($DP_Config, 'admin_email') ? $DP_Config->admin_email : 'не задан',
                'from_email' => property_exists($DP_Config, 'from_email') ? $DP_Config->from_email : 'не задан',
                'site_name' => property_exists($DP_Config, 'site_name') ? $DP_Config->site_name : 'Сайт автозапчастей'
            ];
            
            // Настройки письма
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            
            // Получатель из конфигурации
            $admin_email = property_exists($DP_Config, 'admin_email') && !empty($DP_Config->admin_email) 
                ? $DP_Config->admin_email 
                : $DP_Config->from_email;
                
            if (empty($admin_email)) {
                throw new Exception('Не настроен email администратора в конфигурации DocPart');
            }
                
            $mail->addAddress($admin_email, 'Администратор');
            
            // Название сайта
            $site_name = property_exists($DP_Config, 'site_name') && !empty($DP_Config->site_name) 
                ? $DP_Config->site_name 
                : 'Сайт автозапчастей';
                
            $mail->Subject = "🚗 Новая заявка с сайта {$site_name}";
            
            // HTML тело письма
            $mail->Body = createEmailBody($phone, $search_query, $car_info, $site_name);
            
            // Текстовая версия
            $mail->AltBody = createEmailTextBody($phone, $search_query, $car_info, $site_name);
            
            // Отправляем письмо
            $mail->send();
            $mail_sent = true;
            $mail_method = 'DocpartMailer';
            
        } catch (Exception $e) {
            error_log("DocpartMailer failed: " . $e->getMessage());
            $mail_method = 'DocpartMailer failed: ' . $e->getMessage();
        }
    } else {
        $mail_method = 'DocPart CMS не найдена';
    }
    
    // Если DocpartMailer не сработал, используем обычную функцию mail()
    if (!$mail_sent) {
        try {
            // Попытка получить email из переменных окружения или конфигурации
            $fallback_emails = [
                $_ENV['ADMIN_EMAIL'] ?? '',
                'admin@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'),
                'noreply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
            ];
            
            $to = '';
            foreach ($fallback_emails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $to = $email;
                    break;
                }
            }
            
            if (empty($to)) {
                throw new Exception('Не удалось определить email для отправки');
            }
            
            $site_name = $_SERVER['HTTP_HOST'] ?? 'Сайт автозапчастей';
            $subject = "Новая заявка с сайта {$site_name}";
            $message = createEmailTextBody($phone, $search_query, $car_info, $site_name);
            
            $headers = [
                'From: noreply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'),
                'Reply-To: noreply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'),
                'Content-Type: text/plain; charset=UTF-8',
                'X-Mailer: PHP/' . phpversion()
            ];
            
            $mail_sent = mail($to, $subject, $message, implode("\r\n", $headers));
            $mail_method = $mail_sent ? "PHP mail() to {$to}" : 'PHP mail() failed';
            
        } catch (Exception $e) {
            error_log("PHP mail() failed: " . $e->getMessage());
            $mail_method = 'PHP mail() failed: ' . $e->getMessage();
        }
    }
    
    // Логируем результат
    error_log("Form submission result - Phone: {$phone}, Method: {$mail_method}, Success: " . ($mail_sent ? 'YES' : 'NO'));
    
    // Возвращаем результат
    if ($mail_sent) {
        echo json_encode([
            'success' => true,
            'message' => 'Заявка успешно отправлена! Наш специалист свяжется с вами в ближайшее время.',
            'debug' => [
                'method' => $mail_method,
                'phone' => $phone,
                'timestamp' => date('Y-m-d H:i:s'),
                'docpart_found' => $docpart_found,
                'config' => $config_data
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Не удалось отправить заявку. Попробуйте позже или свяжитесь с нами по телефону.',
            'debug' => [
                'method' => $mail_method,
                'timestamp' => date('Y-m-d H:i:s'),
                'docpart_found' => $docpart_found,
                'config' => $config_data
            ]
        ], JSON_UNESCAPED_UNICODE);
    }
    
} catch (Throwable $e) {
    error_log("Form handler critical error: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Произошла техническая ошибка. Попробуйте позже.',
        'debug' => [
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ], JSON_UNESCAPED_UNICODE);
}

// Функция создания HTML тела письма
function createEmailBody($phone, $search_query, $car_info, $site_name) {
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
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>
                        🌐 IP адрес:
                    </td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>
                        " . ($_SERVER['REMOTE_ADDR'] ?? 'Неизвестен') . "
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
            
            <hr style='margin: 20px 0;'>
            <p style='color: #666; font-size: 12px; text-align: center;'>
                Письмо отправлено автоматически с сайта {$site_name}<br>
                Время получения: " . date('d.m.Y H:i:s') . "
            </p>
        </div>
    </body>
    </html>
    ";
}

// Функция создания текстовой версии письма
function createEmailTextBody($phone, $search_query, $car_info, $site_name) {
    return "
Новая заявка с сайта {$site_name}

СРОЧНО! КЛИЕНТ ЖДЕТ ЗВОНКА!
Телефон: {$phone}

Что ищет: {$search_query}
Автомобиль: " . ($car_info ?: 'Не указан') . "
Дата: " . date('d.m.Y H:i:s') . "
IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'Неизвестен') . "

Рекомендации:
1. Позвонить клиенту в течение 5-10 минут
2. Уточнить модель и год автомобиля
3. Подобрать нужные запчасти
4. Сделать коммерческое предложение
    ";
}
?>