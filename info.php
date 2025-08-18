<?php
echo "<h1>Диагностика DocPart</h1>";

echo "<h2>Информация о сервере:</h2>";
echo "<p><strong>Корневая папка:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Текущая папка:</strong> " . __DIR__ . "</p>";
echo "<p><strong>Текущий файл:</strong> " . __FILE__ . "</p>";

echo "<h2>Файлы в текущей папке:</h2>";
echo "<ul>";
foreach (scandir('.') as $file) {
    if ($file != '.' && $file != '..') {
        echo "<li>" . $file . (is_dir($file) ? ' (папка)' : ' (файл)') . "</li>";
    }
}
echo "</ul>";

echo "<h2>Проверка DocPart файлов:</h2>";
$files_to_check = [
    'dp_core.php',
    'docpart_mailer.php', 
    'config.php',
    'index.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "<p>✅ {$file} - найден</p>";
    } else {
        echo "<p>❌ {$file} - НЕ найден</p>";
    }
}

echo "<h2>Тест создания папки ajax:</h2>";
if (!is_dir('ajax')) {
    if (mkdir('ajax', 0755)) {
        echo "<p>✅ Папка ajax создана успешно</p>";
    } else {
        echo "<p>❌ Не удалось создать папку ajax</p>";
    }
} else {
    echo "<p>✅ Папка ajax уже существует</p>";
}

phpinfo();
?>