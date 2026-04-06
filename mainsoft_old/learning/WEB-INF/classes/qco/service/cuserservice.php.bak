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
		
		$order = ' ORDER BY u.cdate desc ';

		if (isset($_REQUEST['F']) && isset($_REQUEST['O']) && ($_REQUEST['O']=="ASC" || $_REQUEST['O']=="DESC"))
			$order = " order by ".$_REQUEST['F'].'  '.$_REQUEST['O'];
		
		if (isset($_REQUEST['search']) && $_REQUEST['search']!=''){
			$key = $_REQUEST['search'];
			$order = " WHERE (u.fname LIKE '%$key%' ||  u.lname LIKE '%$key%') ".$order;
		}

		$query_str = "SELECT u.id, u.fname, u.lname, u.code, u.email, u.active, u.admin FROM l_cuser u $order";
		
		if ((isset($_SESSION['facility_admin_id']) && $_SESSION['facility_admin_id']!='') || (isset($_REQUEST['search_facility']) && $_REQUEST['search_facility']!='')){
			if (isset($_REQUEST['search_facility']) && $_REQUEST['search_facility']!=''){
				$all_facility = $_REQUEST['search_facility'];
			}else if (isset($_SESSION['facility_code_id'])){
				
				$all_facility	= str_replace("|", "','", $_SESSION['facility_code_id']);
				
			}
			if ($all_facility){
				$order = str_replace("WHERE", "AND", $order);
				$order = "WHERE cuf.fid IN ('".$all_facility."') ".$order; 
			}

			$query_str = "SELECT distinct u.id, u.fname, u.lname, u.code, u.email, u.active, u.admin FROM l_cuser u LEFT JOIN l_cuser_cfacility cuf ON cuf.cuser_id = u.id $order";
		}
		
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

	function select_user_facility(){
		
		$query_str = "SELECT id, name, code FROM l_cfacility order by created_date desc";

		if (isset($_SESSION['facility_admin_id']) && $_SESSION['facility_admin_id']!=''){
			$facility_admin_id = $_SESSION['facility_admin_id'];
			
			$query_str = "SELECT cf.id, cf.name, cf.code FROM l_cfacility cf LEFT JOIN l_cuser_cfacility cu ON cu.fid = cf.id WHERE cu.cuser_id = '$facility_admin_id' ORDER BY created_date desc";
		}
		
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
		$array = array();
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){				
				$array['id'][$i]	= $row[0];
				$array['name'][$i]	= $row[1];
				$array['code'][$i]	= $row[2];
				$i++;
			}
			
		}		
		return $array;	
	}

	function check_user($form) {
		$userid = $form->getuserid();
		
		$query_str = "SELECT * FROM l_cuser WHERE userid = '$userid'";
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
		
		$query_str = "SELECT u.id, u.fname, u.lname, u.code, u.email, u.admin FROM l_cuser u left JOIN l_cuser_cfacility f ON u.id = f.cuser_id inner join l_cfacility cf on cf.id = f.fid  WHERE u.userid = ? and u.password1 = ? and cf.code = ? and u.active = ?";
		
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
		
		$query_str = "SELECT id, name, phone, email, logo, score, print, msg1, msg2, msg3, msg4 FROM l_cfacility WHERE code = ? ";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		$array = $result[0];
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$array['id'] = $row[0];
				$array['name'] = $row[1];
				$array['phone'] = $row[2];
				$array['email'] = $row[3];
				$array['logo'] = $row[4];
				$array['score'] = $row[5];
				$array['print'] = $row[6];
			}
		}

		return $array;
	}

	function insert($form){
		$code			= array();
		$admin			= 'N';
		$main_admin		= 'N';
		
		if ($form->getadmin()){
			$admin = 'Y';
		}		
		if ($form->getmain_admin()){
			$main_admin = 'Y';
		}
		$super_admin	= 'N';
		if ($form->getsuper_admin()){
			$super_admin = 'Y';
		}
		$code = $form->getcode();
		$param[0] = $id = md5(uniqid(rand(), true));
		$param[1] = stripslashes($form->getfname());
		$param[2] = stripslashes($form->getlname()); 
		$param[3] = stripslashes($form->getuserid()); 
		$param[4] = stripslashes($form->getpassword1()); 
		$param[5] = implode("|", $form->getcode()); 
		$param[6] = stripslashes($form->getemail()); 
		$param[7] = date("Y-m-d");
		$param[8] = $form->getchecktype(); 
		$param[9] =  date ("Y-m-d", mktime (0,0,0,date("m"), date("d"),date("Y")+1));
		$param[10] = $form->getall_department();
		$param[11] = $form->getall_unit();
		$param[12] = $form->getall_type();
		$param[13] = $form->getall_job();
		$param[14] = $admin;
		$param[15] = $main_admin;
		$param[16] = $super_admin;

		
		$query_str = "INSERT INTO l_cuser (id, fname, lname, userid, password1, code, email, cdate, checktype, due_date,department, unit,type,job, admin, main_admin, super_admin) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$this->query_util->query_update($this->db,$query_str,$param);
		for($i=0; $i<count($code); $i++){			
			$this->cuser_cfacility($id, $code[$i]);
		}
	}

	function update($form){
		$admin = 'N';
		if ($form->getadmin()){
			$admin = 'Y';
		}
		$main_admin = 'N';
		if ($form->getmain_admin()){
			$main_admin = 'Y';
		}
		$super_admin	= 'N';
		if ($form->getsuper_admin()){
			$super_admin = 'Y';
		}
		$code = $form->getcode();
		$param[0] = stripslashes($form->getfname());
		$param[1] = stripslashes($form->getlname()); 
		$param[2] = stripslashes($form->getpassword1()); 
		$param[3] = implode("|", $code); 
		$param[4] = $form->getemail(); 
		$param[5] = $form->getchecktype(); 
		$param[6] = $form->getall_department();
		$param[7] = $form->getall_unit();
		$param[8] = $form->getall_type();
		$param[9] = $form->getall_job();
		$param[10] = $admin;
		$param[11] = $main_admin;
		$param[12] = $super_admin;
		$param[13] = $id = $form->getid(); 

		$query_str = "UPDATE l_cuser SET  fname=?, lname=?, password1=?, code=?, email=?, checktype=?, department = ?, unit = ?, type = ?, job = ?, admin = ?, main_admin = ?, super_admin = ? where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);

		for($i=0; $i<count($code); $i++){			
			$this->cuser_cfacility($id, $code[$i]);
		}
	}

	function delete($form){
		$param[0] = $form->getid();
		$query_str = "DELETE from l_cuser where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_byid($form){
		$param[0] = $form->getid();

		$query_str = "SELECT id, fname, lname, userid, password1, code, email, cdate, checktype, department, unit, type, job, admin, main_admin, super_admin FROM l_cuser where id=?";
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
				$form->setmain_admin($row[14]);
				$form->setsuper_admin($row[15]);
			}
		}		
		return $form;
	}

	function activate($form){

		$param[0] = $action = $form->getactive();
		$param[1] = $userid = $form->getid();
		//$result = $this->select_byid($form);
		
		$query_str = "UPDATE l_cuser SET active= ? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param); 

		$query_str0 = "select email, phone from l_login";
		$email = $this->query_util->query_result($this->db,$query_str0,null);
		
		$get_nurse = $this->select_byid($form);
		
		$query_str_msg = "select f.msg1, f.msg2, f.code from l_cfacility as f inner join l_cuser_cfacility uf on uf.fid = f.id  where uf.cuser_id = '$userid'";
		$msg_activation = $this->query_util->query_result($this->db,$query_str_msg,null);

		$facility_code = "";
		if ($msg_activation){
			$body_activation[0][0] = "Now Your Account has been Activated";
			$body_activation[0][1] = $msg_activation[0]["msg1"];
			$facility_code = $msg_activation[0]["code"];
			$deactive[0][0] = "Now Your Account has been Deactivated";
			$deactive[0][1] =  $msg_activation[0]["msg2"];
		}else{
			$query_str1 = "select title, description from l_sitecontent where nameid='email_msg_activation'";
			$body_activation = $this->query_util->query_result($this->db,$query_str1,null);
			
			$query_str2 = "select title, description from l_sitecontent where nameid='email_msg_deactive'";
			$deactive = $this->query_util->query_result($this->db,$query_str2,null);
		}
		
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
						<TD height="50">First Name:'.$get_nurse->getfname().'<BR>Last Name:'.$get_nurse->getlname().'<BR>Facility Code:'.$facility_code.'<BR>User Name:'.$get_nurse->getuserid().'<BR>Password:'.$get_nurse->getpassword1().'</TD>
					</TR>
				</TABLE>
				';

		$deactive_body = '
				<TABLE cellpadding=5 cellspacing=0 border=0>
					<TR>
						<TD>'.html_entity_decode($deactive[0][1]).'</TD>
					</TR>
					<TR>
						<TD height="50">First Name:'.$get_nurse->getfname().'<BR>Last Name:'.$get_nurse->getlname().'<BR>User Name:'.$get_nurse->getuserid().'</TD>
					</TR>
				</TABLE>
				';

		$body3 = '
				</body>
				</html>';
		if ($action){
			
			$to = $get_nurse->getemail();
			//$to = "talha@talha";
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
		$query_str = "SELECT id, name, email, code, department, unit, type, job FROM l_cfacility ";
		if (isset($_SESSION['userid']) && $_SESSION['userid'] !=''){
			$query_str .= " order by name desc";
		}else if (isset($_SESSION['facility_code_id']) && $_SESSION['facility_code_id'] != ''){
			$all_facility	= str_replace("|", "','", $_SESSION['facility_code_id']);
			$query_str	   .=  "WHERE id IN ('".$all_facility."') ";
		}
		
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
		$query_str0 = "select email, phone from l_login";
		$result = $this->query_util->query_result($this->db,$query_str0,null);
		return $result[0][0];
	}


function forgot($lname, $fname, $code, $email){
		
		$param[0] = $lname;
		$param[1] = $fname;
		$param[2] = $email;
//		$param[3] = $code;
		
		$empty_code = "Admin has not assign any facility to you";
		$array = array();
		$query_str = "SELECT id, fname, lname, userid, password1, code, email, cdate, checktype FROM l_cuser where lname=? and fname=? and email=?";

		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		if ($result){

			$array['userid']	= $result[0][3];
			$array['password1'] = $result[0][4];
			if ($result[0][5]){
				$str_code = '';
				$str_msg3 = '';
				$code_array  = explode("|", $result[0][5]);
				for ($i=0; $i<count($code_array); $i++){
					$facility_id = $code_array[$i];
					$query_str1 = "SELECT id, name, code, msg3 FROM l_cfacility WHERE id = '$facility_id'";
					$result1 = $this->query_util->query_result($this->db,$query_str1,null);  
					if ($result1 && $result1[0][2]){
						$str_code .= $result1[0][2].", ";
						$str_msg3 =  ($str_msg3 == "") ? $result1[0][3] : $str_msg3;
					}
				}
				$array['code'] = substr($str_code, 0, strlen($str_code)-2);
				$array['msg3'] = $str_msg3;
			}
			if (!isset($array['code'])){
				$array['code'] = $empty_code;
			}
			$adminemail			= $this->admin_email();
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
		$query_str = "SELECT id, tutorialid, q1, q2, q3, q4, ans, q FROM l_quiz where tutorialid = ? order by cdate desc";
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

	function insert_result($resultid, $tutorialid,$uid,$mark,$serialarray){
		$date  = date("Y-m-d"); 
		
		$param[0] = $resultid;
		$param[1] = $tutorialid; 
		$param[2] = $uid; 
		$param[3] = $mark; 
		$param[4] = $serialarray; 
		$param[5] = $date;
		
		$query_str1 = "select mark, array from l_result where tutorialid='$tutorialid' and uid='$uid'";
		$result = $this->query_util->query_result($this->db,$query_str1,null);
		
		if ($result){
			
			$query_str = "UPDATE l_result SET mark='$mark', array='$serialarray',cdate='$date' where tutorialid='$tutorialid' and uid='$uid'";
			$this->query_util->query_update($this->db,$query_str,null);
		}else{
			$query_str = "INSERT INTO l_result (id,tutorialid,uid,mark,array, cdate) VALUES (?, ?, ?, ?, ?, ?)";
			$this->query_util->query_update($this->db,$query_str,$param);
		}
	}

	function select_result_byuid($uid){
		
		$param[0] = $uid; 
		
		$query_str1 = "select id,tutorialid,uid,mark,array,date_format(cdate,'%m/%d/%Y') from l_result where uid=?";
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
		
		$query_str1 = "select uid, ctutorial_id FROM l_not_applicable where uid=?";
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

		$query_str1 = "INSERT INTO l_not_applicable (id, uid, ctutorial_id) VALUES (?, ?, ?)";
		$this->query_util->query_update($this->db,$query_str1,$param);
	}

	function delete_n_aplicable($uid){
		
		$query_str = "DELETE FROM l_not_applicable where uid='$uid'";
		$this->query_util->query_update($this->db,$query_str,null);
	}

	#####################

	function cuser_cfacility ($userid, $code){
		
		$param[0] = md5(uniqid(rand(), true));
		$param[1] = $userid;
		$param[2] = $code;

		$query_str = "INSERT INTO l_cuser_cfacility (id, cuser_id, fid ) VALUES(?,?,?)";
		$this->query_util->query_update($this->db,$query_str,$param);
		
	}

	function delete_cuser_cfacility_byuserid ($form){
		
		$param[0] = $form->getid();

		$query_str = "DELETE FROM l_cuser_cfacility WHERE cuser_id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
		
	}


	function select_group_byuid($form){
		
		$param[0] = $userid = $form->getid(); 
		
		$query_str1 = "SELECT g.id as gid, g.name as gname, g.fid, f.name as fname, g.all_tutorial, g.all_tutorial_id FROM l_cuser_cfacility u RIGHT JOIN l_groups g ON u.fid = g.fid LEFT JOIN l_cfacility f ON f.id = g.fid WHERE u.cuser_id = ?";

		$result = $this->query_util->query_result($this->db,$query_str1,$param);
		$array = array();
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$form = new cuserform;	
				$form->setid($userid);
				$form->setgid($row[0]);
				$form->setgname($row[1]);
				$form->setfid($row[2]);
				$form->setfname($row[3]);
				$form->settutorial($row[4]);
				$form->settutorial_id($row[5]);
				$array[$i++] = $form;
			}
		}		
		return $array;
	}
	
	function update_groups_user_byuid($form){
		$total_exam = 0;
		$param[0] = $userid = $form->getid(); 
		$score = 70;
		$query_str1 = "SELECT gu.id, g.all_tutorial_id, F.score FROM l_groups g INNER JOIN l_groups_user gu ON gu.gid = g.id INNER JOIN l_cfacility F ON F.id = gu.fid WHERE gu.user_id = ?";

		$result = $this->query_util->query_result($this->db,$query_str1,$param);
		$array = array();
		if ($result) {
			$i=0; $str = '';
			foreach ($result as $row) {	
				$guserid		= $row[0];
				$score			= $row[2];
				$length			= strlen($row[1]);
				$total_tutorial = count(explode("|", $row[1])) - 1;
				$str			= " WHERE tutorialid IN ('";
				$str		   .= str_replace("|","','", substr($row[1],0, $length -1));
				$str           .= "')";
				if ($row[1]){
					$query_str	= "SELECT count(distinct(tutorialid)) , count(distinct(tutorialid)) FROM l_result $str AND mark >= $score";
					$result1	= $this->query_util->query_result($this->db,$query_str,null);
					$total_exam = $result1[0][0];
				}
				
				if ($total_exam && $total_exam >= $total_tutorial){
					$date		= date("Y-m-d");
					$query_str	= "UPDATE l_groups_user SET cdate = '$date', completed='C' WHERE id='$guserid'";
					$this->query_util->query_update($this->db,$query_str,null);
				}else{
					$date		= null;
					$query_str	= "UPDATE l_groups_user SET cdate = '$date', completed='N' WHERE id='$guserid'";
					$this->query_util->query_update($this->db,$query_str,null);
				}
			}
		}		
		return $array;
	}

	function select_groups_user_byuid($form){
		
		 $param[0] = $userid = $form->getid(); 
		
		$query_str1 = "SELECT user_id, gid, gname, fid, fname, date_format(cdate,'%m/%d/%Y'), completed FROM l_groups_user WHERE user_id = '$userid'";

		$result = $this->query_util->query_result($this->db,$query_str1,null);
		
		$array = array();
		if ($result) {
			$i=0;
			foreach ($result as $row) {
				$form = new cuserform;	
				$form->setid($row[0]);
				$form->setgid($row[1]);
				$form->setgname($row[2]);
				$form->setfid($row[3]);
				$form->setfname($row[4]);
				$form->setcdate($row[5]);
				$form->setcompleted($row[6]);
				$array[$i++] = $form;
			}
		}
		
		return $array;
	}

	function insert_group_user ($form){
		
		$param[0] = md5(uniqid(rand(), true));
		$param[1] = $user_id = $form->getid();
		$param[2] = $gid = $form->getgid();		
		$param[3] = $form->getgname();
		$param[4] = $fid = $form->getfid();
		$param[5] = $form->getfname();
		$query_str1 = "SELECT * FROM l_groups_user WHERE user_id = '$user_id' and gid = '$gid' and fid = '$fid'";
		$result = $this->query_util->query_result($this->db,$query_str1,null);
		if (!$result){
			$query_str = "INSERT INTO l_groups_user(id, user_id, gid, gname, fid, fname) VALUES(?,?,?,?,?,?)";
			$this->query_util->query_update($this->db,$query_str,$param);
		}
		
	}

	function delete_groups_user_byuid($userid, $gid){
		
		$param[0] = $userid; 
		$param[1] = $gid; 
		$query_str1 = "DELETE FROM l_groups_user WHERE user_id = ? and gid = ?";
		$this->query_util->query_update($this->db,$query_str1,$param);
	}

	function update_l_groups_user($userid){
		$total_exam = 0;
		$param[0] = $userid; 
		$score = 70;
		$query_str1 = "SELECT gu.id, g.all_tutorial_id, F.score FROM l_groups g INNER JOIN l_groups_user gu ON gu.gid = g.id INNER JOIN l_cfacility F ON F.id = gu.fid WHERE gu.user_id = ?";

		$result = $this->query_util->query_result($this->db,$query_str1,$param);
		$array = array();
		if ($result) {
			$i=0; $str = '';
			foreach ($result as $row) {	
				$guserid		= $row[0];
				$score			= $row[2];
				$length			= strlen($row[1]);
				$total_tutorial = count(explode("|", $row[1])) - 1;
				$str			= " WHERE tutorialid IN ('";
				$str		   .= str_replace("|","','", substr($row[1],0, $length -1));
				$str           .= "')";
				if ($row[1]){
					$query_str	= "SELECT tutorialid, mark, cdate FROM l_result $str AND mark >= $score  AND uid = '$userid'  order by cdate DESC";
					$result1	= $this->query_util->query_result($this->db,$query_str,null);
					$total_exam = count($result1);
				}
				
				if ($row[1] && $total_exam && $total_exam >= $total_tutorial){
					$date		= (isset($result1[0]["cdate"]) && $result1[0]["cdate"]!="") ? $result1[0]["cdate"] : date("Y-m-d");
					$query_str	= "UPDATE l_groups_user SET cdate = '$date', completed='C' WHERE id='$guserid'";
					$this->query_util->query_update($this->db,$query_str,null);
				}else{
					$datestr		= "cdate = NULL";
					$query_str	= "UPDATE l_groups_user SET $datestr , completed='N' WHERE id='$guserid'";
					$this->query_util->query_update($this->db,$query_str,null);
				}
			}
		}		
		return $array;
	}
	
}
?>