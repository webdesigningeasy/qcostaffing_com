<?
include_once 'ActionForm.php';	
class categoryform  extends ActionForm{
	
	var $id;	
	var $name;
	var $hours;

	function categoryform() {}	 	
	
	function setid($id) {
		$this->id = $id;
	}
	function getid() {
		return $this->id;
	}

	function setname($name) {
		$this->name = $name;
	}
	function getname() {
		return $this->name;
	}
	function sethours($hours) {
		$this->hours = $hours;
	}
	function gethours() {
		return $this->hours;
	}
}
?>