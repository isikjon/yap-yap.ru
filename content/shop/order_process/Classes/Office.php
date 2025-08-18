<?php


/**
 * Класс Магазина Общие функции
 */

class Office
{
  public $id;
  public $caption;
  public $country;
  public $region;
  public $city;
  public $address;
  public $phone;
  public $email;
  public $coordinates;
  public $description;
  public $users;
  public $timetable;
  public $delivery_success_msg = "";
  public $delivery_warning_msg = "";
  public $delivery_pickup_permit = false;

  public $storages = array();
	
	public $can_execute = true;//Флаг - магазин может выполнить данный заказ
	public $max_order_time = 0;//Максимальное время для выполнения заказа (самая долгая позиция)
	public $office_delivery_info = "";

  public function __construct($office_id) {
    global $db_link;

    $office_query = $db_link->prepare('SELECT * FROM `shop_offices` WHERE `id` = ?;');
    $office_query->execute( array($office_id) );
    $office_item_record = $office_query->fetch();

    foreach($office_item_record as $office_item_record_key => $office_item_record_value){
      if(property_exists($this, $office_item_record_key)) {
        $this->$office_item_record_key = $office_item_record_value;
      }
    }

		//Получаем все связанные склады
		$this->getConnectedStorages();

		$this->office_delivery_info = !empty($this->delivery_success_msg) ? $this->delivery_success_msg : "";
  }

  //Получаем список складов, с котороми работает данная точка обслуживания
  public function getConnectedStorages() {
    global $db_link;

    $office_storages_query = $db_link->prepare('SELECT DISTINCT(`storage_id`) AS storage_id, additional_time FROM `shop_offices_storages_map` WHERE `office_id` = ?;');
    $office_storages_query->execute( array($this->id) );
    while($office_storage = $office_storages_query->fetch() )
    {
      $office_storage_id = $office_storage["storage_id"];
      $this->storages[$office_storage_id] = $office_storage;
    }
  }

	/**
	 * Альтернатива ajax скрипту ajax_specify_office_info.php
	 */
	public function checkAvailabilityOfGoods($cart_records) {
		global $db_link;

		foreach ($cart_records as $cart_record) {
						switch($cart_record['product_type']) {
				case 1:

	        //Получаем детальные записи позиции корзины
					$cart_details_query = $db_link->prepare('SELECT * FROM `shop_carts_details` WHERE `cart_record_id` = ?;');
					$cart_details_query->execute( array($cart_record['id']) );

					while($detail = $cart_details_query->fetch() )
					{

						if(!isset($this->storages[$detail["storage_id"]]) || empty($this->storages[$detail["storage_id"]]))//Точка обслуживания не работает с данным складом
						{
								$this->can_execute = false;
								continue;
						}
						
						//Проверяем на складе, пришла ли уже эта поставка
						$detail_id = $detail["id"];
						$office_id = $detail["office_id"];
						$storage_id = $detail["storage_id"];
						$storage_record_id = $detail["storage_record_id"];
						
						//Время, через которое можно будет получить товар из этой поставки
						$time_to_exe = 0;
						
						//Количество секунду для доставки со склада до магазина
						$time_to_exe = $time_to_exe + $this->storages[$detail["storage_id"]]['additional_time']*3600;
						
						//Получаем соединение со складом
						$storage_record_query = $db_link->prepare('SELECT `arrival_time`, `time_to_exe` FROM `shop_storages_data` WHERE `id` = ?;');
						$storage_record_query->execute( array($storage_record_id) );
						$storage_record = $storage_record_query->fetch();
						$arrival_time = $storage_record["arrival_time"];
						
						//Осталось времени до поставки
						$to_arrival_time = $arrival_time - time();
						
						//Если поставка еще не пришла - добавляем к времени исполнения
						if($to_arrival_time > 0)
						{
							$time_to_exe = $time_to_exe + $to_arrival_time;
						}else{
							$time_to_exe = $time_to_exe + $storage_record["time_to_exe"] * 86400;// Переводим в секунды
						}
			
						//Нашли большее время
						if($time_to_exe > $this->max_order_time)
						{
							$this->max_order_time = $time_to_exe;
						}
							
					}//while() - по детальным записям корзины

					break;
				case 2:

				if($this->storages[$cart_record["t2_storage_id"]] === NULL)//Точка обслуживания не работает с данным складом
				{
				    $this->can_execute = false;
				}

				//Теперь определяем время доставки:
				$time_to_exe = $cart_record["t2_time_to_exe"]*86400;//Сколько требуется времени на доставку в секундах

				//Нашли большее время
				if($time_to_exe > $this->max_order_time)
				{
				  $this->max_order_time = $time_to_exe;
				}
			}
		}

		if($this->can_execute == false)
		{
			$this->office_delivery_info = !empty($this->delivery_warning_msg) ? $this->delivery_warning_msg : "";
		}

	}

}
