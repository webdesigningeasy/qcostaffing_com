<?
include_once 'cfacilityform.php';
class cfacilityservice{

	var $db;
	var $query_util;
	
	function cfacilityservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}

	function insert($form) {
			$id = md5(uniqid(rand(),true));
			$param[0] = $id;
			$param[1] = $form->getname();
			$param[2] = $form->getaddress1();
			$param[3] = $form->getaddress2();
			$param[4] = $form->getcity();
			$param[5] = $form->getstate();
			$param[6] = $form->getzipcode();
			$param[7] = $form->gettype_facility();
			$param[8] = $form->getcontact();
			$param[9] = $form->getphone();
			$param[10] = $form->getemail();
			$param[11] = date("Y-m-d");
			$param[12] = $form->getcode();
			$param[13] = $form->getlogo();
			$param[14] = $form->getall_department();
			$param[15] = $form->getall_unit();
			$param[16] = $form->getall_type();
			$param[17] = $form->getall_job();

			$query_str = "INSERT INTO cfacility(id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email,created_date,code,logo,department, unit,type,job) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
			
			$this->query_util->query_update($this->db,$query_str,$param);
	}

	function check($form) {
		
		$param[0] = $form->getcode();
		$query_str = "SELECT id, name, code FROM cfacility where code=?";
		
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		return $result;
	}

	function select($form){
		
		$array=array();
		
		$query_str = "SELECT id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email,code,logo FROM cfacility order by created_date desc";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
			$form = new cfacilityform;	
			$form->setid($row[0]);
			$form->setname($row[1]);
			$form->setaddress1($row[2]);
			$form->setaddress2($row[3]);
			$form->setcity($row[4]);
			$form->setstate($row[5]);
			$form->setzipcode($row[6]);
			$form->settype_facility($row[7]);
			$form->setcontact($row[8]);
			$form->setphone($row[9]);
			$form->setemail($row[10]);
			$form->setcode($row[11]);
			$form->setlogo($row[12]);
			$array[$i++]=$form;
				//unset($form);
			}
			
		}		
		return $array;	
	}
 
   
	function  delete($form){

		$id=$form->getid();	
		
		$query_str = "SELECT * from ctutorial  WHERE fid = '$id'";
		$result = $this->query_util->query_result($this->db,$query_str,null); 
		
		if ($result)
		foreach ($result as $row){
			$this->deletion("quiz", "tutorialid", $row[0]);
			$this->deletion("ctutorial", "id", $row[0]);
		}
		
		$query_str = "DELETE FROM  cfacility  WHERE id= '$id'";
		$this->query_util->query_update($this->db,$query_str,null);

	}

	function  deletion($table, $id, $value){		

		$query_str = "DELETE FROM  $table  WHERE $id = '$value'";
		$this->query_util->query_update($this->db,$query_str,null); 
	}
	
	function  update($form){

		
		$param[0] = $form->getname();
		$param[1] = $form->getaddress1();
		$param[2] = $form->getaddress2();
		$param[3] = $form->getcity();
		$param[4] = $form->getstate();
		$param[5] = $form->getzipcode();
		$param[6] = $form->gettype_facility();
		$param[7] = $form->getcontact();
		$param[8] = $form->getphone();
		$param[9] = $form->getemail();
		$param[10] = $form->getcode();
		$param[11] = $form->getlogo();
		$param[12] = $form->getall_department();
		$param[13] = $form->getall_unit();
		$param[14] = $form->getall_type();
		$param[15] = $form->getall_job();
		$param[16] = $form->getid();

		$query_str = "UPDATE cfacility  SET name = ?, address1 = ?, address2 = ?, city = ?, state = ?, zipcode = ?, type_facility = ?, contact = ?, phone = ?, email = ?, code = ?, logo = ?, department = ?, unit = ?, type = ?, job = ? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}
	


	function select_by_id($form){
		
		$param[0] = $form->getid();
		
		$query_str = "SELECT id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email,code,logo, department, unit,type,job FROM cfacility where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$form = new cfacilityform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$form->setaddress1($row[2]);
				$form->setaddress2($row[3]);
				$form->setcity($row[4]);
				$form->setstate($row[5]);
				$form->setzipcode($row[6]);
				$form->settype_facility($row[7]);
				$form->setcontact($row[8]);
				$form->setphone($row[9]);
				$form->setemail($row[10]);
				$form->setcode($row[11]);
				$form->setlogo($row[12]);
				$form->setall_department($row[13]);
				$form->setall_unit($row[14]);
				$form->setall_type($row[15]);
				$form->setall_job($row[16]);
			
			}
			
		}		
		return $form;	
	}

 }
?>