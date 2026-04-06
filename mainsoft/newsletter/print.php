<?
$file = (isset($_REQUEST["f"]) && $_REQUEST["f"]!="") ? $_REQUEST["f"].'.html' : "";
if ($file && file_exists($file)){
	echo $message = @file_get_contents($file);
	echo '<SCRIPT LANGUAGE="JavaScript">window.print();</SCRIPT>';
}
?>