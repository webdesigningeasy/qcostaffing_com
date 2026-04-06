<?php

include_once 'MDB2.php';

class queryutil {	

	function  queryutil() {}

	function query_update ($db,$query_str,$param) {
		
		$stmt=$db->prepare($query_str);
		$stmt->bindParamArray($param);

		$status = $stmt->execute();
		$stmt->free();
		if($status)
		return 1;
	}



	function query_result ($db,$query_str,$param) {

		 $array = array();
		 $stmt=$db->prepare($query_str);
		 $stmt->bindParamArray($param);//as stmt.setString(1,"aa") in java
		 $result = $stmt->execute();

		 if (MDB2::isError($result)) {
            echo "Error executing prepared query:-  <br>QUERY-$query_str<br>".$result->getMessage();
			/*$ipaddr = $_SERVER['REMOTE_ADDR'];
			$adminemail = 'saudrashid@rediffmail.com';
			$message = "there might have been a slight problem with the database of zenfinancial!\nthe problem may be:\n   • database/table does not exist,\n	 • syntax error in sql queries. \n Query is : $queryStr \n\n	Error From: $ipaddr \n";
			mail($adminemail,'zenfinancialdatabaseerror',$message,'from:mis1@zenfinancial.com');*/
			//header("Location:connectionerror.php");
        }

		$array = $result->fetchAll('MDB2_FETCHMODE_ASSOC');	 	

		$result->free();
		$stmt->free();		
		return $array;
	}

	function query_result_noparam ($db,$query_str) {

		$stmt=$db->prepare($query_str);
		$result = $stmt->execute();
		if (MDB2::isError($result)) {
            echo "Error executing prepared query:-  <br>QUERY-$query_str<br>".$result->getMessage();
			//var_dump($param);
			return 1;
        }
		$array = $result->fetchAll('MDB2_FETCHMODE_ASSOC');	 	
		$result->free();
		$stmt->free();		
		return $array;
	}


}
?>