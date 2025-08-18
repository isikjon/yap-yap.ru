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
<div class="col-lg-12"><div class="hpanel hgreen"><div class="panel-heading hbuilt">Информация о логе</div><div class="panel-body"><+03:00>Начат 11.02.2025 16:45:49</+03:00><p>Поставщик: Автопитер</p><p>Лог начат в autopiter/get_manufacturers.php</p><p>Обращение к API работает через SOAP</p></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#cecece;color:#000;">Простое сообщение отладки (в обработчике autopiter/get_manufacturers.php)<div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#000;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Сообщение:</p><pre>Перед созданием SoapClient. Для авторизации используем<br>Логин: '159507'<br>Пароль: '710112'</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#cecece;color:#000;">Простое сообщение отладки (в обработчике autopiter/get_manufacturers.php)<div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#000;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Сообщение:</p><pre>Перед SOAP вызовом метода FindCatalog</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#62cb31;color:#000;">API-запрос к поставщику (в обработчике autopiter/get_manufacturers.php): "Получение списка брендов по артикулу OC247" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#000;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Параметры запроса:</p><pre>SOAP-вызов метода FindCatalog с указанием параметра 'ShortNumberDetail' = 'OC247'</pre><p>Ответ API:</p><pre>См. ответ API после обработки</pre><p>Ответ API после обработки:</p><pre>stdClass Object
(
    [FindCatalogResult] =&gt; stdClass Object
        (
            [SearchCatalogModel] =&gt; Array
                (
                    [0] =&gt; stdClass Object
                        (
                            [ArticleId] =&gt; 356759
                            [CatalogName] =&gt; Knecht/Mahle
                            [Name] =&gt; Фильтр масляный Opel Frontera/Chrysler/Alfa 1,8-2,
                            [Number] =&gt; OC247
                            [SalesRating] =&gt; 2
                        )

                    [1] =&gt; stdClass Object
                        (
                            [ArticleId] =&gt; 377766
                            [CatalogName] =&gt; Mahle
                            [Name] =&gt; Фильтр
                            [Number] =&gt; OC247
                            [SalesRating] =&gt; 0
                        )

                    [2] =&gt; stdClass Object
                        (
                            [ArticleId] =&gt; 103028760
                            [CatalogName] =&gt; Mahle Kolben
                            [Name] =&gt; Фильтр масляный JEEP/GM
                            [Number] =&gt; oc247
                            [SalesRating] =&gt; 0
                        )

                )

        )

)
</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#4957b2;color:#FFF;">Результирующий объект обработчика (autopiter/get_manufacturers.php): "Список брендов" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#FFF;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Вывод результата:</p><pre>Array
(
    [0] => DocpartManufacturer Object
        (
            [manufacturer] => Knecht/Mahle
            [manufacturer_id] => 356759
            [manufacturer_show] => KNECHT/MAHLE
            [name] => Фильтр масляный Opel Frontera/Chrysler/Alfa 1,8-2,
            [storage_id] => 13
            [office_id] => 1
            [synonyms_single_query] => 1
            [params] => 
            [valid] => 1
        )

    [1] => DocpartManufacturer Object
        (
            [manufacturer] => Mahle
            [manufacturer_id] => 377766
            [manufacturer_show] => MAHLE
            [name] => Фильтр
            [storage_id] => 13
            [office_id] => 1
            [synonyms_single_query] => 1
            [params] => 
            [valid] => 1
        )

    [2] => DocpartManufacturer Object
        (
            [manufacturer] => Mahle Kolben
            [manufacturer_id] => 103028760
            [manufacturer_show] => MAHLE KOLBEN
            [name] => Фильтр масляный JEEP/GM
            [storage_id] => 13
            [office_id] => 1
            [synonyms_single_query] => 1
            [params] => 
            [valid] => 1
        )

)
</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#cecece;color:#000;">Простое сообщение отладки (в обработчике autopiter/get_supplies.php)<div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#000;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Сообщение:</p><pre>Перед созданием SoapClient. Для авторизации используем<br>Логин: '159507'<br>Пароль: '710112'</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#cecece;color:#000;">Простое сообщение отладки (в обработчике autopiter/get_supplies.php)<div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#000;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Сообщение:</p><pre>Перед SOAP вызовом метода GetPriceId</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#62cb31;color:#000;">API-запрос к поставщику (в обработчике autopiter/get_supplies.php): "Получение остатков по ID товара: 356759" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#000;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Параметры запроса:</p><pre>SOAP-вызов метода GetPriceId</pre><p>Ответ API:</p><pre>См. ответ API после обработки</pre><p>Ответ API после обработки:</p><pre>stdClass Object
(
    [GetPriceIdResult] =&gt; stdClass Object
        (
            [PriceSearchModel] =&gt; Array
                (
                    [0] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 23695_1795756525_3
                            [SellerId] =&gt; 23695
                            [Number] =&gt; 1541-0179
                            [ShotNumber] =&gt; 15410179
                            [CatalogName] =&gt; Profit
                            [Name] =&gt; Фильтр масляный_HYUNDAI TUCSON 04-, SANTA FE 06-, KIA CERATO 04-, MAGENTIS 06-, SPORTAGE 06- (CRDI)
                            [NumberOfAvailable] =&gt; 66
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 136
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [1] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 37325_2519797316_3
                            [SellerId] =&gt; 37325
                            [Number] =&gt; CS 0029
                            [ShotNumber] =&gt; cs0029
                            [CatalogName] =&gt; Sampiyon
                            [Name] =&gt; Фильтр масляный CS0029 Sampiyon
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 194
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Набережные Челны
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [2] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35492_2516186652_2
                            [SellerId] =&gt; 35492
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; 
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 208
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Склад Санкт-Петербург
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 2
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [3] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 6737_1776932358_3
                            [SellerId] =&gt; 6737
                            [Number] =&gt; 15410179
                            [ShotNumber] =&gt; 15410179
                            [CatalogName] =&gt; Profit
                            [Name] =&gt; ФИЛЬТР МАСЛЯНЫЙ_HYUNDAI TUCSON 04-, SANTA FE 06-, KIA CERATO 04-, MAGE
                            [NumberOfAvailable] =&gt; 66
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 209
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [4] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30774_2235890887_3
                            [SellerId] =&gt; 30774
                            [Number] =&gt; CS0029
                            [ShotNumber] =&gt; cs0029
                            [CatalogName] =&gt; Sampiyon
                            [Name] =&gt; Фильтр масляный CS0029 Sampiyon
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 209
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Набережные Челны
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [5] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36359_2369361572_3
                            [SellerId] =&gt; 36359
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 210
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 20
                            [SuccessfulOrdersProcent] =&gt; 80
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [6] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 28124_2409335409_3
                            [SellerId] =&gt; 28124
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 210
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [7] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 2555_2094435898_3
                            [SellerId] =&gt; 2555
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 150
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 211
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [8] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36220_2369361572_3
                            [SellerId] =&gt; 36220
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 212
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [9] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 9351_2409335409_3
                            [SellerId] =&gt; 9351
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 212
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [10] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34277_2146553906_3
                            [SellerId] =&gt; 34277
                            [Number] =&gt; 20-50384-SX
                            [ShotNumber] =&gt; 2050384sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\\ Hyundai Elantra/Santa Fe, Kia Carens 2.0CRDi 16V
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 214
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Минск
                            [RealTimeInProc] =&gt; 74
                            [SuccessfulOrdersProcent] =&gt; 26
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [11] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 2294_1787400332_3
                            [SellerId] =&gt; 2294
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 40
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 215
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [12] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33949_2117766100_3
                            [SellerId] =&gt; 33949
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 84
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 215
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 53
                            [SuccessfulOrdersProcent] =&gt; 47
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [13] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 32088_1954500889_3
                            [SellerId] =&gt; 32088
                            [Number] =&gt; 2050384SX
                            [ShotNumber] =&gt; 2050384sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\\ Hyundai Elantra/Santa Fe, Kia Carens 2.0CRDi 16V
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 215
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Минск
                            [RealTimeInProc] =&gt; 14
                            [SuccessfulOrdersProcent] =&gt; 86
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [14] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33241_2045686081_3
                            [SellerId] =&gt; 33241
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; SCT SM 107/1 Масляный фильтр SM107/1
                            [NumberOfAvailable] =&gt; 176
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 216
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 0
                            [SuccessfulOrdersProcent] =&gt; 100
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [15] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36363_2369361572_3
                            [SellerId] =&gt; 36363
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 216
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Петрозаводск
                            [RealTimeInProc] =&gt; 14
                            [SuccessfulOrdersProcent] =&gt; 86
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [16] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27887_2409335409_3
                            [SellerId] =&gt; 27887
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 216
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Петрозаводск
                            [RealTimeInProc] =&gt; 20
                            [SuccessfulOrdersProcent] =&gt; 80
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [17] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34277_2329217887_3
                            [SellerId] =&gt; 34277
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 216
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Минск
                            [RealTimeInProc] =&gt; 74
                            [SuccessfulOrdersProcent] =&gt; 26
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [18] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34353_2154833193_3
                            [SellerId] =&gt; 34353
                            [Number] =&gt; 2050384SX
                            [ShotNumber] =&gt; 2050384sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Hyundai Elantra/Santa Fe, Kia Carens 2.0CRDi 16V
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 216
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Могилёв
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [19] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 32088_1954500802_3
                            [SellerId] =&gt; 32088
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 217
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Минск
                            [RealTimeInProc] =&gt; 14
                            [SuccessfulOrdersProcent] =&gt; 86
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [20] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 1291_1588732874_3
                            [SellerId] =&gt; 1291
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный SCT SM 107/1
                            [NumberOfAvailable] =&gt; 193
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 219
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [21] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 1466_1600465847_3
                            [SellerId] =&gt; 1466
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный SCT SM 107/1
                            [NumberOfAvailable] =&gt; 193
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 219
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [22] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34202_2148153712_3
                            [SellerId] =&gt; 34202
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 29
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 219
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [23] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36053_2343125575_3
                            [SellerId] =&gt; 36053
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 28
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 220
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Воронеж
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [24] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34353_2157681131_3
                            [SellerId] =&gt; 34353
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 221
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Могилёв
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [25] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34368_2151835077_3
                            [SellerId] =&gt; 34368
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 54
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 222
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Самара
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [26] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25913_2029183395_3
                            [SellerId] =&gt; 25913
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 223
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [27] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 11389_1282797570_3
                            [SellerId] =&gt; 11389
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; SCT SM 107/1 Масляный фильтр SM107/1
                            [NumberOfAvailable] =&gt; 1997
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 224
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 2
                            [SuccessfulOrdersProcent] =&gt; 98
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [28] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 32244_1968415621_3
                            [SellerId] =&gt; 32244
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; SCT SM 107/1 Масляный фильтр SM107/1
                            [NumberOfAvailable] =&gt; 9
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 224
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 3
                            [SuccessfulOrdersProcent] =&gt; 97
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [29] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34347_2149961740_3
                            [SellerId] =&gt; 34347
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 39
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 224
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Екатеринбург
                            [RealTimeInProc] =&gt; 3
                            [SuccessfulOrdersProcent] =&gt; 97
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [30] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34346_2150491773_3
                            [SellerId] =&gt; 34346
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 61
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 224
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Челябинск
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [31] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36249_2372829712_3
                            [SellerId] =&gt; 36249
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 27
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 224
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [32] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30897_2479767567_3
                            [SellerId] =&gt; 30897
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 224
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [33] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27535_2398679772_3
                            [SellerId] =&gt; 27535
                            [Number] =&gt; AMDFL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный 05003558AB/AMD.FL424 AMD
                            [NumberOfAvailable] =&gt; 116
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 225
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 29
                            [SuccessfulOrdersProcent] =&gt; 71
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [34] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31898_2010280827_2
                            [SellerId] =&gt; 31898
                            [Number] =&gt; 9225
                            [ShotNumber] =&gt; 9225
                            [CatalogName] =&gt; TSN
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 226
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Склад Москва
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 2
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [35] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27777_1915108100_3
                            [SellerId] =&gt; 27777
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 227
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Тверь
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [36] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 24344_2094464018_3
                            [SellerId] =&gt; 24344
                            [Number] =&gt; AMDFL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный 05003558AB/AMD.FL424 AMD
                            [NumberOfAvailable] =&gt; 150
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 227
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 24
                            [SuccessfulOrdersProcent] =&gt; 76
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [37] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33866_2129265567_3
                            [SellerId] =&gt; 33866
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 228
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ярославль
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [38] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35492_2294018319_2
                            [SellerId] =&gt; 35492
                            [Number] =&gt; 9225
                            [ShotNumber] =&gt; 9225
                            [CatalogName] =&gt; TSN
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 229
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Склад Санкт-Петербург
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 2
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [39] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36359_2369361587_3
                            [SellerId] =&gt; 36359
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 229
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 20
                            [SuccessfulOrdersProcent] =&gt; 80
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [40] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 28124_2409335703_3
                            [SellerId] =&gt; 28124
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 229
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [41] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 23883_1368156378_3
                            [SellerId] =&gt; 23883
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Ф-р масл SCT SM 107/1 (GB 113)   / MERCEDES W201/W124 -8/92/W126  /
                            [NumberOfAvailable] =&gt; 50
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 230
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [42] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33079_2050815739_3
                            [SellerId] =&gt; 33079
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 230
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Воронеж
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [43] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33766_2380221160_3
                            [SellerId] =&gt; 33766
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 230
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Пенза
                            [RealTimeInProc] =&gt; 37
                            [SuccessfulOrdersProcent] =&gt; 63
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [44] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25913_2083117372_3
                            [SellerId] =&gt; 25913
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 8
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 230
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [45] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36989_2558736254_3
                            [SellerId] =&gt; 36989
                            [Number] =&gt; 2050384SX
                            [ShotNumber] =&gt; 2050384sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; RRR20-50384-SX_фильтр масляный
                            [NumberOfAvailable] =&gt; 40
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 230
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [46] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 29979_2369869665_3
                            [SellerId] =&gt; 29979
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 231
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Самара
                            [RealTimeInProc] =&gt; 18
                            [SuccessfulOrdersProcent] =&gt; 82
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [47] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36220_2369361587_3
                            [SellerId] =&gt; 36220
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 231
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [48] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 9351_2409335703_3
                            [SellerId] =&gt; 9351
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 231
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [49] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36248_2372544580_3
                            [SellerId] =&gt; 36248
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 232
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Астрахань
                            [RealTimeInProc] =&gt; -1
                            [SuccessfulOrdersProcent] =&gt; 101
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [50] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34484_2328845515_3
                            [SellerId] =&gt; 34484
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 232
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Могилёв
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [51] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34484_2169385103_3
                            [SellerId] =&gt; 34484
                            [Number] =&gt; 2050384SX
                            [ShotNumber] =&gt; 2050384sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный! Hyundai Elantra/Santa Fe, Kia Carens 2.0CRDi 16V
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 232
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Могилёв
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [52] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33730_2382133198_3
                            [SellerId] =&gt; 33730
                            [Number] =&gt; &#039;CS0029
                            [ShotNumber] =&gt; cs0029
                            [CatalogName] =&gt; Sampiyon
                            [Name] =&gt; Фильтр масляный CS0029 Sampiyon
                            [NumberOfAvailable] =&gt; 10
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 232
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Казань
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [53] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 4394_2094493143_3
                            [SellerId] =&gt; 4394
                            [Number] =&gt; AMDFL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный 05003558AB/AMD.FL424 AMD
                            [NumberOfAvailable] =&gt; 150
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 232
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 23
                            [SuccessfulOrdersProcent] =&gt; 77
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [54] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31001_2291945303_3
                            [SellerId] =&gt; 31001
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 233
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [55] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36228_2370570652_3
                            [SellerId] =&gt; 36228
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 17
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 233
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ставрополь
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [56] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27605_2405682525_3
                            [SellerId] =&gt; 27605
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 233
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 17
                            [SuccessfulOrdersProcent] =&gt; 83
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [57] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 29937_1915264932_3
                            [SellerId] =&gt; 29937
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 234
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [58] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35984_2337945535_3
                            [SellerId] =&gt; 35984
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 22
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 234
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Новосибирск
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [59] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33949_2114576559_3
                            [SellerId] =&gt; 33949
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 100
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 234
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 53
                            [SuccessfulOrdersProcent] =&gt; 47
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [60] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 23965_1899324102_3
                            [SellerId] =&gt; 23965
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; SM107/1 Фильтр масляный SCT MERCEDES?W201/W124 -8/92/W126; (40)
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 11
                            [DeliveryDate] =&gt; 2025-02-22T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Новосибирск
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [61] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 12891_1915108100_3
                            [SellerId] =&gt; 12891
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [62] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 1860_1915108100_3
                            [SellerId] =&gt; 1860
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [63] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30122_1915246462_3
                            [SellerId] =&gt; 30122
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 9
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 32
                            [SuccessfulOrdersProcent] =&gt; 68
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [64] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25110_2029841293_3
                            [SellerId] =&gt; 25110
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 2
                            [SuccessfulOrdersProcent] =&gt; 98
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [65] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25323_2029841293_3
                            [SellerId] =&gt; 25323
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 3
                            [SuccessfulOrdersProcent] =&gt; 97
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [66] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35511_2186001055_3
                            [SellerId] =&gt; 35511
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 17
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 20
                            [SuccessfulOrdersProcent] =&gt; 80
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [67] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 24967_2189873571_3
                            [SellerId] =&gt; 24967
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [68] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 1212_2190873112_3
                            [SellerId] =&gt; 1212
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [69] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 537_2277591029_3
                            [SellerId] =&gt; 537
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 22
                            [SuccessfulOrdersProcent] =&gt; 78
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [70] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26494_2291945303_3
                            [SellerId] =&gt; 26494
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [71] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26684_2291945303_3
                            [SellerId] =&gt; 26684
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [72] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36197_2361410971_3
                            [SellerId] =&gt; 36197
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [73] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36367_2382961478_3
                            [SellerId] =&gt; 36367
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [74] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 13589_2405666169_3
                            [SellerId] =&gt; 13589
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [75] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 8984_2405724249_3
                            [SellerId] =&gt; 8984
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [76] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26578_2407478186_3
                            [SellerId] =&gt; 26578
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [77] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33255_2505293254_3
                            [SellerId] =&gt; 33255
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [78] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 28150_2514706724_3
                            [SellerId] =&gt; 28150
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [79] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 32771_2514814445_3
                            [SellerId] =&gt; 32771
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [80] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33866_2130511220_3
                            [SellerId] =&gt; 33866
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ярославль
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [81] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36363_2369361587_3
                            [SellerId] =&gt; 36363
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Петрозаводск
                            [RealTimeInProc] =&gt; 14
                            [SuccessfulOrdersProcent] =&gt; 86
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [82] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27887_2409335703_3
                            [SellerId] =&gt; 27887
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Петрозаводск
                            [RealTimeInProc] =&gt; 20
                            [SuccessfulOrdersProcent] =&gt; 80
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [83] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36989_2528179255_3
                            [SellerId] =&gt; 36989
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; RRR20-50244-SX_фильтр масляный
                            [NumberOfAvailable] =&gt; 40
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [84] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 28124_1246159611_3
                            [SellerId] =&gt; 28124
                            [Number] =&gt; IB774041
                            [ShotNumber] =&gt; ib774041
                            [CatalogName] =&gt; Iberis
                            [Name] =&gt; ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
                            [NumberOfAvailable] =&gt; 621
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 4
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [85] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36359_2369375570_3
                            [SellerId] =&gt; 36359
                            [Number] =&gt; IB774041
                            [ShotNumber] =&gt; ib774041
                            [CatalogName] =&gt; Iberis
                            [Name] =&gt; ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
                            [NumberOfAvailable] =&gt; 193
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 235
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 20
                            [SuccessfulOrdersProcent] =&gt; 80
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 4
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [86] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 23190_2244199765_3
                            [SellerId] =&gt; 23190
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 237
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Псков
                            [RealTimeInProc] =&gt; 24
                            [SuccessfulOrdersProcent] =&gt; 76
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [87] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31918_2405686391_3
                            [SellerId] =&gt; 31918
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 237
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Псков
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [88] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33079_2485953563_3
                            [SellerId] =&gt; 33079
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 237
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Воронеж
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [89] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 9351_1246159611_3
                            [SellerId] =&gt; 9351
                            [Number] =&gt; IB774041
                            [ShotNumber] =&gt; ib774041
                            [CatalogName] =&gt; Iberis
                            [Name] =&gt; ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
                            [NumberOfAvailable] =&gt; 621
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 237
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 4
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [90] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36220_2369375570_3
                            [SellerId] =&gt; 36220
                            [Number] =&gt; IB774041
                            [ShotNumber] =&gt; ib774041
                            [CatalogName] =&gt; Iberis
                            [Name] =&gt; ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
                            [NumberOfAvailable] =&gt; 193
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 237
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 4
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [91] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34202_2148153960_3
                            [SellerId] =&gt; 34202
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 25
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 238
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [92] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33078_2186001055_3
                            [SellerId] =&gt; 33078
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 17
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 239
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Краснодар
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [93] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 15916_1915108100_3
                            [SellerId] =&gt; 15916
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ярославль
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [94] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 15951_1915108100_3
                            [SellerId] =&gt; 15951
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Рязань
                            [RealTimeInProc] =&gt; 20
                            [SuccessfulOrdersProcent] =&gt; 80
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [95] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 16442_1915108100_3
                            [SellerId] =&gt; 16442
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [96] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27809_1915108100_3
                            [SellerId] =&gt; 27809
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Тула
                            [RealTimeInProc] =&gt; 0
                            [SuccessfulOrdersProcent] =&gt; 100
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [97] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30345_1915108100_3
                            [SellerId] =&gt; 30345
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Калуга
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [98] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 18997_2029841293_3
                            [SellerId] =&gt; 18997
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [99] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35479_2029841293_3
                            [SellerId] =&gt; 35479
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ярославль
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [100] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33077_2189860386_3
                            [SellerId] =&gt; 33077
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 43
                            [SuccessfulOrdersProcent] =&gt; 57
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [101] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26868_2291945303_3
                            [SellerId] =&gt; 26868
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [102] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36034_2291945303_3
                            [SellerId] =&gt; 36034
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ярославль
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [103] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36358_2361410971_3
                            [SellerId] =&gt; 36358
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Иваново
                            [RealTimeInProc] =&gt; 44
                            [SuccessfulOrdersProcent] =&gt; 56
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [104] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 13041_2405668925_3
                            [SellerId] =&gt; 13041
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ярославль
                            [RealTimeInProc] =&gt; 35
                            [SuccessfulOrdersProcent] =&gt; 65
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [105] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27521_2405684474_3
                            [SellerId] =&gt; 27521
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Петрозаводск
                            [RealTimeInProc] =&gt; 22
                            [SuccessfulOrdersProcent] =&gt; 78
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [106] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 32174_2405724249_3
                            [SellerId] =&gt; 32174
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 34
                            [SuccessfulOrdersProcent] =&gt; 66
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [107] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33231_2407478186_3
                            [SellerId] =&gt; 33231
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Иваново
                            [RealTimeInProc] =&gt; 0
                            [SuccessfulOrdersProcent] =&gt; 100
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [108] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 992_2409354341_3
                            [SellerId] =&gt; 992
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [109] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36665_2434122873_3
                            [SellerId] =&gt; 36665
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 24
                            [SuccessfulOrdersProcent] =&gt; 76
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [110] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36053_2343125623_3
                            [SellerId] =&gt; 36053
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 8
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 240
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Воронеж
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [111] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30461_1984773746_3
                            [SellerId] =&gt; 30461
                            [Number] =&gt; SM1071
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; SCT SM 107/1 Масляный фильтр SM107/1
                            [NumberOfAvailable] =&gt; 9
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 241
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [112] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36367_2382961481_3
                            [SellerId] =&gt; 36367
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 241
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [113] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27887_1246159611_3
                            [SellerId] =&gt; 27887
                            [Number] =&gt; IB774041
                            [ShotNumber] =&gt; ib774041
                            [CatalogName] =&gt; Iberis
                            [Name] =&gt; ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
                            [NumberOfAvailable] =&gt; 621
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 241
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Петрозаводск
                            [RealTimeInProc] =&gt; 20
                            [SuccessfulOrdersProcent] =&gt; 80
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 4
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [114] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36363_2369375570_3
                            [SellerId] =&gt; 36363
                            [Number] =&gt; IB774041
                            [ShotNumber] =&gt; ib774041
                            [CatalogName] =&gt; Iberis
                            [Name] =&gt; ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
                            [NumberOfAvailable] =&gt; 193
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 241
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Петрозаводск
                            [RealTimeInProc] =&gt; 14
                            [SuccessfulOrdersProcent] =&gt; 86
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 4
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [115] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 11040_1165783899_3
                            [SellerId] =&gt; 11040
                            [Number] =&gt; 9.2.25
                            [ShotNumber] =&gt; 9225
                            [CatalogName] =&gt; TSN
                            [Name] =&gt; Фильтр масляный AUDI 80/100/A4/A6/VW G3/PASSAT 1.6-4.2
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Тверь
                            [RealTimeInProc] =&gt; 0
                            [SuccessfulOrdersProcent] =&gt; 100
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [116] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 15929_1915108100_3
                            [SellerId] =&gt; 15929
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Смоленск
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [117] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 15945_1915108100_3
                            [SellerId] =&gt; 15945
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Воронеж
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [118] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25834_1915108100_3
                            [SellerId] =&gt; 25834
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Пенза
                            [RealTimeInProc] =&gt; 0
                            [SuccessfulOrdersProcent] =&gt; 100
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [119] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25966_1915108100_3
                            [SellerId] =&gt; 25966
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Казань
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [120] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27810_1915108100_3
                            [SellerId] =&gt; 27810
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Брянск
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [121] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27856_1915108100_3
                            [SellerId] =&gt; 27856
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Волгоград
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [122] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 28224_1915108100_3
                            [SellerId] =&gt; 28224
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ульяновск
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [123] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30341_1915108100_3
                            [SellerId] =&gt; 30341
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Орел
                            [RealTimeInProc] =&gt; 2
                            [SuccessfulOrdersProcent] =&gt; 98
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [124] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30342_1915108100_3
                            [SellerId] =&gt; 30342
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Липецк
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [125] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30344_1915108100_3
                            [SellerId] =&gt; 30344
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Курск
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [126] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33080_2029841293_3
                            [SellerId] =&gt; 33080
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Воронеж
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [127] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35330_2029841293_3
                            [SellerId] =&gt; 35330
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Казань
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [128] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35416_2029841293_3
                            [SellerId] =&gt; 35416
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Пенза
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [129] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35470_2029841293_3
                            [SellerId] =&gt; 35470
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Курск
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [130] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36070_2029841293_3
                            [SellerId] =&gt; 36070
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Волгоград
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [131] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33086_2123833562_3
                            [SellerId] =&gt; 33086
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Курск
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [132] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26971_2291945303_3
                            [SellerId] =&gt; 26971
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Воронеж
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [133] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27027_2291945303_3
                            [SellerId] =&gt; 27027
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Тольятти
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [134] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 37244_2291945303_3
                            [SellerId] =&gt; 37244
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Смоленск
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [135] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 15436_2405663962_3
                            [SellerId] =&gt; 15436
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Казань
                            [RealTimeInProc] =&gt; 14
                            [SuccessfulOrdersProcent] =&gt; 86
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [136] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 16498_2405663962_3
                            [SellerId] =&gt; 16498
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Чебоксары
                            [RealTimeInProc] =&gt; 21
                            [SuccessfulOrdersProcent] =&gt; 79
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [137] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 16502_2405663962_3
                            [SellerId] =&gt; 16502
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Йошкар-Ола
                            [RealTimeInProc] =&gt; 17
                            [SuccessfulOrdersProcent] =&gt; 83
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [138] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 38217_2405663962_3
                            [SellerId] =&gt; 38217
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ульяновск
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [139] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27104_2409354341_3
                            [SellerId] =&gt; 27104
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ульяновск
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [140] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35799_2409354341_3
                            [SellerId] =&gt; 35799
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Казань
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [141] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35918_2409354341_3
                            [SellerId] =&gt; 35918
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Набережные Челны
                            [RealTimeInProc] =&gt; 16
                            [SuccessfulOrdersProcent] =&gt; 84
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [142] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 37534_2537722925_3
                            [SellerId] =&gt; 37534
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Казань
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [143] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34368_2151835607_3
                            [SellerId] =&gt; 34368
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 10
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 242
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Самара
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [144] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 29783_1799769809_3
                            [SellerId] =&gt; 29783
                            [Number] =&gt; &#039;2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 54
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 243
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Тольятти
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [145] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36072_2186001055_3
                            [SellerId] =&gt; 36072
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 17
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 243
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Астрахань
                            [RealTimeInProc] =&gt; 24
                            [SuccessfulOrdersProcent] =&gt; 76
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [146] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 19696_2405699218_3
                            [SellerId] =&gt; 19696
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный
                            [NumberOfAvailable] =&gt; 9
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 243
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [147] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 28222_1915108100_3
                            [SellerId] =&gt; 28222
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Вологда
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [148] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 32555_1915108100_3
                            [SellerId] =&gt; 32555
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Самара
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [149] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34011_1915108100_3
                            [SellerId] =&gt; 34011
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ижевск
                            [RealTimeInProc] =&gt; 0
                            [SuccessfulOrdersProcent] =&gt; 100
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [150] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 37191_1915108100_3
                            [SellerId] =&gt; 37191
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
                            [NumberOfAvailable] =&gt; 12
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ставрополь
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [151] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26485_2029841293_3
                            [SellerId] =&gt; 26485
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Уфа
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [152] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35331_2029841293_3
                            [SellerId] =&gt; 35331
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ижевск
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [153] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35415_2029841293_3
                            [SellerId] =&gt; 35415
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Самара
                            [RealTimeInProc] =&gt; 12
                            [SuccessfulOrdersProcent] =&gt; 88
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [154] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36111_2029841293_3
                            [SellerId] =&gt; 36111
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Оренбург
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [155] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35245_2262262897_3
                            [SellerId] =&gt; 35245
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Самара
                            [RealTimeInProc] =&gt; 0
                            [SuccessfulOrdersProcent] =&gt; 100
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [156] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 38123_2262262897_3
                            [SellerId] =&gt; 38123
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Уфа
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [157] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26895_2291945303_3
                            [SellerId] =&gt; 26895
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Уфа
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [158] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27021_2291945303_3
                            [SellerId] =&gt; 27021
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Самара
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [159] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 11566_2316594980_3
                            [SellerId] =&gt; 11566
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 30
                            [SuccessfulOrdersProcent] =&gt; 70
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [160] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36227_2370445782_3
                            [SellerId] =&gt; 36227
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ставрополь
                            [RealTimeInProc] =&gt; 35
                            [SuccessfulOrdersProcent] =&gt; 65
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [161] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31812_2405666169_3
                            [SellerId] =&gt; 31812
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Мурманск
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [162] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34192_2405680501_3
                            [SellerId] =&gt; 34192
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ижевск
                            [RealTimeInProc] =&gt; 26
                            [SuccessfulOrdersProcent] =&gt; 74
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [163] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34347_2149924019_3
                            [SellerId] =&gt; 34347
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 30
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Екатеринбург
                            [RealTimeInProc] =&gt; 3
                            [SuccessfulOrdersProcent] =&gt; 97
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [164] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34346_2153945469_3
                            [SellerId] =&gt; 34346
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 32
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Челябинск
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [165] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36249_2495177175_3
                            [SellerId] =&gt; 36249
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 100
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [166] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27686_2583970448_3
                            [SellerId] =&gt; 27686
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 8
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 244
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [167] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 9896_1152995487_3
                            [SellerId] =&gt; 9896
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный SCT SM 107/1 MERCEDES W201
                            [NumberOfAvailable] =&gt; 16
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 245
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Брянск
                            [RealTimeInProc] =&gt; 3
                            [SuccessfulOrdersProcent] =&gt; 97
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [168] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 18356_1510074501_3
                            [SellerId] =&gt; 18356
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный SCT SM 107/1 MERCEDES W201
                            [NumberOfAvailable] =&gt; 16
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 245
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Брянск
                            [RealTimeInProc] =&gt; 2
                            [SuccessfulOrdersProcent] =&gt; 98
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [169] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 37145_2500840458_3
                            [SellerId] =&gt; 37145
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный SCT SM 107/1
                            [NumberOfAvailable] =&gt; 193
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 245
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 30
                            [SuccessfulOrdersProcent] =&gt; 70
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [170] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33894_2155213355_3
                            [SellerId] =&gt; 33894
                            [Number] =&gt; &#039;IB774041
                            [ShotNumber] =&gt; ib774041
                            [CatalogName] =&gt; Iberis
                            [Name] =&gt; ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 245
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 4
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [171] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31931_1970283819_3
                            [SellerId] =&gt; 31931
                            [Number] =&gt; SM1071
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный MERCEDES W201/W124 -8/92/W126
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [172] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34964_1970283819_3
                            [SellerId] =&gt; 34964
                            [Number] =&gt; SM1071
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный MERCEDES W201/W124 -8/92/W126
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [173] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35417_2029841293_3
                            [SellerId] =&gt; 35417
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 2
                            [SuccessfulOrdersProcent] =&gt; 98
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [174] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34136_2136773932_3
                            [SellerId] =&gt; 34136
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 62
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 11
                            [DeliveryDate] =&gt; 2025-02-22T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 22
                            [SuccessfulOrdersProcent] =&gt; 78
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [175] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 37388_2262262897_3
                            [SellerId] =&gt; 37388
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 11
                            [DeliveryDate] =&gt; 2025-02-22T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Челябинск
                            [RealTimeInProc] =&gt; 2
                            [SuccessfulOrdersProcent] =&gt; 98
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [176] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34319_2291945303_3
                            [SellerId] =&gt; 34319
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Архангельск
                            [RealTimeInProc] =&gt; 3
                            [SuccessfulOrdersProcent] =&gt; 97
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [177] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34474_2291945303_3
                            [SellerId] =&gt; 34474
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [178] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 11792_2405675869_3
                            [SellerId] =&gt; 11792
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 11
                            [DeliveryDate] =&gt; 2025-02-22T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Челябинск
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [179] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 32042_2405689423_3
                            [SellerId] =&gt; 32042
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный  \ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 27
                            [SuccessfulOrdersProcent] =&gt; 73
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [180] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 37535_2537657873_3
                            [SellerId] =&gt; 37535
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Екатеринбург
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [181] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31001_2148934677_3
                            [SellerId] =&gt; 31001
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [182] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 7685_2193504134_3
                            [SellerId] =&gt; 7685
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный Jeep Cherokee III с 2001 г. до 2007 г. Chrysler Voyager 2.5-2.8
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 246
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Уфа
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [183] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 7917_1740249352_3
                            [SellerId] =&gt; 7917
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 29
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 247
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 12
                            [SuccessfulOrdersProcent] =&gt; 88
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [184] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34854_2211021864_3
                            [SellerId] =&gt; 34854
                            [Number] =&gt; &#039;IB774041
                            [ShotNumber] =&gt; ib774041
                            [CatalogName] =&gt; Iberis
                            [Name] =&gt; ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 247
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 17
                            [SuccessfulOrdersProcent] =&gt; 83
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 4
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [185] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31852_1958591877_3
                            [SellerId] =&gt; 31852
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 248
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Тверь
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [186] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36110_2029841293_3
                            [SellerId] =&gt; 36110
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 248
                            [NumberOfDaysSupply] =&gt; 11
                            [DeliveryDate] =&gt; 2025-02-22T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Тюмень
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [187] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26494_2148934677_3
                            [SellerId] =&gt; 26494
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 248
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [188] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26684_2148934677_3
                            [SellerId] =&gt; 26684
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 248
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [189] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30349_2315726360_3
                            [SellerId] =&gt; 30349
                            [Number] =&gt; SM1071
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 250
                            [NumberOfDaysSupply] =&gt; 14
                            [DeliveryDate] =&gt; 2025-02-25T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 14
                            [SuccessfulOrdersProcent] =&gt; 86
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [190] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36755_2029841293_3
                            [SellerId] =&gt; 36755
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 250
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Краснодар
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [191] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36099_2130225940_3
                            [SellerId] =&gt; 36099
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 250
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Омск
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [192] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 598_1165783899_3
                            [SellerId] =&gt; 598
                            [Number] =&gt; 9.2.25
                            [ShotNumber] =&gt; 9225
                            [CatalogName] =&gt; TSN
                            [Name] =&gt; Фильтр масляный AUDI 80/100/A4/A6/VW G3/PASSAT 1.6-4.2
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 251
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 0
                            [SuccessfulOrdersProcent] =&gt; 100
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [193] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 615_1165783899_3
                            [SellerId] =&gt; 615
                            [Number] =&gt; 9.2.25
                            [ShotNumber] =&gt; 9225
                            [CatalogName] =&gt; TSN
                            [Name] =&gt; Фильтр масляный AUDI 80/100/A4/A6/VW G3/PASSAT 1.6-4.2
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 251
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [194] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34854_2211210824_3
                            [SellerId] =&gt; 34854
                            [Number] =&gt; &#039;2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 251
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 17
                            [SuccessfulOrdersProcent] =&gt; 83
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [195] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30507_2310299670_3
                            [SellerId] =&gt; 30507
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; 20-50047-SX_фильтр масляный Audi 80100A6A4,VW GolfVentaPassat 1.0-2.3 80
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 251
                            [NumberOfDaysSupply] =&gt; 10
                            [DeliveryDate] =&gt; 2025-02-21T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 12
                            [SuccessfulOrdersProcent] =&gt; 88
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [196] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 29841_1807433149_3
                            [SellerId] =&gt; 29841
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный [1682366] Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 100
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 251
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [197] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 29901_2065788087_3
                            [SellerId] =&gt; 29901
                            [Number] =&gt; CS 0029
                            [ShotNumber] =&gt; cs0029
                            [CatalogName] =&gt; Sampiyon
                            [Name] =&gt; Фильтр масляный CS0029 Sampiyon
                            [NumberOfAvailable] =&gt; 10
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 251
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Набережные Челны
                            [RealTimeInProc] =&gt; 22
                            [SuccessfulOrdersProcent] =&gt; 78
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [198] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35847_1970283819_3
                            [SellerId] =&gt; 35847
                            [Number] =&gt; SM1071
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный MERCEDES W201/W124 -8/92/W126
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 252
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Воронеж
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [199] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26312_1563000385_3
                            [SellerId] =&gt; 26312
                            [Number] =&gt; 9.2.25
                            [ShotNumber] =&gt; 9225
                            [CatalogName] =&gt; TSN
                            [Name] =&gt; Фильтр масляный VW/AUDI 1.6-3.0;  &#039;86-&#039;12 FORD BMW, шт
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 252
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Краснодар
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [200] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30348_2308643152_3
                            [SellerId] =&gt; 30348
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; 20-50047-SX_фильтр масляный Audi 80100A6A4,VW GolfVentaPassat 1.0-2.3 80
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 252
                            [NumberOfDaysSupply] =&gt; 10
                            [DeliveryDate] =&gt; 2025-02-21T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [201] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33121_2130225940_3
                            [SellerId] =&gt; 33121
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 252
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Новосибирск
                            [RealTimeInProc] =&gt; 19
                            [SuccessfulOrdersProcent] =&gt; 81
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [202] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33766_2380221187_3
                            [SellerId] =&gt; 33766
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 252
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Пенза
                            [RealTimeInProc] =&gt; 37
                            [SuccessfulOrdersProcent] =&gt; 63
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [203] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31001_2544284599_3
                            [SellerId] =&gt; 31001
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 18
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 253
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [204] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36248_2372544717_3
                            [SellerId] =&gt; 36248
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 253
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Астрахань
                            [RealTimeInProc] =&gt; -1
                            [SuccessfulOrdersProcent] =&gt; 101
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [205] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26868_2148934677_3
                            [SellerId] =&gt; 26868
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 253
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Нижний Новгород
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [206] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36034_2148934677_3
                            [SellerId] =&gt; 36034
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 253
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ярославль
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [207] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33258_2047316415_3
                            [SellerId] =&gt; 33258
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 254
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [208] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36073_2130225940_3
                            [SellerId] =&gt; 36073
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 254
                            [NumberOfDaysSupply] =&gt; 11
                            [DeliveryDate] =&gt; 2025-02-22T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Красноярск
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [209] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27605_2405682529_3
                            [SellerId] =&gt; 27605
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121  2050244SX
                            [NumberOfAvailable] =&gt; 6
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 254
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Великий Новгород
                            [RealTimeInProc] =&gt; 17
                            [SuccessfulOrdersProcent] =&gt; 83
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [210] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 29988_2032106988_3
                            [SellerId] =&gt; 29988
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; SCT- SM (107/1)  ф.масл. для дизелей (Мерседес/Опель 2,5TDi)
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [211] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26494_2544284599_3
                            [SellerId] =&gt; 26494
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 18
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [212] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26684_2544284599_3
                            [SellerId] =&gt; 26684
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 18
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [213] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 9770_1874378479_3
                            [SellerId] =&gt; 9770
                            [Number] =&gt; 9.2.25
                            [ShotNumber] =&gt; 9225
                            [CatalogName] =&gt; TSN
                            [Name] =&gt; Фильтр масляный Skoda Fabia 2.0, Octavia 1.6/1.8/2.0, VW Golf 1.6/1.8/2.0, Passat 1.6/1.8/2.0
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Уфа
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [214] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 9997_1787338587_3
                            [SellerId] =&gt; 9997
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; 20-50047-SX_фильтр масляный ! \ Audi 80/100/A6/A4,
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 22
                            [SuccessfulOrdersProcent] =&gt; 78
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [215] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36069_2029841293_3
                            [SellerId] =&gt; 36069
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Астрахань
                            [RealTimeInProc] =&gt; 14
                            [SuccessfulOrdersProcent] =&gt; 86
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [216] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36098_2029841293_3
                            [SellerId] =&gt; 36098
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 14
                            [DeliveryDate] =&gt; 2025-02-25T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Омск
                            [RealTimeInProc] =&gt; 21
                            [SuccessfulOrdersProcent] =&gt; 79
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [217] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 10795_2119375288_3
                            [SellerId] =&gt; 10795
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; 20-50047-SX_фильтр масляный ! \ Audi 80/100/A6/A4,
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 25
                            [SuccessfulOrdersProcent] =&gt; 75
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [218] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 38187_2291945303_3
                            [SellerId] =&gt; 38187
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 14
                            [DeliveryDate] =&gt; 2025-02-25T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Омск
                            [RealTimeInProc] =&gt; -1
                            [SuccessfulOrdersProcent] =&gt; 101
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [219] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30347_2309083622_3
                            [SellerId] =&gt; 30347
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; 20-50047-SX_фильтр масляный Audi 80100A6A4,VW GolfVentaPassat 1.0-2.3 80
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 10
                            [DeliveryDate] =&gt; 2025-02-21T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 22
                            [SuccessfulOrdersProcent] =&gt; 78
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [220] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35984_2337945800_3
                            [SellerId] =&gt; 35984
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 100
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Новосибирск
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [221] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26971_2148934677_3
                            [SellerId] =&gt; 26971
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Воронеж
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [222] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27027_2148934677_3
                            [SellerId] =&gt; 27027
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Тольятти
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [223] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 37244_2148934677_3
                            [SellerId] =&gt; 37244
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 255
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Смоленск
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [224] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33894_2122220955_3
                            [SellerId] =&gt; 33894
                            [Number] =&gt; &#039;2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [225] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 9997_1784880096_3
                            [SellerId] =&gt; 9997
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 49
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 22
                            [SuccessfulOrdersProcent] =&gt; 78
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [226] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 32956_2026507833_3
                            [SellerId] =&gt; 32956
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 49
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 23
                            [SuccessfulOrdersProcent] =&gt; 77
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [227] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 936_2057605482_3
                            [SellerId] =&gt; 936
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 19
                            [SuccessfulOrdersProcent] =&gt; 81
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [228] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 583_2057605482_3
                            [SellerId] =&gt; 583
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [229] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25110_2081920613_3
                            [SellerId] =&gt; 25110
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 8
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 2
                            [SuccessfulOrdersProcent] =&gt; 98
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [230] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25323_2081920613_3
                            [SellerId] =&gt; 25323
                            [Number] =&gt; 20-50244-SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 8
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 3
                            [SuccessfulOrdersProcent] =&gt; 97
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [231] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 24967_2189873634_3
                            [SellerId] =&gt; 24967
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [232] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 1212_2190873147_3
                            [SellerId] =&gt; 1212
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121
                            [NumberOfAvailable] =&gt; 4
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [233] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 36197_2361410986_3
                            [SellerId] =&gt; 36197
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [234] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 13589_2405666173_3
                            [SellerId] =&gt; 13589
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121  2050244SX
                            [NumberOfAvailable] =&gt; 6
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [235] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 8984_2405724253_3
                            [SellerId] =&gt; 8984
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный\ Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121  2050244SX
                            [NumberOfAvailable] =&gt; 6
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [236] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26578_2407478203_3
                            [SellerId] =&gt; 26578
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [237] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33255_2505294660_3
                            [SellerId] =&gt; 33255
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масл.FORD FIESTA/FOCUS/C-MAX 1.4I-1.6 16V, MAZDA 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 8
                            [DeliveryDate] =&gt; 2025-02-19T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 11
                            [SuccessfulOrdersProcent] =&gt; 89
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [238] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 28150_2514706729_3
                            [SellerId] =&gt; 28150
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масл.FORD FIESTA/FOCUS/C-MAX 1.4I-1.6 16V, MAZDA 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 9
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [239] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 32772_2514769983_3
                            [SellerId] =&gt; 32772
                            [Number] =&gt; 2050244SX
                            [ShotNumber] =&gt; 2050244sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масл.FORD FIESTA/FOCUS/C-MAX 1.4I-1.6 16V, MAZDA 2/121 1.25/1.4 96&gt;
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 256
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 5
                            [SuccessfulOrdersProcent] =&gt; 95
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 5
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [240] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 936_1727298463_3
                            [SellerId] =&gt; 936
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 10
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 19
                            [SuccessfulOrdersProcent] =&gt; 81
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [241] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 583_1727298463_3
                            [SellerId] =&gt; 583
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 10
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [242] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 537_1753541766_3
                            [SellerId] =&gt; 537
                            [Number] =&gt; SM107/1
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 22
                            [SuccessfulOrdersProcent] =&gt; 78
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [243] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31875_1970283819_3
                            [SellerId] =&gt; 31875
                            [Number] =&gt; SM1071
                            [ShotNumber] =&gt; sm1071
                            [CatalogName] =&gt; Sct
                            [Name] =&gt; Фильтр масляный MERCEDES W201/W124 -8/92/W126
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ростов-на-Дону
                            [RealTimeInProc] =&gt; 8
                            [SuccessfulOrdersProcent] =&gt; 92
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 8
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [244] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35496_2029841293_3
                            [SellerId] =&gt; 35496
                            [Number] =&gt; 20-50047-SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 14
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 15
                            [DeliveryDate] =&gt; 2025-02-26T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Новосибирск
                            [RealTimeInProc] =&gt; 13
                            [SuccessfulOrdersProcent] =&gt; 87
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [245] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34277_2307807510_3
                            [SellerId] =&gt; 34277
                            [Number] =&gt; 2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный ! \\ Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Минск
                            [RealTimeInProc] =&gt; 74
                            [SuccessfulOrdersProcent] =&gt; 26
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [246] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34845_2348081136_3
                            [SellerId] =&gt; 34845
                            [Number] =&gt; &#039;2050047SX
                            [ShotNumber] =&gt; 2050047sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; МАСЛЯНЫЙ ФИЛЬТР
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Тольятти
                            [RealTimeInProc] =&gt; 15
                            [SuccessfulOrdersProcent] =&gt; 85
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [247] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 2294_1664354684_3
                            [SellerId] =&gt; 2294
                            [Number] =&gt; 20-50247-SX
                            [ShotNumber] =&gt; 2050247sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Alfa Romeo 155/164 2.5TD 93-98, Jeep Cherokee/Voyager 2.5TD 88&gt;
                            [NumberOfAvailable] =&gt; 5
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Санкт-Петербург
                            [RealTimeInProc] =&gt; 6
                            [SuccessfulOrdersProcent] =&gt; 94
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 2
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [248] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 33949_2114576560_3
                            [SellerId] =&gt; 33949
                            [Number] =&gt; 20-50247-SX
                            [ShotNumber] =&gt; 2050247sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\ Alfa Romeo 155/164 2.5TD 93-98, Jeep Cherokee/Voyager 2.5TD 88&gt;
                            [NumberOfAvailable] =&gt; 7
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 53
                            [SuccessfulOrdersProcent] =&gt; 47
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 2
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [249] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34277_2307807736_3
                            [SellerId] =&gt; 34277
                            [Number] =&gt; 2050595SX
                            [ShotNumber] =&gt; 2050595sx
                            [CatalogName] =&gt; Stellox
                            [Name] =&gt; фильтр масляный!\\Land Rover Discovery 2.5TDi 99&gt;
                            [NumberOfAvailable] =&gt; 20
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Минск
                            [RealTimeInProc] =&gt; 74
                            [SuccessfulOrdersProcent] =&gt; 26
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [250] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 700_2148389472_3
                            [SellerId] =&gt; 700
                            [Number] =&gt; AMDFL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [251] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26895_2148934677_3
                            [SellerId] =&gt; 26895
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Уфа
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [252] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 27021_2148934677_3
                            [SellerId] =&gt; 27021
                            [Number] =&gt; AMD.FL424
                            [ShotNumber] =&gt; amdfl424
                            [CatalogName] =&gt; AMD
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 257
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Самара
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 0
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 3
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [253] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31898_2010304503_2
                            [SellerId] =&gt; 31898
                            [Number] =&gt; HMF020
                            [ShotNumber] =&gt; hmf020
                            [CatalogName] =&gt; Hebel Kraft
                            [Name] =&gt; 
                            [NumberOfAvailable] =&gt; 1597
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 340
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Склад Москва
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 5
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [254] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 35492_2293461691_2
                            [SellerId] =&gt; 35492
                            [Number] =&gt; HMF020
                            [ShotNumber] =&gt; hmf020
                            [CatalogName] =&gt; Hebel Kraft
                            [Name] =&gt; Фильтр масляный Vag
                            [NumberOfAvailable] =&gt; 17
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 346
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Склад Санкт-Петербург
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 5
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [255] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25379_2476117705_3
                            [SellerId] =&gt; 25379
                            [Number] =&gt; HMF020
                            [ShotNumber] =&gt; hmf020
                            [CatalogName] =&gt; Hebel Kraft
                            [Name] =&gt; Фильтр масляный винтовой компрессор FIAC New Silver-7.5
                            [NumberOfAvailable] =&gt; 2
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 348
                            [NumberOfDaysSupply] =&gt; 5
                            [DeliveryDate] =&gt; 2025-02-16T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Ставрополь
                            [RealTimeInProc] =&gt; 7
                            [SuccessfulOrdersProcent] =&gt; 93
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 5
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [256] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34155_2176121367_3
                            [SellerId] =&gt; 34155
                            [Number] =&gt; HMF020
                            [ShotNumber] =&gt; hmf020
                            [CatalogName] =&gt; Hebel Kraft
                            [Name] =&gt; 
                            [NumberOfAvailable] =&gt; 18
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 352
                            [NumberOfDaysSupply] =&gt; 2
                            [DeliveryDate] =&gt; 2025-02-13T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Склад Ярославль
                            [RealTimeInProc] =&gt; 0
                            [SuccessfulOrdersProcent] =&gt; 100
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 5
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [257] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31898_2139255618_2
                            [SellerId] =&gt; 31898
                            [Number] =&gt; og216hq
                            [ShotNumber] =&gt; og216hq
                            [CatalogName] =&gt; Goodwill
                            [Name] =&gt; GoodWill Фильтр масляный двигателя
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 365
                            [NumberOfDaysSupply] =&gt; 1
                            [DeliveryDate] =&gt; 2025-02-12T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Склад Москва
                            [RealTimeInProc] =&gt; 1
                            [SuccessfulOrdersProcent] =&gt; 99
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; Дилер
                            [StoreType] =&gt; 2
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [258] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 30620_2267098030_3
                            [SellerId] =&gt; 30620
                            [Number] =&gt; HMF020
                            [ShotNumber] =&gt; hmf020
                            [CatalogName] =&gt; Hebel Kraft
                            [Name] =&gt; Фильтр масляный винтовой компрессор FIAC New Silver-7.5
                            [NumberOfAvailable] =&gt; 3
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 642
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Киров
                            [RealTimeInProc] =&gt; 4
                            [SuccessfulOrdersProcent] =&gt; 96
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 5
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [259] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 34843_2202045941_3
                            [SellerId] =&gt; 34843
                            [Number] =&gt; HMF020
                            [ShotNumber] =&gt; hmf020
                            [CatalogName] =&gt; Hebel Kraft
                            [Name] =&gt; Фильтр масляный винтовой компрессор FIAC New Silver-7.5
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 900
                            [NumberOfDaysSupply] =&gt; 7
                            [DeliveryDate] =&gt; 2025-02-18T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 27
                            [SuccessfulOrdersProcent] =&gt; 73
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 
                            [SalesRating] =&gt; 10
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 5
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [260] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 25389_2347831989_1
                            [SellerId] =&gt; 25389
                            [Number] =&gt; OC247
                            [ShotNumber] =&gt; oc247
                            [CatalogName] =&gt; Knecht/Mahle
                            [Name] =&gt; Фильтр масляный Opel Frontera/Chrysler/Alfa 1,8-2,8D
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 1491
                            [NumberOfDaysSupply] =&gt; 3
                            [DeliveryDate] =&gt; 2025-02-14T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 10
                            [SuccessfulOrdersProcent] =&gt; 90
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 1
                            [SalesRating] =&gt; 2
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 1
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 1
                        )

                    [261] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 26202_2347831989_1
                            [SellerId] =&gt; 26202
                            [Number] =&gt; OC247
                            [ShotNumber] =&gt; oc247
                            [CatalogName] =&gt; Knecht/Mahle
                            [Name] =&gt; Фильтр масляный Opel Frontera/Chrysler/Alfa 1,8-2,8D
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 1532
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Липецк
                            [RealTimeInProc] =&gt; 9
                            [SuccessfulOrdersProcent] =&gt; 91
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 1
                            [SalesRating] =&gt; 2
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 1
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [262] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 10795_2347800249_1
                            [SellerId] =&gt; 10795
                            [Number] =&gt; OC247
                            [ShotNumber] =&gt; oc247
                            [CatalogName] =&gt; Knecht/Mahle
                            [Name] =&gt; Фильтр масляный
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 1582
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 25
                            [SuccessfulOrdersProcent] =&gt; 75
                            [TypeRefusal] =&gt; 3
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 1
                            [SalesRating] =&gt; 2
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 1
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                    [263] =&gt; stdClass Object
                        (
                            [DetailUid] =&gt; 31290_2347970192_1
                            [SellerId] =&gt; 31290
                            [Number] =&gt; OC247
                            [ShotNumber] =&gt; oc247
                            [CatalogName] =&gt; Knecht/Mahle
                            [Name] =&gt; Фильтр масляный Opel Frontera/Chrysler/Alfa 1,8-2,8D
                            [NumberOfAvailable] =&gt; 1
                            [MinNumberOfSales] =&gt; 1
                            [SalePrice] =&gt; 1585
                            [NumberOfDaysSupply] =&gt; 4
                            [DeliveryDate] =&gt; 2025-02-15T00:00:00
                            [IsDimension] =&gt; 
                            [Region] =&gt; Москва
                            [RealTimeInProc] =&gt; 20
                            [SuccessfulOrdersProcent] =&gt; 80
                            [TypeRefusal] =&gt; 1
                            [IsExpress] =&gt; 
                            [IsSearchNum] =&gt; 1
                            [SalesRating] =&gt; 2
                            [NameStatus] =&gt; 
                            [StoreType] =&gt; 1
                            [IsToday] =&gt; 
                            [CurrencyName] =&gt; RUB
                            [IsReliableSupplier] =&gt; 
                        )

                )

        )

)
</pre></div></div></div><div class="col-lg-12"><div class="hpanel panel-collapse"><div class="panel-heading hbuilt" style="background-color:#4957b2;color:#FFF;">Результирующий объект обработчика (autopiter/get_supplies.php): "Список остатков" <div class="panel-tools"><a class="showhide"><i class="fa fa-chevron-down" style="color:#FFF;"></i></a></div></div><div class="panel-body" style="display:none;"><p>Вывод результата:</p><pre>Array
(
    [0] => DocpartProduct Object
        (
            [manufacturer] => PROFIT
            [article] => 15410179
            [article_show] => 1541-0179
            [name] => Фильтр масляный_HYUNDAI TUCSON 04-, SANTA FE 06-, KIA CERATO 04-, MAGENTIS 06-, SPORTAGE 06- (CRDI)
            [exist] => 66
            [price] => 136.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 136.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"23695_1795756525_3","SalePrice":"136"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [1] => DocpartProduct Object
        (
            [manufacturer] => SAMPIYON
            [article] => CS0029
            [article_show] => CS 0029
            [name] => Фильтр масляный CS0029 Sampiyon
            [exist] => 20
            [price] => 194.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 194.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"37325_2519797316_3","SalePrice":"194"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [2] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => 
            [exist] => 3
            [price] => 208.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 208.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35492_2516186652_2","SalePrice":"208"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [3] => DocpartProduct Object
        (
            [manufacturer] => PROFIT
            [article] => 15410179
            [article_show] => 15410179
            [name] => ФИЛЬТР МАСЛЯНЫЙ_HYUNDAI TUCSON 04-, SANTA FE 06-, KIA CERATO 04-, MAGE
            [exist] => 66
            [price] => 209.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 209.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"6737_1776932358_3","SalePrice":"209"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [4] => DocpartProduct Object
        (
            [manufacturer] => SAMPIYON
            [article] => CS0029
            [article_show] => CS0029
            [name] => Фильтр масляный CS0029 Sampiyon
            [exist] => 20
            [price] => 209.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 209.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30774_2235890887_3","SalePrice":"209"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [5] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 210.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 80
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 210.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36359_2369361572_3","SalePrice":"210"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [6] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 210.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 210.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"28124_2409335409_3","SalePrice":"210"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [7] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 150
            [price] => 211.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 211.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"2555_2094435898_3","SalePrice":"211"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [8] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 212.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 212.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36220_2369361572_3","SalePrice":"212"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [9] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 212.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 212.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"9351_2409335409_3","SalePrice":"212"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [10] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050384SX
            [article_show] => 20-50384-SX
            [name] => фильтр масляный! Hyundai Elantra/Santa Fe, Kia Carens 2.0CRDi 16V
            [exist] => 20
            [price] => 214.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 26
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 214.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34277_2146553906_3","SalePrice":"214"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [11] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 40
            [price] => 215.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 215.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"2294_1787400332_3","SalePrice":"215"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [12] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 84
            [price] => 215.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 47
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 215.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33949_2117766100_3","SalePrice":"215"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [13] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050384SX
            [article_show] => 2050384SX
            [name] => фильтр масляный! Hyundai Elantra/Santa Fe, Kia Carens 2.0CRDi 16V
            [exist] => 20
            [price] => 215.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 86
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 215.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"32088_1954500889_3","SalePrice":"215"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [14] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => SCT SM 107/1 Масляный фильтр SM107/1
            [exist] => 176
            [price] => 216.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 100
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 216.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33241_2045686081_3","SalePrice":"216"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [15] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 216.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 86
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 216.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36363_2369361572_3","SalePrice":"216"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [16] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 216.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 80
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 216.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27887_2409335409_3","SalePrice":"216"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [17] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 20
            [price] => 216.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 26
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 216.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34277_2329217887_3","SalePrice":"216"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [18] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050384SX
            [article_show] => 2050384SX
            [name] => фильтр масляный! Hyundai Elantra/Santa Fe, Kia Carens 2.0CRDi 16V
            [exist] => 20
            [price] => 216.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 216.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34353_2154833193_3","SalePrice":"216"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [19] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 20
            [price] => 217.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 86
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 217.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"32088_1954500802_3","SalePrice":"217"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [20] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный SCT SM 107/1
            [exist] => 193
            [price] => 219.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 219.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"1291_1588732874_3","SalePrice":"219"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [21] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный SCT SM 107/1
            [exist] => 193
            [price] => 219.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 219.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"1466_1600465847_3","SalePrice":"219"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [22] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 29
            [price] => 219.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 219.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34202_2148153712_3","SalePrice":"219"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [23] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 28
            [price] => 220.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 220.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36053_2343125575_3","SalePrice":"220"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [24] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 20
            [price] => 221.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 221.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34353_2157681131_3","SalePrice":"221"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [25] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 54
            [price] => 222.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 222.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34368_2151835077_3","SalePrice":"222"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [26] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 223.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 223.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25913_2029183395_3","SalePrice":"223"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [27] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => SCT SM 107/1 Масляный фильтр SM107/1
            [exist] => 1997
            [price] => 224.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 98
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 224.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"11389_1282797570_3","SalePrice":"224"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [28] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => SCT SM 107/1 Масляный фильтр SM107/1
            [exist] => 9
            [price] => 224.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 97
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 224.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"32244_1968415621_3","SalePrice":"224"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [29] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 39
            [price] => 224.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 97
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 224.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34347_2149961740_3","SalePrice":"224"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [30] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 61
            [price] => 224.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 224.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34346_2150491773_3","SalePrice":"224"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [31] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 27
            [price] => 224.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 224.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36249_2372829712_3","SalePrice":"224"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [32] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 224.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 224.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30897_2479767567_3","SalePrice":"224"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [33] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMDFL424
            [name] => Фильтр масляный 05003558AB/AMD.FL424 AMD
            [exist] => 116
            [price] => 225.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 71
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 225.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27535_2398679772_3","SalePrice":"225"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [34] => DocpartProduct Object
        (
            [manufacturer] => TSN
            [article] => 9225
            [article_show] => 9225
            [name] => Фильтр масляный
            [exist] => 4
            [price] => 226.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 226.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31898_2010280827_2","SalePrice":"226"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [35] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 227.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 227.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27777_1915108100_3","SalePrice":"227"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [36] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMDFL424
            [name] => Фильтр масляный 05003558AB/AMD.FL424 AMD
            [exist] => 150
            [price] => 227.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 76
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 227.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"24344_2094464018_3","SalePrice":"227"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [37] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 4
            [price] => 228.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 228.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33866_2129265567_3","SalePrice":"228"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [38] => DocpartProduct Object
        (
            [manufacturer] => TSN
            [article] => 9225
            [article_show] => 9225
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 229.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 229.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35492_2294018319_2","SalePrice":"229"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [39] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 229.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 80
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 229.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36359_2369361587_3","SalePrice":"229"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [40] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 229.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 229.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"28124_2409335703_3","SalePrice":"229"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [41] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Ф-р масл SCT SM 107/1 (GB 113)   / MERCEDES W201/W124 -8/92/W126  /
            [exist] => 50
            [price] => 230.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 230.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"23883_1368156378_3","SalePrice":"230"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [42] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 230.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 230.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33079_2050815739_3","SalePrice":"230"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [43] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 2
            [price] => 230.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 63
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 230.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33766_2380221160_3","SalePrice":"230"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [44] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 8
            [price] => 230.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 230.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25913_2083117372_3","SalePrice":"230"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [45] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050384SX
            [article_show] => 2050384SX
            [name] => RRR20-50384-SX_фильтр масляный
            [exist] => 40
            [price] => 230.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 230.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36989_2558736254_3","SalePrice":"230"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [46] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 1
            [price] => 231.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 82
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 231.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"29979_2369869665_3","SalePrice":"231"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [47] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 231.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 231.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36220_2369361587_3","SalePrice":"231"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [48] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 231.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 231.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"9351_2409335703_3","SalePrice":"231"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [49] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 5
            [price] => 232.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 101
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 232.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36248_2372544580_3","SalePrice":"232"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [50] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96
            [exist] => 20
            [price] => 232.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 232.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34484_2328845515_3","SalePrice":"232"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [51] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050384SX
            [article_show] => 2050384SX
            [name] => фильтр масляный! Hyundai Elantra/Santa Fe, Kia Carens 2.0CRDi 16V
            [exist] => 20
            [price] => 232.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 232.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34484_2169385103_3","SalePrice":"232"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [52] => DocpartProduct Object
        (
            [manufacturer] => SAMPIYON
            [article] => CS0029
            [article_show] => &#039;CS0029
            [name] => Фильтр масляный CS0029 Sampiyon
            [exist] => 10
            [price] => 232.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 232.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33730_2382133198_3","SalePrice":"232"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [53] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMDFL424
            [name] => Фильтр масляный 05003558AB/AMD.FL424 AMD
            [exist] => 150
            [price] => 232.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 77
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 232.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"4394_2094493143_3","SalePrice":"232"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [54] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 233.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 233.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31001_2291945303_3","SalePrice":"233"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [55] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 17
            [price] => 233.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 233.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36228_2370570652_3","SalePrice":"233"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [56] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 1
            [price] => 233.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 83
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 233.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27605_2405682525_3","SalePrice":"233"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [57] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 234.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 234.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"29937_1915264932_3","SalePrice":"234"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [58] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 22
            [price] => 234.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 234.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35984_2337945535_3","SalePrice":"234"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [59] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 100
            [price] => 234.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 47
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 234.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33949_2114576559_3","SalePrice":"234"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [60] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => SM107/1 Фильтр масляный SCT MERCEDES?W201/W124 -8/92/W126; (40)
            [exist] => 2
            [price] => 235.00
            [time_to_exe] => 11
            [time_to_exe_guaranteed] => 11
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"23965_1899324102_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [61] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"12891_1915108100_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [62] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"1860_1915108100_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [63] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 9
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 68
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30122_1915246462_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [64] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 98
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25110_2029841293_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [65] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 97
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25323_2029841293_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [66] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 17
            [price] => 235.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 80
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35511_2186001055_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [67] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8
            [exist] => 2
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"24967_2189873571_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [68] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8
            [exist] => 3
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"1212_2190873112_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [69] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 78
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"537_2277591029_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [70] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26494_2291945303_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [71] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26684_2291945303_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [72] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36197_2361410971_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [73] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36367_2382961478_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [74] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"13589_2405666169_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [75] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"8984_2405724249_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [76] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26578_2407478186_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [77] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33255_2505293254_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [78] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"28150_2514706724_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [79] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"32771_2514814445_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [80] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33866_2130511220_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [81] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 86
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36363_2369361587_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [82] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 235.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 80
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27887_2409335703_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [83] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => RRR20-50244-SX_фильтр масляный
            [exist] => 40
            [price] => 235.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36989_2528179255_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [84] => DocpartProduct Object
        (
            [manufacturer] => IBERIS
            [article] => IB774041
            [article_show] => IB774041
            [name] => ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
            [exist] => 621
            [price] => 235.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"28124_1246159611_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [85] => DocpartProduct Object
        (
            [manufacturer] => IBERIS
            [article] => IB774041
            [article_show] => IB774041
            [name] => ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
            [exist] => 193
            [price] => 235.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 80
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 235.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36359_2369375570_3","SalePrice":"235"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [86] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 237.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 76
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 237.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"23190_2244199765_3","SalePrice":"237"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [87] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 1
            [price] => 237.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 237.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31918_2405686391_3","SalePrice":"237"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [88] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 237.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 237.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33079_2485953563_3","SalePrice":"237"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [89] => DocpartProduct Object
        (
            [manufacturer] => IBERIS
            [article] => IB774041
            [article_show] => IB774041
            [name] => ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
            [exist] => 621
            [price] => 237.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 237.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"9351_1246159611_3","SalePrice":"237"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [90] => DocpartProduct Object
        (
            [manufacturer] => IBERIS
            [article] => IB774041
            [article_show] => IB774041
            [name] => ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
            [exist] => 193
            [price] => 237.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 237.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36220_2369375570_3","SalePrice":"237"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [91] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 25
            [price] => 238.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 238.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34202_2148153960_3","SalePrice":"238"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [92] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 17
            [price] => 239.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 239.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33078_2186001055_3","SalePrice":"239"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [93] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 240.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"15916_1915108100_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [94] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 80
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"15951_1915108100_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [95] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"16442_1915108100_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [96] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 240.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 100
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27809_1915108100_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [97] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 240.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30345_1915108100_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [98] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"18997_2029841293_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [99] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35479_2029841293_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [100] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8
            [exist] => 2
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 57
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33077_2189860386_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [101] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26868_2291945303_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [102] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36034_2291945303_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [103] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 56
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36358_2361410971_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [104] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный
            [exist] => 1
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 65
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"13041_2405668925_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [105] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 1
            [price] => 240.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 78
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27521_2405684474_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [106] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 1
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 66
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"32174_2405724249_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [107] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 240.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 100
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33231_2407478186_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [108] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 240.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"992_2409354341_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [109] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 240.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 76
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36665_2434122873_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [110] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 8
            [price] => 240.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 240.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36053_2343125623_3","SalePrice":"240"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [111] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM1071
            [name] => SCT SM 107/1 Масляный фильтр SM107/1
            [exist] => 9
            [price] => 241.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 241.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30461_1984773746_3","SalePrice":"241"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [112] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 241.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 241.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36367_2382961481_3","SalePrice":"241"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [113] => DocpartProduct Object
        (
            [manufacturer] => IBERIS
            [article] => IB774041
            [article_show] => IB774041
            [name] => ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
            [exist] => 621
            [price] => 241.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 80
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 241.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27887_1246159611_3","SalePrice":"241"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [114] => DocpartProduct Object
        (
            [manufacturer] => IBERIS
            [article] => IB774041
            [article_show] => IB774041
            [name] => ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
            [exist] => 193
            [price] => 241.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 86
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 241.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36363_2369375570_3","SalePrice":"241"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [115] => DocpartProduct Object
        (
            [manufacturer] => TSN
            [article] => 9225
            [article_show] => 9.2.25
            [name] => Фильтр масляный AUDI 80/100/A4/A6/VW G3/PASSAT 1.6-4.2
            [exist] => 20
            [price] => 242.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 100
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"11040_1165783899_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [116] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"15929_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [117] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"15945_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [118] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 100
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25834_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [119] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25966_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [120] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27810_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [121] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27856_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [122] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"28224_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [123] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 98
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30341_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [124] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30342_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [125] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30344_1915108100_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [126] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33080_2029841293_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [127] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35330_2029841293_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [128] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35416_2029841293_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [129] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35470_2029841293_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [130] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36070_2029841293_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [131] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33086_2123833562_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [132] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26971_2291945303_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [133] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27027_2291945303_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [134] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"37244_2291945303_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [135] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный
            [exist] => 1
            [price] => 242.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 86
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"15436_2405663962_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [136] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный
            [exist] => 1
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 79
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"16498_2405663962_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [137] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный
            [exist] => 1
            [price] => 242.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 83
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"16502_2405663962_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [138] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный
            [exist] => 1
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"38217_2405663962_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [139] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 242.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27104_2409354341_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [140] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35799_2409354341_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [141] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 84
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35918_2409354341_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [142] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
            [exist] => 2
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"37534_2537722925_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [143] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 10
            [price] => 242.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 242.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34368_2151835607_3","SalePrice":"242"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [144] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => &#039;2050047SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 54
            [price] => 243.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 243.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"29783_1799769809_3","SalePrice":"243"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [145] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 17
            [price] => 243.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 76
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 243.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36072_2186001055_3","SalePrice":"243"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [146] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный
            [exist] => 9
            [price] => 243.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 243.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"19696_2405699218_3","SalePrice":"243"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [147] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 244.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"28222_1915108100_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [148] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"32555_1915108100_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [149] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 244.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 100
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34011_1915108100_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [150] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 STELLOX 20-50047-SX
            [exist] => 12
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"37191_1915108100_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [151] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26485_2029841293_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [152] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35331_2029841293_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [153] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 88
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35415_2029841293_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [154] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 244.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36111_2029841293_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [155] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 2
            [price] => 244.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 100
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35245_2262262897_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [156] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 2
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"38123_2262262897_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [157] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26895_2291945303_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [158] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 244.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27021_2291945303_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [159] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 70
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"11566_2316594980_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [160] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 65
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36227_2370445782_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [161] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 1
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31812_2405666169_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [162] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный
            [exist] => 1
            [price] => 244.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 74
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34192_2405680501_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [163] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 30
            [price] => 244.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 97
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34347_2149924019_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [164] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 32
            [price] => 244.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34346_2153945469_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [165] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 100
            [price] => 244.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36249_2495177175_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [166] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => Фильтр масляный
            [exist] => 8
            [price] => 244.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 244.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27686_2583970448_3","SalePrice":"244"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [167] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный SCT SM 107/1 MERCEDES W201
            [exist] => 16
            [price] => 245.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 97
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 245.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"9896_1152995487_3","SalePrice":"245"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [168] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный SCT SM 107/1 MERCEDES W201
            [exist] => 16
            [price] => 245.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 98
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 245.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"18356_1510074501_3","SalePrice":"245"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [169] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный SCT SM 107/1
            [exist] => 193
            [price] => 245.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 70
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 245.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"37145_2500840458_3","SalePrice":"245"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [170] => DocpartProduct Object
        (
            [manufacturer] => IBERIS
            [article] => IB774041
            [article_show] => &#039;IB774041
            [name] => ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
            [exist] => 4
            [price] => 245.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 245.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33894_2155213355_3","SalePrice":"245"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [171] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM1071
            [name] => Фильтр масляный MERCEDES W201/W124 -8/92/W126
            [exist] => 5
            [price] => 246.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31931_1970283819_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [172] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM1071
            [name] => Фильтр масляный MERCEDES W201/W124 -8/92/W126
            [exist] => 5
            [price] => 246.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34964_1970283819_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [173] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 246.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 98
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35417_2029841293_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [174] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 62
            [price] => 246.00
            [time_to_exe] => 11
            [time_to_exe_guaranteed] => 11
            [storage] => 
            [min_order] => 1
            [probability] => 78
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34136_2136773932_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [175] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 2
            [price] => 246.00
            [time_to_exe] => 11
            [time_to_exe_guaranteed] => 11
            [storage] => 
            [min_order] => 1
            [probability] => 98
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"37388_2262262897_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [176] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 246.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 97
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34319_2291945303_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [177] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 246.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34474_2291945303_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [178] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 1
            [price] => 246.00
            [time_to_exe] => 11
            [time_to_exe_guaranteed] => 11
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"11792_2405675869_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [179] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный   Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 8 2050047SX
            [exist] => 1
            [price] => 246.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 73
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"32042_2405689423_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [180] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => Фильтр масл.AUDI 80/100/A6/A4,VW GOLF/VENTA/PASSAT 1.0-2.3 80&gt;
            [exist] => 1
            [price] => 246.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"37535_2537657873_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [181] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 246.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31001_2148934677_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [182] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный Jeep Cherokee III с 2001 г. до 2007 г. Chrysler Voyager 2.5-2.8
            [exist] => 1
            [price] => 246.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 246.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"7685_2193504134_3","SalePrice":"246"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [183] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 29
            [price] => 247.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 88
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 247.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"7917_1740249352_3","SalePrice":"247"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [184] => DocpartProduct Object
        (
            [manufacturer] => IBERIS
            [article] => IB774041
            [article_show] => &#039;IB774041
            [name] => ФИЛЬТР МАСЛЯНЫЙ AUDI A4, A6 VW CADDY, JETTA
            [exist] => 4
            [price] => 247.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 83
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 247.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34854_2211021864_3","SalePrice":"247"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [185] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный
            [exist] => 1
            [price] => 248.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 248.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31852_1958591877_3","SalePrice":"248"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [186] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 248.00
            [time_to_exe] => 11
            [time_to_exe_guaranteed] => 11
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 248.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36110_2029841293_3","SalePrice":"248"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [187] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 248.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 248.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26494_2148934677_3","SalePrice":"248"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [188] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 248.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 248.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26684_2148934677_3","SalePrice":"248"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [189] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM1071
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 250.00
            [time_to_exe] => 14
            [time_to_exe_guaranteed] => 14
            [storage] => 
            [min_order] => 1
            [probability] => 86
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 250.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30349_2315726360_3","SalePrice":"250"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [190] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 250.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 250.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36755_2029841293_3","SalePrice":"250"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [191] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 4
            [price] => 250.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 250.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36099_2130225940_3","SalePrice":"250"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [192] => DocpartProduct Object
        (
            [manufacturer] => TSN
            [article] => 9225
            [article_show] => 9.2.25
            [name] => Фильтр масляный AUDI 80/100/A4/A6/VW G3/PASSAT 1.6-4.2
            [exist] => 20
            [price] => 251.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 100
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 251.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"598_1165783899_3","SalePrice":"251"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [193] => DocpartProduct Object
        (
            [manufacturer] => TSN
            [article] => 9225
            [article_show] => 9.2.25
            [name] => Фильтр масляный AUDI 80/100/A4/A6/VW G3/PASSAT 1.6-4.2
            [exist] => 20
            [price] => 251.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 251.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"615_1165783899_3","SalePrice":"251"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [194] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => &#039;2050047SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 251.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 83
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 251.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34854_2211210824_3","SalePrice":"251"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [195] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => 20-50047-SX_фильтр масляный Audi 80100A6A4,VW GolfVentaPassat 1.0-2.3 80
            [exist] => 2
            [price] => 251.00
            [time_to_exe] => 10
            [time_to_exe_guaranteed] => 10
            [storage] => 
            [min_order] => 1
            [probability] => 88
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 251.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30507_2310299670_3","SalePrice":"251"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [196] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => Фильтр масляный [1682366] Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 100
            [price] => 251.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 251.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"29841_1807433149_3","SalePrice":"251"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [197] => DocpartProduct Object
        (
            [manufacturer] => SAMPIYON
            [article] => CS0029
            [article_show] => CS 0029
            [name] => Фильтр масляный CS0029 Sampiyon
            [exist] => 10
            [price] => 251.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 78
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 251.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"29901_2065788087_3","SalePrice":"251"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [198] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM1071
            [name] => Фильтр масляный MERCEDES W201/W124 -8/92/W126
            [exist] => 5
            [price] => 252.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 252.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35847_1970283819_3","SalePrice":"252"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [199] => DocpartProduct Object
        (
            [manufacturer] => TSN
            [article] => 9225
            [article_show] => 9.2.25
            [name] => Фильтр масляный VW/AUDI 1.6-3.0;  86-12 FORD BMW, шт
            [exist] => 2
            [price] => 252.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 252.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26312_1563000385_3","SalePrice":"252"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [200] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => 20-50047-SX_фильтр масляный Audi 80100A6A4,VW GolfVentaPassat 1.0-2.3 80
            [exist] => 1
            [price] => 252.00
            [time_to_exe] => 10
            [time_to_exe_guaranteed] => 10
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 252.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30348_2308643152_3","SalePrice":"252"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [201] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 4
            [price] => 252.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 81
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 252.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33121_2130225940_3","SalePrice":"252"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [202] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 2
            [price] => 252.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 63
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 252.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33766_2380221187_3","SalePrice":"252"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [203] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный
            [exist] => 18
            [price] => 253.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 253.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31001_2544284599_3","SalePrice":"253"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [204] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 3
            [price] => 253.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 101
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 253.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36248_2372544717_3","SalePrice":"253"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [205] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 253.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 253.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26868_2148934677_3","SalePrice":"253"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [206] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 253.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 253.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36034_2148934677_3","SalePrice":"253"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [207] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => Фильтр масляный
            [exist] => 4
            [price] => 254.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 254.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33258_2047316415_3","SalePrice":"254"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [208] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 4
            [price] => 254.00
            [time_to_exe] => 11
            [time_to_exe_guaranteed] => 11
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 254.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36073_2130225940_3","SalePrice":"254"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [209] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121  2050244SX
            [exist] => 6
            [price] => 254.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 83
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 254.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27605_2405682529_3","SalePrice":"254"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [210] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => SCT- SM (107/1)  ф.масл. для дизелей (Мерседес/Опель 2,5TDi)
            [exist] => 5
            [price] => 255.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"29988_2032106988_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [211] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный
            [exist] => 18
            [price] => 255.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26494_2544284599_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [212] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный
            [exist] => 18
            [price] => 255.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26684_2544284599_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [213] => DocpartProduct Object
        (
            [manufacturer] => TSN
            [article] => 9225
            [article_show] => 9.2.25
            [name] => Фильтр масляный Skoda Fabia 2.0, Octavia 1.6/1.8/2.0, VW Golf 1.6/1.8/2.0, Passat 1.6/1.8/2.0
            [exist] => 2
            [price] => 255.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"9770_1874378479_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [214] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => 20-50047-SX_фильтр масляный !  Audi 80/100/A6/A4,
            [exist] => 5
            [price] => 255.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 78
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"9997_1787338587_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [215] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 255.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 86
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36069_2029841293_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [216] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 255.00
            [time_to_exe] => 14
            [time_to_exe_guaranteed] => 14
            [storage] => 
            [min_order] => 1
            [probability] => 79
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36098_2029841293_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [217] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => 20-50047-SX_фильтр масляный !  Audi 80/100/A6/A4,
            [exist] => 14
            [price] => 255.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 75
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"10795_2119375288_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [218] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 5
            [price] => 255.00
            [time_to_exe] => 14
            [time_to_exe_guaranteed] => 14
            [storage] => 
            [min_order] => 1
            [probability] => 101
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"38187_2291945303_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [219] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => 20-50047-SX_фильтр масляный Audi 80100A6A4,VW GolfVentaPassat 1.0-2.3 80
            [exist] => 1
            [price] => 255.00
            [time_to_exe] => 10
            [time_to_exe_guaranteed] => 10
            [storage] => 
            [min_order] => 1
            [probability] => 78
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30347_2309083622_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [220] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный! Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 100
            [price] => 255.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35984_2337945800_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [221] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 255.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26971_2148934677_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [222] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 255.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27027_2148934677_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [223] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 255.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 255.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"37244_2148934677_3","SalePrice":"255"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [224] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => &#039;2050047SX
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33894_2122220955_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [225] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 49
            [price] => 256.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 78
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"9997_1784880096_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [226] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121 1.25/1.4 96&gt;
            [exist] => 49
            [price] => 256.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 77
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"32956_2026507833_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [227] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 256.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 81
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"936_2057605482_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [228] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"583_2057605482_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [229] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 8
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 98
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25110_2081920613_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [230] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 20-50244-SX
            [name] => Фильтр масляный
            [exist] => 8
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 97
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25323_2081920613_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [231] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => Фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121
            [exist] => 4
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"24967_2189873634_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [232] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => Фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121
            [exist] => 4
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"1212_2190873147_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [233] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"36197_2361410986_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [234] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121  2050244SX
            [exist] => 6
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"13589_2405666173_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [235] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => фильтр масляный Ford Fiesta/Focus/C-Max 1.4i-1.6 16V, Mazda 2/121  2050244SX
            [exist] => 6
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"8984_2405724253_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [236] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 1
            [price] => 256.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26578_2407478203_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [237] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => Фильтр масл.FORD FIESTA/FOCUS/C-MAX 1.4I-1.6 16V, MAZDA 2/121 1.25/1.4 96&gt;
            [exist] => 3
            [price] => 256.00
            [time_to_exe] => 8
            [time_to_exe_guaranteed] => 8
            [storage] => 
            [min_order] => 1
            [probability] => 89
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33255_2505294660_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [238] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => Фильтр масл.FORD FIESTA/FOCUS/C-MAX 1.4I-1.6 16V, MAZDA 2/121 1.25/1.4 96&gt;
            [exist] => 9
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"28150_2514706729_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [239] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050244SX
            [article_show] => 2050244SX
            [name] => Фильтр масл.FORD FIESTA/FOCUS/C-MAX 1.4I-1.6 16V, MAZDA 2/121 1.25/1.4 96&gt;
            [exist] => 1
            [price] => 256.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 95
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 256.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"32772_2514769983_3","SalePrice":"256"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [240] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный
            [exist] => 10
            [price] => 257.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 81
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"936_1727298463_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [241] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный
            [exist] => 10
            [price] => 257.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"583_1727298463_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [242] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM107/1
            [name] => Фильтр масляный
            [exist] => 1
            [price] => 257.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 78
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"537_1753541766_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [243] => DocpartProduct Object
        (
            [manufacturer] => SCT
            [article] => SM1071
            [article_show] => SM1071
            [name] => Фильтр масляный MERCEDES W201/W124 -8/92/W126
            [exist] => 5
            [price] => 257.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 92
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31875_1970283819_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [244] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 20-50047-SX
            [name] => Фильтр масляный
            [exist] => 14
            [price] => 257.00
            [time_to_exe] => 15
            [time_to_exe_guaranteed] => 15
            [storage] => 
            [min_order] => 1
            [probability] => 87
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35496_2029841293_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [245] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => 2050047SX
            [name] => фильтр масляный !  Audi 80/100/A6/A4,VW Golf/Venta/Passat 1.0-2.3 80&gt;
            [exist] => 20
            [price] => 257.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 26
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34277_2307807510_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [246] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050047SX
            [article_show] => &#039;2050047SX
            [name] => МАСЛЯНЫЙ ФИЛЬТР
            [exist] => 2
            [price] => 257.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 85
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34845_2348081136_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [247] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050247SX
            [article_show] => 20-50247-SX
            [name] => фильтр масляный! Alfa Romeo 155/164 2.5TD 93-98, Jeep Cherokee/Voyager 2.5TD 88&gt;
            [exist] => 5
            [price] => 257.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 94
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"2294_1664354684_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [248] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050247SX
            [article_show] => 20-50247-SX
            [name] => фильтр масляный! Alfa Romeo 155/164 2.5TD 93-98, Jeep Cherokee/Voyager 2.5TD 88&gt;
            [exist] => 7
            [price] => 257.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 47
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"33949_2114576560_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [249] => DocpartProduct Object
        (
            [manufacturer] => STELLOX
            [article] => 2050595SX
            [article_show] => 2050595SX
            [name] => фильтр масляный!Land Rover Discovery 2.5TDi 99&gt;
            [exist] => 20
            [price] => 257.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 26
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34277_2307807736_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [250] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMDFL424
            [name] => Фильтр масляный
            [exist] => 2
            [price] => 257.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"700_2148389472_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [251] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 257.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26895_2148934677_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [252] => DocpartProduct Object
        (
            [manufacturer] => AMD
            [article] => AMDFL424
            [article_show] => AMD.FL424
            [name] => Фильтр масляный
            [exist] => 3
            [price] => 257.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 257.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"27021_2148934677_3","SalePrice":"257"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [253] => DocpartProduct Object
        (
            [manufacturer] => HEBEL KRAFT
            [article] => HMF020
            [article_show] => HMF020
            [name] => 
            [exist] => 1597
            [price] => 340.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 340.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31898_2010304503_2","SalePrice":"340"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [254] => DocpartProduct Object
        (
            [manufacturer] => HEBEL KRAFT
            [article] => HMF020
            [article_show] => HMF020
            [name] => Фильтр масляный Vag
            [exist] => 17
            [price] => 346.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 346.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"35492_2293461691_2","SalePrice":"346"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [255] => DocpartProduct Object
        (
            [manufacturer] => HEBEL KRAFT
            [article] => HMF020
            [article_show] => HMF020
            [name] => Фильтр масляный винтовой компрессор FIAC New Silver-7.5
            [exist] => 2
            [price] => 348.00
            [time_to_exe] => 5
            [time_to_exe_guaranteed] => 5
            [storage] => 
            [min_order] => 1
            [probability] => 93
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 348.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25379_2476117705_3","SalePrice":"348"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [256] => DocpartProduct Object
        (
            [manufacturer] => HEBEL KRAFT
            [article] => HMF020
            [article_show] => HMF020
            [name] => 
            [exist] => 18
            [price] => 352.00
            [time_to_exe] => 2
            [time_to_exe_guaranteed] => 2
            [storage] => 
            [min_order] => 1
            [probability] => 100
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 352.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34155_2176121367_3","SalePrice":"352"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [257] => DocpartProduct Object
        (
            [manufacturer] => GOODWILL
            [article] => OG216HQ
            [article_show] => og216hq
            [name] => GoodWill Фильтр масляный двигателя
            [exist] => 3
            [price] => 365.00
            [time_to_exe] => 1
            [time_to_exe_guaranteed] => 1
            [storage] => 
            [min_order] => 1
            [probability] => 99
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 365.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31898_2139255618_2","SalePrice":"365"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [258] => DocpartProduct Object
        (
            [manufacturer] => HEBEL KRAFT
            [article] => HMF020
            [article_show] => HMF020
            [name] => Фильтр масляный винтовой компрессор FIAC New Silver-7.5
            [exist] => 3
            [price] => 642.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 96
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 642.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"30620_2267098030_3","SalePrice":"642"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [259] => DocpartProduct Object
        (
            [manufacturer] => HEBEL KRAFT
            [article] => HMF020
            [article_show] => HMF020
            [name] => Фильтр масляный винтовой компрессор FIAC New Silver-7.5
            [exist] => 1
            [price] => 900.00
            [time_to_exe] => 7
            [time_to_exe_guaranteed] => 7
            [storage] => 
            [min_order] => 1
            [probability] => 73
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 900.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"34843_2202045941_3","SalePrice":"900"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [260] => DocpartProduct Object
        (
            [manufacturer] => KNECHT/MAHLE
            [article] => OC247
            [article_show] => OC247
            [name] => Фильтр масляный Opel Frontera/Chrysler/Alfa 1,8-2,8D
            [exist] => 1
            [price] => 1491.00
            [time_to_exe] => 3
            [time_to_exe_guaranteed] => 3
            [storage] => 
            [min_order] => 1
            [probability] => 90
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 1491.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"25389_2347831989_1","SalePrice":"1491"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [261] => DocpartProduct Object
        (
            [manufacturer] => KNECHT/MAHLE
            [article] => OC247
            [article_show] => OC247
            [name] => Фильтр масляный Opel Frontera/Chrysler/Alfa 1,8-2,8D
            [exist] => 1
            [price] => 1532.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 91
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 1532.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"26202_2347831989_1","SalePrice":"1532"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [262] => DocpartProduct Object
        (
            [manufacturer] => KNECHT/MAHLE
            [article] => OC247
            [article_show] => OC247
            [name] => Фильтр масляный
            [exist] => 1
            [price] => 1582.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 75
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 1582.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"10795_2347800249_1","SalePrice":"1582"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

    [263] => DocpartProduct Object
        (
            [manufacturer] => KNECHT/MAHLE
            [article] => OC247
            [article_show] => OC247
            [name] => Фильтр масляный Opel Frontera/Chrysler/Alfa 1,8-2,8D
            [exist] => 1
            [price] => 1585.00
            [time_to_exe] => 4
            [time_to_exe_guaranteed] => 4
            [storage] => 
            [min_order] => 1
            [probability] => 80
            [office_id] => 1
            [storage_id] => 13
            [office_caption] => Основная точка выдачи
            [color] => #ffead5
            [storage_caption] => Автопитер
            [price_purchase] => 1585.00
            [markup] => 0
            [product_type] => 2
            [product_id] => 0
            [storage_record_id] => 0
            [product_url] => 
            [json_params] => {"DetailUid":"31290_2347970192_1","SalePrice":"1585"}
            [valid] => 1
            [check_hash] => 
            [search_name] => 
            [url] => 
        )

)
</pre></div></div></div>