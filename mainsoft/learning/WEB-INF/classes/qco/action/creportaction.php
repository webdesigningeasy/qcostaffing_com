<?
set_time_limit(120);
include_once 'servicefactory.php';
include_once 'clientmainaction.php';
include_once "creportservice.php";

class creportaction extends clientmainaction {

	function home(&$mapping,&$form,&$request,&$response) {
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$uid = $_SESSION['client_id_sessionid'];
		$service = $service_factory->get_creport_service();
		$form->setid($_SESSION['client_fid']);
		
		$cfacility = $service->select_cfacility_by_id($form);
//		$tutorial = $service->select_by_fid($form);
		$tutorial = $service->select_group_byfid();
		$manager_email = $service->manager_email();
		$result = $service->select_result_byuid($uid);
		$request->setAttribute("cfacility",$cfacility);
		$request->setAttribute("tutorial",$tutorial);
		$request->setAttribute("result",$result);
		$request->setAttribute("manager_email", $manager_email);
		$service_factory->commit_txn();		
		return $mapping->findForwardConfig('home');
	}

	function insert(&$mapping,&$form,&$request,&$response) {
		if ($form->getdue_date() && $form->getid() && isset($_REQUEST['group'])){
			$gid = $_REQUEST['group'];
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_creport_service();
			$id_array = $form->getid();
			for ($i=0; $i<count($id_array); $i++){				
				$form->setid($id_array[$i]);
				$result[$i] = $service->report($form, $gid);				
			}
			
			$form->setid($_SESSION['client_fid']);
//			$tutorial = $service->select_by_fid($form);
			$request->setAttribute("tutorial", $gid);

			$request->setAttribute("due_date", $form->getdue_date());
			$request->setAttribute("result", $result);
			
			$service_factory->commit_txn();			
			return $mapping->findForwardConfig('report');
		}else{
			$this->home($mapping, $form, $request, $response);
			return $mapping->findForwardConfig('home');
		}
	}

	function save(&$mapping,&$form,&$request,&$response) {
		if (isset($_REQUEST['start_date']) && $_REQUEST['start_date']!='' && isset($_REQUEST['end_date']) && $_REQUEST['end_date']!=''){
			$start_date = $_REQUEST['start_date'];
			$end_date = $_REQUEST['end_date'];
			$fid = $_SESSION['client_fid'];
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_creport_service();
			$array = $service->passed_user($form, $fid, $start_date, $end_date);
			$request->setAttribute("array", $array);
			$service_factory->commit_txn();
			return $mapping->findForwardConfig('user_report');
		}
	}


	function detail(&$mapping,&$form,&$request,&$response) {
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$uid = $_SESSION['client_id_sessionid'];
		$service = $service_factory->get_creport_service();
		$form->setid($_SESSION['client_fid']);

		$cfacility = $service->select_cfacility_by_id($form);
		$tutorial = $service->select_group_byfid();

		$request->setAttribute("cfacility",$cfacility);
		$request->setAttribute("tutorial",$tutorial);
		$service_factory->commit_txn();		

		return $mapping->findForwardConfig('user_report_home');
	}

	function update(&$mapping,&$form,&$request,&$response) {		
		if (isset($_REQUEST['uid']) && $_REQUEST['uid']!='' && isset($_REQUEST['group']) && $_REQUEST['group']!=''){
			include_once "ctutorialservice.php";
			include_once 'tutorialform.php';

			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$uid = $_REQUEST['uid'];

			$tutorial_service = $service_factory->get_ctutorial_service();
			$tutorial_form = new tutorialform();
//			$tutorial = $tutorial_service->select_by_fid($tutorial_form);
			for ($i=0; $i<count($uid); $i++){
				$result[$i] = $tutorial_service->select_result_byuid($uid[$i]);
				$profile[$i] = $tutorial_service->select_profile_byuid($uid[$i]);
			}
			$tutorial			= $_REQUEST['group'];
			$request->setAttribute("tutorial",$tutorial);
			$request->setAttribute("result",$result);
			$request->setAttribute("profile",$profile);

			$service_factory->commit_txn();		
			return $mapping->findForwardConfig('user_report_detail');
		}
	}
	
	function delete(&$mapping,&$form,&$request,&$response) {
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$creport_service = $service_factory->get_creport_service();
		$creport_service->update_groups_user_byfid();
		$getAllGroupByFid = $creport_service->getAllGroupByFid();
		$getAllUsersByFid = $creport_service->getAllUsersByFid();
		$service_factory->commit_txn();
		
		$colspan = (count($getAllGroupByFid) + 3);

		$headColumn = $groupRowsColumn = '';
		for ($j=0; $j<count($getAllGroupByFid); $j++){
			$headColumn .= '<td class="subtitle" ><nobr><B>'.$getAllGroupByFid[$j]["gname"].'</B></nobr></td>';
			//$groupRowsColumn .= '<td>'.$getAllGroupByFid[$j]["gname"].'</td>';
		}

		$rowsColumn = '';
		for ($i=0; $i<count($getAllUsersByFid); $i++){

			$groupRowsColumn = '';
			for ($j=0; $j<count($getAllGroupByFid); $j++){
				$exists = $creport_service->checkGroup($getAllUsersByFid[$i]["id"], $getAllGroupByFid[$j]["gid"]);
				if ($exists){
					$cdate = ($exists[0]["completed"] == "C" && $exists[0]["cdate"]!="" && $exists[0]["cdate"]!="0000-00-00") ? date("m-d-Y", strtotime($exists[0]["cdate"])) : "";
				}
				else{
					$cdate = "N/A";
				}
				$groupRowsColumn .= '<td align="center">'.$cdate.'</td>';
			}
			$rowsColumn .= '<tr class="forms">
				<td>'.$getAllUsersByFid[$i]["fname"].'</td>
				<td>'.$getAllUsersByFid[$i]["lname"].'</td>
				<td>'.$getAllUsersByFid[$i]["active"].'</td>';
			
			$rowsColumn .= $groupRowsColumn.'</tr>';			
		}
		//echo "<pre>";var_dump($rowsColumn);
		if ($rowsColumn == ""){
			$rowsColumn = '<tr class="forms"><td colspan="'.$colspan.'"><FONT COLOR="red">No record found.</FONT></td></tr>';
		}
		$str = '
		<table cellspacing="0" cellpadding="0" width="98%" style="border-collapse:collapse;" border="1">	
			<tr class="forms">
				<td class="subtitle" ><nobr> <B>First Name</B></nobr></td>
				<td class="subtitle" ><nobr> <B>Last Name</B></nobr></td>
				<td class="subtitle" ><nobr> <B>Active</B></nobr></td>
				'.$headColumn.'
			</tr>
			'.$rowsColumn.'
		</table>
		';
		$request->setAttribute("result",$str);
		return $mapping->findForwardConfig('user_report_group');
	}

}
?>