<?
session_start();
include_once 'documentservice.php';
include_once 'frameaction.php';

class documentaction extends frameaction {

	function home(&$mapping, &$form, &$request, &$response){
		
		$documentservice = new documentservice();
		$documentservice->service_factory->begin_txn();

		if (isset($_FILES["attachment"], $_REQUEST["documnet_type"]) && $_FILES["attachment"]["size"] > 0){
//			echo '<pre>';var_dump($_FILES);
			$name = str_replace(" ", "_", $_FILES["attachment"]["name"]);
			if (file_exists("download/$name")){
				$name = time()."_".$name;
			}
			
			@move_uploaded_file($_FILES["attachment"]["tmp_name"], "download/$name");
			for($i=0; $i<count($_REQUEST["documnet_type"]); $i++){
				$type = $_REQUEST["documnet_type"][$i];
				$param[0] = md5(uniqid(rand(), true));
				$param[1] = $type;
				$param[2] = $name;
				$param[3] = date("Y-m-d H:i:s");
				$documentservice->add_document($param);
			}
		}
		
		$orderby = (isset($_REQUEST["o"]) && $_REQUEST["o"]=="asc") ? "Desc" : "asc";
		
		$f = (isset($_REQUEST["f"]) && $_REQUEST["f"] !="") ? $_REQUEST["f"] : "cdate";

		$query = " $f $orderby";
		$result = $documentservice->get_all_document($query);		
		$documentservice->service_factory->commit_txn();
		$request->setAttribute("result",$result);

		return $mapping->findForwardConfig('home');
	}

	function delete(&$mapping, &$form, &$request, &$response){

		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){

			$documentservice = new documentservice();
			$documentservice->service_factory->begin_txn();
			$param[0] = $_REQUEST["id"];			
			$file = (isset($_REQUEST["file"]) && $_REQUEST["file"]!= "") ? $_REQUEST["file"] : "";
			
			if (file_exists("download/$file") && $file){
				@unlink("download/$file");
			}
			$documentservice->delete_document($param);
			$documentservice->service_factory->commit_txn();
		}
		$this->home($mapping, $form, $request, $response);
		return $mapping->findForwardConfig('home');

	}
	
}
?>