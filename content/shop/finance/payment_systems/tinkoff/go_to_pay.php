<?php
require_once("include.php"); //Необходимые библиотеки

// Документация:
// https://www.tbank.ru/kassa/dev/payments/#tag/Opisanie-dopolnitelnyh-obuektov

// TerminalKey	String(20)	Да	Идентификатор терминала, выдается Продавцу Банком
// Amount	Number(10)	Да	Сумма в копейках
// OrderId	String(50)	Да	Номер заказа в 

$user_id = DP_User::getUserId();

// -------------------------------------------------------------------------------
//Защита от CSRF-атак
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/stop_csrf.php");
// -------------------------------------------------------------------------------

//Получаем данные операции
$operation_id = (int)$_GET["operation"];
$operation_query = $db_link->prepare('SELECT * FROM `shop_users_accounting` WHERE `id` = ? AND `active` = 0;');
$operation_query->execute( array($operation_id) );
$operation = $operation_query->fetch();

if($operation == false)
{
    $answer = array();
	$answer["result"] = false;
	$answer["code"] = 2;
	$answer["message"] = "Операция не найдена";
	exit(json_encode($answer));
}

// Проверяем права доступа к операции
if($operation["user_id"] > 0 && $operation["user_id"] != $user_id)
{
    $answer = array();
	$answer["result"] = false;
	$answer["code"] = 3;
	$answer["message"] = "Нет прав доступа к операции";
	exit(json_encode($answer));
}

// Определяем тип операции
$operation_description = "Пополнение баланса клиента ID " . ($operation["user_id"] > 0 ? $operation["user_id"] : "гость") . " (Операция: $operation_id)";

if($operation["pay_orders"] != "" && $operation["pay_orders"] != NULL)
{
	$operation_description = "Оплата заказа (Операция: $operation_id)";
}

// Проверяем, является ли это операцией корзины
$is_cart_payment = false;
if($operation["operation_code"] > 0) {
    $code_query = $db_link->prepare('SELECT `key` FROM `shop_accounting_codes` WHERE `id` = ?;');
    $code_query->execute(array($operation["operation_code"]));
    $code_record = $code_query->fetch();
    if($code_record && $code_record["key"] === 'cart_payment') {
        $is_cart_payment = true;
        $operation_description = "Оплата корзины (Операция: $operation_id)";
    }
}

//Общий скрипт получения настроек платежной системы.
require_once( $_SERVER['DOCUMENT_ROOT'].'/content/shop/finance/get_pay_system_parameters.php' );

$terminal_id = $paysystem_parameters["terminal_id"];
$amount = $operation["amount"];

// -------------------------------------------------------------------------------------------------

// Формирование данных по клиенту
$fio = '';
$email = '';
$phone = '';

if($operation["user_id"] > 0)
{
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
	
	$userProfile = DP_User::getUserProfile();
	$fio = $userProfile['surname'];
	if(!empty($userProfile['name'])){
		$fio .= ' '. $userProfile['name'];
	}
	if(!empty($userProfile['patronymic'])){
		$fio .= ' '. $userProfile['patronymic'];
	}
}
else
{
	// Клиент без регистрации, берем данные из операции
	$email = trim($operation["email_not_auth"]);
	$phone = trim($operation["phone_not_auth"]);
	if(!empty($phone)){
		$phone = str_replace(array(' ', '+7', '(', ')', '-', '_'), '', $phone);
		if(strlen($phone) == 11){
			$phone = substr($phone, 1);
		}
		$phone = '+7'.$phone;
	}
}

// -------------------------------------------------------------------------------------------------

// Формирование корзины для чека
$cart = array();

if($is_cart_payment) {
    // Для операций корзины получаем товары из корзины
    if($operation["user_id"] > 0) {
        $cart_query = $db_link->prepare('SELECT * FROM `shop_carts` WHERE `user_id` = ?;');
        $cart_query->execute(array($operation["user_id"]));
    } else {
        // Для гостей получаем по session_id из таблицы сессий
        // Ищем активную сессию для гостя
        $session_query = $db_link->prepare('SELECT `id` FROM `shop_users_sessions` WHERE `user_id` = 0 AND `expires` > ? ORDER BY `time` DESC LIMIT 1;');
        $session_query->execute(array(time()));
        $session_record = $session_query->fetch();
        if($session_record) {
            $cart_query = $db_link->prepare('SELECT * FROM `shop_carts` WHERE `session_id` = ?;');
            $cart_query->execute(array($session_record["id"]));
        }
    }
    
    if(isset($cart_query)) {
        while($cart_item = $cart_query->fetch()) {
            $item_name = '';
            if($cart_item['product_type'] == 1) {
                // Товар из каталога
                $product_query = $db_link->prepare('SELECT `caption` FROM `shop_catalogue_products` WHERE `id` = ?;');
                $product_query->execute(array($cart_item['product_id']));
                $product = $product_query->fetch();
                $item_name = mb_substr($product['caption'] ?? 'Автозапчасть', 0, 49, 'UTF-8');
            } else {
                // Товар из Ucats
                $item_name = $cart_item['t2_manufacturer'] . ' - ' . $cart_item['t2_article'];
            }
            
            if(empty($item_name)) {
                $item_name = 'Автозапчасть';
            }
            
            $cart[] = array(
                'id' => $cart_item["id"],
                'name' => $item_name,
                'price' => ($cart_item["price"] * 100), // В копейках
                'quantity' => $cart_item['count_need'],
                'sum' => (($cart_item["price"] * $cart_item['count_need']) * 100),
                'PaymentMethod' => 'full_prepayment',
                'PaymentObject' => 'commodity',
                'Tax' => 'none'
            );
        }
    }
} else if($operation["pay_orders"] != "" && $operation["pay_orders"] != NULL) {
    // Для обычных заказов получаем позиции заказа
    $order_id = (int)$operation["pay_orders"];
    
    // Получаем статусы позиций заказа, которые НЕ учитываются в подсчете
    $orders_items_statuses_not_count_query = $db_link->prepare('SELECT `id` FROM `shop_orders_items_statuses_ref` WHERE `count_in_total` = 0;');
    $orders_items_statuses_not_count_query->execute();
    $orders_items_statuses_not_count = $orders_items_statuses_not_count_query->fetchAll(PDO::FETCH_COLUMN);
    
    $WHERE_COUNT_STATUS = "";
    if(count($orders_items_statuses_not_count) > 0) {
        $WHERE_COUNT_STATUS = " AND `status` NOT IN (" . implode(',', $orders_items_statuses_not_count) . ")";
    }
    
    $order_items_query = $db_link->prepare("SELECT * FROM `shop_orders_items` WHERE `order_id` = $order_id $WHERE_COUNT_STATUS;");
    $order_items_query->execute();
    
    while($order_items_record = $order_items_query->fetch()) {
        // Получаем наименование товара
        $name = '';
        if($order_items_record['product_type'] == 1){
            $product_id = (int)$order_items_record['product_id'];
            $product_query = $db_link->prepare('SELECT `caption` FROM `shop_catalogue_products` WHERE `id` = ?;');
            $product_query->execute( array($product_id) );
            $caption = $product_query->fetch();
            $caption = $caption['caption'];
            $name = mb_substr($caption, 0, 49, 'UTF-8');
        }else{
            $name = $order_items_record['t2_manufacturer'] .' - '. $order_items_record['t2_article'];
        }
        
        if($name == ''){
            $name = 'Автозапчасть';
        }
        
        $cart[] = array(
            'id' => $order_items_record["id"], 
            'name' => $name, 
            'price' => ($order_items_record["price"] * 100), 
            'quantity' => $order_items_record['count_need'], 
            'sum' => (($order_items_record["price"] * $order_items_record['count_need']) * 100),
            'PaymentMethod' => 'full_prepayment',
            'PaymentObject' => 'commodity',
            'Tax' => 'none'
        );
    }
} else {
    // Авансовый платеж
    $cart[] = array(
        'id' => $operation_id, 
        'name' => "Авансовый платеж", 
        'price' => ($amount * 100), 
        'quantity' => 1, 
        'sum' => ($amount * 100),
        'PaymentMethod' => 'advance',
        'PaymentObject' => 'payment',
        'Tax' => 'none'
    );
}

$items = array();
$receipt = '';
if(!empty($cart)){
	foreach($cart as $item_cart){
		$items[] = array(
						'Name' => $item_cart['name'],
						'Price' => $item_cart['price'],
						'Quantity' => $item_cart['quantity'],
						'Amount' => $item_cart['sum'],
						'PaymentMethod' => $item_cart['PaymentMethod'],
						'PaymentObject' => $item_cart['PaymentObject'],
						'Tax' => $item_cart['Tax']
		);
	}
	
	$receipt = json_encode(array('Email'=>$email, 'Phone'=>$phone, 'Items'=>$items, 'Taxation'=>'usn_income'));
}

//////////////////////////////////////////////////////////////////////////////////////////












?>
<head>
	<meta charset="utf-8">
	<script src="https://code.jquery.com/jquery-1.12.4.min.js" integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous" />

	<script src="https://securepay.tinkoff.ru/html/payForm/js/tinkoff_v2.js"></script>
</head>
<body>
	<div class="container">
		<div class="row">
			<div class="col-lg-6"  style="margin: 10% 0 0 10%">
			
			<div class="hpanel">
				<div class="panel-heading hbuilt">
					
				</div>
				
				<div class="panel-body">
					<form class="form" name="TinkoffPayForm" onsubmit="pay(this); return false;">
						<input class="" type="hidden" name="terminalkey" value="<?=$terminal_id?>">
						<input class="" type="hidden" name="frame" value="false">
						<input class="" type="hidden" name="language" value="ru">
						<input class="" type="hidden" placeholder="Номер заказа" name="order" value="<?=$operation["id"];?>">
						<input class="" type="hidden" placeholder="Контактный телефон" name="phone" value="<?=$phone;?>">
						
						<?php
						if(!empty($receipt)){
						?>
						<input type="hidden" name="receipt" value='<?=$receipt;?>'>
						<?php
						}
						?>
						
						<div class="form-group">
							<label class="control-label" for="amount">Сумма заказа</label>
							<input class="form-control" disabled type="text" placeholder="Сумма заказа" id="amount" name="amount" value="<?=$operation["amount"];?>" requred>	
						</div>
						
						<div class="form-group">
							<label class="contol-label" for="description" >Описание заказа</label>
							<input class="form-control" disabled type="text" placeholder="Описание заказа" id="description" name="description" value="<?=$operation_description;?>">
						</div>
						<div class="form-group">
							<label for="name" class="control-label">ФИО плательщика</label>
							<input class="form-control" type="text" placeholder="ФИО плательщика" id="name" name="name" value="<?=$fio;?>">
						</div>
						
						<div class="form-group">
							<label for="email" class="conrol-label">E-mail</label>
							<input class="form-control" type="text" id="email" placeholder="E-mail" name="email" value="<?=$email;?>">
						</div>
						<input class="btn btn-success" type="submit" value="Перейти на страницу оплаты">
					</form>
				</div>
				<div class="panel-body"></div>
				
			</div>
			</div>
		</div>
	</div>
</body>