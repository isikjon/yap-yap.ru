<?php
/**
 * Модуль выбора своего географического узла
*/
/*
Логика работы:
- если гео-узел - единственный, то модуль скрывается и автоматически ставит этот населенный пункт
- если населенных пунктов несколько,
	- если свой гео-узел еще не выбран - выдается окно для выбора
	- если узел выбран, то просто показывается модуль
*/
defined('_ASTEXE_') or die('No access');

if( isset($_COOKIE["my_city"]) )
{
	$stmt = $db_link->prepare('SELECT * FROM `shop_geo` WHERE `id` = :id;');
	$stmt->bindValue(':id', $_COOKIE["my_city"]);
	$stmt->execute();
	$node = $stmt->fetch();
	if(empty($node)){
		$_COOKIE["my_city"] = null;
	}
}

require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/geo/dp_geo_node_record.php");
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/geo/get_geo_tree.php");

//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getUserSession();
?>


<script>
//Устновка своего города
function set_my_city(id)
{
    //Увеличиваем наличие на сервере и только после этого отображаем
    jQuery.ajax({
        type: "POST",
        async: false, //Запрос синхронный
        url: "/modules/shop/geo/ajax_set_my_city.php",
        dataType: "json",//Тип возвращаемого значения
        data: "geo_id="+id+"&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
        success: function(answer)
        {
            if(answer == 1)
            {
                location.reload();
            }
        }
    });
}
</script>



<?php
//Если географический узел не единственный - выводим модуль выбора города
$stmt = $db_link->prepare('SELECT COUNT(*) FROM `shop_geo`;');
$stmt->execute();
if( $stmt->fetchColumn() > 1 )
{

	$geo_tree_dump = json_decode($geo_tree_dump_JSON, true);
	$geo_modal_columns_class = "";

	$geo_min_range = 14;
	$geo_max_range = 54;

	if(isset($total_tree_nodes)) {
		if((int) $total_tree_nodes > $geo_max_range) {
			$geo_modal_columns_class = "large-list";
		} else if((int) $total_tree_nodes > $geo_min_range ) {
			$geo_modal_columns_class = "medium-list";
		} else {
			$geo_modal_columns_class = "small-list";
		}
	}

	?>
    <!-- Start Модальное окно -->
    <div style="display:none" id="geoModal">
    	<div class="geo-modal-content <?= $geo_modal_columns_class ;?>">
				<a href="javascript:void(0);" data-fancybox-close class="geo-modal-content__close">
					<img src="/content/files/images/icons/close.svg" alt="">
				</a>
				<div class="geo-modal-content__title">
					Для получения актуальной информации по ценам и наличию, выберите свое местоположение
				</div>
				<div class="geo-modal-content__search">
          <input class="input-block__field" type="text" id="cities-field" name="cities-field" placeholder="Найти пункт выдачи">
          <button class="input-block__clear" type="reset" aria-label="Очистить"></button>
        </div>
    		<div class="geo_list">
					<?php
    				printGeoNodes($geo_tree_dump);
    			?>
    		</div>
    	</div>
    </div>


    <script>
			if(Fancybox) {
				Fancybox.bind('[data-modal]', {
					closeButton: false
				});
			}

			jQuery(document).on('click', '.geo-modal-content__search .input-block__clear', function() {
				jQuery(this).siblings('[name="cities-field"]').val('');
				jQuery('input[name="cities-field"]').trigger('keyup');
			})

			jQuery(document).on('keyup', 'input[name="cities-field"]', function(){
		    let value = $(this).val().toLowerCase();
		    jQuery("#geoModal .geo_list .filter_default_level").filter(function() {
		      jQuery(this).toggle(jQuery(this).find('.geo_default_level').text().toLowerCase().indexOf(value) > -1);
		    });
				jQuery("#geoModal .geo_list .geo_second_level").each(function() {
					let count = jQuery(this).find('.geo_second_level_list > li:not(:hidden)').length;
					if(count == 0) {
						jQuery(this).addClass('geo-hidden');
					} else {
						jQuery(this).removeClass('geo-hidden');
					}
				});
			});
    	// ----------------------------------------------------------------
    	function openPopupWindow_CityList()
    	{
				Fancybox.show([{ src: "#geoModal", type: "inline", closeButton: false }]);
    	}
    	// ----------------------------------------------------------------
    </script>
    <!-- End Модальное окно -->
	<?php
    //Если есть установленные куки
    if( isset($_COOKIE["my_city"]) )
    {
			$stmt = $db_link->prepare('SELECT `value` FROM `shop_geo` WHERE `id` = :id;');
			$stmt->bindValue(':id', $_COOKIE["my_city"]);
			$stmt->execute();
			$city_name_record = $stmt->fetch(PDO::FETCH_ASSOC);
	    if( $city_name_record != false )
	    {
	      $city_name = $city_name_record["value"];
		
				?>
				<div class="customer_city" id="customer_city" data-modal data-src="#geoModal">
					<i style="font-size: 1.2em;" class="fa fa-map-marker" aria-hidden="true"></i> <span class="customer_city_name"><?php echo $city_name; ?></span>
				</div>
				<div class="customer_city_notify">Нажмите для выбора магазина</div>
				<?php
	    }
    }
    else//куки не установлены - выдаем окно выбора города
    {
	    ?>
		    <script>
					debugger
					openPopupWindow_CityList();
		    </script>
	    <?php
    }
}//~if(mysqli_num_rows($geo_count) > 1)
else//Если единственный географический узел - ставим его в куки
{
	if($_COOKIE["my_city"] == NULL)
	{
		//Получаем первый гео-узел
		$stmt_single = $db_link->prepare('SELECT `id` FROM `shop_geo` WHERE `level` = 3;');
		$stmt_single->execute();
		$first_node_id = $stmt_single->fetchColumn();

		?>
		<script>
			set_my_city(<?php echo $first_node_id; ?>);
		</script>
		<?php
	}
}

// *****************************************************************************************************
//Рекурсивная функция для вывода географических узлов
function printGeoNodes($geo_tree_dump)
{
    for($i=0; $i < count($geo_tree_dump); $i++)
    {
        switch((integer)$geo_tree_dump[$i]['level'])
	    	{
	    		case 1:
	    			$geo_node_class = "geo_top_level";
	    			break;
	    		case 2:
	    			$geo_node_class = "geo_second_level";
	    			break;
	    		default:
	    			$geo_node_class = "geo_default_level";
	    			break;
	    	}

				if($geo_node_class == "geo_default_level"){
					?>
						<li class="filter_default_level">
							<a class="<?php echo $geo_node_class; ?>" onclick="set_my_city(<?php echo $geo_tree_dump[$i]["id"]; ?>);"><?php echo $geo_tree_dump[$i]["value"]; ?></a>
						</li>
					<?php
				}else if($geo_node_class == "geo_top_level") {
					?>
						<div class="<?php echo $geo_node_class; ?>"><?php echo $geo_tree_dump[$i]["value"]; ?></div>

						<ul class="geo_top_level_list">

							<?php
								if(count($geo_tree_dump[$i]["data"]) > 0)
								{
										printGeoNodes($geo_tree_dump[$i]["data"]);
								}
							?>
						</ul>
					<?php
				} else {
					?>
						<li class="<?php echo $geo_node_class; ?>">
							<?php echo $geo_tree_dump[$i]["value"]; ?>
						
							<ul class="geo_second_level_list">
								<?php

									if(count($geo_tree_dump[$i]["data"]) > 0)
									{
											printGeoNodes($geo_tree_dump[$i]["data"]);
									}

								?>
							</ul>
						</li>
					<?php
				}

    }//~for($i=0; $i < count($geo_tree_dump); $i++)
}//~function printGeoNodes($geo_tree_dump)

//Старая ---- Рекурсивная функция для вывода географических узлов
function printGeoNodes_OLD($geo_tree_dump)
{
    for($i=0; $i < count($geo_tree_dump); $i++)
    {
        switch((integer)$geo_tree_dump[$i]['level'])
    	{
    		case 1:
    			$geo_node_class = "geo_top_level";
    			break;
    		case 2:
    			$geo_node_class = "geo_second_level";
    			break;
    		default:
    			$geo_node_class = "geo_default_level";
    			break;
    	}
    	
		if($geo_node_class == "geo_default_level"){
		?>
		<div class="<?php echo $geo_node_class; ?>" onclick="set_my_city(<?php echo $geo_tree_dump[$i]["id"]; ?>);" style="cursor:pointer"><?php echo $geo_tree_dump[$i]["value"]; ?></div>
		<?php
		}else{
		?>
		<div class="<?php echo $geo_node_class; ?>"><?php echo $geo_tree_dump[$i]["value"]; ?></div>
		<?php
		}
		
	    if(count($geo_tree_dump[$i]["data"]) > 0)
	    {
	        printGeoNodes($geo_tree_dump[$i]["data"]);
	    }
    }//~for($i=0; $i < count($geo_tree_dump); $i++)
}//~function printGeoNodes($geo_tree_dump)
?>