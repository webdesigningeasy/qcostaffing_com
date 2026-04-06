<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'sitecontentservice.php';
include_once 'sitecontentdto.php';

class sitecontentaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();		
		$sitecontent_array = $sitecontent_service->view_all_sitecontents(); 	
		$request->setAttribute("sitecontent_info",$sitecontent_array);
		$service_factory->commit_txn();
		$_REQUEST['set_inc'] = 'sitecontenthome';
	   return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) { 	
	  
	  $_REQUEST['set_inc'] = 'sitecontent';
	  return $mapping->findForwardConfig('home');
		
	}

	function save(&$mapping,&$form,&$request,&$response) {		
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();		
		
		$sitecontent_dto->set_title($form->gettitle());
		$sitecontent_dto->set_name_id($form->getname_id());	
		$sitecontent_dto->set_description($form->getdescription1());	
		$result = $sitecontent_service->insert_sitecontent($sitecontent_dto); 		
		
		$sitecontent_array = $sitecontent_service->view_all_sitecontents(); 	
		$request->setAttribute("sitecontent_info",$sitecontent_array);
		$service_factory->commit_txn();
		$message="<b>Site Content has been saved successfully.</b>";
		$request->setAttribute("message",$message);
		$_REQUEST['set_inc'] = 'sitecontenthome';
		return $mapping->findForwardConfig('home');
	}


	function view(&$mapping,&$form,&$request,&$response) {		
		
		
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$user_id = $_SESSION['userid'];
		$sitecontent_id="";
		if(isset($_REQUEST['id'])){
		   $sitecontent_id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();		
		$sitecontent_dto->set_id($sitecontent_id);			
		$sitecontent_dto = $sitecontent_service->view_sitecontent($sitecontent_dto);		
		$request->setAttribute("sitecontent",$sitecontent_dto);
		$service_factory->commit_txn();		
		$_REQUEST['set_inc'] = 'sitecontent';
		return $mapping->findForwardConfig('home');
	}

	function update(&$mapping,&$form,&$request,&$response) {		
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();		
		$sitecontent_dto->set_id($form->getid());
		$sitecontent_dto->set_title($form->gettitle());
		$sitecontent_dto->set_name_id($form->getname_id());
		$sitecontent_dto->set_description($form->getdescription1());
		$result = $sitecontent_service->update_sitecontent($sitecontent_dto); 		
		$sitecontent_array = $sitecontent_service->view_all_sitecontents(); 	
		$request->setAttribute("sitecontent_info",$sitecontent_array);
		$service_factory->commit_txn();	
		$message="<b>Site Content has been updated successfully.</b>";
		$request->setAttribute("message",$message);
		$_REQUEST['set_inc'] = 'sitecontenthome';
		return $mapping->findForwardConfig('home');
	}


	function delete(&$mapping,&$form,&$request,&$response) {		
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$user_id = $_SESSION['userid'];
		$sitecontent_id="";
		if(isset($_REQUEST['id'])){
		   $sitecontent_id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();		
		$sitecontent_dto->set_id($sitecontent_id);			
		$result = $sitecontent_service->delete_sitecontent($sitecontent_dto); 		
		$sitecontent_array = $sitecontent_service->view_all_sitecontents(); 	
		$request->setAttribute("sitecontent_info",$sitecontent_array);
		$service_factory->commit_txn();			
		$message="<b>Site Content has been deleted successfully.</b>";
		$request->setAttribute("message",$message);
		$_REQUEST['set_inc'] = 'sitecontenthome';
		return $mapping->findForwardConfig('home');
	}

}
?>