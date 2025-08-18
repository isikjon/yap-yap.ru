// Скрипты для работы только на странице Корзина
jQuery(document).ready(function() {

	initFunctions();

	jQuery(function () {
		jQuery('[data-toggle="tooltip"]').tooltip({
				placement: 'top',
				html: true
		})
	})
})

let ajax_flag = false;


function delay(callback, ms) {
	let timer = 0
	return function () {
		let context = this,
			args = arguments
		clearTimeout(timer)
		timer = setTimeout(function () {
			callback.apply(context, args)
		}, ms || 0)
	}
}

function refreshCartArea() {
	//Обновление корзины снизу
	if(typeof updateCartInfo == 'function') {
			updateCartInfo();
	}

	let csrf_guard_key = document.getElementById("csrf_guard_key").value;
	let update_link = document.getElementById("update_link").value;

	jQuery.ajax({
		type: "POST",
		async: true, //Запрос синхронный
		url: update_link,
		dataType: "html",//Тип возвращаемого значения
		data: "csrf_guard_key=" + csrf_guard_key,
		success: function(answer)
		{
			let new_html = jQuery(answer);
			let cart_html = new_html.find("#cart_area")[0];
			document.getElementById("cart_area").replaceWith(cart_html);

			initFunctions();
		}
	});
}

function initFunctions() {
	
	//Инициализация всех функций при загрузке
}

//Функция добавления требуемого количества
function plusCountNeed(cart_record_id) {
	if(ajax_flag){
		alert(js_errors_text.ajax_text);
		return;
	}
	ajax_flag = true;
	//Текущее количество
	let cart_el = jQuery("#cart_record_"+cart_record_id);
  //Текущее количество
	let min_order = cart_el.data("minOrder");
	let input_count_need = cart_el.find(".input-count-need-link");
	let current_count_need = input_count_need.val();
	let csrf_guard_key = document.getElementById("csrf_guard_key").value;
	
	if(min_order == undefined || min_order == 0) {
		min_order = 1;
	}

	//Объект для запроса
	let request_object = new Object;
	request_object.id = cart_record_id;
	request_object.count_need = parseInt(current_count_need) + parseInt(min_order);
	//Увеличиваем наличие на сервере и только после этого отображаем
	jQuery.ajax({
		type: "POST",
		async: true, //Запрос синхронный
		url: "/content/shop/order_process/ajax_change_count_need.php",
		dataType: "json",//Тип возвращаемого значения
		data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=" + csrf_guard_key,
		success: function(answer)
		{
			//console.log(answer);
			if(answer.status == true)
			{
				refreshCartArea();
			}
			else
			{
				if(answer.code == "not_enough")
				{
						alert(js_errors_text.not_enough);
				}
				else
				{
						alert(js_errors_text.plus_count_need);
				}
			}
			ajax_flag = false;
		}
	});
}
// --------------------------------------------------------------------------------------
//Функция вычитания требуемого количества
function minusCountNeed(cart_record_id) {
	if(ajax_flag){
		alert(js_errors_text.ajax_text);
		return;
	}
	ajax_flag = true;
	//Текущее количество
	let cart_el = jQuery("#cart_record_"+cart_record_id);
  //Текущее количество
	let min_order = cart_el.data("minOrder");
	let input_count_need = cart_el.find(".input-count-need-link");
	let current_count_need = input_count_need.val();
	let csrf_guard_key = document.getElementById("csrf_guard_key").value;
	
	if(min_order == undefined || min_order == 0) {
		min_order = 1;
	}

	//Проверка допустимости
	if( parseInt(current_count_need-1) > 0 )
	{
		//Объект для запроса
		let request_object = new Object;
		request_object.id = cart_record_id;
		request_object.count_need = parseInt(current_count_need) - parseInt(min_order);
		//Уменьшаем наличие на сервере и только после этого отображаем
		jQuery.ajax({
			type: "POST",
			async: true, //Запрос синхронный
			url: "/content/shop/order_process/ajax_change_count_need.php",
			dataType: "json",//Тип возвращаемого значения
			data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key="  + csrf_guard_key,
			success: function(answer)
			{
				if(answer.status == true)
				{
					refreshCartArea();
				}
				else
				{
					alert(js_errors_text.minus_count_need);
				}
				ajax_flag = false;
			}
		});
	}else{
		ajax_flag = false;
	}
}
//Функция изменения количества при ручном вводе в поле
function onKeyUpCountNeed(cart_record_id) {
	if(ajax_flag){
		alert(js_errors_text.ajax_text);
		return;
	}
	ajax_flag = true;
	let cart_el = jQuery("#cart_record_"+cart_record_id);
  //Текущее количество
	let input_count_need = cart_el.find(".input-count-need-link");
	let default_count_need = cart_el.data("countNeed");
	let current_count_need = input_count_need.val();
	let csrf_guard_key = document.getElementById("csrf_guard_key").value;
	
  //Если введено допустимое значение
  if(current_count_need > 0)
  {
    //Объект для запроса
    let request_object = new Object;
    request_object.id = cart_record_id;
    request_object.count_need = current_count_need;
    //Уменьшаем наличие на сервере и только после этого отображаем
    jQuery.ajax({
      type: "POST",
      async: true, //Запрос синхронный
      url: "/content/shop/order_process/ajax_change_count_need.php",
      dataType: "json",//Тип возвращаемого значения
      data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=" + csrf_guard_key,
      success: function(answer)
      {
        if(answer.status == true) {
          refreshCartArea();
        }
        else
        {
          if(answer.code == "not_enough")//Превышено наличие на складе - но мы зарезервировали максимально-доступное количество
          {
						refreshCartArea();
						alert(js_errors_text.not_enough);
          }
          else
          {
						refreshCartArea();
						alert(js_errors_text.input_count_need);
          }
        }
				ajax_flag = false;
      }
    });
  }
  else//Просто исправляем обратно
  {
    alert(js_errors_text.uncorrect_value);
    input_count_need.val(default_count_need);
		ajax_flag = false;
  }
}
//Удаление из Корзины
function deleteRecord(cart_record_id) {
  //Объект для запроса
  let request_object = new Object;
	request_object.records_to_del = new Array();
	request_object.records_to_del.push(cart_record_id);

	let csrf_guard_key = document.getElementById("csrf_guard_key").value;

	jQuery.ajax({
	  type: "POST",
	  async: false, //Запрос синхронный
	  url: "/content/shop/order_process/ajax_delete_cart_record.php",
	  dataType: "json",//Тип возвращаемого значения
	  data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=" + csrf_guard_key,
	  success: function(answer)
	  {
	    if(answer.status == true)
	    {
				refreshCartArea();
	    }
	    else
	    {
				alert(js_errors_text.delete);
	    }
	  }
	});
}
//Снять / отметить для заказа
function check_for_order(cart_record_id) {
	//Текущее количество
	let cart_el = jQuery("#cart_record_"+cart_record_id);
	//Текущее количество
	let access = cart_el.data("access") * 1;
	let default_count_need = cart_el.data("countNeed") * 1;

	//////////////////////////////////////////////////////////////////////// - Доработка id 34
	if(access == 0 || default_count_need == 0){
		cart_el.find(".cart_record_checked").prop("checked", false);
		alert(js_errors_text.reprice_data);
		return false;
	}
	//////////////////////////////////////////////////////////////////////// - END Доработка id 34

	let csrf_guard_key = document.getElementById("csrf_guard_key").value;

	set_check_all_status();

	//Объект для запроса
  let request_object = new Object;
	request_object.records = new Array();
	request_object.records.push(cart_record_id);
  jQuery.ajax({
    type: "POST",
    async: false, //Запрос синхронный
    url: "/content/shop/order_process/ajax_check_for_order.php",
    dataType: "json",//Тип возвращаемого значения
    data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=" + csrf_guard_key,
    success: function(answer)
    {
      if(answer.status == true)
      {
				refreshCartArea();
      }
      else
      {
				alert(js_errors_text.server_err);
      }
    }
  });
}
//Обработка переключения Выделить все / Снять все
function on_check_uncheck_all(el_checked_all) {
  let current_state = el_checked_all.is(":checked");
	let group_records_table = el_checked_all.closest(".cart_table");

	let csrf_guard_key = document.getElementById("csrf_guard_key").value;

	let request_object = new Object;
	request_object.records = new Array();

	group_records_table.find(".cart_record").each(function() {
		let cart_el = jQuery(this);
		//Текущее количество
		let cart_record_id = cart_el.data("id");
		let access = cart_el.data("access") * 1;
		let default_count_need = cart_el.data("countNeed") * 1;
		let cart_record_state = cart_el.find(".cart_record_checked").is(":checked");

		if(current_state != cart_record_state) {
			if(access == 0 || default_count_need == 0) {
				//Пока ничего с ними не делаем
			}
			else {
				request_object.records.push(cart_record_id);
				cart_el.find(".cart_record_checked").prop("checked", current_state);
			}
		}
	})

  if(request_object.records.length > 0){
		jQuery.ajax({
			type: "POST",
			async: false, //Запрос синхронный
			url: "/content/shop/order_process/ajax_check_for_order.php",
			dataType: "json",//Тип возвращаемого значения
			data: "request_object="+encodeURI(JSON.stringify(request_object))+"&csrf_guard_key=" + csrf_guard_key,
			success: function(answer)
			{
				if(answer.status == true)
				{
					refreshCartArea();
				}
				else
				{
					alert(js_errors_text.server_err);
				}
			}
		});
	}else{
		el_checked_all.prop("checked", !current_state);
		return false;
	}
}
// Функция удаляет из корзине товар и переносит пользователя в проценку
function refresh_record(cart_record_id){
	let cart_el = jQuery("#cart_record_"+cart_record_id);
  //Текущее количество
	let url_refresh = cart_el.data("urlRefresh");
	deleteRecord(cart_record_id);
	window.location = url_refresh;
}
function set_check_all_status() {
	jQuery('.check_uncheck_all').each(function() {
		let check_uncheck_all_element = jQuery(this);
		let cart_records_group = check_uncheck_all_element.closest('.cart_table');

		let check_uncheck_all = true;
		cart_records_group.find('.cart_record_checked').each(function() {
			if(!jQuery(this).is(":checked")) {
				check_uncheck_all = false;
			}
		})

		check_uncheck_all_element.attr('checked', check_uncheck_all);
	})
}
function orderNext() {
	let order_link = document.getElementById("order_link").value;

	//Доработка: новая страница оформления заказа
	//order_link = "/shop/create_order";
	/* Доработка:группировка по магазину и склада
	//Устанавливаем cookie (на полгода)
	let date = new Date(new Date().getTime() + 15552000 * 1000);
	document.cookie = "office_storage_cart="+office_id+"_"+storage_id+"; path=/; expires=" + date.toUTCString();
	*/
	//Обновляем страницу
	location = order_link;
}

jQuery(document).on('click', '.plus-count-need-link', function() {
	let el = jQuery(this);
	let tr = el.closest(".cart_record");

	let cart_record_id = tr.data("id");

	plusCountNeed(cart_record_id);
})

jQuery(document).on('click', '.minus-count-need-link', function() {
	let el = jQuery(this);
	let tr = el.closest(".cart_record");

	let cart_record_id = tr.data("id");

	minusCountNeed(cart_record_id);
})

jQuery(document).on('keyup', '.input-count-need-link', 
	delay(function (e) {
		let el = jQuery(this);
		let tr = el.closest(".cart_record");

		let cart_record_id = tr.data("id");

    onKeyUpCountNeed(cart_record_id)
  }, 1000)
)

jQuery(document).on('change', '.cart_record_checked', function(e) {
	e.preventDefault();
	e.stopPropagation();

	let el = jQuery(this);
	let tr = el.closest(".cart_record");

	let cart_record_id = tr.data("id");

	check_for_order(cart_record_id);
})

jQuery(document).on('change', '.check_uncheck_all', function(e) {
	e.preventDefault();
	e.stopPropagation();

	let el_checked_all = jQuery(this);

	on_check_uncheck_all(el_checked_all);
})


