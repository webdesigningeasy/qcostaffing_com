<?
class aboutusdto {
	var $id;
	var $nameid;
	var $description;
	var $title;
	var $createddate;
	var $updateddate;
	

	function aboutusdto() {}	 	
	
	function set_id($id) {
		$this->id = $id;
	}
	function get_id() {
		return $this->id;
	}
	function set_nameid($nameid) {
		$this->nameid = $nameid;
	}

	function get_nameid() {
		return $this->nameid;
	}

	function set_description($description) {
		$this->description = $description;
	}

	function get_description() {
		return $this->description;
	}
	
	function set_title($title) {
		$this->title = $title;
	}

	function get_title() {
		return $this->title;
	}

	function set_createddate($createddate) {
		$this->createddate = $createddate;
	}

	function get_createddate() {
		return $this->createddate;
	}
	
	function set_updateddate($updateddate) {
		$this->updateddate = $updateddate;
	}

	function get_updateddate() {
		return $this->updateddate;
	}

}
?>