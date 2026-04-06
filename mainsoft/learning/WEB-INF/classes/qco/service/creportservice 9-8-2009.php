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
		$client_fid = $_SESSION['client_fid'];
		$i=0;
		$main_array = array();
		$param[0] = $form->getid();		
		$query_str = "SELECT t.id, r.uid, r.mark, date_format(r.due_date, '%m/%d/%y'), t.title FROM l_result r, l_ctutorial t where t.id=r.tutorialid and r.tutorialid=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);	   	
		if($result){ 
			
			foreach($result as $row){
				$param1 = $row[1];
				$query_str1 = "SELECT id, fname, lname, email FROM l_cuser where id='$param1' and code LIKE '%$client_fid%' and active='Y' $query";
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
			
		}
		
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

		$query_str1 = "SELECT distinct u.id, u.fname, u.lname, date_format(gu.cdate, '%m/%d/%y')  FROM l_cuser u, l_result r inner join l_groups_user gu on gu.user_id = u.id WHERE u.id = r.uid and u.active='Y' and gu.gid = '$group_id' and gu.fid = '$fid' and gu.completed = 'C' and gu.cdate >= '$sdate' and gu.cdate <= '$edate' ";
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
		$param[1] = $_SESSION['client_id_sessionid'];
		
		$query_str = "SELECT gu.gid, gu.gname, gu.fid, g.all_tutorial, g.all_tutorial_id FROM l_groups_user gu LEFT JOIN l_groups g ON g.id = gu.gid WHERE gu.fid = ? AND gu.user_id = ? ORDER BY gu.gname";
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
		return $result;	
	}

}
?>