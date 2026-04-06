<?
session_start();
include_once 'servicefactory.php';
include_once 'Action.php';
include_once 'frameaction.php';
include_once 'formsservice.php';
include_once "tutorialservice.php";
include_once 'tutorialform.php';

class nurseexamsaction extends frameaction {

	function home (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			
			$form->setuid($_REQUEST["id"]);
			$uid = $_REQUEST["id"];
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_forms_service();
			
			$form = $service->select_nurse_byid($form);
			
			$form->settypeform('F');
			$forms_array = $service->view_all_forms($form);
			$formskills_forms = $service->select_formskills_report($form);

			$form->settypeform('S');
			$skills_array = $service->view_all_forms($form);
			$formskills_skills = $service->select_formskills_report($form);
			
			$request->setAttribute("forms_array",$forms_array);
			$request->setAttribute("skills_array",$skills_array);

			$request->setAttribute("formskills_forms",$formskills_forms);
			$request->setAttribute("formskills_skills",$formskills_skills);
			

			$tutorial_service = $service_factory->get_tutorial_service();
			$tutorial_form = new tutorialform();
			$tutorial = $tutorial_service->select($tutorial_form);
			$result = $tutorial_service->select_result_byuid($uid);
			$request->setAttribute("tutorial",$tutorial);
			$request->setAttribute("result",$result);

			$user_detail = $service->select_nurse_byuserid_detail($form);
		    $request->setAttribute("user_detail",$user_detail);
			
			//------------------------- Schedule ------------------------------\\

			include_once "scheduleservice.php";
			
			$schedule_service = $service_factory->get_schedule_service();
			$start_date = date("m/d/Y");
			//make start from monday
			if ($start_date){
				$exp_start_date = explode("/",$start_date);
				$s_m = $exp_start_date[0];
				$s_d = $exp_start_date[1];
				$s_y = $exp_start_date[2];
				$start_date = $s_y."-".$s_m."-".$s_d;
				$start_date = date('m/d/Y', strtotime('last monday', strtotime($start_date)));
			}

			$schedule = $schedule_service->select_new($start_date);
			$get_availibilty_profile = $schedule_service->get_availibilty_profile();

			$request->setAttribute("schedule",$schedule);
			$request->setAttribute("start_date", $start_date);
			$request->setAttribute("get_availibilty_profile", $get_availibilty_profile);
		   $service_factory->commit_txn();		
		   return $mapping->findForwardConfig('home');

		}
	}


	function insert (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!="" && isset($_REQUEST["uid"]) && $_REQUEST["uid"]!="" && isset($_REQUEST["type"]) && ($_REQUEST["type"]=="F" || $_REQUEST["type"]=="S")){
			
			$form->setuid($_REQUEST["uid"]);
			$form->setid($_REQUEST["id"]);
			$form->settypeform($_REQUEST["type"]);

			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_forms_service();
			
			$service->insert_formskills_report($form);
			$form = $service->select_nurse_byid($form);
			# ------------------ exam home ------------------##
			
			$form->settypeform('F');
			$forms_array = $service->view_all_forms($form);
			$formskills_forms = $service->select_formskills_report($form);

			$form->settypeform('S');
			$skills_array = $service->view_all_forms($form);
			$formskills_skills = $service->select_formskills_report($form);
			
			$request->setAttribute("forms_array",$forms_array);
			$request->setAttribute("skills_array",$skills_array);

			$request->setAttribute("formskills_forms",$formskills_forms);
			$request->setAttribute("formskills_skills",$formskills_skills);

			# ------------------ exam home ------------------##
			$uid = $_REQUEST["uid"];
			$tutorial_service = $service_factory->get_tutorial_service();
			$tutorial_form = new tutorialform();
			$tutorial = $tutorial_service->select($tutorial_form);
			$result = $tutorial_service->select_result_byuid($uid);
			$request->setAttribute("tutorial",$tutorial);
			$request->setAttribute("result",$result);

			$user_detail = $service->select_nurse_byuserid_detail($form);
		    $request->setAttribute("user_detail",$user_detail);
			

			//------------------------- Schedule ------------------------------\\

			include_once "scheduleservice.php";
			include_once 'scheduleform.php';
			$schedule_service = $service_factory->get_schedule_service();
			$schedule_form = new scheduleform();
			$schedule_form->setuid($user_detail['userid']);
			$schedule = $schedule_service->select($schedule_form);
			$request->setAttribute("schedule",$schedule);

		   $service_factory->commit_txn();		
		   return $mapping->findForwardConfig('home');

		}
	}


	function delete (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!="" && isset($_REQUEST["uid"]) && $_REQUEST["uid"]!=""){
			
			
			
			$id = $_REQUEST["id"];
			$uid = $_REQUEST["uid"];
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_forms_service();
			$service->delete_formskillsreport($id,$uid);
			
			
			# ------------------ exam home ------------------##
			$form->setuid($_REQUEST["uid"]);
			$form->setid($_REQUEST["id"]);
			$form = $service->select_nurse_byid($form);
			
			
			
			$form->settypeform('F');
			$forms_array = $service->view_all_forms($form);
			$formskills_forms = $service->select_formskills_report($form);

			$form->settypeform('S');
			$skills_array = $service->view_all_forms($form);
			$formskills_skills = $service->select_formskills_report($form);
			
			$request->setAttribute("forms_array",$forms_array);
			$request->setAttribute("skills_array",$skills_array);

			$request->setAttribute("formskills_forms",$formskills_forms);
			$request->setAttribute("formskills_skills",$formskills_skills);
				
			# ------------------ exam home ------------------##
			
			$tutorial_service = $service_factory->get_tutorial_service();
			$tutorial_form = new tutorialform();
			$tutorial = $tutorial_service->select($tutorial_form);
			$result = $tutorial_service->select_result_byuid($uid);
			$request->setAttribute("tutorial",$tutorial);
			$request->setAttribute("result",$result);

			$user_detail = $service->select_nurse_byuserid_detail($form);
		    $request->setAttribute("user_detail",$user_detail);
			

			//------------------------- Schedule ------------------------------\\

			include_once "scheduleservice.php";
			include_once 'scheduleform.php';
			$schedule_service = $service_factory->get_schedule_service();
			$schedule_form = new scheduleform();
			$schedule_form->setuid($user_detail['userid']);
			$schedule = $schedule_service->select($schedule_form);
			$request->setAttribute("schedule",$schedule);

		   $service_factory->commit_txn();	
		   return $mapping->findForwardConfig('home');

		}
	}
}
?>