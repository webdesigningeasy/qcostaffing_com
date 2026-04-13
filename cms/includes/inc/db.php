<?php
$dbhost							= "localhost";
$dbuser							= "fjmurta_usrluk";
$dbpass							= "ByCxbhdruntk";
$dbname							= "fjmurta_newlook";

$conn = mysql_connect($dbhost, $dbuser, $dbpass) or die ("Error connecting to mysql");
mysql_select_db($dbname);
?>