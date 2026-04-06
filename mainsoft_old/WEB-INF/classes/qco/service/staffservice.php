<?php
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
		$query_str = "SELECT * FROM staff order by orderby";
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

		$query_str = "INSERT INTO staff (id, title, description) VALUES(?,?,?)";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function update_staff($staff_dto){
		$param[0] = $staff_dto->get_title();
		$param[1] = $staff_dto->get_description(); 
		$param[2] = $staff_dto->get_id();
		$query_str = "UPDATE staff SET title=?, description=? where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function delete_staff($staff_dto){
		$param[0] = $staff_dto->get_id();
		$query_str = "DELETE from staff where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_staff_byid($staff_dto){
		$param[0] = $staff_dto->get_id();

		$query_str = "SELECT * FROM staff where id=?";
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

	function getAllLanguages(){
		//$this->addLanguage();
		
		$query_str = "SELECT * FROM languages ORDER BY orderby";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		return $result;
	}

	function getNurseLanguages($userid=""){
		$userid = ($userid) ? $userid : $_SESSION['nurse_sessionid'];
		$query_str = "SELECT * FROM nurse_lang  WHERE userid = '$userid'";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		return $result;
	}

	function updateNurseLanguages($userid = ""){
		
		$param[0] = $nurseid = ($userid) ? $userid : $_SESSION['nurse_sessionid'];
		$param[1] = (isset($_REQUEST["languages"])) ? implode("|", $_REQUEST["languages"]) : "";
		$param[2] = $cdate = date("Y-m-d H:i:s");

		$this->deleteNurseLanguages($nurseid);
		$query_str = "INSERT INTO nurse_lang (userid, languages, cdate) VALUES(?,?,?)";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function deleteNurseLanguages($userid){
		$query_str = "DELETE FROM nurse_lang WHERE userid = '$userid'";
		$this->query_util->query_update($this->db,$query_str,null);
	}

	function addLanguage(){
		$array = array(
			'English',
			'Spanish',
			'Cantonese',
			'Mandarin',
			'French',
			'German',
			'Tagalong',
			'Vietnamese',
			'Italian',
			'Korean',
			'Russian',
			'Polish',
			'Arabic',
			'Portuguese',
			'Japanese',
			'French Creole',
			'Greek',
			'Hindu',
			'Persian',
			'Urdu',
			'American Sign',
			'Other'
		);
		for($i=0; $i<count($array);$i++){
			$id		= md5(uniqid(rand(),true));
			$name	= $array[$i];
			$orderby	= $i;
			echo $query_str	= "INSERT INTO languages (id, name, orderby) VALUES('$id', '$name', '$orderby');";
			$this->query_util->query_update($this->db, $query_str, null);
		}
	}

}
?>