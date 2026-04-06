<?		  
class linkdto {
	var $id;
	var $title;
	var $url;
	var $category; 	
	var $created_date;

	function linkdto() {}	 	
	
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

	function set_url($url) {
		$this->url = $url;
	}

	function get_url() {
		return $this->url;
	}
	function set_category($category) {
		$this->category = $category;
	}

	function get_category() {
		return $this->category;
	}

	function set_created_date($created_date) {
		$this->created_date = $created_date;
	}

	function get_created_date() {
		return $this->created_date;
	}
	

}
?>