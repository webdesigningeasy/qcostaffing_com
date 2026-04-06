<?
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
		$result = $service->select_result_byuid($uid);
		$request->setAttribute("cfacility",$cfacility);
		$request->setAttribute("tutorial",$tutorial);
		$request->setAttribute("result",$result);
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
				$result[$i] = $service->report($form);				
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

	}

}
?>