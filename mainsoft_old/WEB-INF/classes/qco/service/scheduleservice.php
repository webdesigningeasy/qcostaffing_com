<?php
include_once 'scheduleform.php';
class scheduleservice{

	var $db;
	var $query_util;
	
	function scheduleservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}

	function insert($form) {

		$id = md5(uniqid(rand(),true));		
		if ($form->getid())
		{
			$id			= $form->getid();
		}
		$uid			= $form->getuid();
		$start_date		= $form->getstart_date();
		$shift0			= $form->getshift0();
		$note0			= $form->getnote0();
		$shift1			= $form->getshift1();
		$note1			= $form->getnote1();
		$shift2			= $form->getshift2();
		$note2			= $form->getnote2();
		$shift3			= $form->getshift3();
		$note3			= $form->getnote3();
		$shift4			= $form->getshift4();
		$note4			= $form->getnote4();
		$shift5			= $form->getshift5();
		$note5			= $form->getnote5();
		$shift6			= $form->getshift6();
		$note6			= $form->getnote6();
		$max_hours0		= $form->getmax_hours0();
		$max_hours1		= $form->getmax_hours1();
		$max_hours2		= $form->getmax_hours2();
		$max_hours3		= $form->getmax_hours3();
		$max_hours4		= $form->getmax_hours4();
		$max_hours5		= $form->getmax_hours5();
		$max_hours6		= $form->getmax_hours6();
		
		$exp_date = explode("/",$start_date);
		if ($form->getid()){
			
			$param[0] = $exp_date['2'].'-'.$exp_date['0'].'-'.$exp_date['1'];
			$param[1] = $shift0;
			$param[2] = $shift1;
			$param[3] = $shift2;
			$param[4] = $shift3;
			$param[5] = $shift4;
			$param[6] = $shift5;
			$param[7] = $shift6;
			$param[8] = $max_hours0;
			$param[9] = $max_hours1;
			$param[10] = $max_hours2;
			$param[11] = $max_hours3;
			$param[12] = $max_hours4;
			$param[13] = $max_hours5;
			$param[14] = $max_hours6;
			$param[15] = $note0;
			$param[16] = $note1;
			$param[17] = $note2;
			$param[18] = $note3;
			$param[19] = $note4;
			$param[20] = $note5;
			$param[21] = $note6;
			$param[22] = date("Y-m-d");
			$param[23]  = $id;
			
			$query_str = "update schedule set start_date=?, shift0=?, shift1=?, shift2=?, shift3=?, shift4=?, shift5=?, shift6=?, max_hours0=?, max_hours1=?, max_hours2=?, max_hours3=?, max_hours4=?, max_hours5=?, max_hours6=?, note0=?, note1=?, note2=?, note3=?, note4=?, note5=?, note6=?, modify_date=? where id =?";
			$result = $this->query_util->query_update($this->db,$query_str,$param);

		}else{
			$param[0] = $id;
			$param[1] = $uid;
			$param[2] = $exp_date['2'].'-'.$exp_date['0'].'-'.$exp_date['1'];
			$param[3] = $shift0;
			$param[4] = $shift1;
			$param[5] = $shift2;
			$param[6] = $shift3;
			$param[7] = $shift4;
			$param[8] = $shift5;
			$param[9] = $shift6;
			$param[10] = $max_hours0;
			$param[11] = $max_hours1;
			$param[12] = $max_hours2;
			$param[13] = $max_hours3;
			$param[14] = $max_hours4;
			$param[15] = $max_hours5;
			$param[16] = $max_hours6;
			$param[17] = $note0;
			$param[18] = $note1;
			$param[19] = $note2;
			$param[20] = $note3;
			$param[21] = $note4;
			$param[22] = $note5;
			$param[23] = $note6;
			$param[24] = date("Y-m-d");
			
			$query_str = "INSERT INTO schedule( id, uid, start_date, shift0, shift1, shift2, shift3, shift4, shift5, shift6, max_hours0, max_hours1, max_hours2, max_hours3, max_hours4, max_hours5, max_hours6, note0, note1, note2, note3, note4, note5, note6,modify_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
			$result = $this->query_util->query_update($this->db,$query_str,$param);
		}
	} 


	function insert_availibilty($start_date, $max_hours, $shift, $note) {
		$uid = $_SESSION['nurse_login_sessionid'];
		
		$exists = $this->check_date($start_date);
		if ($exists){
			
			$param[0] = $shift;
			$param[1] = $max_hours;
			$param[2] = $note;
			$param[3] = date("Y-m-d");
			$param[4]  = $start_date;
			
			$query_str = "UPDATE availibilty SET shift=?, max_hours=?, note=?, modify_date=? WHERE start_date =?";
			$result = $this->query_util->query_update($this->db,$query_str,$param);

		}else{
			$id = md5(uniqid(rand(),true));		
			$param[0] = $id;
			$param[1] = $uid;
			$param[2] = $start_date;
			$param[3] = $shift;
			$param[4] = $max_hours;
			$param[5] = $note;			
			$param[6] = date("Y-m-d");
			
			$query_str = "INSERT INTO availibilty( id, uid, start_date, shift, max_hours, note, modify_date) VALUES (?, ?, ?, ?, ?, ?, ?)";
			$result = $this->query_util->query_update($this->db,$query_str,$param);
		}
	} 

	function save_availability_profile() {
		$uid = $_SESSION['nurse_login_sessionid'];
		if (isset($_REQUEST["miles"], $_REQUEST["preference"], $_REQUEST["preference1"], $_REQUEST["preference2"], $_REQUEST["calls"]) && $uid){
			
			$query_str = "DELETE FROM availibilty_profile WHERE uid = '$uid'";
			$result = $this->query_util->query_update($this->db,$query_str,$param);

			$param[0] = $uid;
			$param[1] = $_REQUEST["miles"];
			$param[2] = $_REQUEST["preference"];
			$param[3] = $_REQUEST["preference1"];
			$param[4] = $_REQUEST["preference2"];
			$param[5] = $_REQUEST["calls"];			
			$param[6] = date("Y-m-d");
			
			$query_str = "INSERT INTO availibilty_profile( uid, miles, preference, preference1, preference2, calls, cdate) VALUES (?, ?, ?, ?, ?, ?, ?)";
			$result = $this->query_util->query_update($this->db,$query_str,$param);
		}
	} 

	function select($form) {
		
		$uid = $form->getuid();

		$query_str = "SELECT id, uid, date_format(start_date, '%m-%d-%Y'), shift0, shift1, shift2, shift3, shift4, shift5, shift6, max_hours0, max_hours1, max_hours2, max_hours3, max_hours4, max_hours5, max_hours6, note0, note1, note2, note3, note4, note5, note6, date_format(modify_date, '%m/%d/%Y') FROM schedule where uid='$uid'";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {
				$form = new scheduleform;
				$form->setid($row[0]);
				$form->setuid($row[1]);
				$form->setstart_date($row[2]);
				$form->setshift0($row[3]);
				$form->setshift1($row[4]);
				$form->setshift2($row[5]);
				$form->setshift3($row[6]);
				$form->setshift4($row[7]);
				$form->setshift5($row[8]);
				$form->setshift6($row[9]);
				$form->setmax_hours0($row[10]);
				$form->setmax_hours1($row[11]);
				$form->setmax_hours2($row[12]);
				$form->setmax_hours3($row[13]);
				$form->setmax_hours4($row[14]);
				$form->setmax_hours5($row[15]);
				$form->setmax_hours6($row[16]);
				$form->setnote0($row[17]);
				$form->setnote1($row[18]);
				$form->setnote2($row[19]);
				$form->setnote3($row[20]);
				$form->setnote4($row[21]);
				$form->setnote5($row[22]);
				$form->setnote6($row[23]);
				$form->setmodify_date($row[24]);
				
			}
		}		
		return $form;
	}

	function select_new($start_date) {
		
		$uid = $_SESSION['nurse_login_sessionid'];
		if ($start_date){
			$exp_start_date = explode("/",$start_date);
			$s_m = $exp_start_date[0];
			$s_d = $exp_start_date[1];
			$s_y = $exp_start_date[2];
			$start_date = $s_y."-".$s_m."-".$s_d;			
		}

		$query_str = "SELECT id, uid, date_format(start_date, '%m-%d-%Y') as start_date, shift, max_hours, note, date_format(modify_date, '%m/%d/%Y') as modify_date FROM availibilty where uid='$uid' and start_date BETWEEN '$start_date' and ADDDATE( '$start_date', INTERVAL 6 DAY ) ORDER BY start_date ASC";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		//echo '<pre>';var_dump($result);
		return $result;
	}

	function check_date($start_date) {
		
		$uid = $_SESSION['nurse_login_sessionid'];
		$query_str = "SELECT id FROM availibilty where uid='$uid' and start_date = '$start_date'";
		$result = $this->query_util->query_result($this->db,$query_str,null);		
		return $result;
	}

	function get_availibilty_profile() {
		
		$uid = $_SESSION['nurse_login_sessionid'];
		$query_str = "SELECT * FROM availibilty_profile WHERE uid='$uid'";
		$result = $this->query_util->query_result($this->db,$query_str,null);		
		return $result;
	}
	
 }
?>