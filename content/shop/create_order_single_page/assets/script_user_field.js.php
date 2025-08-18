<?php 
	defined('_ASTEXE_') or die('No access');
?>
<script>
	function checkNotAuthContact() {
		removeAllErrors();
		let phone = document.getElementById("phone").value;
		let email = document.getElementById("email").value;
		let name_f = document.getElementById("name").value;
		if( String(phone) == '' )
			return toggleFieldError({
				field_type : "phone",
				message :  "Обязательно для заполнения"
			});
		
		if( String(name_f) == '' )
			return toggleFieldError({
				field_type : "name",
				message :  "Обязательно для заполнения"
			});
		
		//Телефон
		if (reg_exp_phone)
		{
			let match = reg_exp_phone.exec(String(phone));
			if(match == null)
				return toggleFieldError({
					field_type : "phone",
					message :  "Введен некорректно"
				});
			else
			{
				let match_value = String(match[0]);//Подходящая подстрока
				if(match_value != phone)
					return toggleFieldError({
						field_type : "phone",
						message :  "Содержит лишние знаки"
					});
			}
		}
	
		//Email
		if( String( email ) != "" && reg_exp_email)
		{
			let match = reg_exp_email.exec(String(email));
			if(match == null)
				return toggleFieldError({
						field_type : "email",
						message :  "Ввведен некорректно"
					});
			else
			{
				let match_value = String(match[0]);//Подходящая подстрока
				if(match_value != email)
					return toggleFieldError({
						field_type : "email",
						message :  "Содержит лишние знаки"
					});
			}
		}
		return true;
	}
	
	function removeErrorByType(type) {
		if (document.querySelector('#' + type).parentNode.parentNode.lastChild.className == 'input-error')
			document.querySelector('#' + type).parentNode.parentNode.lastChild.style.display = "none";
	}
	
	function removeAllErrors() {
		let type_arr = ['phone', 'email', 'name', 'surname'];
		type_arr.forEach( el => {
			removeErrorByType(el);
		});
	}
	
	function toggleFieldError(error_obj) {
		removeErrorByType(error_obj.field_type);
		let el = document.createElement('p');
		el.classList.add('input-error');
		el.textContent = error_obj.message;
		el.id = "error_anchor";
		console.log(document.querySelector('#' + error_obj.field_type).parentElement.parentElement);
		document.querySelector('#' + error_obj.field_type).parentElement.parentElement.append(el);
		
		let top = document.querySelector('#error_anchor').offsetTop;
		$('body,html').animate({scrollTop: top}, 100);
		
		return false;
	}
	
	function getNotAutoField() {
		let type_arr = ['phone', 'email', 'name', 'surname'];
		let type_def_arr = {
			phone : 'Телефон: ',
			email: 'Email: ',
			name: 'Имя: ',
			surname: 'Фамилия: '
		};
		
		let result = '';
		type_arr.forEach( type => {
			if (!document.querySelector('#' + type).disabled)
			{
				let c_val = document.querySelector('#' + type).value;
				if (c_val != '')
					result += type_def_arr[type] + c_val + ';';
			}
		});
		return result;
	}
	
</script>