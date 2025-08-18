<?php


/**
 * Класс Доставки Общие функции
 */

class Obtaining
{
  public $obtaining_mode_id = null;
  public $obtaining_modes = array();
  public $pickup_mode = null;
  public $delivery_modes = null;

  private $pickup_handler_key = "get_in_office";

  public function __construct() {
    global $db_link;
    global $DP_Config;

    self::getFirst();
    self::getAllAvailable();
  }

  private function getFirst() {
    global $db_link;
    $first_obtain_mode_query = $db_link->prepare('SELECT `id` FROM `shop_obtaining_modes` WHERE `available` = 1 ORDER BY `order` LIMIT 1;');
    $first_obtain_mode_query->execute();
    $first_obtain_mode_record = $first_obtain_mode_query->fetch();
    $this->obtaining_mode_id = (int) $first_obtain_mode_record["id"];
  }

  private function getAllAvailable() {
    global $db_link;
    $obtain_modes_query = $db_link->prepare('SELECT  * FROM `shop_obtaining_modes` WHERE `available` = 1 ORDER BY `order`;');
    $obtain_modes_query->execute();
    $this->obtaining_modes = $obtain_modes_query->fetchAll(PDO::FETCH_ASSOC);
  }

  /*
   * $obtaining_mode_id INT
   * return BOOLEAN
   */
  public function checkForAvailability($obtaining_mode_id) {
    global $db_link;
    $obtain_mode_query = $db_link->prepare('SELECT COUNT(*) FROM `shop_obtaining_modes` WHERE `id` = ? AND `available` = 1 LIMIT 1;');
    $obtain_mode_query->execute(array($obtaining_mode_id));
    $obtain_mode_record = $obtain_mode_query->fetchColumn();
    if((int)$obtain_mode_record > 0) {
        return true;
    }
    return false;
  }
}