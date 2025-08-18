<?php
/**
 * Скрипт для обработки данных в личном кабинете Автотрейд
*/

// ini_set('error_reporting', E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);

header('Content-Type: text/html; charset=utf-8');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);//Предотвратить вывод сообщений об ошибках


$result = array(
    'status'  => true,
    'message' => '',
    'html'    => '',
    'data'    => array()
);

//Получаем данные
$request_object = json_decode($_POST['request_object'], true);

switch($request_object['action']) {
    case 'get_data':
        
        try
        {
            if(empty($request_object["api_key"])) {
                throw new Exception("Отсутствует API ключ для подключения к Автотрейд.");
            }

            $hash_auth 		= $request_object["api_key"];			// Учетные данные
        	$address 		= "https://api2.autotrade.su/?json";	// Адрес для запроса
        
        	// 1. Получаем данные личного кабинета:
        	$query_string 	= 'data={"auth_key":"'.$hash_auth.'","method":"getBalance"}';
        	$ch = curl_init($address);
        	curl_setopt($ch, CURLOPT_HEADER, 0);
        	curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // для остановки cURL от проверки сертификата узла сети
        	curl_setopt($ch, CURLOPT_POST,1);
        	curl_setopt($ch, CURLOPT_POSTFIELDS, $query_string);
        	
    		$result_string = curl_exec($ch);
    		$result = $result_string;
    		$result = json_decode($result, true);
        	

			if($result["code"] != 0)
			{
				throw new Exception("Не удалось получить данные от Автотрейд.");
			}

        }
        catch (Exception $e)//Не можем создать клиент SOAP
        {
            $result['status'] = false;
            $result['message'] = "Ошибка: " . $e->getMessage();
        }
        
        //Формируем ответ для вывода
        if($result['message'] == "Ok") {
            
            $connection_options = isset($request_object["connection_options"]) ? $request_object["connection_options"] : array();
            
            $result['html'] = "<div class=\"hpanel\">
        		<div class=\"panel-heading hbuilt\">
        			Настройки Автотрейд Личный кабинет
        		</div>
        		<div class=\"panel-body\">";
            
            //Список договоров
            if(!empty($result['contracts'])) {
                $result['html'] .= "<div class=\"form-group\">
                            <label class=\"col-lg-6 control-label\">Договор</label>
            		        <div class=\"col-lg-6\">
            		            <select class=\"form-control dynamic_add_input\" id=\"contract_id\">";

								$result['html'] .= "<option value=\"\">Не выбран</option>";
            		           
                		        foreach($result['contracts'] as $contract) {
                                    $contract_id = $contract['id'];
                                    $is_selected = false;
                                    if(!empty($connection_options) && isset($connection_options['contract_id']) && $connection_options['contract_id'] == $contract_id) $is_selected = true;
                                    $selected = $is_selected ? 'selected' : '' ;
                                    $result['html'] .= "<option value=\"" . $contract_id . "\" " . $selected . ">" . $contract['name'] . "</option>";
                                }
                		        
               $result['html'] .= "</select>
        		        </div>
    		        </div>
    		        <div class=\"hr-line-dashed col-lg-12\"></div>"; 
            }

			//Список способов оплаты
            if(!empty($result['contracts'])) {
                $result['html'] .= "<div class=\"form-group\">
                            <label class=\"col-lg-6 control-label\">Способ оплаты</label>
            		        <div class=\"col-lg-6\">
            		            <select class=\"form-control dynamic_add_input\" id=\"payment_type\">";

								$result['html'] .= "<option value=\"\">Не выбран</option>";
            		           
                		        foreach($result['contracts'] as $contract) {
                		            $contract_id = $contract['id'];
                                    $payment_type = $contract['payment_type'];
                                    if($payment_type == "with_balance")
                                    {
                                        $payment_type_caption = "C баланса";
                                    }
                                    else if($payment_type == "at_receive")
                                    {
                                        $payment_type_caption = "При получении";
                                    }
                                    $is_selected = false;
                                    if(!empty($connection_options) && isset($connection_options['payment_type']) && $connection_options['payment_type'] == $payment_type) $is_selected = true;
                                    $selected = $is_selected ? 'selected' : '' ;
                                    $result['html'] .= "<option value=\"" . $payment_type . "\" " . $selected . ">" . $contract['name'] . ' - ' .$payment_type_caption . "</option>";
                                }
                		        
               $result['html'] .= "</select>
        		        </div>
    		        </div>
    		        <div class=\"hr-line-dashed col-lg-12\"></div>"; 
            }
			
			//Адрес доставки
            $address_delivery = '';
            if(!empty($connection_options) && isset($connection_options['address_delivery'])) $address_delivery = $connection_options['address_delivery'];
			$result['html'] .= "<div class=\"form-group\">
                                <label class=\"col-lg-6 control-label\">Адрес доставки</label>
                		        <div class=\"col-lg-6\">
                		            <input class=\"form-control\" type=\"text\" id=\"address_delivery\" value=\"" . $address_delivery. "\" />
                		        </div>
                		    </div>
            		        <div class=\"hr-line-dashed col-lg-12\"></div>";
            		        
        }
		
    break;
    
    default:
        $result['status'] = false;
        $result['message'] = 'Неизвестное действие';
}




exit(json_encode($result));