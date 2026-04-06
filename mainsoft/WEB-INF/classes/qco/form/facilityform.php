<?
include_once 'ActionForm.php';	
class facilityform  extends ActionForm{
	
	var $id;	
	var $name;
	var $address1;
	var $address2;
	var $city;
	var $state;
	var $zipcode;
	var $type_facility;
	var $contact;
	var $phone;
	var $email;
	

	function facilityform() {}	 	
	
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

	function setcity($city) {
		$this->city = $city;
	}

	function getcity() {
		return $this->city;
	}

	function setstate($state) {
		$this->state = $state;
	}

	function getstate() {
		return $this->state;
	}

	function setzipcode($zipcode) {
		$this->zipcode = $zipcode;
	}

	function getzipcode() {
		return $this->zipcode;
	}


	function settype_facility($type_facility) {
		$this->type_facility = $type_facility;
	}

	function gettype_facility() {
		return $this->type_facility;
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

	function setemail($email) {
		$this->email = $email;
	}

	function getemail() {
		return $this->email;
	}

}
?>