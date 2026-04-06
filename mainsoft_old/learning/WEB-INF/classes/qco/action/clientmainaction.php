<?
session_start();

include_once 'servicefactory.php';
include_once 'Action.php';


class clientmainaction extends Action {

	function execute (&$mapping, &$form, &$request, &$response) {
		if (isset($_REQUEST['direct_uid']) && $_REQUEST['direct_uid']!=''){
			
		}else{
			if (!isset($_REQUEST["action"])){
				header("location:index.php");
			}

			if (!isset($_SESSION["client_login_sessionid"])){
				header("location:index.php");
			}
		}
		$action = $_REQUEST["action"];
		
		if ($action=="home")	return $this->home ($mapping, $form, $request, $response);
		if ($action=="view")	return $this->view ($mapping, $form, $request, $response);
		if ($action=="update")	return $this->update ($mapping, $form, $request, $response);
		if ($action=="delete")	return $this->delete ($mapping, $form, $request, $response);
		if ($action=="detail")	return $this->detail ($mapping, $form, $request, $response);
		if ($action=="index")	return $this->index ($mapping, $form, $request, $response);
		if ($action=="insert")	return $this->insert ($mapping, $form, $request, $response);
		if ($action=="save")	return $this->save ($mapping, $form, $request, $response);
	}
}
?>