<?
include_once 'servicefactory.php';
include_once 'mainaction.php';
include_once "scheduleservice.php";

class clientscheduleaction extends mainaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$form->setuid($_SESSION['nurse_login_sessionid']);
		$service = $service_factory->get_schedule_service();
		
		$schedule = $service->select($form);
		$request->setAttribute("schedule",$schedule);

		$this->site_content(&$mapping,&$form,&$request,&$response);	

	   return $mapping->findForwardConfig('home');
	}

	function insert(&$mapping,&$form,&$request,&$response) {
		
		$form->setuid($_SESSION['nurse_login_sessionid']);
		$service_factory = new servicefactory();
		$service_factory->begin_txn();

		$service = $service_factory->get_schedule_service();
		$service->insert($form);

		$schedule = $service->select($form);
		$request->setAttribute("schedule",$schedule);
		$request->setAttribute("mail","yes");
		$this->site_content(&$mapping,&$form,&$request,&$response);

		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('home');
	}

	
	function site_content(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		$id="clientschedule";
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

}
?>