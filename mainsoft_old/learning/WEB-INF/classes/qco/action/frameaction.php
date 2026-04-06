<?

require_once 'Action.php';
class frameaction extends Action {
	function execute(&$mapping, &$form, &$request, &$response) {
		
		if(!isset($_SESSION['userid']) && !isset($_SESSION['facility_admin_id'])) {
			header("location:index.php?logout=set");
		}

		if (isset($_REQUEST['action'])){
			$action = $_REQUEST['action'];
			
		}
		 if (isset($_REQUEST['item'])){
		   $item=$_REQUEST['item'];				   
		   $_SESSION['item']=$item;
		 }

		 if (isset($_REQUEST['view_type'])){
			$view_type=$_REQUEST['view_type'];				   
		   $_SESSION['view_type']=$view_type;
		 }

		if ($action == 'home') {
			return $this->home($mapping,$form,$request,$response);
		} else if ($action == 'insert') {
			return $this->insert($mapping,$form,$request,$response);
		} else if ($action == 'update') {
			return $this->update($mapping,$form,$request,$response);
		} else if ($action == 'delete') {
			return $this->delete($mapping,$form,$request,$response);
		} else if ($action == 'view') {
			return $this->view($mapping,$form,$request,$response);
		} else if ($action == 'save') {
			return $this->save($mapping,$form,$request,$response);
		} else if ($action == 'saveNew') {
			return $this->saveNew($mapping,$form,$request,$response);
		} else if ($action == 'cancel') {
			return $this->cancel($mapping,$form,$request,$response);
		} else if($action == 'detail') {
			return $this->detail($mapping,$form,$request,$response);
		}else if($action == 'edit') {
			return $this->edit($mapping,$form,$request,$response);
		}else if($action == 'demote') {
			return $this->demote($mapping,$form,$request,$response);
		}else if($action == 'nextmonth') {
			return $this->nextmonth($mapping,$form,$request,$response);
		}else if($action == 'prevmonth') {
			return $this->prevmonth($mapping,$form,$request,$response);
		}else if($action == 'prevptotype') {
			return $this->prevptotype($mapping,$form,$request,$response);
		}else if($action == 'nextptotype') {
			return $this->nextptotype($mapping,$form,$request,$response);
		}else if($action == 'changeptotype') {
			return $this->changeptotype($mapping,$form,$request,$response);
		}else if($action == 'score') {
			return $this->score($mapping,$form,$request,$response);
		}
		else if($action == 'exams') {
			return $this->exams($mapping,$form,$request,$response);
		}
		else if($action == 'quizhome') {
			return $this->quizhome($mapping,$form,$request,$response);
		}else if($action == 'quizinsert') {
			return $this->quizinsert($mapping,$form,$request,$response);
		}else if($action == 'quizupdate') {
			return $this->quizupdate($mapping,$form,$request,$response);
		}else if($action == 'quizdelete') {
			return $this->quizdelete($mapping,$form,$request,$response);
		}
		
	}
}
?>