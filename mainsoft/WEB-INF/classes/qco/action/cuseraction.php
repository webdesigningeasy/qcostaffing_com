<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once "cuserservice.php";

class cuseraction extends frameaction {

	function home(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		
		$service = $service_factory->get_cuser_service();
		$result = $service->select($form);
		$service_factory->commit_txn();
		
		$_REQUEST['set_inc'] = "client_user_home";

		$request->setAttribute("result",$result);
		return $mapping->findForwardConfig('home');

	}

	function insert(&$mapping, &$form, &$request, &$response){

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();

		$result = $service->select_cfacility($form);
		$request->setAttribute("result",$result);
		$request->setAttribute("form",$form);
		$_REQUEST['set_inc'] = "client_user";
		
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
	}
	

	function save(&$mapping, &$form, &$request, &$response){

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();
		
		$check_type = '';
		if (isset($_REQUEST['check_type'])){
			$check_type = serialize($_REQUEST['check_type']);
		}
		
		$form->setchecktype($check_type);
		$exist = $service->check_user($form);
		if (!$exist){
			
			$service->insert($form);
			$this->home(&$mapping, &$form, &$request, &$response);
			
			$message="<b>Member has been updated successfully.</b>";
			$request->setAttribute("message",$message);
			$_REQUEST['set_inc'] = "client_user_home";
		
		}else{
			$_REQUEST['msg'] = "<b>User already exist!.</b>";
			$result = $service->select_cfacility($form);
			$request->setAttribute("result",$result);
			$request->setAttribute("form",$form);
			$_REQUEST['set_inc'] = "client_user";
		}

		
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
	}


	function update(&$mapping, &$form, &$request, &$response){
		
		$check_type = '';
		if (isset($_REQUEST['check_type'])){
			$check_type = serialize($_REQUEST['check_type']);
		}
		
		$form->setchecktype($check_type);

		if ($form->getid()){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cuser_service();

			$service->update($form);

			$_REQUEST['msg'] ="<b>Member has been updated successfully.</b>";

			$this->home($mapping, $form, $request, $response);

			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}

	function delete(&$mapping, &$form, &$request, &$response){
		if ($form->getid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cuser_service();
			$service->delete($form);			
			$service_factory->commit_txn();
		}
		$this->home(&$mapping, &$form, &$request, &$response);
		return $mapping->findForwardConfig('home');

	}


	function view(&$mapping, &$form, &$request, &$response){

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();

		if ($form->getid() && $form->getactive()){
			
			$service->activate($form);			
			$this->home(&$mapping, &$form, &$request, &$response);

		}else if ($form->getid()) {
			$result = $service->select_cfacility($form);
			$request->setAttribute("result",$result);
			$form = $service->select_byid($form);
			$request->setAttribute("form",$form);
			$_REQUEST['set_inc'] = "client_user";
		
		}

		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');

	}

	function saveNew(&$mapping, &$form, &$request, &$response){
		include_once 'formsservice.php';
		include_once "ctutorialservice.php";
		include_once 'tutorialform.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();
		if (isset($_REQUEST['update_n_aplicable']) && $_REQUEST['update_n_aplicable']!=''){
			
			$uid = $form->getid();
			$service->delete_n_aplicable($uid);
			if (isset($_REQUEST['n_aplicable'])){
				$n_aplicable = $_REQUEST['n_aplicable'];
				
				for ($i=0; $i<count($n_aplicable); $i++){
					$id = md5(uniqid(rand(), true));
					$n_aplicable_id = $n_aplicable[$i];				
					$service->update_n_aplicable($id, $uid, $n_aplicable_id);
				}
			}
		}
		if ($form->getid() && $form->getcode()){
			$uid = $form->getid();
			$tutorial_service = $service_factory->get_ctutorial_service();
			$tutorial_form = new tutorialform();

			$facility_info = $service->select_facility_by_code($form);
			$user_detail = $service->select_byid($form);
			
			$tutorial_form->setid($facility_info['id']);
			$tutorial = $tutorial_service->select_by_fid($tutorial_form);
			$result = $tutorial_service->select_result_byuid($uid);
			$n_aplicable = $service->select_n_aplicable($uid);
			$request->setAttribute("tutorial",$tutorial);
			$request->setAttribute("result",$result);
			$request->setAttribute("user_detail",$user_detail);
			$request->setAttribute("facility_info",$facility_info);
			$request->setAttribute("n_aplicable",$n_aplicable);
		
		}

		$service_factory->commit_txn();
		return $mapping->findForwardConfig('client_exams');

	}

	

	######################## QUIZ #############################

	function quizhome(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();
		if ($form->getid()){
			$result = $service->select_byid($form);		
			$quiz = $service->select_quiz($form);
			$request->setAttribute("result",$result);
			$request->setAttribute("quiz",$quiz);
			
			$_REQUEST['set_inc'] = "client_quiz";

		}else{
			$this->home(&$mapping, &$form, &$request, &$response);
			$_REQUEST['set_inc'] = "client_tutorial";
		}
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
	}

	function quizinsert(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();
		if ($form->getid() && $form->getqid()){

			$service->insert_quiz($form);
			$result = $service->select_byid($form);		
			$quiz = $service->select_quiz($form);
			$request->setAttribute("result",$result);
			$request->setAttribute("quiz",$quiz);
			$_REQUEST['set_inc'] = "client_quiz";
			

		}else if ($form->getid()){
			
			$request->setAttribute("result",$form);
			$_REQUEST['set_inc'] = "client_addquiz";
			

		}else{

			$this->home(&$mapping, &$form, &$request, &$response);
			$_REQUEST['set_inc'] = "client_tutorial";
		}
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
	}

	function quizupdate(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();

		if ($form->getid() && $form->getqid() && isset($_REQUEST['mode']) && $_REQUEST['mode']=="update"){

			$service->update_quiz($form);
			
			$result = $service->select_byid($form);		
			$quiz = $service->select_quiz($form);
			$request->setAttribute("result",$result);
			$request->setAttribute("quiz",$quiz);

			$_REQUEST['set_inc'] = "client_quiz";

		}else if ($form->getqid()){
			$result = $service->select_quizby_qid($form);
			$request->setAttribute("result",$result);

			$_REQUEST['set_inc'] = "client_addquiz";
			

		}else{

			$this->home(&$mapping, &$form, &$request, &$response);
			$_REQUEST['set_inc'] = "client_tutorial";
		}
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
	}

	function quizdelete(&$mapping, &$form, &$request, &$response){
		if ($form->getqid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cuser_service();
			$service->delete_quiz($form);			
			
		}
		$result = $service->select_byid($form);		
		$quiz = $service->select_quiz($form);
		$request->setAttribute("result",$result);
		$request->setAttribute("quiz",$quiz);
		$service_factory->commit_txn();
		$_REQUEST['set_inc'] = "client_quiz";
		return $mapping->findForwardConfig('home');

	}

}
?>