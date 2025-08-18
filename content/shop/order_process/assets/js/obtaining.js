jQuery(document).ready(function() {

    if(jQuery(".tab-switch").length > 0) {
        jQuery(".obtaining-content__item").not(":first").hide();
        let tabSw = jQuery(".tab-switch");
        tabSw.find(".tab-switch__item").on("click", function() {
            let $this = jQuery(this);
            if ($this.hasClass("active")) return;
            let direction = $this.attr("tab-direction");
            let tabContent = $this.attr("data-content");

            tabSw.removeClass("left right").addClass(direction);
            tabSw.find(".tab-switch__item.active").removeClass("active");
            $this.addClass("active");

            jQuery(".obtaining-content__item").hide();
            jQuery(".obtaining-content").find(`#${tabContent}`).fadeIn();
        });
    }

    jQuery(document).on("click", ".js-office-selection", function() {
        jQuery(".office-wrapper").removeClass("selected");
        let office = jQuery(this).closest(".office-wrapper");
				office.addClass("selected");
    })


})

function getCookie(cname) {
	let name = cname + "=";
	let decodedCookie = decodeURIComponent(document.cookie);
	let ca = decodedCookie.split(';');
	for (let i = 0; i < ca.length; i++) {
			let c = ca[i];
			while (c.charAt(0) == ' ') {
					c = c.substring(1);
			}
			if (c.indexOf(name) == 0) {
					return c.substring(name.length, c.length);
			}
	}
	return "";
}

let callback_nextStep = {};

//Переход к следующему шагу:
function nextStep() {

	let obtaining = jQuery("#obtaining-item");
	let obtaining_id = obtaining.data('obtainingId');

	if(obtaining_id == undefined || obtaining_id == '' || obtaining_id == null) {
		alert('Не выбран способ доставки. Выберите один из доступных вариантов.');
		return;
	}

	let how_get = new Object;
	how_get.mode = obtaining_id;

	//Функция для проверки всех данных для каждого способа доставки
	if (typeof callback_nextStep['nextStep_'+obtaining_id] !== "undefined") {
    if(callback_nextStep['nextStep_'+obtaining_id](how_get) == false) {
			return;
		}
	}
	//how_get.office_id = office_id;

	//Устанавливаем cookie (на полгода)
	let date = new Date(new Date().getTime() + 15552000 * 1000);
	document.cookie = "how_get="+JSON.stringify(how_get)+"; path=/; expires=" + date.toUTCString();
	
	location = "/shop/checkout/confirm";
}

//Обработка изменения способа получения
function onHowGetChanged(mode) {
    //Устанавливаем cookie (на полгода)
    let date = new Date(new Date().getTime() + 15552000 * 1000);
    document.cookie = "obtain_mode="+JSON.stringify(mode)+"; path=/; expires=" + date.toUTCString();

    location="/shop/checkout/how_get";
}
// ------------------------------------------------------------------------------------