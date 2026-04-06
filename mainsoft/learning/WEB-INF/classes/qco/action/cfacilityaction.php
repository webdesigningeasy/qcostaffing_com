<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once 'cfacilityservice.php';

class cfacilityaction extends frameaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cfacility_service();
		
		if (isset($_REQUEST['fsearch'])){
			$_SESSION['SEARCH_F'] = $_REQUEST['fsearch'];
		}
		if (isset($_SESSION['SEARCH_F'])){
			$_REQUEST['fsearch'] = $_SESSION['SEARCH_F'];
		}

		$result = $service->select($form);	
		$request->setAttribute("result",$result);
		$_REQUEST['set_inc'] = 'client_facility_home';
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
		
	}

	function insert(&$mapping,&$form,&$request,&$response) {

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service			= $service_factory->get_cfacility_service();
		$category			= $service->select_category($form);
//		$groups				= $service->select_groups($form);
		if (isset($_REQUEST['id']) && $_REQUEST['id']!='') $fid = $_REQUEST['id'];
		else if (isset($_REQUEST['fid']) && $_REQUEST['fid']!='') $fid = $_REQUEST['fid'];
		else  $fid = 'N';
		$assign_ctutorial	= $service->select_assign_ctutorial_fid($fid);

		$request->setAttribute("form", $form);
		$request->setAttribute("category", $category);
//		$request->setAttribute("groups", $groups);
		$request->setAttribute("assign_ctutorial", $assign_ctutorial);

		$_REQUEST['set_inc'] = 'client_facility';
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
	}

	function save(&$mapping,&$form,&$request,&$response) {
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cfacility_service();
		$exist = $service->check($form);
		if (!$exist){
			if (isset($_FILES['file']['name']) && $_FILES['file']['name']!=''){
				$name = $this->upload($_FILES);
				$form->setlogo($name);
			}

			$service->insert($form);
			$_REQUEST['set_inc'] = 'client_facility_home';
			$this->home($mapping,$form,$request,$response);
		}else{
			$request->setAttribute("form", $form);
			$_REQUEST['set_inc'] = 'client_facility';
			$_REQUEST['msg'] = 'This Facility Code Already Exist!';
			$this->insert($mapping, $form, $request, $response);
		}
		$service_factory->commit_txn();
		
		return $mapping->findForwardConfig('home');
	}


	function view(&$mapping,&$form,&$request,&$response) {
		if ($form->getid()){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cfacility_service();
			$result = $service->select_by_id($form);
			
			$_REQUEST['set_inc'] = 'client_facility';
			$this->insert($mapping, $form, $request, $response);
			$request->setAttribute("form", $result);
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}

	function update(&$mapping,&$form,&$request,&$response) {
		if ($form->getid()){
			$name = $form->getlogo();
			if (isset($_FILES['file']['name']) && $_FILES['file']['name']!=''){
				$name = $this->upload($_FILES);
				$this->delete_file("logo/".$form->getlogo());
				
			}
			$form->setlogo($name);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cfacility_service();

			$service->update($form);
			$this->home($mapping,$form,$request,$response);
			$_REQUEST['set_inc'] = 'client_facility_home';			
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}

	function delete(&$mapping,&$form,&$request,&$response) {
		if ($form->getid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cfacility_service();
			
			if ($form->getlogo()){
				$this->delete_file("logo/".$form->getlogo());
			}
			$service->delete($form);
			$this->home($mapping,$form,$request,$response);
			$_REQUEST['set_inc'] = 'client_facility_home';			
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}




	function site_content($id) {		
		$sitecontent_dto = "";
		include_once 'sitecontentservice.php';
		include_once "sitecontentdto.php";
		$sitecontent_dto=new sitecontentdto();
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$sitecontent_service = $service_factory->get_sitecontent_service();	
		
		$sitecontent_dto->set_name_id($id);
		$sitecontent_dto = $sitecontent_service->view_site_content($sitecontent_dto);
		
		$service_factory->commit_txn();	
		return $sitecontent_dto;
	}

	function upload($_FILES){
		$name = '';
		if (isset($_FILES['file']['name'])){
			
			$tmp_name = $_FILES['file']['tmp_name'];
			$name = time()."_".$_FILES['file']['name'];
			$upload_path = "../logo/".$name;
			//$this->create_thumb($tmp_name, $upload_path, 100, 200);
			move_uploaded_file($tmp_name, $upload_path);
		}

		return $name;
	}

	function delete_file($file_name){
		if (file_exists($file_name))
			unlink($file_name);
	}

	function create_thumb($source_file_name, $desc_file_name, $max_width, $max_height){
		$image = $source_file_name;
		
		$size = GetImageSize($image);
		$width = $size[0];
		$height = $size[1];

		$x_ratio = $max_width / $width;
		$y_ratio = $max_height / $height;

		if (($height <= $max_height) && ($width <= $max_width))
		{
				$tn_height = $height;
				$tn_width = $width;
		}
		elseif (($x_ratio * $height) < $max_height)
		{
				$tn_height = ceil($x_ratio * $height);
				$tn_width = $max_width;
		}
		else {
				$tn_width = ceil($y_ratio * $width);
				$tn_height = $max_height;
		}

		$system=explode(".",$image);
		$ext = $system[count($system)-1];

		$src = imagecreatefromjpeg($image);
		if ($ext == 'gif') { $src = ImageCreateFromGif($image);}

		$dst = ImageCreateTrueColor($tn_width,$tn_height);
		imagecopyresized($dst, $src, 0, 0, 0, 0, $tn_width, $tn_height, $width, $height);
		header('Content-type: image/jpeg');
		ImageJpeg($dst, $desc_file_name ,100); //100 for quality (range  (0-100)
		ImageDestroy($src);
		ImageDestroy($dst);
	}




	#### Assignment Works

	function detail(&$mapping,&$form,&$request,&$response) {
		if ($form->getcategory()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cfacility_service();
			$category = $form->getcategory();
			$array = array();
			for($i=0; $i<count($category); $i++){
				$array[$i] = $service->select_tutorial_by_cid($category[$i]);				
			}
			
			$this->insert($mapping, $form, $request, $response);
			$request->setAttribute("tutorial", $array);
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('assign');
	}

	function saveNew(&$mapping,&$form,&$request,&$response) {
		if (isset($_REQUEST['tutorial_id']) && isset($_REQUEST['groups_id'])){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cfacility_service();
			$status = $service->check_max_15_tutorial($_REQUEST['fid'], $_REQUEST['groups_id']);
			$service->delete_assign_tutorial_by_fidgroupid($_REQUEST['fid'], $_REQUEST['groups_id']);
			$tutorial_id = $_REQUEST['tutorial_id'];
			$tutorial = $_REQUEST['tutorial'];
			$total = count($tutorial_id) + $status;
			$array = array();
			if ( $total < 16){
				for ($i=0; $i<count($tutorial_id); $i++){
					$array['facility_id']  = $_REQUEST['fid'];
					$array['ctutorial_id']  = $tutorial_id[$i];
					$array['group_id']		= $_REQUEST['groups_id'];
					$array['tutorial_name'] = $tutorial[$i];
					$array['group_name']  = $_REQUEST['groups'];
					$service->assign_tutorial($array);
				}
			}else{
				$_REQUEST['error'] = '<FONT cOLOR="red">you can select Maximum 15 Tutorial for one group</FONT>';
			}
			$this->insert($mapping, $form, $request, $response);
			$request->setAttribute("tutorial", $array);
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('assign');
	}

	function cancel(&$mapping,&$form,&$request,&$response) {
		
		if (isset($_REQUEST['group_id'])){
			$group_id = $_REQUEST['group_id'];
			
			$service_factory= new servicefactory();
			$service_factory->begin_txn();
			$service		= $service_factory->get_cfacility_service();
			
			$service->delete_bygroup($group_id);
			
			$this->insert($mapping, $form, $request, $response);
			
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('assign');
	}

	function edit(&$mapping,&$form,&$request,&$response) {
		
		if (isset($_REQUEST['group_id'])){
			$group_id = $_REQUEST['group_id'];
			$fid = $_REQUEST['fid'];
			
			$service_factory= new servicefactory();
			$service_factory->begin_txn();
			$service		= $service_factory->get_cfacility_service();
			
			$category = $service->select_assign_bygroup_and_fid($fid, $group_id);
			if (isset($category['category'])) $category = array_unique($category['category']);
			$array = array();
			if ($category)
			foreach($category as $v){
				$_REQUEST['category'][] = $v;
				$array[] = $service->select_tutorial_by_cid($v);
			}
			$_REQUEST['group_id'] = $group_id;
			$this->insert($mapping, $form, $request, $response);
			$request->setAttribute("tutorial", $array);
			
			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('assign');
	}

}
?>