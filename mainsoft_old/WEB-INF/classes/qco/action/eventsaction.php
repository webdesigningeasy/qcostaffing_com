<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'eventsservice.php';
include_once 'eventsdto.php';
//include_once 'publicationservice.php';
//include_once 'publicationdto.php';

class eventsaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 	
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$events_service = $service_factory->get_events_service();		
		$events_array = $events_service->view_all_events($user_id); 	
		$request->setAttribute("events_info",$events_array);
		$service_factory->commit_txn();		
		return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) { 
		return $mapping->findForwardConfig('events');
	}

	function save(&$mapping,&$form,&$request,&$response) {		
		include_once "eventsdto.php";
		$events_dto=new eventsdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$events_service = $service_factory->get_events_service();

		
		$events_dto->set_id($_FILES['filedata']['name']);
		$events_dto->set_tmp_name($_FILES['filedata']['tmp_name']);
		$events_dto->set_size($_FILES['filedata']['size']);
		$events_dto->set_type($_FILES['filedata']['type']);
		$events_dto->set_subject($form->getsubject());
		$events_dto->set_description($form->getdescription1());		
		$result = $events_service->insert_events($events_dto,$user_id); 
		
		$events_array = $events_service->view_all_events($user_id); 	
		$request->setAttribute("events_info",$events_array);
		$service_factory->commit_txn();
		$message="<b>Event has been saved successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}

	function view(&$mapping,&$form,&$request,&$response) {		
		
		
		include_once "eventsdto.php";
		$events_dto=new eventsdto();
		$user_id = $_SESSION['userid'];
		$events_id="";
		if(isset($_REQUEST['id'])){
		   $events_id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$events_service = $service_factory->get_events_service();		
		$events_dto->set_id($events_id);			
		$events_dto = $events_service->view_events($events_dto,$user_id);		
		$request->setAttribute("events",$events_dto);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('events');
	}

	function update(&$mapping,&$form,&$request,&$response) {		
		include_once "eventsdto.php";
		$events_dto=new eventsdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$events_service = $service_factory->get_events_service();

		if(isset($_FILES['filedata'])){
			$events_dto->set_name($_FILES['filedata']['name']);
			$events_dto->set_tmp_name($_FILES['filedata']['tmp_name']);
			$events_dto->set_size($_FILES['filedata']['size']);
			$events_dto->set_type($_FILES['filedata']['type']);
		}
		$events_dto->set_id($form->getid());
		$events_dto->set_subject($form->getsubject());
		$events_dto->set_description($form->getdescription1());		
		$result = $events_service->update_events($events_dto,$user_id); 		
		$events_array = $events_service->view_all_events($user_id); 	
		$request->setAttribute("events_info",$events_array);
		$service_factory->commit_txn();
		$message="<b>Event has been updated successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}

	function delete(&$mapping,&$form,&$request,&$response) {		
		include_once "eventsdto.php";
		$user_id = $_SESSION['userid'];
		$events_dto=new eventsdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$events_service = $service_factory->get_events_service();

		
		$events_dto->set_id($form->getid());
		$events_array = $events_service->delete_events($events_dto); 	
		$events_array = $events_service->view_all_events($user_id); 	
		$request->setAttribute("events_info",$events_array);
		$service_factory->commit_txn();
		$message="<b>Event has been deleted successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}


}
?>