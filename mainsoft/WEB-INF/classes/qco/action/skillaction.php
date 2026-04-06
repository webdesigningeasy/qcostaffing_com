<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once "skillservice.php";

class skillaction extends frameaction {

	function home(&$mapping, &$form, &$request, &$response){
	
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_skillservice();
		
		if (isset($_REQUEST["del_id"]) && $_REQUEST["del_id"]!=""){
			$service->delete_skill($_REQUEST["del_id"]);
		}
		
		$result = $service->select();
		$service_factory->commit_txn();
		
		$request->setAttribute("result", $result);
		$_REQUEST['set_inc'] = 'manage_skills';
		return $mapping->findForwardConfig('home');

	}
	
	function insert(&$mapping, &$form, &$request, &$response){
		
		if (isset($_REQUEST["save"]) && $_REQUEST["save"]!=""){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
				$service->update();
			}else{
				$service->insert();
			}			
			$service_factory->commit_txn();
			header("location:main.php?do=skill&action=home&msg=skill has been added successfully.");
		}
		$_REQUEST['set_inc'] = 'addskill';
		return $mapping->findForwardConfig('home');
	}
	

	function update(&$mapping, &$form, &$request, &$response){
		if (isset($_REQUEST['id']) && $_REQUEST['id']!=""){

			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			$result = $service->select_byid($_REQUEST['id']);
			$request->setAttribute("result", $result);
			$service_factory->commit_txn();
		}

		$_REQUEST['set_inc'] = 'addskill';
		return $mapping->findForwardConfig('home');
	}
	

	function group(&$mapping, &$form, &$request, &$response){
		if (isset($_REQUEST['skill_id']) && $_REQUEST['skill_id']!=""){

			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			if (isset($_REQUEST["del_id"]) && $_REQUEST["del_id"]!=""){
				$service->delete_skill_group($_REQUEST["del_id"]);
				$_REQUEST["msg"] = "Skill Group has been delete successfully.";
			}
			$getAllGroups = $service->getAllGroups($_REQUEST['skill_id']);
			$request->setAttribute("getAllGroups", $getAllGroups);
			$service_factory->commit_txn();
		}

		$_REQUEST['set_inc'] = 'manage_group';
		return $mapping->findForwardConfig('home');
	}

	function add_skill_group(&$mapping, &$form, &$request, &$response){
		
		if (isset($_REQUEST["save"], $_REQUEST["skill_id"]) && $_REQUEST["skill_id"]!="" && $_REQUEST["save"]!=""){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
				$service->update_skill_group();
			}else{
				$service->insert_skill_group();
			}			
			$service_factory->commit_txn();
			$skill_id = $_REQUEST["skill_id"];
			header("location:main.php?do=skill&action=group&skill_id=".$skill_id."&msg=Skill Group has been added successfully.");
		}
		$_REQUEST['set_inc'] = 'addskillgroup';
		return $mapping->findForwardConfig('home');
	}
	
	function update_skill_group(&$mapping, &$form, &$request, &$response){
		if (isset($_REQUEST['id'], $_REQUEST['skill_id']) && $_REQUEST['skill_id']!="" && $_REQUEST['id']!=""){

			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			$result = $service->getSkillGroupById($_REQUEST['id'], $_REQUEST['skill_id']);
			$request->setAttribute("result", $result);
			$service_factory->commit_txn();
		}

		$_REQUEST['set_inc'] = 'addskillgroup';
		return $mapping->findForwardConfig('home');
	}

	function skill_quiz(&$mapping, &$form, &$request, &$response){
		if (isset($_REQUEST['skill_id']) && $_REQUEST['skill_id']!=""){

			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			if (isset($_REQUEST["del_id"]) && $_REQUEST["del_id"]!=""){
				$service->delete_skill_quiz($_REQUEST["del_id"]);
				$_REQUEST["msg"] = "Skill Quiz has been delete successfully.";
			}
			$getAllquiz = $service->getAllquiz($_REQUEST['skill_id']);
			$request->setAttribute("getAllquiz", $getAllquiz);
			$service_factory->commit_txn();
		}

		$_REQUEST['set_inc'] = 'manage_quiz';
		return $mapping->findForwardConfig('home');
	}

	function add_skill_quiz(&$mapping, &$form, &$request, &$response){
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_skillservice();
		//echo '<pre>';var_dump($_REQUEST);
		if (isset($_REQUEST["save"], $_REQUEST["skill_id"]) && $_REQUEST["skill_id"]!="" && $_REQUEST["save"]!=""){
			
			if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
				$service->update_skill_quiz();
			}else{
				$service->insert_skill_quiz();
			}			
			$service_factory->commit_txn();
			$skill_id = $_REQUEST["skill_id"];
			header("location:main.php?do=skill&action=skill_quiz&skill_id=".$skill_id."&msg=Skill Quiz has been added successfully.");
		}
		$getAllGroups = $service->getAllGroups($_REQUEST["skill_id"]);
		$request->setAttribute("getAllGroups", $getAllGroups);
		$service_factory->commit_txn();

		$_REQUEST['set_inc'] = 'add_skill_quiz';
		return $mapping->findForwardConfig('home');
	}
	
	function update_skill_quiz(&$mapping, &$form, &$request, &$response){
		if (isset($_REQUEST['id'], $_REQUEST['skill_id']) && $_REQUEST['skill_id']!="" && $_REQUEST['id']!=""){

			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			
			$result = $service->getSkillQuizById($_REQUEST['id'], $_REQUEST['skill_id']);
			$request->setAttribute("result", $result);
			
			$getAllGroups = $service->getAllGroups($_REQUEST["skill_id"]);
			$request->setAttribute("getAllGroups", $getAllGroups);
			$service_factory->commit_txn();
		}
		
		$_REQUEST['set_inc'] = 'add_skill_quiz';
		return $mapping->findForwardConfig('home');
	}

	function userskill(&$mapping, &$form, &$request, &$response){

		if (isset($_REQUEST['userid']) && $_REQUEST['userid']!=""){

			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			
			$result = $service->select();
			$getNurseInfo = $service->getNurseInfo($_REQUEST['userid']);
			$getSkillsByUserId = $service->getSkillsByUserId($_REQUEST['userid']);
			$service_factory->commit_txn();
			
			$request->setAttribute("skills_array", $result);
			$request->setAttribute("getNurseInfo", $getNurseInfo);
			$request->setAttribute("getSkillsByUserId", $getSkillsByUserId);
		}

		$_REQUEST['set_inc'] = 'userskills_home';
		return $mapping->findForwardConfig('home');
	}
	function printUserSkill(&$mapping, &$form, &$request, &$response){

		if (isset($_REQUEST['userid'], $_REQUEST['skillid']) && $_REQUEST['userid']!="" && $_REQUEST['skillid']!=""){
			$skillid = $_REQUEST['skillid'];
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_skillservice();
			
			$result = $service->select_byid($skillid);
			$getNurseInfo = $service->getNurseInfo($_REQUEST['userid']);
			$getSkillRatingByUserId = $service->getSkillRatingByUserId($_REQUEST['userid'], $skillid);
			
			$getAllGroups = $service->getAllGroups($skillid);

			$service_factory->commit_txn();
			
			$request->setAttribute("skills_array", $result);
			$request->setAttribute("getNurseInfo", $getNurseInfo);
			$request->setAttribute("getAllGroups", $getAllGroups);
			$request->setAttribute("getSkillRatingByUserId", $getSkillRatingByUserId);
		}
		$_REQUEST["print"] = "Y";
		$_REQUEST['set_inc'] = 'print_user_skill';
		return $mapping->findForwardConfig('home');
	}

	

}
?>