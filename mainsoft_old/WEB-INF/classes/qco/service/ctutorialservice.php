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
		$fid = $form->getfid();
		$array=array();
		$query_str = "SELECT id, title, description FROM ctutorial WHERE fid = '$fid' order by cdate";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$form = new tutorialform;
				$form->setid($row[0]);
				$form->settitle($row[1]);
				$form->setdescription1($row[2]);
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
		$query_str = "SELECT id, title, description FROM ctutorial WHERE fid = '$fid' order by cdate";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {
				$form = new tutorialform;
				$form->setid($row[0]);
				$form->settitle($row[1]);
				$form->setdescription1($row[2]);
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
		$param[4] = $form->getfid();
		
		$query_str = "INSERT INTO ctutorial (id, title, description, cdate,fid) VALUES(?,?,?,?,?)";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function update($form){
		$param[0] = $form->gettitle();
		$param[1] = $form->getdescription1(); 
		$param[2] = $form->getid();
		$query_str = "UPDATE ctutorial SET title=?, description=? where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function delete($form){
		$param[0] = $form->getid();
		$query_str = "DELETE from ctutorial where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
		
		$id = $form->getid();
		$query_str1 = "DELETE from quiz where tutorialid='$id'";
		$this->query_util->query_update($this->db,$query_str1,null);
	}

	function select_byid($form){
		$param[0] = $form->getid();

		$query_str = "SELECT id, title, description FROM ctutorial where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		if ($result) {
			foreach ($result as $row) {
				$form = new tutorialform;
				$form->setid($row[0]);
				$form->settitle($row[1]);
				$form->setdescription1($row[2]);
			}
		}		
		return $form;
	}

################################ quiz     ########################

	function select_quiz($form) {
		$param[0] = $form->getid();
		$array=array();
		$query_str = "SELECT id, tutorialid, q1, q2, q3, q4, ans, q FROM quiz where tutorialid = ? order by cdate desc";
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
		$param[2] = $form->getq1();
		$param[3] = $form->getq2();
		$param[4] = $form->getq3();
		$param[5] = $form->getq4();
		$param[6] = $form->getans();
		$param[7] = date("Y-m-d"); 
		$param[8] = $form->getq();
		
		$query_str = "INSERT INTO quiz (id, tutorialid, q1, q2, q3, q4, ans, cdate,q) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_quizby_qid($form) {
		$param[0] = $form->getqid();
		
		$query_str = "SELECT id, tutorialid, q1, q2, q3, q4, ans, q FROM quiz where id = ? order by cdate";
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
		$param[0] = $form->getq1();
		$param[1] = $form->getq2(); 
		$param[2] = $form->getq3(); 
		$param[3] = $form->getq4(); 
		$param[4] = $form->getans(); 
		$param[5] = $form->getq();
		$param[6] = $form->getqid();

		$query_str = "UPDATE quiz SET q1=?, q2=?, q3=?, q4=?, ans=?, q=? where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function delete_quiz($form){
		$param[0] = $form->getqid();
		$query_str = "DELETE from quiz where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_nurse_byuserid($userid) {  	
			
			$param[0] = $userid;

			$query_str = "SELECT id, fname FROM nurses WHERE userid=?";
			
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
		$date  = date("Y-m-d"); 
		
		$check_mark = str_replace("%","", $mark);
		$query = '';
		$query_str1 = "select mark,due_date, array from result where tutorialid='$tutorialid' and uid='$uid'";
		$result = $this->query_util->query_result($this->db,$query_str1,null);

		if ($check_mark > 70){
			$next_year = date ("Y-m-d", mktime (0,0,0,date("m"), date("d"),date("Y")+1));
			$query = ", due_date = '$next_year' ";
		}
		if($check_mark < 70 ){
			$next_year = $date;
		}

		if ($result && $mark > 70){
			
			$query_str = "UPDATE result SET mark='$mark', array='$serialarray',cdate='$date' $query where tutorialid='$tutorialid' and uid='$uid'";
			$this->query_util->query_update($this->db,$query_str,null);
		}else{			
			$param[0] = $resultid;
			$param[1] = $tutorialid; 
			$param[2] = $uid; 
			$param[3] = $mark; 
			$param[4] = $serialarray; 
			$param[5] = $date;
			$param[6] = $next_year;
			$query_str = "INSERT INTO result (id,tutorialid,uid,mark,array, cdate, due_date) VALUES (?, ?, ?, ?, ?, ?,?)";
			$this->query_util->query_update($this->db,$query_str,$param);
		}

		$query_str = "UPDATE ctutorial SET due_date = '$next_year' where id='$id'";
		$this->query_util->query_update($this->db,$query_str,null);
	}

	function select_result_byuid($uid){
		
		$param[0] = $uid; 
		
		$query_str1 = "select id,tutorialid,uid,mark,array,date_format(cdate,'%m/%d/%y'), date_format(due_date,'%m/%d/%y') from result where uid=?";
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

	function select_profile_byuid($uid){
		
		$param[0] = $uid; 
		
		$query_str1 = "select id,fname,lname FROM cuser where id=?";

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

}
?>