<?
include_once 'ActionForm.php';	
class newsform  extends ActionForm{
	var $id;	
	var $subject;
	var $description;
	var $show;
	var $uploadedby;
	var $uploaded_date;
	

	function newsform() {}	 	
	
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

	function setshow($show) {
		$this->show = $show;
	}

	function getshow() {
		return $this->show;
	}

	function setuploadedby($uploadedby) {
		$this->uploadedby = $uploadedby;
	}

	function getuploadedby() {
		return $this->uploadedby;
	}

	function setuploaded_date($uploaded_date) {
		$this->uploaded_date = $uploaded_date;
	}

	function getuploaded_date() {
		return $this->uploaded_date;
	}

}
?>