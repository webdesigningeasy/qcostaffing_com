<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'importservice.php';

class importaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		if (isset($_REQUEST['table']) && isset($_FILES)){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_importservice();
			if ($_REQUEST['table'] == 'user'){
				$array = $service->set_array();
				
				for ($i=0; $i<count($array); $i++){
					$service->insert_user($array[$i]);	
				}
				$_REQUEST['msg'] = '<FONT COLOR="red">All users have been loaded.</FONT>';
			}
			$service_factory->commit_txn();
		}
		$_REQUEST['set_inc'] = 'import_excel';
		return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) {

	}

	function save(&$mapping,&$form,&$request,&$response) {
	
	}


	function view(&$mapping,&$form,&$request,&$response) {
		
	}

	function update(&$mapping,&$form,&$request,&$response) {
	
	}

	function delete(&$mapping,&$form,&$request,&$response) {
		
	}




	function site_content($id) {		
	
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