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
				
				$service_factory = new servicefactory();
				$service_factory->begin_txn();
				$profile_service = $service_factory->get_profile_service();	
				$admin_email = $profile_service->get_email();
				
				$_SESSION['nurse_sessionid'] = $result[0][0];
				$_SESSION['nurse_login_sessionid'] = $result[0][1];
				$_SESSION['nurse_fname_sessionid'] = $result[0][2];
				$_SESSION['nurse_lname_sessionid'] = $result[0][3];
				$_SESSION['nurse_email_sessionid'] = $result[0][4];
				$_SESSION['nurse_phone'] = $result[0][5];
				$_SESSION['admin_email'] = $admin_email[0];
				$_SESSION['admin_skill_email'] = (isset($admin_email["skill_email"])) ? $admin_email["skill_email"] : "";
				$_SESSION['admin_app_email'] =  (isset($admin_email["app_email"])) ? $admin_email["app_email"] : "";
				$service_factory->commit_txn();
				return $mapping->findForwardConfig('success');
			}
			else if (isset($_REQUEST['userid'])){
				$this->login_error_message(&$mapping,&$form,&$request,&$response);
				$_REQUEST['message'] = "Invalid login !";
				return $mapping->findForwardConfig('home');
			}else{
				return $mapping->findForwardConfig('home');
			}
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='register' && $_REQUEST['action']=='account'){
			header("location:main.php?do=register&action=start");
			exit;
			$this->register(&$mapping,&$form,&$request,&$response);
			$this->management(&$mapping,&$form,&$request,&$response);
			return $mapping->findForwardConfig('register');
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='register' && $_REQUEST['action']=='start'){			
			$this->getPageContent($request);
			return $mapping->findForwardConfig('start');
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='register' && $_REQUEST['action']=='forgot'){
			$this->forgot();
			return $mapping->findForwardConfig('forgot');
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

		
		if (isset($_REQUEST['do'], $_REQUEST["security_code"], $_SESSION['security_code']) && $_REQUEST['do']=='register' && $_REQUEST['action']=='insert'){
				
			
			$result = $this->register(&$mapping,&$form,&$request,&$response);
				
			if ($result){
				$this->email_message(&$mapping,&$form,&$request,&$response);
				$service_factory = new servicefactory();
				$service_factory->begin_txn();
				$profile_service = $service_factory->get_profile_service();	
				$admin_email = $profile_service->get_email();
				$list_document = $profile_service->get_list_document();
				$document_email = $this->email_message_document("Document_Email");
				
				$request->setAttribute("admin_email",$admin_email);
				$request->setAttribute("list_document",$list_document);
				$request->setAttribute("document_email",$document_email);
				
				$service_factory->commit_txn();
				return $mapping->findForwardConfig('view_register');
			}else{
				$this->management(&$mapping,&$form,&$request,&$response);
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
			$request->setAttribute("sitecontent_dto", $sitecontent_dto);
			//return $sitecontent_dto;
		}else{
			//return $mapping->findForwardConfig('index');
		}
		$service_factory->commit_txn();	
	}
	
	function email_message(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		
		$sitecontent_dto->set_name_id("email_msg_thanks");
		$sitecontent_dto = $sitecontent_service->view_site_content($sitecontent_dto);
		
		if ($sitecontent_dto->get_id()){
			$request->setAttribute("sitecontent_dto",$sitecontent_dto);
			return $sitecontent_dto;
		}else{
			return $mapping->findForwardConfig('index');
		}
		$service_factory->commit_txn();	
	}

	function email_message_document($id) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		
		$sitecontent_dto->set_name_id($id);
		$sitecontent_dto = $sitecontent_service->view_site_content($sitecontent_dto);
		$service_factory->commit_txn();	
		return $sitecontent_dto->get_description();		
	}


	function login_error_message(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		
		$sitecontent_dto->set_name_id("login_error_message");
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
		
		if ($form->getuserid()){
		##########################  License Array ###############

		$getlicense_array = explode('onclick="editvalue(\'', stripslashes($form->getlicense_body()));
		$license_str = array();
		$license_substr = array();
		$license_value = array();
		$m=0;
		for ($a=1; $a<count($getlicense_array); $a++){
			$getlicense_str = explode(",','setid_", $getlicense_array[$a]);
			$license_str [$m]= $getlicense_str[0];
			$m++;
		}
		for ($j=0; $j<count($license_str); $j++){
			$license_substr = explode(',', $license_str[$j]);
			for ($k=0; $k<count($license_substr); $k++){
				$license = explode("|", $license_substr[$k]);
				$license_value[$j][$license[0]] = $license[1];
			}
		}
		$count_license = count($license_value);
		$license_value[$count_license]["license_certification"] = $form->getlicense_certification();
		$license_value[$count_license]["number"] = $form->getnumber();
		$license_value[$count_license]["issuing_organization"] = $form->getissuing_organization();
		$license_value[$count_license]["expiration_date"] = $form->getexpiration_date();
		//$license_value[$count_license]["expiration_mm"] = $form->getexpiration_mm();
		//$license_value[$count_license]["expiration_dd"] = $form->getexpiration_dd();
		//$license_value[$count_license]["expiration_yy"] = $form->getexpiration_yy();			
		
		##########################  License Array ###############

		##########################  Education Body ###############
		
		$geteducation_array = explode('edueditvalue(\'', stripslashes($form->geteducation_body()));
		$education_str = array();
		$education_substr = array();
		$education_value = array();
		$m=0;
		for ($a=1; $a<count($geteducation_array); $a++){
			$geteducation_str = explode(",','edusetid_", $geteducation_array[$a]);
			$education_str [$m]= $geteducation_str[0];
			$m++;
		}
		for ($j=0; $j<count($education_str); $j++){
			$education_substr = explode(',', $education_str[$j]);
			for ($k=0; $k<count($education_substr); $k++){
				$education = explode("|", $education_substr[$k]);
				$education_value[$j][$education[0]] = $education[1];
			}
		}
		
		$count_education = count($education_value);
		$education_value[$count_education]["education_type"] = $form->geteducation_type();
		$education_value[$count_education]["name_school_address"] = $form->getname_school_address();
		$education_value[$count_education]["course"] = $form->getcourse();
		$education_value[$count_education]["diploma"] = $form->getdiploma();
		$education_value[$count_education]["years_completed"] = $form->getyears_completed();
		$education_value[$count_education]["other_skills"] = $form->getother_skills();			
		
		

		##########################  Education Body ###############

		##########################  Work_body ###############
		
		$getwork_array = explode('workvalue(\'', stripslashes($form->getwork_body()));
		$work_str = array();
		$work_substr = array();
		$work_value = array();
		$m=0;
		for ($a=1; $a<count($getwork_array); $a++){
			$getwork_str = explode(",','worksetid_", $getwork_array[$a]);
			$work_str [$m]= $getwork_str[0];
			$m++;
		}
		for ($j=0; $j<count($work_str); $j++){
			$work_substr = explode(',', $work_str[$j]);
			for ($k=0; $k<count($work_substr); $k++){
				$work = explode("|", $work_substr[$k]);
				$work_value[$j][$work[0]] = $work[1];
			}
		}
		
		$count_work = count($work_value);
		$work_value[$count_work]["present_organization"] = $form->getpresent_organization();
		$work_value[$count_work]["work_experience_to"] = $form->getwork_experience_to();
		//$work_value[$count_work]["work_experience_to_yy"] = $form->getwork_experience_to_yy();
		$work_value[$count_work]["work_experience_from"] = $form->getwork_experience_from();
		//$work_value[$count_work]["work_experience_from_yy"] = $form->getwork_experience_from_yy();
		$work_value[$count_work]["present_employer"] = $form->getpresent_employer();
		$work_value[$count_work]["present_supervisor"] = $form->getpresent_supervisor();
		$work_value[$count_work]["present_address"] = $form->getpresent_address();
		$work_value[$count_work]["verify_employment_phone"] = $form->getverify_employment_phone();
		//$work_value[$count_work]["employment_dates_mm"] = $form->getemployment_dates_mm();
		//$work_value[$count_work]["employment_dates_dd"] = $form->getemployment_dates_dd();
		//$work_value[$count_work]["employment_dates_yy"] = $form->getemployment_dates_yy();
		$work_value[$count_work]["employment_salary"] = $form->getemployment_salary();
		$work_value[$count_work]["reason_leaving"] = $form->getreason_leaving();
		
		##########################  Work_body ###############
		

		##########################  Ref Body ###############
		
		$getref_array = explode('refvalue(\'', stripslashes($form->getref_body()));
		$ref_str = array();
		$ref_substr = array();
		$ref_value = array();
		$m=0;
		for ($a=1; $a<count($getref_array); $a++){
			$getref_str = explode(",','refsetid_", $getref_array[$a]);
			$ref_str [$m]= $getref_str[0];
			$m++;
		}
		for ($j=0; $j<count($ref_str); $j++){
			$ref_substr = explode(',', $ref_str[$j]);
			for ($k=0; $k<count($ref_substr); $k++){
				$ref = explode("|", $ref_substr[$k]);
				$ref_value[$j][$ref[0]] = $ref[1];
			}
		}
		
		$count_ref = count($ref_value);
		$ref_value[$count_ref]["references_name"] = $form->getreferences_name();
		$ref_value[$count_ref]["references_address"] = $form->getreferences_address();
		$ref_value[$count_ref]["references_phone"] = $form->getreferences_phone();
		
		##########################  Ref Body ###############
		
		$full_additional_array = array($license_value, $education_value, $work_value, $ref_value);
		
	
		$form->setlicense_body(stripslashes($form->getlicense_body().'</td></tr></table>'));
		$form->seteducation_body(stripslashes($form->geteducation_body().'</td></tr></table>'));
		$form->setwork_body(stripslashes($form->getwork_body().'</td></tr></table>'));
		$form->setref_body(stripslashes($form->getref_body().'</td></tr></table>'));
		$form->setfull_additional_array($full_additional_array);
		//echo stripslashes($form->getref_body().'</td></tr></table>');
		//exit;
		
		$availabel_dutytime = "";
		$dutytime = $form->getavailable_dutytime();
		//echo count($dutytime).'<BR>';
		for ($i=0; $i<count($dutytime); $i++){
			if (isset($dutytime[$i]))
			$availabel_dutytime .= $dutytime[$i].'|';
		}
		$form->setavailable_dutytime($availabel_dutytime);
		
		$available_duty = "";
		$duty = $form->getavailable_duty();
		for ($i=0; $i<count($duty); $i++){
			if (isset($duty[$i]))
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
				$user = $service->check_user_exist($form);
				if ($user){
					$_REQUEST['message'] = "User already exist !";
					$status = 0;
				}
				else{
					$status = 1;
				}
			}
		}
		//$result = $this->account(&$mapping,&$form,&$request,&$response);
		if (isset($_SESSION['security_code'], $_REQUEST["security_code"]) && $_SESSION['security_code'] != $_REQUEST["security_code"]){
			$_REQUEST["message"] = "<FONT COLOR=red>Sorry, you have provided an invalid security code.</FONT>";
			$status = 0;
		}
		$flag =0;
		if ($status ){
			$service->insert_info($form);
			$flag=1;
		}
		$request->setAttribute("form",$form);
		$service_factory->commit_txn();
		return $flag;
		
		
		}else{
			$request->setAttribute("form",$form);
		}
		
	}

	function register_by_id(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();
		
		
		if (isset($_SESSION['nurse_login_sessionid']) && $_SESSION['nurse_login_sessionid'] != ""){
			
			/*##########################  License Array ###############

			$getlicense_array = explode('onclick="editvalue(\'', stripslashes($form->getlicense_body()));
			$license_str = array();
			$license_substr = array();
			$license_value = array();
			$m=0;
			for ($a=1; $a<count($getlicense_array); $a++){
				$getlicense_str = explode(",','setid_", $getlicense_array[$a]);
				$license_str [$m]= $getlicense_str[0];
				$m++;
			}
			for ($j=0; $j<count($license_str); $j++){
				$license_substr = explode(',', $license_str[$j]);
				for ($k=0; $k<count($license_substr); $k++){
					$license = explode("|", $license_substr[$k]);
					$license_value[$j][$license[0]] = $license[1];
				}
			}
			$count_license = count($license_value);
			$license_value[$count_license]["license_certification"] = $form->getlicense_certification();
			$license_value[$count_license]["number"] = $form->getnumber();
			$license_value[$count_license]["issuing_organization"] = $form->getissuing_organization();
			$license_value[$count_license]["expiration_mm"] = $form->getexpiration_mm();
			$license_value[$count_license]["expiration_dd"] = $form->getexpiration_dd();
			$license_value[$count_license]["expiration_yy"] = $form->getexpiration_yy();			
			
			##########################  License Array ###############

			##########################  Education Body ###############
			
			$geteducation_array = explode('edueditvalue(\'', stripslashes($form->geteducation_body()));
			$education_str = array();
			$education_substr = array();
			$education_value = array();
			$m=0;
			for ($a=1; $a<count($geteducation_array); $a++){
				$geteducation_str = explode(",','edusetid_", $geteducation_array[$a]);
				$education_str [$m]= $geteducation_str[0];
				$m++;
			}
			for ($j=0; $j<count($education_str); $j++){
				$education_substr = explode(',', $education_str[$j]);
				for ($k=0; $k<count($education_substr); $k++){
					$education = explode("|", $education_substr[$k]);
					$education_value[$j][$education[0]] = $education[1];
				}
			}
			
			$count_education = count($education_value);
			$education_value[$count_education]["education_type"] = $form->geteducation_type();
			$education_value[$count_education]["name_school_address"] = $form->getname_school_address();
			$education_value[$count_education]["course"] = $form->getcourse();
			$education_value[$count_education]["diploma"] = $form->getdiploma();
			$education_value[$count_education]["years_completed"] = $form->getyears_completed();
			$education_value[$count_education]["other_skills"] = $form->getother_skills();			
			
			

			##########################  Education Body ###############

			##########################  Work_body ###############
			
			$getwork_array = explode('workvalue(\'', stripslashes($form->getwork_body()));
			$work_str = array();
			$work_substr = array();
			$work_value = array();
			$m=0;
			for ($a=1; $a<count($getwork_array); $a++){
				$getwork_str = explode(",','worksetid_", $getwork_array[$a]);
				$work_str [$m]= $getwork_str[0];
				$m++;
			}
			for ($j=0; $j<count($work_str); $j++){
				$work_substr = explode(',', $work_str[$j]);
				for ($k=0; $k<count($work_substr); $k++){
					$work = explode("|", $work_substr[$k]);
					$work_value[$j][$work[0]] = $work[1];
				}
			}
			
			$count_work = count($work_value);
			$work_value[$count_work]["present_organization"] = $form->getpresent_organization();
			$work_value[$count_work]["work_experience_to_mm"] = $form->getwork_experience_to_mm();
			$work_value[$count_work]["work_experience_to_yy"] = $form->getwork_experience_to_yy();
			$work_value[$count_work]["work_experience_from_mm"] = $form->getwork_experience_from_mm();
			$work_value[$count_work]["work_experience_from_yy"] = $form->getwork_experience_from_yy();
			$work_value[$count_work]["present_employer"] = $form->getpresent_employer();
			$work_value[$count_work]["present_supervisor"] = $form->getpresent_supervisor();
			$work_value[$count_work]["present_address"] = $form->getpresent_address();
			$work_value[$count_work]["verify_employment_phone"] = $form->getverify_employment_phone();
			$work_value[$count_work]["employment_dates_mm"] = $form->getemployment_dates_mm();
			$work_value[$count_work]["employment_dates_dd"] = $form->getemployment_dates_dd();
			$work_value[$count_work]["employment_dates_yy"] = $form->getemployment_dates_yy();
			$work_value[$count_work]["employment_salary"] = $form->getemployment_salary();
			$work_value[$count_work]["reason_leaving"] = $form->getreason_leaving();
			
			##########################  Work_body ###############
			

			##########################  Ref Body ###############
			
			$getref_array = explode('refvalue(\'', stripslashes($form->getref_body()));
			$ref_str = array();
			$ref_substr = array();
			$ref_value = array();
			$m=0;
			for ($a=1; $a<count($getref_array); $a++){
				$getref_str = explode(",','refsetid_", $getref_array[$a]);
				$ref_str [$m]= $getref_str[0];
				$m++;
			}
			for ($j=0; $j<count($ref_str); $j++){
				$ref_substr = explode(',', $ref_str[$j]);
				for ($k=0; $k<count($ref_substr); $k++){
					$ref = explode("|", $ref_substr[$k]);
					$ref_value[$j][$ref[0]] = $ref[1];
				}
			}
			
			$count_ref = count($ref_value);
			$ref_value[$count_ref]["references_name"] = $form->getreferences_name();
			$ref_value[$count_ref]["references_address"] = $form->getpresent_organization();
			$ref_value[$count_ref]["references_phone"] = $form->getpresent_organization();
			
			##########################  Ref Body ###############
			
			$full_additional_array = array($license_value, $education_value, $work_value, $ref_value);
			$form->setfull_additional_array($full_additional_array);*/


			$form->setuserid($_SESSION['nurse_login_sessionid']);
			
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

			if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
				$_REQUEST["message"] = 'Your message has been updated. <A HREF="index.php">Click Home to return</A>';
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
		$service_factory->commit_txn();
		$request->setAttribute("form",$form);
		return $status;
		
	}

	function getPageContent($request) { 
		
		include_once 'sitecontentservice.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		$pageContent = $sitecontent_service->getSiteContent("register");
		$request->setAttribute("pageContent", $pageContent);
		$service_factory->commit_txn();	
	}


	function forgot(){
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();
		
		if (isset($_REQUEST['lname']) && isset($_REQUEST['fname']) && isset($_REQUEST['social_security_number']) && isset($_REQUEST['email'])){
			
			$lname = $_REQUEST['lname'];
			$fname = $_REQUEST['fname'];
			$social_security_number = $_REQUEST['social_security_number'];
			$email = $_REQUEST['email'];
			$status = $service->forgot($lname, $fname, $social_security_number, $email);
			if ($status){
				$_REQUEST['message'] = "your password has been sent to $email";
				$_REQUEST['success'] = "success";
			}else{
				$_REQUEST['message'] = "Your informaiton did not match our database!";
			}
		}
		
		$service_factory->commit_txn();
	}


}
?>