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
<div class="col-lg-12"><div class="hpanel hgreen"><div class="panel-heading hbuilt">Информация о логе</div><div class="panel-body"><+03:00>Начат 11.02.2025 16:45:50</+03:00><p>Поставщик: ABS-Auto</p><p>Лог начат в abs/get_manufacturers.php</p><p>Обращение к API работает через CURL-HTTP-JSON</p></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#62cb31;color:#000;">API-запрос к поставщику (в обработчике abs/get_manufacturers.php): "Получение списка товаров по артикулу OC247" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#000;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Параметры запроса:</p><pre>https://absel.ru/api-search?auth=aaa6cc7cef6e16cf2c54cd34899062b8&article=OC247&agreement_id=6830&format=json</pre><p>Ответ API:</p><pre>&lt;!DOCTYPE HTML&gt;
&lt;html&gt;
&lt;head&gt;
	&lt;meta http-equiv=&quot;Content-Type&quot; content=&quot;text/html; charset=utf-8&quot;&gt;
	&lt;meta http-equiv=&quot;Cache-Control&quot; content=&quot;no-cache&quot;&gt;
	&lt;meta http-equiv=&quot;Expires&quot; content=&quot;Fri, 1 Jan 1970 00:00:00 GMT&quot;&gt;
	&lt;meta http-equiv=&quot;Pragma&quot; content=&quot;no-cache&quot;&gt;
	&lt;title&gt;403&lt;/title&gt;
	&lt;link rel=&quot;stylesheet&quot; href=&quot;/system/stdresp/resp_styles.css&quot;&gt;
&lt;/head&gt;
&lt;body&gt;
	&lt;div class=&quot;container&quot;&gt;
		&lt;div class=&quot;logo_wrapper&quot;&gt;
			&lt;a class=&quot;logo&quot; href=&quot;https://absel.ru/&quot;&gt;&lt;/a&gt;
		&lt;/div&gt;
		&lt;div class=&quot;info_wrapper&quot;&gt;
			&lt;div class=&quot;info_code&quot;&gt;403&lt;/div&gt;
			&lt;div class=&quot;info_text&quot;&gt;
				Ошибка 403
				&lt;br&gt;
				&lt;br&gt;
				Отказано в доступе
			&lt;/div&gt;
		&lt;/div&gt;
	&lt;/div&gt;
&lt;/body&gt;
&lt;/html&gt;</pre><p>Ответ API после обработки:</p><pre></pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#4957b2;color:#FFF;">Результирующий объект обработчика (abs/get_manufacturers.php): "Список брендов" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#FFF;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Вывод результата:</p><pre>Array
(
)
</pre></div></div></div>