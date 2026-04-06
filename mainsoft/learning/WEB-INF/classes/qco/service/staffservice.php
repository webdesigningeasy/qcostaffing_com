<?php
include_once 'scheduleform.php';
class staffservice{

	var $db;
	var $query_util;
	
	function staffservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}  


	//return true if successfully created an account other wise false

	function select_staff() { 	
		include_once "staffdto.php";

		$staff_array=array();
		$query_str = "SELECT * FROM l_staff order by orderby";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$staff_dto = new staffdto();
				$staff_dto->set_id($row[0]);
				$staff_dto->set_title($row[1]);
				$staff_dto->set_description($row[2]);
				$staff_array[$i++]=$staff_dto;
				unset($staff_dto);
			}
		}		
		return $staff_array;
	}

	function insert_staff($staff_dto){
		$param[0] = $staff_dto->get_id();
		$param[1] = $staff_dto->get_title();
		$param[2] = $staff_dto->get_description(); 

		$query_str = "INSERT INTO l_staff (id, title, description) VALUES(?,?,?)";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function update_staff($staff_dto){
		$param[0] = $staff_dto->get_title();
		$param[1] = $staff_dto->get_description(); 
		$param[2] = $staff_dto->get_id();
		$query_str = "UPDATE l_staff SET title=?, description=? where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function delete_staff($staff_dto){
		$param[0] = $staff_dto->get_id();
		$query_str = "DELETE from l_staff where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_staff_byid($staff_dto){
		$param[0] = $staff_dto->get_id();

		$query_str = "SELECT * FROM l_staff where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		if ($result) {
			foreach ($result as $row) {	
				$staff_dto = new staffdto();
				$staff_dto->set_id($row[0]);
				$staff_dto->set_title($row[1]);
				$staff_dto->set_description($row[2]);
			}
		}		
		return $staff_dto;
	}



	


}
?>