<?
include_once 'servicefactory.php';
include_once 'mainaction.php';
include_once "scheduleservice.php";

class clientscheduleaction extends mainaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$form->setuid($_SESSION['nurse_login_sessionid']);
		$service = $service_factory->get_schedule_service();
		
		$start_date = date("m/d/Y");
		if (isset($_REQUEST['start_date'])){
			$start_date = $_REQUEST['start_date'];
		}
		if (isset($_REQUEST['start_date']) && isset($_REQUEST['next'])){
			$start_date = $_REQUEST['start_date'];
			$exp_start_date = explode("/",$start_date);
			$s_m = $exp_start_date[0];
			$s_d = $exp_start_date[1];
			$s_y = $exp_start_date[2];
			$d = $s_d+8;
			$m = $s_m;
			$y = $s_y;
			$mktime = date ("m/d/Y", mktime (0,0,0,intval($m),intval($d),intval($y)));
			$start_date = $mktime;
		}else if(isset($_REQUEST['start_date']) && isset($_REQUEST['previous'])){
			$start_date = $_REQUEST['start_date'];
			$exp_start_date = explode("/",$start_date);
			$s_m = $exp_start_date[0];
			$s_d = $exp_start_date[1];
			$s_y = $exp_start_date[2];
			$d = $s_d-6;
			$m = $s_m;
			$y = $s_y;
			$mktime = date ("m/d/Y", mktime (0,0,0,intval($m),intval($d),intval($y)));
			$start_date = $mktime;
		}

		//make start from monday
		if ($start_date){
			$exp_start_date = explode("/",$start_date);
			$s_m = $exp_start_date[0];
			$s_d = $exp_start_date[1];
			$s_y = $exp_start_date[2];
			$start_date = $s_y."-".$s_m."-".$s_d;
			$start_date = date('m/d/Y', strtotime('last monday', strtotime($start_date)));
		}

		$schedule = $service->select_new($start_date);
		$get_availibilty_profile = $service->get_availibilty_profile();
		$request->setAttribute("schedule", $schedule);
		$request->setAttribute("start_date", $start_date);
		$request->setAttribute("get_availibilty_profile", $get_availibilty_profile);

		$this->site_content(&$mapping,&$form,&$request,&$response);	
		$service_factory->commit_txn();

	   return $mapping->findForwardConfig('home');
	}

	function insert(&$mapping,&$form,&$request,&$response) {
		
		$form->setuid($_SESSION['nurse_login_sessionid']);
		$service_factory = new servicefactory();
		$service_factory->begin_txn();

		$service = $service_factory->get_schedule_service();
		$first_date = "";
		if (isset($_REQUEST["start_date0"], $_REQUEST["max_hours0"], $_REQUEST["shift0"], $_REQUEST["note0"]) && $_REQUEST["start_date0"]!=""){
			for ($i=0; $i<7; $i++){
				
				$start_date = $_REQUEST["start_date$i"];
				if ($i==0){
					$first_date = $start_date;
				}
				$max_hours	= $_REQUEST["max_hours$i"];
				$shift		= $_REQUEST["shift$i"];
				$note		= $_REQUEST["note$i"];
				if ($start_date){
					$exp_start_date = explode("/",$start_date);
					$s_m = $exp_start_date[0];
					$s_d = $exp_start_date[1];
					$s_y = $exp_start_date[2];
					$start_date = $s_y."-".$s_m."-".$s_d;
				}
				$service->insert_availibilty($start_date, $max_hours, $shift, $note);				
			}
			
		}
		if (isset($_REQUEST["nextaction"]) && ($_REQUEST["nextaction"]=="next" || $_REQUEST["nextaction"]=="previous") && $first_date){
			$nextaction = $_REQUEST["nextaction"];
			header("location:main.php?do=clientschedule&action=home&start_date=$first_date&$nextaction=7");
			exit;
		}

		/*
		$schedule = $service->select_new($form);
		$request->setAttribute("schedule",$schedule);		
		$this->site_content(&$mapping,&$form,&$request,&$response);
		*/
		$this->home($mapping, $form, $request, $response);
		if (isset($_REQUEST["send"]) && $_REQUEST["send"]!=""){
			$request->setAttribute("mail","yes");
		}

		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('home');
	}


	function availability_profile(&$mapping,&$form,&$request,&$response) {
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();

		$service = $service_factory->get_schedule_service();
		$service->save_availability_profile();				
		$service_factory->commit_txn();
		header("location:main.php?do=clientschedule&action=home");
		exit;
		return $mapping->findForwardConfig('home');
	}

	
	function site_content(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		$id="clientschedule";
		$sitecontent_dto->set_name_id($id);
		$sitecontent_dto = $sitecontent_service->view_site_content($sitecontent_dto);
		if ($sitecontent_dto->get_id()){
			$request->setAttribute("sitecontent_dto",$sitecontent_dto);
			return $sitecontent_dto;
		}else{
			return $mapping->findForwardConfig('index');
		}
		$service_factory->commit_txn();	
	}

}
?>