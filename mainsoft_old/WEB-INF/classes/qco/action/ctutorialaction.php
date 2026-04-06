<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once "ctutorialservice.php";

class ctutorialaction extends frameaction {

	function home(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		
		$service = $service_factory->get_ctutorial_service();
		$result = $service->select($form);
		$service_factory->commit_txn();
		
		$_REQUEST['set_inc'] = "client_tutorial";

		$request->setAttribute("result",$result);
		return $mapping->findForwardConfig('home');

	}
	function insert(&$mapping, &$form, &$request, &$response){
		if ($form->getid() && $form->getfid()){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_ctutorial_service();
			$service->insert($form);
			$this->home(&$mapping, &$form, &$request, &$response);
			$service_factory->commit_txn();

			$message="<b>Member has been updated successfully.</b>";
		    $request->setAttribute("message",$message);
			$_REQUEST['set_inc'] = "client_tutorial";

		}else if ($form->getfid()){
			$_REQUEST['set_inc'] = "client_addtutorial";
		}

		return $mapping->findForwardConfig('home');
	}

	function update(&$mapping, &$form, &$request, &$response){
		if (isset($_REQUEST['mode']) && $_REQUEST['mode']=="update"){

			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_ctutorial_service();
			$service->update($form);
			$this->home($mapping, $form, $request, $response);
			$service_factory->commit_txn();
			
			$message="<b>Member has been updated successfully.</b>";
		    $request->setAttribute("message",$message);
			
			$_REQUEST['set_inc'] = "client_tutorial";

		}else{
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_ctutorial_service();
			$result = $service->select_byid($form);			
			$service_factory->commit_txn();
			$request->setAttribute("result",$result);
			$_REQUEST['set_inc'] = "client_addtutorial";
			
		}

		return $mapping->findForwardConfig('home');
	}

	function delete(&$mapping, &$form, &$request, &$response){
		if ($form->getid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_ctutorial_service();
			$service->delete($form);			
			$service_factory->commit_txn();
		}
		$this->home(&$mapping, &$form, &$request, &$response);
		return $mapping->findForwardConfig('home');

	}

	######################## QUIZ #############################

	function quizhome(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_ctutorial_service();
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
		$service = $service_factory->get_ctutorial_service();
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
		$service = $service_factory->get_ctutorial_service();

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
			$service = $service_factory->get_ctutorial_service();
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