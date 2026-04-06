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
		include_once "profiledto.php";
		$profile_dto=new profiledto();
		$user_id = $_SESSION['userid'];
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$profile_service = $service_factory->get_profile_service();		
		$profile_dto->set_id($user_id);			
		$profile_dto = $profile_service->view_profile($profile_dto);		
		$request->setAttribute("profile",$profile_dto);
		$_REQUEST['set_inc'] = 'profile';
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('home');
	}

	function update(&$mapping,&$form,&$request,&$response) {		
		include_once "profiledto.php";
		$profile_dto=new profiledto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$profile_service = $service_factory->get_profile_service();		
		$profile_dto->set_id($form->getid());
		$profile_dto->set_user_name($form->getuser_name());
		$profile_dto->set_password($form->getpassword());
		$profile_dto->set_company($form->getcompany());
		$profile_dto->set_email($form->getemail());
		$profile_dto->set_phone($form->getphone());
		$profile_dto->set_fax($form->getfax());
		$result = $profile_service->update_profile($profile_dto); 				
		$service_factory->commit_txn();
		$message="<b>Profile  has been  updated successfully.</b>";
		$request->setAttribute("message",$message);
		$_REQUEST['set_inc'] = 'default';
		return $mapping->findForwardConfig('home');
	}


	

}
?>