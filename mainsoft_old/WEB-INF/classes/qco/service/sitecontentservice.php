<?
class sitecontentservice{

	var $db;
	var $query_util;
	
	function sitecontentservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}

	function insert_sitecontent($sitecontent_dto) { 		
			
			$id = md5(uniqid(rand(),true));		
			$title=$sitecontent_dto->get_title();
			$name_id=$sitecontent_dto->get_name_id();
			$description=$sitecontent_dto->get_description();
			$param[0]=$id;
			$param[1] = $this->encode($title);
			$param[2] = $this->encode($name_id);
			$param[3] = $this->encode($description);
			$param[4]=date("Y-m-d");
			$param[5]=date("Y-m-d");
			$query_str = "INSERT INTO sitecontent(id,title,nameid,description,createddate,updateddate) VALUES (?,?,?,?,?,?)";
			$result = $this->query_util->query_update($this->db,$query_str,$param); 		 
		    return $id;
	}      
   

	function view_all_sitecontents(){
		include_once "sitecontentdto.php";

		$sitecontent_array=array();
		$param=null;
		$query_str = "SELECT id,title,nameid,description,createddate FROM sitecontent order by createddate desc";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			$i=0;
			foreach($result as $row){
				$id=$row[0];
				$title=$this->decode($row[1]);
				$name_id=$this->decode($row[2]);
				$description=$this->decode($row[3]);					 
				$created_date=$row[4];
					$sitecontent_dto= new sitecontentdto();
					$sitecontent_dto->set_id($id);
					$sitecontent_dto->set_title($title);
					$sitecontent_dto->set_name_id($name_id);
					$sitecontent_dto->set_description($description);
					$sitecontent_dto->set_created_date($created_date);
					$sitecontent_array[$i++]=$sitecontent_dto;
					unset($sitecontent_dto);


			}
			
		}		
		return $sitecontent_array;	
	}

  
	


  
	function update_sitecontent($sitecontent_dto) {		
		$title=$sitecontent_dto->get_title();
		$name_id=$sitecontent_dto->get_name_id();
		$description=$sitecontent_dto->get_description();		
		$id=$sitecontent_dto->get_id(); 		
		$param[0] = $this->encode($title);
		$param[1] = $this->encode($name_id);
		$param[2] = $this->encode($description);
		$param[3]=date("Y-m-d");
		$param[4] = $id; 		
		$query_str = "UPDATE sitecontent SET title=?, nameid=?, description=?,updateddate=? WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param);		
		return $id;	
	}      
   
	function  delete_sitecontent($sitecontent_dto){

		$param[0]=$sitecontent_dto->get_id();		
		$query_str = "DELETE FROM  sitecontent  WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param); 		
		return $result;

	}	
	


	function view_sitecontent($sitecontent_dto){ 		

		$param[0]=$sitecontent_dto->get_id();		
		$query_str = "SELECT id,title,nameid,description,createddate FROM sitecontent  where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
					$id=$row[0];
					$title=$this->decode($row[1]);
					$name_id=$this->decode($row[2]);
					$description=$this->decode($row[3]);
					$created_date=$row[4];
					$sitecontent_dto->set_id($id);
					$sitecontent_dto->set_title($title);
					$sitecontent_dto->set_name_id($name_id);
					$sitecontent_dto->set_description($description);
					$sitecontent_dto->set_created_date($created_date);
				}
			
		  }		
		return $sitecontent_dto;	
	}


	function view_site_content($sitecontent_dto){ 		

		$param[0]=$sitecontent_dto->get_name_id();		
		$query_str = "SELECT id,title,nameid,description,createddate FROM sitecontent  where nameid=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
					$id=$row[0];
					$title=$this->decode($row[1]);
					$name_id=$this->decode($row[2]);
					$description=$this->decode($row[3]);
					$created_date=$row[4];
					$sitecontent_dto->set_id($id);
					$sitecontent_dto->set_title($title);
					$sitecontent_dto->set_name_id($name_id);
					$sitecontent_dto->set_description($description);
					$sitecontent_dto->set_created_date($created_date);
				}
			
		  }
		return $sitecontent_dto;	
	}

	function getSiteContent($nameid){ 		

		$param[0]=$nameid;		
		$query_str = "SELECT id,title,nameid,description,createddate FROM sitecontent  where nameid=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
		return $result;	
	}



	 function encode($data){
		//$data = str_replace(chr(10),"<BR>",$data);
		$data = htmlentities(stripslashes($data), ENT_QUOTES);
		return $data;
	}

	function decode($data){
		$data = html_entity_decode($data);
		//$data = str_replace(chr(10),"<BR>",$data);
		return $data;
	}






 }
?>