<?
class profileservice{

	var $db;
	var $query_util;
	
	function profileservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}  
  
	function update_profile($profile_dto) {		
		$user_name=$profile_dto->get_user_name();
		$password=$profile_dto->get_password();
		$company=$profile_dto->get_company();		
		$email=$profile_dto->get_email();	
		$phone=$profile_dto->get_phone();
		$fax=$profile_dto->get_fax();
		$id=$profile_dto->get_id(); 		
		$param[0] = $user_name;
		$param[1] = $password;
		$param[2] = $company;
		$param[3] = $email;
		$param[4]= $phone;
		$param[5]= $fax;
		$param[6] = $id; 		
		$query_str = "UPDATE l_login SET userid=?, password=?, company=?,email=?,phone=?,fax=? WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param);		
		return $id;	
	}     
   
	

	function view_profile($profile_dto){ 		

		$param[0]=$profile_dto->get_id();		
		$query_str = "SELECT id,userid,password,company,email,phone,fax FROM l_login  where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
					$id=$row[0];
					$user_name=$row[1];
					$password=$row[2];
					$company=$row[3];
					$email=$row[4];
					$phone=$row[5];
					$fax=$row[6];
					$profile_dto->set_id($id);
					$profile_dto->set_user_name($user_name);
					$profile_dto->set_password($password);
					$profile_dto->set_company($company);
					$profile_dto->set_email($email);
					$profile_dto->set_phone($phone);
					$profile_dto->set_fax($fax);
				}
			
		  }		
		return $profile_dto;	
	}

	function get_email(){ 		
		
		$query_str = "SELECT email, phone FROM l_login ";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
		return $result[0];	
	}

 }
?>