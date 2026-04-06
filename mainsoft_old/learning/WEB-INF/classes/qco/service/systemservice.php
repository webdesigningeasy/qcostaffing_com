<?
include_once 'systemform.php';
class systemservice{

	var $db;
	var $query_util;
	
	function systemservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}

	function insert($form) {
			$id = md5(uniqid(rand(),true));
			$param[0] = $id;
			$param[1] = $form->getname();
			$param[2] = $form->getsid();
			$param[3] = $form->getaddress1();
			$param[4] = $form->getaddress2();
			$param[5] = $form->getcontact();
			$param[6] = $form->getphone();

			$query_str = "INSERT INTO l_system(id,name,sid,address1,address2,contact,phone) VALUES (?,?,?,?,?,?,?)";			
			$this->query_util->query_update($this->db,$query_str,$param);
			
			$all_facility = $form->getall_facility();
			$all_facility_exp = explode("|", $all_facility);

			for ($i=0; $i<count($all_facility_exp); $i++){
				$facility_array = explode("~", $all_facility_exp[$i]);
				if (isset($facility_array[1])){
					$fid	= $facility_array[0];
					$fname	= $facility_array[1];
					$this->assign_system_facility($id, $fid, $fname);
				}
			}
	}


	function check($form) {
		
		$param[0] = $form->getsid();
		$query_str = "SELECT id, name, sid FROM l_system where sid=?";
		
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		return $result;
	}

	function select_cfacility($form){
		
		$array=array();
		
		$query_str = "SELECT id,name FROM l_cfacility order by created_date desc";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
			$form = new systemform;	
			$form->setid($row[0]);
			$form->setname($row[1]);
			$array[$i++]=$form;
				//unset($form);
			}
			
		}		
		return $array;	
	}

	function select($form){
		
		$array=array();
		
		$query_str = "SELECT id,name,sid,contact,phone FROM l_system order by name";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
			$form = new systemform;		
			$form->setid($row[0]);
			$form->setname($row[1]);
			$form->setsid($row[2]);
			$form->setcontact($row[3]);
			$form->setphone($row[4]);
			$array[$i++]=$form;
				
			}
			
		}		
		return $array;	
	}
 
   
	function  delete($form){

		$id=$form->getid();	
		$this->deletion("l_system", "id", $id);
		$this->deletion("l_system_facility", "sid", $id);
	}

	function  deletion($table, $id, $value){		

		$query_str = "DELETE FROM  $table  WHERE $id = '$value'";
		$this->query_util->query_update($this->db,$query_str,null); 
	}
	
	function  update($form){

		
		$param[0] = $form->getname();
		$param[1] = $form->getsid();
		$param[2] = $form->getaddress1();
		$param[3] = $form->getaddress2();
		$param[4] = $form->getcontact();
		$param[5] = $form->getphone();
		$param[6] = $id = $form->getid();

		$query_str = "UPDATE l_system  SET name = ?, sid = ?, address1 = ?, address2 = ?, contact = ?, phone = ? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param);

		$this->deletion("l_system_facility", "sid", $id);

		$all_facility = $form->getall_facility();
		$all_facility_exp = explode("|", $all_facility);

		for ($i=0; $i<count($all_facility_exp); $i++){
			$facility_array = explode("~", $all_facility_exp[$i]);
			if (isset($facility_array[1])){
				$fid	= $facility_array[0];
				$fname	= $facility_array[1];
				$this->assign_system_facility($id, $fid, $fname);
			}
		}
	}
	


	function select_by_id($form){
		
		$param[0] = $sid = $form->getid();
		
		$query_str = "SELECT id,name,sid,address1,address2,contact,phone FROM l_system where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$form = new systemform;	
				$form->setid($row[0]);
				$form->setname($row[1]);
				$form->setsid($row[2]);
				$form->setaddress1($row[3]);
				$form->setaddress2($row[4]);
				$form->setcontact($row[5]);
				$form->setphone($row[6]);
				$form->setall_facility($this->select_system_facility_sid($sid));
			
			}
			
		}		
		return $form;	
	}

	### Assignment

	function assign_system_facility($sid, $fid, $fname) {
		
		$param[0] = md5(uniqid(rand(),true));
		$param[1] = $sid;
		$param[2] = $fid;
		$param[3] = $fname;

		$query_str = "INSERT INTO l_system_facility (id, sid, fid, fname) VALUES (?,?,?,?)";		
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_system_facility_sid($facility_id) {
		
		$param[0] = $facility_id;
		$array = array();
		$query_str = "SELECT id, sid, fid, fname FROM l_system_facility WHERE sid = ? order by fname ";		
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$array['fid'][$i]	= $row[2];
				$array['fname'][$i]	= $row[3];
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
		$query_str = "SELECT c.cid, a.ctutorial_id FROM l_ctutorial c LEFT JOIN l_assign_ctutorial a ON a.ctutorial_id=c.id WHERE a.facility_id = ? AND a.group_id = ?";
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