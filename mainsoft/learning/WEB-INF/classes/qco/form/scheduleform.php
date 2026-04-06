<?
include_once 'ActionForm.php';	
class scheduleform  extends ActionForm {
	
	var $id;
	var $uid;
	var $start_date;
	var $shift0;
	var $note0;
	var $shift1;
	var $note1;
	var $shift2;
	var $note2;
	var $shift3;
	var $note3;
	var $shift4;
	var $note4;
	var $shift5;
	var $note5;
	var $shift6;
	var $note6;

	var $max_hours0;
	var $max_hours1;
	var $max_hours2;
	var $max_hours3;
	var $max_hours4;
	var $max_hours5;
	var $max_hours6;
	var $modify_date;



	function scheduleform() {}	 	
	
	function setid($id) {$this->id = $id;}
	function getid() {return $this->id;}

	function setuid($uid) {$this->uid = $uid;}
	function getuid() {return $this->uid;}

	function setstart_date($start_date) {$this->start_date = $start_date;}
	function getstart_date() {return $this->start_date;}

	function setshift0($shift0) {$this->shift0 = $shift0;}
	function getshift0() {return $this->shift0;}

	function setnote0($note0) {$this->note0 = $note0;}
	function getnote0() {return $this->note0;}

	function setshift1($shift1) {$this->shift1 = $shift1;}
	function getshift1() {return $this->shift1;}

	function setnote1($note1) {$this->note1 = $note1;}
	function getnote1() {return $this->note1;}

	function setshift2($shift2) {$this->shift2 = $shift2;}
	function getshift2() {return $this->shift2;}

	function setnote2($note2) {$this->note2 = $note2;}
	function getnote2() {return $this->note2;}

	function setshift3($shift3) {$this->shift3 = $shift3;}
	function getshift3() {return $this->shift3;}

	function setnote3($note3) {$this->note3 = $note3;}
	function getnote3() {return $this->note3;}

	function setshift4($shift4) {$this->shift4 = $shift4;}
	function getshift4() {return $this->shift4;}

	function setnote4($note4) {$this->note4 = $note4;}
	function getnote4() {return $this->note4;}

	function setshift5($shift5) {$this->shift5 = $shift5;}
	function getshift5() {return $this->shift5;}

	function setnote5($note5) {$this->note5 = $note5;}
	function getnote5() {return $this->note5;}

	function setshift6($shift6) {$this->shift6 = $shift6;}
	function getshift6() {return $this->shift6;}

	function setnote6($note6) {$this->note6 = $note6;}
	function getnote6() {return $this->note6;}

	function setmax_hours0($max_hours0) {$this->max_hours0 = $max_hours0;}
	function getmax_hours0() {return $this->max_hours0;}

	function setmax_hours1($max_hours1) {$this->max_hours1 = $max_hours1;}
	function getmax_hours1() {return $this->max_hours1;}

	function setmax_hours2($max_hours2) {$this->max_hours2 = $max_hours2;}
	function getmax_hours2() {return $this->max_hours2;}

	function setmax_hours3($max_hours3) {$this->max_hours3 = $max_hours3;}
	function getmax_hours3() {return $this->max_hours3;}

	function setmax_hours4($max_hours4) {$this->max_hours4 = $max_hours4;}
	function getmax_hours4() {return $this->max_hours4;}

	function setmax_hours5($max_hours5) {$this->max_hours5 = $max_hours5;}
	function getmax_hours5() {return $this->max_hours5;}

	function setmax_hours6($max_hours6) {$this->max_hours6 = $max_hours6;}
	function getmax_hours6() {return $this->max_hours6;}

	function setmodify_date($modify_date) {$this->modify_date = $modify_date;}
	function getmodify_date() {return $this->modify_date;}
}
?>