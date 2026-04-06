<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'systemservice.php';

class systemaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_systemservice();

		$result = $service->select($form);	
		$request->setAttribute("result",$result);
		$_REQUEST['set_inc'] = 'system_home';
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) {

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service			= $service_factory->get_systemservice();

		$facility			= $service->select_cfacility($form);
		$request->setAttribute("facility", $facility);
		$service_factory->commit_txn();

		$request->setAttribute("form", $form);
		$_REQUEST['set_inc'] = 'system';
		
		return $mapping->findForwardConfig('home');
	}

	function save(&$mapping,&$form,&$request,&$response) {
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_systemservice();
		$exist = $service->check($form);
		if (!$exist){
			$service->insert($form);
			$_REQUEST['set_inc'] = 'system_home';
			$this->home($mapping,$form,$request,$response);
		}else{
			$request->setAttribute("form", $form);
			$_REQUEST['set_inc'] = 'system';
			$_REQUEST['msg'] = 'This Facility Code Already Exist!';
			$this->insert($mapping, $form, $request, $response);
		}
		$service_factory->commit_txn();
		
		return $mapping->findForwardConfig('home');
	}


	function view(&$mapping,&$form,&$request,&$response) {
		if ($form->getid()){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_systemservice();
			$result = $service->select_by_id($form);
			
			$_REQUEST['set_inc'] = 'system';
			$this->insert($mapping, $form, $request, $response);
			$request->setAttribute("form", $result);
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}

	function update(&$mapping,&$form,&$request,&$response) {
		if ($form->getid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_systemservice();

			$service->update($form);
			$this->home($mapping,$form,$request,$response);
			$_REQUEST['set_inc'] = 'system_home';			
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}

	function delete(&$mapping,&$form,&$request,&$response) {
		if ($form->getid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_systemservice();
			
			$service->delete($form);
			$this->home($mapping,$form,$request,$response);
			$_REQUEST['set_inc'] = 'system_home';			
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}




	function site_content($id) {		
		$sitecontent_dto = "";
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		
		$sitecontent_dto->set_name_id($id);
		$sitecontent_dto = $sitecontent_service->view_site_content($sitecontent_dto);
		
		$service_factory->commit_txn();	
		return $sitecontent_dto;
	}



	#### Assignment Works

	function detail(&$mapping,&$form,&$request,&$response) {

	}

	function saveNew(&$mapping,&$form,&$request,&$response) {
		
	}

	function cancel(&$mapping,&$form,&$request,&$response) {
		
	}

	function edit(&$mapping,&$form,&$request,&$response) {
		
	}

}
?>