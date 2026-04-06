<?php
require("db.php");
$action = mysql_real_escape_string($_POST['action']); 

$updateLevelOne = $_POST['levelOne'];
$updateLevelTwo = $_POST['levelTwo'];
$updateLevelThree = $_POST['levelThree'];

$updateUtilityLevelOne = $_POST['UtilitylevelOne'];
$updateUtilityLevelTwo = $_POST['UtilitylevelTwo'];
$updateUtilityLevelThree = $_POST['UtilitylevelThree'];

if ($action == "update"){
	$levelOneCounter = 1;
	$countLevelOne = count($updateLevelOne);
	if($countLevelOne > 0){
		foreach ($updateLevelOne as $levelOneIDValue) {
			
			$query_level_one = "UPDATE nav_level_one SET level_oneListingID = " . $levelOneCounter . " WHERE level_oneID = " . $levelOneIDValue;
			mysql_query($query_level_one) or die('Error, insert query failed');
			$levelOneCounter = $levelOneCounter + 1;	
		}
	}

	$levelTwoCounter = 1;
	$countLevelTwo = count($updateLevelTwo);
	if($countLevelTwo > 0){
		foreach ($updateLevelTwo as $levelTwoIDValue) {
			
			$query_level_two = "UPDATE nav_level_two SET level_twoListingID = " . $levelTwoCounter . " WHERE level_twoID = " . $levelTwoIDValue;
			mysql_query($query_level_two) or die('Error, insert query failed');
			$levelTwoCounter = $levelTwoCounter + 1;	
		}
	}
	
	$levelThreeCounter = 1;
	$countLevelThree = count($updateLevelThree);
	if($countLevelThree > 0){
		foreach ($updateLevelThree as $levelThreeIDValue) {
			
			$query_level_three = "UPDATE nav_level_three SET level_threeListingID = " . $levelThreeCounter . " WHERE level_threeID = " . $levelThreeIDValue;
			mysql_query($query_level_three) or die('Error, insert query failed');
			$levelThreeCounter = $levelThreeCounter + 1;	
		}
	}
	
	$UtilitylevelOneCounter = 1;
	$countUtilityLevelOne = count($updateUtilityLevelOne);
	if($countUtilityLevelOne > 0){
		foreach ($updateUtilityLevelOne as $UtilitylevelOneIDValue) {
			
			$Utility_level_one = "UPDATE utility_level_one SET level_oneListingID = " . $UtilitylevelOneCounter . " WHERE level_oneID = " . $UtilitylevelOneIDValue;
			mysql_query($Utility_level_one) or die('Error, insert query failed');
			$UtilitylevelOneCounter = $UtilitylevelOneCounter + 1;	
		}
	}

	$UtilitylevelTwoCounter = 1;
	$countUtilityLevelTwo = count($updateUtilityLevelTwo);
	if($countUtilityLevelTwo > 0){
		foreach ($updateUtilityLevelTwo as $UtilitylevelTwoIDValue) {
			
			$Utility_level_two = "UPDATE utility_level_two SET level_twoListingID = " . $UtilitylevelTwoCounter . " WHERE level_twoID = " . $UtilitylevelTwoIDValue;
			mysql_query($Utility_level_two) or die('Error, insert query failed');
			$UtilitylevelTwoCounter = $UtilitylevelTwoCounter + 1;	
		}
	}
	
	$UtilitylevelThreeCounter = 1;
	$countUtilityLevelThree = count($updateUtilityLevelThree);
	if($countUtilityLevelThree > 0){
		foreach ($updateUtilityLevelThree as $UtilitylevelThreeIDValue) {
			
			$Utility_level_three = "UPDATE utility_level_three SET level_threeListingID = " . $UtilitylevelThreeCounter . " WHERE level_threeID = " . $UtilitylevelThreeIDValue;
			mysql_query($Utility_level_three) or die('Error, insert query failed');
			$UtilitylevelThreeCounter = $UtilitylevelThreeCounter + 1;	
		}
	}
	
	
}
?>