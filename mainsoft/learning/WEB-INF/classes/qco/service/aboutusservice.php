<?php
class aboutusservice{

	var $db;
	var $query_util;
	
	function aboutusservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}  
	
	function view_all_aboutus() { 	
		include_once "aboutusdto.php";
		$aboutus_array=array();
		$query_str = "SELECT * FROM l_sitecontent where nameid='about_us'";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$aboutus_dto = new aboutusdto();
				$aboutus_dto->set_id($row[0]);
				$aboutus_dto->set_nameid($row[1]);
				$aboutus_dto->set_description($this->decode($row[2]));
				$aboutus_dto->set_title($row[3]);
				$aboutus_dto->set_createddate($row[4]);
				$aboutus_dto->set_updateddate($row[5]);
				$aboutus_array[$i++]=$aboutus_dto;
			}
		}	
		return $aboutus_array;
	}

	function view_all_contributors() { 	
		include_once "aboutusdto.php";
		$contributors_array=array();
		$query_str = "SELECT * FROM l_sitecontent where nameid='contributors'";
		$result = $this->query_util->query_result($this->db,$query_str,null);
		if ($result) {
			$i=0;
			foreach ($result as $row) {	
				$aboutus_dto = new aboutusdto();
				$aboutus_dto->set_id($row[0]);
				$aboutus_dto->set_nameid($row[1]);
				$aboutus_dto->set_description($this->decode($row[2]));
				$aboutus_dto->set_title($row[3]);
				$aboutus_dto->set_createddate($row[4]);
				$aboutus_dto->set_updateddate($row[5]);
				$contributors_array[$i++]=$aboutus_dto;
			}
		}	
		return $contributors_array;
	}

	function encode($data){
		$data = str_replace(chr(10),"<BR>",$data);
		$data = htmlentities(stripslashes($data), ENT_QUOTES);
		return $data;
	}

	function decode($data){
		$data = html_entity_decode($data);
		return $data;
	}

}
?>