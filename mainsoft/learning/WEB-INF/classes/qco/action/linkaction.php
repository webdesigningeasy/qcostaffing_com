<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'linkservice.php';
include_once 'linkdto.php';

class linkaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$link_service = $service_factory->get_link_service();		
		$link_array = $link_service->view_all_links(); 	
		$request->setAttribute("link_info",$link_array);
		$service_factory->commit_txn();		
	   return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) { 	
		
	  return $mapping->findForwardConfig('link');
		
	}

	function save(&$mapping,&$form,&$request,&$response) {		
		include_once "linkdto.php";
		$link_dto=new linkdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$link_service = $service_factory->get_link_service();		
		
		$link_dto->set_title($form->gettitle());
		$link_dto->set_url($form->geturl());	
		$link_dto->set_category($form->getcategory());	
		$result = $link_service->insert_link($link_dto); 		
		
		$link_array = $link_service->view_all_links(); 	
		$request->setAttribute("link_info",$link_array);
		$service_factory->commit_txn();
		$message="<b>Link has been saved successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}


	function view(&$mapping,&$form,&$request,&$response) {		
		
		
		include_once "linkdto.php";
		$link_dto=new linkdto();
		$user_id = $_SESSION['userid'];
		$link_id="";
		if(isset($_REQUEST['id'])){
		   $link_id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$link_service = $service_factory->get_link_service();		
		$link_dto->set_id($link_id);			
		$link_dto = $link_service->view_link($link_dto);		
		$request->setAttribute("link",$link_dto);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('link');
	}

	function update(&$mapping,&$form,&$request,&$response) {		
		include_once "linkdto.php";
		$link_dto=new linkdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$link_service = $service_factory->get_link_service();		
		$link_dto->set_id($form->getid());
		$link_dto->set_title($form->gettitle());
		$link_dto->set_url($form->geturl());
		$link_dto->set_category($form->getcategory());
		$result = $link_service->update_link($link_dto); 		
		$link_array = $link_service->view_all_links(); 	
		$request->setAttribute("link_info",$link_array);
		$service_factory->commit_txn();
		$message="<b>Link has been updated successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}


	function delete(&$mapping,&$form,&$request,&$response) {		
		include_once "linkdto.php";
		$link_dto=new linkdto();
		$user_id = $_SESSION['userid'];
		$link_id="";
		if(isset($_REQUEST['id'])){
		   $link_id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$link_service = $service_factory->get_link_service();		
		$link_dto->set_id($link_id);			
		$result = $link_service->delete_link($link_dto); 		
		$link_array = $link_service->view_all_links(); 	
		$request->setAttribute("link_info",$link_array);
		$service_factory->commit_txn();
		$message="<b>Link has been deleted successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}

}
?>