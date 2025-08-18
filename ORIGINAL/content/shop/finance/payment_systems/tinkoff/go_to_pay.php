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
$operation_query = $db_link->prepare('SELECT * FROM `shop_users_accounting` WHERE `id` = ? AND `active` = 0 AND `user_id` = ?;');
$operation_query->execute( array($operation_id, $user_id) );
$operation = $operation_query->fetch();
if($operation == false)
{
    $answer = array();
	$answer["result"] = false;
	$answer["code"] = 2;
	exit(json_encode($answer));
}
$operation_description = "Пополнение баланса клиента ID $user_id (Операция: $operation_id)";
if($operation["pay_orders"] != "" && $operation["pay_orders"] != NULL)
{
	$operation_description = "Оплата заказа (Операция: $operation_id)";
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

// -------------------------------------------------------------------------------------------------

// Формирование корзины

//////////////////////////////////////////////////////////////////////////////////////////

//Общая информация по заказам
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/orders_background.php");

// Отмененные статусы
$WHERE_COUNT_STATUS = "";
for($i=0; $i < count($orders_items_statuses_not_count); $i++)
{
    $WHERE_COUNT_STATUS .= " AND `status` != ".(int)$orders_items_statuses_not_count[$i];
}

if($operation["pay_orders"] != "" && $operation["pay_orders"] != NULL)
{
	$order_id = (int)$operation["pay_orders"];
	$operation_description = "Оплата заказа id $order_id в интернет-магазине автозапчастей ".str_replace(array("https://","http://","/"), '', $DP_Config->domain_path)." (Операция: $operation_id)";
	
	// Позиции заказа
	$order_items_query = $db_link->prepare("SELECT * FROM `shop_orders_items` WHERE `order_id` = $order_id $WHERE_COUNT_STATUS;");
	$order_items_query->execute();
	while($order_items_record = $order_items_query->fetch())
	{
		// Получаем наименование товара
		$name = '';
		if($order_items_record['product_type'] == 1){
			$product_id = (int)$order_items_record['product_id'];
			$product_query = $db_link->prepare("SELECT `caption` FROM `shop_catalogue_products` WHERE `id` = ?;");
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
		
		$cart[] = array('id' 		=> $order_items_record["id"], 
						'name' 		=> $name, 
						'price' 	=> ($order_items_record["price"] * 100), 
						'quantity' 	=> $order_items_record['count_need'], 
						'sum' 		=> (($order_items_record["price"] * $order_items_record['count_need']) * 100),
						'PaymentMethod' => 'full_prepayment',
						'PaymentObject' => 'commodity',
						'Tax' => 'none'
						);
	}
}else{
	$cart[] = array('id' 		=> $operation_id, 
					'name' 		=> "Авансовый платеж", 
					'price' 	=> ($amount * 100), 
					'quantity' 	=> 1, 
					'sum' 		=> ($amount * 100),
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