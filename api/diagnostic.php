<?php
// Скрипт для диагностики DocPart CMS
// Разместите в папке /api/ и откройте через браузер

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Диагностика DocPart CMS</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        .info { color: blue; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔍 Диагностика DocPart CMS</h1>
    
    <?php
    $root_path = dirname(__DIR__);
    echo "<p><strong>Корневая папка:</strong> {$root_path}</p>";
    echo "<p><strong>Текущая папка:</strong> " . __DIR__ . "</p>";
    
    // Проверка структуры папок
    echo "<h2>📁 Структура папок</h2>";
    $folders_to_check = ['core', 'includes', 'lib', 'system', 'api'];
    
    echo "<table>";
    echo "<tr><th>Папка</th><th>Существует</th><th>Путь</th></tr>";
    
    foreach ($folders_to_check as $folder) {
        $folder_path = $root_path . '/' . $folder;
        $exists = is_dir($folder_path);
        $status_class = $exists ? 'success' : 'error';
        $status_text = $exists ? '✅ Да' : '❌ Нет';
        
        echo "<tr>";
        echo "<td>{$folder}</td>";
        echo "<td class='{$status_class}'>{$status_text}</td>";
        echo "<td>{$folder_path}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Поиск файлов DocPart
    echo "<h2>🔍 Поиск файлов DocPart</h2>";
    
    $files_to_find = [
        'dp_core.php',
        'docpart_mailer.php',
        'DP_Config.php',
        'config.php'
    ];
    
    $locations_to_search = [
        $root_path,
        $root_path . '/core',
        $root_path . '/includes', 
        $root_path . '/lib',
        $root_path . '/lib/DocpartMailer',
        $root_path . '/system'
    ];
    
    echo "<table>";
    echo "<tr><th>Файл</th><th>Местоположение</th><th>Размер</th><th>Изменен</th></tr>";
    
    foreach ($files_to_find as $file) {
        $found = false;
        foreach ($locations_to_search as $location) {
            $file_path = $location . '/' . $file;
            if (file_exists($file_path)) {
                $size = filesize($file_path);
                $modified = date('Y-m-d H:i:s', filemtime($file_path));
                echo "<tr>";
                echo "<td class='success'>{$file}</td>";
                echo "<td>{$file_path}</td>";
                echo "<td>" . number_format($size) . " байт</td>";
                echo "<td>{$modified}</td>";
                echo "</tr>";
                $found = true;
            }
        }
        
        if (!$found) {
            echo "<tr>";
            echo "<td class='error'>{$file}</td>";
            echo "<td class='error'>❌ Не найден</td>";
            echo "<td>-</td>";
            echo "<td>-</td>";
            echo "</tr>";
        }
    }
    echo "</table>";
    
    // Проверка возможности подключения файлов
    echo "<h2>🔧 Тестирование подключения DocPart</h2>";
    
    $dp_core_paths = [
        $root_path . '/core/dp_core.php',
        $root_path . '/dp_core.php',
        $root_path . '/includes/dp_core.php'
    ];
    
    $dp_core_found = false;
    $working_core_path = '';
    
    foreach ($dp_core_paths as $path) {
        if (file_exists($path)) {
            echo "<p class='info'>Найден dp_core.php: {$path}</p>";
            
            try {
                // Попытка подключения
                ob_start();
                require_once($path);
                $output = ob_get_clean();
                
                if (class_exists('DP_Config')) {
                    echo "<p class='success'>✅ Класс DP_Config успешно загружен</p>";
                    $dp_core_found = true;
                    $working_core_path = $path;
                    
                    // Тестируем создание объекта конфигурации
                    try {
                        $config = new DP_Config();
                        echo "<p class='success'>✅ Объект DP_Config создан успешно</p>";
                        
                        // Выводим доступные свойства
                        echo "<h3>🔧 Конфигурация DocPart</h3>";
                        echo "<table>";
                        echo "<tr><th>Свойство</th><th>Значение</th></tr>";
                        
                        $properties = ['site_name', 'admin_email', 'from_email', 'smtp_host', 'smtp_user', 'smtp_pass'];
                        foreach ($properties as $prop) {
                            $value = property_exists($config, $prop) ? $config->$prop : 'не установлено';
                            if ($prop == 'smtp_pass' && !empty($value)) {
                                $value = str_repeat('*', strlen($value));
                            }
                            echo "<tr><td>{$prop}</td><td>{$value}</td></tr>";
                        }
                        echo "</table>";
                        
                    } catch (Exception $e) {
                        echo "<p class='error'>❌ Ошибка создания DP_Config: " . $e->getMessage() . "</p>";
                    }
                    break;
                } else {
                    echo "<p class='warning'>⚠️ Класс DP_Config не найден после подключения файла</p>";
                }
                
            } catch (Exception $e) {
                echo "<p class='error'>❌ Ошибка подключения {$path}: " . $e->getMessage() . "</p>";
            }
        }
    }
    
    // Проверка DocpartMailer
    if ($dp_core_found) {
        echo "<h2>📧 Тестирование DocpartMailer</h2>";
        
        $mailer_paths = [
            $root_path . '/lib/DocpartMailer/docpart_mailer.php',
            dirname($working_core_path) . '/docpart_mailer.php',
            $root_path . '/docpart_mailer.php',
            $root_path . '/core/docpart_mailer.php'
        ];
        
        foreach ($mailer_paths as $mailer_path) {
            if (file_exists($mailer_path)) {
                echo "<p class='info'>Найден docpart_mailer.php: {$mailer_path}</p>";
                
                try {
                    require_once($mailer_path);
                    
                    if (class_exists('DocpartMailer')) {
                        echo "<p class='success'>✅ Класс DocpartMailer успешно загружен</p>";
                        
                        try {
                            $mailer = new DocpartMailer();
                            echo "<p class='success'>✅ Объект DocpartMailer создан успешно</p>";
                            
                            // Проверяем доступные методы
                            $methods = get_class_methods($mailer);
                            echo "<p class='info'>Доступные методы: " . implode(', ', $methods) . "</p>";
                            
                        } catch (Exception $e) {
                            echo "<p class='error'>❌ Ошибка создания DocpartMailer: " . $e->getMessage() . "</p>";
                        }
                        break;
                    } else {
                        echo "<p class='warning'>⚠️ Класс DocpartMailer не найден после подключения файла</p>";
                    }
                    
                } catch (Exception $e) {
                    echo "<p class='error'>❌ Ошибка подключения {$mailer_path}: " . $e->getMessage() . "</p>";
                }
            }
        }
    }
    
    // Проверка функции mail()
    echo "<h2>📮 Проверка функции mail()</h2>";
    
    if (function_exists('mail')) {
        echo "<p class='success'>✅ Функция mail() доступна</p>";
        
        // Проверяем настройки
        $mail_settings = [
            'sendmail_path' => ini_get('sendmail_path'),
            'SMTP' => ini_get('SMTP'),
            'smtp_port' => ini_get('smtp_port'),
            'sendmail_from' => ini_get('sendmail_from')
        ];
        
        echo "<h3>🔧 Настройки почты PHP</h3>";
        echo "<table>";
        echo "<tr><th>Параметр</th><th>Значение</th></tr>";
        foreach ($mail_settings as $key => $value) {
            $value = empty($value) ? 'не установлено' : $value;
            echo "<tr><td>{$key}</td><td>{$value}</td></tr>";
        }
        echo "</table>";
        
    } else {
        echo "<p class='error'>❌ Функция mail() недоступна</p>";
    }
    
    // Проверка прав доступа
    echo "<h2>🔐 Проверка прав доступа</h2>";
    
    $paths_to_check = [
        $root_path,
        $root_path . '/core',
        $root_path . '/api',
        __FILE__
    ];
    
    echo "<table>";
    echo "<tr><th>Путь</th><th>Читается</th><th>Записывается</th><th>Права</th></tr>";
    
    foreach ($paths_to_check as $path) {
        if (file_exists($path)) {
            $readable = is_readable($path) ? '✅' : '❌';
            $writable = is_writable($path) ? '✅' : '❌';
            $perms = substr(sprintf('%o', fileperms($path)), -4);
            
            echo "<tr>";
            echo "<td>{$path}</td>";
            echo "<td>{$readable}</td>";
            echo "<td>{$writable}</td>";
            echo "<td>{$perms}</td>";
            echo "</tr>";
        }
    }
    echo "</table>";
    
    echo "<h2>🎯 Рекомендации</h2>";
    echo "<ul>";
    
    if (!$dp_core_found) {
        echo "<li class='error'>Убедитесь, что файл dp_core.php доступен и содержит класс DP_Config</li>";
    } else {
        echo "<li class='success'>DocPart Core найден и работает</li>";
    }
    
    if (!class_exists('DocpartMailer')) {
        echo "<li class='warning'>Проверьте наличие файла docpart_mailer.php рядом с dp_core.php</li>";
    } else {
        echo "<li class='success'>DocpartMailer найден и работает</li>";
    }
    
    echo "<li class='info'>Проверьте, что в конфигурации DocPart правильно настроены admin_email и from_email</li>";
    echo "<li class='info'>Убедитесь, что файл form_handler.php находится в папке /api/</li>";
    
    echo "</ul>";
    
    echo "<hr>";
    echo "<p><small>Время генерации: " . date('Y-m-d H:i:s') . "</small></p>";
    ?>
</body>
</html>