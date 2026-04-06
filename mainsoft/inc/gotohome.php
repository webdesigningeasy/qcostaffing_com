<?
session_start();
if (isset($_SESSION["nurse_login_sessionid"], $_SESSION["nurse_sessionid"]) && $_SESSION["nurse_sessionid"] && $_SESSION["nurse_login_sessionid"]){
	header("location:main.php?do=clientforms&action=home");
}else{	
?>
<SCRIPT LANGUAGE="JavaScript">window.location='main.php?do=register&action=login'</SCRIPT>
<?}?>