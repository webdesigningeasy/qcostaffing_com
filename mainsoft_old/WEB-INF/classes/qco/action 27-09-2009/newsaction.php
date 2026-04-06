<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'newsservice.php';
include_once 'newsdto.php';

class newsaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$news_service = $service_factory->get_news_service();		
		$news_array = $news_service->view_all_news(); 	
		$request->setAttribute("news_info",$news_array);
		$service_factory->commit_txn();		
	   return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) { 	
		
	  return $mapping->findForwardConfig('news');
		
	}

	function save(&$mapping,&$form,&$request,&$response) {		
		include_once "newsdto.php";
		$news_dto=new newsdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$news_service = $service_factory->get_news_service();
		

		if(isset($_FILES['filedata'])){
				$news_dto->set_name($_FILES['filedata']['name']);
				$news_dto->set_tmp_name($_FILES['filedata']['tmp_name']);
				$news_dto->set_size($_FILES['filedata']['size']);
				$news_dto->set_type($_FILES['filedata']['type']);
		}
		$news_dto->set_subject($form->getsubject());
		$news_dto->set_description($form->getdescription1());
		
		if ($form->getshow())
			$news_dto->set_show($form->getshow());
		else
			$news_dto->set_show("N");

		$news_dto->set_uploadedby($form->getuploadedby());
		$news_dto->set_uploaded_date($form->getuploaded_date());
		
		$result = $news_service->insert_news($news_dto); 		
		
		$news_array = $news_service->view_all_news(); 	
		$request->setAttribute("news_info",$news_array);
		$message="<b>News has been saved successfully.</b>";
		$request->setAttribute("message",$message);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('home');
	}


	function view(&$mapping,&$form,&$request,&$response) {		
		
		
		include_once "newsdto.php";
		$news_dto=new newsdto();
		$user_id = $_SESSION['userid'];
		$news_id="";
		if(isset($_REQUEST['id'])){
		   $news_id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$news_service = $service_factory->get_news_service();		
		$news_dto->set_id($news_id);			
		$news_dto = $news_service->view_news($news_dto);		
		$request->setAttribute("news",$news_dto);
		$service_factory->commit_txn();			
		return $mapping->findForwardConfig('news');
	}

	function update(&$mapping,&$form,&$request,&$response) {		
		include_once "newsdto.php";
		$news_dto=new newsdto();
		$user_id = $_SESSION['userid'];
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$news_service = $service_factory->get_news_service();

		if(isset($_FILES['filedata'])){
			$news_dto->set_name($_FILES['filedata']['name']);
			$news_dto->set_tmp_name($_FILES['filedata']['tmp_name']);
			$news_dto->set_size($_FILES['filedata']['size']);
			$news_dto->set_type($_FILES['filedata']['type']);
		}
		$news_dto->set_id($form->getid());
		$news_dto->set_subject($form->getsubject());
		$news_dto->set_description($form->getdescription1());	
		if ($form->getshow())
			$news_dto->set_show($form->getshow());
		else
			$news_dto->set_show("N");

		$news_dto->set_uploadedby($form->getuploadedby());
		$news_dto->set_uploaded_date($form->getuploaded_date());

		$result = $news_service->update_news($news_dto); 		
		$news_array = $news_service->view_all_news(); 	
		$request->setAttribute("news_info",$news_array);
		$service_factory->commit_txn();
		$message="<b>News has been updated successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}


	function delete(&$mapping,&$form,&$request,&$response) {		
		include_once "newsdto.php";
		$news_dto=new newsdto();
		$user_id = $_SESSION['userid'];
		$news_id="";
		if(isset($_REQUEST['id'])){
		   $news_id=$_REQUEST['id'];
		}
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$news_service = $service_factory->get_news_service();		
		$news_dto->set_id($news_id);			
		$result = $news_service->delete_news($news_dto); 		
		$news_array = $news_service->view_all_news(); 	
		$request->setAttribute("news_info",$news_array);
		$service_factory->commit_txn();	
		$message="<b>News has been deleted successfully.</b>";
		$request->setAttribute("message",$message);
		return $mapping->findForwardConfig('home');
	}

}
?>