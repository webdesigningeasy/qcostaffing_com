<?
class importservice{

	var $db;
	var $query_util;
	
	function importservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}

	function set_array() {
		
		$file		= "../temp/".$_FILES['file']['name'];
		$tmp_name	= $_FILES['file']['tmp_name'];
		@move_uploaded_file($tmp_name, $file);
		
		$i=0;
		$handle = fopen($file, 'r');
		$array  = array();
		while(($data = fgetcsv($handle, 1000, ",")) !== false){	
			if ($i > 0){
				$array[] = $data;
			}
			$i++;
		}
		fclose($handle);
		
		return $array;
	}

	function insert_user($array){
		$id = md5(uniqid(rand(),true));
		$param[0] = $user_id			= $id;
		$param[1] = $fname			= $array[0];	//fname
		$param[2] = $lname			= $array[1];	//lname
		$param[3] = $userid			= $array[2];	//userid
		$param[4] = $password1		= $array[3];	//password1
		$param[5] = $email			= $array[4];	//email
		$param[6] = $code			= $this->facilityid_by_code($array[5]);	//code	
		$param[7] = $super_admin	= strtoupper($array[6]);	//super_admin
		$param[8] = $main_admin		= strtoupper($array[7]);	//main_admin
		$param[9] = $admin			= strtoupper($array[8]);	//Report admin
		$param[10] = $active		= strtoupper($array[9]);	//active
		$param[11] = $exel_id		= $array[10];	//exel_id
		$param[12] = $cdate			= date("Y-m-d");
		$group	  = $array[11];	//Assign Group
		
		$result = $this->check_exel_id("l_cuser", $exel_id);
		if ($exel_id && $result){
			
			$query_str = "UPDATE l_cuser SET fname = '$fname', lname = '$lname', userid = '$userid', password1 = '$password1', email = '$email', code =  '$code', active = '$active', admin = '$admin', main_admin = '$main_admin', super_admin = '$super_admin' WHERE exel_id = '$exel_id'";
			$user_id	= $result[0][0];
			$this->query_util->query_update($this->db,$query_str,null);			
			$this->delete_group_by_uid($user_id);
			$this->delete_cuser_cfacility($user_id);
			$this->assign_group_by_uid($user_id, $group);
		}else{
			$query_str = "INSERT INTO l_cuser(id,fname,lname,userid,password1,email,code,super_admin,main_admin,admin,active,exel_id,cdate) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
			$this->assign_group_by_uid($user_id, $group);
			$this->query_util->query_update($this->db,$query_str,$param);
		}
		$code_array = explode("|", $code);
		for ($i=0; $i<count($code_array); $i++){
			$this->cuser_cfacility ($user_id, $code_array[$i]);
		}
	}

	function facilityid_by_code($code_str){
		$code_array = explode(",", $code_str);
		$str		= '';
		$array		= array();
		for ($i=0; $i<count($code_array); $i++){
			$code = trim($code_array[$i]);
			$query_str	= "SELECT id, code FROM l_cfacility WHERE code = '$code'";
			$result		= $this->query_util->query_result($this->db,$query_str,null);
			$str		.= $result[0][0]."|";
		}
		$str =  substr($str, 0, strlen($str)-1);
		return $str;
	}

	function check_exel_id($table, $exel_id){
		$result		= array();
		$query_str	= "SELECT * FROM $table WHERE exel_id = '$exel_id' limit 0,1";
		$result		= $this->query_util->query_result($this->db,$query_str,null);
		return $result;
	}

	function delete_group_by_uid($user_id){
		$query_str	= "DELETE FROM l_groups_user WHERE user_id = '$user_id'";
		$this->query_util->query_update($this->db,$query_str,null);
	}

	function assign_group_by_uid($user_id, $group_str){
		$group_array = explode(",", $group_str);
		for ($i=0; $i<count($group_array); $i++){
			$group = trim($group_array[$i]);
			$query_str	= "select g.id, g.name, f.id, f.name from l_groups g inner join l_cfacility f on f.id = g.fid where g.name = '$group'";
			$result		= $this->query_util->query_result($this->db,$query_str,null);
			if ($result){
				$param[0] = md5(uniqid(rand(),true));
				$param[1] = $user_id;
				$param[2] = $result[0][0];
				$param[3] = $result[0][1];
				$param[4] = $result[0][2];
				$param[5] = $result[0][3];

				$query_str1	= "INSERT INTO l_groups_user (id, user_id, gid, gname, fid, fname) VALUES(?,?,?,?,?,?)";
				$this->query_util->query_update($this->db,$query_str1,$param);
			}
		}
	}

	function cuser_cfacility ($userid, $fid){
		
		$param[0] = md5(uniqid(rand(), true));
		$param[1] = $userid;
		$param[2] = $fid;

		$query_str = "INSERT INTO l_cuser_cfacility (id, cuser_id, fid ) VALUES(?,?,?)";
		$this->query_util->query_update($this->db,$query_str,$param);
		
	}

	function delete_cuser_cfacility ($user_id){
		
		$query_str = "DELETE FROM l_cuser_cfacility WHERE cuser_id = '$user_id'";
		$this->query_util->query_update($this->db,$query_str,null);
		
	}

 }
?>