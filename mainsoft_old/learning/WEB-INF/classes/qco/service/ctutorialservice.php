<?php
include_once 'tutorialform.php';
class ctutorialservice{

	var $db;
	var $query_util;
	
	function ctutorialservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}  


	//return true if successfully created an account other wise false

	function select($form) {
		$where = '';
		$category = $form->getcategory();
		if ($category){
			$where = "WHERE cid = '$category'";
		}
		$order = "$where order by title ";

		if (isset($_REQUEST['F']) && isset($_REQUEST['O']) && ($_REQUEST['O']=="ASC" || $_REQUEST['O']=="DESC"))
			$order = "$where order by ".$_REQUEST['F'].'  '.$_REQUEST['O'];
		
		
		
		$array=array();
		$query_str = "SELECT id, title, description, cid, category_name, hours, active FROM l_ctutorial $order";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$form = new tutorialform;
				$form->setid($row[0]);
				$form->settitle($row[1]);
				$form->setdescription1($row[2]);
				$form->setcategory($row[3]);
				$form->setcategory_name($row[4]);
				$form->sethours($row[5]);
				$form->setactive($row[6]);
				$array[$i++]=$form;
			}
		}		
		return $array;
	}

	function select_category($form){
		
		$array=array();
		
		$query_str = "SELECT id,name FROM l_category order by name";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
				$form = new tutorialform;
				$form->setid($row[0]);
				$form->setcategory($row[1]);
				$array[$i++]=$form;
			}
			
		}		
		return $array;	
	}


	function select_by_fid($form) {
		if (isset($_SESSION['client_fid']))
			$fid = $_SESSION['client_fid'];		// for client perpose
		else
			$fid = $form->getid();				// for admin perpose

		$array=array();
		$query_str = "SELECT id, title, description, hours, active FROM l_ctutorial WHERE fid = '$fid' order by cdate";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$form = new tutorialform;
				$form->setid($row[0]);
				$form->settitle($row[1]);
				$form->setdescription1($row[2]);
				$form->sethours($row[3]);
				$form->setactive($row[4]);
				$array[$i++]=$form;
			}
		}		
		return $array;
	}

	function insert($form){
		$param[0] = $form->getid();
		$param[1] = stripslashes($form->gettitle());
		$param[2] = stripslashes($form->getdescription1()); 
		$param[3] = date("Y-m-d"); 
		$param[4] = $form->getcategory();
		$param[5] = stripslashes($form->getcategory_name());
		$param[6] = stripslashes($form->gethours());
		
		$query_str = "INSERT INTO l_ctutorial (id, title, description, cdate, cid, category_name, hours) VALUES(?,?,?,?,?,?,?)";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function update($form){
		$param[0] = stripslashes($form->gettitle());
		$param[1] = $form->getcategory();
		$param[2] = stripslashes($form->getcategory_name());
		$param[3] = stripslashes($form->getdescription1()); 
		$param[4] = $form->gethours(); 
		$param[5] = $form->getid();

		$query_str = "UPDATE l_ctutorial SET title=?, cid=?, category_name=?, description=?, hours=? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function delete($form){
		$param[0] = $form->getid();
		$query_str = "DELETE from l_ctutorial where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
		
		$id = $form->getid();
		$query_str1 = "DELETE from l_quiz where tutorialid='$id'";
		$this->query_util->query_update($this->db,$query_str1,null);
	}

	function active($form){
		$param[0] = $form->getactive();
		$param[1] = $form->getid();
		$query_str = "UPDATE l_ctutorial SET active= ? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}


	function select_byid($form){
		$param[0] = $form->getid();

		$query_str = "SELECT id, title, description, cid, hours, active FROM l_ctutorial where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		if ($result) {
			foreach ($result as $row) {	
				$form = new tutorialform;
				$form->setid($row[0]);
				$form->settitle($row[1]);
				$form->setdescription1($row[2]);
				$form->setcategory($row[3]);
				$form->sethours($row[4]);
				$form->setactive($row[5]);
			}
		}		
		return $form;
	}

################################ quiz     ########################

	function select_quiz($form) {
		$param[0] = $form->getid();
		$array=array();
		$query_str = "SELECT id, tutorialid, q1, q2, q3, q4, ans, q FROM l_quiz where tutorialid = ? order by cdate desc";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$form = new tutorialform;
				$form->setqid($row[0]);
				//$form->setid($row[1]);
				$form->setq1($row[2]);
				$form->setq($row[7]);
				$form->setq2($row[3]);
				$form->setq3($row[4]);
				$form->setq4($row[5]);
				$form->setans($row[6]);
				$array[$i++]=$form;
			}
		}		
		return $array;
	}

	function insert_quiz($form){
		
		$param[0] = $form->getqid();
		$param[1] = $form->getid();
		$param[2] = stripslashes($form->getq1());
		$param[3] = stripslashes($form->getq2());
		$param[4] = stripslashes($form->getq3());
		$param[5] = stripslashes($form->getq4());
		$param[6] = stripslashes($form->getans());
		$param[7] = date("Y-m-d"); 
		$param[8] = $form->getq();
		
		$query_str = "INSERT INTO l_quiz (id, tutorialid, q1, q2, q3, q4, ans, cdate,q) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_quizby_qid($form) {
		$param[0] = $form->getqid();
		
		$query_str = "SELECT id, tutorialid, q1, q2, q3, q4, ans, q FROM l_quiz where id = ? order by cdate";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$form = new tutorialform;
				$form->setqid($row[0]);
				$form->setid($row[1]);
				$form->setq1($row[2]);
				$form->setq2($row[3]);
				$form->setq3($row[4]);
				$form->setq4($row[5]);
				$form->setans($row[6]);
				$form->setq($row[7]);				
			}
		}		
		return $form;
	}

	function update_quiz($form){
		$param[0] = stripslashes($form->getq1());
		$param[1] = stripslashes($form->getq2()); 
		$param[2] = stripslashes($form->getq3()); 
		$param[3] = stripslashes($form->getq4()); 
		$param[4] = stripslashes($form->getans()); 
		$param[5] = stripslashes($form->getq());
		$param[6] = $form->getqid();

		$query_str = "UPDATE l_quiz SET q1=?, q2=?, q3=?, q4=?, ans=?, q=? where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function delete_quiz($form){
		$param[0] = $form->getqid();
		$query_str = "DELETE from l_quiz where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_nurse_byuserid($userid) {  	
			
			$param[0] = $userid;

			$query_str = "SELECT id, fname FROM l_nurses WHERE userid=?";
			
			$result = $this->query_util->query_result($this->db,$query_str,$param);
			if ($result)
			foreach($result as $row){

				$form['uid'] = $row[0];
				$form['uname'] = $row[1];
				
			}			
			return $form;
	}


	#######################################  result ########################

	function insert_result($id, $resultid, $tutorialid,$uid,$mark,$serialarray){

		$serialarray = addslashes($serialarray);

		$passed_score = 70;
		if (isset($_SESSION['client_facility_score']) && $_SESSION['client_facility_score']!=''){
			$passed_score = $_SESSION['client_facility_score'];
		}
		
		$date  = date("Y-m-d"); 
		
		$check_mark = str_replace("%","", $mark);
		$query = '';
		$query_str1 = "SELECT mark, cdate, array, hit, s1,d1,s2,d2,s3,d3,y1s1,y1d1,y2s2,y2d2,due_date FROM l_result WHERE tutorialid='$tutorialid' and uid='$uid'";
		$result = $this->query_util->query_result($this->db,$query_str1,null);

		if ($check_mark > $passed_score){
			$next_year = date ("Y-m-d", mktime (0,0,0,date("m"), date("d"),date("Y")+1));
			$query .= ", due_date = '$next_year' ";
		}
		if($check_mark < $passed_score ){
			$next_year = $date;
		}

//		if ($result && $mark > $passed_score){
		if ($result){
			$last_score	= $result[0][0];
			$last_date	= $result[0][1];
			$last_hit	= $result[0][3];
			$s1			= $result[0][4];
			$d1			= $result[0][5];
			$s2			= $result[0][6];
			$d2			= $result[0][7];
			$s3			= $result[0][8];
			$d3			= $result[0][9];
			$y1s1		= $result[0][10];
			$y1d1		= $result[0][11];
			$y2s2		= $result[0][12];
			$y2d2		= $result[0][13];
			$last_due_date	= $result[0][14];

			$hit		= $last_hit + 1;

			if ($last_hit > 0){
				

				if (($last_score >= $passed_score && $check_mark >= $passed_score) || $last_score < $passed_score){

					if ($s2!='') $query .= ", s3 = '$s2', d3 = '$d2'";
					if ($s1!='') $query .= ", s2 = '$s1', d2 = '$d1'";
					$query .= ", s1 = '$last_score', d1 = '$last_date'";
					
					if ($check_mark >= $passed_score && strtotime("$last_due_date") > strtotime("$last_date")){
						if ($y1s1!='') $query .= ", y2s2 = '$y1s1', y2d2 = '$y1d1'";
						$query .= ", y1s1 = '$last_score', y1d1 = '$last_date'";
					}

					$query .= ", mark='$mark', array='$serialarray', cdate='$date'";
				}
			}
			$query_str = "UPDATE l_result SET hit='$hit' $query WHERE tutorialid='$tutorialid' and uid='$uid'";
			$this->query_util->query_update($this->db,$query_str,null);
		}else{			
			$param[0] = $resultid;
			$param[1] = $tutorialid; 
			$param[2] = $uid; 
			$param[3] = $mark; 
			$param[4] = $serialarray; 
			$param[5] = $date;
			$param[6] = $next_year;
			$query_str = "INSERT INTO l_result (id,tutorialid,uid,mark,array, cdate, due_date) VALUES (?, ?, ?, ?, ?, ?,?)";
			$this->query_util->query_update($this->db,$query_str,$param);
		}

		$this->select_group_byfid();
		/*
		$left_tutorial	= "";
		$gid			= "";
		if (isset($_SESSION['left_tutorial'])){
			$left_tutorial_array	= explode("|", $_SESSION['left_tutorial']);
			$left_tutorial			= $left_tutorial_array[0];
			$gid					= $left_tutorial_array[1];
		}
		
		if ($left_tutorial <= 1){
			$fid		= $_SESSION['client_fid'];
			$uid		= $_SESSION['client_id_sessionid'];
			$date		= date("Y-m-d");
			$query_str	= "UPDATE l_groups_user SET cdate = '$date', completed='C' WHERE user_id='$uid' AND gid='$gid' AND fid='$fid'";
			$this->query_util->query_update($this->db,$query_str,null);
		}*/
		
	}

	function select_result_byuid($uid){
		
		$param[0] = $uid; 
		
		$query_str1 = "SELECT id, tutorialid, uid, mark, array, DATE_FORMAT(cdate,'%m/%d/%y'), DATE_FORMAT(due_date,'%m/%d/%y'), hit, s1, DATE_FORMAT(d1,'%m/%d/%y'), s2, DATE_FORMAT(d2,'%m/%d/%y'), s3, DATE_FORMAT(d3,'%m/%d/%y'), y1s1, DATE_FORMAT(y1d1,'%m/%d/%y'), y2s2, DATE_FORMAT(y2d2,'%m/%d/%y'), cdate,due_date,y1d1,y2d2  FROM l_result WHERE uid=?";
		$result = $this->query_util->query_result($this->db,$query_str1,$param);
		$array = array();
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$array['id'][$i]			= $id				= $row[0];
				$array['tutorialid'][$i]	= $row[1];
				$array['uid'][$i]			= $row[2];
				$array['mark'][$i]			= $last_score		= $row[3];
				$array['array'][$i]			= $row[4];
				$array['date'][$i]			= $row[5];
				$array['due_date'][$i]		= $row[6];
				$array['hit'][$i]			= $row[7];
				$array['s1'][$i]			= $row[8];
				$array['d1'][$i]			= $row[9];
				$array['s2'][$i]			= $row[10];
				$array['d2'][$i]			= $row[11];
				$array['s3'][$i]			= $row[12];
				$array['d3'][$i]			= $row[13];
				$array['y1s1'][$i]			= $y1s1	= $row[14];
				$array['y1d1'][$i]			= $row[15];
				$array['y2s2'][$i]			= $y2s2	= $row[16];
				$array['y2d2'][$i]			= $row[17];

				$last_date					= $row[18];
				$last_due_date				= $row[19];
				$y1d1						= $row[20];
				$y2d2						= $row[21];

				$query = '';
				if ($last_due_date && $last_date && strtotime("$last_due_date") > strtotime("$last_date") && strtotime("$last_due_date") < time()){
					if ($y1s1!='') $query .= " y2s2 = '$y1s1', y2d2 = '$y1d1', ";
					$query .= " mark = 0, cdate = null, due_date = null, y1s1 = '$last_score', y1d1 = '$last_date'";
					
					$query_str_update = "UPDATE l_result SET $query WHERE id='$id'";
					$this->query_util->query_update($this->db,$query_str_update,null);
				}

				$i++;
			}
		}		
		return $array;
	}

	function select_profile_byuid($uid){
		
		$param[0] = $uid; 
		
		$query_str1 = "select id,fname,lname FROM l_cuser where id=?";

		$result = $this->query_util->query_result($this->db,$query_str1,$param);
		$array = array();
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$array['id'] = $row[0];
				$array['fname'] = $row[1];
				$array['lname'] = $row[2];
			}
		}		
		return $array;
	}


	##########################	
	##		Group Parts		##
	##########################

	function select_group_byfid(){
		$passed_score = 70;
		if (isset($_SESSION['client_facility_score']) && $_SESSION['client_facility_score']!=''){
			$passed_score = $_SESSION['client_facility_score'];
		}

		$param[0]	= $_SESSION['client_fid'];
		$param[1]	= $uid = $_SESSION['client_id_sessionid'];
		$fid		= $_SESSION['client_fid'];
		$date		= date("Y-m-d");
		
		$query_str = "SELECT gu.gid, gu.gname, gu.fid, gu.cdate, gu.completed, g.all_tutorial_id FROM l_groups_user gu INNER JOIN l_groups g ON g.id = gu.gid WHERE gu.fid = ? AND gu.user_id = ? ORDER BY gu.gname";
		$result = $this->query_util->query_result($this->db,$query_str, $param);
		for ($i=0; $i<count($result); $i++){
			if ($result[$i][5]){
				$total_tutorial = count(explode("|", $result[$i][5])) -1;
				$strId	= str_replace("|", "','", "'".$result[$i][5]);
				$strId	= substr($strId, 0, strlen($strId)-2);
				if ($strId){
					$query_str1 = "SELECT tutorialid, mark, cdate FROM l_result WHERE tutorialid IN ($strId) AND uid = '$uid' AND mark >= $passed_score  order by cdate DESC";
					$result1 = $this->query_util->query_result($this->db,$query_str1, null);
					
					$gid			= $result[$i][0];
					$last_completed	= $result[$i][4];
					$str			= " cdate = null, completed='N'";
					$status			= $last_completed; 
					$status_date	= (isset($result1[0]["cdate"]) && $result1[0]["cdate"]!="") ? $result1[0]["cdate"] :  $result[$i][3];//$result[$i][3];
					//if ($total_tutorial == count($result1) && $last_completed != "C"){
					if ($total_tutorial == count($result1) && $last_completed != "C"){
						$str = " cdate = '$status_date', completed='C'";
						$status = "C"; $status_date = $date;

						$query_str2	= "UPDATE l_groups_user SET $str WHERE user_id='$uid' AND gid='$gid' AND fid='$fid'";
						$this->query_util->query_update($this->db,$query_str2,null);
					}else if ($total_tutorial != count($result1) && $last_completed == "C"){
					//}else if ($total_tutorial != count($result1) && $last_completed == "C"){
						$query_str2	= "UPDATE l_groups_user SET $str WHERE user_id='$uid' AND gid='$gid' AND fid='$fid'";
						$this->query_util->query_update($this->db,$query_str2,null);
					}
					
					if ($status_date)
						$result[$i][3] = ($status_date != "0000-00-00") ? date("m/d/Y", strtotime("$status_date")) : "" ;
					else
						$result[$i][3] = "" ;
					$result[$i][4] = $status;
				}
			}			
		}
		$query_str = "SELECT gu.gid, gu.gname, gu.fid, DATE_FORMAT(gu.cdate,'%m/%d/%y'), gu.completed, g.all_tutorial_id FROM l_groups_user gu INNER JOIN l_groups g ON g.id = gu.gid WHERE gu.fid = ? AND gu.user_id = ? ORDER BY gu.gname";
		$result = $this->query_util->query_result($this->db,$query_str, $param);
		return $result;	
	}

	function select_group_byid($id){
		$param[0] = $id;
		
		$query_str = "SELECT id, name, fid, all_tutorial, all_tutorial_id FROM l_groups WHERE id = ? ORDER BY name";
		$result = $this->query_util->query_result($this->db,$query_str, $param);  
		if ($result){
			if ($result[0][4]){
				$strId	= str_replace("|", "','", "'".$result[0][4]);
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
					$result[0]['id']	= $id;
					$result[0]['title'] = $title;
					$result[0]['hours'] = $hours;
			}else{
				$result[0]['id']	= $id;
				$result[0]['title'] = "";
				$result[0]['hours'] = "";
			}
		}
		return $result;	
	}

	function all_report_email() {
		$fid = (isset($_SESSION['client_fid']) && $_SESSION['client_fid']!='') ? $_SESSION['client_fid'] : "";

		$query_str = "SELECT id, fname, lname, email FROM l_cuser WHERE admin = 'Y' and code LIKE '%$fid%'";
		$result = $this->query_util->query_result($this->db,$query_str,null);
			
		return $result;
	}

	function set_facility_session($id) {
		
		$query_str = "SELECT name, logo, score FROM l_cfacility WHERE id = '$id'";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		$_SESSION['client_facility_name'] = $result[0][0];
		$_SESSION['client_facility_logo'] = $result[0][1];
		$_SESSION['client_facility_score'] = $result[0][2];
		
	}

	function getFacilityById($id)
	{
		$query_str = "SELECT * FROM l_cfacility where id='$id'";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		return $result;
	}

}
?>