<?
include_once 'ActionForm.php';	
class cfacilityform  extends ActionForm{
	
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
	var $code;
	var $logo;
	var $all_department;
	var $all_unit;
	var $all_type;
	var $all_job;
	var $title;
	var $description1;
	var $due_date;
	var $mark;
	var $fname;
	var $lname;
	var $userid;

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
	
	function setcode($code) {
		$this->code = $code;
	}

	function getcode() {
		return $this->code;
	}

	function setlogo($logo) {$this->logo = $logo;}
	function getlogo() {return $this->logo;}

	function setall_department($all_department) {$this->all_department = $all_department;}
	function getall_department() {return $this->all_department;}

	function setall_unit($all_unit) {$this->all_unit = $all_unit;}
	function getall_unit() {return $this->all_unit;}

	function setall_type($all_type) {$this->all_type = $all_type;}
	function getall_type() {return $this->all_type;}

	function setall_job($all_job) {$this->all_job = $all_job;}
	function getall_job() {return $this->all_job;}

	function settitle ($title) {$this->title = $title;}
	function gettitle() {return $this->title;}

	function setdescription1 ($description1) {$this->description1 = $description1;}
	function getdescription1() {return $this->description1;}

	function setdue_date ($due_date) {$this->due_date = $due_date;}
	function getdue_date() {return $this->due_date;}

	function setmark ($mark) {$this->mark = $mark;}
	function getmark() {return $this->mark;}

	function setfname ($fname) {$this->fname = $fname;}
	function getfname() {return $this->fname;}

	function setlname ($lname) {$this->lname = $lname;}
	function getlname() {return $this->lname;}

	function setuserid ($userid) {$this->userid = $userid;}
	function getuserid() {return $this->userid;}

}
?>