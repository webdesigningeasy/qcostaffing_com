<?		  
class sitecontentdto {
	var $id;
	var $title;
	var $name_id;
	var $description; 	
	var $created_date;

	function sitecontentdto() {}	 	
	
	function set_id($id) {
		$this->id = $id;
	}
	function get_id() {
		return $this->id;
	}
	function set_title($title) {
		$this->title = $title;
	}

	function get_title() {
		return $this->title;
	}

	function set_name_id($name_id) {
		$this->name_id = $name_id;
	}

	function get_name_id() {
		return $this->name_id;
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