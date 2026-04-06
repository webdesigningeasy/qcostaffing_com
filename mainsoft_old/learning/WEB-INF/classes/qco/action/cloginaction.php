<?
session_start();

include_once 'servicefactory.php';
include_once 'Action.php';
include_once 'cuserservice.php';
class cloginaction extends Action {
	
	function execute (&$mapping, &$form, &$request, &$response) {
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		
		$service = $service_factory->get_cuser_service();

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='clogin' && $_REQUEST['action']=='home'){
			
			
			$result = $service->select_cfacility($form);
			$request->setAttribute("result",$result);
			$request->setAttribute("form",$form);

			if ($form->getuserid() && $form->getpassword1()){

				$exist = $service->check_login($form);				
				
				if ($exist){
					$select_facility = $service->select_facility_by_code($form);
					$_SESSION['client_id_sessionid'] = $exist->getid();
					$_SESSION['client_login_sessionid'] = $exist->getid();
					$_SESSION['client_fname_sessionid'] = $exist->getfname();
					$_SESSION['client_lname_sessionid'] = $exist->getlname();
					$_SESSION['client_email_sessionid'] = $exist->getemail();
					$_SESSION['client_code'] = $exist->getcode();
					$_SESSION['client_admin'] = $exist->getadmin();

					$_SESSION['client_fid'] = $select_facility['id'];
					$_SESSION['client_facility_name'] = $select_facility['name'];
					$_SESSION['client_facility_phone'] = $select_facility['phone'];
					$_SESSION['client_facility_email'] = $select_facility['email'];
					$_SESSION['client_facility_logo'] = $select_facility['logo'];
					$_SESSION['client_facility_score'] = $select_facility['score'];
					$_SESSION['client_facility_print'] = $select_facility['print'];

					$_SESSION['admin_email'] = $service->admin_email();
					
					$service_factory->commit_txn();
					header("location:main.php?do=cforms&action=home");
				}else{
					$select_facility = $service->select_facility_by_code($form);				
					$service_factory->commit_txn();
					if (isset($select_facility["msg4"]) && $select_facility["msg4"]!=""){
						$msg = $select_facility["msg4"];
					}else{
						$msg = "Your user id and password not valid!";
					}
					$_REQUEST["message"] = $msg;
					return $mapping->findForwardConfig('home');
				}

				
			}else{
				$service_factory->commit_txn();
				return $mapping->findForwardConfig('home');
			}
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='clogin' && $_REQUEST['action']=='forgot'){
			
			if (isset($_REQUEST['lname']) && isset($_REQUEST['fname']) && isset($_REQUEST['code']) && isset($_REQUEST['email'])){
				$status = $this->forgot($service);
				if ($status){
					$email = $_REQUEST['email'];

					/*$forgot_password_msg = $this->site_content('forgot_password_msg');
					if ($forgot_password_msg->get_description())
						$msg = $forgot_password_msg->get_description();
					else
						$msg = "your password has been sent to $email";
					*/
					if (isset($status["msg3"]) && $status["msg3"] !=""){
						$msg = $status["msg3"];
					}else{
						$msg = "your password has been sent to $email";
					}
					$_REQUEST['message'] = $msg;
					$_REQUEST['success'] = "success";
				}else{
					$_REQUEST['message'] = "Your informaiton did not match our database!";
				}
			}
			$service_factory->commit_txn();
			return $mapping->findForwardConfig('forgot');
		}
		
	}
	
	
	function forgot($service){
		
		$status = '';
		if (isset($_REQUEST['lname']) && isset($_REQUEST['fname']) && isset($_REQUEST['code']) && isset($_REQUEST['email'])){

			$lname = $_REQUEST['lname'];
			$fname = $_REQUEST['fname'];
			$code = $_REQUEST['code'];
			$email = $_REQUEST['email'];
			$status = $service->forgot($lname, $fname, $code, $email);
			
		}
		return $status;
		
	}

	function site_content($id) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	

		$sitecontent_dto->set_name_id($id);
		$sitecontent_dto = $sitecontent_service->view_site_content($sitecontent_dto);		
		$service_factory->commit_txn();	

		return $sitecontent_dto;
	}
}
?>