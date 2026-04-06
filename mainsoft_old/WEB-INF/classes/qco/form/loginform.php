<?
include_once 'ActionForm.php';
class loginform extends ActionForm {
	
	var $id;
	var $user_id;
	var $password;
	var $confirm_password;
	
	
	function loginform() {}

	
	function setid ($id) {
		$this->id = $id;
	}

	function getid() {
		return $this->id;
	}

	function setuser_id ($user_id) {
		$this->user_id = $user_id;
	}

	function getuser_id() {
		return $this->user_id;
	}

	function setpassword ($password) {
		$this->password = $password;
	}

	function getpassword() {
		return $this->password;
	}

	function setconfirm_password ($confirm_password) {
		$this->confirm_password = $confirm_password;
	}

	function getconfirm_password() {
		return $this->confirm_password;
	}
	
	
	
}
?>