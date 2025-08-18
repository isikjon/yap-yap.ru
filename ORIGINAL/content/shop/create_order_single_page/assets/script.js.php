<?php 
	//Объявление переменных и функий
	defined('_ASTEXE_') or die('No access');
?>

<script>
	
	var current_obtaining_mode = '<?=$obtain_modes[0]["id"];?>'; //Текущий способ доставки
	var current_paid_type = '<?=$paid_types[0]["id"];?>'; //Текущий способ оплаты
	
	var how_get = new Object; //Объект способа доставки, который потом хранится в куки
	var callback_nextStep = 'nextStep_<?=$obtain_modes[0]["handler"];?>'; //callback функция для способа доставки
	
	var callback_pay_before = 'goToPay_<?=$paid_types[0]["id"];?>';
	
	//Регулярные выражения
	var string_reg_exp_phone = '<?=$phone_field_regexp;?>';
	var string_reg_exp_email = '<?=$email_field_regexp;?>';
	
	if (string_reg_exp_phone != '')
		var reg_exp_phone =  new RegExp(string_reg_exp_phone);
	else
		var reg_exp_phone = false;
	
	if (string_reg_exp_email != '')
		var reg_exp_email =  new RegExp(string_reg_exp_email);
	else
		var reg_exp_email = false;
	
	
	function setCurrentPaidType(id) {
		document.querySelector('.current_paid_type').classList.remove('current_paid_type');
		document.querySelector('#paid_type_' + id).classList.add('current_paid_type');
		current_paid_type = id;
		callback_pay_before = 'goToPay_' + id;
	}
</script>