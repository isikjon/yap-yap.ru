<?php
/**
 * Скрипт перехода на страницу оплаты
 */
// Соединение с БД
require_once($_SERVER["DOCUMENT_ROOT"] . "/config.php");
$DP_Config = new DP_Config; // Конфигурация CMS
// Подключение к БД
try {
    $db_link = new PDO('mysql:host=' . $DP_Config->host . ';dbname=' . $DP_Config->db, $DP_Config->user, $DP_Config->password);
} catch (PDOException $e) {
    $answer = array();
    $answer["result"] = false;
    exit(json_encode($answer));
}
$db_link->query("SET NAMES utf8;");

// -------------------------------------------------------------------------------
// Защита от CSRF-атак
require_once($_SERVER["DOCUMENT_ROOT"] . "/content/users/stop_csrf.php");
// -------------------------------------------------------------------------------

// Для работы с пользователями
require_once($_SERVER["DOCUMENT_ROOT"] . "/content/users/dp_user.php");

$user_id = DP_User::getUserId();

// Получаем данные операции
$operation_id = (int)$_GET["operation"];
$operation_query = $db_link->prepare('SELECT * FROM `shop_users_accounting` WHERE `id` = ? AND `active` = 0 AND `user_id` = ?;');
$operation_query->execute(array($operation_id, $user_id));
$operation = $operation_query->fetch();
if ($operation == false) {
    $answer = array();
    $answer["result"] = false;
    $answer["code"] = 2;
    exit(json_encode($answer));
}
$operation_description = "Пополнение баланса";
$flag_pay_orders = false;
if($operation["pay_orders"] != "" && $operation["pay_orders"] != NULL)
{
	$flag_pay_orders = true;
	$operation_description = "Оплата заказа корзины № ". $operation["pay_orders"];
}
// ПОЛУЧАЕМ ПОЧТУ ИЛИ ТЕЛЕФОН КЛИЕНТА НА КОТОРУЮ БУДЕТ ОТПРАВЛЕН ЭЛЕКТРОННЫЙ ЧЕК
$email = '';
$phone = '';
if(empty($email)){
	if($operation["user_id"] > 0){
		// Клиент зарегистрирован
		$main_field_query = $db_link->prepare("SELECT * FROM `users` WHERE `user_id` = ".$operation["user_id"]);
		$main_field_query->execute();
		$main_field_record = $main_field_query->fetch();
		$email = trim($main_field_record["email"]);
		$phone = trim($main_field_record["phone"]);
		if(!empty($phone)){
			$phone = str_replace(array(' ', '+7', '(', ')', '-', '_'), '', $phone);
			if(strlen($phone) == 11){
				$phone = substr($phone, 1);
			}
			$phone = '+7'.$phone;
		}
	}else{
		// Клиент без регистрации, возьмем данные для уведомления из заказа
		if(!empty($operation["pay_orders"])){

			$order_id_tmp = (int) trim($operation["pay_orders"]);

			$order_data_query = $db_link->prepare("SELECT * FROM `shop_orders` WHERE `id` = $order_id_tmp;");
			$order_data_query->execute();
			$order_data_record = $order_data_query->fetch();
			$email = trim($order_data_record["email_not_auth"]);
			$phone = trim($order_data_record["phone_not_auth"]);
			if(!empty($phone)){
				$phone = str_replace(array(' ', '+7', '(', ')', '-', '_'), '', $phone);
				if(strlen($phone) == 11){
					$phone = substr($phone, 1);
				}
				$phone = '+7'.$phone;
			}
		}
	}
}
//Чек
$positions = array();

if ($flag_pay_orders == false) {
    $operation_description = "Пополнение баланса клиента № ".$user_id;
    $positions[] = array(
        "name" => $operation_description,
        "quantity" => 1,
        "price" => $operation["amount"],
        "vat" => "vat10",
        "payment_object" => 'commodity',
        "sno" => "osn",
        "payment_method" => 'full_payment'
    );
    $receipt_items_no_replace = json_encode($positions, JSON_UNESCAPED_UNICODE);
} else {
    $order_id = (int)$operation["pay_orders"];
    $operation_description = "Оплата заказа № $order_id в интернет-магазине автозапчастей " . $DP_Config->site_name;

     // Позиции заказа
    $order_items_query = $db_link->prepare('SELECT * FROM `shop_orders_items` WHERE `order_id` = :order_id ' . $WHERE_COUNT_STATUS);
    $order_items_query->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $order_items_query->execute();

    while ($order_items_record = $order_items_query->fetch(PDO::FETCH_ASSOC)) {
        // Получаем наименование товара
        $name = '';

        if ($order_items_record['product_type'] == 1) {
            $product_id = (int)$order_items_record['product_id'];
            $product_query = $db_link->prepare('SELECT `caption` FROM `shop_catalogue_products` WHERE `id` = :product_id');
            $product_query->bindParam(':product_id', $product_id, PDO::PARAM_INT);
            $product_query->execute();
            $caption_record = $product_query->fetch(PDO::FETCH_ASSOC);
            $caption = $caption_record['caption'];
            $name = mb_substr($caption, 0, 49, 'UTF-8');
        } else {
            $name = $order_items_record['t2_manufacturer'] . ' - ' . $order_items_record['t2_article'];
        }

        if ($name == '') {
            $name = 'Автозапчасть';
        }

        $cart[] = array(
            'name' => $name,
            'price' => $order_items_record["price"],
            'quantity' => $order_items_record['count_need'],
            'payment_method' => 'full_prepayment',
            'payment_object' => 'commodity',
            'sno' => 'osn',
            "vat" => "vat10"
        );
    }
    $receipt_items_no_replace = json_encode($cart, JSON_UNESCAPED_UNICODE);
}
$receipt_items = str_replace('"', '&quot;', $receipt_items_no_replace);

// Общий скрипт получения настроек платежной системы.
require_once($_SERVER['DOCUMENT_ROOT'] . '/content/shop/finance/get_pay_system_parameters.php');
function generateSalt($length = 16) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $salt = '';

    for ($i = 0; $i < $length; $i++) {
        $salt .= $characters[rand(0, strlen($characters) - 1)];
    }

    return $salt;
}
if ($paysystem_parameters["mb_tkey"] || $paysystem_parameters["mb_skey"]) {
    if($paysystem_parameters["test_mode"] == 1)
    {
      $s_key = $paysystem_parameters["mb_tkey"];
      $testing = 1;
    }
    else
    {
      $s_key = $paysystem_parameters["mb_skey"];
      $testing = 0;
    }
    $url = "https://pay.modulbank.ru/pay";
    // Параметры для создания платежа
    $merchant = $paysystem_parameters["mb_merchant"]; // Идентификатор магазина
    $amount = $operation["amount"]; // Сумма платежа
    $order_id = $operation_id; // Уникальный идентификатор заказа в интернет-магазине
    $description = $operation_description; // Описание платежа
    $success_url = $DP_Config->domain_path."content/shop/finance/payment_systems/modulbank/notification.php?account=".$operation_id; // Адрес для переадресации плательщика в случае успешной оплаты
    $salt = generateSalt(32);
    $time = $operation["time"];
    // Подготовка параметров для создания сигнатуры
    $items = array(
        'testing' => $testing,
        'salt' => $salt,
        'order_id' => $order_id,
        'amount' => $amount,
        'merchant' => $merchant,
        'description' => $description,
        'client_phone' => $phone,
        'client_email' => $email,
        'receipt_contact' => $email,
        'receipt_items' => $receipt_items_no_replace,
        'success_url' => $success_url,
        'unix_timestamp' => $time
    );
    //var_dump($items);
    // Вычисляем подпись (signature)
    function double_sha1($s_key, $data) {
        for ($i = 0; $i < 2; $i++) {
            $data = sha1($s_key . $data);
        }
        return $data;
    }

    function get_signature(array $params, $s_key, $key = 'signature') {
        $keys = array_keys($params);
        sort($keys);
        $chunks = array();
        foreach ($keys as $k) {
            $v = (string) $params[$k];

            if (($v !== '') && ($k != $key)) {
                $chunks[] = $k . '=' . base64_encode($v);
            }
        }
        $data = implode('&', $chunks);
        $sig = double_sha1($s_key, $data);
        return $sig;
    }

    $signature = get_signature($items, $s_key);

    // echo '<form id="pay_form" style="display:" method="post" action="' . $url . '">';
    // echo '<input type="hidden" name="merchant" value="' . $merchant . '">';
    // echo '<input type="hidden" name="amount" value="' . $amount . '">';
    // echo '<input type="hidden" name="order_id" value="' . $order_id . '">';
    // echo '<input type="hidden" name="description" value="' . $description . '">';
    // echo '<input type="hidden" name="success_url" value="' . $success_url . '">';
    // echo '<input type="hidden" name="testing" value="' . $testing . '">';
    // echo '<input type="hidden" name="salt" value="' . $salt . '">';
    // echo '<input type="hidden" name="signature" value="' . $signature . '">';
    // echo '<input type="hidden" name="client_phone" value="' . $phone . '">';
    // echo '<input type="hidden" name="client_email" value="' . $email . '">';
    // echo '<input type="hidden" name="receipt_contact" value="' . $email . '">';
    // echo '<input type="hidden" name="receipt_items" value="'. $receipt_items .'">';
    // echo '<input type="hidden" name="unix_timestamp" value="' . $time . '">';
    // echo '<input type="submit" value="Перейти к оплате">';
    // echo '</form>';
}
?>
<html>
    <head>
        <title>Переход к оплате</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <body>
        <style>
            body {
                background-color: #f0f0f0;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh; /* Делаем высоту 100% видимой области для вертикального центрирования */
            }
        
            #pay_form {
                text-align: center;
                background-color: #f0f0f0; /* Приятный серый */
                padding: 20px;
                width: 300px; /* Ширина формы */
            }
        
            #pay_form input[type="submit"] {
                background-color: #4CAF50; /* Зеленый */
                color: white;
                padding: 15px 20px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 16px;
                transition: background-color 0.3s;
            }
        
            #pay_form input[type="submit"]:hover {
                background-color: #45a049; /* Темно-зеленый при наведении */
            }
        </style>
        
        <form id="pay_form" method="post" action="<?php echo $url; ?>">
            <input type="hidden" name="merchant" value="<?php echo $merchant; ?>">
            <input type="hidden" name="amount" value="<?php echo $amount; ?>">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
            <input type="hidden" name="description" value="<?php echo $description; ?>">
            <input type="hidden" name="success_url" value="<?php echo $success_url; ?>">
            <input type="hidden" name="testing" value="<?php echo $testing; ?>">
            <input type="hidden" name="salt" value="<?php echo $salt; ?>">
            <input type="hidden" name="signature" value="<?php echo $signature; ?>">
            <input type="hidden" name="client_phone" value="<?php echo $phone; ?>">
            <input type="hidden" name="client_email" value="<?php echo $email; ?>">
            <input type="hidden" name="receipt_contact" value="<?php echo $email; ?>">
            <input type="hidden" name="receipt_items" value="<?php echo $receipt_items; ?>">
            <input type="hidden" name="unix_timestamp" value="<?php echo $time; ?>">
            <input type="submit" value="Перейти к оплате">
        </form>
        
        <script>
           document.getElementById('pay_form').submit();
        </script>
    </body>
</html>
