<?		  
class profiledto {
	var $id;
	var $user_name;
	var $password;
	var $company; 	
	var $email;
	var $phone;
	var $fax;

	function profiledto() {}	 	
	
	function set_id($id) {
		$this->id = $id;
	}
	function get_id() {
		return $this->id;
	}
	function set_user_name($user_name) {
		$this->user_name = $user_name;
	}

	function get_user_name() {
		return $this->user_name;
	}

	function set_password($password) {
		$this->password = $password;
	}

	function get_password() {
		return $this->password;
	}
	function set_company($company) {
		$this->company = $company;
	}

	function get_company() {
		return $this->company;
	}

	function set_email($email) {
		$this->email = $email;
	}

	function get_email() {
		return $this->email;
	}
	

	function set_phone($phone) {
		$this->phone = $phone;
	}

	function get_phone() {
		return $this->phone;
	}

	function set_fax($fax) {
		$this->fax = $fax;
	}

	function get_fax() {
		return $this->fax;
	}
	

}
?>