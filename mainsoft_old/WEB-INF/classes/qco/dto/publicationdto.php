<?
class publicationdto {
	var $id;
	var $name;
	var $size;
	var $type;
	var $tmp_name;
	var $subject;
	var $description;
	var $created_date;

	function attachdto() {}	 	
	
	function set_id($id) {
		$this->id = $id;
	}
	function get_id() {
		return $this->id;
	}
	function set_name($name) {
		$this->name = $name;
	}

	function get_name() {
		return $this->name;
	}

	function set_type($type) {
		$this->type = $type;
	}

	function get_type() {
		return $this->type;
	}
	function set_size($size) {
		$this->size = $size;
	}

	function get_size() {
		return $this->size;
	}

	function set_tmp_name($tmp_name) {
		$this->tmp_name = $tmp_name;
	}

	function get_tmp_name() {
		return $this->tmp_name;
	}
	function set_content($content) {
		$this->content = $content;
	}

	function get_content() {
		return $this->content;
	}


	function set_subject($subject) {
		$this->subject = $subject;
	}

	function get_subject() {
		return $this->subject;
	}

	function set_description($description) {
		$this->description = $description;
	}

	function get_description() {
		return $this->description;
	}

	function set_created_date($created_date) {
		$this->created_date = $created_date;
	}

	function get_created_date() {
		return $this->created_date;
	}

}
?>