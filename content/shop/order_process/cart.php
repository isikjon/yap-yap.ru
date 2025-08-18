<?php
/**
 * Страничный скрипт для корзины
*/
defined('_ASTEXE_') or die('No access');
//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php");
require_once( $_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/cart/Cart.php");
require_once( $_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/cart/CartRecord.php");

$js_errors_text = array(
	"ajax_text" => "Подождите немного. Операция еще выполняется... Или обновите страницу.",
	"not_enough" => "Превышено наличие на складе. Попробуйте позже или обратитесь к менеджеру магазина.",
	"plus_count_need" => "Ошибка добавления количества. Попробуйте позже или обратитесь к менеджеру магазина.",
	"minus_count_need" => "Ошибка уменьшения количества. Попробуйте позже или обратитесь к менеджеру магазина.",
	"input_count_need" => "Ошибка изменения количества",
	"uncorrect_value" => "Введено недопустимое значение",
	"delete" => "Ошибка удаления. Попробуйте позже или обратитесь к менеджеру магазина.",
	"reprice_data" =>"Данные позиции изменились. Перепроцените ее.",
	"server_err" =>"Серверная ошибка. Попробуйте позже или обратитесь к менеджеру магазина."
);

$user_id = DP_User::getUserId();
$user_session = DP_User::getUserSession();
$Cart = new Cart();
if($user_id > 0)
{
	//Поля для авторизованного пользователя
	$session_id = 0;
}
else
{
	//Поля для НЕ авторизованного пользователя
	$session_record = DP_User::getUserSession();
	if($session_record == false)
	{
		$result = array();
		$result["status"] = false;
		$result["code"] = "incorrect_session";
		$result["message"] = "Ошибка сессии";
		exit(json_encode($result));
	}
	$session_id = $session_record["id"];
}
// Выберем в массив названия складов для отображения их в фильтре по складами
$storages_query = $db_link->prepare('SELECT `id`, `short_name` AS `name` FROM `shop_storages`;');
$storages_query->execute();
$all_storages = array();
while( $storage = $storages_query->fetch() )
{
	$all_storages[$storage['id']] = $storage['name'];
}
$cart_records = array();//Список записей корзины для этого пользователя
//Получаем содержимое корзины из базы данных
$cart_records_query = $db_link->prepare('SELECT * FROM `shop_carts` WHERE `user_id` = ? AND `session_id` = ?;');
$cart_records_query->execute( array($user_id, $session_id) );
while($cart_record = $cart_records_query->fetch() )
{
	$CartRecord = new CartRecord($cart_record);
	array_push($cart_records, $CartRecord);
}
//Доработка: Распределение всех позиций по магазину и складу
// $group_by_office_storage_cart_records = $Cart->groupRecordsByStorage($cart_records);
$update_url = $_SERVER['REQUEST_URI'];
$update_url = explode('?', $update_url);
$update_url = $update_url[0];


$order_link = "/shop/checkout/login_offer";//Предложить авторизацию
//В зависимости от того, зарегистрирован ли пользователь - указываем ссылку для кнопки "Оформить заказ"
if($user_id > 0)
{
	$order_link = "/shop/checkout/how_get";//Сразу на страницу выбора способа получения
}

//Новая страница Оформления заказа
// $order_link = "/shop/create_order";

?>
<link rel="stylesheet" href="/content/shop/order_process/cart/cart.css?v=<?= $DP_Config->cache_version ;?>">
<script src="/content/shop/order_process/cart/cart.js?v=<?= $DP_Config->cache_version ;?>"></script>
<div id="cart_area">
	<input type="hidden" name="csrf_guard_key" id="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
	<input type="hidden" name="update_link" id="update_link" value="<?php echo $update_url; ?>" />
	<input type="hidden" name="order_link" id="order_link" value="<?php echo $order_link; ?>" />
	<?php if(!empty($cart_records)) : ?>
		<?php
			//Флаги различных блоков
			$flag_no_access_exist = false;
			$all_checked_status = $Cart->setAllCheckedStatus($cart_records);
			$all_image_exist = $Cart->setImageExistStatus($cart_records);
			$price_total = 0;
		?>

		<div style="overflow: hidden; overflow-x: auto;">
			<div class="table cart_table">
				<label class="label_check_uncheck_all" for="check_uncheck_all">
					<input type="checkbox" <?= ($all_checked_status) ? "checked" : "" ;?> class="check_uncheck_all" id="check_uncheck_all" />
					<span>Выбрать все</span>
				</label>
				<div class="cart_table__positions">

					<?php foreach($cart_records as $group_cart_record) : ?>
					<?php
						//Класс строки в таблице
						$cart_tr_class = "";
						if($group_cart_record->access == 0) {
							$flag_no_access_exist = true;
							$cart_tr_class = "cart_record--warning";
						}
						//Верстка html с ценой для вывода в таблицу
						$price_html = $Cart->addCurrencyToPriceHtml($group_cart_record->price);

						//Считаем общую сумму по выбранным позициям
						$price_sum = $group_cart_record->getProductSumPrice();
						if((int)$group_cart_record->checked_for_order > 0)
						{
							$price_total += $price_sum;
						}
					?>
					<div id="cart_record_<?= $group_cart_record->id ;?>"
						class="cart_record <?= $cart_tr_class ;?>"
						data-id="<?= $group_cart_record->id ;?>"
						data-min-order="<?= $group_cart_record->min_order ;?>"
						data-count-need="<?= $group_cart_record->count_need ;?>"
						data-url-refresh="<?= $group_cart_record->url_refresh ;?>"
						data-access="<?= $group_cart_record->access ;?>"
						>
						<div class="cart_record__withImage">
							<div class="cart_record__checkbox">
								<input type="checkbox" <?= ($group_cart_record->checked_for_order) ? 'checked' : '' ;?> class="cart_record_checked" />
							</div>
							<?php if($all_image_exist) : ?>
							<div class="cart_record__image">
								<?php if(!empty($group_cart_record->image_src)) : ?>
									<img class="cart_record_img" src="<?= $group_cart_record->image_src ;?>"/>
								<?php endif; ?>
							</div>
							<?php endif; ?>
						</div>
						<div class="cart_record__withInfo">

							<div class="cart_record__withActions">
								
								<div class="cart_record__withContent">
									<div class="cart_record__content">
										<div class="cart_record__name"><?= $group_cart_record->name ;?></div>
										<div class="cart_record__description">
											<?php if(!empty($group_cart_record->article)) : ?>
											<span class="cart_record__artmf"><?= $group_cart_record->article ;?></span>
											<span class="cart_record__artmf dot"></span>
											<?php endif; ?>
											<span class="cart_record__artmf"><?= $group_cart_record->manufacturer ;?></span>
										</div>
									</div>
									<div class="cart_record__time">
										<div class="product_div_time" title="Гарантированная дата выдачи: <?= $group_cart_record->time_to_exe_guaranteed ;?>">
											<?= $group_cart_record->time_to_exe ;?>
										</div>
									</div>
									<div class="cart_record__price">
										<?= $price_html ;?> <span class="cart_record__priceNotice">за шт.</span>
									</div>
								</div>

								<div class="cart_record__actions">
									<a href="javascript:void(0);" title="Перезаказать" class="cart_record__action" onclick="refresh_record(<?= $group_cart_record->id ;?>);"><i class="fa fa-refresh" aria-hidden="true"></i></a>
									<a href="javascript:void(0);" title="Добавить в блокнот" class="cart_record__action" onclick="show_add_bloknot(<?= $group_cart_record->id ;?>);"><i class="fa fa-car"></i></a>
									<a href="javascript:void(0);" title="Удалить" class="cart_record__action" onclick="deleteRecord(<?= $group_cart_record->id ;?>);"><i class="fa fa-times" aria-hidden="true"></i></a>
								</div>
							</div>
							<div class="cart_record__withPrice">
								<div class="cart_record__countNeed">
									<table>
										<tr>
		                  <td><a class="count-need-link minus-count-need-link" href="javascript:void(0);"><span>-</span></a></td>
		                  <td>
												<input class="input-count-need-link" type="text" value="<?= $group_cart_record->count_need ;?>" />
											</td>
		                  <td><a class="count-need-link plus-count-need-link" href="javascript:void(0);"><span>+</span></a></td>
		                </tr>
									</table>
								</div>
								<div class="cart_record__priceTotal">
									<?= $Cart->addCurrencyToPriceHtml($price_sum) ;?>
								</div>
							</div>
						</div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			<?php if($flag_no_access_exist == true) : ?>
				<p class="cart-notice cart-notice--warning"><i class="fa fa-info-circle" aria-hidden="true"></i> Некоторые позиции корзины устарели. Перед оформлением заказа выделенные позиции необходимо перезаказать - нажмите <i class="fa fa-refresh" aria-hidden="true"></i></p>
			<?php endif; ?>
			<?php /*<p class="cart-notice"><i class="fa fa-info-circle" aria-hidden="true"></i> Цена и количество может измениться. Внимательно проверьте заказ перед оформлением. Стоимость заказа в корзине указана без учета доставки.</p>*/ ?>
			<p class="cart-notice"><i class="fa fa-info-circle" aria-hidden="true"></i> Стоимость заказа в корзине указана на условиях самовывоза. Для выполнения заказа может потребоваться предоплата.</p>
			
			<?php
			//Выводим кнопки для печати документов
			$print_docs_buttons = "";
			$print_docs_query = $db_link->prepare("SELECT * FROM `shop_print_docs` WHERE `name` IN('user_cart') ORDER BY `id` ASC;");
			$print_docs_query->execute();
			while( $print_doc = $print_docs_query->fetch() )
			{
				$print_doc["parameters_values"] = json_decode($print_doc["parameters_values"], true);
				
				
				if( isset( $DP_Config->wholesaler ) )
				{
					$doc_query_2 = $db_link->prepare("SELECT * FROM `shop_print_docs_wholesaler` WHERE `doc_name` = ? AND `office_id` = ( SELECT `office_id` FROM `shop_orders` WHERE `id` = ? ) ;");
					$doc_query_2->execute( array( $print_doc["name"] , $order_id ) );
					$doc_record_2 = $doc_query_2->fetch();
					if( $doc_record_2 != false )
					{
						$print_doc["parameters_values"] = json_decode($doc_record_2["parameters_values"], true);
					}
				}
				
				
				if( ! DP_User::isAdmin() )
				{
					if( (int)$print_doc["parameters_values"]["button_visible_for_user"] != 1 )
					{
						continue;
					}
				}
				
				if((int) $print_doc["parameters_values"]["button_visible_for_pages"] === 1)
				{
					if( $print_docs_buttons != "" )
					{
						$print_docs_buttons = $print_docs_buttons." ";
					}
					
					$print_docs_buttons = $print_docs_buttons."<a class=\"btn btn-ar btn-primary\" href=\"/content/shop/print_docs/service/print.php?doc_name=".$print_doc["name"]."&csrf_guard_key=".$user_session["csrf_guard_key"]."\" target=\"_blank\"><i class=\"fa fa-print\"></i> ".$print_doc["caption"]."</a>";
				}
			}
			if( $print_docs_buttons != "" )
			{
				if( (float) $price_total > 0 )
				{
				?>
				<div>
					<?php echo $print_docs_buttons; ?>
				</div>
				<?php
				}
			}
			?>
			
			<div class="cart-total"><span>Итого:</span> <?= $Cart->addCurrencyToPriceHtml($price_total) ;?></div>
			<?php if((float)$price_total > 0) : ?>
			<div style="text-align: right; margin-bottom:80px;"><a class="btn btn-ar btn-primary" onclick="orderNext();">Оформить заказ</a></div>
			<?php endif; ?>
		</div>

	<?php else : ?>
		<span>Корзина пуста</span>
	<?php endif; ?>
</div>
<?php require_once($_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/cart/cart_garage.php"); ?>

<script>
	const js_errors_text = JSON.parse('<?php echo json_encode($js_errors_text); ?>');
</script>