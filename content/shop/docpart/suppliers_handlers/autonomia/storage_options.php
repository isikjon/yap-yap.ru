<?php
/**
 * Скрипт для обработки данных в личном кабинете Автоевро
 */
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

if(!(isset($request_object["login"]) && !empty($request_object["login"]))) {
  throw new Exception("Отсутствует Логин для подключения к поставщику.");
}
if(!(isset($request_object["password"]) && !empty($request_object["password"]))) {
  throw new Exception("Отсутствует Пароль для подключения к поставщику.");
}

/*****Учетные данные*****/
$login = $request_object["login"];
$password = $request_object["password"];
/*****Учетные данные*****/

//Авторизация

$auth_fields = array(
  'login' => $login,
  'password' => $password
);

$auth_field_string = json_encode($auth_fields);

$ch = curl_init(); 
curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/User/authenticate");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $auth_field_string);
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

$response = curl_exec( $ch );
$curl_result = json_decode($response, true);

if(!empty($curl_result['tokenValue'])) {
    $token = $curl_result['tokenValue'];
}
else
{
    throw new Exception("Не удалось получить токен.");
}

switch($request_object['action']) {
    case 'get_data':
        try
        {
       
            //Получаем список доставок
            $headers = [
                'Content-type: application/json',
                'Authorization: Bearer '.$token,
            ];

            $ch = curl_init(); 
            curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/DeliveryItem/getList");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            $response = curl_exec( $ch );

            $response = json_decode($response);

            if (isset($response))
            {
                $result["data"]["delivery_item"] = $response;
            }
            else
            {
                throw new Exception("Ошибка получения адреса");
            }

            $ch = curl_init(); 
            curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/Dictionary/getDeliveryTypeList");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            $response = curl_exec( $ch );

            $response = json_decode($response);

            if (isset($response))
            {
                $result["data"]["delivery_type"] = $response;
            }
            else
            {
                throw new Exception("Ошибка получения адреса");
            }

        }
        catch (Exception $e)
        {
            $result['status'] = false;
            $result['message'] = "Ошибка: " . $e->getMessage();
        }
        //Формируем ответ для вывода
        if($result['status'])
        {
            $connection_options = isset($request_object["connection_options"]) ? $request_object["connection_options"] : array();

            $result['html'] = "<div class=\"hpanel\">
        		<div class=\"panel-heading hbuilt\">
        			Настройки Автономия Личный кабинет
        		</div>
        		<div class=\"panel-body\">";

            $address = array();
            if(!empty($result['data']['delivery_item']))
            {
                $address = $result['data']['delivery_item'];

            }

            if(!empty($address))
            {
                $result['html'] .= "<div class=\"form-group\">
                                <label class=\"col-lg-6 control-label\">Адрес доставки</label>
                                <div class=\"col-lg-6\">
                                     <select class=\"form-control\" id=\"delivery_item\">
                                        <option value=\"\">Не выбран</option>";
                foreach($address->deliveryItems as $address_item) {
                    $delivery_item_name = $address_item->address;
                    $is_selected = false;
                    if(!empty($connection_options) && isset($connection_options['delivery_item']) && $connection_options['delivery_item'] == $address_item->deliveryItemId) $is_selected = true;
                    $selected = $is_selected ? 'selected' : '' ;
                    $result['html'] .= "<option value=\"" . $address_item->deliveryItemId . "\" " . $selected . ">" . $delivery_item_name . "</option>";
                }

                $result['html'] .= "</select>
                        </div>
                    </div>
                    <div class=\"hr-line-dashed col-lg-12\"></div>";

            }

            $delivery_types = array();
            if(!empty($result['data']['delivery_type']))
            {
                $delivery_types = $result['data']['delivery_type'];
            }

            if(!empty($delivery_types))
            {
                $result['html'] .= "<div class=\"form-group\">
                                <label class=\"col-lg-6 control-label\">Тип доставки</label>
                                <div class=\"col-lg-6\">
                                     <select class=\"form-control\" id=\"delivery_type\">
                                        <option value=\"\">Не выбран</option>";
                foreach($delivery_types->deliveryTypeList as $delivery_type_item) {
                    $delivery_type_item_name = $delivery_type_item->name;
                    $is_selected = false;
                    if(!empty($connection_options) && isset($connection_options['delivery_type']) && $connection_options['delivery_type'] == $delivery_type_item->deliveryTypeId) $is_selected = true;
                    $selected = $is_selected ? 'selected' : '' ;
                    $result['html'] .= "<option value=\"" . $delivery_type_item->deliveryTypeId . "\" " . $selected . ">" . $delivery_type_item_name . "</option>";
                }

                $result['html'] .= "</select>
                        </div>
                    </div>
                    <div class=\"hr-line-dashed col-lg-12\"></div>";

            }

        }
        else
        {

            $result['html'] = "<div class=\"hpanel\">
        		<div class=\"panel-heading hbuilt\">
        			Настройки Автономия Личный кабинет
        		</div>
        		<div class=\"panel-body\"><div class=\"alert alert-danger\">" . $result['message'] . "</div></div>
        	</div>";
        }

        break;
    case 'get_statuses':
        
            try
            {
                //Получаем список доставок
                $headers = [
                    'Content-type: application/json',
                    'Authorization: Bearer '.$token,
                ];

                $ch = curl_init(); 
                curl_setopt($ch, CURLOPT_URL, "https://api.autonomia.pro/Api/Dictionary/getPositionStatusList");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); // отключение сертификата
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE); // отключение сертификата
                curl_setopt($ch, CURLOPT_HEADER, 0);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                $response = curl_exec( $ch );

                $response = json_decode($response, true);

            }
            catch (Exception $e)//Не можем создать клиент SOAP
            {
                $result['status'] = false;
            	$result['message'] = "Ошибка: " . $e->getMessage();
            }
            
            //Формируем ответ для вывода
            if(!empty($response['statusList'])) {
               
                               $curl_result_data = $response['statusList'];
                
                $result['html'] = "<div class=\"hpanel panel-collapse\">
            		<div class=\"panel-heading hbuilt\">
            			Статусы поставщика Autonomia
            			<div class=\"panel-tools\"><a class=\"showhide\"><i class=\"fa fa-chevron-down\" style=\"color:#000;\"></i></a></div>
            		</div>
            		<div class=\"panel-body\" style=\"display: none;\">
            		    <table class=\"table\" style=\"\"><tbody>
            		        <tr>
            		            <td style=\"font-weight: 600;\">Наименование статуса</td>
            		            <td style=\"font-weight: 600;\">Код статуса</td>
            		        </tr>";
            		
                    foreach($curl_result_data as $status_one) {
                        
                        $result['html'] .= "<tr>
                            		            <td style=\"\">" .$status_one['statusName']. "</td>
                            		            <td style=\"\">" .$status_one['statusId']. "</td>
                            		        </tr>";
                    }

        	    $result['html'] .= "</tbody></table></div></div>";
    
                
            } else {
                
                $result['html'] = "<div class=\"hpanel\">
            		<div class=\"panel-heading hbuilt\">
            			Статусы Autonomia
            		</div>
            		<div class=\"panel-body\"><div class=\"alert alert-danger\">" . $result['message'] . "</div></div>
            	</div>";
            	
            }
        
            break;
    default:
        $result['status'] = false;
        $result['message'] = 'Неизвестное действие';
}

exit(json_encode($result));