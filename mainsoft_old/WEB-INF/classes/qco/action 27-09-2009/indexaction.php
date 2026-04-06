<?
session_start();

include_once 'servicefactory.php';
include_once 'Action.php';
include_once "staffdto.php";
include_once "staffservice.php";
class indexaction extends Action {
	
	function execute (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='news'){
			$this->news($mapping, $form, $request, $response);
			$this->home($mapping, $form, $request, $response);
			return $mapping->findForwardConfig('news');
		}

######################################### User management Actions #####################

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='management'){
			$this->management($mapping,$form,$request,$response);
			$this->home($mapping, $form, $request, $response);
			return $mapping->findForwardConfig('management');
		}

######################################### User management Actions #####################

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='staff'){
			$this->management_byid($mapping,$form,$request,$response);
			//$this->home(&$mapping, &$form, &$request, &$response);
			return $mapping->findForwardConfig('member');
		}

######################################### Nurses registration Actions ##########################

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='register'){
			$this->register($mapping,$form,$request,$response);
			$this->management($mapping,$form,$request,$response);
			return $mapping->findForwardConfig('register');
		}

####################################### User Home Actions ############################

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='home'){
			
			//$this->header_action($mapping, $form, $request, $response);
			//$this->view($mapping, $form, $request, $response);
			//$this->detail($mapping, $form, $request, $response);
			//$this->news($mapping,$form,$request,$response);
			//$this->home($mapping, $form, $request, $response);
			$this->send_daily_mail();
			$this->management($mapping,$form,$request,$response);
			
			return $mapping->findForwardConfig('index');
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='aboutus'){
			//$this->header_action($mapping, $form, $request, $response);
			$this->aboutus($mapping, $form, $request, $response);
			$this->contributors($mapping, $form,$request, $response);
			$this->home($mapping, $form, $request, $response);
			return $mapping->findForwardConfig('aboutus');
		}
		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='events'){
			//$this->header_action($mapping, $form, $request, $response);
			$this->detail($mapping, $form, $request, $response);
			$this->home($mapping, $form, $request, $response);
			if (isset($_REQUEST['id']) && $_REQUEST['id'] !=""){
				return $mapping->findForwardConfig('detail');
			}else{
				return $mapping->findForwardConfig('events');
			}
			
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='publication'){
			//$this->header_action($mapping, $form, $request, $response);
			$this->view($mapping, $form, $request, $response);
			$this->home($mapping, $form, $request, $response);
			if (isset($_REQUEST['id']) && $_REQUEST['id'] !=""){
				return $mapping->findForwardConfig('details');
			}else{
				return $mapping->findForwardConfig('publication');
			}
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='link'){
			//$this->header_action($mapping, $form, $request, $response);
			$this->links($mapping, $form, $request, $response);
			$this->home($mapping, $form, $request, $response);
			return $mapping->findForwardConfig('link');
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='content' && isset($_REQUEST['id']) && $_REQUEST['id'] !=""){
			//$this->header_action($mapping, $form, $request, $response);
			$this->site_content($mapping, $form, $request, $response);
			//$this->home($mapping, $form, $request, $response);
			return $mapping->findForwardConfig('aboutus');
		}

		if (isset($_REQUEST['do']) && $_REQUEST['do']=='index' && $_REQUEST['action']=='thanks'){
			$this->thanks($mapping, $form, $request, $response);
			$this->home($mapping, $form, $request, $response);
			return $mapping->findForwardConfig('thanks');
		}
		//return $mapping->findForwardConfig('index');
	}

	function thanks(&$mapping,&$form,&$request,&$response) {
		$name = $_REQUEST['name'];
		$organisation = $_REQUEST['organisation'];
		$email = $_REQUEST['email'];
		$phone = $_REQUEST['phone'];
		$enquiry = $_REQUEST['enquiry'];
			$content =	"name :           ".$name."
			Organisation: ".$organisation."
			phone:         ".$phone."
			EMail:         ".$email."
			enquiry: 
				".$enquiry;
		mail("ahmad@web2011.com","contactus","$content","from:$email");
	}
	
	function home(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$staff_service = $service_factory->get_staff_service();
		$staff_dto = $staff_service->select_staff();
		$request->setAttribute("staff",$staff_dto);
		
		$service_factory->commit_txn();
		//return $staff_dto;
		
	}

	function management_byid(&$mapping, &$form, &$request, &$response){
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$staff_service = $service_factory->get_staff_service();
		$staff_dto = new staffdto();
		$id = "";
		if (isset($_REQUEST['id']))
		$id = $_REQUEST['id'];
		$staff_dto->set_id($id);
		$staff_dto = $staff_service->select_staff_byid($staff_dto);
		
		$service_factory->commit_txn();
		$request->setAttribute("staff",$staff_dto);
		
		return $staff_dto;
		
	}

	function detail(&$mapping, &$form, &$request, &$response){
		include_once 'eventsservice.php';
		include_once 'eventsdto.php';		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$events_service = $service_factory->get_events_service();		
		 
		if (isset($_REQUEST['id']) && $_REQUEST['id'] != ""){
			$id = $_REQUEST['id'];
			$events_array = $events_service->view_all_future_events_byid($id); 	
		}else{
			$events_array = $events_service->view_all_future_events();	
		}
		$request->setAttribute("events_array",$events_array);
		$service_factory->commit_txn();
		return $events_array;
	}

	function view(&$mapping, &$form, &$request, &$response){
		include_once 'publicationservice.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$publication_service = $service_factory->get_publication_service();		
		if (isset($_REQUEST['id']) && $_REQUEST['id'] != ""){
			$id = $_REQUEST['id'];
			$publication_array = $publication_service->view_publication_details_byid($id); 	
		}else{
			$publication_array = $publication_service->view_all_publication_details(); 	
		}
		$request->setAttribute("publication_array",$publication_array);
		$service_factory->commit_txn();
		return $publication_array;
	}


	function links(&$mapping,&$form,&$request,&$response) {	

		include_once 'linkservice.php';
		include_once "linkdto.php";
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$link_service = $service_factory->get_link_service();		
		$link_array = $link_service->view_all_links(); 	
		$request->setAttribute("link_info",$link_array);
		$service_factory->commit_txn();
	   return $link_array;
	}

	function aboutus(&$mapping,&$form,&$request,&$response) {	

		include_once 'aboutusservice.php';
		include_once "aboutusdto.php";
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$aboutus_service = $service_factory->get_aboutus_service();		
		$aboutus_array = $aboutus_service->view_all_aboutus(); 	
		$request->setAttribute("aboutus_array",$aboutus_array);
		$service_factory->commit_txn();
		//var_dump($aboutus_array);exit;
	   return $aboutus_array;
	}

	function contributors(&$mapping,&$form,&$request,&$response) {	

		include_once 'aboutusservice.php';
		include_once "aboutusdto.php";
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$contributors_service = $service_factory->get_aboutus_service();		
		$contributors_array = $contributors_service->view_all_contributors(); 	
		$request->setAttribute("contributors_array",$contributors_array);
		$service_factory->commit_txn();
		//var_dump($aboutus_array);exit;
	   return $contributors_array;
	}



	function news(&$mapping,&$form,&$request,&$response) { 
		include_once 'newsservice.php';
		include_once 'newsdto.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$news_service = $service_factory->get_news_service();	
		if (isset($_REQUEST['id']) && $_REQUEST['id'] != ""){
			$news_dto=new newsdto();
			$news_id = $_REQUEST['id'];
			$news_dto->set_id($news_id);
			$news_array = $news_service->view_news($news_dto);
		}else{
			$news_array = $news_service->view_all_news();
		} 	
		$request->setAttribute("news_info",$news_array);
		$service_factory->commit_txn();
		return $news_array;
	}


	function whats_new(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		if (isset($_REQUEST['id'])){
		$id = $_REQUEST['id'];
		$sitecontent_dto->set_name_id($id);
		$sitecontent_dto = $sitecontent_service->view_site_content($sitecontent_dto);
		if ($sitecontent_dto->get_id()){
			$request->setAttribute("sitecontent_dto",$sitecontent_dto);
			return $sitecontent_dto;
		}else{
			$this->home($mapping, $form, $request, $response);
			return $mapping->findForwardConfig('index');
		}
		}else{
			$this->home($mapping, $form, $request, $response);
			return $mapping->findForwardConfig('index');
		}
		$service_factory->commit_txn();	
	}

	function site_content(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		$id="";
		if (isset($_REQUEST['id']))
			$id = $_REQUEST['id'];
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

	function management(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		$id="";
		if (isset($_REQUEST['action']))
		$id = $_REQUEST['action'];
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

	function send_daily_mail() {		
		
		include_once 'profileservice.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$profile_service = $service_factory->get_profile_service();	
		$get_nurse_mail = $profile_service->get_nurse_mail();
		$get_email = $profile_service->get_email();
		$admin_email = $get_email[0];
		for ($i=0; $i<count($get_nurse_mail); $i++){
			$userid = $get_nurse_mail[$i]["userid"];
			$email = $get_nurse_mail[$i]["email"]; //"talha@talha";
			$filename = "download/".$userid.".email";
			if (file_exists($filename) && $userid){
				$mailbody = $this->readingFile($filename);
				$subject  = "Application for Assignment";
				$headers  = "MIME-Version: 1.0\r\n";
				$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
				$headers .= "From:$admin_email";
			
				mail($email, $subject, $mailbody, $headers);
				@unlink($filename);
			}
			
		}
		$service_factory->commit_txn();	
	}

	function readingFile($filename){
		$handle = @fopen ($filename, "rb");
		$contents = @fread ($handle, @filesize ($filename));
		@fclose ($handle);
		return $contents;
	}

	
	function header_action(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'loginservice.php';
		include_once 'logindto.php'; 
		$login_dto = new logindto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$login_service = $service_factory->get_login_service();
		$login_array = $login_service->login_info($login_dto);
		$request->setAttribute("login_array",$login_array);
		$service_factory->commit_txn();	
		//var_dump($login_array);exit;
		return $login_array;
	}
}
?>