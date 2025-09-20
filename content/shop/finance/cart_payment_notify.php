<?php
/**
 * Скрипт отправки email уведомлений при успешной оплате корзины через Т-Банк
 * Вызывается из notification.php
 * 
 * Переменные должны быть установлены:
 * $operation_id - ID операции оплаты
 * $amount_record - данные операции из БД
 * $db_link - соединение с БД
 */

if (!isset($operation_id) || !isset($amount_record) || !isset($db_link)) {
    error_log("cart_payment_notify.php: Недостаточно переменных для отправки уведомлений");
    return;
}

require_once($_SERVER["DOCUMENT_ROOT"]."/lib/DocpartMailer/docpart_mailer.php");

$order_id = $amount_record["pay_orders"];

try {
    // Получаем данные заказа
    $order_query = $db_link->prepare('SELECT * FROM `shop_orders` WHERE `id` = ?;');
    $order_query->execute(array($order_id));
    $order = $order_query->fetch();
    
    if (!$order) {
        error_log("cart_payment_notify.php: Заказ ID {$order_id} не найден");
        return;
    }
    
    // Получаем товары заказа
    $order_items_query = $db_link->prepare('SELECT * FROM `shop_orders_items` WHERE `order_id` = ?;');
    $order_items_query->execute(array($order_id));
    $order_items = $order_items_query->fetchAll();
    
    // Парсим данные способа получения
    $how_get_data = json_decode($order['how_get_json'], true);
    $customer_name = $how_get_data['customer_name'] ?? 'Не указано';
    $customer_phone = $how_get_data['customer_phone'] ?? 'Не указано';
    $customer_email = $how_get_data['customer_email'] ?? '';
    $order_comment = $how_get_data['order_comment'] ?? '';
    $delivery_method = $order['how_get'];
    
    // Определяем способ доставки
    $delivery_text = '';
    switch ($delivery_method) {
        case 'pickup':
            $delivery_text = 'Самовывоз';
            break;
        case 'delivery':
            $delivery_text = 'Доставка по адресу';
            if (!empty($how_get_data['delivery_address'])) {
                $delivery_text .= ': ' . $how_get_data['delivery_address'];
            }
            break;
        case 'sdek':
            $delivery_text = 'Доставка СДЭК';
            if (!empty($how_get_data['sdek_point_id'])) {
                $delivery_text .= ' (пункт выдачи: ' . $how_get_data['sdek_point_id'] . ')';
            }
            break;
        default:
            $delivery_text = 'Не указан';
    }
    
    // Формируем список товаров для письма
    $products_html = '';
    $products_text = '';
    $total_quantity = 0;
    
    foreach ($order_items as $item) {
        $product_name = '';
        if ($item['product_type'] == 1) {
            // Товар из каталога
            $product_query = $db_link->prepare('SELECT `caption` FROM `shop_catalogue_products` WHERE `id` = ?;');
            $product_query->execute(array($item['product_id']));
            $product = $product_query->fetch();
            $product_name = $product['caption'] ?? 'Автозапчасть';
        } else {
            // Товар из прайс-листа
            $product_name = $item['t2_manufacturer'] . ' - ' . $item['t2_article'];
            if (!empty($item['t2_name'])) {
                $product_name .= ' (' . $item['t2_name'] . ')';
            }
        }
        
        $item_total = $item['price'] * $item['count_need'];
        $total_quantity += $item['count_need'];
        
        $products_html .= "
        <tr>
            <td style='padding: 10px; border: 1px solid #ddd;'>{$product_name}</td>
            <td style='padding: 10px; border: 1px solid #ddd; text-align: center;'>{$item['count_need']} шт.</td>
            <td style='padding: 10px; border: 1px solid #ddd; text-align: right;'>{$item['price']} ₽</td>
            <td style='padding: 10px; border: 1px solid #ddd; text-align: right;'>{$item_total} ₽</td>
        </tr>";
        
        $products_text .= "- {$product_name} - {$item['count_need']} шт. x {$item['price']} ₽ = {$item_total} ₽\n";
    }
    
    // Email для клиента
    if (!empty($customer_email)) {
        $mail_customer = new DocpartMailer();
        $mail_customer->CharSet = 'UTF-8';
        $mail_customer->isHTML(true);
        $mail_customer->addAddress($customer_email, $customer_name);
        $mail_customer->Subject = "✅ Оплата заказа №{$order_id} подтверждена";
        
        $mail_customer->Body = "
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                <h2 style='color: #28a745; border-bottom: 2px solid #28a745; padding-bottom: 10px;'>
                    ✅ Оплата успешно подтверждена!
                </h2>
                
                <div style='background: #d4edda; padding: 20px; margin: 20px 0; border-radius: 5px; border: 1px solid #c3e6cb;'>
                    <h3 style='color: #155724; margin-top: 0;'>🎉 Спасибо за покупку!</h3>
                    <p style='color: #155724; margin-bottom: 0; font-size: 16px;'>
                        Ваш заказ №<strong>{$order_id}</strong> успешно оплачен и принят в обработку.
                    </p>
                </div>
                
                <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Номер заказа:</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>#{$order_id}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Дата оплаты:</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>" . date('d.m.Y в H:i:s') . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Сумма заказа:</td>
                        <td style='padding: 10px; border: 1px solid #ddd; font-weight: bold; color: #28a745;'>{$amount_record['amount']} ₽</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Получатель:</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$customer_name}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Телефон:</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$customer_phone}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Способ получения:</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$delivery_text}</td>
                    </tr>";
        
        if (!empty($order_comment)) {
            $mail_customer->Body .= "
                    <tr>
                        <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Комментарий:</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>{$order_comment}</td>
                    </tr>";
        }
        
        $mail_customer->Body .= "
                </table>
                
                <h3 style='color: #333; margin-top: 30px;'>🛒 Состав заказа:</h3>
                <table style='width: 100%; border-collapse: collapse;'>
                    <thead>
                        <tr style='background: #f8f9fa;'>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: left;'>Товар</th>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: center;'>Количество</th>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Цена</th>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$products_html}
                    </tbody>
                    <tfoot>
                        <tr style='background: #e9ecef; font-weight: bold;'>
                            <td style='padding: 10px; border: 1px solid #ddd;'>ИТОГО:</td>
                            <td style='padding: 10px; border: 1px solid #ddd; text-align: center;'>{$total_quantity} шт.</td>
                            <td style='padding: 10px; border: 1px solid #ddd;'></td>
                            <td style='padding: 10px; border: 1px solid #ddd; text-align: right; color: #28a745;'>{$amount_record['amount']} ₽</td>
                        </tr>
                    </tfoot>
                </table>
                
                <div style='margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px;'>
                    <h4 style='color: #495057; margin-top: 0;'>🚚 Что дальше?</h4>
                    <ol style='color: #495057;'>
                        <li>Наш менеджер свяжется с вами для уточнения деталей</li>
                        <li>Мы подготовим ваш заказ к отправке/выдаче</li>
                        <li>Вы получите уведомление о готовности заказа</li>
                    </ol>
                </div>
                
                <div style='margin-top: 20px; padding: 10px; background: #cce5ff; border-radius: 5px; text-align: center;'>
                    <p style='margin: 0; color: #004085;'>
                        💬 <strong>Есть вопросы?</strong> Звоните: {$customer_phone} или пишите на этот email
                    </p>
                </div>
            </div>
        </body>
        </html>";
        
        $mail_customer->AltBody = "
        ✅ ОПЛАТА ПОДТВЕРЖДЕНА!
        
        Заказ №{$order_id} успешно оплачен.
        
        Детали заказа:
        - Сумма: {$amount_record['amount']} ₽
        - Получатель: {$customer_name}
        - Телефон: {$customer_phone}
        - Способ получения: {$delivery_text}
        " . (!empty($order_comment) ? "- Комментарий: {$order_comment}" : "") . "
        
        Состав заказа:
        {$products_text}
        
        ИТОГО: {$total_quantity} шт. на сумму {$amount_record['amount']} ₽
        
        Наш менеджер свяжется с вами для уточнения деталей.
        ";
        
        if ($mail_customer->send()) {
            error_log("Email клиенту ({$customer_email}) по заказу {$order_id} отправлен успешно");
        } else {
            error_log("Ошибка отправки email клиенту ({$customer_email}) по заказу {$order_id}");
        }
    }
    
    // Email для менеджера/администратора
    $admin_email = property_exists($DP_Config, 'from_email') ? $DP_Config->from_email : 'admin@yap-yap.ru';
    
    $mail_admin = new DocpartMailer();
    $mail_admin->CharSet = 'UTF-8';
    $mail_admin->isHTML(true);
    $mail_admin->addAddress($admin_email, 'Менеджер');
    $mail_admin->Subject = "💰 Новая оплата заказа №{$order_id} ({$amount_record['amount']} ₽)";
    
    $mail_admin->Body = "
    <html>
    <head><meta charset='UTF-8'></head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
        <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
            <h2 style='color: #dc3545; border-bottom: 2px solid #dc3545; padding-bottom: 10px;'>
                💰 Поступила оплата заказа!
            </h2>
            
            <div style='background: #fff3cd; padding: 20px; margin: 20px 0; border-radius: 5px; border: 1px solid #ffeaa7;'>
                <h3 style='color: #856404; margin-top: 0;'>🔔 ТРЕБУЕТСЯ ОБРАБОТКА ЗАКАЗА!</h3>
                <p style='color: #856404; margin-bottom: 0; font-size: 18px;'>
                    Заказ №<strong>{$order_id}</strong> на сумму <strong>{$amount_record['amount']} ₽</strong> оплачен через Т-Банк
                </p>
            </div>
            
            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Номер заказа:</td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>#{$order_id}</td>
                </tr>
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Дата оплаты:</td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>" . date('d.m.Y в H:i:s') . "</td>
                </tr>
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Сумма:</td>
                    <td style='padding: 10px; border: 1px solid #ddd; font-weight: bold; color: #28a745; font-size: 18px;'>{$amount_record['amount']} ₽</td>
                </tr>
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Клиент:</td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>{$customer_name}</td>
                </tr>
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Телефон:</td>
                    <td style='padding: 10px; border: 1px solid #ddd; font-weight: bold; color: #dc3545;'>{$customer_phone}</td>
                </tr>";
    
    if (!empty($customer_email)) {
        $mail_admin->Body .= "
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Email:</td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>{$customer_email}</td>
                </tr>";
    }
    
    $mail_admin->Body .= "
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Способ получения:</td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>{$delivery_text}</td>
                </tr>";
    
    if (!empty($order_comment)) {
        $mail_admin->Body .= "
                <tr>
                    <td style='padding: 10px; border: 1px solid #ddd; background: #f5f5f5; font-weight: bold;'>Комментарий:</td>
                    <td style='padding: 10px; border: 1px solid #ddd;'>{$order_comment}</td>
                </tr>";
    }
    
    $mail_admin->Body .= "
            </table>
            
            <h3 style='color: #333; margin-top: 30px;'>🛒 Состав заказа:</h3>
            <table style='width: 100%; border-collapse: collapse;'>
                <thead>
                    <tr style='background: #f8f9fa;'>
                        <th style='padding: 10px; border: 1px solid #ddd; text-align: left;'>Товар</th>
                        <th style='padding: 10px; border: 1px solid #ddd; text-align: center;'>Кол-во</th>
                        <th style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Цена</th>
                        <th style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Сумма</th>
                    </tr>
                </thead>
                <tbody>
                    {$products_html}
                </tbody>
                <tfoot>
                    <tr style='background: #e9ecef; font-weight: bold;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'>ИТОГО:</td>
                        <td style='padding: 10px; border: 1px solid #ddd; text-align: center;'>{$total_quantity} шт.</td>
                        <td style='padding: 10px; border: 1px solid #ddd;'></td>
                        <td style='padding: 10px; border: 1px solid #ddd; text-align: right; color: #28a745;'>{$amount_record['amount']} ₽</td>
                    </tr>
                </tfoot>
            </table>
            
            <div style='margin-top: 30px; padding: 15px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px;'>
                <h4 style='color: #721c24; margin-top: 0;'>⚡ СРОЧНЫЕ ДЕЙСТВИЯ:</h4>
                <ol style='color: #721c24;'>
                    <li><strong>Позвонить клиенту: {$customer_phone}</strong></li>
                    <li>Подтвердить детали заказа и доставки</li>
                    <li>Проверить наличие товаров на складе</li>
                    <li>Подготовить заказ к отправке/выдаче</li>
                    <li>Уведомить клиента о готовности</li>
                </ol>
            </div>
        </div>
    </body>
    </html>";
    
    $mail_admin->AltBody = "
    💰 НОВАЯ ОПЛАТА ЗАКАЗА!
    
    Заказ №{$order_id} на сумму {$amount_record['amount']} ₽ успешно оплачен через Т-Банк.
    
    ДАННЫЕ КЛИЕНТА:
    - Имя: {$customer_name}
    - Телефон: {$customer_phone}
    " . (!empty($customer_email) ? "- Email: {$customer_email}" : "") . "
    - Способ получения: {$delivery_text}
    " . (!empty($order_comment) ? "- Комментарий: {$order_comment}" : "") . "
    
    СОСТАВ ЗАКАЗА:
    {$products_text}
    
    ИТОГО: {$total_quantity} шт. на сумму {$amount_record['amount']} ₽
    
    СРОЧНО! НЕОБХОДИМО:
    1. Позвонить клиенту: {$customer_phone}
    2. Подтвердить детали заказа
    3. Подготовить товары к отправке
    ";
    
    if ($mail_admin->send()) {
        error_log("Email администратору по заказу {$order_id} отправлен успешно");
    } else {
        error_log("Ошибка отправки email администратору по заказу {$order_id}");
    }
    
} catch (Exception $e) {
    error_log("Ошибка в cart_payment_notify.php: " . $e->getMessage());
}
?>
