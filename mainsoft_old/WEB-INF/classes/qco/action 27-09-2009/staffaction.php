<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once "staffdto.php";
include_once "staffservice.php";

class staffaction extends frameaction {

	function insert(&$mapping, &$form, &$request, &$response){
		if ($form->gettitle()){
			
			$staff_dto = new staffdto();
			$staff_dto->set_id($form->getid());
			$staff_dto->set_title($form->gettitle());
			$staff_dto->set_description(stripslashes($form->getdescription1()));
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$staff_service = $service_factory->get_staff_service();
			$staff_service->insert_staff($staff_dto);
			$staff_dto = $staff_service->select_staff();
			$request->setAttribute("staff",$staff_dto);
			$service_factory->commit_txn();
			$message="<b>Member has been saved successfully.</b>";
		    $request->setAttribute("message",$message);
			return $mapping->findForwardConfig('view');

		}else
			return $mapping->findForwardConfig('staff');
	}

	function update(&$mapping, &$form, &$request, &$response){
		if (isset($_REQUEST['mode']) && $_REQUEST['mode']=="update" && $form->getid() !=""){
			$staff_dto = new staffdto();
			$staff_dto->set_id($form->getid());
			$staff_dto->set_title($form->gettitle());
			$staff_dto->set_description(stripslashes($form->getdescription1()));
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$staff_service = $service_factory->get_staff_service();
			$staff_service->update_staff($staff_dto);
			$staff_dto = $staff_service->select_staff();
			$request->setAttribute("staff",$staff_dto);
			$service_factory->commit_txn();
			$message="<b>Member has been updated successfully.</b>";
		    $request->setAttribute("message",$message);
			return $mapping->findForwardConfig('view');
			
		}else if ($form->getid()){

			$staff_dto = new staffdto();
			$staff_dto->set_id($form->getid());
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$staff_service = $service_factory->get_staff_service();
			$staff_dto = $staff_service->select_staff_byid($staff_dto);
			$request->setAttribute("staffdto",$staff_dto);
			$service_factory->commit_txn();
			return $mapping->findForwardConfig('staff');
		}else{
			return $mapping->findForwardConfig('view');
		}
	}

	function view(&$mapping, &$form, &$request, &$response){
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$staff_service = $service_factory->get_staff_service();
		$staff_dto = $staff_service->select_staff();
		$request->setAttribute("staff",$staff_dto);
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('view');
	}

	function detail(&$mapping, &$form, &$request, &$response){
		return $mapping->findForwardConfig('staff');
	}

	function delete(&$mapping, &$form, &$request, &$response){
		if ($form->getid()){
			$staff_dto = new staffdto();
			$staff_dto->set_id($form->getid());
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$staff_service = $service_factory->get_staff_service();
			$staff_service->delete_staff($staff_dto);
			$staff_dto = $staff_service->select_staff();
			$request->setAttribute("staff",$staff_dto);
			$service_factory->commit_txn();
			$message="<b>Member has been deleted successfully.</b>";
		    $request->setAttribute("message",$message);
		}
		return $mapping->findForwardConfig('view');

	}
	function cancel(&$mapping, &$form, &$request, &$response){
		return $mapping->findForwardConfig('cancel');
	}
}
?>