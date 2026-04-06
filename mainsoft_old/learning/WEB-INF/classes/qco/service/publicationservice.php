<?php
class publicationservice{

	var $db;
	var $query_util;
	
	function publicationservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}

	function insert_publication($publication_dto,$user_id) {  		
		
		$id = md5(uniqid(rand(),true));		
		$filename=$publication_dto->get_name();
		$filesize=$publication_dto->get_size();
		$filetype=$publication_dto->get_type();
		$tmpname=$publication_dto->get_tmp_name();
		$subject=$this->encode($publication_dto->get_subject());
		$description=$this->encode($publication_dto->get_description());
		if($filename!=""){
			$fp = fopen($tmpname, 'r');
			$content = fread($fp, filesize($tmpname));		
			fclose($fp); 

			$param[0]=$id;
			$param[1] = $filename;
			$param[2] = $filesize;
			$param[3] = $filetype;
			$param[4] = $content;
			$param[5]=$subject;
			$param[6]= $description;
			$param[7]=$user_id;
			$param[8]=date("Y-m-d");
			$param[9]=date("Y-m-d");
			
			$query_str = "INSERT INTO l_publication(id,name, size, type, content,subject,description,userid,createddate,updateddate) VALUES (?,?,?,?,?,?,?,?,?,?)";
			$result = $this->query_util->query_update($this->db,$query_str,$param); 	
		}

		else{
			$param[0]=$id;			
			$param[1]=$subject;
			$param[2]=$description;
			$param[3]=$user_id;
			$param[4]=date("Y-m-d");
			$param[5]=date("Y-m-d");
			$query_str = "INSERT INTO l_publication(id,subject,description,userid,createddate,updateddate) VALUES (?,?,?,?,?,?)";
			$result = $this->query_util->query_update($this->db,$query_str,$param); 	

		}
		
			 
		return $id;
	}      
   
	
	function view_all_publications($user_id){
		include_once "publicationdto.php";

		$publication_array=array();
		$param[0]=$user_id;
		$query_str = "SELECT id,name, size, type, content,subject,description,createddate FROM l_publication   where userid=? order by createddate desc";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			$i=0;
			foreach($result as $row){
				$id=$row[0];
				$name=$row[1];
				$size=$row[2];
				$type=$row[3];
				$content=$row[4];
				$subject=$this->decode($row[5]);
				$description=$this->decode($row[6]);    
				$created_date=$row[7];
						 
				//download  attachment  starts
				  
						$data = $content;		
						$file=getcwd();
						$file=$file."/download/".$name;
						if(!file_exists($file)){
							$handle = fopen($file, 'wb');
							if (fwrite($handle, $data) === FALSE) {
								   echo "Cannot write to file ($file)";
								   exit;
							   }
							fclose($handle);
						}
				 
				//download  attachment  ends   */
					$publication_dto= new publicationdto();
					$publication_dto->set_id($id);
					$publication_dto->set_name($name);
					$publication_dto->set_size($size);
					$publication_dto->set_type($type);		
					$publication_dto->set_subject($subject);
					$publication_dto->set_description($description);
					$publication_dto->set_created_date($created_date);
					$publication_array[$i++]=$publication_dto;
					unset($publication_dto);


			}
			
		}		
		return $publication_array;	
	}
	

	function view_all_publication_details(){
		include_once "publicationdto.php";

		$publication_array=array();
		$query_str = "SELECT id,name, size, type, content,subject,description,createddate FROM l_publication order by createddate desc";
		$result = $this->query_util->query_result($this->db,$query_str,null);  
		
	   	if($result){ 
			$i=0;
			foreach($result as $row){
				$id=$row[0];
				$name=$row[1];
				$size=$row[2];
				$type=$row[3];
				$content=$row[4];
				$subject=$this->decode($row[5]);
				$description=$this->decode($row[6]);    
				$created_date=$row[7];
						 
				//download  attachment  starts
				  
						$data = $content;		
						$file=getcwd();
						$file=$file."/download/".$name;
						if(!file_exists($file)){
							$handle = fopen($file, 'wb');
							if (fwrite($handle, $data) === FALSE) {
								   echo "Cannot write to file ($file)";
								   exit;
							   }
							fclose($handle);
						}
				 
				//download  attachment  ends   */
					$publication_dto= new publicationdto();
					$publication_dto->set_id($id);
					$publication_dto->set_name($name);
					$publication_dto->set_size($size);
					$publication_dto->set_type($type);		
					$publication_dto->set_subject($subject);
					$publication_dto->set_description($description);
					$publication_dto->set_created_date($created_date);
					$publication_array[$i++]=$publication_dto;
					unset($publication_dto);


			}
			
		}		
		return $publication_array;	
	}

	function view_publication($publication_dto,$user_id){
		

		$param[0]=$publication_dto->get_id(); 
		$param[1]=$user_id;
		$query_str = "SELECT id,name, size, type, content,subject,description,createddate FROM l_publication  where id=? AND userid=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$id=$row[0];
				$name=$row[1];
				$size=$row[2];
				$type=$row[3];
				$content=$row[4];
				$subject=$row[5];
				$description=$row[6];    
				$created_date=$row[7];
						 
				//download  attachment  starts
				  
						$data = $content;		
						$file=getcwd();
						$file=$file."/download/".$name;
						if(!file_exists($file)){
							$handle = fopen($file, 'wb');
							if (fwrite($handle, $data) === FALSE) {
								   echo "Cannot write to file ($file)";
								   exit;
							   }
							fclose($handle);
						}
				 
				//download  attachment  ends   */  				
					$publication_dto->set_name($name);
					$publication_dto->set_size($size);
					$publication_dto->set_type($type);		
					$publication_dto->set_subject($subject);
					$publication_dto->set_description($description);
					$publication_dto->set_created_date($created_date);
					}
			
		}		
		return $publication_dto;	
	}

	function view_publication_details_byid($id){
		include_once "publicationdto.php";		
		$publication_dto=new publicationdto();
		$param[0]=$id; 
		$query_str = "SELECT id,name, size, type, content,subject,description,createddate FROM l_publication  where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$id=$row[0];
				$name=$row[1];
				$size=$row[2];
				$type=$row[3];
				$content=$row[4];
				$subject=$this->decode($row[5]);
				$description=$this->decode($row[6]);    
				$created_date=$row[7];
						 
				//download  attachment  starts
				  
						$data = $content;		
						$file=getcwd();
						$file=$file."/download/".$name;
						if(!file_exists($file)){
							$handle = fopen($file, 'wb');
							if (fwrite($handle, $data) === FALSE) {
								   echo "Cannot write to file ($file)";
								   exit;
							   }
							fclose($handle);
						}
				 
				//download  attachment  ends   */  	
					$publication_dto->set_id($id);
					$publication_dto->set_name($name);
					$publication_dto->set_size($size);
					$publication_dto->set_type($type);		
					$publication_dto->set_subject($subject);
					$publication_dto->set_description($description);
					$publication_dto->set_created_date($created_date);
					}
			
		}		
		return $publication_dto;	
	}



	function update_publication($publication_dto,$user_id) {  		
		
		
		$filename=$publication_dto->get_name();
		$filesize=$publication_dto->get_size();
		$filetype=$publication_dto->get_type();
		$tmpname=$publication_dto->get_tmp_name();
		$subject=$this->encode($publication_dto->get_subject());
		$description=$this->encode($publication_dto->get_description());
		$id=$publication_dto->get_id();
		if($filename!=""){
			$fp = fopen($tmpname, 'r');
			$content = fread($fp, filesize($tmpname));		
			fclose($fp); 		
		
		$param[0] = $filename;
		$param[1] = $filesize;
		$param[2] = $filetype;
		$param[3] = $content;
		$param[4]=$subject;
		$param[5]=$description;
		$param[6]=date("Y-m-d");
		$param[7]=$id;
		$param[8]=$user_id;
		
		
		$query_str = "UPDATE l_publication SET name=?, size=?, type=?, content=?,subject=?,description=?,updateddate=? WHERE id=? AND userid=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param); 		 
		}

		else{

			$param[0]=$subject;
			$param[1]=$description;
			$param[2]=date("Y-m-d");
			$param[3]=$id;
			$param[4]=$user_id;
			$query_str = "UPDATE l_publication SET subject=?,description=?,updateddate=? WHERE id=? AND userid=?";
			$result = $this->query_util->query_update($this->db,$query_str,$param); 		
		}
		return $id;
	}      
   
	function  delete_publication($publication_dto,$user_id){

		$param[0]=$publication_dto->get_id(); 
		$param[1]=$user_id;
		$query_str = "DELETE FROM  l_publication  WHERE id=? AND userid=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param); 		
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