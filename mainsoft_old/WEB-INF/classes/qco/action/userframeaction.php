<?
session_start();

include_once 'servicefactory.php';
include_once 'Action.php';
class userframeaction extends Action {

	function execute (&$mapping, &$form, &$request, &$response) {
		if (!isset($_REQUEST["action"])){
			header("location:index.php");
		}

		$action = $_REQUEST["action"];
		if ($action) return $this->$action (&$mapping, &$form, &$request, &$response);
	}
}
?>