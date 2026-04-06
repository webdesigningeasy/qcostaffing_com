<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'publicationservice.php';
include_once 'publicationdto.php';

class publicationaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$publication_service = $service_factory->get_publication_service();		
		$publication_array = $publication_service->view_all_publications($user_id); 	
		$request->setAttribute("publication_info",$publication_array);
		$service_factory->commit_txn();		
	   return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) { 	
		
	  return $mapping->findForwardConfig('publication');
		
	}

	function save(&$mapping,&$form,&$request,&$response) {		
		include_once "publicationdto.php";
		$publication_dto=new publicationdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$publication_service = $service_factory->get_publication_service();

		
		$publication_dto->set_name($_FILES['filedata']['name']);
		$publication_dto->set_tmp_name($_FILES['filedata']['tmp_name']);
		$publication_dto->set_size($_FILES['filedata']['size']);
		$publication_dto->set_type($_FILES['filedata']['type']);
		$publication_dto->set_subject($form->getsubject());
		$publication_dto->set_description($form->getdescription1());		
		$result = $publication_service->insert_publication($publication_dto,$user_id); 		
		
		$publication_array = $publication_service->view_all_publications($user_id); 	
		$request->setAttribute("publication_info",$publication_array);
		$service_factory->commit_txn();	
		$message="<b>Publication has been saved successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}


	function view(&$mapping,&$form,&$request,&$response) {		
		
		
		include_once "publicationdto.php";
		$publication_dto=new publicationdto();
		$user_id = $_SESSION['userid'];
		$publication_id="";
		if(isset($_REQUEST['id'])){
		   $publication_id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$publication_service = $service_factory->get_publication_service();		
		$publication_dto->set_id($publication_id);			
		$publication_dto = $publication_service->view_publication($publication_dto,$user_id);		
		$request->setAttribute("publication",$publication_dto);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('publication');
	}

	function update(&$mapping,&$form,&$request,&$response) {		
		include_once "publicationdto.php";
		$publication_dto=new publicationdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$publication_service = $service_factory->get_publication_service();

		if(isset($_FILES['filedata'])){
			$publication_dto->set_name($_FILES['filedata']['name']);
			$publication_dto->set_tmp_name($_FILES['filedata']['tmp_name']);
			$publication_dto->set_size($_FILES['filedata']['size']);
			$publication_dto->set_type($_FILES['filedata']['type']);
		}
		$publication_dto->set_id($form->getid());
		$publication_dto->set_subject($form->getsubject());
		$publication_dto->set_description($form->getdescription1());		
		$result = $publication_service->update_publication($publication_dto,$user_id); 		
		$publication_array = $publication_service->view_all_publications($user_id); 	
		$request->setAttribute("publication_info",$publication_array);
		$service_factory->commit_txn();	
		$message="<b>Publication has been updated successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}


	function delete(&$mapping,&$form,&$request,&$response) {		
		include_once "publicationdto.php";
		$publication_dto=new publicationdto();
		$user_id = $_SESSION['userid'];
		$publication_id="";
		if(isset($_REQUEST['id'])){
		   $publication_id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$publication_service = $service_factory->get_publication_service();		
		$publication_dto->set_id($publication_id);			
		$result = $publication_service->delete_publication($publication_dto,$user_id); 		
		$publication_array = $publication_service->view_all_publications($user_id); 	
		$request->setAttribute("publication_info",$publication_array);
		$service_factory->commit_txn();
		$message="<b>Publication has been deleted successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}

}
?>