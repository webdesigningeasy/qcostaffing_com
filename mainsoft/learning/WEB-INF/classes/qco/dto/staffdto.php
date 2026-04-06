<?
class staffdto {

	var $id;
	var $title;
	var $description;
	
	function staffdto() {}

	function set_id ($id) {
		$this->id = $id;
	}

	function get_id() {
		return $this->id;
	}

	function set_title ($title) {
		$this->title = $title;
	}

	function get_title() {
		return $this->title;
	}

	function set_description ($description) {
		$this->description = $description;
	}

	function get_description() {
		return $this->description;
	} 
}
?>