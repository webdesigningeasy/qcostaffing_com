<?
include_once 'ActionForm.php';	
class linkform  extends ActionForm{


	var $id;
	var $title;
	var $url;
	var $category; 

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

	function seturl($url) {
		$this->url = $url;
	}

	function geturl() {
		return $this->url;
	}

	function setcategory($category) {
		$this->category = $category;
	}

	function getcategory() {
		return $this->category;
	}

}
?>