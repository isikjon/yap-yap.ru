<?php
/**
SAO
Действие: Заказать

Данный скрипт выполняется в контексте:
- либо ajax_exec_action.php (выполнение действия по нажатию кнопки)
- либо в контексте скрипта робота
*/
// --------------------------------------------------------------------------------------
//0. Структура результата
$sao_result = array(); // - Если массив останется пустой, то позиция заказана, Иначе вернётся позиция с сообщением об ошибке.
ob_start();

// Настройки подключения
$uid = $connection_options['uid'];

//Json параметры для заказа
$sao_options = json_decode($order_item["t2_json_params"], true);
$item_id = $sao_options['id'];
// --------------------------------------------------------------------------------------

// Формирование запроса на добавление в корзину  к API
$url = "https://agdl.ru/insertCart.py?id=".$item_id."&q=".$order_item['count_need']."&uid=".$uid; // URL запроса

var_dump($url);

//Запрос к API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_setopt($ch, CURLOPT_ENCODING, '');
curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
curl_setopt($ch, CURLOPT_TIMEOUT, 0);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

$curl_result_basket = curl_exec($ch);

var_dump($curl_result_basket);

curl_close($ch);

try
{
    //Позиция в корзине
    if((int)$curl_result_basket > 0)
    {
        
        // Формирование запроса на добавление в корзину  к API
        $url = "https://agdl.ru/doneCart.py?title=Position_id:".$order_item['id']."&uid=".$uid;
        
        var_dump($url);
        
        //Запрос к API
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        
        
        $curl_result_order = curl_exec($ch);
        
        var_dump($curl_result_order);
        
        curl_close($ch);
        
        if((int)$curl_result_order > 0)
        {
            //Меняем SAO-Состояние
    		$new_sao_state = 2; //Состояние "Заказано"
    		
    		//Определяем, новый статус позиции, который должен быть автоматически назначен для нового состояния
    		$new_status_query = $db_link->prepare('SELECT `status_id` FROM `shop_sao_states` WHERE `id` = :id;');
    		$new_status_query->bindValue(':id', $new_sao_state);
    		$new_status_query->execute();
    		$new_status_record = $new_status_query->fetch();
    		$new_status = $new_status_record["status_id"];
    		if((int)$new_status > 0)
    		{
    			//Отправляем запрос на изменение статуса позиции
    			$ch = curl_init();
    			curl_setopt($ch, CURLOPT_URL, $DP_Config->domain_path."content/shop/protocol/set_order_item_status.php?initiator=2&orders_items=[".$order_item["id"]."]&status=".$new_status."&key=".urlencode($DP_Config->tech_key) );
    			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    			curl_setopt($ch, CURLOPT_HEADER, 0);
    			$curl_result = curl_exec($ch);
    			curl_close($ch);
    		}
    
    		$sao_message = "Заказ создан ". date("d-m-Y H:i:s") ."<br/>ID Заявки: " . $curl_result_order;
    		//Обновляем SAO-статус
    		$update_query = $db_link->prepare('UPDATE `shop_orders_items` SET `sao_state` = :sao_state, `sao_message` = :sao_message, `sao_state_object` = :sao_state_object, `sao_robot` = :sao_robot WHERE `id` = :id;');
    		$update_query->bindValue(':sao_state', $new_sao_state);
    		$update_query->bindValue(':sao_message', $sao_message);
    		$update_query->bindValue(':sao_robot', 0);
    		$update_query->bindValue(':sao_state_object', $sao_obj);
    		$update_query->bindValue(':id', $order_item["id"]);
    		
    		
    		if( ! $update_query->execute() )
    		{
    			echo date("d-m-Y H:i:s")."\n";
    			echo "Ошибка обновления SAO-статуса\n";
    			echo mysqli_error($db_link)."\n";
    			echo $UPDATE_SAO_STATUS."\n";
    			echo "=======================================================\n";
    			
    			$sao_result["status"] = false;
    			$sao_result["message"] = "Заказ создан, но при обновлении SAO-состояния возникли ошибки, обратитесь к инженеру поддрежки";
    		}
    		else
    		{
    			$sao_result["status"] = true;
    		}
        }
        else
        {
            throw new Exception("Ошибка создания заказа!");
        }
    }
    else
	{
		throw new Exception("Ошибка добавления в корзину!");
	}
}
catch(Exception $e)
{
	$sao_result["status"] = false;
	$sao_result["message"] = $e->getMessage();
}

file_put_contents($_SERVER["DOCUMENT_ROOT"] . "/content/shop/docpart/suppliers_handlers/agdl/do_order.log", ob_get_clean());
?>