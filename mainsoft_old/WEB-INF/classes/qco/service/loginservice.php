<?php
class loginservice{

	var $db;
	var $query_util;
	
	function loginservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}  


	//return true if successfully created an account other wise false

	function login_check($login_dto) { 	
		
		$param[0] = $login_dto->get_user_id();
		$param[1] = $login_dto->get_password();			
		
		$query_str = "SELECT id,userid FROM login WHERE userid=? AND password=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		if ($result) {
			foreach ($result as $row) {					
				$login_dto->set_id($row[0]);
				$login_dto->set_user_id($row[1]);
			}
		}		
		return $login_dto;
	}



	function login_info($login_dto) { 	
		$query_str = "SELECT * FROM login";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		$login_array=array();
		$i=0;
		if ($result) {
			foreach ($result as $row) {					
				$login_dto->set_id($row[0]);
				$login_dto->set_user_id($row[1]);
				$login_dto->set_password($row[2]);
				$login_dto->set_company($row[3]);
				$login_dto->set_email($row[4]);
				$login_dto->set_phone($row[5]);
				$login_dto->set_fax($row[6]);
				$login_array[$i++]=$login_dto;
			}
		}		
		return $login_array;
	}


}
?>