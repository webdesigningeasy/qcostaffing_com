<?
if (isset($_REQUEST['set_inc']) && $_REQUEST['set_inc'] != ''){
	$set_inc = $_REQUEST['set_inc'];

	if ($set_inc=="client_facility_home") include_once "admin/client_facility_home.php";
	if ($set_inc=="client_facility") include_once "admin/client_facility.php";
	if ($set_inc=="client_tutorial") include_once "admin/client_tutorial.php";
	if ($set_inc=="client_addtutorial") include_once "admin/client_addtutorial.php";
	if ($set_inc=="client_quiz") include_once "admin/client_quiz.php";
	if ($set_inc=="client_addquiz") include_once "admin/client_addquiz.php";
	if ($set_inc=="client_user") include_once "admin/client_user.php";
	if ($set_inc=="client_user_home") include_once "admin/client_user_home.php";
	else if ($set_inc && file_exists("admin/".$set_inc.".php")){
		 include_once "admin/".$set_inc.".php";
	}
	
}
?>