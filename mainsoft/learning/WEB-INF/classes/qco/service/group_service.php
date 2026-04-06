<?
include_once 'groupform.php';
class group_service{

	var $db;
	var $query_util;
	
	function group_service($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}
	/* id, name, department, unit, type, job, all_department, all_unit, all_type, all_job, all_tutorial, all_tutorial_id, fid */

	function insert($form) {

		$param[0] = $form->getid();
		$param[1] = $form->getname();
		/*
		$param[2] = implode("|", $form->getdepartment());
		$param[3] = implode("|", $form->getunit());
		$param[4] = implode("|", $form->gettype());
		$param[5] = implode("|", $form->getjob());
		*/
		$param[2] = $form->getall_department();
		$param[3] = $form->getall_unit();
		$param[4] = $form->getall_type();
		$param[5] = $form->getall_job();
		$param[6] = $form->getall_tutorial();
		$param[7] = $form->getall_tutorial_id();
		$param[8] = $form->getfid();

		$query_str = "INSERT INTO l_groups (id, name, all_department, all_unit, all_type, all_job, all_tutorial, all_tutorial_id, fid) VALUES (?,?,?,?,?,?,?,?,?)";

		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select($form){
		$param[0] = $form->getfid();
		$array=array();
		
		$query_str = "SELECT id, name, fid FROM l_groups where fid = ? order by name";
		$result = $this->query_util->query_result($this->db,$query_str, $param);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
				$form = new groupform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$form->setfid($row[2]);
				$array[$i++]=$form;
			}
			
		}		
		return $array;	
	}
 
   
	function  delete($form){

		$id=$form->getid();	
		
		
		$query_str = "DELETE FROM  l_groups  WHERE id= '$id'";
		$this->query_util->query_update($this->db,$query_str,null);

	}
	
	function  update($form){

		$param[0] = $form->getname();
		/*
		$param[1] = implode("|", $form->getdepartment());
		$param[2] = implode("|", $form->getunit());
		$param[3] = implode("|", $form->gettype());
		$param[4] = implode("|", $form->getjob());
		*/
		$param[1] = $form->getall_department();
		$param[2] = $form->getall_unit();
		$param[3] = $form->getall_type();
		$param[4] = $form->getall_job();
		$param[5] = $form->getall_tutorial();
		$param[6] = $form->getall_tutorial_id();
		$param[7] = $form->getfid();
		$param[8] = $form->getid();

		$query_str = "UPDATE l_groups  SET name=?, all_department=?, all_unit=?, all_type=?, all_job=?, all_tutorial=?, all_tutorial_id=?, fid=? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}
	


	function select_by_id($form){
		
		$param[0] = $form->getid();
		
		$query_str = "SELECT id, name, all_department, all_unit, all_type, all_job, all_tutorial, all_tutorial_id, fid FROM l_groups where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$form = new groupform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$form->setall_department($row[2]);
				$form->setall_unit($row[3]);
				$form->setall_type($row[4]);
				$form->setall_job($row[5]);
				$form->setall_tutorial($row[6]);
				$form->setall_tutorial_id($row[7]);
				$form->setfid($row[8]);
			}
			
		}		
		return $form;	
	}

	####################  facility work ##

	function select_facility_by_id($form){
		
		$param[0] = $facility_id = $form->getfid();
		
		$query_str = "SELECT id, department, unit, type, job FROM l_cfacility where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$form = new groupform;
				$form->setfid($row[0]);
				$form->setall_department($row[1]);
				$form->setall_unit($row[2]);
				$form->setall_type($row[3]);
				$form->setall_job($row[4]);
				$form->setall_tutorial($this->select_assign_ctutorial_fid($facility_id));			
			}
			
		}		
		return $form;	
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

 }
?>