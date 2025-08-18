<?php
/**
 * Скрипт для обработки различных операций над таблицей
*/

ini_set('display_errors', 0);
header('Content-Type: application/json;charset=utf-8;');



// FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF

// формируем пагинацию
// $all 		= количество постов в категории (определяем количество постов в базе данных)
// $lim 		= количество постов, размещаемых на одной странице
// $prev 		= количество отображаемых ссылок до и после номера текущей страницы
// $curr_link 	= номер текущей страницы (получаем из URL)
// $curr_css 	= css-стиль для ссылки на "текущую (активную)" страницу
// $link 		= часть адреса, используемый для формирования линков на другие страницы
function pagination($all, $lim, $prev, $curr_link, $curr_css, $link)
{
    $html = '';
	// осуществляем проверку, чтобы выводимые первая и последняя страницы
    // не вышли за границы нумерации
    $first = $curr_link - $prev;
    if ($first < 1) $first = 1;
    $last = $curr_link + $prev;
    if ($last > ceil($all/$lim)) $last = ceil($all/$lim);
 
    // начало вывода нумерации
    // выводим первую страницу
    $y = 1;
    if ($first > 1) $html .= "<a onclick='go_to_page({$y})'>1</a>";
    // Если текущая страница далеко от 1-й (>10), то часть предыдущих страниц
    // скрываем троеточием
    // Если текущая страница имеет номер до 10, то выводим все номера
    // перед заданным диапазоном без скрытия
	// $prev
    $y = $first - 1;
    if ($first > $prev) {
        $html .= "<a onclick='go_to_page({$y})'>...</a>";
    } else {
        for($i = 2;$i < $first;$i++){
            $html .=  "<a onclick='go_to_page({$y})'>$i</a>";
        }
    }
    // отображаем заданный диапазон: текущая страница +-$prev
    for($i = $first;$i < $last + 1;$i++){
        // если выводится текущая страница, то ей назначается особый стиль css
        if($i == $curr_link) {
			$html .= '<a class="'.$curr_css.'">'. $i .'</a>';
        } else {
            $alink = "<a onclick='go_to_page(";
            if($i != 1) $alink .= "{$i}";
            $alink .= ")'>$i</a>";
            $html .= $alink;
        }
    }
    $y = $last + 1;
    // часть страниц скрываем троеточием
    if ($last < ceil($all / $lim) && ceil($all / $lim) - $last > 2) $html .=  "<a onclick='go_to_page({$y})'>...</a>";
    // выводим последнюю страницу
    $e = ceil($all / $lim);
    if ($last < ceil($all / $lim)) $html .=  "<a onclick='go_to_page({$e})'>$e</a>";
	
	return $html;
}



// ------------------------------------------------------------



// Формируем SQL строку WHERE для фильтрации таблицы
function get_where()
{
	global $request_object, $where, $binding_values;
		
		//Артикул
		$article = trim(urldecode($request_object['article']));
		if($article !== '')
		{
			if($where != ''){
				$where .= ' AND ';
			}
			// Точное совпадение
			if($request_object['exact'] == 1){
				$where .= " (`uniqid` = ?) ";
				array_push($binding_values, $article);
			}else{
				$where .= " (`uniqid` LIKE ?) ";
				array_push($binding_values, '%'.$article.'%');
			}
		}
		
		//Объем
		if($request_object['volume_from'] != 'null' && ((float)$request_object['volume_from'] > 0)){
			if($where != ''){
				$where .= ' AND ';
			}
			$where .= ' (`volume` >= ?) ';
			array_push($binding_values, (float) $request_object['volume_from']);
		}
		if($request_object['volume_before'] != 'null' && ((float)$request_object['volume_before'] > 0)){
			if($where != ''){
				$where .= ' AND ';
			}
			$where .= ' (`volume` <= ?) ';
			array_push($binding_values, (float) $request_object['volume_before']);
		}
		
		//ID
		if($request_object['id_from'] != 'null' && ((int)$request_object['id_from'] > 0)){
			if($where != ''){
				$where .= ' AND ';
			}
			$where .= ' (`id` >= ?) ';
			array_push($binding_values, (int) $request_object['id_from']);
		}
		if($request_object['id_before'] != 'null' && ((int)$request_object['id_before'] > 0)){
			if($where != ''){
				$where .= ' AND ';
			}
			$where .= ' (`id` <= ?) ';
			array_push($binding_values, (int) $request_object['id_before']);
		}
		
		//dt
		if($request_object['dt'] != '-1' && ((int)$request_object['dt'] > 0)){
			if($where != ''){
				$where .= ' AND ';
			}
			$where .= ' (`dt` = ?) ';
			array_push($binding_values, (int) $request_object['dt']);
		}
		
		
		if($where != ''){
			$where = ' WHERE ' . $where;
		}
		
	return $where;
}

// FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF



//Соединение с БД
require_once($_SERVER["DOCUMENT_ROOT"]."/config.php");
$DP_Config = new DP_Config;
try
{
	$db_link = new PDO('mysql:host='.$DP_Config->host.';dbname='.$DP_Config->db, $DP_Config->user, $DP_Config->password);
}
catch (PDOException $e) 
{
    $answer = array();
	$answer["status"] = false;
	$answer["message"] = "No DB connect";
	exit( json_encode($answer) );
}
$db_link->query("SET NAMES utf8;");



// - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // -

// -------------------------------------------------------------------------------
//Защита от CSRF-атак
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/stop_csrf.php");
// -------------------------------------------------------------------------------



//Проверяем право менеджера
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");
if( ! DP_User::isAdmin())
{
	$answer = array('status'=>false);
	exit(json_encode($answer));
}

// - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // - // -



$answer = array('status'=>false);
$request_object = json_decode($_POST['request_object'], true);



switch($request_object['action'])
{
	case 'get_table':
		/*
		$kol - количество записей для вывода
		$art - с какой записи выводить
		$total - всего записей
		$page - текущая страница
		$str_pag - количество страниц для пагинации
		*/
		// Текущая страница
		$page = (int)$request_object['page'];
		if(empty($page))
		{
			$page = 1;
		}
		
		$kol = $DP_Config->list_page_limit;//Штук на страницу
		$art = ($page * $kol) - $kol;//с какой записи выводить
		
		// -------------------------------------------------------------------------------------
		
		// Фильтр
		$where = '';
		$binding_values = array();
		get_where();
		
		// -------------------------------------------------------------------------------------
		
		//$f = fopen('log.txt', 'w');
		//fwrite($f, "SELECT COUNT(*) AS `count` FROM `marketplaces_ozon_volume` $where");
		
		// Определяем количество записей в таблице
		$res = $db_link->prepare("SELECT COUNT(*) AS `count` FROM `marketplaces_ozon_volume` $where");
		$res->execute($binding_values);
		$row = $res->fetch();
		$total = (int) $row['count']; // Всего записей	
		
		// Количество страниц для пагинации
		$str_pag = ceil($total / $kol);
		
		//Определяем текущую сортировку и обозначаем ее:
		$table_sort = null;
		if( isset($_COOKIE["table_sort_volume_ozon"]) )
		{
			$table_sort = $_COOKIE["table_sort_volume_ozon"];
		}
		$sort_field = "id";
		$sort_asc_desc = "desc";
		if($table_sort != NULL)
		{
			$table_sort = json_decode($table_sort, true);
			$sort_field = $table_sort["field"];
			$sort_asc_desc = $table_sort["asc_desc"];
		}
		
		if( strtolower($sort_asc_desc) == "asc" )
		{
			$sort_asc_desc = "asc";
		}
		else
		{
			$sort_asc_desc = "desc";
		}
		
		if( array_search($sort_field, array('id', 'uniqid', 'volume', 'dt')) === false )
		{
			$sort_field = "id";
			$sort_asc_desc = "desc";
		}
		
		// -------------------------------------------------------------------------------------
		
		$sql = "SELECT * FROM `marketplaces_ozon_volume` $where ORDER BY `$sort_field` $sort_asc_desc LIMIT $art, $kol;";		
		$query = $db_link->prepare($sql);
		$query->execute($binding_values);
		
		//$f = fopen('log.txt', 'w');
		//fwrite($f, $sql);
		
		$html = '';
		while($rov = $query->fetch() )
		{
			$html .= '
			<tr id="show_line_'. $rov['id'] .'">
				<td>'. $rov['uniqid'] .'</td>
				<td style="background: #f6f6f6;">'. $rov['volume'] .'</td>
				<td>'. $rov['id'] .'</td>
				<td>'. date("d.m.Y H:i:s", $rov['dt']) .'</td>
				<td>
					<a onclick="edit('. $rov['id'] .');" class="btn btn-sm btn-primary" title="Редактировать"><i class="fas fa-pencil-alt"></i></a>
					<a onclick="del('. $rov['id'] .');" class="btn btn-sm btn-primary" title="Удалить"><i class="fa fa-times"></i></a>
				</td>
			</tr>
			
			<tr class="hidden" id="edit_line_'. $rov['id'] .'">
				<td>
					<input class="form-control" type="text" id="article_edit_'. $rov['id'] .'" value="'. $rov['uniqid'] .'"/>
				</td>
				<td>
					<input class="form-control" type="number" id="volume_edit_'. $rov['id'] .'" value="'. $rov['volume'] .'"/>
				</td>
				<td></td>
				<td></td>
				<td>
					<a onclick="edit_save('. $rov['id'] .');" class="btn btn-sm btn-primary"><i class="fa fa-floppy-o"></i> Сохранить</a>
					<a onclick="edit_otmena('. $rov['id'] .');" class="btn btn-sm btn-primary"><i class="fa fa-chevron-left"></i> Отмена</a>
				</td>
			</tr>
			';
		}
		
		if($html != ''){
			$html = '<table class="table table_table">
					<tr>
						<th><a href="javascript:void(0);" onclick="sortTable(\'uniqid\');" id="uniqid_sorter">Артикул</a></th>
						<th><a href="javascript:void(0);" onclick="sortTable(\'volume\');" id="volume_sorter">Объем, л.</a></th>
						<th><a href="javascript:void(0);" onclick="sortTable(\'id\');" id="id_sorter">ID</a></th>
						<th><a href="javascript:void(0);" onclick="sortTable(\'dt\');" id="dt_sorter">Дата загрузки</a></th>
						<th>Действие</th>
					</tr>'. $html .'</table>';
			
			// формируем пагинацию
			$pagination = pagination($total, $kol, 3, $page, 'pagination_active', '');
			if($pagination != '<a class="pagination_active">1</a>'){
				$pagination = '<div class="panel-footer"><div class="pagination_box">'.$pagination.'</div></div>';
			}else{
				$pagination = '';
			}
			
			$html = '<div class="panel-body">'.$html.'</div>'.$pagination;
		}else{
			$html = '<div class="panel-body">Ничего не найдено</div>';
		}
		
		exit($html);
		break;
	case 'add':
		$article = strip_tags(mb_strtoupper(trim(urldecode($request_object['article'])), 'UTF-8'));
		$volume = (float) trim($request_object['volume']);
		$dt = time();
		
		if(!empty($article) && !empty($volume))
		{
			$sql = "INSERT INTO `marketplaces_ozon_volume` (`id`,`uniqid`,`volume`,`dt`) VALUES (?,?,?,?);";

			if($db_link->prepare($sql)->execute( array(NULL, $article, $volume, $dt) ))
			{
				$answer['status'] = true;
			}
		}
		break;
	case 'save':
		$id = (int) $request_object['id'];
		
		$article = strip_tags(mb_strtoupper(trim(urldecode($request_object['article'])), 'UTF-8'));
		$volume = (float) trim(urldecode($request_object['volume']));
		
		if(!empty($article) && !empty($volume))
		{
			$sql = "UPDATE `marketplaces_ozon_volume` SET `uniqid` = ?, `volume` = ? WHERE `id` = ?;";

			if($db_link->prepare($sql)->execute( array($article, $volume, $id) ))
			{
				$answer['status'] = true;
			}
		}
		break;
	case 'del':
		$id = (int) $request_object['id'];
		$sql = "DELETE FROM `marketplaces_ozon_volume` WHERE `id` = ?;";
		if($db_link->prepare($sql)->execute( array($id) ))
		{
			$answer['status'] = true;
		}
		break;
	case 'del_search':
		// Фильтр
		$where = '';
		$binding_values = array();
		get_where();
		
		$sql = "DELETE FROM `marketplaces_ozon_volume` $where LIMIT 50000;";
		do{
			$query = $db_link->prepare($sql);
			$query->execute($binding_values);
		}while($query->rowCount() > 0);
	
		$answer['status'] = true;
	break;
}
exit(json_encode($answer));
?>