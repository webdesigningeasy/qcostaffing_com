<?		  
include_once 'ActionForm.php';	
class profileform  extends ActionForm{
	
	var $id;	
	var $user_name;
	var $password;
	var $company; 	
	var $email;
	var $phone;
	var $fax;

	function profileform() {}	 	
	
	function setid($id) {
		$this->id = $id;
	}
	function getid() {
		return $this->id;
	}
	function setuser_name($user_name) {
		$this->user_name = $user_name;
	}

	function getuser_name() {
		return $this->user_name;
	}

	function setpassword($password) {
		$this->password = $password;
	}

	function getpassword() {
		return $this->password;
	}
	function setcompany($company) {
		$this->company = $company;
	}

	function getcompany() {
		return $this->company;
	}

	function setemail($email) {
		$this->email = $email;
	}

	function getemail() {
		return $this->email;
	}

	function setphone($phone) {
		$this->phone = $phone;
	}

	function getphone() {
		return $this->phone;
	}

	function setfax($fax) {
		$this->fax = $fax;
	}

	function getfax() {
		return $this->fax;
	}
	

}
?>