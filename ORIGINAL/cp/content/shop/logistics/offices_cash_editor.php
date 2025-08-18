<?php
/**
 * Страница управления - Коды операций для shop_offices_cash
 * 
 * Данная страница предназначена для создания приходных / расходных наименований для операций в разделе Наличные магазина
*/

defined('_ASTEXE_') or die('No access');



//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );

//Проверяем право менеджера
if( ! DP_User::isAdmin() )
{
	$result["status"] = false;
	$result["message"] = "Forbidden";
	$result["code"] = 501;
	exit(json_encode($result));//Вообще не является администратором бэкенда
}

//Менеджер
$user_session = DP_User::getAdminSession();
$manager_id = DP_User::getAdminId();

//Получаем список магазинов в которых данный пользователь указан в качестве менеджера
$manager_offices_list = array();
$query = $db_link->prepare('SELECT `id`, `caption` FROM `shop_offices` WHERE `users` LIKE ?;');
$query->execute( array('%"'.$manager_id.'"%') );
while($row = $query->fetch(PDO::FETCH_ASSOC)){
	$manager_offices_list[$row['id']] = $row;
}



if( ! empty($_POST["action"]) )
{
	// -------------------------------------------------------------------------------
	//Защита от CSRF-атак
	require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/stop_csrf.php");
	// -------------------------------------------------------------------------------
	
	$office_id = ((int) $_POST['office_id']);
	
	if( ! isset($manager_offices_list[$office_id]) )
	{
		$location_url = '/'.$DP_Config->backend_dir.'/shop/cash';
		?>
		<script>
			location="<?=$location_url?>&error_message=<?php echo urlencode('Нет магазина, либо вы не указаны в качестве менеджера.'); ?>";
		</script>
		<?php
		exit;
	}
	else
	{
		
		switch($_POST["action"]){
			case 'add' :
				if( (int)$_POST["income"] > 0 ){
					$income = 1;
				}else{
					$income = 0;
				}
				$name = trim($_POST["name"]);
				$name = htmlentities(str_replace(array("\"", "\\", "'", "\n", "\r", "\t"), "", $name), ENT_QUOTES, "UTF-8");
				
				$query = $db_link->prepare('SELECT `id` FROM `shop_offices_cash_codes` WHERE `income` = ? AND `name` = ? AND `office_id` = ?;');
				$query->execute( array($income, $name, $office_id) );
				$row = $query->fetch(PDO::FETCH_ASSOC);
				if(!empty($row))
				{
					$location_url = '/'.$DP_Config->backend_dir.'/shop/cash/operations_editor?office_id='.$office_id;
					?>
					<script>
						location="<?=$location_url?>&error_message=<?php echo urlencode('Операция с таким названием уже существует.'); ?>";
					</script>
					<?php
					exit;
				}
				else
				{
					if( $db_link->prepare('INSERT INTO `shop_offices_cash_codes` (`id`, `income`, `name`, `office_id`) VALUES (NULL, ?, ?, ?);')->execute( array($income, $name, $office_id) ) != true )
					{
						$location_url = '/'.$DP_Config->backend_dir.'/shop/cash/operations_editor?office_id='.$office_id;
						?>
						<script>
							location="<?=$location_url?>&error_message=<?php echo urlencode('Не удалось добавить данные.'); ?>";
						</script>
						<?php
						exit;
					}
					else
					{
						$location_url = '/'.$DP_Config->backend_dir.'/shop/cash/operations_editor?office_id='.$office_id;
						?>
						<script>
							location="<?=$location_url?>&success_message=<?php echo urlencode('Запись добавлена.'); ?>";
						</script>
						<?php
						exit;
					}
				}
			break;
			case 'del' :
				$id = (int) trim($_POST["id"]);
				
				$query = $db_link->prepare('SELECT `id` FROM `shop_offices_cash_codes` WHERE `id` = ? AND `office_id` = ?;');
				$query->execute( array($id, $office_id) );
				$row = $query->fetch(PDO::FETCH_ASSOC);
				if(empty($row))
				{
					$location_url = '/'.$DP_Config->backend_dir.'/shop/cash/operations_editor?office_id='.$office_id;
					?>
					<script>
						location="<?=$location_url?>&error_message=<?php echo urlencode('Операция не существует.'); ?>";
					</script>
					<?php
					exit;
				}
				else
				{
					$query = $db_link->prepare('SELECT `id` FROM `shop_offices_cash` WHERE `operation_code` = ?;');
					$query->execute( array($id) );
					$row = $query->fetch(PDO::FETCH_ASSOC);
					if(!empty($row))
					{
						$location_url = '/'.$DP_Config->backend_dir.'/shop/cash/operations_editor?office_id='.$office_id;
						?>
						<script>
							location="<?=$location_url?>&error_message=<?php echo urlencode('Наименование связано с созданной финансовой операцией. Удалить невозможно.'); ?>";
						</script>
						<?php
						exit;
					}else{
						if( $db_link->prepare('DELETE FROM `shop_offices_cash_codes` WHERE `id` = ?;')->execute( array($id) ) != true )
						{
							$location_url = '/'.$DP_Config->backend_dir.'/shop/cash/operations_editor?office_id='.$office_id;
							?>
							<script>
								location="<?=$location_url?>&error_message=<?php echo urlencode('Не удалось удалить данные.'); ?>";
							</script>
							<?php
							exit;
						}
						else
						{
							$location_url = '/'.$DP_Config->backend_dir.'/shop/cash/operations_editor?office_id='.$office_id;
							?>
							<script>
								location="<?=$location_url?>&success_message=<?php echo urlencode('Запись удалена.'); ?>";
							</script>
							<?php
							exit;
						}
					}
				}
			break;
			default :
				$location_url = '/'.$DP_Config->backend_dir.'/shop/cash';
				?>
				<script>
					location="<?=$location_url?>&error_message=<?php echo urlencode('Неизвестная операция.'); ?>";
				</script>
				<?php
				exit;
			break;
		}
		
	}
}
else//Действий нет - выводим страницу
{
	require_once("content/control/actions_alert.php");//Вывод сообщений о результатах действий

	
	
	//Выбран ли магазина
	if( ((int) $_GET['office_id']) > 0 )
	{
		if( ! isset($manager_offices_list[$_GET['office_id']]) ){
			echo 'Нет магазина, либо вы не указаны в качестве менеджера.';
		}
		else
		{
			$office_id = ((int) $_GET['office_id']);
		?>
			
			<div class="col-lg-12">
				<div class="hpanel">
					<div class="panel-heading hbuilt">
						Действия
					</div>
					<div class="panel-body">
						
						<?php
						print_backend_button(array('background_color'=>'#b9babb', 'fontawesome_class'=>'fas fa-chevron-left', 'caption'=>'Назад', 'url'=>$DP_Config->domain_path.$DP_Config->backend_dir.'/shop/cash?office_id='.$office_id));
						?>
						<a class="panel_a" href="/<?php echo $DP_Config->backend_dir?>">
							<div class="panel_a_img" style="background: url('/<?php echo $DP_Config->backend_dir; ?>/templates/<?php echo $DP_Template->name; ?>/images/power_off.png') 0 0 no-repeat;"></div>
							<div class="panel_a_caption">Выход</div>
						</a>
					</div>
				</div>
			</div>
			
			<div class="col-lg-6">
				<div class="hpanel">
					<div class="panel-heading hbuilt">
						Приходные операции магазина ID <?php echo $office_id; ?>
					</div>
					<div class="panel-body">
						<div class="table-responsive">
							<table cellpadding="1" cellspacing="1" class="table table-condensed table-striped">
								<thead> 
									<tr style="background:#edf1c8;">
										<th>Название</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="2">
											<form method="POST">
												<input type="hidden" name="office_id" value="<?php echo $office_id; ?>" />
												<input type="hidden" name="action" value="add" />
												<input type="hidden" name="income" value="1" />
												<input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
												<div class="input-group" style="margin-bottom: 30px; margin-top: 10px;">
													<input value="" type="text" class="form-control" placeholder="Название операции" name="name" />
													<span class="input-group-btn">
														<button class="btn btn-ar btn-success" type="submit">Создать</button>
													</span>
												</div>
											</form>
										</td>
									</tr>
									<?php
									$query = $db_link->prepare('SELECT * FROM `shop_offices_cash_codes` WHERE `income` = 1 AND `office_id` = ?;');
									$query->execute( array($office_id) );
									while($row = $query->fetch(PDO::FETCH_ASSOC))
									{
									?>
										<tr>
											<td><?php echo $row["name"]; ?></td>
											<td class="text-right"><a onClick="del_cash_codes(<?php echo $row['id']; ?>);" class="btn btn-xs btn-danger">Удалить</a></td>
										</tr>
									<?php
									}//foreach
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			
			
			
			<div class="col-lg-6">
				<div class="hpanel">
					<div class="panel-heading hbuilt">
						Расходные операции магазина ID <?php echo $office_id; ?>
					</div>
					<div class="panel-body">
						<div class="table-responsive">
							<table cellpadding="1" cellspacing="1" class="table table-condensed table-striped">
								<thead> 
									<tr style="background:#f7d9d7;">
										<th>Название</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td colspan="2">
											<form method="POST">
												<input type="hidden" name="office_id" value="<?php echo $office_id; ?>" />
												<input type="hidden" name="action" value="add" />
												<input type="hidden" name="income" value="0" />
												<input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
												<div class="input-group" style="margin-bottom: 30px; margin-top: 10px;">
													<input value="" type="text" class="form-control" placeholder="Название операции" name="name" />
													<span class="input-group-btn">
														<button class="btn btn-ar btn-success" type="submit">Создать</button>
													</span>
												</div>
											</form>
										</td>
									</tr>
									<?php
									$query = $db_link->prepare('SELECT * FROM `shop_offices_cash_codes` WHERE `income` = 0 AND `office_id` = ?;');
									$query->execute( array($office_id) );
									while($row = $query->fetch(PDO::FETCH_ASSOC))
									{
									?>
										<tr>
											<td><?php echo $row["name"]; ?></td>
											<td class="text-right"><a onClick="del_cash_codes(<?php echo $row['id']; ?>);" class="btn btn-xs btn-danger">Удалить</a></td>
										</tr>
									<?php
									}//foreach
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			
			
			
			<form id="del_form" name="del_form" method="POST" class="hidden">
				<input type="hidden" name="office_id" value="<?php echo $office_id; ?>" />
				<input type="hidden" name="action" value="del" />
				<input type="hidden" id="code_id_del" name="id" value="" />
				<input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
			</form>
			<script>
			function del_cash_codes(id){
				if( !confirm("Наименование операции будет удалено только при условии что нет созданных операций с данным наименованием. Продолжить?") )
				{
					return;
				}
				document.getElementById('code_id_del').value = id;
				document.forms["del_form"].submit();
			}
			</script>
			
		<?php
		}
	}
	else
	{
		//Отображаем список магазинов для которых данный пользователь является менеджером
		
		if( empty($manager_offices_list) )
		{
			echo 'Нет магазина, для которого вы указаны в качестве менеджера.';
		}
		else
		{
			echo 'Не выбран магазин, для которого вы указаны в качестве менеджера.';
		}
	}
}
?>