<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'formsservice.php';
include_once 'newsdto.php';

class formsaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		
		if(isset($_REQUEST['type']) && ( $_REQUEST['type'] == "F" || $_REQUEST['type'] == "S" ) ){
			$form->settypeform($_REQUEST['type']);
		}
		$service = $service_factory->get_forms_service();		
		$forms_array = $service->view_all_forms($form); 	
		$request->setAttribute("forms_array",$forms_array);

	   $service_factory->commit_txn();		
	   return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) {
	  $_REQUEST['type'] = $form->gettypeform();
	  $request->setAttribute("forms",$form);
	  return $mapping->findForwardConfig('forms');
	}

	function save(&$mapping,&$form,&$request,&$response) {		
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_forms_service();

		if(isset($_FILES['filedata'])){
			$form->setfilename($_FILES['filedata']['name']);
			$form->setfiledata($_FILES['filedata']['tmp_name']);
		}

		
		
		$service->insert_forms($form); 		
		
		$forms_array = $service->view_all_forms($form); 
		$_REQUEST['type'] = $form->gettypeform();
		$request->setAttribute("forms_array",$forms_array);
		$message="<b>your information has been saved successfully.</b>";
		$request->setAttribute("message",$message);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('home');
	}


	function view(&$mapping,&$form,&$request,&$response) {		
		
		
		$id="";
		if(isset($_REQUEST['id'])){
		   $id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();

		$service = $service_factory->get_forms_service();
		
		if(isset($_REQUEST['type']) && ( $_REQUEST['type'] == "F" || $_REQUEST['type'] == "S" ) ){
			$form->settypeform($_REQUEST['type']);
		}
		$form->settypeform($_REQUEST['type']);
		$form->setid($id);
		$forms = $service->view_byid($form);
		$request->setAttribute("forms",$forms);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('forms');
	}

	function update(&$mapping,&$form,&$request,&$response) {		
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_forms_service();

		if(isset($_FILES['filedata']) && $_FILES['filedata']['name'] !=""){
			$form->setfilename($_FILES['filedata']['name']);
			$form->setfiledata($_FILES['filedata']['tmp_name']);
		}

		
		
		$service->update_form($form); 		
		
		$forms_array = $service->view_all_forms($form); 
		$_REQUEST['type'] = $form->gettypeform();
		$request->setAttribute("forms_array",$forms_array);
		$message="<b>your information has been saved successfully.</b>";
		$request->setAttribute("message",$message);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('home');

	}


	function delete(&$mapping,&$form,&$request,&$response) {		
		
		$id="";
		if(isset($_REQUEST['id'])){
		   $id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();

		$service = $service_factory->get_forms_service();
		
		$service->delete_form($id); 	
		
		if(isset($_REQUEST['type']) && ( $_REQUEST['type'] == "F" || $_REQUEST['type'] == "S" ) ){
			$form->settypeform($_REQUEST['type']);
		}

		$forms_array = $service->view_all_forms($form); 	
		$request->setAttribute("forms_array",$forms_array);
		$service_factory->commit_txn();	
		$message="<b>your information has been deleted successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}

}
?>