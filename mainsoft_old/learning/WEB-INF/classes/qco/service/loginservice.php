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
		
		$query_str = "SELECT id, userid FROM l_login WHERE userid=? AND password=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		if ($result) {
			foreach ($result as $row) {					
				$login_dto->set_id($row[0]);
				$login_dto->set_user_id($row[1]);
			}
		}		
		return $login_dto;
	}

	function login_check_facility() { 	
		
		$param[0] = $_REQUEST['userid'];
		$param[1] = $_REQUEST['password1'];

		$query_str = "SELECT id,fname,lname,userid,email,admin,main_admin,super_admin,code FROM l_cuser WHERE userid=? AND password1=? and active='Y' and (main_admin='Y' OR super_admin='Y')";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		$array = array();
		if ($result) {
			foreach ($result as $row) {					
				$array['id']			= $_SESSION['facility_admin_id']			= $row[0];
				$array['fname']			= $_SESSION['facility_admin_fname']			= $row[1];
				$array['lname']			= $_SESSION['facility_admin_lname']			= $row[2];
				$array['userid']		= $_SESSION['facility_admin_userid']		= $row[3];
				$array['email']			= $_SESSION['facility_admin_email']			= $row[4];
				$array['admin']			= $_SESSION['facility_admin_admin']			= $row[4];
				$array['main_admin']	= $_SESSION['facility_admin_main_admin']	= $row[6];
				$array['super_admin']	= $_SESSION['facility_admin_super_admin']	= $row[7];
										  $_SESSION['facility_code_id']				= $row[8];
			}
		}		
		return $array;
	}



	function login_info($login_dto) { 	
		$query_str = "SELECT * FROM l_login";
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