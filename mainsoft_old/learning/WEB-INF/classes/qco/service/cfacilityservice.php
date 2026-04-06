<?
include_once "cfacilityform.php";
class cfacilityservice{

	var $db;
	var $query_util;
	
	function cfacilityservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}

	function insert($form) {
		if ($form->getprint() == '')
			$print = 'N';
		else
			$print = $form->getprint();

			$id = md5(uniqid(rand(),true));
			$param[0] = $id;
			$param[1] = $form->getname();
			$param[2] = $form->getaddress1();
			$param[3] = $form->getaddress2();
			$param[4] = $form->getcity();
			$param[5] = $form->getstate();
			$param[6] = $form->getzipcode();
			$param[7] = $form->gettype_facility();
			$param[8] = $form->getcontact();
			$param[9] = $form->getphone();
			$param[10] = $form->getemail();
			$param[11] = date("Y-m-d");
			$param[12] = $form->getcode();
			$param[13] = $form->getlogo();
			$param[14] = $form->getall_department();
			$param[15] = $form->getall_unit();
			$param[16] = $form->getall_type();
			$param[17] = $form->getall_job();
			$param[18] = $form->getmsg1();
			$param[19] = $form->getmsg2();
			$param[20] = $form->getmsg3();			
			$param[21] = $form->getscore();
			$param[22] = $print;
			$param[23] = $form->getmsg4();
			$param[24] = $form->getmsg5();

			$query_str = "INSERT INTO l_cfacility(id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email,created_date,code,logo,department, unit,type,job, msg1, msg2, msg3, score, print, msg4, msg5) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
			
			$this->query_util->query_update($this->db,$query_str,$param);
			
			$all_tutorial = $form->getall_tutorial();
			$all_tutorial_exp = explode("|", $all_tutorial);

			for ($i=0; $i<count($all_tutorial_exp); $i++){
				$tutorial_array = explode("~", $all_tutorial_exp[$i]);
				if (isset($tutorial_array[1])){
					$ctutorial_id	= $tutorial_array[0];
					$tutorial_name	= $tutorial_array[1];
					$this->assign_tutorial($id, $ctutorial_id, $tutorial_name);
				}
			}
	}


	function check($form) {
		
		$param[0] = $form->getcode();
		$query_str = "SELECT id, name, code FROM l_cfacility where code=?";
		
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		return $result;
	}

	function select($form){
		$where = '';
		if (isset($_REQUEST['fsearch']) && $_REQUEST['fsearch']!=''){
			$fsearch = $_REQUEST['fsearch'];
			$where = " WHERE (name LIKE '%$fsearch%' ||  code = '$fsearch') ";
		}

		$query_str = "SELECT id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email,code,logo, msg1, msg2, msg3, score, print, msg4, msg5 FROM l_cfacility $where order by created_date desc";

		if (isset($_SESSION['facility_admin_id']) && $_SESSION['facility_admin_id']!=''){
			$facility_admin_id = $_SESSION['facility_admin_id'];
			
			if ($where) $where = " AND  (cf.name LIKE '%$fsearch%' ||  cf.code = '$fsearch') ";
			$query_str = "SELECT cf.id, cf.name, cf.address1, cf.address2, cf.city, cf.state, cf.zipcode, cf.type_facility, cf.contact, cf.phone, cf.email, cf.code, cf.logo, cf.msg1, cf.msg2, cf.msg3, cf.score, cf.print, cf.msg4, cf.msg5 FROM l_cfacility cf LEFT JOIN l_cuser_cfacility cu ON cu.fid = cf.id WHERE cu.cuser_id = '$facility_admin_id' $where ORDER BY created_date desc";
		}
		
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
		$array = array();
	   	if($result){ 
			$i=0;
			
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
			$form->setmsg1($row[13]);
			$form->setmsg2($row[14]);
			$form->setmsg3($row[15]);
			$form->setscore($row[16]);
			$form->setprint($row[17]);
			$form->setmsg4($row[18]);
			$form->setmsg5($row[19]);
			$array[$i++]=$form;
				//unset($form);
			}
			
		}		
		return $array;	
	}
 
   
	function  delete($form){

		$id=$form->getid();	
		
		/*$query_str = "SELECT * from ctutorial  WHERE cid = '$id'";
		$result = $this->query_util->query_result($this->db,$query_str,null); 
		
		if ($result)
		foreach ($result as $row){
			$this->deletion("quiz", "tutorialid", $row[0]);
			$this->deletion("ctutorial", "id", $row[0]);
		}*/
		
		$query_str = "DELETE FROM  l_cfacility  WHERE id= '$id'";
		$this->query_util->query_update($this->db,$query_str,null);

	}

	function  deletion($table, $id, $value){		

		$query_str = "DELETE FROM  $table  WHERE $id = '$value'";
		$this->query_util->query_update($this->db,$query_str,null); 
	}
	
	function  update($form){
		if ($form->getprint() == '')
			$print = 'N';
		else
			$print = $form->getprint();
		
		$param[0] = $form->getname();
		$param[1] = $form->getaddress1();
		$param[2] = $form->getaddress2();
		$param[3] = $form->getcity();
		$param[4] = $form->getstate();
		$param[5] = $form->getzipcode();
		$param[6] = $form->gettype_facility();
		$param[7] = $form->getcontact();
		$param[8] = $form->getphone();
		$param[9] = $form->getemail();
		$param[10] = $form->getcode();
		$param[11] = $form->getlogo();
		$param[12] = $form->getall_department();
		$param[13] = $form->getall_unit();
		$param[14] = $form->getall_type();
		$param[15] = $form->getall_job();
		$param[16] = $form->getmsg1();
		$param[17] = $form->getmsg2();
		$param[18] = $form->getmsg3();
		$param[19] = $form->getscore();
		$param[20] = $print;
		$param[21] = $form->getmsg4();
		$param[22] = $form->getmsg5();
		$param[23] = $id = $form->getid();

		$query_str = "UPDATE l_cfacility  SET name = ?, address1 = ?, address2 = ?, city = ?, state = ?, zipcode = ?, type_facility = ?, contact = ?, phone = ?, email = ?, code = ?, logo = ?, department = ?, unit = ?, type = ?, job = ?, msg1 = ?, msg2 = ?, msg3 = ?, score = ?, print = ?, msg4 = ?, msg5 = ? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param);

		$this->deletion("l_assign_ctutorial", "facility_id", $id);

		$all_tutorial = $form->getall_tutorial();
		$all_tutorial_exp = explode("|", $all_tutorial);
		
		for ($i=0; $i<count($all_tutorial_exp); $i++){
			$tutorial_array = explode("~", $all_tutorial_exp[$i]);
			if (isset($tutorial_array[1])){
				$ctutorial_id	= $tutorial_array[0];
				$tutorial_name	= $tutorial_array[1];
				$this->assign_tutorial($id, $ctutorial_id, $tutorial_name);
			}
		}
	}
	


	function select_by_id($form){
		
		$param[0] = $facility_id = $form->getid();
		
		$query_str = "SELECT id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email,code,logo, department, unit,type,job, msg1, msg2, msg3, score, print, msg4, msg5 FROM l_cfacility where id=?";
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
				$form->setall_tutorial($this->select_assign_ctutorial_fid($facility_id));
				$form->setmsg1($row[17]);
				$form->setmsg2($row[18]);
				$form->setmsg3($row[19]);
				$form->setscore($row[20]);
				$form->setprint($row[21]);
				$form->setmsg4($row[22]);
				$form->setmsg5($row[23]);
			}
			
		}		
		return $form;	
	}

	function select_category($form){
		
		$array=array();
		
		$query_str = "SELECT id, name FROM l_category order by name";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
				$form = new cfacilityform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$array[$i++]=$form;
			}
			
		}		
		return $array;	
	}

	function select_groups($form){
		
		$array=array();
		
		$query_str = "SELECT id, name FROM l_groups order by name";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
				$form = new cfacilityform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$array[$i++]=$form;
			}
			
		}		
		return $array;	
	}

	function select_tutorial_by_cid($id) {
		
		$array=array();
		$query_str = "SELECT id, title, active FROM l_ctutorial WHERE cid = '$id' AND active = 'Y'";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {
				$array['id'][$i]			= $row[0];
				$array['title'][$i]			= $row[1];
				$array['active'][$i]		= $row[2];
				$i++;
			}
		}		
		return $array;
	}


	### Assignment

	function assign_tutorial($facility_id, $ctutorial_id, $tutorial_name) {
		
		$param[0] = md5(uniqid(rand(),true));
		$param[1] = $facility_id;
		$param[2] = $ctutorial_id;
		$param[3] = $tutorial_name;

		$query_str = "INSERT INTO l_assign_ctutorial (id, facility_id, ctutorial_id, tutorial_name) VALUES (?,?,?,?)";		
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function check_max_15_tutorial($facility_id, $group_id) {
		
		$param[0] = $facility_id;
		$param[1] = $group_id;

		$query_str = "SELECT count(id), count(id) FROM l_assign_ctutorial WHERE facility_id=? and group_id = ?";		
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		return $result[0][0];
	}

	function select_assign_ctutorial_fid($facility_id) {
		
		$param[0] = $facility_id;
		$array = array();
		$query_str = "SELECT id, facility_id, ctutorial_id, tutorial_name FROM l_assign_ctutorial WHERE facility_id = ? order by tutorial_name ";		
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$array['id'][$i]			= $row[0];
				$array['facility_id'][$i]	= $row[1];
				$array['ctutorial_id'][$i]	= $row[2];
				$array['tutorial_name'][$i]	= $row[3];
				$i++;
			}
		}		
		return $array;
	}

	function delete_bygroup($id) {
		
		$param[0] = $id;
		
		$query_str = "DELETE  FROM l_assign_ctutorial WHERE group_id = ?";		
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function delete_assign_tutorial_by_fidgroupid($fid, $groups_id) {
		
		$param[0] = $fid;
		$param[1] = $groups_id;
		
		$query_str = "DELETE  FROM l_assign_ctutorial WHERE facility_id = ? AND group_id = ?";		
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_assign_bygroup_and_fid($fid, $group_id) {
		
		$param[0] = $fid;
		$param[1] = $group_id;

		$array = array();
		$query_str = "SELECT c.cid, a.ctutorial_id FROM l_ctutorial c LEFT JOIN l_assign_ctutorial a ON a.ctutorial_id=c.id WHERE a.facility_id = ? AND a.group_id = ? AND c.active = 'Y'";
		$result = $this->query_util->query_result($this->db,$query_str,$param);

		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$array['category'][$i] = $row[0];

				$_REQUEST['ctutorial_id'][]	= $row[1];
				$array['ctutorial_id'][$i]	= $row[1];
				$i++;
			}
		}		
		return $array;
	}

	function update_assign_byfid($id) {
		$param[0] = $id;
		$query_str = "UPDATE l_assign_ctutorial SET facility_id = ? WHERE facility_id = 'N'";			
		$this->query_util->query_update($this->db,$query_str,$param);
	}

 }
?>