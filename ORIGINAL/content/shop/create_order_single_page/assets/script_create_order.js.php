<?php 
	defined('_ASTEXE_') or die('No access');
?>
<script>
	function setLoader() {
		document.querySelector('#confirm_button').classList.add('hidden');
		document.querySelector('#order-loader').classList.remove('hidden');
	}
	
	function unsetloader() {
		document.querySelector('#confirm_button').classList.remove('hidden');
		document.querySelector('#order-loader').classList.add('hidden');
	}
	
	function createOrder() {
		
		
		setLoader();
		<?php if ($user_id == 0) :?>
			if (!checkNotAuthContact()) 
			{
				unsetloader();
				return;
			}
		<?php endif; ?>
		
		if (!window[callback_nextStep]())
		{
			unsetloader();
			return;
		}
		//Устанавливаем cookie (на полгода)
		var date = new Date(new Date().getTime() + 15552000 * 1000);
		document.cookie = "how_get="+JSON.stringify(how_get)+"; path=/; expires=" + date.toUTCString();
		document.cookie = "paid_type="+current_paid_type+"; path=/; expires=" + date.toUTCString(); 
		
		let message = '';
		<?php if ($user_id == 0) :?>
		if (document.querySelector('#surname').value != '')
			message += document.querySelector('#surname').value + ' ';
		
		if (document.querySelector('#name').value != '')
			message += document.querySelector('#name').value + ' ';	
		<?php else : ?>
			message += getNotAutoField();
		<?php endif; ?>
		message += document.getElementById("message_textarea").value;
		
		ajaxCreate(message);
	}
	
	function ajaxCreate(message) {
		jQuery.ajax({
			type: "POST",
			async: true, //Запрос синхронный
			url: "/content/shop/order_process/ajax_checkout_create.php",
			dataType: "json",//Тип возвращаемого значения
			data: "order_message="+encodeURIComponent(message)+"&phone_not_auth="+encodeURIComponent(document.querySelector('#phone').value)+"&email_not_auth="+encodeURIComponent(document.querySelector('#email').value)+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
			success: function(answer)
			{
				//Если включена полная предоплата, то вызываем её функцию в assets/script_pay_before
				<?php if ($DP_Config->paid_required) : ?>
					if(answer.status == true){
						window[callback_pay_before]('<?=$price_total_d;?>', answer.order_id);
					}
				<?php else : ?>
					if(answer.status == true)
					{
						<?php if($user_id != 0) : ?>
							location = "/shop/orders/order?order_id="+answer.order_id+"&success_message="+encodeURI("Заказ успешно оформлен. Следите за изменениями статуса заказа и его позиций.");
						<?php else : ?>
							location = "/shop/orders/zakaz-bez-registracii?order_id="+answer.order_id+"&success_message="+encodeURI("Заказ успешно оформлен. Следите за изменениями статуса заказа и его позиций.");
						<?php endif; ?>
					}
				<?php endif; ?>
				
				if (answer.status == false)
				{
					alert(answer.message);
					unsetloader();
					return;
				}
			}
		});
	}
	
</script>