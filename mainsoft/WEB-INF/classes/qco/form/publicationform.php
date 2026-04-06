<?
include_once 'ActionForm.php';	
class publicationform  extends ActionForm{
	var $id;	
	var $subject;
	var $description;
	

	function publicationform() {}	 	
	
	function setid($id) {
		$this->id = $id;
	}
	function getid() {
		return $this->id;
	}
	function setsubject($subject) {
		$this->subject = $subject;
	}

	function getsubject() {
		return $this->subject;
	}

	function setdescription1($description) {
		$this->description = $description;
	}

	function getdescription1() {
		return $this->description;
	}

}
?>