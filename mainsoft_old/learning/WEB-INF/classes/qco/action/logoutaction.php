<?php
session_start();

include_once 'Action.php';

class logoutaction extends Action {

	function execute(&$mapping,&$form,&$request,&$response) {
		
		if (isset($_REQUEST["do"]) && $_REQUEST["do"]=="logout" && isset($_REQUEST["action"]) && $_REQUEST["action"]=="admin"){
		   if (isset($_SESSION['userid']))  $_REQUEST['message']="You have logged out successfully.";
			else if (isset($_SESSION['facility_admin_id']))  $_REQUEST['facililty_message']="You have logged out successfully.";

			if (isset($_SESSION))
				foreach($_SESSION as $k=>$v){
					$_SESSION[$k] = "";
					unset($_SESSION[$k]);
				} 
		   return $mapping->findForwardConfig('index');
		}
		else if (isset($_REQUEST["do"]) && $_REQUEST["do"]=="logout" && isset($_REQUEST["action"]) && $_REQUEST["action"]=="client"){
			if (isset($_SESSION))
				foreach($_SESSION as $k=>$v){
					$_SESSION[$k] = "";
					unset($_SESSION[$k]);
				}
		   header("location:main.php?do=clogin&action=home");

		}
		else {
			
			if (isset($_SESSION))
				foreach($_SESSION as $k=>$v){
					$_SESSION[$k] = "";
					unset($_SESSION[$k]);
				}

		   $_REQUEST['message']="You have logged out successfully."; 
		   header("location:index.php");
		}
	}

}
?>