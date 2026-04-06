<?
session_start();

include_once 'servicefactory.php';
include_once 'Action.php';
include_once 'registerservice.php';
include_once 'profileservice.php';
class registeraction extends Action {
	
	function execute (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST['do']) && $_REQUEST['do']=='register' && $_REQUEST['action']=='login'){
			$result = $this->login(&$mapping,&$form,&$request,&$response);
			if ($result){
				$_REQUEST['do'] = "home";
				$this->management(&$mapping,&$form,&$request,&$response);
				$_SESSION['nurse_login_sessionid'] = $result;
				return $mapping->findForwardConfig('success');
			}
			else if (isset($_REQUEST['userid'])){
				$_REQUEST['message'] = "Invalid login !";
				return $mapping->findForwardConfig('home');
			}else{
				return $mapping->findForwardConfig('home');
			}
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='register' && $_REQUEST['action']=='account'){
			
			$this->register(&$mapping,&$form,&$request,&$response);
			$this->management(&$mapping,&$form,&$request,&$response);
			return $mapping->findForwardConfig('register');
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='register' && $_REQUEST['action']=='modify'){
			if (isset($_SESSION['nurse_login_sessionid'])){
				$this->register_by_id(&$mapping,&$form,&$request,&$response);
				$this->management(&$mapping,&$form,&$request,&$response);
				return $mapping->findForwardConfig('register');
			}else{
				return $mapping->findForwardConfig('home');
			}
		}


		if (isset($_REQUEST['do']) && $_REQUEST['do']=='register' && $_REQUEST['action']=='insert'){
				$this->management(&$mapping,&$form,&$request,&$response);
				$result = $this->register(&$mapping,&$form,&$request,&$response);
				
			if ($result){
				$service_factory = new servicefactory();
				$service_factory->begin_txn();
				$profile_service = $service_factory->get_profile_service();	
				$admin_email = $profile_service->get_email();
				$request->setAttribute("admin_email",$admin_email);
				$service_factory->commit_txn();			
				return $mapping->findForwardConfig('view_register');
			}else{
				$this->register(&$mapping,&$form,&$request,&$response);
				return $mapping->findForwardConfig('register');
			}
		}
	}
	
	function management(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		$id="";
		if (isset($_REQUEST['do']))
		$id = $_REQUEST['do'];
		$sitecontent_dto->set_name_id($id);
		$sitecontent_dto = $sitecontent_service->view_site_content($sitecontent_dto);
		
		if ($sitecontent_dto->get_id()){
			$request->setAttribute("sitecontent_dto",$sitecontent_dto);
			return $sitecontent_dto;
		}else{
			return $mapping->findForwardConfig('index');
		}
		$service_factory->commit_txn();	
	}

	function register(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();
		$result = $this->account(&$mapping,&$form,&$request,&$response);
		$flag =0;
		if ($result){
			$service->insert_info($form);
			$flag=1;
		}
		return $flag;
		$request->setAttribute("form",$form);
		$service_factory->commit_txn();
	}

	function register_by_id(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();
		
		
		if (isset($_SESSION['nurse_login_sessionid']) && $_SESSION['nurse_login_sessionid'] != ""){
			
			$form->setuserid($_SESSION['nurse_login_sessionid']);
			
			if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
				$_REQUEST["message"] = "Your Message has been updated !";
				$service->update_profile($form);
			}
			
			$form = $service->select_by_username($form);
			$request->setAttribute("form",$form);
		}
		$service_factory->commit_txn();
	}

	

	function login(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();
		
		
		if (isset($_REQUEST['userid']) && $_REQUEST['userid'] != "" && isset($_REQUEST['password1']) && $_REQUEST['password1'] != ""){
			$user = $service->check_user($form);
			if ($user)
				return $user;
			else
				return false;
		}
		$request->setAttribute("form",$form);
		$service_factory->commit_txn();
	}

	function account(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();

		$userid = $form->getuserid();
		$password = $form->getpassword1();
		$confirm_password = $form->getconfirm_password();
		
		$check = 1;
		$status = 0;
		if (isset($userid) && isset($password) && isset($confirm_password)){
			if ($password != $confirm_password){
				$check = 0;
				$_REQUEST['message'] = "Your Confirm Password not matched";
			}
			if ($check){
				$user = $service->check_user($form);
				if ($user){
					$_REQUEST['message'] = "User already exist !";
					$status = 0;
				}
				else{
					$status = 1;
				}
			}
		}
		$request->setAttribute("form",$form);
		return $status;
		
		$service_factory->commit_txn();
	}


}
?>