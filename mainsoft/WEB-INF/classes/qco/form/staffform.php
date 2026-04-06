<?
include_once 'ActionForm.php';
class staffform extends ActionForm {

	var $id;
	var $title;
	var $description1;
	
	function staffdto() {}

	function setid ($id) {
		$this->id = $id;
	}

	function getid() {
		return $this->id;
	}

	function settitle ($title) {
		$this->title = $title;
	}

	function gettitle() {
		return $this->title;
	}

	function setdescription1 ($description1) {
		$this->description1 = $description1;
	}

	function getdescription1() {
		return $this->description1;
	}
	
    
}
?>