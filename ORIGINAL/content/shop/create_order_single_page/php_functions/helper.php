<?php 
	defined('_ASTEXE_') or die('No access');
	
	//Получение способов доставки
	function getObtainingModes() {
		global $db_link;
		
		$obtain_modes_query = $db_link->prepare('SELECT  * FROM `shop_obtaining_modes` WHERE `available` = 1 ORDER BY `order`;');
		$obtain_modes_query->execute();
		$result = $obtain_modes_query->fetchAll(PDO::FETCH_ASSOC);
		
		return $result;
	}
	
	//Получение способов оплаты
	function getPaidTypes($user_id, $sum_total) {
		global $db_link;
		global $DP_Config;
		
		$where_c = "";
		
		if (!checkBalancePay($user_id, $sum_total))
			$where_c .= " AND `name` != 'С баланса'";
		
		if ($DP_Config->paid_required == '1')
			$where_c .= " AND `name` != 'Оплата при получении'";
		
		$paid_types_query = $db_link->prepare('SELECT * FROM `shop_orders_paid_type` WHERE `active` = 1 '.$where_c.' ORDER BY `order`;');
		
		$paid_types_query->execute();
		
		$result = $paid_types_query->fetchAll(PDO::FETCH_ASSOC);
		
		return $result;
	}
	
	function checkBalancePay($user_id, $sum_total) {
		return DP_User::isBalancePayAvailable($user_id, $sum_total);
	}
	
	
?>