<?php


/**
 * Модель позиции корзины
 */

class CartRecord
{
	public $id; // int(11) ID записи,
	public $product_type; // int(11) Тип продукта. 1 – продукт из каталога, 2 – продукт из прайс-листа оптового поставщика и т.д.
	public $product_id = NULL; // int(11) ID продукта из каталога
	public $price; // decimal(10,2)Цена для покупателя
	public $count_need; // int(11) Требуется покупателю
	public $user_id; // int(11) ID покупателя
	public $session_id = 0; // int(11) ID сессии для неавторизованного пользователя
	public $time = 0; // int(11) Время создания записи
	public $t2_manufacturer = ''; // text Производитель из БД
	public $t2_article = ''; // text Артикул из БД
	public $t2_article_show = ''; // text Артикул для пользователя из БД
	public $t2_name = ''; // text Наименование
	public $t2_exist; // int(11) Наличие
	public $t2_time_to_exe = 0; // int(11) Срок
	public $t2_time_to_exe_guaranteed = 0; // int(11) Гарантированный срок
	public $t2_storage = ''; // text
	public $t2_min_order = 1; // int(11) Минимальное кол-во для заказа
	public $t2_probability = 100; // int(11) Вероятность поставки
	public $t2_markup = 0; // int(11) Наценка
	public $t2_price_purchase = 0; // float Закупочная цена
	public $t2_office_id; // int(11) ID магазина
	public $t2_storage_id; // int(11) ID склада
	public $t2_product_json = ''; // text JSON-описание всего объекта товара
	public $t2_json_params = ''; // text JSON-описание необходимых для работы параметров, например для SAO
	public $checked_for_order = 1; // tinyint(1) Отмечено к оформлению заказа
	public $is_update = 0; // tinyint(1) Признак позиция обновилась в корзине
	public $update_price = NULL; // text Старая цена при обновлении позиции в корзине
	public $update_exist = NULL; // text Старое наличие при обновлении позиции в корзине
	public $initial_price = NULL; // text Изначальная цена

	//Дополнительные свойства для обработки позиций в корзине
	public $access = 1;
	public $manufacturer = ''; // Производитель для отображения
	public $name = ''; // Наименование для отображения
	public $image_src = ''; // Ссылка на изображение
	public $article = ''; // Артикул для отображения
	public $storage_id = ''; // Склад для отображения
	public $office_id = ''; // Магазин для отображения
	public $min_order = 1; // Минимальное кол-во для отображения
	public $url_refresh = ''; // ССылка для обновления позиции в проценке
	public $category_id = ''; // Категория для каталожной позиции
	public $product_alias = ''; // Alias позиции для поиска в каталоге
	public $time_to_exe = null; // Срок доставки в формате даты
	public $expected_date = null; // Срок доставки в формате даты
	public $garant_date = null; // Гарантированный срок доставки в формате даты

	public function __construct($cart_item_record)
	{
		global $DP_Config;

		foreach($cart_item_record as $cart_item_record_key=>$cart_item_record_value){
			if(property_exists($this, $cart_item_record_key)) {
				$this->$cart_item_record_key = $cart_item_record_value;
			}
		}

		$this->manufacturer = $this->t2_manufacturer;
		$this->article = $this->t2_article;
		$this->office_id = $this->t2_office_id;
		$this->storage_id = $this->t2_storage_id;
		$this->name = $this->productNameStrReplace($this->t2_name);
		$this->price = $this->priceFormat($this->price);

		if(!empty($this->initial_price)) {
			$this->initial_price = $this->priceFormat($this->initial_price);
		}

		//Минимальная партия
		$this->min_order = (int) $this->t2_min_order;
		if($this->min_order <= 0){
			$this->min_order = 1;
		}

		//Доработка: Если произошло обновление позиции
		if(in_array($this->is_update, array(1,3))) {
			$this->update_price = $this->priceFormat($this->update_price);
		}

		if(in_array($this->is_update, array(2,3))) {
			if($this->count_need > $this->t2_exist) {
				$this->count_need = $this->t2_exist;
				$this->checked_for_order = 0;
			} else if($this->count_need == 0 && $this->t2_exist > 0) {
				$this->count_need = 1;
				$this->checked_for_order = 0;
			}

			$this->unsetCheckedForOrder();
			$this->db_setCountNeed($this->count_need);
		}

		//////////////////////////////////////////////////////////////////////// - Доработка id 34
		// if(time() < ((int)$this->time + (3600 * 12))){
		// 	$this->access = 1;
		// }else{
		// 	$this->access = 0;

		// 	$this->unsetCheckedForOrder();
		// }

		//Срок доставки по умолчанию
		$this->time_to_exe = $this->t2_time_to_exe;
		// Доработка ожидаемый срок
		// $this->expected_date = $DP_Config->getDateByTimeToExe($this->t2_time_to_exe);
		// $this->garant_date =$DP_Config-> getDateByTimeToExe($this->t2_time_to_exe_guaranteed);
		$this->timeToExeFormat();

    //Заполняем поля объекта корзины в зависимости от типа продукта (1 - каталожный, 2 - docpart)
		switch($this->product_type)
		{
			case 1:
				$this->product_id = (int)$this->product_id;

				//Проверяем наличие складской записи
				if(!$this->checkStorageDataPrice()) {
					$this->access = 0;
					$this->checked_for_order = 0;

					$this->unsetCheckedForOrder();
				}

				//Получаем наименование
				$this->getProductCatalogueName();

				//Получаем изображение
				$this->getProductCatalogueImage();

				//Получаем ссылку на продукт для переоценки
				$this->getProductUrlRefresh(1);

				break;

			case 2:

				//Доработка для поиска каталожного изображения для товара из проценки
				//Проценка выполняется на странице каталога, поэтому мы там передаем product_id
				if(!empty($this->product_id)) {
					$this->product_id = (int)$this->product_id;

					//Получаем изображение
					$this->getProductCatalogueImage();
				}

				//Получаем ссылку на продукт для переоценки
				$this->getProductUrlRefresh(2);

				break;
		}
	}

	private function priceFormat($price) {
		return number_format($price, 2, '.', "");
	}

	private function timeToExeFormat() {
		//Срок доставки
		if($this->t2_time_to_exe < $this->t2_time_to_exe_guaranteed) {
			$this->time_to_exe = $this->t2_time_to_exe . " - " . $this->t2_time_to_exe_guaranteed;
		}
		switch($this->t2_time_to_exe) {
			case 0:
				$this->expected_date = "Сегодня";
				$this->time_to_exe = "На складе";
				break;
			case 1:
				$this->expected_date = "Завтра";
				$this->time_to_exe .= " дн.";
				break;
			case 2:
				$this->expected_date = "Послезавтра";
				$this->time_to_exe .= " дн.";
				break;
			default: $this->time_to_exe .= " дн.";
		}

		//Гарантированный срок
		if(empty($this->t2_time_to_exe_guaranteed)) {
			$this->t2_time_to_exe_guaranteed = $this->t2_time_to_exe;
		}
		$this->time_to_exe_guaranteed = $this->t2_time_to_exe_guaranteed . " дн.";

		//Доработка: ожидаемый срок
		if(empty($this->garant_date)) {
			$this->garant_date = $this->expected_date;
		}
	}

	public function unsetCheckedForOrder() {
		global $db_link;

		//Снимаем выделение позиции
		$product_query = $db_link->prepare("UPDATE `shop_carts` SET `checked_for_order` = 0 WHERE `id` = ?;");
		$product_query->execute( array($this->id) );
	}

	public function setCheckedForOrder() {
		global $db_link;

		//Снимаем выделение позиции
		$product_query = $db_link->prepare("UPDATE `shop_carts` SET `checked_for_order` = 1 WHERE `id` = ?;");
		$product_query->execute( array($this->id) );
	}

	public function db_setCountNeed($count_need) {
		global $db_link;

		//Снимаем выделение позиции
		$product_query = $db_link->prepare("UPDATE `shop_carts` SET `count_need` = ? WHERE `id` = ?;");
		$product_query->execute( array($count_need, $this->id) );
	}

	public function getProductSumPrice() {
		$price_sum = $this->price * $this->count_need;
		return $this->priceFormat($price_sum);
	}

	public function checkStorageDataPrice() {
		global $db_link;

		$product_query = $db_link->prepare("SELECT *,
		CAST((SELECT `price` FROM `shop_carts_details` WHERE `cart_record_id` = ?) AS decimal(20,2)) AS 'price_not_markup'
		FROM `shop_storages_data` WHERE `id` = (SELECT `storage_record_id` FROM `shop_carts_details` WHERE `cart_record_id` = ?)
		AND `product_id` = ?;");
		$product_query->execute( array($this->id, $this->id, $this->product_id) );
		$product_record = $product_query->fetch();

		if(empty($product_record) || ($product_record['price'] != $product_record["price_not_markup"])){
			return false;
		}

		return true;
	}

	public function getProductCatalogueName() {
		global $db_link;

		//Получаем Наименование, id категории и alias продукта
		$product_query = $db_link->prepare("SELECT `category_id`, `caption`, `alias` FROM `shop_catalogue_products` WHERE `id` = ?;");
		$product_query->execute(array($this->product_id));
		$product_record = $product_query->fetch();

		$this->category_id = (int) $product_record['category_id'];
		$this->product_alias = trim($product_record['alias']);

		$product_name = $this->productNameStrReplace($product_record['caption']);
		if(!empty($product_name)){
			$this->name = $product_name;
		}

	}

	public function productNameStrReplace($product_name) {
		return  str_replace( array("'", '"', "\n", "\t", "\r", "\\"), "", trim($product_name));
	}

	public function getProductCatalogueImage() {
		global $db_link;

		$image_query = $db_link->prepare("SELECT `id`, `file_name` FROM `shop_products_images` WHERE `product_id` = ? ORDER BY `id` ASC LIMIT 1;");
		$image_query->execute( array($this->product_id));
		$image_record = $image_query->fetch();

		$image_record["file_name"] = trim($image_record["file_name"]);
		if(!empty($image_record["file_name"])) {
			if(strpos($image_record["file_name"], "/")) {
				$this->image_src = $image_record["file_name"];
			}else{
				if(file_exists($_SERVER["DOCUMENT_ROOT"]."/content/files/images/products_images/".$image_record["file_name"])){
					$this->image_src = "/content/files/images/products_images/".$image_record["file_name"];
				}
			}
		}
	}
	
	public function getProductUrlRefresh($product_type = 2) {
		global $db_link;
		global $DP_Config;

		switch ($product_type) {
			case 1:
				$product_category_query = $db_link->prepare("SELECT `url` FROM `shop_catalogue_categories` WHERE `id` = ?");
				$product_category_query->execute(array($this->category_id));
				$product_category_record = $product_category_query->fetch();
			
				$product_category_url = trim($product_category_record['url']);
		
				$this->url_refresh = '/'.$product_category_url.'/';
		
				if($DP_Config->product_url == 'id'){
					$this->url_refresh .= $this->product_id;
				}else{
					$this->url_refresh .= $this->product_alias;
				}

				break;
			default:
				
				$this->url_refresh = "/parts/".htmlentities($this->manufacturer)."/".$this->article;
				
				break;
		}

	}
}

?>