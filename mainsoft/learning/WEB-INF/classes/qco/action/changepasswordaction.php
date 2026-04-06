<?
include_once 'servicefactory.php';
include_once 'Action.php';
include_once 'mainaction.php';
include_once 'registerservice.php';

class changepasswordaction extends mainaction {

	
	function home (&$mapping, &$form, &$request, &$response) {
		if (!isset($_SESSION['nurse_login_sessionid'])){
			header("location:main.php?do=index&action=home");
		}

		$request->setAttribute("form",$form);
		return $mapping->findForwardConfig('home');
	}

	function insert (&$mapping, &$form, &$request, &$response) {
		
		if (!isset($_SESSION['nurse_login_sessionid'])){
			header("location:main.php?do=index&action=home");
		}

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