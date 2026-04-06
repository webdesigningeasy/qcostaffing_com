<?
include_once 'groupform.php';
class group_service{

	var $db;
	var $query_util;
	
	function group_service($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}
	/* id, name, department, unit, type, job, all_department, all_unit, all_type, all_job */

	function insert($form) {

		$param[0] = $form->getid();
		$param[1] = $form->getname();
		$param[2] = implode("|", $form->getdepartment());
		$param[3] = implode("|", $form->getunit());
		$param[4] = implode("|", $form->gettype());
		$param[5] = implode("|", $form->getjob());
		$param[6] = $form->getall_department();
		$param[7] = $form->getall_unit();
		$param[8] = $form->getall_type();
		$param[9] = $form->getall_job();

		$query_str = "INSERT INTO groups (id, name, department, unit, type, job, all_department, all_unit, all_type, all_job) VALUES (?,?,?,?,?,?,?,?,?,?)";

		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select($form){
		
		$array=array();
		
		$query_str = "SELECT id, name FROM groups order by name";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
				$form = new groupform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$array[$i++]=$form;
			}
			
		}		
		return $array;	
	}
 
   
	function  delete($form){

		$id=$form->getid();	
		
		
		$query_str = "DELETE FROM  groups  WHERE id= '$id'";
		$this->query_util->query_update($this->db,$query_str,null);

	}
	
	function  update($form){

		$param[0] = $form->getname();
		$param[1] = implode("|", $form->getdepartment());
		$param[2] = implode("|", $form->getunit());
		$param[3] = implode("|", $form->gettype());
		$param[4] = implode("|", $form->getjob());
		$param[5] = $form->getall_department();
		$param[6] = $form->getall_unit();
		$param[7] = $form->getall_type();
		$param[8] = $form->getall_job();
		$param[9] = $form->getid();

		$query_str = "UPDATE groups  SET name=?, department=?, unit=?, type=?, job=?, all_department=?, all_unit=?, all_type=?, all_job=? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}
	


	function select_by_id($form){
		
		$param[0] = $form->getid();
		
		$query_str = "SELECT id, name, department, unit, type, job, all_department, all_unit, all_type, all_job FROM groups where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$form = new groupform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$form->setdepartment($row[2]);
				$form->setunit($row[3]);
				$form->settype($row[4]);
				$form->setjob($row[5]);
				$form->setall_department($row[6]);
				$form->setall_unit($row[7]);
				$form->setall_type($row[8]);
				$form->setall_job($row[9]);
			}
			
		}		
		return $form;	
	}

 }
?>