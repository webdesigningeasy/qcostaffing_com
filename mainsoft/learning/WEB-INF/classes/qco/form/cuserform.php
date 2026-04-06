<?
include_once 'ActionForm.php';
class cuserform extends ActionForm {

	var $id;
	var $fname;
	var $lname;
	var $userid;
	var $password1;
	var $code;
	var $facility_name;
	var $email;
	var $active;
	var $checktype;
	var $all_department;
	var $all_unit;
	var $all_type;
	var $all_job;
	var $admin;
	var $main_admin;
	var $super_admin;
	var $cdate;
	var $completed;

	var $gid;
	var $gname;
	var $fid;
	var $tutorial_id;
	var $tutorial;
	
	function cuserform() {}

	function setid ($id) {$this->id = $id;}
	function getid() {return $this->id;}

	function setfname ($fname) {$this->fname = $fname;}
	function getfname() {return $this->fname;}

	function setlname ($lname) {$this->lname = $lname;}
	function getlname() {return $this->lname;}

	function setuserid ($userid) {$this->userid = $userid;}
	function getuserid() {return $this->userid;}

	function setpassword1 ($password1) {$this->password1 = $password1;}
	function getpassword1() {return $this->password1;}

	function setcode ($code) {$this->code = $code;}
	function getcode() {return $this->code;}

	function setfacility_name ($facility_name) {$this->facility_name = $facility_name;}
	function getfacility_name() {return $this->facility_name;}

	function setemail ($email) {$this->email = $email;}
	function getemail() {return $this->email;}

	function setactive ($active) {$this->active = $active;}
	function getactive() {return $this->active;}

	function setchecktype ($checktype) {$this->checktype = $checktype;}
	function getchecktype() {return $this->checktype;}

	function setall_department($all_department) {$this->all_department = $all_department;}
	function getall_department() {return $this->all_department;}

	function setall_unit($all_unit) {$this->all_unit = $all_unit;}
	function getall_unit() {return $this->all_unit;}

	function setall_type($all_type) {$this->all_type = $all_type;}
	function getall_type() {return $this->all_type;}

	function setall_job($all_job) {$this->all_job = $all_job;}
	function getall_job() {return $this->all_job;}

	function setadmin($admin) {$this->admin = $admin;}
	function getadmin() {return $this->admin;}

	function setmain_admin($main_admin) {$this->main_admin = $main_admin;}
	function getmain_admin() {return $this->main_admin;}

	function setgid($gid) {$this->gid = $gid;}
	function getgid() {return $this->gid;}

	function setgname($gname) {$this->gname = $gname;}
	function getgname() {return $this->gname;}

	function setfid($fid) {$this->fid = $fid;}
	function getfid() {return $this->fid;}

	function setsuper_admin($super_admin) {$this->super_admin = $super_admin;}
	function getsuper_admin() {return $this->super_admin;}

	function settutorial_id($tutorial_id) {$this->tutorial_id = $tutorial_id;}
	function gettutorial_id() {return $this->tutorial_id;}

	function settutorial($tutorial) {$this->tutorial = $tutorial;}
	function gettutorial() {return $this->tutorial;}

	function setcdate($cdate) {$this->cdate = $cdate;}
	function getcdate() {return $this->cdate;}

	function setcompleted($completed) {$this->completed = $completed;}
	function getcompleted() {return $this->completed;}
	
}
?>