<?
session_start();

include_once 'servicefactory.php';
include_once 'Action.php';


class printaction extends Action {

	function execute (&$mapping, &$form, &$request, &$response) {
		if (isset($_REQUEST["body"]) && $_REQUEST["body"] != ""){
			$body = $_REQUEST["body"];
			$request->setAttribute("body" , $body);
			return $mapping->findForwardConfig("home");
		}
	}
}
?>