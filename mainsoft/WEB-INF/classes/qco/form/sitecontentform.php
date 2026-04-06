<?
include_once 'ActionForm.php';	
class sitecontentform  extends ActionForm{


	var $id;
	var $title;
	var $name_id;
	var $description; 

	function linkform() {}	 	
	
	function setid($id) {
		$this->id = $id;
	}
	function getid() {
		return $this->id;
	}
	function settitle($title) {
		$this->title = $title;
	}

	function gettitle() {
		return $this->title;
	}

	function setname_id($name_id) {
		$this->name_id = $name_id;
	}

	function getname_id() {
		return $this->name_id;
	}

	function setdescription1($description) {
		$this->description = $description;
	}

	function getdescription1() {
		return $this->description;
	}

}
?>