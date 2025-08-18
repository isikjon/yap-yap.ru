<?php
defined('_ASTEXE_') or die('No access');
?>
<style>
pre
{
	white-space: pre-wrap;
	white-space: -moz-pre-wrap;
	white-space: -pre-wrap;
	white-space: -o-pre-wrap;
	word-wrap: break-word;
	max-height: 600px;
}
</style>
<div class="col-lg-12"><div class="hpanel hgreen"><div class="panel-heading hbuilt">Информация о логе</div><div class="panel-body"><+03:00>Начат 11.02.2025 16:45:49</+03:00><p>Поставщик: Москворечье</p><p>Лог начат в moskvorechie/get_manufacturers.php</p><p>Обращение к API работает через CURL-HTTP-JSON</p></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#62cb31;color:#000;">API-запрос к поставщику (в обработчике moskvorechie/get_manufacturers.php): "Получение списка брендов по артикулу OC247" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#000;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Параметры запроса:</p><pre>http://portal.moskvorechie.ru/portal.api?l=fordleninskiy&p=hINvQTZkHy1k1wfT65wKI7WrhBmp73vGDblBOLtDQjX0L7QQ1PGwhlUItUqEdbG3&act=brand_by_nr&nr=OC247&cs=utf8&name</pre><p>Ответ API:</p><pre>{&quot;result&quot;:{&quot;status&quot;:&quot;1&quot;,&quot;msg&quot;:&quot;Не верный логин или код авторизации&quot;}}</pre><p>Ответ API после обработки:</p><pre>Array
(
    [result] =&gt; Array
        (
            [status] =&gt; 1
            [msg] =&gt; Не верный логин или код авторизации
        )

)
</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#4957b2;color:#FFF;">Результирующий объект обработчика (moskvorechie/get_manufacturers.php): "Список брендов" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#FFF;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Вывод результата:</p><pre>Array
(
)
</pre></div></div></div>