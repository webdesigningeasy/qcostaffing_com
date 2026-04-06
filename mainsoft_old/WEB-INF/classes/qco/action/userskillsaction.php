<?
session_start();
include_once 'servicefactory.php';
include_once 'mainaction.php';
include_once "skillservice.php";

class userskillsaction extends mainaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_skillservice();
		$skills_array = $service->select();
		$service_factory->commit_txn();

		$request->setAttribute("skills_array", $skills_array);
		$_REQUEST["s_inc"] = "userskills";
		return $mapping->findForwardConfig('home');		
	}

	function detail(&$mapping,&$form,&$request,&$response) {
		
		$id = (isset($_REQUEST["id"])) ? $_REQUEST["id"] : "";
		if ($id){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			$skills_detail = $service->select_byid($id);
			$service_factory->commit_txn();

			$request->setAttribute("skills_detail", $skills_detail);
		}
		$_REQUEST["s_inc"] = "userskills_detail";
		return $mapping->findForwardConfig('home');		
	}

	function group(&$mapping,&$form,&$request,&$response) {
		
		$skillid = (isset($_REQUEST["skillid"])) ? $_REQUEST["skillid"] : "";
		if ($skillid){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			$getAllGroups = $service->getAllGroups($skillid);
			$getAllquiz = $service->getAllquiz($skillid);
			if(isset($_REQUEST['submitrate']) && $_REQUEST['submitrate'] == 'Y')
			{
				$service->delete_skill_rating($skillid);
				$service->insert_skill_rating();
				header("location:main.php?do=userskills&action=home");
			}
			$service_factory->commit_txn();	
			$request->setAttribute("getAllGroups", $getAllGroups);
			$request->setAttribute("getAllquiz", $getAllquiz);
			
		}
		$_REQUEST["s_inc"] = "userskills_groups";
		return $mapping->findForwardConfig('home');		
	}

	
}
?>