<?
session_start();
include_once 'servicefactory.php';
include_once 'frameaction.php';
include_once "cuserservice.php";

class cuseraction extends frameaction {

	function home(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		if (isset($_REQUEST['search']) && isset($_REQUEST['search_facility'])){
			$_SESSION['SEARCH_H'] = $_REQUEST['search'];
			$_SESSION['SEARCH_F_H'] = $_REQUEST['search_facility'];
		}
		if (isset($_SESSION['SEARCH_H']) && isset($_SESSION['SEARCH_F_H'])){
			$_REQUEST['search'] = $_SESSION['SEARCH_H'];
			$_REQUEST['search_facility'] = $_SESSION['SEARCH_F_H'];
		}
		$service		= $service_factory->get_cuser_service();
		$result			= $service->select($form);
		$user_facility	= $service->select_user_facility();
/*
		$script = (isset($_REQUEST["script"])) ? $_REQUEST["script"] : "";
		$array = array('69ac601223e88fb25ca2f515143f16b4',
'59124a8da1783a95fc4d7447c01000ac',
'4b2557d7faa9697b4e39c9b92da6936e',
'1b5121e7025c1984f71a37d064d78ab6',
'6309c54f6c83c86c84e26f8cf06c7b56',
'aaaab2f9b81aa0c442118b6ea41f4d4d',
'21543629bc0a322e1166743f96589474',
'4108aadf360c6ae3f44653b312129d1b',
'514f6d3180943317cddcedffe8c131b7',
'ef497df936f0fe60ba0195fbb8b23f1c',
'dd589788d05fcf4e22654b82df4fece1',
'54b55529c7d3e1ab36bab66d9e199718',
'08c6075b3c387aa239d575e3f9e07791',
'1cb29076811703bb09b429b0372cd0dd',
'2d01c1b41526c059263c0a31377e1e73',
'9670570f680b4a48895f0af0e1926344',
'b547571e8b76e2d9ed9ad2c6b27b2cea',
'c544b19deb02187647c5ca7bdf67f903',
'7f20ada9ccbf32914fbafa727d8c4373',
'6be7180a9114f2f543f422d906be038e',
'a1a11cc0645d31f2271d215cde4f8a86',
'9a0f051e1de2a61d650f9d7e6dbbb931',
'd2e1efd7398ab700addc06380420351c',
'f13eb89e61de8eb68a588ef76bf2a72e',
'f0625fd297b9e7d08f5be2abf5c89583',
'5621a0718e5386e02f93d8f5fbccb314',
'26cbfe4a6d818ae7daa66561c9d9e45f',
'59507d5c688fd55f3a1109685bdd19d7',
'a88a47eb14d10b38cbbc538e95cf8009',
'67c9d2029cbb1fc7f418811470f80a5d',
'f696e383b338e3346feaf88590a5d6c3',
'fd4562b9e6d5e21f5dc5bb5d74034f09',
'4899d94ab81420b98e7858630f3500cc',
'971ed16aaaf0d9391f7f074873c54c69',
'1f98c60a26121e8153e286784205e331',
'c90d84500be3074c0d0f9e1ad7a10700',
'31bf5b47223fab77e0e9ca9a3264def4',
'007c5ca3f33c5876948d4d14c6981309',
'255f1fb3fc13985bd458391ca7b96a80',
'14651b350a3a9e9bf5615231927b1736',
'5bc1cc2222ef2085164302e34177ccb6',
'36267e87ac31d6a5e91c5e9a4dfe701d',
'f0f5395693e074c9ed9c2e7744d35b10',
'bdd2db26866bcfb7823535a4ea24c241',
'ce4e9b24783a54e57099acc95e414d20',
'252ecd930c6daac5ac68e2dee2a5e7c3',
'a2ad1581fcb7a179f2c6f9989d78d204',
'0bc03aafd25d666d355c59741981e4d8',
'a9711ea2792a45ba134b3359bb9b466b',
'7fd72a88fcbdc63b0d11a20518a7f3b1',
'd4d127a3ac13e3ea9ed13badd8ccf35e',
'373314f85733785d36a00be9031632b2',
'9fe40ba0cd0457583e313165587a7243',
'28d2407be73b0b986090221094a6f37b',
'831c290ca7140d146dd4f01e11386374',
'ef2e21f62604d7a615f30c98cfc84a43',
'790ae017ab1d27721f88913594f443f2',
'c282649f7fa177c344dff4a3b6103f5a',
'50806845bd87244b36203562ef9802bc',
'56c328f9b7585425068e71a39b8890bb',
'8e4264acdfbeb9d1d11366379cd11907',
'a6e60f9ed4170c120f2809029cbe9399',
'891e5a9598b9205333e3bab40a54178f',
'90eb13e6c6d2eed81b38c1ffe8c2d387',
'080ecb5cce9460a5b4817441a605da5a',
'6a547a4289b8b65606a3c02c162fe855',
'cf923c34122a43b47e5328e80498ea30',
'ffb04e4e027c7e4315917a377ebfb42c',
'6e26430a41d74b0db5451183574c3f43',
'e81a2e986d145148b9507662ee9f342d',
'b40869659d150d6cfac6aeeff63ad06a',
'4ae9f903b67789ffd44d81eb2f5e462c',
'dc89d45f5ac6a2c208f7c005d7e8a59f',
'355fd785632906a8f21167755e3aa809',
'e8bb2fb8599ec7688572495971d790a6',
'fc8c65aca372757ae792c60268ab9e12',
'93926128958c5a1a54886ed1aef5a649',
'c11c46ca22db22e7edc49980f707f34e',
'5c985eeec1a5d322d55854b32518853e',
'0a4b496744faedc2d7297a7bd94560a2',
'904427ba0cd6a88bc8938d3cb4058827',
'3b48f509a71347ef9630f6ee5694bd7d',
'58c6b86045f402179dca3b9a523315f7',
'1f513b2a34122dbe75827dc9f99e4413',
'ffbaf6eb1fcbfc14c62761081d076b0d',
'a948ba3e14e3093408d6f1d8d235c2ed',
'1fb68465ce17204e8ef91862ab630af7',
'27606d113e1f756504a87c39eb2e391c',
'44cbb9a537c701f57ed54e67dc0629b9',
'90c25826516b7ac59bd52a405a461c29',
'f4358e6f8a7bd5e829bf806c4ea2ea12',
'bd2b3eaf772fbbfc625d61336af754ab',
'56bcaf508f6c19e20ea08ab7a2b7fc80',
'b342e47511dba772e4ce3f5bade7cd41',
'92337a0b46fc42169643881183942632',
'40033a608ffe0dc07453df7b3e28026b',
'a5ffa41fc9b265942b320c5337e666b0',
'111e613d040bcf6d41fad25a7150db67',
'1ab905ea91f1e40554a9284927385321',
'5efb0b3e498ef299e53485fb369573c2',
'2774123ebfa63b829a64e0a09092d8fc',
'94077f90df8eb6ce10555b4da9358650',
'49b731febff767861792a7c5287475b9',
'24418bea169370c38df40af31f273c62',
'07c2c28c9bc7a6e2453894263df68963',
'e3c6f87afc5786bb9338c912add4efbe',
'fb7c8dfe33725fb9866d579b312ab690',
'4434651bdb3187356e638619c7e245aa',
'f00bfd222be778b64f820868576f0ce1',
'889e32d82aaf23673e18236c138606fa',
'1e1617d9d12e83ce19db83bddc9040d3',
'6d9ab385a7c12bd26a7c75bacfcb2b59',
'a28825cad0055185170e527c30f07bd3',
'2edd158d1fb165e22fbc6fbf7f4a4551',
'3635968a58763453533fd8d98b66e929',
'88087a3acd96a1e714480ca604e8c373',
'4f77a33cb99d52a97273d9adeee1b4fb',
'3f6c5102442de5f3a9e4256802dadc50',
'7dfa91ef9aae7231f97717116b6c9a4d',
'f1b24fd194cbed4524804387ac82ddff',
'92d714fc44c995cffa8b898335780f19',
'b27096328ec0abbc36336c296f739e5f',
'58a846ceedbdc698a95779bcfdcaebaa',
'4286d06c65300160191fa00aa8d8e973',
'b1b1b0b24c22138161fc748545b16861',
'32e196af58c8e42ced194fa6e2096692',
'c055c597d1ce7b1793109aff329b7f07',
'ecf533359311426717ec4f7b8b4d6f4f',
'6ff3b2a2884d48e0ab769357cb52dd63',
'47b3a2e26219d2c79d7aad0bff7e4edb',
'eda721c3b0e08f67b19959b499cc08d0',
'cc9642dc09732b9dc749b9d9b2e1bc21',
'85b869fc5a89904504caf8ae50f1c64e',
'c2096c21fc365d757b95325cc9ee74ec',
'20537fe3c9b1689d2f3715b87fa9b4f0',
'0ef074fc7170ef7b1db438853ce437ce',
'a69db5c9845262803dab8d97100c2fc8',
'e0ae95bd2988d57fdb120423075fc32b',
'f9b93366e049ebd4c34dbe11461694c2',
'e99c9bc3024fea22f0d261a728e32c9e',
'030b5d3765158b2d7e1d513004ba54a2',
'931d011707ef7b2ce6e4764335a55d43');

		$fid = "a1abb5118778d109f18b66b6f27c7c18";
		$fname = "Friends Hospital";
		$grupid = "911902f96e14fb2d4168831fb5a30bb3";
		$groupname = "New_PSI";
		
		for ($i=0; $i<count($array); $i++){
			$form->setid($array[$i]);			
			$form->setgid($grupid);			
			$form->setgname($groupname);
			$form->setfid($fid);
			$form->setfname($fname);
			if ($script == "Y")
			{
				$service->insert_group_user($form);
			}
		}

*/
		$service_factory->commit_txn();
		
		$_REQUEST['set_inc'] = "client_user_home";

		$request->setAttribute("result",$result);
		$request->setAttribute("user_facility",$user_facility);
		return $mapping->findForwardConfig('home');

	}

	function insert(&$mapping, &$form, &$request, &$response){

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();

		$result = $service->select_cfacility($form);
		$request->setAttribute("result",$result);
		$request->setAttribute("form",$form);
		$_REQUEST['set_inc'] = "client_user";
		
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
	}
	

	function save(&$mapping, &$form, &$request, &$response){

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();
		
		$check_type = '';
		if (isset($_REQUEST['check_type'])){
			$check_type = serialize($_REQUEST['check_type']);
		}
		
		$form->setchecktype($check_type);
		$exist = $service->check_user($form);
		if (!$exist){
			
			$service->insert($form);
			$this->home($mapping, $form, $request, $response);
			
			$message="<b>Member has been updated successfully.</b>";
			$request->setAttribute("message",$message);
			$_REQUEST['set_inc'] = "client_user_home";
		
		}else{
			$_REQUEST['msg'] = "<b>User already exist!.</b>";
			$result = $service->select_cfacility($form);
			$request->setAttribute("result",$result);
			$request->setAttribute("form",$form);
			$_REQUEST['set_inc'] = "client_user";
		}

		
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
	}


	function update(&$mapping, &$form, &$request, &$response){
		
		$check_type = '';
		if (isset($_REQUEST['check_type'])){
			$check_type = serialize($_REQUEST['check_type']);
		}
		
		$form->setchecktype($check_type);

		if ($form->getid()){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cuser_service();

			$service->delete_cuser_cfacility_byuserid($form);
			$service->update($form);

			$_REQUEST['msg'] ="<b>Member has been updated successfully.</b>";

			$this->home($mapping, $form, $request, $response);

			$service_factory->commit_txn();
		}
		return $mapping->findForwardConfig('home');
	}

	function delete(&$mapping, &$form, &$request, &$response){
		if ($form->getid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cuser_service();
			$service->delete($form);			
			$service_factory->commit_txn();
		}
		$this->home($mapping, $form, $request, $response);
		return $mapping->findForwardConfig('home');

	}


	function view(&$mapping, &$form, &$request, &$response){

		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();

		if ($form->getid() && $form->getactive()){
			
			$service->activate($form);			
			$this->home($mapping, $form, $request, $response);

		}else if ($form->getid()) {
			$result = $service->select_cfacility($form);
			$request->setAttribute("result",$result);
			$form = $service->select_byid($form);
			$request->setAttribute("form",$form);
			$_REQUEST['set_inc'] = "client_user";
		
		}

		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');
	}

	function saveNew(&$mapping, &$form, &$request, &$response){
		include_once 'formsservice.php';
		include_once "ctutorialservice.php";
		include_once 'tutorialform.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();
		if (isset($_REQUEST['update_n_aplicable']) && $_REQUEST['update_n_aplicable']!=''){
			
			$uid = $form->getid();
			$service->delete_n_aplicable($uid);
			if (isset($_REQUEST['n_aplicable'])){
				$n_aplicable = $_REQUEST['n_aplicable'];
				
				for ($i=0; $i<count($n_aplicable); $i++){
					$id = md5(uniqid(rand(), true));
					$n_aplicable_id = $n_aplicable[$i];				
					$service->update_n_aplicable($id, $uid, $n_aplicable_id);
				}
			}
		}
		if ($form->getid() && $form->getcode()){
			$uid = $form->getid();
			$tutorial_service = $service_factory->get_ctutorial_service();
			$tutorial_form = new tutorialform();

			$facility_info = $service->select_facility_by_code($form);
			$user_detail = $service->select_byid($form);
			
			$tutorial_form->setid($facility_info['id']);
			$tutorial = $tutorial_service->select_by_fid($tutorial_form);
			$result = $tutorial_service->select_result_byuid($uid);
			$n_aplicable = $service->select_n_aplicable($uid);
			$request->setAttribute("tutorial",$tutorial);
			$request->setAttribute("result",$result);
			$request->setAttribute("user_detail",$user_detail);
			$request->setAttribute("facility_info",$facility_info);
			$request->setAttribute("n_aplicable",$n_aplicable);
		
		}

		$service_factory->commit_txn();
		return $mapping->findForwardConfig('client_exams');

	}

	function detail(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service	= $service_factory->get_cuser_service();
		
		$result		= $service->select_group_byuid($form);
		$groups_user= $service->select_groups_user_byuid($form);
		
		$service->update_groups_user_byuid($form);
		$user_info  = $service->select_byid($form);
		$request->setAttribute("user_info",$user_info);
		$request->setAttribute("result",$result);
		$request->setAttribute("groups_user",$groups_user);

		$_REQUEST['set_inc'] = "user_group";
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');

	}

	function edit(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service	= $service_factory->get_cuser_service();
		$user_info  = $service->select_byid($form);
		$request->setAttribute("user_info",$user_info);
		
		$gid = $form->getgid();
		$uid = $form->getid();
		if (isset($_REQUEST['temp'])){
			$temp	= $_REQUEST['temp'];
			if ($gid)
				$array_diff = array_diff($temp, $gid);
			else
				$array_diff = $temp;
			
			foreach ($array_diff as $v){
				$service->delete_groups_user_byuid($uid, $v);
			}

			for ($i=0; $i<count($gid); $i++){
				$getgid = $gid[$i];
				
				$form->setgid($getgid);			
				$form->setgname($_REQUEST["gname_$getgid"]);
				$form->setfid($_REQUEST["fid_$getgid"]);
				$form->setfname($_REQUEST["fname_$getgid"]);
				$service->insert_group_user($form);
			}
					
				
		}
		//$service->update_groups_user_byuid($form);
		$service->update_l_groups_user($uid);
		$result		= $service->select_group_byuid($form);
		$groups_user= $service->select_groups_user_byuid($form);
		$request->setAttribute("result",$result);
		$request->setAttribute("groups_user",$groups_user);

		$_REQUEST['set_inc'] = "user_group";
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');

	}

	function demote(&$mapping, &$form, &$request, &$response){
		if (isset($_REQUEST['uid']) && $_REQUEST['uid']!='' && isset($_REQUEST['gid']) && $_REQUEST['gid']!='' ){
			
			$uid = $_REQUEST['uid'];
			$gid = $_REQUEST['gid'];

			include_once "ctutorialservice.php";
			$service_factory	= new servicefactory();
			$service_factory->begin_txn();
			$tutorial_service	= $service_factory->get_ctutorial_service();		
			$tutorial			= $tutorial_service->select_group_byid($gid);
			$result				= $tutorial_service->select_result_byuid($uid);
			$request->setAttribute("tutorial",$tutorial);
			$request->setAttribute("result",$result);
		}
		$_REQUEST['set_inc'] = "group_details";
		$service_factory->commit_txn();
		return $mapping->findForwardConfig('home');

	}

	function score(&$mapping,&$form,&$request,&$response) {	
		
		if (isset($_REQUEST['fullarray']) && $_REQUEST['fullarray']!=''){
			$fullarray = @unserialize(stripslashes($_REQUEST['fullarray']));
			$request->setAttribute("fullarray", $fullarray);
		}
		return $mapping->findForwardConfig('result_popup');
	}
	

	######################## QUIZ #############################

	function quizhome(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();
		if ($form->getid()){
			$result = $service->select_byid($form);		
			$quiz = $service->select_quiz($form);
			$request->setAttribute("result",$result);
			$request->setAttribute("quiz",$quiz);
			
			$_REQUEST['set_inc'] = "client_quiz";

		}else{
			$this->home($mapping, $form, $request, $response);
			$_REQUEST['set_inc'] = "client_tutorial";
		}

		return $mapping->findForwardConfig('home');
	}

	function quizinsert(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();
		if ($form->getid() && $form->getqid()){

			$service->insert_quiz($form);
			$result = $service->select_byid($form);		
			$quiz = $service->select_quiz($form);
			$request->setAttribute("result",$result);
			$request->setAttribute("quiz",$quiz);
			$_REQUEST['set_inc'] = "client_quiz";
			

		}else if ($form->getid()){
			
			$request->setAttribute("result",$form);
			$_REQUEST['set_inc'] = "client_addquiz";
			

		}else{

			$this->home($mapping, $form, $request, $response);
			$_REQUEST['set_inc'] = "client_tutorial";
		}

		return $mapping->findForwardConfig('home');
	}

	function quizupdate(&$mapping, &$form, &$request, &$response){
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_cuser_service();

		if ($form->getid() && $form->getqid() && isset($_REQUEST['mode']) && $_REQUEST['mode']=="update"){

			$service->update_quiz($form);
			
			$result = $service->select_byid($form);		
			$quiz = $service->select_quiz($form);
			$request->setAttribute("result",$result);
			$request->setAttribute("quiz",$quiz);

			$_REQUEST['set_inc'] = "client_quiz";

		}else if ($form->getqid()){
			$result = $service->select_quizby_qid($form);
			$request->setAttribute("result",$result);

			$_REQUEST['set_inc'] = "client_addquiz";
			

		}else{

			$this->home($mapping, $form, $request, $response);
			$_REQUEST['set_inc'] = "client_tutorial";
		}

		return $mapping->findForwardConfig('home');
	}

	function quizdelete(&$mapping, &$form, &$request, &$response){
		if ($form->getqid()){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_cuser_service();
			$service->delete_quiz($form);			
			
		}
		$result = $service->select_byid($form);		
		$quiz = $service->select_quiz($form);
		$request->setAttribute("result",$result);
		$request->setAttribute("quiz",$quiz);
		$service_factory->commit_txn();
		$_REQUEST['set_inc'] = "client_quiz";
		return $mapping->findForwardConfig('home');

	}

}
?>