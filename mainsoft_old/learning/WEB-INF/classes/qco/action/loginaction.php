<?
session_start();

include_once 'servicefactory.php';
include_once 'Action.php';

class loginaction extends Action {

	function execute (&$mapping, &$form, &$request, &$response) {

		include_once 'loginservice.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$login_service = $service_factory->get_login_service();

		if (isset($_REQUEST['action']) && $_REQUEST['action']=='fadmin' && isset($_REQUEST['userid']) && isset($_REQUEST['password1'])){

			$login = $login_service->login_check_facility(); 		
			
			if($login) {
				$service_factory->commit_txn();
				return $mapping->findForwardConfig('home');
			}else{
				$_REQUEST['facililty_message'] = "Invlaid login try again!!!";
				$service_factory->commit_txn();
				return $mapping->findForwardConfig('index');
			}
		}else{
			include_once 'logindto.php'; 
			$login_dto = new logindto();	  
			$login_dto->set_user_id($form->getuser_id());
			$login_dto->set_password($form->getpassword());				
			$login_dto_obj = $login_service->login_check($login_dto); 		

			if($login_dto_obj->get_id()) {
				
				$user_id = $login_dto_obj->get_id();
				$user_name= $login_dto_obj->get_user_id();
				$_SESSION['userid'] = $user_id;
				$_SESSION['username']=$user_name;
				$service_factory->commit_txn();
				return $mapping->findForwardConfig('home');
			}
			else
			{
				$_REQUEST['message'] ="Invlaid login try again!!!";
				$service_factory->commit_txn();
				return $mapping->findForwardConfig('index');
			}
		}
	}	
}
?>