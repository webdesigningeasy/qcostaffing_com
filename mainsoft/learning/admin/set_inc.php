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
	if ($set_inc=="category_home") include_once "admin/category_home.php";
	if ($set_inc=="category") include_once "admin/category.php";
	if ($set_inc=="group_home") include_once "admin/group_home.php";
	if ($set_inc=="group") include_once "admin/group.php";
	if ($set_inc=="sitecontenthome") include_once "admin/sitecontenthome.php";
	if ($set_inc=="sitecontent") include_once "admin/sitecontent.php";
	if ($set_inc=="profile") include_once "admin/profile.php";
	if ($set_inc=="default") include_once "admin/default.php";
	if ($set_inc=="user_group") include_once "admin/user_group.php";
	if ($set_inc=="system_home") include_once "admin/system_home.php";
	if ($set_inc=="system") include_once "admin/system.php";
	if ($set_inc=="group_details") include_once "admin/group_details.php";
	else include_once "admin/".$set_inc.".php";
	
}
?>