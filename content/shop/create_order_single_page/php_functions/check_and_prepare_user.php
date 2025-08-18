<?php
	//Проверяем права пользователя и инициализируем необходимые переменные
	defined('_ASTEXE_') or die('No access');
	
	if (!$DP_Config->order_without_auth && DP_User::getUserId() == 0)
	{
		?>
			<script>
				location = '<?=$DP_Config->domain_path?>shop/checkout/login_offer?warning_message=Для оформления заказа необходимо авторизоваться/зарегистрироваться';	
			</script>
		<?php
	}
	
	$user_id = DP_User::getUserId();
	$user_session = DP_User::getUserSession();
	if($user_id > 0)
	{
		//Поля для авторизованного пользователя
		$session_id = 0;
	}
	else
	{
		//Поля для НЕавторизованного пользователя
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
	
	$user_profile = DP_User::getUserProfile();
	
	$arr_fields = ['phone', 'email', 'name', 'surname'];
	
	$arr_fields_classes = [];
	
	foreach ($arr_fields as  $field) {
		if ($user_profile[$field] == '')
		{
			$arr_fields_classes[$field]['disabled'] = '';
			$arr_fields_classes[$field]['with_value'] = '';
		}
		else
		{
			$arr_fields_classes[$field]['disabled'] = 'disabled';
			$arr_fields_classes[$field]['with_value'] = 'with-value';
		}
	}


	$disabled = $user_id == 0 ? "" : "disabled";
	$with_value = $user_id == 0 ? "" : "with-value";
	
	//Получаем регулярные выражения для валидации
	$phone_field_query = $db_link->prepare('SELECT * FROM `reg_fields` WHERE `name` = ?;');
	$phone_field_query->execute( array('phone') );
	$phone_field = $phone_field_query->fetch();
	$phone_field_regexp = $phone_field["regexp"];
	
	//E-mail
	$email_field_query = $db_link->prepare('SELECT * FROM `reg_fields` WHERE `name` = ?;');
	$email_field_query->execute( array('email') );
	$email_field = $email_field_query->fetch();
	$email_field_regexp = $email_field["regexp"];
	
	
?>