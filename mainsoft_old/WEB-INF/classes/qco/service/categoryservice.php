<?
include_once "categoryform.php";
class categoryservice{

	var $db;
	var $query_util;
	
	function categoryservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}

	function insert($form) {
		$id = md5(uniqid(rand(),true));
		$param[0] = $id;
		$param[1] = $form->getname();
		$param[2] = $form->gethours();

		$query_str = "INSERT INTO l_category (id,name, hours) VALUES (?,?,?)";			
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select($form){
		
		$array=array();
		
		$query_str = "SELECT id, name, hours FROM l_category order by name";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			
			foreach($result as $row){
				$form = new categoryform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$form->sethours($row[2]);
				$array[$i++]=$form;
			}
			
		}		
		return $array;	
	}
 
   
	function  delete($form){

		$id=$form->getid();	
		
		
		$query_str = "DELETE FROM  l_category  WHERE id= '$id'";
		$this->query_util->query_update($this->db,$query_str,null);

	}

	function  deletion($table, $id, $value){		

		$query_str = "DELETE FROM  $table  WHERE $id = '$value'";
		$this->query_util->query_update($this->db,$query_str,null); 
	}
	
	function  update($form){

		
		$param[0] = $form->getname();
		$param[1] = $form->gethours();
		$param[2] = $form->getid();

		$query_str = "UPDATE l_category  SET name = ?, hours = ? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}
	


	function select_by_id($form){
		
		$param[0] = $form->getid();
		
		$query_str = "SELECT id,name,hours FROM l_category where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$form = new categoryform;
				$form->setid($row[0]);
				$form->setname($row[1]);
				$form->sethours($row[2]);
			}
			
		}		
		return $form;	
	}

 }
?>