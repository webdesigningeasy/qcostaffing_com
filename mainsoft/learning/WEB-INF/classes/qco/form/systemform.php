<?
include_once 'ActionForm.php';	
class systemform  extends ActionForm{
	
	var $id;	
	var $name;
	var $address1;
	var $address2;
	var $contact;
	var $phone;
	var $sid;
	var $all_facility;
	var $fname;

	function systemform() {}	 	
	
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

	function setaddress1($address1) {
		$this->address1 = $address1;
	}

	function getaddress1() {
		return $this->address1;
	}

	function setaddress2($address2) {
		$this->address2 = $address2;
	}

	function getaddress2() {
		return $this->address2;
	}

	
	function setcontact($contact) {
		$this->contact = $contact;
	}

	function getcontact() {
		return $this->contact;
	}

	function setphone($phone) {
		$this->phone = $phone;
	}

	function getphone() {
		return $this->phone;
	}

	
	function setsid($sid) {
		$this->sid = $sid;
	}

	function getsid() {
		return $this->sid;
	}

	
	function setfname ($fname) {$this->fname = $fname;}
	function getfname() {return $this->fname;}
	
	function setall_facility ($all_facility) {$this->all_facility = $all_facility;}
	function getall_facility() {return $this->all_facility;}

}
?>