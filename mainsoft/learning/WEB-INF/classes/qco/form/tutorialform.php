<?
include_once 'ActionForm.php';
class tutorialform extends ActionForm {

	var $id;
	var $title;
	var $description1;
	var $active;

	var $qid;
	var $q;
	var $q1;
	var $q2;
	var $q3;
	var $q4;
	var $ans;
	var $fid;
	var $category;
	var $category_name;
	var $hours;
	
	function tutorialform() {}

	function setid ($id) {$this->id = $id;}
	function getid() {return $this->id;}

	function settitle ($title) {$this->title = $title;}
	function gettitle() {return $this->title;}

	function setdescription1 ($description1) {$this->description1 = $description1;}
	function getdescription1() {return $this->description1;}

	function setqid ($qid) {$this->qid = $qid;}
	function getqid() {return $this->qid;}

	function setq ($q) {$this->q = $q;}
	function getq() {return $this->q;}

	function setq1 ($q1) {$this->q1 = $q1;}
	function getq1() {return $this->q1;}

	function setq2 ($q2) {$this->q2 = $q2;}
	function getq2() {return $this->q2;}

	function setq3 ($q3) {$this->q3 = $q3;}
	function getq3() {return $this->q3;}

	function setq4 ($q4) {$this->q4 = $q4;}
	function getq4() {return $this->q4;}
	
	function setans ($ans) {$this->ans = $ans;}
	function getans() {return $this->ans;}

	function setfid ($fid) {$this->fid = $fid;}
	function getfid() {return $this->fid;}
	
	function setcategory ($category) {$this->category = $category;}
	function getcategory() {return $this->category;}

	function setcategory_name ($category_name) {$this->category_name = $category_name;}
	function getcategory_name() {return $this->category_name;}

	function setactive ($active) {$this->active = $active;}
	function getactive() {return $this->active;}

	function sethours($hours) {
		$this->hours = $hours;
	}
	function gethours() {
		return $this->hours;
	}
}
?>