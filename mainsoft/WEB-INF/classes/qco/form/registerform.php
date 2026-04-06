<?
include_once 'ActionForm.php';

class registerform extends ActionForm {

	var $id;
	var $lname;
	var $fname;
	var $m_initial;
	var $maiden_name;
	var $social_security_number;
	var $home_phone;
	var $cell_phone;
	var $work_number;
	var $us_citizen;
	var $driver_license;
	var $birth_date_dd;
	var $birth_date_mm;
	var $birth_date_yy;
	var $birth_date;
	var $emergency;
	var $relationship_applicant;
	var $phone;
	var $emergency_address;
	var $street;
	var $email;
	var $city;
	var $state;
	var $zipcode;
	var $p_street;
	var $p_city;
	var $p_state;
	var $p_zipcode;
	var $available_duty;
	var $available_dutytime;
	var $available_day_monday;
	var $available_day_tuesday;
	var $available_day_wednesday;
	var $available_day_thursday;
	var $available_day_friday;
	var $available_day_saturday;
	var $available_day_sunday;
	var $license_certification;
	var $number;
	var $issuing_organization;
	var $expiration_dd;
	var $expiration_mm;
	var $expiration_yy;
	var $expiration_date;

	var $education_type;
	var $name_school_address;
	var $course;
	var $diploma;
	var $years_completed;
	var $other_skills;
	var $present_employer;
	var $present_organization;
	var $present_supervisor;
	var $present_address;
	var $verify_employment_phone;
	var $employment_dates_dd;
	var $employment_dates_mm;
	var $employment_dates_yy;
	var $employment_salary;
	var $reason_leaving;
	var $liability_carrier;
	var $liability_contact;
	var $liability_amount;
	var $liability_expiration_dd;
	var $liability_expiration_mm;
	var $liability_expiration_yy;
	var $liability_expiration;
	var $liability_phone;
	var $liability_malpractice;
	var $liability_pending;
	var $disciplinary_accommodation;
	var $disciplinary_dependency;
	var $disciplinary_authorization;
	var $disciplinary_arrested;
	var $disciplinary_reprimanded;
	var $disciplinary_disciplined;
	var $references_name;
	var $references_address;
	var $references_title;
	var $references_phone;
	var $created_date;
	var $userid;
	var $password1;
	var $confirm_password;
	var $new_password;
	var $app_house;
	var $license_body;
	var $counter;
	var $educounter;
	var $education_body;
	var $workcounter;
	var $work_body;
	var $refcounter;
	var $ref_body;
	var $work_experience_to_mm;
	var $work_experience_to_yy;
	var $work_experience_to;

	var $work_experience_from_mm;
	var $work_experience_from_yy;
	var $work_experience_from;

	var $hear_about;
	var $comment;
	var $full_additional_array;
	var $active;
	var $initial;
	var $last_login;
	var $disciplines;

	
	function registerform() {}

	function setid ($id) {
		$this->id = $id;
		}

	function getid() {
		return $this->id;
	}
				
	function setlname ($lname) {
		$this->lname = $lname;
		}

	function getlname() {
		return $this->lname;
	}
				
	function setfname ($fname) {
		$this->fname = $fname;
		}

	function getfname() {
		return $this->fname;
	}
				
	function setm_initial ($m_initial) {
		$this->m_initial = $m_initial;
		}

	function getm_initial() {
		return $this->m_initial;
	}

	function setmaiden_name ($maiden_name) {
		$this->maiden_name = $maiden_name;
		}

	function getmaiden_name() {
		return $this->maiden_name;
	}
				
	function setsocial_security_number ($social_security_number) {
		$this->social_security_number = $social_security_number;
		}

	function getsocial_security_number() {
		return $this->social_security_number;
	}
				
	function sethome_phone ($home_phone) {
		$this->home_phone = $home_phone;
		}

	function gethome_phone() {
		return $this->home_phone;
	}
				
	function setcell_phone ($cell_phone) {
		$this->cell_phone = $cell_phone;
		}

	function getcell_phone() {
		return $this->cell_phone;
	}
				
	function setwork_number ($work_number) {
		$this->work_number = $work_number;
		}

	function getwork_number() {
		return $this->work_number;
	}
				
	function setus_citizen ($us_citizen) {
		$this->us_citizen = $us_citizen;
		}

	function getus_citizen() {
		return $this->us_citizen;
	}
				
	function setdriver_license ($driver_license) {
		$this->driver_license = $driver_license;
		}

	function getdriver_license() {
		return $this->driver_license;
	}
				
	function setbirth_date_dd ($birth_date_dd) {
		$this->birth_date_dd = $birth_date_dd;
		}

	function getbirth_date_dd() {
		return $this->birth_date_dd;
	}
				
	function setbirth_date_mm ($birth_date_mm) {
		$this->birth_date_mm = $birth_date_mm;
		}

	function getbirth_date_mm() {
		return $this->birth_date_mm;
	}
				
	function setbirth_date_yy ($birth_date_yy) {
		$this->birth_date_yy = $birth_date_yy;
		}

	function getbirth_date_yy() {
		return $this->birth_date_yy;
	}

	function setbirth_date ($birth_date) {
		$this->birth_date = $birth_date;
		}

	function getbirth_date() {
		return $this->birth_date;
	}
				
	function setemergency ($emergency) {
		$this->emergency = $emergency;
		}

	function getemergency() {
		return $this->emergency;
	}
				
	function setrelationship_applicant ($relationship_applicant) {
		$this->relationship_applicant = $relationship_applicant;
		}

	function getrelationship_applicant() {
		return $this->relationship_applicant;
	}
				
	function setphone ($phone) {
		$this->phone = $phone;
		}

	function getphone() {
		return $this->phone;
	}
				
	function setemergency_address ($emergency_address) {
		$this->emergency_address = $emergency_address;
		}

	function getemergency_address() {
		return $this->emergency_address;
	}
				
	function setstreet ($street) {
		$this->street = $street;
		}

	function getstreet() {
		return $this->street;
	}
				
	function setemail ($email) {
		$this->email = $email;
		}

	function getemail() {
		return $this->email;
	}
				
	function setcity ($city) {
		$this->city = $city;
		}

	function getcity() {
		return $this->city;
	}
				
	function setstate ($state) {
		$this->state = $state;
		}

	function getstate() {
		return $this->state;
	}
				
	function setzipcode ($zipcode) {
		$this->zipcode = $zipcode;
		}

	function getzipcode() {
		return $this->zipcode;
	}
				
	function setp_street ($p_street) {
		$this->p_street = $p_street;
		}

	function getp_street() {
		return $this->p_street;
	}
				
	function setp_city ($p_city) {
		$this->p_city = $p_city;
		}

	function getp_city() {
		return $this->p_city;
	}
				
	function setp_state ($p_state) {
		$this->p_state = $p_state;
		}

	function getp_state() {
		return $this->p_state;
	}
				
	function setp_zipcode ($p_zipcode) {
		$this->p_zipcode = $p_zipcode;
		}

	function getp_zipcode() {
		return $this->p_zipcode;
	}
				
	function setavailable_duty ($available_duty) {
		$this->available_duty = $available_duty;
		}

	function getavailable_duty() {
		return $this->available_duty;
	}
				
	function setavailable_dutytime ($available_dutytime) {
		$this->available_dutytime = $available_dutytime;
		}

	function getavailable_dutytime() {
		return $this->available_dutytime;
	}
				
	function setavailable_day_monday ($available_day_monday) {
		$this->available_day_monday = $available_day_monday;
		}

	function getavailable_day_monday() {
		return $this->available_day_monday;
	}

	function setavailable_day_tuesday ($available_day_tuesday) {
		$this->available_day_tuesday = $available_day_tuesday;
		}

	function getavailable_day_tuesday() {
		return $this->available_day_tuesday;
	}

	function setavailable_day_wednesday ($available_day_wednesday) {
		$this->available_day_wednesday = $available_day_wednesday;
		}

	function getavailable_day_wednesday() {
		return $this->available_day_wednesday;
	}

	function setavailable_day_thursday ($available_day_thursday) {
		$this->available_day_thursday = $available_day_thursday;
		}

	function getavailable_day_thursday() {
		return $this->available_day_thursday;
	}

	function setavailable_day_friday ($available_day_friday) {
		$this->available_day_friday = $available_day_friday;
		}

	function getavailable_day_friday() {
		return $this->available_day_friday;
	}

	function setavailable_day_saturday ($available_day_saturday) {
		$this->available_day_saturday = $available_day_saturday;
		}

	function getavailable_day_saturday() {
		return $this->available_day_saturday;
	}

	function setavailable_day_sunday ($available_day_sunday) {
		$this->available_day_sunday = $available_day_sunday;
		}

	function getavailable_day_sunday() {
		return $this->available_day_sunday;
	}
				
	function setlicense_certification ($license_certification) {
		$this->license_certification = $license_certification;
		}

	function getlicense_certification() {
		return $this->license_certification;
	}
				
	function setnumber ($number) {
		$this->number = $number;
		}

	function getnumber() {
		return $this->number;
	}
				
	function setissuing_organization ($issuing_organization) {
		$this->issuing_organization = $issuing_organization;
		}

	function getissuing_organization() {
		return $this->issuing_organization;
	}
				
	function setexpiration_dd ($expiration_dd) {
		$this->expiration_dd = $expiration_dd;
		}

	function getexpiration_dd() {
		return $this->expiration_dd;
	}
				
	function setexpiration_mm ($expiration_mm) {
		$this->expiration_mm = $expiration_mm;
		}

	function getexpiration_mm() {
		return $this->expiration_mm;
	}
				
	function setexpiration_yy ($expiration_yy) {
		$this->expiration_yy = $expiration_yy;
		}

	function getexpiration_yy() {
		return $this->expiration_yy;
	}
	
	function setexpiration_date ($expiration_date) {
		$this->expiration_date = $expiration_date;
		}

	function getexpiration_date() {
		return $this->expiration_date;
	}
				
	function seteducation_type ($education_type) {
		$this->education_type = $education_type;
		}

	function geteducation_type() {
		return $this->education_type;
	}
				
	function setname_school_address ($name_school_address) {
		$this->name_school_address = $name_school_address;
		}

	function getname_school_address() {
		return $this->name_school_address;
	}
				
	function setcourse ($course) {
		$this->course = $course;
		}

	function getcourse() {
		return $this->course;
	}
				
	function setdiploma ($diploma) {
		$this->diploma = $diploma;
		}

	function getdiploma() {
		return $this->diploma;
	}
				
	function setyears_completed ($years_completed) {
		$this->years_completed = $years_completed;
		}

	function getyears_completed() {
		return $this->years_completed;
	}
				
	function setother_skills ($other_skills) {
		$this->other_skills = $other_skills;
		}

	function getother_skills() {
		return $this->other_skills;
	}
				
	function setpresent_employer ($present_employer) {
		$this->present_employer = $present_employer;
		}

	function getpresent_employer() {
		return $this->present_employer;
	}
				
	function setpresent_organization ($present_organization) {
		$this->present_organization = $present_organization;
		}

	function getpresent_organization() {
		return $this->present_organization;
	}
				
	function setpresent_supervisor ($present_supervisor) {
		$this->present_supervisor = $present_supervisor;
		}

	function getpresent_supervisor() {
		return $this->present_supervisor;
	}
				
	function setpresent_address ($present_address) {
		$this->present_address = $present_address;
		}

	function getpresent_address() {
		return $this->present_address;
	}
				
	function setverify_employment_phone ($verify_employment_phone) {
		$this->verify_employment_phone = $verify_employment_phone;
		}

	function getverify_employment_phone() {
		return $this->verify_employment_phone;
	}
				
	function setemployment_dates_dd ($employment_dates_dd) {
		$this->employment_dates_dd = $employment_dates_dd;
		}

	function getemployment_dates_dd() {
		return $this->employment_dates_dd;
	}
				
	function setemployment_dates_mm ($employment_dates_mm) {
		$this->employment_dates_mm = $employment_dates_mm;
		}

	function getemployment_dates_mm() {
		return $this->employment_dates_mm;
	}
				
	function setemployment_dates_yy ($employment_dates_yy) {
		$this->employment_dates_yy = $employment_dates_yy;
		}

	function getemployment_dates_yy() {
		return $this->employment_dates_yy;
	}
				
	function setemployment_salary ($employment_salary) {
		$this->employment_salary = $employment_salary;
		}

	function getemployment_salary() {
		return $this->employment_salary;
	}
				
	function setreason_leaving ($reason_leaving) {
		$this->reason_leaving = $reason_leaving;
		}

	function getreason_leaving() {
		return $this->reason_leaving;
	}
				
	function setliability_carrier ($liability_carrier) {
		$this->liability_carrier = $liability_carrier;
		}

	function getliability_carrier() {
		return $this->liability_carrier;
	}
				
	function setliability_contact ($liability_contact) {
		$this->liability_contact = $liability_contact;
		}

	function getliability_contact() {
		return $this->liability_contact;
	}
				
	function setliability_amount ($liability_amount) {
		$this->liability_amount = $liability_amount;
		}

	function getliability_amount() {
		return $this->liability_amount;
	}
				
	function setliability_expiration_dd ($liability_expiration_dd) {
		$this->liability_expiration_dd = $liability_expiration_dd;
		}

	function getliability_expiration_dd() {
		return $this->liability_expiration_dd;
	}

	function setliability_expiration_mm ($liability_expiration_mm) {
		$this->liability_expiration_mm = $liability_expiration_mm;
		}

	function getliability_expiration_mm() {
		return $this->liability_expiration_mm;
	}

	function setliability_expiration_yy ($liability_expiration_yy) {
		$this->liability_expiration_yy = $liability_expiration_yy;
		}

	function getliability_expiration_yy() {
		return $this->liability_expiration_yy;
	}

	function setliability_expiration ($liability_expiration) {
		$this->liability_expiration = $liability_expiration;
		}

	function getliability_expiration() {
		return $this->liability_expiration;
	}
				
	function setliability_phone ($liability_phone) {
		$this->liability_phone = $liability_phone;
		}

	function getliability_phone() {
		return $this->liability_phone;
	}
				
	function setliability_malpractice ($liability_malpractice) {
		$this->liability_malpractice = $liability_malpractice;
		}

	function getliability_malpractice() {
		return $this->liability_malpractice;
	}
				
	function setliability_pending ($liability_pending) {
		$this->liability_pending = $liability_pending;
		}

	function getliability_pending() {
		return $this->liability_pending;
	}
				
	function setdisciplinary_accommodation ($disciplinary_accommodation) {
		$this->disciplinary_accommodation = $disciplinary_accommodation;
		}

	function getdisciplinary_accommodation() {
		return $this->disciplinary_accommodation;
	}
				
	function setdisciplinary_dependency ($disciplinary_dependency) {
		$this->disciplinary_dependency = $disciplinary_dependency;
		}

	function getdisciplinary_dependency() {
		return $this->disciplinary_dependency;
	}
				
	function setdisciplinary_authorization ($disciplinary_authorization) {
		$this->disciplinary_authorization = $disciplinary_authorization;
		}

	function getdisciplinary_authorization() {
		return $this->disciplinary_authorization;
	}
				
	function setdisciplinary_arrested ($disciplinary_arrested) {
		$this->disciplinary_arrested = $disciplinary_arrested;
		}

	function getdisciplinary_arrested() {
		return $this->disciplinary_arrested;
	}
				
	function setdisciplinary_reprimanded ($disciplinary_reprimanded) {
		$this->disciplinary_reprimanded = $disciplinary_reprimanded;
		}

	function getdisciplinary_reprimanded() {
		return $this->disciplinary_reprimanded;
	}
				
	function setdisciplinary_disciplined ($disciplinary_disciplined) {
		$this->disciplinary_disciplined = $disciplinary_disciplined;
		}

	function getdisciplinary_disciplined() {
		return $this->disciplinary_disciplined;
	}
				
	function setreferences_name ($references_name) {
		$this->references_name = $references_name;
		}

	function getreferences_name() {
		return $this->references_name;
	}
				
	function setreferences_address ($references_address) {
		$this->references_address = $references_address;
		}

	function getreferences_address() {
		return $this->references_address;
	}
				
	function setreferences_title ($references_title) {
		$this->references_title = $references_title;
		}

	function getreferences_title() {
		return $this->references_title;
	}
	
	function setreferences_phone ($references_phone) {
		$this->references_phone = $references_phone;
		}

	function getreferences_phone() {
		return $this->references_phone;
	}

	function setcreated_date ($created_date) {
		$this->created_date = $created_date;
		}

	function getcreated_date() {
		return $this->created_date;
	}

	function setpassword1 ($password1) {
		$this->password1 = $password1;
		}

	function getpassword1() {
		return $this->password1;
	}

	function setuserid ($userid) {
		$this->userid = $userid;
		}

	function getuserid() {
		return $this->userid;
	}

	function setconfirm_password ($confirm_password) {
		$this->confirm_password = $confirm_password;
		}

	function getconfirm_password() {
		return $this->confirm_password;
	}

	function setnew_password ($new_password) {
		$this->new_password = $new_password;
	}

	function getnew_password() {
		return $this->new_password;
	}

	function setapp_house ($app_house) {
		$this->app_house = $app_house;
	}

	function getapp_house() {
		return $this->app_house;
	}

	function setlicense_body ($license_body) {
		$this->license_body = $license_body;
	}

	function getlicense_body() {
		return $this->license_body;
	}

	function setcounter ($counter) {
		$this->counter = $counter;
	}

	function getcounter() {
		return $this->counter;
	}

	function seteducounter ($educounter) {
		$this->educounter = $educounter;
	}

	function geteducounter() {
		return $this->educounter;
	}
	function seteducation_body ($education_body) {
		$this->education_body = $education_body;
	}

	function geteducation_body() {
		return $this->education_body;
	}

	function setworkcounter ($workcounter) {
		$this->workcounter = $workcounter;
	}

	function getworkcounter() {
		return $this->workcounter;
	}
	function setwork_body ($work_body) {
		$this->work_body = $work_body;
	}

	function getwork_body() {
		return $this->work_body;
	}

	function setrefcounter ($refcounter) {
		$this->refcounter = $refcounter;
	}

	function getrefcounter() {
		return $this->refcounter;
	}
	
	function setref_body ($ref_body) {
		$this->ref_body = $ref_body;
	}

	function getref_body() {
		return $this->ref_body;
	}

	function setwork_experience_to_mm ($work_experience_to_mm) {
		$this->work_experience_to_mm = $work_experience_to_mm;
	}

	function getwork_experience_to_mm() {
		return $this->work_experience_to_mm;
	}

	function setwork_experience_to ($work_experience_to) {
		$this->work_experience_to = $work_experience_to;
	}

	function getwork_experience_to() {
		return $this->work_experience_to;
	}

	function setwork_experience_to_yy ($work_experience_to_yy) {
		$this->work_experience_to_yy = $work_experience_to_yy;
	}

	function getwork_experience_to_yy() {
		return $this->work_experience_to_yy;
	}
	
	function setwork_experience_from ($work_experience_from) {
		$this->work_experience_from = $work_experience_from;
	}

	function getwork_experience_from() {
		return $this->work_experience_from;
	}

	function setwork_experience_from_mm ($work_experience_from_mm) {
		$this->work_experience_from_mm = $work_experience_from_mm;
	}

	function getwork_experience_from_mm() {
		return $this->work_experience_from_mm;
	}

	function setwork_experience_from_yy ($work_experience_from_yy) {
		$this->work_experience_from_yy = $work_experience_from_yy;
	}

	function getwork_experience_from_yy() {
		return $this->work_experience_from_yy;
	}

	function sethear_about ($hear_about) {
		$this->hear_about = $hear_about;
	}

	function gethear_about() {
		return $this->hear_about;
	}

	function setcomment ($comment) {
		$this->comment = $comment;
	}

	function getcomment() {
		return $this->comment;
	}

	function setfull_additional_array ($full_additional_array) {
		$this->full_additional_array = $full_additional_array;
	}

	function getfull_additional_array() {
		return $this->full_additional_array;
	}

	function setactive ($active) {
		$this->active = $active;
	}

	function getactive() {
		return $this->active;
	}

	function setinitial ($initial) {
		$this->initial = $initial;
	}

	function getinitial() {
		return $this->initial;
	}


	function setlast_login ($last_login) {
		$this->last_login = $last_login;
	}

	function getlast_login() {
		return $this->last_login;
	}

	function setdisciplines ($disciplines) {
		$this->disciplines = $disciplines;
	}

	function getdisciplines() {
		return $this->disciplines;
	}

	


}
?>