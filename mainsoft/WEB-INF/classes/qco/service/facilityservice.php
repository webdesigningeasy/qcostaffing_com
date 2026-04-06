<?
include_once 'facilityform.php';
class facilityservice{

	var $db;
	var $query_util;
	
	function facilityservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}

	function insert_facility($form) { 		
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

			$query_str = "INSERT INTO facility(id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email,created_date) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

			$result = $this->query_util->query_update($this->db,$query_str,$param); 		 
		    return $id;
	}      
   

	function view_all_facility($form){
		
		$array=array();
		
		$query_str = "SELECT id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email FROM facility order by created_date desc";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
			$form = new facilityform;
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
			$array[$i++]=$form;
				//unset($form);
			}
			
		}		
		return $array;	
	}
 
   
	function  delete_byid($form){

		$param[0]=$form->getid();		
		$query_str = "DELETE FROM  facility  WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param); 		
		return $result;

	}	
	


	function select_by_id($form){
		
		$param[0] = $form->getid();
		
		$query_str = "SELECT id,name,address1,address2,city,state,zipcode,type_facility,contact,phone,email FROM facility where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$form = new facilityform;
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
			
			}
			
		}		
		return $form;	
	}

 }
?>