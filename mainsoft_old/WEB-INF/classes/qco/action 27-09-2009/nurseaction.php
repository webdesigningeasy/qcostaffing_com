<?
session_start();
include_once 'servicefactory.php';
include_once 'Action.php';
include_once 'frameaction.php';
include_once 'registerservice.php';

class nurseaction extends frameaction {

	function home (&$mapping, &$form, &$request, &$response) {
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();
		$form = $service->select_nurses($form);
		$request->setAttribute("form",$form);
		return $mapping->findForwardConfig('home');
	}

	function detail (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();

			$form = $service->select_by_id($form);
			$request->setAttribute("form",$form);
			return $mapping->findForwardConfig('detail_nurse');
		}
	}

	function view (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();

			$form = $service->select_by_id($form);
			$request->setAttribute("form",$form);
			
			return $mapping->findForwardConfig('register');
		}
	}

	function update (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();
			$form->setlicense_body(stripslashes($form->getlicense_body().'</td></tr></table>'));
			$form->seteducation_body(stripslashes($form->geteducation_body().'</td></tr></table>'));
			$form->setwork_body(stripslashes($form->getwork_body().'</td></tr></table>'));
			$form->setref_body(stripslashes($form->getref_body().'</td></tr></table>'));
			
			
			$availabel_dutytime = "";
			$dutytime = $form->getavailable_dutytime();
			
			for ($i=0; $i<count($dutytime); $i++){
				$availabel_dutytime .= $dutytime[$i].'|';
			}
			$form->setavailable_dutytime($availabel_dutytime);
			
			$available_duty = "";
			$duty = $form->getavailable_duty();
			for ($i=0; $i<count($duty); $i++){
				$available_duty .= $duty[$i].'|';
			}
			$form->setavailable_duty($available_duty);

			$disciplines = "";
			$disciplines1 = $form->getdisciplines();
			for ($i=0; $i<count($disciplines1); $i++){
				if (isset($disciplines1[$i]))
				$disciplines .= $disciplines1[$i].'|';
			}
			$form->setdisciplines($disciplines);


			$service->update_profile($form);
			$form = $service->select_nurses($form);
			$request->setAttribute("form",$form);
			$_REQUEST["message"] = "This account has been updated !";
			return $mapping->findForwardConfig('home');
		}
	}

	function save (&$mapping, &$form, &$request, &$response) {
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!="" && isset($_REQUEST["active"]) && ($_REQUEST["active"]=="Y" || $_REQUEST["active"]=="N")){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();
			$action = $_REQUEST["active"];
			$service->activate($form, $action);
			$form = $service->select_nurses($form);
			$request->setAttribute("form",$form);
			$_REQUEST["message"] = "This account has been updated !";
			return $mapping->findForwardConfig('home');
		}
	}

	function delete (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();			
			$service->delete_nurse($form);
			$form = $service->select_nurses($form);
			$request->setAttribute("form",$form);
			$_REQUEST["message"] = "This account has been updated !";
			return $mapping->findForwardConfig('home');
		}
	}

	function insert (&$mapping, &$form, &$request, &$response) {
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();
		$form->setuserid($_SESSION['nurse_login_sessionid']);
		$result = $service->check_password($form);
		
		if ($result){
			$service->change_password($form);
			$_REQUEST["success"] = "success";
			$_REQUEST["message"] = "Your password password has been changed !";
			if (isset($_SESSION['nurse_login_sessionid']))
				unset($_SESSION['nurse_login_sessionid']);
		}
		else{
			$_REQUEST["message"] = "Your password doesn't match !";
		}
		$request->setAttribute("form",$form);
		return $mapping->findForwardConfig('home');
		
		$service_factory->commit_txn();
	}
}
?>