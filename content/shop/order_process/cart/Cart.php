<?php


/**
 * Класс Корзины Общие функции
 */

class Cart
{
	public $currency_indicator = '';

	public function __construct() {
		global $db_link;
		global $DP_Config;

		//Получаем данные по валюте магазина
		$currency_query = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = ?;');
		$currency_query->execute( array($DP_Config->shop_currency) );
		$currency_record = $currency_query->fetch();
		$currency_sign = $currency_record["sign"];
		//Строка для обозначения валюты
		if($DP_Config->currency_show_mode == "no")
		{
			$this->currency_indicator = '';
		}
		else if($DP_Config->currency_show_mode == "sign_before" || $DP_Config->currency_show_mode == "sign_after")
		{
			$this->currency_indicator = $currency_sign;
		}
		else
		{
			$this->currency_indicator = $currency_record["caption_short"];
		}

	}

	/*
	* $cart_records = []
	* $cart_record = Object
	*/
	public function groupRecordsByStorage($cart_records = array()) {

		$group_by_storage_cart_records = array();

		foreach ($cart_records as $cart_object) {
			
			$group_by_storage_cart_records[$cart_object->t2_office_id][$cart_object->t2_storage_id][] = $cart_object;	
		}

		return $group_by_storage_cart_records;
	}

	public function addCurrencyToPriceHtml($price) {
		global $DP_Config;

		$html_price = '';

		$price = number_format($price, 2, '.', " ");

		//Индикатор валюты перед ценой
		if($DP_Config->currency_show_mode == "sign_before")
		{
			$html_price = "<font class=\"currency\">" .$this->currency_indicator. "</font> <font class=\"price\">" .$price. "</font>";
		}
		//Индикатор валюты после цены
		else if($DP_Config->currency_show_mode == "sign_after" || $DP_Config->currency_show_mode == "short_name_after")
		{
			$html_price = "<font class=\"price\">" .$price. "</font> <font class=\"currency\">" .$this->currency_indicator. "</font>";
		}
		else
		{
			$html_price = "<font class=\"price\">" .$price. "</font>";
		}

		return $html_price;
	}

	public function setAllCheckedStatus($cart_elements = array()) {
		$all_checked = true;

		foreach($cart_elements as $cart_element) {

			if($cart_element->checked_for_order == 0 || $cart_element->access == 0) {
				$all_checked = false;
				break;
			}
		}
		return $all_checked;
	}

	public function setImageExistStatus($cart_elements = array()) {
		$image_exist = false;

		foreach($cart_elements as $cart_element) {

			if($cart_element->image_src != '' && !empty($cart_element->image_src)) {
				$image_exist = true;
				break;
			}
		}
		return $image_exist;
	}
}