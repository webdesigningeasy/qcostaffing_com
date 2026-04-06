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
		$query_str = "UPDATE login SET userid=?, password=?, company=?,email=?,phone=?,fax=? WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param);		
		return $id;	
	}

	function update_profile_new() {

		$id				= ($_POST["id"]) ? $_POST["id"] : "";
		$user_name		= ($_POST["user_name"]) ? $_POST["user_name"] : "";
		$password		= ($_POST["password"]) ? $_POST["password"] : "";
		$company		= ($_POST["company"]) ? $_POST["company"] : "";
		$email			= ($_POST["email"]) ? $_POST["email"] : "";
		$skill_email	= ($_POST["skill_email"]) ? $_POST["skill_email"] : "";
		$app_email		= ($_POST["app_email"]) ? $_POST["app_email"] : "";
		$phone			= ($_POST["phone"]) ? $_POST["phone"] : "";
		$fax			= ($_POST["fax"]) ? $_POST["fax"] : "";

		$param[0] = $user_name;
		$param[1] = $password;
		$param[2] = $company;
		$param[3] = $email;
		$param[4]= $phone;
		$param[5]= $fax;
		$param[6]= $skill_email;
		$param[7]= $app_email;
		$param[8] = $id; 		
		$query_str = "UPDATE login SET userid=?, password=?, company=?, email=?, phone=?, fax=?, skill_email=?, app_email=? WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param);		
		return $id;	
	}     
   
	

	function view_profile($profile_dto){ 		

		$param[0]=$profile_dto->get_id();		
		$query_str = "SELECT id,userid,password,company,email,phone,fax FROM login  where id=?";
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

	function view_profile_new(){ 		

		$param[0]	= $user_id = $_SESSION['userid'];		
		$query_str	= "SELECT id, userid, password, company, email, phone, fax, skill_email, app_email FROM login  WHERE id=?";
		$result		= $this->query_util->query_result($this->db, $query_str, $param);			
		return $result;	
	}

	function get_email(){ 		
		
		$query_str = "SELECT email, phone, skill_email, app_email FROM login ";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
		return $result[0];	
	}

	function get_list_document(){
		$array = array();
		if (isset($_REQUEST["disciplines"])){
			$disciplines_str = implode("','", $_REQUEST["disciplines"]);
			$query_str = "SELECT id, file_name FROM document where data_type in ('$disciplines_str') GROUP BY file_name ";
			$array = $this->query_util->query_result($this->db,$query_str,null);  
		}
		return $array;	
	}

	function get_list_document_new($disciplines_array){
		$array = array();
		if ($disciplines_array && is_array($disciplines_array)){
			$disciplines_str = implode("','", $disciplines_array);
			$query_str = "SELECT id, file_name FROM document where data_type in ('$disciplines_str') GROUP BY file_name ";
			$array = $this->query_util->query_result($this->db,$query_str,null);  
		}
		return $array;	
	}


	function get_nurse_mail(){
		$array = array();
		$last_date =  date("Y-m-d", mktime (0,0,0,date("m"),date("d")-1,date("Y")));
		$last_week =  date("Y-m-d", mktime (0,0,0,date("m"),date("d")-7,date("Y")));
		$query_str = "SELECT userid, email FROM `nurses` WHERE `createddate` <= '$last_date' and `createddate` >= '$last_week'";
		$array = $this->query_util->query_result($this->db,$query_str,null);
		return $array;	
	}

 }
?>