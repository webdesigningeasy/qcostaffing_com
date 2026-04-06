<?
session_start();
include_once 'servicefactory.php';
include_once 'Action.php';
include_once 'frameaction.php';
include_once 'facilityservice.php';

class fqueryaction extends frameaction {

	function home (&$mapping, &$form, &$request, &$response) {
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_facility_service();
		$form = $service->view_all_facility($form);
		$service_factory->commit_txn();
		$request->setAttribute("form",$form);
		return $mapping->findForwardConfig('home');
	}

	function view (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_facility_service();

			$form = $service->select_by_id($form);
			$service_factory->commit_txn();

			$request->setAttribute("form",$form);
			return $mapping->findForwardConfig('view');
		}
	}

	
	function delete (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_facility_service();			
			$service->delete_byid($form);
			$form = $service->view_all_facility($form);
			$request->setAttribute("form",$form);
			$service_factory->commit_txn();
			$_REQUEST["message"] = "This Query has been deleted!";
			return $mapping->findForwardConfig('home');
		}
	}
}
?>