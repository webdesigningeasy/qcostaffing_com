<?
session_start();
include_once 'servicefactory.php';
include_once 'mainaction.php';
include_once 'facilityservice.php';

class facilityaction extends mainaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$sitecontent_dto = $this->site_content("facility");
		$request->setAttribute("form",$form);
		$request->setAttribute("sitecontent_dto",$sitecontent_dto);
		return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) {
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_facility_service();
		
		//echo '<pre>';var_dump($_SESSION['security_code'],$_REQUEST['security_code']);
		if (isset($_REQUEST['email'], $_SESSION['security_code']) && $_REQUEST['email']!='' && isset($_REQUEST['security_code']) && $_REQUEST['security_code'] != ''){
			if ($_REQUEST['security_code'] == $_SESSION['security_code']){
				$data_array = array();
				foreach($_REQUEST as $k=>$v){
					if ($k !="do" && $k !="action" && $k !="submit" && $k !="PHPSESSID" && $k !="security_code"){
						$data_array[$k] = $v;
					}
				}
				$result = $service->insert_facility($form);
				$message = $this->mailsend($data_array);
				$_REQUEST["message"] = $message;
			}else{
				$_REQUEST["code_message"] = "<FONT COLOR=red>Sorry, you have provided an invalid security code.</FONT>";
			}
		}else{
			$_REQUEST["code_message"] = "<FONT COLOR=red>Sorry, you have provided an invalid security code.</FONT>";
		}
		$service_factory->commit_txn();
		$this->home(&$mapping,&$form,&$request,&$response);
		return $mapping->findForwardConfig('home');
		
	}

	function site_content($id) {		
		$sitecontent_dto = "";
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

	function mailsend($data_array){
		
		include_once 'profileservice.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$profile_service = $service_factory->get_profile_service();	
		$admin_email = $profile_service->get_email();
		$service_factory->commit_txn();

		$sitecontent_dto = $this->site_content("email_notification");
		$subject = $sitecontent_dto->get_title();
		$message = $sitecontent_dto->get_description();
		

		$body = "";

		$head = '
			<HTML>
			<HEAD>
			<TITLE>Quality Care Options</TITLE>
			<link rel="stylesheet" type="text/css" href="http://www.qcostaffing.com/images/style.css">
			</head>
			<body>
				<table cellspacing="5" cellpadding="5" border="0" width="97%">
				<tr class="row_white">
					<td colspan=2><B>'.$message.'</B><BR><BR></td>
				</tr>
			';
		if ($data_array)
		foreach ($data_array as $k=>$v){
		$body .= '
				<tr>
					<td nowrap width="50%"><B>'.$k.'</B>: </td>
					<td width="50%">'.$v.'</td>
				</tr>
					';
		}

		$headclose	= '</body></html>';
		$mailbody	= $head.$body.$headclose;
		$from		= $admin_email[0];
		$to			= $data_array["email"];

		$headers  = "MIME-Version: 1.0\r\n";
		$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
		$headers .= "From:$from \r\n";
		$headers .= "BCc:$from \r\n";

		mail($to, $subject, $mailbody, $headers);
		return $message;
	}
}
?>