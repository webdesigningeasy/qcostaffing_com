<?
include_once 'servicefactory.php';
include_once 'mainaction.php';
include_once 'newsservice.php';
include_once 'newsdto.php';

class clientnewsaction extends mainaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$this->site_content(&$mapping,&$form,&$request,&$response);

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		
		$news_service = $service_factory->get_news_service();		
		$news_array = $news_service->view_all_news_active(); 	
		$request->setAttribute("news_info",$news_array);
		$service_factory->commit_txn();		
	   return $mapping->findForwardConfig('home');
		
	}

	
	function view(&$mapping,&$form,&$request,&$response) {	
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"] !=""){
		
			include_once "newsdto.php";
			$news_dto=new newsdto();
			
			$news_id=$_REQUEST['id'];
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$news_service = $service_factory->get_news_service();		
			$news_dto->set_id($news_id);			
			$news_dto = $news_service->view_news($news_dto);		
			$request->setAttribute("news",$news_dto);
			$service_factory->commit_txn();			
			return $mapping->findForwardConfig('news_details');
		}else{
			$this->home(&$mapping,&$form,&$request,&$response);
			return $mapping->findForwardConfig('home');
		}
	}

	function site_content(&$mapping,&$form,&$request,&$response) {		
		
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		$id="clientnews_page";
		$sitecontent_dto->set_name_id($id);
		$sitecontent_dto = $sitecontent_service->view_site_content($sitecontent_dto);
		if ($sitecontent_dto->get_id()){
			$request->setAttribute("sitecontent_dto",$sitecontent_dto);
			//return $sitecontent_dto;
		}else{
			//return $mapping->findForwardConfig('index');
		}
		$service_factory->commit_txn();	
	}
}
?>