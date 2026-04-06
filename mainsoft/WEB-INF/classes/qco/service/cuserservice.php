<?php
include_once 'cuserform.php';
class cuserservice{

	var $db;
	var $query_util;
	
	function cuserservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}  


	//return true if successfully created an account other wise false

	function select($form) {
		
		$order = ' order by cdate desc ';

		if (isset($_REQUEST['F']) && isset($_REQUEST['O']) && ($_REQUEST['O']=="ASC" || $_REQUEST['O']=="DESC"))
			$order = " order by ".$_REQUEST['F'].'  '.$_REQUEST['O'];
		
		if (isset($_REQUEST['search']) && $_REQUEST['search']!=''){
			$key = $_REQUEST['search'];
			$order = " where fname LIKE '%$key%' ||  lname LIKE '%$key%' ".$order;
		}

		$query_str = "SELECT id, fname, lname, code, email, active, admin FROM cuser $order";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		
		$array=array();
		if ($result) {
			$i=0;
			foreach ($result as $row) {
				$form = new cuserform;
				$form->setid($row[0]);
				$form->setfname($row[1]);
				$form->setlname($row[2]);
				$form->setcode($row[3]);
				$form->setemail($row[4]);
				$form->setactive($row[5]);
				$form->setadmin($row[6]);
				$array[$i++]=$form;
			}
		}		
		return $array;
	}

	function check_user($form) {
		$userid = $form->getuserid();
		
		$query_str = "SELECT * FROM cuser WHERE userid = '$userid'";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		$array = array();
		if ($result) {
			$i=0;
			foreach ($result as $row) {
				
				$form->setid($row[0]);
				$array[$i++] = $form;
			}
		}

		return $array;
	}


	function check_login($form) {
		$param[0] = $form->getuserid();
		$param[1] = $form->getpassword1();
		$param[2] = $form->getcode();
		$param[3] = "Y";
		
		$query_str = "SELECT id, fname, lname, code, email, admin FROM cuser WHERE userid = ? and password1 = ? and code = ? and active = ?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		$array = "";
		if ($result) {
			$i=0;
			foreach ($result as $row) {
				$form = new cuserform;
				$form->setid($row[0]);
				$form->setfname($row[1]);
				$form->setlname($row[2]);
				$form->setcode($row[3]);
				$form->setemail($row[4]);
				$form->setadmin($row[5]);
				$array = $form;
			}
		}

		return $array;
	}

	function select_facility_by_code($form) {

		$param[0] = $form->getcode();
		
		$query_str = "SELECT id, name, phone, email, logo FROM cfacility WHERE code = ? ";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		$array = "";
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$array['id'] = $row[0];
				$array['name'] = $row[1];
				$array['phone'] = $row[2];
				$array['email'] = $row[3];
				$array['logo'] = $row[4];
			}
		}

		return $array;
	}

	function insert($form){
		$admin = 'N';
		if ($form->getadmin()){
			$admin = 'Y';
		}
		$param[0] = md5(uniqid(rand(), true));
		$param[1] = stripslashes($form->getfname());
		$param[2] = stripslashes($form->getlname()); 
		$param[3] = stripslashes($form->getuserid()); 
		$param[4] = stripslashes($form->getpassword1()); 
		$param[5] = stripslashes($form->getcode()); 
		$param[6] = stripslashes($form->getemail()); 
		$param[7] = date("Y-m-d");
		$param[8] = $form->getchecktype(); 
		$param[9] =  date ("Y-m-d", mktime (0,0,0,date("m"), date("d"),date("Y")+1));
		$param[10] = $form->getall_department();
		$param[11] = $form->getall_unit();
		$param[12] = $form->getall_type();
		$param[13] = $form->getall_job();
		$param[14] = $admin;

		
		$query_str = "INSERT INTO cuser (id, fname, lname, userid, password1, code, email, cdate, checktype, due_date,department, unit,type,job, admin) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$this->query_util->query_update($this->db,$query_str,$param);
		
	}

	function update($form){
		$admin = 'N';
		if ($form->getadmin()){
			$admin = 'Y';
		}
		$param[0] = stripslashes($form->getfname());
		$param[1] = stripslashes($form->getlname()); 
		$param[2] = stripslashes($form->getpassword1()); 
		$param[3] = $form->getcode(); 
		$param[4] = $form->getemail(); 
		$param[5] = $form->getchecktype(); 
		$param[6] = $form->getall_department();
		$param[7] = $form->getall_unit();
		$param[8] = $form->getall_type();
		$param[9] = $form->getall_job();
		$param[10] = $admin;
		$param[11] = $form->getid(); 

		$query_str = "UPDATE cuser SET  fname=?, lname=?, password1=?, code=?, email=?, checktype=?, department = ?, unit = ?, type = ?, job = ?, admin = ? where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function delete($form){
		$param[0] = $form->getid();
		$query_str = "DELETE from cuser where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_byid($form){
		$param[0] = $form->getid();

		$query_str = "SELECT id, fname, lname, userid, password1, code, email, cdate, checktype, department, unit, type, job, admin FROM cuser where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		if ($result) {
			foreach ($result as $row) {
				$form = new cuserform;
				$form->setid($row[0]);
				$form->setfname($row[1]);
				$form->setlname($row[2]);
				$form->setuserid($row[3]);
				$form->setpassword1($row[4]);
				$form->setcode($row[5]);
				$form->setemail($row[6]);
				$form->setchecktype($row[8]);
				$form->setall_department($row[9]);
				$form->setall_unit($row[10]);
				$form->setall_type($row[11]);
				$form->setall_job($row[12]);
				$form->setadmin($row[13]);
			}
		}		
		return $form;
	}

	function activate($form){

		$param[0] = $action = $form->getactive();
		$param[1] = $form->getid();
		//$result = $this->select_byid($form);
		
		$query_str = "UPDATE cuser SET active= ? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param); 

		$query_str0 = "select email, phone from login";
		$email = $this->query_util->query_result($this->db,$query_str0,null);
		
		$get_nurse = $this->select_byid($form);
		
		$query_str1 = "select title, description from sitecontent where nameid='email_msg_activation'";
		$body_activation = $this->query_util->query_result($this->db,$query_str1,null);
		
		$query_str2 = "select title, description from sitecontent where nameid='email_msg_deactive'";
		$deactive = $this->query_util->query_result($this->db,$query_str2,null);
		
		$head = '
				<HTML>
				<HEAD>
				<TITLE>Quality Care Options</TITLE>
				<META NAME="Generator" CONTENT="EditPlus">
				<META NAME="Author" CONTENT="Quality Care Options">
				<META NAME="Keywords" CONTENT="Quality Care Options">
				<META NAME="Description" CONTENT="Quality Care Options">
				<link rel="stylesheet" type="text/css" href="http://www.qcostaffing.com/images/style.css">
				</head>
				<body>
				';

		$body = '
				<TABLE cellpadding=5 cellspacing=0 border=0>
					<TR>
						<TD>'.html_entity_decode($body_activation[0][1]).'</TD>
					</TR>
					<TR>
						<TD height="50">User Name:'.$get_nurse->getuserid().'<BR><BR>Password:'.$get_nurse->getpassword1().'</TD>
					</TR>
				</TABLE>
				';
		$deactive_body = '
				<TABLE cellpadding=5 cellspacing=0 border=0>
					<TR>
						<TD>'.html_entity_decode($deactive[0][1]).'</TD>
					</TR>
				</TABLE>
				';

		$body3 = '
				</body>
				</html>';
		if ($action){
			
			$to = $get_nurse->getemail();
			//$to = "mohd@maqbool";
			if($action=="Y"){
				$subject  = html_entity_decode($body_activation[0][0]);
				$mailbody = $head.$body.$body3;
			}
			else if($action=="N") {
				$subject  = html_entity_decode($deactive[0][0]);
				
				$mailbody = $head.$deactive_body.$body3;
			}
			
			$admin_email = $email[0][0];
			$headers  = "MIME-Version: 1.0\r\n";
			$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
			$headers .= "From:$admin_email";
			mail($to, $subject, $mailbody, $headers);
		}
	}
	

	function select_cfacility($form){
		
		$array=array();
		
		$query_str = "SELECT id, name, email, code, department, unit, type, job FROM cfacility order by name desc";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
			$form = new cuserform;	
			$form->setid($row[0]);
			$form->setfacility_name($row[1]);
			$form->setemail($row[2]);
			$form->setcode($row[3]);
			$form->setall_department($row[4]);
			$form->setall_unit($row[5]);
			$form->setall_type($row[6]);
			$form->setall_job($row[7]);
			$array[$i++]=$form;
				//unset($form);
			}
			
		}		
		return $array;	
	}
	

	function admin_email(){
		$query_str0 = "select email, phone from login";
		$result = $this->query_util->query_result($this->db,$query_str0,null);
		return $result[0][0];
	}


function forgot($lname, $fname, $code, $email){
		
		$param[0] = $lname;
		$param[1] = $fname;
		$param[2] = $email;
//		$param[3] = $code;
		
		$array = array();
		$query_str = "SELECT id, fname, lname, userid, password1, code, email, cdate, checktype FROM cuser where lname=? and fname=? and email=?";

		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		if ($result){

			$array['userid'] = $result[0][3];
			$array['password1'] = $result[0][4];
			$array['code'] = $result[0][5];
			$adminemail = $this->admin_email();
				
				$mailbody = '
Dear '.$fname.' '.$lname.'

	User Name: '.$array["userid"].'
	Password : '.$array["password1"].'
	Facility Code : '.$array["code"].'
		';
				
				$to = $email;
//				$to = "mohd@maqbool";
				$subject = "Forgot Password";
				mail($to, $subject, $mailbody, "from:$adminemail");
			}
		
		return $array;	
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
				$form = new cuserform;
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
				$form = new cuserform;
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

	function insert_result($resultid, $tutorialid,$uid,$mark,$serialarray){
		$date  = date("Y-m-d"); 
		
		$param[0] = $resultid;
		$param[1] = $tutorialid; 
		$param[2] = $uid; 
		$param[3] = $mark; 
		$param[4] = $serialarray; 
		$param[5] = $date;
		
		$query_str1 = "select mark, array from result where tutorialid='$tutorialid' and uid='$uid'";
		$result = $this->query_util->query_result($this->db,$query_str1,null);
		
		if ($result){
			
			$query_str = "UPDATE result SET mark='$mark', array='$serialarray',cdate='$date' where tutorialid='$tutorialid' and uid='$uid'";
			$this->query_util->query_update($this->db,$query_str,null);
		}else{
			$query_str = "INSERT INTO result (id,tutorialid,uid,mark,array, cdate) VALUES (?, ?, ?, ?, ?, ?)";
			$this->query_util->query_update($this->db,$query_str,$param);
		}
	}

	function select_result_byuid($uid){
		
		$param[0] = $uid; 
		
		$query_str1 = "select id,tutorialid,uid,mark,array,date_format(cdate,'%m/%d/%Y') from result where uid=?";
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
				$i++;
			}
		}		
		return $array;
	}

	function select_n_aplicable($uid){
		
		$param[0] = $uid; 
		
		$query_str1 = "select uid, ctutorial_id FROM not_applicable where uid=?";
		$result = $this->query_util->query_result($this->db,$query_str1,$param);
		$array = array();
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$array['uid'][$i] = $row[0];
				$array['ctutorial_id'][$i] = $row[1];
				$i++;
			}
		}		
		return $array;
	}


	function update_n_aplicable($id, $uid, $n_aplicable_id){
		
		$param[0] = $id;
		$param[1] = $uid;
		$param[2] = $n_aplicable_id;

		$query_str1 = "INSERT INTO not_applicable (id, uid, ctutorial_id) VALUES (?, ?, ?)";
		$this->query_util->query_update($this->db,$query_str1,$param);
	}

	function delete_n_aplicable($uid){
		
		$query_str = "DELETE FROM not_applicable where uid='$uid'";
		$this->query_util->query_update($this->db,$query_str,null);
	}

	
}
?>