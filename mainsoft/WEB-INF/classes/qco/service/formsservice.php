<?php
include_once 'formsform.php';
class formsservice{

	var $db;
	var $query_util;
	
	function formsservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}

	function insert_forms($form) {  		
		
		$id = md5(uniqid(rand(),true));		
		$filename=$form->getfilename();
		$tmpname=$form->getfiledata();
		
		$title = $this->encode($form->gettitle());
		$type = $form->gettypeform();
		
		$content = "";
		if($filename!="" && $tmpname !=""){
			$fp = fopen($tmpname, 'r');
			$content = fread($fp, filesize($tmpname));		
			fclose($fp); 
		}
			$param[0] = $id;
			$param[1] = $title;
			$param[2] = $filename;
			$param[3] = $content;
			$param[4] = date("Y-m-d");
			$param[5] = $type;
			
			$query_str = "INSERT INTO formskills( id, title, filename, content, createddate, type) VALUES (?, ?, ?, ?, ?, ?)";
			
			$result = $this->query_util->query_update($this->db,$query_str,$param);
	} 
	
	function insert_formskills_report($form) {  		
		
		$id = md5(uniqid(rand(),true));		
		$uid=$form->getuid();
		$formid=$form->getid();
		$type = $form->gettypeform();
		
		$param[0] = $id;
		$param[1] = $uid;
		$param[2] = $formid;
		$param[3] = $type;
		$param[4] = date("Y-m-d");
			
		$query_str = "INSERT INTO formskillsreport( id, uid, formskillsid, type, createddate) VALUES (?, ?, ?, ?, ?)";
			
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}
	
	function select_formskills_report($form) {  		
		
		$uid=$form->getuid();
		$type = $form->gettypeform();

		$param[0] = $uid;
		$param[1] = $type;
			
		$query_str = "select id, uid, formskillsid, type, date_format(createddate, '%m-%d-%Y') from formskillsreport WHERE uid=? and type=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		$formskills_array = array();
		
		if($result){ 
			$i=0;
			foreach($result as $row){
				$form = new formsform;
				$id = $row[0];
				$uid = $row[1];
				$formskillsid = $row[2];
				$type = $row[3];
				$createddate = $row[4];

				$form->setuid($uid);
				$form->setformskillsid($formskillsid);
				$form->settypeform($type);

				$formskills_array[$i++]=$form;
			}
		}
		
		return $formskills_array;
	}
   
	
	function view_all_forms($form){
		
		$type = $form->gettypeform();

		$forms_array=array();
		$param[0] = $type;
		
		$query_str = "SELECT id, title, filename, content, date_format(createddate, '%m-%d-%Y'), type  FROM formskills WHERE type=? order by createddate desc ";
		
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			$i=0;
			foreach($result as $row){
				$form = new formsform;
				$id = $row[0];
				$title = $this->decode($row[1]);
				$filename = $row[2];
				$content = $row[3];
				$createddate = $row[4];
				$type = $row[5];
				
						 
				//download  attachment  starts
				  if ($filename){
						$data = $content;		
						$file=getcwd();
						$file=$file."/download/".$filename;
						if(!file_exists($file)){
							$handle = fopen($file, 'wb');
							if (fwrite($handle, $data) === FALSE) {
								   echo "Cannot write to file ($file)";
								   exit;
							   }
							fclose($handle);
						}
				  }
				//download  attachment  ends   */
					
				$form->setid($id);
				$form->setfilename($filename);
				$form->settitle($title);
				$form->settypeform($type);

				$forms_array[$i++]=$form;
				//unset($form);


			}
			
		}		
		return $forms_array;	
	}

	function view_byid($form){
		

		$param[0]=$form->getid();	
		
		$query_str = "SELECT id, title, filename, content, date_format(createddate, '%m-%d-%Y'), type  FROM formskills WHERE id=? order by createddate desc";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		
	   	if($result){ 
			
			foreach($result as $row){
				$form = new formsform;
				$id = $row[0];
				$title = $this->decode($row[1]);
				$filename = $row[2];
				$content = $row[3];
				$createddate = $row[4];
				$type = $row[5];
				
						 
				//download  attachment  starts
				  if ($filename){
						$data = $content;		
						$file=getcwd();
						$file=$file."/download/".$filename;
						if(!file_exists($file)){
							$handle = fopen($file, 'wb');
							if (fwrite($handle, $data) === FALSE) {
								   echo "Cannot write to file ($file)";
								   exit;
							   }
							fclose($handle);
						}
				  }
				//download  attachment  ends   */
					
				$form->setid($id);
				$form->setfilename($filename);
				$form->settitle($title);
				$form->settypeform($type);

			}
			
		}		
		return $form;
	}



	function update_form($form) {  		
		
		
		$id = $form->getid();
		$filename = $form->getfilename();
		$tmpname = $form->getfiledata();
		
		$title = $this->encode($form->gettitle());
		$type = $form->gettypeform();
		
		$content = "";
		if($filename!="" && $tmpname !=""){
			$fp = fopen($tmpname, 'r');
			$content = fread($fp, filesize($tmpname));		
			fclose($fp); 
			
			$param[0] = $title;
			$param[1] = $filename;
			$param[2] = $content;
			$param[3] = $id;
		
		$query_str = "UPDATE formskills SET title=?, filename=?, content=? WHERE id=?";

		}else{
			
			$param[0] = $title;
			$param[1] = $id;
		
			$query_str = "UPDATE formskills SET title=? WHERE id=?";

		}
			
		$result = $this->query_util->query_update($this->db,$query_str,$param); 		 
	}      
    

	function select_nurse_byid($form) {  	
			
			$param[0] = $form->getuid();

			$query_str = "SELECT id, fname FROM nurses WHERE id=?";
			
			$result = $this->query_util->query_result($this->db,$query_str,$param);
			if ($result)
			foreach($result as $row){
				$form = new formsform;
				$form->setuid($row[0]);
				$form->setfname($row[1]);
				
			}			
			return $form;
	}

	function select_nurse_byuserid_detail($form) {  	
			
			$param[0] = $form->getuid();

			$query_str = "SELECT id, fname, lname, home_phone, userid FROM nurses WHERE id=?";
			$array = array();
			$result = $this->query_util->query_result($this->db,$query_str,$param);
			if ($result)
			foreach($result as $row){

				$array['id'] = $row[0];
				$array['fname'] = $row[1];
				$array['lname'] = $row[2];
				$array['phone'] = $row[3];
				$array['userid'] = $row[4];
				
			}			
			return $array;
	}

	function select_nurse_byusername($form) {  	
			
			$param[0] = $form->getusername();

			$query_str = "SELECT id, fname FROM nurses WHERE userid=?";
			
			$result = $this->query_util->query_result($this->db,$query_str,$param);
			if ($result)
			foreach($result as $row){
				$form = new formsform;
				$form->setuid($row[0]);
				$form->setfname($row[1]);
				
			}			
			return $form;
	}


	function  delete_form($id){

		$param[0] = $id;

		$query_str = "DELETE FROM  formskills  WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function  delete_formskillsreport($id,$uid){

		$param[0] = $id;
		$param[1] = $uid;

		$query_str = "DELETE FROM  formskillsreport  WHERE formskillsid=? and uid=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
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