<?php 
	defined('_ASTEXE_') or die('No access');
?>
<link rel="stylesheet" href="<?=$DP_Config->domain_path."content/shop/create_order_single_page/blades/style.css";?>">

<div class="create-order-page-container">
	<div class="create-order-page">
		<div class="create-order__content">
			<div class="create-order__section">
				<div class="create-order__title">1. Данные получателя</div>
				<div class="create-order__section__content">
					<form class="form form-order-user" method="POST" name="order_form">
						<div class="form-group flex">
							<div class="input-group with-label-abs">
								<label for="name">
									<input type="text" name="name" id="name" class="input req_input" placeholder="" value="<?=$user_profile["name"];?>" <?=$arr_fields_classes["name"]["disabled"];?>>
									<label for="name" class="label-abs <?=$arr_fields_classes["name"]["with_value"];?>">Имя
									<?php if ($user_id == 0) : ?>
									<span class="req-mark">*</span>
									<?php endif; ?>
									:
									</label>
								</label>
							</div>
							<div class="input-group with-label-abs">
								<label for="sername">
									<input type="text" name="name" id="surname" class="input" placeholder="" value="<?=$user_profile["surname"];?>" <?=$arr_fields_classes["surname"]["disabled"];?>>
									<label for="surname" class="label-abs <?=$arr_fields_classes["surname"]["with_value"];?>">Фамилия:</label>
								</label>
							</div>
							<div class="input-group with-label-abs">
								<label for="phone">
									<input type="text" name="phone" id="phone" class="input req_input" placeholder="" value="<?=$user_profile["phone"];?>" <?=$arr_fields_classes["phone"]["disabled"];?> autocomplete="off">
									<label for="phone" class="label-abs <?=$arr_fields_classes["phone"]["with_value"];?>">Телефон
									<?php if ($user_id == 0) : ?>
									<span class="req-mark">*</span>
									<?php endif; ?>
									:</label>
								</label>
							</div>
							<div class="input-group with-label-abs">
								<label for="email">
									<input type="text" name="email" id="email" class="input" placeholder="" value="<?=$user_profile["email"];?>" <?=$arr_fields_classes["email"]["disabled"];?> autocomplete="off">
									<label for="email" class="label-abs <?=$arr_fields_classes["email"]["with_value"];?>">E-mail:</label>
								</label>
							</div>
						</div>
					</form>
					<?php if ($user_id == 0) : ?>
					<p class="order-user__reg-link">
           У меня уже есть <a href="javascript:void(0);" onclick="location = '<?=$DP_Config->domain_path?>shop/checkout/login_offer?warning_message=Для оформления заказа необходимо авторизоваться/зарегистрироваться';">учётная запись</a>
          </p>
					<?php endif; ?>
				</div>
			</div>
			<div class="create-order__section">
				<div class="create-order__title">2. Способ получения</div>
				<div class="create-order__section__content">
					<div class="order-section__options">
						<?php foreach ($obtain_modes as $key => $obtain_mode) : ?>
							<div 
								class="order-section__option"
								onclick="setCurrentObtainingMode('<?=$obtain_mode["id"];?>', '<?=$obtain_mode["handler"];?>')"
							>
								<a 
									id="obtaining_mode_nav_<?=$obtain_mode["id"];?>" 
									href="javascript:;"
									class="<?=  $key == 0 ? "current_delivery_nav" : ""; ?>"
								>
									<span class="order-section__option-title"><?=$obtain_mode["caption"]; ?></span>
								</a>
							</div>
						<?php endforeach; ?>
					</div>
					<div class="order-section__options">
						<div class="delivery_method_wrapper">
							<?php foreach ($obtain_modes as  $key => $obtain_mode) : ?>
								<div class="delivery_method_wrapper_one <?= $key == 0 ? "visible" : "hidden"; ?>" id ="delivery_method_wrapper_one_<?=$obtain_mode["id"]; ?>">
									 <?php include($_SERVER["DOCUMENT_ROOT"]."/content/shop/obtaining_modes/".$obtain_mode["handler"]."/customer_interface_one_page.php"); ?>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
			<div class="create-order__section">
				<div class="create-order__title">3. Способ оплаты</div>
				<div class="create-order__section__content">
					<div class="order-section__options">
						<?php foreach($paid_types as $key => $paid_type) : ?>
							<div 
								class="order-section__option"
								onclick="setCurrentPaidType('<?=$paid_type["id"];?>')"
							>
								<a 
									id="paid_type_<?=$paid_type["id"];?>"
									href="javascript:;" 
									class="<?= $key == 0 ? "current_paid_type" : ""; ?>"
								>
									<?=$paid_type["name"];?>
								</a>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
			<div class="create-order__section">
				<div class="create-order__title">4. Комментарий к заказу</div>
				<div class="create-order__section__content">
					<div class="order-section__options">
						<textarea class="form-control textarea" id="message_textarea" placeholder="Пожелания к заказу, если есть..."></textarea>
					</div>
				</div>
			</div>
		</div>
		<div class="create-order__aside">
			<div class="sticky-sidebar">
				<div class="cart-order">
					<div class="cart-order__header">
						<div class="cart-order__title">Ваш заказ</div>
						<div class="cart-order__total-count"><?php echo $header_items; ?></div>
					</div>
					<div class="cart-order__content">
						<div class="cart-order__positions">
						<?php foreach ($items_for_order as $item) : ?>
							<div class="cart-order__position">
								<div class="cart-order__position__title">
									<?=$item["name"];?>
								</div>
								<div class="cart-order__position__price">
									<?=$item["price"];?> x <?=$item["count_need"];?> шт.
								</div>
							</div>
						<?php endforeach; ?>
						</div>
							<div class="cart-order__prices">
								<div class="cart-order__prices-row">
									<div class="prices-row__label">Товары (<?= count($items_for_order) ;?>)</div>
									<div class="prices-row__value"><?=$price_total;?></div>
								</div>
								<div class="cart-order__prices-row">
									<div class="prices-row__label">Стоимость доставки</div>
									<div class="prices-row__value"><?=$price_delivery;?></div>
								</div>
							</div>
					</div>
					<div class="cart-order__footer">
						<div class="cart-order__total-price">
							<div class="total-price__label">Итого</div>
							<div class="total-price__value"><?=$price_total;?></div>
						</div>
					</div>
				</div>
				<div class="cart-order-submit">
					<div class="order-submit">
						<?php
						$order_button_text = "Оформить заказ";
						if ($DP_Config->paid_required == '1') {
							$order_button_text = "Оформить заказ и оплатить";
						}
						?>
						<button id="confirm_button" class="btn btn-ar btn-primary cart-order__button" onclick="createOrder();">
								<?= $order_button_text ;?>
						</button>
						<span id="order-loader" class="order-loader hidden"></span>
					</div>
					<div class="order-agree">
						Нажимая на кнопку «Оформить заказ», вы соглашаетесь с условиями
						<a href="/polzovatelskoe-soglashenie">использования сайта</a>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<script>
	jQuery(document).ready(function () {
		jQuery(document).on("keyup", ".with-label-abs .input", function() {
			let val = jQuery(this).val();
			if(val.length > 0) {
				jQuery(this).siblings(".label-abs").addClass("with-value");
			}
			else
			{
				jQuery(this).siblings(".label-abs").removeClass("with-value");
			}
		});
	});
</script>