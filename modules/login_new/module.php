<?php
/**
 * Модуль входа на сайт yap
*/
defined('_ASTEXE_') or die('No access');

require_once("content/users/dp_user.php");

//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getUserSession();
?>
<div id="open_login" class="login">
    <img src="/templates/yap-yap/img/user.svg" alt="user">
    Войти
</div>
<div class="big_shadow"></div>
<div id="module_login_box" class="module_login_box"  style="display: none">
	<div class="close_form">&#x2715;</div>
    <div id="module_login">
		<div class="title">Войти</div>
		<p class="info">
			Позвоним или пришлем SMS. Введите последние четыре цифры номера телефона или код из SMS-сообщения
		</p>
        <?php
        if(DP_User::getUserId() == 0)
        {
            ?>
            <form method="POST">
                <input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
				<input type="hidden" name="authentication" value="true"/>
                <div class="wrong_authentication" id="wrong_authentication">
                </div>
                <input class="login_input" type="text" name="login" value="" placeholder="Иван Иванов"/>
                <input class="login_input" type="email" name="email" value="" placeholder="phone@mail.ru"/>
                <input class="login_input" type="phone" name="phone" value="+7" placeholder=""/>
                <button type="submit" class="btn">Получить код</button>               
            </form>
            <script>
                document.getElementById("open_login").innerHTML = "<img src=\"/templates/yap-yap/img/user.svg\" alt=\"user\">Войти";
            </script>            
			<p class="agreement">Отправляя свои данные, вы принимаете пользовательское соглашение</p>
            
            <?php
        }
        else
        {
            ?>
                <div id="greeting">
                    Приветствуем Вас!
                </div>
                <div id="self_data_control">
                    <a href="/users/profile" class="btn btn-success">Мои данные</a> 
                    <a href="/users/editform" class="btn">Изменить данные</a>
                </div>
                <form method="POST">
					<input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
                    <input type="hidden" name="logout" value="true"/>
                    <button type="submit" class="btn">Выйти</button>
                </form>
                <script>
					<?php
					//Выводим имя пользователя
					$user_profile = DP_User::getUserProfile();
					$user_name_show = '';
					if( isset( $user_profile["name"] ) )
					{
						$user_name_show = $user_profile["name"];
					}
					if( isset($user_profile["surname"]) )
					{
						if( $user_name_show != '' )
						{
							$user_name_show = $user_name_show.' ';
						}
						$user_name_show = $user_name_show.$user_profile["surname"];
					}
					if( $user_name_show == '' )
					{
						$user_name_show = 'Имя не указано';
					}
					?>
                    document.getElementById("open_login").innerHTML = "<span><?php echo $user_name_show; ?></span>";
                </script>
            <?php
        }
        ?>
    </div>
</div>


<script>
$("#open_login").click(function(e){
	    e.stopPropagation();
    	if ( $("#module_login_box").css('display') == 'none' ) 
    	{
    	    $(".big_shadow").show(400);
    	    $("#module_login_box").show(400);
    	}
    	else
    	{
			$(".big_shadow").hide(200);
    	    $("#module_login_box").hide(200);
    	}
	});

$('body').click(function(e) {
    if (!$(e.target).closest('#module_login_box').length){
        $(".big_shadow").hide(200);
    	    $("#module_login_box").hide(200);
    }
});	
$('.close_form').click(function(e) {
	    e.stopPropagation();
        $(".big_shadow").hide(200);
    	$("#module_login_box").hide(200);
    
});	
</script>
