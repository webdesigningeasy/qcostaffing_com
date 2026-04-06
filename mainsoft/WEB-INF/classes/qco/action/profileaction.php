<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'profileservice.php';
include_once 'profiledto.php';

class profileaction extends frameaction { 

	function home(&$mapping,&$form,&$request,&$response) {		
	
		return $mapping->findForwardConfig('default');
	}

	function view(&$mapping,&$form,&$request,&$response) {		
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$profile_service = $service_factory->get_profile_service();		
			
		//$profile_dto = $profile_service->view_profile($profile_dto);		
		$profile_dto = $profile_service->view_profile_new();		
		$request->setAttribute("profile", $profile_dto);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('profile');
	}

	function update(&$mapping,&$form,&$request,&$response) {		
		if (isset($_POST["id"], $_POST["user_name"], $_POST["password"], $_POST["company"], $_POST["email"], $_POST["submit"])){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$profile_service = $service_factory->get_profile_service();				
			$profile_service->update_profile_new(); 				
			$service_factory->commit_txn();
		}
		$message="<b>Profile  has been  updated successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('default');
	}


	

}
?>