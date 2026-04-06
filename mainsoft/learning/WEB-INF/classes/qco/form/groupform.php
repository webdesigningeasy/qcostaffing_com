<?
include_once 'ActionForm.php';	
class groupform  extends ActionForm{
	
	var $id;	
	var $name;
	var $all_department;
	var $all_unit;
	var $all_type;
	var $all_job;

	var $department;
	var $unit;
	var $type;
	var $job;

	var $fid;
	var $all_tutorial;
	var $all_tutorial_id;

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

	function setall_department($all_department) {$this->all_department = $all_department;}
	function getall_department() {return $this->all_department;}

	function setall_unit($all_unit) {$this->all_unit = $all_unit;}
	function getall_unit() {return $this->all_unit;}

	function setall_type($all_type) {$this->all_type = $all_type;}
	function getall_type() {return $this->all_type;}

	function setall_job($all_job) {$this->all_job = $all_job;}
	function getall_job() {return $this->all_job;}

	function setdepartment($department) {$this->department = $department;}
	function getdepartment() {return $this->department;}

	function setunit($unit) {$this->unit = $unit;}
	function getunit() {return $this->unit;}

	function settype($type) {$this->type = $type;}
	function gettype() {return $this->type;}

	function setjob($job) {$this->job = $job;}
	function getjob() {return $this->job;}

	function setfid($fid) {$this->fid = $fid;}
	function getfid() {return $this->fid;}

	function setall_tutorial($all_tutorial) {$this->all_tutorial = $all_tutorial;}
	function getall_tutorial() {return $this->all_tutorial;}

	function setall_tutorial_id($all_tutorial_id) {$this->all_tutorial_id = $all_tutorial_id;}
	function getall_tutorial_id() {return $this->all_tutorial_id;}
}
?>