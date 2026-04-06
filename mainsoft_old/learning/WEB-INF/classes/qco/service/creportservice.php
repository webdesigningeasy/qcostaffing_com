<?php
include_once "cfacilityform.php";

class creportservice{
	
	var $db;
	var $query_util;
	
	function creportservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}  


	function select_by_fid($form) {

		$fid = $form->getid();
		$array=array();
		$query_str = "SELECT id, title, description FROM l_ctutorial WHERE fid = '$fid' order by cdate";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$form = new cfacilityform;
				$form->setid($row[0]);
				$form->settitle($row[1]);
				$form->setdescription1($row[2]);
				$array[$i++]=$form;
			}
		}
		return $array;
	}

	function select_result_byuid($uid){
		
		$param[0] = $uid; 
		
		$query_str1 = "select id,tutorialid,uid,mark,array,date_format(cdate,'%m/%d/%y'), date_format(due_date,'%m/%d/%y') from l_result where uid=?";
		$result = $this->query_util->query_result($this->db,$query_str1,$param);
		$array = array();
		if ($result) {
			$i=0;
			foreach ($result as $row) {	

				$array['id'][$i] = $row[0];
				$array['tutorialid'][$i] = $row[1];
				$array['uid'][$i] = $row[2];
				$array['mark'][$i] = $row[3];
				$array['array'][$i] = $row[4];
				$array['date'][$i] = $row[5];
				$array['due_date'][$i] = $row[6];
				$i++;
			}
		}		
		return $array;
	}


	function select_cfacility_by_id($form){
		
		$param[0] = $form->getid();
		
		$query_str = "SELECT id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email,code,logo, department, unit,type,job FROM l_cfacility where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$form = new cfacilityform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$form->setaddress1($row[2]);
				$form->setaddress2($row[3]);
				$form->setcity($row[4]);
				$form->setstate($row[5]);
				$form->setzipcode($row[6]);
				$form->settype_facility($row[7]);
				$form->setcontact($row[8]);
				$form->setphone($row[9]);
				$form->setemail($row[10]);
				$form->setcode($row[11]);
				$form->setlogo($row[12]);
				$form->setall_department($row[13]);
				$form->setall_unit($row[14]);
				$form->setall_type($row[15]);
				$form->setall_job($row[16]);
			
			}
			
		}		
		return $form;	
	}

	function report($form){

		$query = '';
		$department = '';
		$unit = '';
		$type = '';
		$job = '';
		$all_department = $form->getall_department();
		$all_unit = $form->getall_unit();
		$all_type = $form->getall_type();
		$all_job = $form->getall_job();

		for ($i=0; $i<count($all_department); $i++){
			$or = ' || ';
			if ($department=="") $bracket_open = "( "; else $bracket_open = '';
			if ($i==count($all_department)-1) {
				$bracket_close = " )"; 
				$or = '';
			}
			else $bracket_close = '';

			$department .= $bracket_open." U.department='".$all_department[$i]."'".$or.$bracket_close;
		}
		
		for ($i=0; $i<count($all_unit); $i++){
			$or = ' || ';
			if ($unit=="") $bracket_open = "( "; else $bracket_open = '';
			if ($i==count($all_unit)-1) {
				$bracket_close = " )"; 
				$or = '';
			}
			else $bracket_close = '';

			$unit .= $bracket_open." U.unit='".$all_unit[$i]."'".$or.$bracket_close;
		}
		
		for ($i=0; $i<count($all_type); $i++){
			$or = ' || ';
			if ($type=="") $bracket_open = "( "; else $bracket_open = '';
			if ($i==count($all_type)-1) {
				$bracket_close = " )"; 
				$or = '';
			}
			else $bracket_close = '';

			$type .= $bracket_open." U.type='".$all_type[$i]."'".$or.$bracket_close;
		}
		
		for ($i=0; $i<count($all_job); $i++){
			$or = ' || ';
			if ($job=="") $bracket_open = "( "; else $bracket_open = '';
			if ( $i==count($all_job)-1) {
				$bracket_close = " )"; 
				$or = '';
			}
			else $bracket_close = '';

			$job .= $bracket_open." U.job='".$all_job[$i]."'".$or.$bracket_close;
		}
		if ($department) $department = ' and '.$department;
		if ($type) $type = ' and '.$type;
		if ($job) $job = ' and '.$job;
		if ($unit) $unit = ' and '.$unit;
		
		$query = $department.$type.$job.$unit;
		$client_fid = $_SESSION['client_fid'];
		$i=0;
		$main_array = array();
		$param[0] = $tutorialid = $form->getid();		

		$groupArray = (isset($_REQUEST["group"])) ? explode("@|@|@", $_REQUEST["group"]) : array();
		$groupid = (isset($groupArray[2])) ? $groupArray[2] : "";

		/*$query_str = "SELECT t.id, r.uid, r.mark, date_format(r.due_date, '%m/%d/%y'), t.title FROM l_result r, l_ctutorial t  
		where t.id=r.tutorialid and r.tutorialid=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);	   	
		if($result){ 
			
			foreach($result as $row){
				$param1 = $row[1];
				$query_str1 = "SELECT U.id, U.fname, U.lname, U.email FROM l_cuser U INNER JOIN l_groups_user gu on gu.user_id = U.id WHERE U.id='$param1' AND U.code LIKE '%$client_fid%' and U.active='Y' AND gu.gid = '$groupid' $query";

				//$query_str1 = "SELECT U.id, U.fname, U.lname, U.email FROM l_cuser U WHERE U.id='$param1' AND U.code LIKE '%$client_fid%' and U.active='Y' $query";
				$result1 = $this->query_util->query_result($this->db,$query_str1,null);
				if (isset($result1[0][0])){
					$main_array[$i]['tutorialid'] = $row[0];
					$main_array[$i]['tutorial_name'] = $row[4];
					$main_array[$i]['mark'] = $row[2];
					$main_array[$i]['due_date'] = $row[3];
					$main_array[$i]['userid'] = $result1[0][0];
					$main_array[$i]['fname'] = $result1[0][1];
					$main_array[$i]['lname'] = $result1[0][2];
					$main_array[$i]['email'] = $result1[0][3];
					$i++;
				}				
			}
			
		}*/
		$emailQuery = "";
		if (isset($_REQUEST["manager_email"]) && $_REQUEST["manager_email"] != ""){
			$manager_email = $_REQUEST["manager_email"];
			$emailQuery = " AND U.email = '$manager_email' ";
		}
		
		$query_str1 = "SELECT U.id, U.fname, U.lname, U.email FROM l_cuser U INNER JOIN l_groups_user gu on gu.user_id = U.id WHERE  U.code LIKE '%$client_fid%' and U.active='Y' AND gu.gid = '$groupid' $emailQuery $query";
		$result = $this->query_util->query_result($this->db,$query_str1, null);	   	
		if($result){ 
			
			foreach($result as $row){
				$param1 = $row["id"];
				//$query_str1 = "SELECT U.id, U.fname, U.lname, U.email FROM l_cuser U INNER JOIN l_groups_user gu on gu.user_id = U.id WHERE U.id='$param1' AND U.code LIKE '%$client_fid%' and U.active='Y' AND gu.gid = '$groupid' $query";
				//$query_str = "SELECT t.id, r.uid, r.mark, date_format(r.due_date, '%m/%d/%y') as due_date, t.title FROM l_ctutorial t LEFT JOIN l_result r ON t.id=r.tutorialid WHERE r.tutorialid = '$tutorialIds' AND r.uid='$param1'";

				$query_str = "SELECT t.id, r.uid, r.mark, date_format(r.due_date, '%m/%d/%y') as due_date, t.title FROM l_result r, l_ctutorial t  where t.id=r.tutorialid and r.tutorialid='$tutorialid' and r.uid = '$param1'";
				$result1 = $this->query_util->query_result($this->db,$query_str,null);
				
				$main_array[$i]['tutorialid'] = (isset($result1[0]["id"])) ? $result1[0]["id"] : "";
				$main_array[$i]['tutorial_name'] = (isset($result1[0]["title"])) ? $result1[0]["title"] : "";
				$main_array[$i]['mark'] = (isset($result1[0]["mark"])) ? $result1[0]["mark"] : "";
				$main_array[$i]['due_date'] = (isset($result1[0]["due_date"])) ? $result1[0]["due_date"] : "";
				$main_array[$i]['userid'] = $row["id"];
				$main_array[$i]['fname'] = $row["fname"];
				$main_array[$i]['lname'] = $row["lname"];
				$main_array[$i]['email'] = $row["email"];
				$i++;
			}
			
		}
		//echo "<pre>";var_dump($main_array);
		//exit;
		return $main_array;	
	}

	/*
	function passed_user($form, $fid, $start_date, $end_date) {
		
		$query = '';
		$department = '';
		$unit = '';
		$type = '';
		$job = '';
		$all_department = $form->getall_department();
		$all_unit = $form->getall_unit();
		$all_type = $form->getall_type();
		$all_job = $form->getall_job();

		for ($i=0; $i<count($all_department); $i++){
			$or = ' || ';
			if ($department=="") $bracket_open = "( "; else $bracket_open = '';
			if ($i==count($all_department)-1) {
				$bracket_close = " )"; 
				$or = '';
			}
			else $bracket_close = '';

			$department .= $bracket_open." department='".$all_department[$i]."'".$or.$bracket_close;
		}
		
		for ($i=0; $i<count($all_unit); $i++){
			$or = ' || ';
			if ($unit=="") $bracket_open = "( "; else $bracket_open = '';
			if ($i==count($all_unit)-1) {
				$bracket_close = " )"; 
				$or = '';
			}
			else $bracket_close = '';

			$unit .= $bracket_open." unit='".$all_unit[$i]."'".$or.$bracket_close;
		}
		
		for ($i=0; $i<count($all_type); $i++){
			$or = ' || ';
			if ($type=="") $bracket_open = "( "; else $bracket_open = '';
			if ($i==count($all_type)-1) {
				$bracket_close = " )"; 
				$or = '';
			}
			else $bracket_close = '';

			$type .= $bracket_open." type='".$all_type[$i]."'".$or.$bracket_close;
		}
		
		for ($i=0; $i<count($all_job); $i++){
			$or = ' || ';
			if ($job=="") $bracket_open = "( "; else $bracket_open = '';
			if ( $i==count($all_job)-1) {
				$bracket_close = " )"; 
				$or = '';
			}
			else $bracket_close = '';

			$job .= $bracket_open." job='".$all_job[$i]."'".$or.$bracket_close;
		}
		if ($department) $department = ' and '.$department;
		if ($type) $type = ' and '.$type;
		if ($job) $job = ' and '.$job;
		if ($unit) $unit = ' and '.$unit;
		
		$query = $department.$type.$job.$unit;
		
		$start_date_array = explode("/", $start_date);
		$sdate = $start_date_array[2].'-'.$start_date_array[0].'-'.$start_date_array[1];

		$end_date_array = explode("/", $end_date);
		$edate = $end_date_array[2].'-'.$end_date_array[0].'-'.$end_date_array[1];
		$tutorial			= $_REQUEST['group'];
		$all_tutorial		= explode("@|@|@", $tutorial);
		$all_tutorial_name	= explode("|", $all_tutorial[0]);
		$all_tutorial_id	= explode("|", $all_tutorial[1]);

		$array=array();
			
		
		$j=0;
		$total_counter = count($all_tutorial_id)-1;
		for ($i=0; $i<count($all_tutorial_id); $i++) {
			$id = $all_tutorial_id[$i];
			
			echo $query_str1 = "SELECT u.id, u.fname, u.lname, r.mark, date_format(r.cdate, '%m/%d/%y')  FROM l_cuser u, l_result r WHERE u.id = r.uid and u.active='Y' and r.tutorialid='$id' and r.cdate >= '$sdate' and r.cdate <= '$edate' $query";
			$result1 = $this->query_util->query_result($this->db,$query_str1,null);
			if ($result1) {					
				foreach ($result1 as $row1) {
					$array['count'][$j] = $total_counter;
					$array['uid'][$j] = $row1[0];
					$array['fname'][$j] = $row1[1];
					$array['lname'][$j] = $row1[2];
					$array['mark'][$j] = str_replace("%","",$row1[3]);
					$array['date'][$j] = $row1[4];
					$j++;
				}
			}
		}
		
		return $array;
	}
	*/

	function passed_user($form, $fid, $start_date, $end_date) {
		$this->update_groups_user_byfid();
		$query = '';
		$start_date_array = explode("/", $start_date);
		$sdate = $start_date_array[2].'-'.$start_date_array[0].'-'.$start_date_array[1];

		$end_date_array = explode("/", $end_date);
		$edate = $end_date_array[2].'-'.$end_date_array[0].'-'.$end_date_array[1];

		$tutorial			= $_REQUEST['group'];
		$all_tutorial		= explode("@|@|@", $tutorial);
		$all_tutorial_name	= explode("|", $all_tutorial[0]);
		$all_tutorial_id	= explode("|", $all_tutorial[1]);
		$group_id	= $all_tutorial[3];

		$array=array();
		$j=0;

		$query_str1 = "SELECT distinct u.id, u.fname, u.lname, date_format(gu.cdate, '%m/%d/%y')  FROM l_cuser u
		INNER JOIN l_result r ON u.id = r.uid 
		INNER JOIN l_groups_user gu on gu.user_id = u.id WHERE u.id = r.uid and u.active='Y' and gu.gid = '$group_id' and gu.fid = '$fid' and gu.completed = 'C' and gu.cdate >= '$sdate' and gu.cdate <= '$edate' ";
		$result1 = $this->query_util->query_result($this->db,$query_str1,null);
		if ($result1) {					
			foreach ($result1 as $row1) {
				
				$array['uid'][$j] = $row1[0];
				$array['fname'][$j] = $row1[1];
				$array['lname'][$j] = $row1[2];
				$array['date'][$j] = $row1[3];
				$j++;
			}
		}
		
		
		return $array;
	}

	function select_group_byfid(){
		$param[0] = $_SESSION['client_fid'];
		//$param[1] = $_SESSION['client_id_sessionid'];
		
		//$query_str = "SELECT gu.gid, gu.gname, gu.fid, g.all_tutorial, g.all_tutorial_id FROM l_groups_user gu LEFT JOIN l_groups g ON g.id = gu.gid WHERE gu.fid = ? AND gu.user_id = ? ORDER BY gu.gname";
		
		// He want to change that if User is Report Admin then Manager can run All Group Reports, that have assigned or not, So this changes made on 10-8-2009.

		$query_str = "SELECT g.id AS gid, g.name AS gname, g.fid, g.all_tutorial, g.all_tutorial_id FROM l_groups g WHERE g.fid = ? ORDER BY g.name ASC";
		$result = $this->query_util->query_result($this->db,$query_str, $param);

			for ($j=0; $j<count($result); $j++){
				if ($result[$j][4]){
					$strId	= str_replace("|", "','", "'".$result[$j][4]);
					$strId	= substr($strId, 0, strlen($strId)-2);
						
						//$query_str1 = "SELECT t.id, t.title, c.hours FROM l_ctutorial t LEFT JOIN l_category c ON c.id = t.cid WHERE t.id IN ($strId)";
						$query_str1 = "SELECT t.id, t.title, t.hours FROM l_ctutorial t WHERE t.id IN ($strId) AND t.active = 'Y'";
						$result1 = $this->query_util->query_result($this->db,$query_str1, null); 
						$hours = $title = $id = '';
						for ($i=0; $i<count($result1); $i++){
							$id		.= $result1[$i][0].'|';
							$title	.= $result1[$i][1].'|';
							$hours	.= $result1[$i][2].'|';
						}
						$result[$j]['id']	= $id;
						$result[$j]['title'] = $title;
						$result[$j]['hours'] = $hours;
				}
			}
		//echo "<pre>";
		//var_dump($result);
		return $result;	
	}

	function manager_email(){
		$client_fid = $_SESSION['client_fid'];
		//$query_str1 = "SELECT U.email, U.admin FROM l_cuser U WHERE U.code LIKE '%$client_fid%' and U.admin = 'Y' and U.active='Y' order by U.email";
		$query_str1 = "SELECT distinct(U.email) email FROM l_cuser U WHERE U.code LIKE '%$client_fid%' and U.active='Y' order by U.email";
		$result1 = $this->query_util->query_result($this->db,$query_str1,null);
		return $result1;
	}

	function getAllGroupByFid(){
		$client_fid = $_SESSION['client_fid'];
		$query_str = "SELECT g.id AS gid, g.name AS gname, g.fid, g.all_tutorial, g.all_tutorial_id FROM l_groups g WHERE g.fid = '$client_fid' ORDER BY g.order_no, g.name ASC";
		$result1 = $this->query_util->query_result($this->db,$query_str,null);
		return $result1;
	}

	function checkGroup($user_id, $gid){
		$returnArr = array();
		$passed_score = 70;
		if (isset($_SESSION['client_facility_score']) && $_SESSION['client_facility_score']!=''){
			$passed_score = $_SESSION['client_facility_score'];
		}
		$client_fid = $_SESSION['client_fid'];
		//$query_str = "SELECT * FROM l_groups_user WHERE user_id = '$user_id' and gid ='$gid' and fid='$client_fid' ";
		$query_str = "SELECT g.id as gid, g.name as gname, g.fid, gu.cdate, gu.completed, g.all_tutorial_id, gu.user_id FROM l_groups g INNER JOIN  l_groups_user gu ON g.id = gu.gid WHERE gu.user_id = '$user_id' and gu.gid ='$gid' and gu.fid='$client_fid' ";
		$result1 = $this->query_util->query_result($this->db,$query_str,null);
		if ($result1){
			$total_tutorial = count(explode("|", $result1[0]["all_tutorial_id"])) -1;
			$strId	= str_replace("|", "','", "'".$result1[0]["all_tutorial_id"]);
			$strId	= substr($strId, 0, strlen($strId)-2);
			if ($strId){
				$query_str1 = "SELECT tutorialid, mark FROM l_result WHERE tutorialid IN ($strId) AND uid = '$user_id' AND mark >= $passed_score ";
				$scoreResult = $this->query_util->query_result($this->db,$query_str1, null);
				if ($total_tutorial == count($scoreResult)){
					$returnArr[0]["completed"] = "C";
					$returnArr[0]["cdate"] = $result1[0]["cdate"];
				}else{
					$returnArr[0]["completed"] = "";
					$returnArr[0]["cdate"] = "";
				}
			}
		}
		return $returnArr;
	}

	function getAllUsersByFid(){
		$client_fid = $_SESSION['client_fid'];

		//$query_str = "SELECT u.id, u.fname, u.lname, u.code, u.email, u.active, u.admin FROM l_cuser_cfacility cuf INNER JOIN l_cuser u ON cuf.cuser_id = u.id LEFT JOIN l_groups_user LGU ON LGU.user_id = cuf.cuser_id INNER JOIN l_groups LG ON LG.id = LGU.gid WHERE cuf.fid = '$client_fid' AND LGU.fid = '$client_fid' ";
		$keySql = "";
		if (isset($_REQUEST["keyword"]) && $_REQUEST["keyword"]!= ""){
			$keyword = $_REQUEST["keyword"];
			$keySql = " AND (u.fname LIKE '%$keyword%' OR u.lname LIKE '%$keyword%') ";
		}

		$query_str = "SELECT u.id, u.fname, u.lname, u.code, u.email, u.active, u.admin FROM l_cuser_cfacility cuf INNER JOIN l_cuser u ON cuf.cuser_id = u.id WHERE u.active='Y' AND cuf.fid = '$client_fid' $keySql ORDER BY u.lname ";

		$result1 = $this->query_util->query_result($this->db,$query_str,null);
		return $result1;
	}

	function update_groups_user_byfid(){
		$passed_score = 70;
		if (isset($_SESSION['client_facility_score']) && $_SESSION['client_facility_score']!=''){
			$passed_score = $_SESSION['client_facility_score'];
		}

		$param[0]	= $_SESSION['client_fid'];
		//$param[1]	= $uid = $_SESSION['client_id_sessionid'];
		$fid		= $_SESSION['client_fid'];
		$date		= date("Y-m-d");
		
		$query_str = "SELECT gu.gid, gu.gname, gu.fid, gu.cdate, gu.completed, g.all_tutorial_id, gu.user_id FROM l_groups_user gu INNER JOIN l_groups g ON g.id = gu.gid WHERE gu.fid = ? ORDER BY gu.gname";
		$result = $this->query_util->query_result($this->db,$query_str, $param);
		for ($i=0; $i<count($result); $i++){
			if ($result[$i][5]){
				$uid = $result[$i]["user_id"];
				$total_tutorial = count(explode("|", $result[$i][5])) -1;
				$strId	= str_replace("|", "','", "'".$result[$i][5]);
				$strId	= substr($strId, 0, strlen($strId)-2);
				if ($strId){
					$query_str1 = "SELECT tutorialid, mark, cdate FROM l_result WHERE tutorialid IN ($strId) AND uid = '$uid' AND mark >= $passed_score order by cdate DESC";
					$result1 = $this->query_util->query_result($this->db,$query_str1, null);
					
					$gid			= $result[$i][0];
					$last_completed	= $result[$i][4];
					$str			= " cdate = null, completed='N'";
					$status			= $last_completed; 
					$status_date	= (isset($result1[0]["cdate"]) && $result1[0]["cdate"]!="") ? $result1[0]["cdate"] :  $result[$i][3];
					if ($total_tutorial == count($result1)){
						$str = " cdate='$status_date', completed='C'";
						$status = "C"; 
						//$status_date = $date;

						$query_str2	= "UPDATE l_groups_user SET $str WHERE user_id='$uid' AND gid='$gid' AND fid='$fid'";
						$this->query_util->query_update($this->db,$query_str2,null);
					}else if ($total_tutorial != count($result1)){
						$query_str2	= "UPDATE l_groups_user SET $str WHERE user_id='$uid' AND gid='$gid' AND fid='$fid'";
						$this->query_util->query_update($this->db,$query_str2,null);
					}
				}
				/*
				if ($status_date)
					$result[$i][3] = ($status_date != "0000-00-00") ? date("m/d/Y", strtotime("$status_date")) : "" ;
				else
					$result[$i][3] = "" ;
				$result[$i][4] = $status;
				*/
			}			
		}
	}

}
?>