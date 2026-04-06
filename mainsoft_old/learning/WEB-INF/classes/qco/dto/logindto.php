<?
class logindto {

	var $id;
	var $user_id;
	var $password;
	var $confirm_password;
	var $company;
	var $email;
	var $phone;
	var $fax;
	
	

	function logindto() {}

	function set_id ($id) {
		$this->id = $id;
	}

	function get_id() {
		return $this->id;
	}

	function set_user_id ($user_id) {
		$this->user_id = $user_id;
	}

	function get_user_id() {
		return $this->user_id;
	}

	function set_password ($password) {
		$this->password = $password;
	}

	function get_password() {
		return $this->password;
	}

	function set_confirm_password ($confirm_password) {
		$this->confirm_password = $confirm_password;
	}

	function get_confirm_password() {
		return $this->confirm_password;
	}

	function set_company ($company) {
		$this->company = $company;
	}

	function get_company() {
		return $this->company;
	}

	function set_email ($email) {
		$this->email = $email;
	}

	function get_email() {
		return $this->email;
	}

	function set_phone ($phone) {
		$this->phone = $phone;
	}

	function get_phone() {
		return $this->phone;
	}

	function set_fax ($fax) {
		$this->fax = $fax;
	}

	function get_fax() {
		return $this->fax;
	}
	
	
    
}
?>