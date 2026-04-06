<?
class linkservice{

	var $db;
	var $query_util;
	
	function linkservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
		
	}

	function insert_link($link_dto) { 		
			
			$id = md5(uniqid(rand(),true));		
			$title=$link_dto->get_title();
			$url=$link_dto->get_url();
			$category=$link_dto->get_category();
			$param[0]=$id;
			$param[1] = $title;
			$param[2] = $url;
			$param[3] = $category;
			$param[4]=date("Y-m-d");
			$param[5]=date("Y-m-d");
			$query_str = "INSERT INTO l_links(id,title,url,category,createddate,updateddate) VALUES (?,?,?,?,?,?)";
			$result = $this->query_util->query_update($this->db,$query_str,$param); 		 
		    return $id;
	}      
   

	function view_all_links(){
		include_once "linkdto.php";

		$link_array=array();
		$param=null;
		$query_str = "SELECT id,title,url,category,createddate FROM l_links order by createddate desc";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			$i=0;
			foreach($result as $row){
				$id=$row[0];
				$title=$row[1];
				$url=$row[2];
				$category=$row[3];					 
				$createddate=$row[4];
					$link_dto= new linkdto();
					$link_dto->set_id($id);
					$link_dto->set_title($title);
					$link_dto->set_url($url);
					$link_dto->set_category($category);						 
					$link_dto->set_created_date($createddate);						 
					$link_array[$i++]=$link_dto;
					unset($link_dto);


			}
			
		}		
		return $link_array;	
	}

  
	


  
	function update_link($link_dto) {		
		$title=$link_dto->get_title();
		$url=$link_dto->get_url();
		$category=$link_dto->get_category();		
		$id=$link_dto->get_id(); 		
		$param[0] = $title;
		$param[1] = $url;
		$param[2] = $category;
		$param[3]=date("Y-m-d");
		$param[4] = $id; 		
		$query_str = "UPDATE l_links SET title=?, url=?, category=?,updateddate=? WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param);		
		return $id;	
	}      
   
	function  delete_link($link_dto){

		$param[0]=$link_dto->get_id();		
		$query_str = "DELETE FROM  l_links  WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param); 		
		return $result;

	}	
	


	function view_link($link_dto){ 		

		$param[0]=$link_dto->get_id();		
		$query_str = "SELECT id,title,url,category,createddate FROM l_links  where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
					$id=$row[0];
					$title=$row[1];
					$url=$row[2];
					$category=$row[3];
					$created_date=$row[4];
					$link_dto->set_id($id);
					$link_dto->set_title($title);
					$link_dto->set_url($url);
					$link_dto->set_category($category);
					$link_dto->set_created_date($created_date);
				}
			
		  }		
		return $link_dto;	
	}

 }
?>