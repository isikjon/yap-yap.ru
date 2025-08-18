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
<div class="col-lg-12"><div class="hpanel hgreen"><div class="panel-heading hbuilt">Информация о логе</div><div class="panel-body"><+03:00>Начат 11.02.2025 16:45:49</+03:00><p>Поставщик: Армтек</p><p>Лог начат в armtek/get_manufacturers.php</p><p>Обращение к API работает через CURL-HTTP-JSON</p></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#ff0000;color:#FFF;">Ошибка (в обработчике armtek/get_manufacturers.php): "Есть ошибка" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#FFF;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Объект ошибки:</p><pre>Не выбрана сбытовая организация.</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#ff0000;color:#FFF;">Ошибка (в обработчике armtek/get_manufacturers.php): "Есть ошибка" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#FFF;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Объект ошибки:</p><pre>Не выбран покупатель для сбытовой организации.</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#62cb31;color:#000;">API-запрос к поставщику (в обработчике armtek/get_manufacturers.php): "Получаем KUNNR_RG и бренды по сбытовой организации VKORG  и артикулу OC247" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#000;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Параметры запроса:</p><pre>http://ws.armtek.ru/api/ws_search/assortment_search<br>Авторизация через HTTPHEADER Authorization: Basic base64_encode(superdrive.tv@yandex.ru:Dm710112)<br>Метод: POST<br>Поля: format=json&STRUCTURE=1&VKORG=&PIN=OC247</pre><p>Ответ API:</p><pre>{&quot;STATUS&quot;:401,&quot;MESSAGES&quot;:[{&quot;TYPE&quot;:&quot;E&quot;,&quot;TEXT&quot;:&quot;\u0412\u043d\u0438\u043c\u0430\u043d\u0438\u0435! \u0412\u0430\u0448 \u043a\u043b\u0438\u0435\u043d\u0442 \u043f\u043e\u043b\u043d\u043e\u0441\u0442\u044c\u044e \u0437\u0430\u0431\u043b\u043e\u043a\u0438\u0440\u043e\u0432\u0430\u043d, \u043e\u0431\u0440\u0430\u0442\u0438\u0442\u0435\u0441\u044c \u043a \u0441\u0432\u043e\u0435\u043c\u0443 \u043c\u0435\u043d\u0435\u0434\u0436\u0435\u0440\u0443 \u0437\u0430 \u0440\u0430\u0437\u044a\u044f\u0441\u043d\u0435\u043d\u0438\u044f\u043c\u0438!&quot;,&quot;DATE&quot;:&quot;2025-02-11 13:45:50&quot;},{&quot;TYPE&quot;:&quot;A&quot;,&quot;TEXT&quot;:&quot;\u041e\u0448\u0438\u0431\u043a\u0430 \u0430\u0432\u0442\u043e\u0440\u0438\u0437\u0430\u0446\u0438\u0438 \u043f\u043e\u043b\u044c\u0437\u043e\u0432\u0430\u0442\u0435\u043b\u044f&quot;,&quot;DATE&quot;:&quot;2025-02-11 13:45:50&quot;}],&quot;RESP&quot;:{&quot;ERROR&quot;:&quot;\u041e\u0448\u0438\u0431\u043a\u0430 \u0430\u0432\u0442\u043e\u0440\u0438\u0437\u0430\u0446\u0438\u0438 \u043f\u043e\u043b\u044c\u0437\u043e\u0432\u0430\u0442\u0435\u043b\u044f&quot;}}</pre><p>Ответ API после обработки:</p><pre>Array
(
    [STATUS] =&gt; 401
    [MESSAGES] =&gt; Array
        (
            [0] =&gt; Array
                (
                    [TYPE] =&gt; E
                    [TEXT] =&gt; Внимание! Ваш клиент полностью заблокирован, обратитесь к своему менеджеру за разъяснениями!
                    [DATE] =&gt; 2025-02-11 13:45:50
                )

            [1] =&gt; Array
                (
                    [TYPE] =&gt; A
                    [TEXT] =&gt; Ошибка авторизации пользователя
                    [DATE] =&gt; 2025-02-11 13:45:50
                )

        )

    [RESP] =&gt; Array
        (
            [ERROR] =&gt; Ошибка авторизации пользователя
        )

)
</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#4957b2;color:#FFF;">Результирующий объект обработчика (armtek/get_manufacturers.php): "Список брендов" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#FFF;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Вывод результата:</p><pre>Array
(
    [0] => DocpartManufacturer Object
        (
            [manufacturer] => 
            [manufacturer_id] => 0
            [manufacturer_show] => 
            [name] => 
            [storage_id] => 12
            [office_id] => 1
            [synonyms_single_query] => 1
            [params] => 
            [valid] => 
        )

)
</pre></div></div></div>