<?php 
	defined('_ASTEXE_') or die('No access');
?>
<script>		
	//Проводим платёж с баланса и перенаправляем на страницу созданного заказа
	function goToPay_2(pay_value, order_id) {
		let direct_pay = 0;
		jQuery.ajax({
			type: "GET",
			async: false, //Запрос синхронный
			url: "/content/shop/protocol/pay_for_order.php",
			dataType: "json",//Тип возвращаемого значения
			data: "initiator=2&order_id="+order_id+"&direct_pay="+direct_pay+"&pay_sum="+pay_value+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
			success: function(answer)
			{
				//Если некорректный парсинг ответа
				if( typeof answer.status === "undefined" )
				{
					alert("Неизвестная ошибка");
					unsetloader();
				}
				else
				{
					//Корректный парсинг ответа
					if(answer.status == true)
					{
						//Обновляем страницу
						location='/shop/orders/order?order_id='+order_id+'&success_message='+encodeURI('Платеж успешно добавлен в заказ');
					}
					else
					{
						alert(answer.message);
						unsetloader();
					}
				}
			}
		});
	}
	
	//Оплата через финансовую систему
	function goToPay_3(pay_value, order_id) {
		var request_object = new Object;
		request_object.order_id = order_id;
		request_object.amount = pay_value;
		
		jQuery.ajax({
			type: "POST",
			async: false, //Запрос синхронный
			url: "/content/shop/finance/ajax_create_operation.php",
			dataType: "text",//Тип возвращаемого значения
			data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
			success: function(answer)
			{
				var answer_ob = JSON.parse(answer);
				
				if( typeof answer_ob.result == 'undefined' )
				{
					alert("Ошибка парсинга результата");
					unsetloader();
				}
				else
				{
					if(answer_ob.result == true)
					{					
						if( answer_ob.pay_system == 0 )
						{
							alert("К сайту не подключена платежная система. Пополнение баланса возможно через кассу");
							unsetloader();
							return;
						}
						else
						{
							location = "/content/shop/finance/payment_systems/"+answer_ob.pay_system+"/go_to_pay.php?operation="+answer_ob.operation+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>";
						}
					}
					else
					{
						alert("Ошибка создания операции - сообщите продавцу");
						unsetloader();
						return;
					}
				}
			}
		});
	}
</script>