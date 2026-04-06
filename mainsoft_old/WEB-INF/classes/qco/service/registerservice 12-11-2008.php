<?php
include_once 'registerform.php';
class registerservice{

	var $db;
	var $query_util;
	
	function registerservice($db,$query_util){
		$this->db=$db;		
		$this->query_util=$query_util;
	
	}

	function insert_info($form) {  		
		if ($form->getlname() && $form->getfname() && $form->getuserid()){

			$available_day = "";
			if ($form->getavailable_day_monday())
				$available_day .= $form->getavailable_day_monday().',';
			if ($form->getavailable_day_tuesday())
				$available_day .= $form->getavailable_day_tuesday().',';
			if ($form->getavailable_day_wednesday())
				$available_day .= $form->getavailable_day_wednesday().',';
			if ($form->getavailable_day_thursday())
				$available_day .= $form->getavailable_day_thursday().',';
			if ($form->getavailable_day_friday())
				$available_day .= $form->getavailable_day_friday().',';
			if ($form->getavailable_day_saturday())
				$available_day .= $form->getavailable_day_saturday().',';
			if ($form->getavailable_day_sunday())
				$available_day .= $form->getavailable_day_sunday().',';
			
			$birth_date = explode("/", $form->getbirth_date());
			if ($form->getexpiration_date())
				$expiration_date = explode("/", $form->getexpiration_date());
			else
				$expiration_date = array(00,00,0000);
			if ($form->getliability_expiration())
				$liability_expiration = explode("/", $form->getliability_expiration());
			else
				$liability_expiration = array(00,00,0000);
			

			$param[0]=$form->getlname();
			$param[1]=$form->getfname();
			$param[2]=$form->getm_initial();
			$param[3]=$form->getmaiden_name();
			$param[4]=$form->getsocial_security_number();
			$param[5]=$form->gethome_phone();
			$param[6]=$form->getcell_phone();
			$param[7]=$form->getwork_number();
			$param[8]=$form->getus_citizen();
			$param[9]=$form->getdriver_license();
			$param[10]=$birth_date[2].'-'.$birth_date[0].'-'.$birth_date[1];
			$param[11]=$form->getemergency();
			$param[12]=$form->getrelationship_applicant();
			$param[13]=$form->getphone();
			$param[14]=$form->getemergency_address();
			$param[15]=$form->getstreet();
			$param[16]=$form->getemail();
			$param[17]=$form->getcity();
			$param[18]=$form->getstate();
			$param[19]=$form->getzipcode();
			$param[20]=$form->getp_street();
			$param[21]=$form->getp_city();
			$param[22]=$form->getp_state();
			$param[23]=$form->getp_zipcode();
			$param[24]=$form->getavailable_duty();
			$param[25]=$form->getavailable_dutytime();
			$param[26] = $available_day;
			$param[27]=$form->getlicense_certification();
			$param[28]=$form->getnumber();
			$param[29]=$form->getissuing_organization();
			$param[30]=$expiration_date[2].'-'.$expiration_date[0].'-'.$expiration_date[1];
			$param[31]=$form->geteducation_type();
			$param[32]=$form->getname_school_address();
			$param[33]=$form->getcourse();
			$param[34]=$form->getdiploma();
			$param[35]=$form->getyears_completed();
			$param[36]=$form->getother_skills();
			$param[37]=$form->getpresent_employer();
			$param[38]=$form->getpresent_organization();
			$param[39]=$form->getpresent_supervisor();
			$param[40]=$form->getpresent_address();
			$param[41]=$form->getverify_employment_phone();	
			//$param[42]=$form->getemployment_dates_yy().'-'.$form->getemployment_dates_mm().'-'.$form->getemployment_dates_dd();
			$param[42] = "";
			$param[43]=$form->getemployment_salary();
			$param[44]=$form->getreason_leaving();
			$param[45]=$form->getliability_carrier();
			$param[46]=$form->getliability_contact();
			$param[47]=$form->getliability_amount();
			$param[48]=$liability_expiration[2].'-'.$liability_expiration[0].'-'.$liability_expiration[1];
			$param[49]=$form->getliability_phone();
			$param[50]=$form->getliability_malpractice();
			$param[51]=$form->getliability_pending();
			$param[52]=$form->getdisciplinary_accommodation();
			$param[53]=$form->getdisciplinary_dependency();
			$param[54]=$form->getdisciplinary_authorization();
			$param[55]=$form->getdisciplinary_arrested();
			$param[56]=$form->getdisciplinary_reprimanded();
			$param[57]=$form->getdisciplinary_disciplined();
			$param[58]=$form->getreferences_name();
			$param[59]=$form->getreferences_address();
			$param[60]=$form->gethear_about();
			$param[61]=$form->getreferences_phone();
			$param[62]=date("Y-m-d");
			$param[63]=md5(uniqid(rand(), true));
			$param[64]=$form->getuserid();
			$param[65]=$form->getpassword1();
			$param[66]=$form->getapp_house();
			
			$param[67]=$form->getcomment();	$param[68]=$form->getwork_experience_to().','.$form->getwork_experience_from();

			$param[69]=$form->getref_body().'getrefcounter'.$form->getrefcounter();
			$param[70]=$form->getwork_body().'getworkcounter'.$form->getworkcounter();
			$param[71]=$form->geteducation_body().'geteducounter'.$form->geteducounter();
			$param[72]=$form->getlicense_body().'getcounter'.$form->getcounter();
			$param[73]=serialize($form->getfull_additional_array());
			$param[74]=$form->getinitial();
			
			$query_str = "INSERT INTO nurses(lname, fname, m_initial, maiden_name, social_security_number, home_phone, cell_phone, work_number, us_citizen, driver_license, birth_date, emergency, relationship_applicant, phone, emergency_address, street, email, city, state, zipcode, p_street, p_city, p_state, p_zipcode, available_duty, available_dutytime, available_day, license_certification, number, issuing_organization, expiration_date, education_type, name_school_address, course, diploma, years_completed, other_skills, present_employer, present_organization, present_supervisor, present_address, verify_employment_phone, employment_date, employment_salary, reason_leaving, liability_carrier, liability_contact, liability_amount, liability_expiration_date, liability_phone, liability_malpractice, liability_pending, disciplinary_accommodation, disciplinary_dependency, disciplinary_authorization, disciplinary_arrested, disciplinary_reprimanded, disciplinary_disciplined, references_name, references_address,hear_about, references_phone,createddate, id, userid, password1, app_house, comment,work_experience, ref_body, work_body, education_body, license_body, full_additional_array,initial) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
			
			$result = $this->query_util->query_update($this->db,$query_str,$param);
		}
	}   
	

	function select_by_username($form) {  	
			
			$param[0] = $form->getuserid();

			$query_str = "SELECT lname, fname, m_initial, maiden_name, social_security_number, home_phone, cell_phone, work_number, us_citizen, driver_license, date_format(birth_date,'%m/%d/%Y'), emergency, relationship_applicant, phone, emergency_address, street, email, city, state, zipcode, p_street, p_city, p_state, p_zipcode, available_duty, available_dutytime, available_day, license_certification, number, issuing_organization, date_format(expiration_date,'%m/%d/%Y'), education_type, name_school_address, course, diploma, years_completed, other_skills, present_employer, present_organization, present_supervisor, present_address, verify_employment_phone, date_format(employment_date,'%m/%d/%Y'), employment_salary, reason_leaving, liability_carrier, liability_contact, liability_amount, date_format(liability_expiration_date,'%m/%d/%Y'), liability_phone, liability_malpractice, liability_pending, disciplinary_accommodation, disciplinary_dependency, disciplinary_authorization, disciplinary_arrested, disciplinary_reprimanded, disciplinary_disciplined, references_name, references_address, hear_about, references_phone,date_format(createddate,'%m/%d/%Y'), id, userid, password1,app_house,comment,work_experience, ref_body,work_body,education_body,license_body, full_additional_array,initial FROM nurses WHERE userid=?";
			
			$result = $this->query_util->query_result($this->db,$query_str,$param);
			
			foreach($result as $row){
				$form = new registerform;
				$form->setlname($row[0]);
				$form->setfname($row[1]);
				$form->setm_initial($row[2]);
				$form->setmaiden_name($row[3]);
				$form->setsocial_security_number($row[4]);
				$form->sethome_phone($row[5]);
				$form->setcell_phone($row[6]);
				$form->setwork_number($row[7]);
				$form->setus_citizen($row[8]);
				$form->setdriver_license($row[9]);
				
				//$birth_date = explode("-", $row[10]);
				
				$form->setbirth_date($row[10]);
				//$form->setbirth_date_mm($birth_date[1]);
				//$form->setbirth_date_dd($birth_date[2]);

				$form->setemergency($row[11]);
				$form->setrelationship_applicant($row[12]);
				$form->setphone($row[13]);
				$form->setemergency_address($row[14]);
				$form->setstreet($row[15]);
				$form->setemail($row[16]);
				$form->setcity($row[17]);
				$form->setstate($row[18]);
				$form->setzipcode($row[19]);
				$form->setp_street($row[20]);
				$form->setp_city($row[21]);
				$form->setp_state($row[22]);
				$form->setp_zipcode($row[23]);
				$form->setavailable_duty($row[24]);
				$form->setavailable_dutytime($row[25]);
				
				
				$available_day = explode(",", $row[26]);
				for($i=0; $i<count($available_day); $i++){
					if ($available_day[$i]=="Monday")
						$form->setavailable_day_monday($available_day[$i]);
					if ($available_day[$i]=="Tuesday")
						$form->setavailable_day_tuesday($available_day[$i]);
					if ($available_day[$i]=="Wednesday")
						$form->setavailable_day_wednesday($available_day[$i]);
					if ($available_day[$i]=="Thursday")
						$form->setavailable_day_thursday($available_day[$i]);
					if ($available_day[$i]=="Friday")
						$form->setavailable_day_friday($available_day[$i]);
					if ($available_day[$i]=="Saturday")
						$form->setavailable_day_saturday($available_day[$i]);
					if ($available_day[$i]=="Sunday")
						$form->setavailable_day_sunday($available_day[$i]);
				}
					
				$form->setlicense_certification($row[27]);
				$form->setnumber($row[28]);
				$form->setissuing_organization($row[29]);
				
				//$expiration = explode("-", $row[30]);

				$form->setexpiration_date($row[30]);
				//$form->setexpiration_mm($expiration[1]);
				//$form->setexpiration_dd($expiration[2]);

				$form->seteducation_type($row[31]);
				$form->setname_school_address($row[32]);
				$form->setcourse($row[33]);
				$form->setdiploma($row[34]);
				$form->setyears_completed($row[35]);
				$form->setother_skills($row[36]);
				$form->setpresent_employer($row[37]);
				$form->setpresent_organization($row[38]);
				$form->setpresent_supervisor($row[39]);
				$form->setpresent_address($row[40]);
				$form->setverify_employment_phone($row[41]);	

				//$employment_dates = explode("-", $row[42]);
				//$form->setemployment_dates_yy($employment_dates[0]);
				//$form->setemployment_dates_mm($employment_dates[1]);
				//$form->setemployment_dates_dd($employment_dates[2]);

				$form->setemployment_salary($row[43]);
				$form->setreason_leaving($row[44]);
				$form->setliability_carrier($row[45]);
				$form->setliability_contact($row[46]);
				$form->setliability_amount($row[47]);

				//$liability_expiration = explode("-", $row[48]);
				$form->setliability_expiration($row[48]);
				//$form->setliability_expiration_mm($liability_expiration[1]);
				//$form->setliability_expiration_dd($liability_expiration[2]);

				$form->setliability_phone($row[49]);
				$form->setliability_malpractice($row[50]);
				$form->setliability_pending($row[51]);
				$form->setdisciplinary_accommodation($row[52]);
				$form->setdisciplinary_dependency($row[53]);
				$form->setdisciplinary_authorization($row[54]);
				$form->setdisciplinary_arrested($row[55]);
				$form->setdisciplinary_reprimanded($row[56]);
				$form->setdisciplinary_disciplined($row[57]);
				$form->setreferences_name($row[58]);
				$form->setreferences_address($row[59]);
				$form->sethear_about($row[60]);
				$form->setreferences_phone($row[61]);
				$form->setcreated_date($row[62]);
				$form->setid($row[63]);
				$form->setuserid($row[64]);
				$form->setpassword1($row[65]);
				$form->setapp_house($row[66]);

				$form->setcomment($row[67]);

				$workexp = explode(",", str_replace("-","",$row[68]));
				//$work_experience_to = explode("-",$workexp[0]);

				$form->setwork_experience_to($workexp[0]);
				//$form->setwork_experience_to_yy($work_experience_to[1]);
				
				//$work_experience_from = explode("-",$workexp[1]);

				$form->setwork_experience_from($workexp[1]);
				//$form->setwork_experience_from_yy($work_experience_from[1]);
				
				$ref_body = explode("getrefcounter", $row[69]);
				$form->setref_body(str_replace("getrefcounter","",$ref_body[0]));
				$form->setrefcounter($ref_body[1]);

				$work_body = explode("getworkcounter", $row[70]);
				$form->setwork_body(str_replace("getworkcounter","",$work_body[0]));
				$form->setworkcounter($work_body[1]);
				
				$education_body = explode("geteducounter", $row[71]);
				$form->seteducation_body(str_replace("geteducounter","",$education_body[0]));
				$form->seteducounter($education_body[1]);
				
				$license_body = explode("getcounter", $row[72]);
				$form->setlicense_body(str_replace("getcounter","",$license_body[0]));
				$form->setcounter($license_body[1]);

				$form->setfull_additional_array(unserialize("$row[73]"));
				$form->setinitial($row[74]);
			}
			return $form;
		
	}

	function select_by_id($form) {  	
			
			$param[0] = $form->getid();

			$query_str = "SELECT lname, fname, m_initial, maiden_name, social_security_number, home_phone, cell_phone, work_number, us_citizen, driver_license, date_format(birth_date,'%m/%d/%Y'), emergency, relationship_applicant, phone, emergency_address, street, email, city, state, zipcode, p_street, p_city, p_state, p_zipcode, available_duty, available_dutytime, available_day, license_certification, number, issuing_organization, date_format(expiration_date,'%m/%d/%Y'), education_type, name_school_address, course, diploma, years_completed, other_skills, present_employer, present_organization, present_supervisor, present_address, verify_employment_phone, date_format(employment_date,'%m/%d/%Y'), employment_salary, reason_leaving, liability_carrier, liability_contact, liability_amount, date_format(liability_expiration_date,'%m/%d/%Y'), liability_phone, liability_malpractice, liability_pending, disciplinary_accommodation, disciplinary_dependency, disciplinary_authorization, disciplinary_arrested, disciplinary_reprimanded, disciplinary_disciplined, references_name, references_address, hear_about, references_phone,date_format(createddate,'%m/%d/%Y'), id, userid, password1, app_house, comment,work_experience, ref_body,work_body,education_body,license_body, full_additional_array,initial FROM nurses WHERE id=?";
			
			$result = $this->query_util->query_result($this->db,$query_str,$param);
			
			foreach($result as $row){
				$form = new registerform;
				$form->setlname($row[0]);
				$form->setfname($row[1]);
				$form->setm_initial($row[2]);
				$form->setmaiden_name($row[3]);
				$form->setsocial_security_number($row[4]);
				$form->sethome_phone($row[5]);
				$form->setcell_phone($row[6]);
				$form->setwork_number($row[7]);
				$form->setus_citizen($row[8]);
				$form->setdriver_license($row[9]);
				
				//$birth_date = explode("-", $row[10]);
				
				$form->setbirth_date($row[10]);
				//$form->setbirth_date_mm($birth_date[1]);
				//$form->setbirth_date_dd($birth_date[2]);

				$form->setemergency($row[11]);
				$form->setrelationship_applicant($row[12]);
				$form->setphone($row[13]);
				$form->setemergency_address($row[14]);
				$form->setstreet($row[15]);
				$form->setemail($row[16]);
				$form->setcity($row[17]);
				$form->setstate($row[18]);
				$form->setzipcode($row[19]);
				$form->setp_street($row[20]);
				$form->setp_city($row[21]);
				$form->setp_state($row[22]);
				$form->setp_zipcode($row[23]);
				$form->setavailable_duty($row[24]);
				$form->setavailable_dutytime($row[25]);
				
				
				$available_day = explode(",", $row[26]);
				for($i=0; $i<count($available_day); $i++){
					if ($available_day[$i]=="Monday")
						$form->setavailable_day_monday($available_day[$i]);
					if ($available_day[$i]=="Tuesday")
						$form->setavailable_day_tuesday($available_day[$i]);
					if ($available_day[$i]=="Wednesday")
						$form->setavailable_day_wednesday($available_day[$i]);
					if ($available_day[$i]=="Thursday")
						$form->setavailable_day_thursday($available_day[$i]);
					if ($available_day[$i]=="Friday")
						$form->setavailable_day_friday($available_day[$i]);
					if ($available_day[$i]=="Saturday")
						$form->setavailable_day_saturday($available_day[$i]);
					if ($available_day[$i]=="Sunday")
						$form->setavailable_day_sunday($available_day[$i]);
				}
					
				$form->setlicense_certification($row[27]);
				$form->setnumber($row[28]);
				$form->setissuing_organization($row[29]);
				
				//$expiration = explode("-", $row[30]);

				$form->setexpiration_date($row[30]);
				//$form->setexpiration_mm($expiration[1]);
				//$form->setexpiration_dd($expiration[2]);

				$form->seteducation_type($row[31]);
				$form->setname_school_address($row[32]);
				$form->setcourse($row[33]);
				$form->setdiploma($row[34]);
				$form->setyears_completed($row[35]);
				$form->setother_skills($row[36]);
				$form->setpresent_employer($row[37]);
				$form->setpresent_organization($row[38]);
				$form->setpresent_supervisor($row[39]);
				$form->setpresent_address($row[40]);
				$form->setverify_employment_phone($row[41]);	

				//$employment_dates = explode("-", $row[42]);
				//$form->setemployment_dates_yy($employment_dates[0]);
				//$form->setemployment_dates_mm($employment_dates[1]);
				//$form->setemployment_dates_dd($employment_dates[2]);

				$form->setemployment_salary($row[43]);
				$form->setreason_leaving($row[44]);
				$form->setliability_carrier($row[45]);
				$form->setliability_contact($row[46]);
				$form->setliability_amount($row[47]);

				//$liability_expiration = explode("-", $row[48]);
				$form->setliability_expiration($row[48]);
				//$form->setliability_expiration_mm($liability_expiration[1]);
				//$form->setliability_expiration_dd($liability_expiration[2]);

				$form->setliability_phone($row[49]);
				$form->setliability_malpractice($row[50]);
				$form->setliability_pending($row[51]);
				$form->setdisciplinary_accommodation($row[52]);
				$form->setdisciplinary_dependency($row[53]);
				$form->setdisciplinary_authorization($row[54]);
				$form->setdisciplinary_arrested($row[55]);
				$form->setdisciplinary_reprimanded($row[56]);
				$form->setdisciplinary_disciplined($row[57]);
				$form->setreferences_name($row[58]);
				$form->setreferences_address($row[59]);
				$form->sethear_about($row[60]);
				$form->setreferences_phone($row[61]);
				$form->setcreated_date($row[62]);
				$form->setid($row[63]);
				$form->setuserid($row[64]);
				$form->setpassword1($row[65]);
				$form->setapp_house($row[66]);
				$form->setcomment($row[67]);

				$workexp = explode(",", str_replace("-","",$row[68]));
				//$work_experience_to = explode("-",$workexp[0]);

				$form->setwork_experience_to($workexp[0]);
				//$form->setwork_experience_to_yy($work_experience_to[1]);
				
				//$work_experience_from = explode("-",$workexp[1]);

				$form->setwork_experience_from($workexp[1]);
				///$form->setwork_experience_from_yy($work_experience_from[1]);
				
				$ref_body = explode("getrefcounter", $row[69]);
				$form->setref_body(str_replace("getrefcounter","",$ref_body[0]));
				$form->setrefcounter($ref_body[1]);

				$work_body = explode("getworkcounter", $row[70]);
				$form->setwork_body(str_replace("getworkcounter","",$work_body[0]));
				$form->setworkcounter($work_body[1]);
				
				$education_body = explode("geteducounter", $row[71]);
				$form->seteducation_body(str_replace("geteducounter","",$education_body[0]));
				$form->seteducounter($education_body[1]);
				
				$license_body = explode("getcounter", $row[72]);
				$form->setlicense_body(str_replace("getcounter","",$license_body[0]));
				$form->setcounter($license_body[1]);

				$form->setfull_additional_array(unserialize("$row[73]"));
				$form->setinitial($row[74]);
			}			
			return $form;
		
	}

	function select_nurses($form) {  
			
			$order = 'createddate desc';

			if (isset($_REQUEST['F']) && isset($_REQUEST['O']) && ($_REQUEST['O']=="ASC" || $_REQUEST['O']=="DESC"))
				$order = $_REQUEST['F'].'  '.$_REQUEST['O'];

			$query_str = "SELECT lname, fname, m_initial, maiden_name, social_security_number, home_phone, cell_phone, work_number, us_citizen, driver_license, date_format(birth_date,'%m/%d/%Y'), emergency, relationship_applicant, phone, emergency_address, street, email, city, state, zipcode, p_street, p_city, p_state, p_zipcode, available_duty, available_dutytime, available_day, license_certification, number, issuing_organization, date_format(expiration_date,'%m/%d/%Y'), education_type, name_school_address, course, diploma, years_completed, other_skills, present_employer, present_organization, present_supervisor, present_address, verify_employment_phone, date_format(employment_date,'%m/%d/%Y'), employment_salary, reason_leaving, liability_carrier, liability_contact, liability_amount, date_format(liability_expiration_date,'%m/%d/%Y'), liability_phone, liability_malpractice, liability_pending, disciplinary_accommodation, disciplinary_dependency, disciplinary_authorization, disciplinary_arrested, disciplinary_reprimanded, disciplinary_disciplined, references_name, references_address, hear_about, references_phone,date_format(createddate,'%m/%d/%Y'), id, userid, password1,app_house, comment,work_experience, ref_body,work_body,education_body,license_body, full_additional_array, active, date_format(last_login,'%m/%d/%Y') FROM nurses order by $order";

			if (isset($_REQUEST['search'])){
				$search_str = "";
				if ($_REQUEST['search']){
					$key = $_REQUEST['search'];
					$search_str = " fname LIKE '%$key%' ||  lname LIKE '%$key%'";
				}
				if (isset($_REQUEST['startDate'], $_REQUEST['endDate']) && $_REQUEST['startDate'] && $_REQUEST['endDate']){
					$startDate_array	= explode("-", $_REQUEST['startDate']);
					$endDate_array		= explode("-", $_REQUEST['endDate']);
					$startDate			= $startDate_array[2].'-'.$startDate_array[0].'-'.$startDate_array[1];
					$endDate			= $endDate_array[2].'-'.$endDate_array[0].'-'.$endDate_array[1];
					$search_str			= " createddate BETWEEN '$startDate' and '$endDate' ";
				}
				if ($search_str){
					$search_str = " WHERE ".$search_str;
				}

				$query_str = "SELECT lname, fname, m_initial, maiden_name, social_security_number, home_phone, cell_phone, work_number, us_citizen, driver_license, date_format(birth_date,'%m/%d/%Y'), emergency, relationship_applicant, phone, emergency_address, street, email, city, state, zipcode, p_street, p_city, p_state, p_zipcode, available_duty, available_dutytime, available_day, license_certification, number, issuing_organization, date_format(expiration_date,'%m/%d/%Y'), education_type, name_school_address, course, diploma, years_completed, other_skills, present_employer, present_organization, present_supervisor, present_address, verify_employment_phone, date_format(employment_date,'%m/%d/%Y'), employment_salary, reason_leaving, liability_carrier, liability_contact, liability_amount, date_format(liability_expiration_date,'%m/%d/%Y'), liability_phone, liability_malpractice, liability_pending, disciplinary_accommodation, disciplinary_dependency, disciplinary_authorization, disciplinary_arrested, disciplinary_reprimanded, disciplinary_disciplined, references_name, references_address, hear_about, references_phone,date_format(createddate,'%m/%d/%Y'), id, userid, password1,app_house, comment,work_experience, ref_body,work_body,education_body,license_body, full_additional_array, active, date_format(last_login,'%m/%d/%Y') FROM nurses $search_str order by $order ";

			}
			
			
			$result = $this->query_util->query_result($this->db,$query_str,null);
			
			$m=0;
			$arr = array();
			if ($result)
			foreach($result as $row){
				$form = new registerform;
				$form->setlname($row[0]);
				$form->setfname($row[1]);
				$form->setm_initial($row[2]);
				$form->setmaiden_name($row[3]);
				$form->setsocial_security_number($row[4]);
				$form->sethome_phone($row[5]);
				$form->setcell_phone($row[6]);
				$form->setwork_number($row[7]);
				$form->setus_citizen($row[8]);
				$form->setdriver_license($row[9]);
				
				$form->setbirth_date($row[10]);
				//$form->setbirth_date_yy($birth_date[0]);
				//$form->setbirth_date_mm($birth_date[1]);
				//$form->setbirth_date_dd($birth_date[2]);

				$form->setemergency($row[11]);
				$form->setrelationship_applicant($row[12]);
				$form->setphone($row[13]);
				$form->setemergency_address($row[14]);
				$form->setstreet($row[15]);
				$form->setemail($row[16]);
				$form->setcity($row[17]);
				$form->setstate($row[18]);
				$form->setzipcode($row[19]);
				$form->setp_street($row[20]);
				$form->setp_city($row[21]);
				$form->setp_state($row[22]);
				$form->setp_zipcode($row[23]);
				$form->setavailable_duty($row[24]);
				$form->setavailable_dutytime($row[25]);
				
				
				$available_day = explode(",", $row[26]);
				for($i=0; $i<count($available_day); $i++){
					if ($available_day[$i]=="Monday")
						$form->setavailable_day_monday($available_day[$i]);
					if ($available_day[$i]=="Tuesday")
						$form->setavailable_day_tuesday($available_day[$i]);
					if ($available_day[$i]=="Wednesday")
						$form->setavailable_day_wednesday($available_day[$i]);
					if ($available_day[$i]=="Thursday")
						$form->setavailable_day_thursday($available_day[$i]);
					if ($available_day[$i]=="Friday")
						$form->setavailable_day_friday($available_day[$i]);
					if ($available_day[$i]=="Saturday")
						$form->setavailable_day_saturday($available_day[$i]);
					if ($available_day[$i]=="Sunday")
						$form->setavailable_day_sunday($available_day[$i]);
				}
					
				$form->setlicense_certification($row[27]);
				$form->setnumber($row[28]);
				$form->setissuing_organization($row[29]);
				
				//$expiration = explode("-", $row[30]);
				$form->setexpiration_date($row[30]);
				//$form->setexpiration_yy($expiration[0]);
				//$form->setexpiration_mm($expiration[1]);
				//$form->setexpiration_dd($expiration[2]);

				$form->seteducation_type($row[31]);
				$form->setname_school_address($row[32]);
				$form->setcourse($row[33]);
				$form->setdiploma($row[34]);
				$form->setyears_completed($row[35]);
				$form->setother_skills($row[36]);
				$form->setpresent_employer($row[37]);
				$form->setpresent_organization($row[38]);
				$form->setpresent_supervisor($row[39]);
				$form->setpresent_address($row[40]);
				$form->setverify_employment_phone($row[41]);	

				//$employment_dates = explode("-", $row[42]);
				//$form->setemployment_dates_yy($employment_dates[0]);
				//$form->setemployment_dates_mm($employment_dates[1]);
				//$form->setemployment_dates_dd($employment_dates[2]);

				$form->setemployment_salary($row[43]);
				$form->setreason_leaving($row[44]);
				$form->setliability_carrier($row[45]);
				$form->setliability_contact($row[46]);
				$form->setliability_amount($row[47]);

				$form->setliability_expiration($row[48]);// = explode("-", $row[48]);
				//$form->setliability_expiration_yy($liability_expiration[0]);
				//$form->setliability_expiration_mm($liability_expiration[1]);
				//$form->setliability_expiration_dd($liability_expiration[2]);

				$form->setliability_phone($row[49]);
				$form->setliability_malpractice($row[50]);
				$form->setliability_pending($row[51]);
				$form->setdisciplinary_accommodation($row[52]);
				$form->setdisciplinary_dependency($row[53]);
				$form->setdisciplinary_authorization($row[54]);
				$form->setdisciplinary_arrested($row[55]);
				$form->setdisciplinary_reprimanded($row[56]);
				$form->setdisciplinary_disciplined($row[57]);
				$form->setreferences_name($row[58]);
				$form->setreferences_address($row[59]);
				$form->sethear_about($row[60]);
				$form->setreferences_phone($row[61]);
				$form->setcreated_date($row[62]);
				$form->setid($row[63]);
				$form->setuserid($row[64]);
				$form->setpassword1($row[65]);
				$form->setapp_house($row[66]);

				$form->setcomment($row[67]);

				$workexp = explode(",", str_replace("-","",$row[68]));
				//$work_experience_to = explode("-",$workexp[0]);

				$form->setwork_experience_to($workexp[0]);
				//$form->setwork_experience_to_yy($work_experience_to[1]);
				
				//$work_experience_from = explode("-",$workexp[1]);

				$form->setwork_experience_from($workexp[0]);
				//$form->setwork_experience_from_yy($work_experience_from[1]);
				
				$ref_body = explode("getrefcounter", $row[69]);
				$form->setref_body(str_replace("getrefcounter","",$ref_body[0]));
				$form->setrefcounter($ref_body[1]);

				$work_body = explode("getworkcounter", $row[70]);
				$form->setwork_body(str_replace("getworkcounter","",$work_body[0]));
				$form->setworkcounter($work_body[1]);
				
				$education_body = explode("geteducounter", $row[71]);
				$form->seteducation_body(str_replace("geteducounter","",$education_body[0]));
				$form->seteducounter($education_body[1]);
				
				$license_body = explode("getcounter", $row[72]);
				$form->setlicense_body(str_replace("getcounter","",$license_body[0]));
				$form->setcounter($license_body[1]);

				$form->setfull_additional_array(unserialize("$row[73]"));
				$form->setactive($row[74]);
				$form->setlast_login($row[75]);
				
				$arr[$m] = $form;
				$m++;
			}
			return $arr;
		
	}

	function update_profile($form) {  		
		if ($form->getlname() && $form->getfname() && $form->getuserid()){

			##########################  License Array ###############

			$getlicense_array = explode('onclick="editvalue(\'', stripslashes($form->getlicense_body()));
			$license_str = array();
			$license_substr = array();
			$license_value = array();
			$m=0;
			for ($a=1; $a<count($getlicense_array); $a++){
				$getlicense_str = explode(",','setid_", $getlicense_array[$a]);
				$license_str [$m]= $getlicense_str[0];
				$m++;
			}
			for ($j=0; $j<count($license_str); $j++){
				$license_substr = explode(',', $license_str[$j]);
				for ($k=0; $k<count($license_substr); $k++){
					$license = explode("|", $license_substr[$k]);
					$license_value[$j][$license[0]] = $license[1];
				}
			}
			$count_license = count($license_value);
			$license_value[$count_license]["license_certification"] = $form->getlicense_certification();
			$license_value[$count_license]["number"] = $form->getnumber();
			$license_value[$count_license]["issuing_organization"] = $form->getissuing_organization();
			$license_value[$count_license]["expiration_date"] = $form->getexpiration_date();
			//$license_value[$count_license]["expiration_mm"] = $form->getexpiration_mm();
			//$license_value[$count_license]["expiration_dd"] = $form->getexpiration_dd();
			//$license_value[$count_license]["expiration_yy"] = $form->getexpiration_yy();			
			
			##########################  License Array ###############

			##########################  Education Body ###############
			
			$geteducation_array = explode('edueditvalue(\'', stripslashes($form->geteducation_body()));
			$education_str = array();
			$education_substr = array();
			$education_value = array();
			$m=0;
			for ($a=1; $a<count($geteducation_array); $a++){
				$geteducation_str = explode(",','edusetid_", $geteducation_array[$a]);
				$education_str [$m]= $geteducation_str[0];
				$m++;
			}
			for ($j=0; $j<count($education_str); $j++){
				$education_substr = explode(',', $education_str[$j]);
				for ($k=0; $k<count($education_substr); $k++){
					$education = explode("|", $education_substr[$k]);
					$education_value[$j][$education[0]] = $education[1];
				}
			}
			
			$count_education = count($education_value);
			$education_value[$count_education]["education_type"] = $form->geteducation_type();
			$education_value[$count_education]["name_school_address"] = $form->getname_school_address();
			$education_value[$count_education]["course"] = $form->getcourse();
			$education_value[$count_education]["diploma"] = $form->getdiploma();
			$education_value[$count_education]["years_completed"] = $form->getyears_completed();
			$education_value[$count_education]["other_skills"] = $form->getother_skills();			
			
			

			##########################  Education Body ###############

			##########################  Work_body ###############
			
			$getwork_array = explode('workvalue(\'', stripslashes($form->getwork_body()));
			$work_str = array();
			$work_substr = array();
			$work_value = array();
			$m=0;
			for ($a=1; $a<count($getwork_array); $a++){
				$getwork_str = explode(",','worksetid_", $getwork_array[$a]);
				$work_str [$m]= $getwork_str[0];
				$m++;
			}
			for ($j=0; $j<count($work_str); $j++){
				$work_substr = explode(',', $work_str[$j]);
				for ($k=0; $k<count($work_substr); $k++){
					$work = explode("|", $work_substr[$k]);
					$work_value[$j][$work[0]] = $work[1];
				}
			}
			
			$count_work = count($work_value);
			$work_value[$count_work]["present_organization"] = $form->getpresent_organization();
			$work_value[$count_work]["work_experience_to"] = $form->getwork_experience_to();
			//$work_value[$count_work]["work_experience_to_yy"] = $form->getwork_experience_to_yy();
			$work_value[$count_work]["work_experience_from"] = $form->getwork_experience_from();
			//$work_value[$count_work]["work_experience_from_yy"] = $form->getwork_experience_from_yy();
			$work_value[$count_work]["present_employer"] = $form->getpresent_employer();
			$work_value[$count_work]["present_supervisor"] = $form->getpresent_supervisor();
			$work_value[$count_work]["present_address"] = $form->getpresent_address();
			$work_value[$count_work]["verify_employment_phone"] = $form->getverify_employment_phone();
			//$work_value[$count_work]["employment_dates_mm"] = $form->getemployment_dates_mm();
			//$work_value[$count_work]["employment_dates_dd"] = $form->getemployment_dates_dd();
			//$work_value[$count_work]["employment_dates_yy"] = $form->getemployment_dates_yy();
			$work_value[$count_work]["employment_salary"] = $form->getemployment_salary();
			$work_value[$count_work]["reason_leaving"] = $form->getreason_leaving();
			
			##########################  Work_body ###############
			

			##########################  Ref Body ###############
			
			$getref_array = explode('refvalue(\'', stripslashes($form->getref_body()));
			$ref_str = array();
			$ref_substr = array();
			$ref_value = array();
			$m=0;
			for ($a=1; $a<count($getref_array); $a++){
				$getref_str = explode(",','refsetid_", $getref_array[$a]);
				$ref_str [$m]= $getref_str[0];
				$m++;
			}
			for ($j=0; $j<count($ref_str); $j++){
				$ref_substr = explode(',', $ref_str[$j]);
				for ($k=0; $k<count($ref_substr); $k++){
					$ref = explode("|", $ref_substr[$k]);
					$ref_value[$j][$ref[0]] = $ref[1];
				}
			}
			
			$count_ref = count($ref_value);
			$ref_value[$count_ref]["references_name"] = $form->getreferences_name();
			$ref_value[$count_ref]["references_address"] = $form->getpresent_organization();
			$ref_value[$count_ref]["references_phone"] = $form->getpresent_organization();
			
			##########################  Ref Body ###############
			
			$full_additional_array = array($license_value, $education_value, $work_value, $ref_value);

			$available_day = "";
			if ($form->getavailable_day_monday())
				$available_day .= $form->getavailable_day_monday().',';
			if ($form->getavailable_day_tuesday())
				$available_day .= $form->getavailable_day_tuesday().',';
			if ($form->getavailable_day_wednesday())
				$available_day .= $form->getavailable_day_wednesday().',';
			if ($form->getavailable_day_thursday())
				$available_day .= $form->getavailable_day_thursday().',';
			if ($form->getavailable_day_friday())
				$available_day .= $form->getavailable_day_friday().',';
			if ($form->getavailable_day_saturday())
				$available_day .= $form->getavailable_day_saturday().',';
			if ($form->getavailable_day_sunday())
				$available_day .= $form->getavailable_day_sunday().',';
			
			$birth_date = explode("/", $form->getbirth_date());
			
			if ($form->getexpiration_date())
				$expiration_date = explode("/", $form->getexpiration_date());
			else
				$expiration_date = array(00,00,0000);
			if ($form->getliability_expiration())
				$liability_expiration = explode("/", $form->getliability_expiration());
			else
				$liability_expiration = array(00,00,0000);

			$param[0]=$form->getlname();
			$param[1]=$form->getfname();
			$param[2]=$form->getm_initial();
			$param[3]=$form->getmaiden_name();
			$param[4]=$form->getsocial_security_number();
			$param[5]=$form->gethome_phone();
			$param[6]=$form->getcell_phone();
			$param[7]=$form->getwork_number();
			$param[8]=$form->getus_citizen();
			$param[9]=$form->getdriver_license();
			$param[10]=$birth_date[2].'-'.$birth_date[0].'-'.$birth_date[1];
			$param[11]=$form->getemergency();
			$param[12]=$form->getrelationship_applicant();
			$param[13]=$form->getphone();
			$param[14]=$form->getemergency_address();
			$param[15]=$form->getstreet();
			$param[16]=$form->getemail();
			$param[17]=$form->getcity();
			$param[18]=$form->getstate();
			$param[19]=$form->getzipcode();
			$param[20]=$form->getp_street();
			$param[21]=$form->getp_city();
			$param[22]=$form->getp_state();
			$param[23]=$form->getp_zipcode();
			$param[24]=$form->getavailable_duty();
			$param[25]=$form->getavailable_dutytime();
			$param[26] = $available_day;
			$param[27]=$form->getlicense_certification();
			$param[28]=$form->getnumber();
			$param[29]=$form->getissuing_organization();
			$param[30]=$expiration_date[2].'-'.$expiration_date[0].'-'.$expiration_date[1];
			$param[31]=$form->geteducation_type();
			$param[32]=$form->getname_school_address();
			$param[33]=$form->getcourse();
			$param[34]=$form->getdiploma();
			$param[35]=$form->getyears_completed();
			$param[36]=$form->getother_skills();
			$param[37]=$form->getpresent_employer();
			$param[38]=$form->getpresent_organization();
			$param[39]=$form->getpresent_supervisor();
			$param[40]=$form->getpresent_address();
			$param[41]=$form->getverify_employment_phone();	
			//$param[42]=$liability_expiration[2].'-'.$liability_expiration[0].'-'.$liability_expiration[1];
			$param[42] = "";
			$param[43]=$form->getemployment_salary();
			$param[44]=$form->getreason_leaving();
			$param[45]=$form->getliability_carrier();
			$param[46]=$form->getliability_contact();
			$param[47]=$form->getliability_amount();
			$param[48]=$liability_expiration[2].'-'.$liability_expiration[0].'-'.$liability_expiration[1];
			$param[49]=$form->getliability_phone();
			$param[50]=$form->getliability_malpractice();
			$param[51]=$form->getliability_pending();
			$param[52]=$form->getdisciplinary_accommodation();
			$param[53]=$form->getdisciplinary_dependency();
			$param[54]=$form->getdisciplinary_authorization();
			$param[55]=$form->getdisciplinary_arrested();
			$param[56]=$form->getdisciplinary_reprimanded();
			$param[57]=$form->getdisciplinary_disciplined();
			$param[58]=$form->getreferences_name();
			$param[59]=$form->getreferences_address();
			$param[60]=$form->gethear_about();
			$param[61]=$form->getreferences_phone();
			$param[62]=$form->getcreated_date();
			$param[63]=$form->getpassword1();
			$param[64]=$form->getapp_house();
			
			//$param[64]=$form->getuserid();
			//$param[65]=$form->getpassword1();

			$param[65]=$form->getcomment();	$param[66]=$form->getwork_experience_to().','.$form->getwork_experience_from();

			$param[67]=$form->getref_body().'getrefcounter'.$form->getrefcounter();
			$param[68]=$form->getwork_body().'getworkcounter'.$form->getworkcounter();
			$param[69]=$form->geteducation_body().'geteducounter'.$form->geteducounter();
			$param[70]=$form->getlicense_body().'getcounter'.$form->getcounter();
			$param[71]=serialize($form->getfull_additional_array());
			echo $param[72]=$form->getinitial();
			
			$param[73]=$form->getid();

			$query_str = "UPDATE nurses SET lname=?, fname=?, m_initial=?, maiden_name=?, social_security_number=?, home_phone=?, cell_phone=?, work_number=?, us_citizen=?, driver_license=?, birth_date=?, emergency=?, relationship_applicant=?, phone=?, emergency_address=?, street=?, email=?, city=?, state=?, zipcode=?, p_street=?, p_city=?, p_state=?, p_zipcode=?, available_duty=?, available_dutytime=?, available_day=?, license_certification=?, number=?, issuing_organization=?, expiration_date=?, education_type=?, name_school_address=?, course=?, diploma=?, years_completed=?, other_skills=?, present_employer=?, present_organization=?, present_supervisor=?, present_address=?, verify_employment_phone=?, employment_date=?, employment_salary=?, reason_leaving=?, liability_carrier=?, liability_contact=?, liability_amount=?, liability_expiration_date=?, liability_phone=?, liability_malpractice=?, liability_pending=?, disciplinary_accommodation=?, disciplinary_dependency=?, disciplinary_authorization=?, disciplinary_arrested=?, disciplinary_reprimanded=?, disciplinary_disciplined=?, references_name=?, references_address=?, hear_about=?, references_phone=?, createddate=? ,password1=?, app_house=?, comment=?, work_experience=?, ref_body=?, work_body=?, education_body=?, license_body=?, full_additional_array=?, initial=? WHERE id=?";
			
			$result = $this->query_util->query_update($this->db,$query_str,$param);
		}
	}
   
	
	function check_user($form){
		
		$param[0] = $form->getuserid();
		$param[1] = $form->getpassword1();
		$param[2] = "Y";
		$query_str = "SELECT id, userid, fname, lname, email, home_phone FROM nurses where userid=? and password1=? and active=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		

		# ---------------  Update last login -------------
			if ($result){
				$userid = $result[0][0];
				$current_date = date("Y-m-d");
				$query_str1 = "UPDATE nurses SET last_login = '$current_date' WHERE id = '$userid'";
				$this->query_util->query_update($this->db,$query_str1,null);  
			}
		# ---------------  Update last login -------------
		return $result;	
	}

	function check_user_exist($form){
		
		$param[0] = $form->getuserid();
		//$param[1] = $form->getpassword1();
		//$param[2] = "Y";
		$query_str = "SELECT id, userid,fname FROM nurses where userid=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		$userid = $result[0][1];
		return $userid;	
	}

	function check_password($form){
		
		$param[0] = $form->getuserid();
		$param[1] = $form->getpassword1();
		$param[2] = "Y";

		$query_str = "SELECT id, userid FROM nurses where userid=? and password1=? and active=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		$userid = $result[0][1];
		return $userid;	
	}
	function change_password($form){

		$param[0] = $form->getnew_password();
		$param[1] = $form->getuserid();		

		$query_str = "UPDATE nurses SET password1= ? WHERE userid=?";
		$this->query_util->query_update($this->db,$query_str,$param); 		
	}

	function activate($form, $action){

		$param[0] = $action;
		$param[1] = $form->getid();
		$result = $this->select_by_id($form);
		
		$query_str = "UPDATE nurses SET active= ? WHERE id=?";
		$this->query_util->query_update($this->db,$query_str,$param); 

		$query_str0 = "select email, phone from login";
		$email = $this->query_util->query_result($this->db,$query_str0,null);
		
		$get_nurse = $this->select_by_id($form);
		
		$query_str1 = "select title, description from sitecontent where nameid='email_msg_activation'";
		$body_activation = $this->query_util->query_result($this->db,$query_str1,null);
		
		$query_str2 = "select title, description from sitecontent where nameid='email_msg_deactive'";
		$deactive = $this->query_util->query_result($this->db,$query_str2,null);
		
		$head = '
				<HTML>
				<HEAD>
				<TITLE>Quality Care Options</TITLE>
				<META NAME="Generator" CONTENT="EditPlus">
				<META NAME="Author" CONTENT="Quality Care Options">
				<META NAME="Keywords" CONTENT="Quality Care Options">
				<META NAME="Description" CONTENT="Quality Care Options">
				<link rel="stylesheet" type="text/css" href="http://www.qcostaffing.com/images/style.css">
				</head>
				<body>
				';

		$body = '
				<TABLE cellpadding=5 cellspacing=0 border=0>
					<TR>
						<TD>'.html_entity_decode($body_activation[0][1]).'</TD>
					</TR>
					<TR>
						<TD height="50">User Name:'.$get_nurse->getuserid().'<BR><BR>Password:'.$get_nurse->getpassword1().'</TD>
					</TR>
				</TABLE>
				';
		$deactive_body = '
				<TABLE cellpadding=5 cellspacing=0 border=0>
					<TR>
						<TD>'.html_entity_decode($deactive[0][1]).'</TD>
					</TR>
				</TABLE>
				';

		$body3 = '
				</body>
				</html>';
		if ($action){
			
			$to = $result->getemail();
			//$to = "mohd@maqbool";
			if($action=="Y"){
				$subject  = html_entity_decode($body_activation[0][0]);
				$mailbody = $head.$body.$body3;
			}
			else if($action=="N") {
				$subject  = html_entity_decode($deactive[0][0]);
				
				$mailbody = $head.$deactive_body.$body3;
			}
			
			$admin_email = $email[0][0];
			$headers  = "MIME-Version: 1.0\r\n";
			$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
			$headers .= "From:$admin_email";
			mail($to, $subject, $mailbody, $headers);
		}
	}


	function  delete_nurse($form){

		$param[0]=$form->getid();		
		$query_str = "DELETE FROM  nurses  WHERE id=?";
		$result = $this->query_util->query_update($this->db,$query_str,$param); 		
		return $result;

	}


	function forgot($lname, $fname, $social_security_number, $email){
		
		$param[0] = $lname;
		$param[1] = $fname;
		$param[2] = $email;
		
		$array = array();
		$query_str = "SELECT id, userid, password1,social_security_number FROM nurses where lname=? and fname=? and email=?";
		$result = $this->query_util->query_result($this->db,$query_str,$param);  
		if ($result){
			$explode_sec = explode("-",$result[0][3]);
			$last_four_no = $explode_sec[2];

			if ($last_four_no==$social_security_number){
				$array['userid'] = $result[0][1];
				$array['password1'] = $result[0][2];

				$query_str0 = "select email, phone from login";
				$getemail = $this->query_util->query_result($this->db,$query_str0,null);

				$adminemail = $getemail[0][0];
				
				$mailbody = '
Dear '.$lname.'
	User Name: '.$array["userid"].'
	Password : '.$array["password1"].'
		';
				
				$to = $email;
				//$to = "mohd@maqbool";
				$subject = "Forgot Password";
				mail($to, $subject, $mailbody, "from:$adminemail");
			}
		}
		return $array;	
	}

 }
?>