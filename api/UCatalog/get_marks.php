<?php
// Mарки транспортных средств
defined('_UCatalog_') or die('No access');

if(${'type_show_'.$request_object['type']}){
	// Получаем данные из сохраненного лога
	if(file_exists($_SERVER["DOCUMENT_ROOT"]."/api/UCatalog/tmp_".$request_object['type'].".json")){
		$json = file_get_contents($_SERVER["DOCUMENT_ROOT"]."/api/UCatalog/tmp_".$request_object['type'].".json");
		$tmp_log = json_decode($json, true);
		
		if( !empty($tmp_log['timestamp']) && !empty($tmp_log['data_array']) ){
			if( (time() - $tmp_log['timestamp']) < (3600 * 24) ){
				$data_array = $tmp_log['data_array'];
			}
		}
	}

	// Получаем данные от API
	if(empty($data_array)){
		$postdata = array();
		$postdata['method'] = 'get_marks';
		$postdata['type'] = $request_object['type'];
		
		$curl_result = u_curl($postdata);
		
		$result = json_decode($curl_result, true);
		
		if($result['status'] === true){
			$data_array = $result['marks'];
			
			$f = fopen($_SERVER["DOCUMENT_ROOT"]."/api/UCatalog/tmp_".$request_object['type'].".json", "w");
			fwrite($f, json_encode(array('timestamp'=>time(), 'date'=>date('d.m.Y H:i'), 'data_array'=>$data_array)));
		}
	}
}

// Формируем HTML
if(!empty($data_array)){
	ob_start();
	?>
	
	<div class="row">
		
		<?php
		$popular_flag = false;
		$letters = array();
		foreach($data_array as $marka)
		{
			$marka["caption"] = trim($marka["caption"]);
			if( in_arra