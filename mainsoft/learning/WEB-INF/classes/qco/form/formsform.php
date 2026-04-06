<?
include_once 'ActionForm.php';	
class formsform  extends ActionForm {
	
	var $id;	
	var $title;
	var $filedata;
	var $filename;
	var $typeform;
	var $fname;
	var $uid;
	var $formskillsid;
	var $username;

	function formsform() {}	 	
	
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

	function setfiledata($filedata) {
		$this->filedata = $filedata;
	}

	function getfiledata() {
		return $this->filedata;
	}

	function setfilename($filename) {
		$this->filename = $filename;
	}

	function getfilename() {
		return $this->filename;
	}

	function settypeform($typeform) {
		$this->typeform = $typeform;
	}

	function gettypeform() {
		return $this->typeform;
	}

	function setfname($fname) {
		$this->fname = $fname;
	}

	function getfname() {
		return $this->fname;
	}

	function setuid($uid) {
		$this->uid = $uid;
	}

	function getuid() {
		return $this->uid;
	}

	function setformskillsid($formskillsid) {
		$this->formskillsid = $formskillsid;
	}

	function getformskillsid() {
		return $this->formskillsid;
	}

	function setusername($username) {
		$this->username = $username;
	}

	function getusername() {
		return $this->username;
	}

}
?>