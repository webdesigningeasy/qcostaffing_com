<?
include_once 'servicefactory.php';
include_once 'clientmainaction.php';
include_once 'formsservice.php';
include_once "ctutorialservice.php";
include_once 'tutorialform.php';

class cformsaction extends clientmainaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$this->site_content($mapping, $form, $request, $response);

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$tutorial_service	= $service_factory->get_ctutorial_service();
		
		if (isset($_SESSION['client_fid'])){
			$getFacilityById = $tutorial_service->getFacilityById($_SESSION['client_fid']);
			$request->setAttribute("getFacilityById",$getFacilityById);
		}
		$uid = "";
		if (isset($_SESSION['client_id_sessionid']))
			$uid = $_SESSION['client_id_sessionid'];
		else if (isset($_REQUEST['direct_uid']) && $_REQUEST['direct_uid']!='' && isset($_REQUEST['fid']) && $_REQUEST['fid']!=''){
			
			$uid = $_SESSION['client_id_sessionid'] = $_REQUEST['direct_uid'];
			$tutorial_service->set_facility_session($_REQUEST['fid']);
		}
		if (isset($_REQUEST['groupid']) && $_REQUEST['groupid']!=''){
			$groupid = $_REQUEST['groupid'];
			include_once "cuserservice.php";
			$cuser_service		= $service_factory->get_cuser_service();			
			$tutorial_form		= new tutorialform();
			
			$tutorial			= $tutorial_service->select_group_byid($groupid);
			$result				= $tutorial_service->select_result_byuid($uid);
			$profile			= $tutorial_service->select_profile_byuid($uid);
			$request->setAttribute("tutorial",$tutorial);
			$request->setAttribute("result",$result);
			$request->setAttribute("profile",$profile);
			
			$return		= "home";
		}else{
			$all_group	= $tutorial_service->select_group_byfid();
			$request->setAttribute("all_group",$all_group);
			$return		= "group_home";
		}

	   $service_factory->commit_txn();		
	   return $mapping->findForwardConfig($return);
		
	}

	function insert(&$mapping,&$form,&$request,&$response) {
		$id="";
		if(isset($_REQUEST['id'])){
		  $id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();

		$tutorial_service = $service_factory->get_ctutorial_service();

		$tutorial_form = new tutorialform();
		$tutorial_form->setid($id);
		$tutorial = $tutorial_service->select_byid($tutorial_form);
		$request->setAttribute("tutorial",$tutorial);
		
		$quiz = $tutorial_service->select_quiz($tutorial_form);
		$request->setAttribute("quiz",$quiz);
		
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('quiz');
	}

	function save(&$mapping,&$form,&$request,&$response) {		
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$tutorial_service = $service_factory->get_ctutorial_service();
		
		$id="";
		if(isset($_REQUEST['id'])){
		  $id=$_REQUEST['id'];
		}
		$fullarray = array();
		if(isset($_REQUEST['size']) && $_REQUEST['size']>0 && $id!=""){
			
			$tutorial_form = new tutorialform();
			$tutorial_form->setid($id);
			$tutorial = $tutorial_service->select_byid($tutorial_form);
			$fullarray['tutorial'] = $tutorial->gettitle();
			$fullarray['array'] = array();
			$array = $fullarray['array'];
			$j=0;
			$k =0;
			for ($i=0; $i<$_REQUEST['size']; $i++){

				if (isset($_REQUEST["selectquestion$i"]))
					$array['selectquestion'][$i] = $_REQUEST["selectquestion$i"];
				else
					$k++;

				$array['qid'][$i] = $_REQUEST["qid$i"];

				$tutorial_form = new tutorialform();
				$tutorial_form->setqid($array['qid'][$i]);
				$quiz = $tutorial_service->select_quizby_qid($tutorial_form);
				
				$array['ans'][$i] = $quiz->getans();
				$array['q'][$i] = $quiz->getq();
				if (isset($array['selectquestion'][$i]) && $array['selectquestion'][$i]==$array['ans'][$i]){
					$j++;
				}
			}
			if ($fullarray['tutorial']){

				$total = round($j*100/$i,2);
				$fullarray['total'] = $total;
				$fullarray['skip'] = $k;
				$fullarray['array'] = $array;
				$resultid = $_REQUEST['resultid'];
				$tutorialid = $tutorial->getid();
				$uid = $_SESSION['client_id_sessionid'];
				$mark = $total;
				$serialarray = serialize($fullarray);
				$tutorial_service->insert_result($id, $resultid,$tutorialid,$uid,$mark,$serialarray);
			}
		}
		$all_report_email = $tutorial_service->all_report_email();
		if (isset($_SESSION['group_sesssion_id']) && $_SESSION['group_sesssion_id']!=''){
			$group_info		  = $tutorial_service->select_group_byid($_SESSION['group_sesssion_id']);
			$request->setAttribute("group_info", $group_info);
		}
		$request->setAttribute("all_report_email", $all_report_email);
		$request->setAttribute("fullarray", $fullarray);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('result');
	}


	function detail(&$mapping,&$form,&$request,&$response) {		
		
		
		$id="";
		if(isset($_REQUEST['id'])){
		  $id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();

		$tutorial_service = $service_factory->get_ctutorial_service();
		
		$tutorial_form = new tutorialform();
		$tutorial_form->setid($id);
		$tutorial = $tutorial_service->select_byid($tutorial_form);
		$request->setAttribute("tutorial",$tutorial);
		
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('tutorial');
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

	function site_content(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		$id="clientforms";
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

	function view(&$mapping,&$form,&$request,&$response) {	
		
		if (isset($_REQUEST['fullarray']) && $_REQUEST['fullarray']!=''){
			$fullarray = @unserialize(stripslashes($_REQUEST['fullarray']));
			$request->setAttribute("fullarray", $fullarray);
		}
		return $mapping->findForwardConfig('result_popup');
	}

}
?>