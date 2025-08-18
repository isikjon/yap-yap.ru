<?php
/**
 * Страничный скрипт для выбора способа получения заказа
*/
defined('_ASTEXE_') or die('No access');

require_once( $_SERVER['DOCUMENT_ROOT']."/content/shop/order_process/Classes/Obtaining.php");
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");

$session_record = DP_User::getUserSession();
$user_id = DP_User::getUserId();
$Obtaining = new Obtaining();

if($user_id > 0)
{
	//Поля для авторизованного пользователя
	$session_id = 0;
}
else
{
	if($session_record == false)
	{
		$result = array();
		$result["status"] = false;
		$result["code"] = "incorrect_session";
		$result["message"] = "Ошибка сессии. Авторизируйтесь";
		exit(json_encode($result));
	}
	$session_id = $session_record["id"];
}

//Смотрим ранее выбранный способ доставки
$current_obtain_error_message = "";
$current_obtain_mode = $Obtaining->obtaining_mode_id;
$obtaining_modes = $Obtaining->obtaining_modes;
$handler_obtain = null;

//Определяем валидный способ доставки
if(isset($_COOKIE["obtain_mode"])) {
  if(!$Obtaining->checkForAvailability($_COOKIE["obtain_mode"])) {
    $current_obtain_error_message = "Выбранный ранее способ доставки временно недоступен.
        Воспользуйтесь другим";
  } else {
    $current_obtain_mode = (int) $_COOKIE["obtain_mode"];
  }
}

?>

<link rel="stylesheet" href="/content/shop/order_process/assets/css/order.css?v=<?= $DP_Config->cache_version ;?>">
<script src="/content/shop/order_process/assets/js/obtaining.js?v=<?= $DP_Config->cache_version ;?>"></script>

<p class="lead">Способы получения товара:</p>

<?php if(!empty($current_obtain_error_message)) : ?>
    <div class="order-notice order-notice--info"><?= $current_obtain_error_message ;?></div>
<?php endif; ?>

<?php if(!empty($obtaining_modes)) : ?>

    <div class="obtaining-content">
      <div id="obtaining-item" class="obtaining-content__item" data-obtaining-id="<?= $current_obtain_mode ;?>">

        <?php foreach($obtaining_modes as $obtain_mode) : ?>
          <?php
	          $checked = "";
	          if( $current_obtain_mode == $obtain_mode["id"] )
	          {
	            $checked = " checked=\"checked\" ";
	            $handler = $obtain_mode["handler"];
	          }
          ?>

          <div class="radio">
            <input onchange="onHowGetChanged(<?php echo $obtain_mode["id"]; ?>);" type="radio" name="how_get_radio" value="<?php echo $obtain_mode["id"]; ?>" id="how_get_radio_<?php echo $obtain_mode["id"]; ?>" class="radio_how_get" <?php echo $checked; ?> /><label class="label_how_get" for="how_get_radio_<?php echo $obtain_mode["id"]; ?>" onclick="onHowGetChanged(<?php echo $obtain_mode["id"]; ?>);"><?php echo $obtain_mode["caption"]; ?></label>
          </div>

        <?php endforeach; ?>

		    <div id="how_get_options_div">
		      <?php
						if(!empty($handler) && file_exists($_SERVER["DOCUMENT_ROOT"]."/content/shop/obtaining_modes/".$handler."/customer_interface.php")) {
							require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/obtaining_modes/".$handler."/customer_interface.php");
						}
						else
						{
							?>
								<div class="order-empty">Извините, в данный момент этот способ доставки недоступен. <b>Выберите другой способ или свяжитесь с менеджером магазина.</b>
								.</div>
							<?php
						}
					?>
		    </div>

      </div>
    </div>

<?php else : ?>
    <div class="order-empty">Извините, в данный момент способы доставки недоступны. <b>Свяжитесь с менеджером магазина.</b>
        .</div>
<?php endif; ?>


<div class="how_get-action" id="how_get-action">
	<button class="btn btn-ar btn-primary office-content__button" onclick="nextStep();">Перейти к оформлению</button>
</div>








