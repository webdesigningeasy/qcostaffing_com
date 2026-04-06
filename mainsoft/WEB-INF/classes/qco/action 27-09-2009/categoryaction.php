<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'categoryservice.php';

class categoryaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_category_service();

		$result = $service->select($form);	
		$request->setAttribute("result",$result);
		$_REQUEST['set_inc'] = 'category_home';
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) {

		$request->setAttribute("form", $form);
		$_REQUEST['set_inc'] = 'category';
		return $mapping->findForwardConfig('home');
	}

	function save(&$mapping,&$form,&$request,&$response) {
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_category_service();
		
		$service->insert($form);
		$this->home(&$mapping,&$form,&$request,&$response);
		$_REQUEST['set_inc'] = 'category_home';
		$service_factory->commit_txn();
		
		return $mapping->findForwardConfig('home');
	}


	function view(&$mapping,&$form,&$request,&$response) {
		if ($form->getid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_category_service();
			$result = $service->select_by_id($form);
			$request->setAttribute("form", $result);
			$_REQUEST['set_inc'] = 'category';
			
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}

	function update(&$mapping,&$form,&$request,&$response) {
		if ($form->getid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_category_service();

			$service->update($form);
			
			$this->home($mapping,$form,$request,$response);
			
			$_REQUEST['set_inc'] = 'category_home';			
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}

	function delete(&$mapping,&$form,&$request,&$response) {
		if ($form->getid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_category_service();
			
			
			$service->delete($form);
			$this->home($mapping,$form,$request,$response);

			$_REQUEST['set_inc'] = 'category_home';			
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

	function upload($_FILES){
		$name = '';
		if (isset($_FILES['file']['name'])){
			
			$tmp_name = $_FILES['file']['tmp_name'];
			$name = time()."_".$_FILES['file']['name'];
			$upload_path = getcwd()."/logo/".$name;
			move_uploaded_file($tmp_name, $upload_path);
		}

		return $name;
	}

	function delete_file($file_name){
		if (file_exists($file_name))
			unlink($file_name);
	}

}
?>