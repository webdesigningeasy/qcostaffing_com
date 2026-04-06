<?php

class skillservice{

	var $db;
	var $query_util;
	
	function skillservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}

	//return true if successfully created an account other wise false

	function select() {
		$query_str = "SELECT id, title, description FROM skills ORDER BY cdate";
		$result = $this->query_util->query_result($this->db,$query_str,null);		
		return $result;
	}

	function insert(){
		$param[0] = md5(uniqid(rand(), true));
		$param[1] = (isset($_REQUEST["title"])) ? stripslashes($_REQUEST["title"]) : "";
		$param[2] = (isset($_REQUEST["description1"])) ? stripslashes($_REQUEST["description1"]) : "";
		$param[3] = date("Y-m-d"); 
		
		$query_str = "INSERT INTO skills (id, title, description, cdate) VALUES(?,?,?,?)";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function insert_skill_rating(){
		$arr = (isset($_REQUEST["quizid"])) ? $_REQUEST["quizid"] : "";
		//echo $_SESSION['nurse_sessionid'];
		
		for($i=0; $i<count($arr); $i++)
		{
			$qid=$arr[$i];
			$rateid= (isset($_REQUEST["radio_".$qid])) ? $_REQUEST["radio_".$qid] : "";
			if($qid != "" && $rateid != "")
			{
				$param[0] = md5(uniqid(rand(), true));
				$param[1] = (isset($_REQUEST["skillid"])) ? stripslashes($_REQUEST["skillid"]) : "";
				$param[2] = (isset($_REQUEST["groupid"])) ? stripslashes($_REQUEST["groupid"]) : "";
				$param[3] = $qid;
				$param[4] = $rateid;
				$param[5] = (isset($_REQUEST["created_date"])) ? $_REQUEST["created_date"] : ""; //date("Y-m-d H:i:s"); 		
				$param[6] = $_SESSION['nurse_sessionid']; 		
				$param[7] = $_REQUEST['initial']; 	
				
				$query_str = "INSERT INTO skills_quiz_rating (id, skill_id, group_id, q_id, rate_val, cdate, userid, initial) VALUES(?,?,?,?,?,?,?,?)";
				$result = $this->query_util->query_update($this->db,$query_str,$param);
			}
		}

		$this->sendSkillUpdates();
		
	}

	function sendSkillUpdates(){
		$nurse_lname_sessionid	= $_SESSION["nurse_lname_sessionid"];
		$nurse_fname_sessionid	= $_SESSION["nurse_fname_sessionid"];
		$nurse_email_sessionid	= $_SESSION["nurse_email_sessionid"];
		$admin_skill_email		= $to = $_SESSION["admin_skill_email"];
		$skill_name				= (isset($_REQUEST["skill_name"])) ? stripslashes($_REQUEST["skill_name"]) : "";
		$created_date			= (isset($_REQUEST["created_date"])) ? $_REQUEST["created_date"] : date("Y-m-d"); 		
		$mailbody = $nurse_lname_sessionid." ".$nurse_fname_sessionid." has completed the skill: the skill name $skill_name on $created_date the date of completion.";
		$subject  = "Skill Updates";
		$headers  = "MIME-Version: 1.0\r\n";
		$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
		$headers .= "From:$nurse_email_sessionid";							
		mail($to, $subject, $mailbody, $headers);
	}

	function delete_skill_rating($skill_id){
		$id = $_SESSION['nurse_sessionid'];
		$query_str = "DELETE FROM skills_quiz_rating WHERE skill_id='$skill_id' and userid = '$id'";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_skill_rating($skill_id, $userid, $q_id){		
		$query_str = "SELECT * FROM skills_quiz_rating where skill_id='$skill_id' and userid = '$userid' and q_id = '$q_id'";
		$result = $this->query_util->query_result($this->db,$query_str,$param);		
		return $result;
	}

	function select_skill_date($skill_id, $userid){		
		$query_str = "SELECT * FROM skills_quiz_rating where skill_id='$skill_id' and userid = '$userid'";
		$result = $this->query_util->query_result($this->db,$query_str,$param);		
		return $result;
	}

	function update(){		
		$param[0] = (isset($_REQUEST["title"])) ? stripslashes($_REQUEST["title"]) : "";
		$param[1] = (isset($_REQUEST["description1"])) ? stripslashes($_REQUEST["description1"]) : "";
		$param[2] = (isset($_REQUEST["id"])) ? stripslashes($_REQUEST["id"]) : "";
		$query_str = "UPDATE skills SET title=?, description=? where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function select_byid($id){
		$param[0] = $id;
		$query_str = "SELECT id, title, description FROM skills where id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		return $result;
	}
	

	function delete_skill($id){
		$query_str = "DELETE from skills where id='$id'";
		$this->query_util->query_update($this->db,$query_str,$param);

		$query_str = "DELETE from skills_group where skill_id='$id'";
		$this->query_util->query_update($this->db,$query_str,$param);

		$query_str = "DELETE from skills_quiz where skill_id='$id'";
		$this->query_util->query_update($this->db,$query_str,$param);
	}


	
	/* Groups Work start here  */

	function getAllGroups($skill_id) {
	
		$query_str = "SELECT SG.id, SG.skill_id, SG.name, SK.title FROM skills_group SG INNER JOIN skills SK  ON SK.id = SG.skill_id WHERE SG.skill_id='$skill_id' ORDER BY SG.cdate";
		$result = $this->query_util->query_result($this->db,$query_str,null);		
		return $result;
	}

	function insert_skill_group(){
		$param[0] = md5(uniqid(rand(), true));
		$param[1] = (isset($_REQUEST["name"])) ? stripslashes($_REQUEST["name"]) : "";
		$param[2] = (isset($_REQUEST["skill_id"])) ? stripslashes($_REQUEST["skill_id"]) : "";
		$param[3] = date("Y-m-d H:i:s"); 
		
		$query_str = "INSERT INTO skills_group (id, name, skill_id, cdate) VALUES(?,?,?,?)";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function update_skill_group(){		
		$param[0] = (isset($_REQUEST["name"])) ? stripslashes($_REQUEST["name"]) : "";
		$param[1] = (isset($_REQUEST["id"])) ? stripslashes($_REQUEST["id"]) : "";
		$query_str = "UPDATE skills_group SET name=? where id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}


	function getSkillGroupById($id, $skill_id){
		$param[0] = $id;
		$param[1] = $skill_id;
		$query_str = "SELECT id, name FROM skills_group WHERE id=? AND skill_id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		return $result;
	}

	function delete_skill_group($id){
		$query_str = "DELETE FROM skills_group WHERE id='$id'";
		$this->query_util->query_update($this->db,$query_str,$param);
	}


	 /* Skill Quiz Work start here  */

	function getAllquiz($skill_id) {
	
		$query_str = "SELECT SQ.id, SQ.skill_id, SQ.group_id, SQ.q, SG.name  FROM skills_quiz SQ
		LEFT JOIN skills_group SG ON SG.id = SQ.group_id
		WHERE SQ.skill_id='$skill_id' ORDER BY SQ.cdate";
		$result = $this->query_util->query_result($this->db,$query_str,null);		
		return $result;
	}

	function insert_skill_quiz(){
		$param[0] = md5(uniqid(rand(), true));
		$param[1] = (isset($_REQUEST["skill_id"])) ? stripslashes($_REQUEST["skill_id"]) : "";
		$param[2] = (isset($_REQUEST["group_id"])) ? stripslashes($_REQUEST["group_id"]) : "";
		$param[3] = (isset($_REQUEST["q"])) ? stripslashes($_REQUEST["q"]) : "";		
		$param[4] = date("Y-m-d H:i:s"); 
		
		$query_str = "INSERT INTO skills_quiz (id, skill_id, group_id, q, cdate) VALUES(?,?,?,?,?)";
		$result = $this->query_util->query_update($this->db,$query_str,$param);
	}

	function update_skill_quiz(){		
		$param[0] = (isset($_REQUEST["group_id"])) ? stripslashes($_REQUEST["group_id"]) : "";
		$param[1] = (isset($_REQUEST["q"])) ? stripslashes($_REQUEST["q"]) : "";		
		$param[2] = (isset($_REQUEST["id"])) ? stripslashes($_REQUEST["id"]) : "";

		$query_str = "UPDATE skills_quiz SET group_id=?, q=? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param);
	}


	function getSkillQuizById($id, $skill_id){
		$param[0] = $id;
		$param[1] = $skill_id;
		$query_str = "SELECT id, skill_id, group_id, q FROM skills_quiz WHERE id=? AND skill_id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		return $result;
	}

	function delete_skill_quiz($id){
		$query_str = "DELETE FROM skills_quiz WHERE id='$id'";
		$this->query_util->query_update($this->db,$query_str,$param);
	}

	function getNurseInfo($id){
		$param[0] = $id;
		$query_str = "SELECT lname, fname FROM nurses WHERE id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		return $result;
	}

	function getSkillsByUserId($id){
		$param[0] = $id;
		$query_str = "SELECT skill_id, cdate FROM skills_quiz_rating WHERE userid=? GROUP BY skill_id";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		return $result;
	}


	/*function getSkillRatingByUserId($userid, $skill_id){
		$param[0] = $userid;
		$param[0] = $skill_id;
		$query_str = "SELECT skill_id, group_id, q_id, rate_val, cdate, initial FROM skills_quiz_rating WHERE userid=? and skill_id=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);
		
		return $result;
	}*/

	function getSkillRatingByUserId($userid, $skill_id) {
	
		$query_str = "SELECT SQ.id, SQ.skill_id, SQ.group_id, SQ.q, SQR.rate_val, SQR.cdate, SQR.initial FROM skills_quiz SQ
		LEFT JOIN skills_quiz_rating SQR ON SQR.q_id = SQ.id AND SQR.userid = '$userid'
		WHERE SQ.skill_id='$skill_id'";
		$result = $this->query_util->query_result($this->db,$query_str,null);		
		return $result;
	}


	

}
?>