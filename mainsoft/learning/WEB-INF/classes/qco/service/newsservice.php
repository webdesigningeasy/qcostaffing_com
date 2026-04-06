<?php
class newsservice{

	var $db;
	var $query_util;
	
	function newsservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}

	function insert_news($news_dto) {  		
		
		$id = md5(uniqid(rand(),true));		
		$filename=$news_dto->get_name();
		$filesize=$news_dto->get_size();
		$filetype=$news_dto->get_type();
		$tmpname=$news_dto->get_tmp_name();
		$subject=$this->encode($news_dto->get_subject());
		$description=$this->encode($news_dto->get_description());
		
		if ($news_dto->get_uploaded_date())
			$date = explode("-", $news_dto->get_uploaded_date());
		else
			$date = array("","","");

		if($filename!=""){
			$fp = fopen($tmpname, 'r');
			$content = fread($fp, filesize($tmpname));		
			fclose($fp); 

			$param[0]=$id;
			$param[1] = time().'_'.$filename;
			$param[2] = $filesize;
			$param[3] = $filetype;
			$param[4] = $content;
			$param[5] = stripslashes($subject);
			$param[6] = stripslashes($description);
			$param[7] = date("Y-m-d");
			$param[8] = date("Y-m-d");
			$param[9] = $news_dto->get_show();
			$param[10] = $news_dto->get_uploadedby();
			$param[11] = $date[2].'-'.$date[0].'-'.$date[1];
			
			$query_str = "INSERT INTO l_news(id,name, size, type, content,subject,description,createddate,updateddate,show1,uploadedby,uploaded_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
			$result = $this->query_util->query_update($this->db,$query_str,$param); 	
		}

		else{
			$param[0]=$id;			
			$param[1]=$subject;
			$param[2]=$description;
			$param[3]=date("Y-m-d");
			$param[4]=date("Y-m-d");
			$param[5]=$news_dto->get_show();
			$param[6]=$news_dto->get_uploadedby();
			$param[7]=$date[2].'-'.$date[0].'-'.$date[1];

			$query_str = "INSERT INTO l_news(id,subject,description,createddate,updateddate,show1,uploadedby,uploaded_date) VALUES (?,?,?,?,?,?,?,?)";
			$result = $this->query_util->query_update($this->db,$query_str,$param); 	

		}			 
		return $id;
	}      
   
	
	function view_all_news(){
		include_once "newsdto.php";

		$news_array=array();
		$param=null;
		$query_str = "SELECT id,name, size, type, content,subject,description,createddate,show1,uploadedby,date_format(uploaded_date, '%m-%d-%Y')  FROM l_news order by createddate desc ";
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
				if(!file_exists($file) && $data){
					$handle = fopen($file, 'wb');
					if (fwrite($handle, $data) === FALSE) {
						   echo "Cannot write to file ($file)";
						   exit;
					   }
					fclose($handle);
				}	
				 
				//download  attachment  ends   */
					$news_dto= new newsdto();
					$news_dto->set_id($id);
					$news_dto->set_name($name);
					$news_dto->set_size($size);
					$news_dto->set_type($type);		
					$news_dto->set_subject($subject);
					$news_dto->set_description($description); 
					$news_dto->set_created_date($created_date);
					$news_dto->set_show($row[8]);
					$news_dto->set_uploadedby($row[9]);
					$news_dto->set_uploaded_date($row[10]);

					$news_array[$i++]=$news_dto;
					unset($news_dto);


			}
			
		}		
		return $news_array;	
	}


	function view_all_news_active(){
		include_once "newsdto.php";

		$news_array=array();
		$param=null;
		$query_str = "SELECT id,name, size, type, content,subject,description,createddate,show1,uploadedby,date_format(uploaded_date, '%m-%d-%Y')  FROM l_news where show1='Y' order by createddate desc ";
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
						if(!file_exists($file)  && $data){
							$handle = fopen($file, 'wb');
							if (fwrite($handle, $data) === FALSE) {
								   echo "Cannot write to file ($file)";
								   exit;
							   }
							fclose($handle);
						}
				 
				//download  attachment  ends   */
					$news_dto= new newsdto();
					$news_dto->set_id($id);
					$news_dto->set_name($name);
					$news_dto->set_size($size);
					$news_dto->set_type($type);		
					$news_dto->set_subject($subject);
					$news_dto->set_description($description); 
					$news_dto->set_created_date($created_date);
					$news_dto->set_show($row[8]);
					$news_dto->set_uploadedby($row[9]);
					$news_dto->set_uploaded_date($row[10]);

					$news_array[$i++]=$news_dto;
					unset($news_dto);


			}
			
		}		
		return $news_array;	
	}


	function view_news($news_dto){
		

		$param[0]=$news_dto->get_id();		
		$query_str = "SELECT id,name, size, type, content,subject,description,createddate,show1,uploadedby,date_format(uploaded_date, '%m-%d-%Y') FROM l_news  where id=?";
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
						if(!file_exists($file) && $data){
							$handle = fopen($file, 'wb');
							if (fwrite($handle, $data) === FALSE) {
								   echo "Cannot write to file ($file)";
								   exit;
							   }
							fclose($handle);
						}
				 
				//download  attachment  ends   */  				
					$news_dto->set_name($name);
					$news_dto->set_size($size);
					$news_dto->set_type($type);		
					$news_dto->set_subject($subject);
					$news_dto->set_description($description);
					$news_dto->set_created_date($created_date);
					$news_dto->set_show($row[8]);
					$news_dto->set_uploadedby($row[9]);
					$news_dto->set_uploaded_date($row[10]);
					}
			
		}		
		return $news_dto;	
	}



	function update_news($news_dto) {  		
		
		
		$filename=$news_dto->get_name();
		$filesize=$news_dto->get_size();
		$filetype=$news_dto->get_type();
		$tmpname=$news_dto->get_tmp_name();
		$subject=$this->encode($news_dto->get_subject());
		$description=$this->encode($news_dto->get_description());
		$id=$news_dto->get_id();
		if ($news_dto->get_uploaded_date())
			$date = explode("-", $news_dto->get_uploaded_date());
		else
			$date = array("","","");
		if($filename!=""){
			$fp = fopen($tmpname, 'r');
			$content = fread($fp, filesize($tmpname));		
			fclose($fp); 		
		
		$param[0] = time().'_'.$filename;
		$param[1] = $filesize;
		$param[2] = $filetype;
		$param[3] = $content;
		$param[4]=$subject;
		$param[5]=$description;
		$param[6]=date("Y-m-d");
		$param[7]=$news_dto->get_show();
		$param[8]=$news_dto->get_uploadedby();
		$param[9]=$date[2].'-'.$date[0].'-'.$date[1];
		$param[10]=$id;		
		
		$query_str = "UPDATE l_news SET name=?, size=?, type=?, content=?,subject=?,description=?,updateddate=?,show1=?,uploadedby=?,uploaded_date=? WHERE id=? ";
		$result = $this->query_util->query_update($this->db,$query_str,$param); 		 
		}

		else{

			$param[0]=$subject;
			$param[1]=$description;
			$param[2]=date("Y-m-d");
			$param[3]=$news_dto->get_show();
			$param[4]=$news_dto->get_uploadedby();
			$param[5]=$date[2].'-'.$date[0].'-'.$date[1];
			$param[6]=$id;	
			
			$query_str = "UPDATE l_news SET subject=?,description=?,updateddate=?,show1=?,uploadedby=?,uploaded_date=? WHERE id=? ";
			$result = $this->query_util->query_update($this->db,$query_str,$param); 		
		}
		return $id;
	}      
   
	function  delete_news($news_dto){

		$param[0]=$news_dto->get_id();		
		$query_str = "DELETE FROM  l_news  WHERE id=?";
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