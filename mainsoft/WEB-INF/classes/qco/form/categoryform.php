<?
include_once 'ActionForm.php';	
class categoryform  extends ActionForm{
	
	var $id;	
	var $name;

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
}
?>