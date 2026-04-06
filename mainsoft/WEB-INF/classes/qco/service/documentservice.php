<?
include_once 'servicefactory.php';
class documentservice{
	var $service_factory;
	function documentservice(){
		return $this->service_factory = new servicefactory();
//		$service_factory->begin_txn();
//		$query_str = "SELECT * FROM document";
//		$result = $service_factory->query_util->query_result($service_factory->db, $query_str,null);
//		echo '<pre>';var_dump($result);
//		$service_factory->commit_txn();
	}

	function get_all_document($query){
		
		$query_str = "SELECT * FROM document ORDER BY $query";
		
		return $result = $this->service_factory->query_util->query_result($this->service_factory->db, $query_str, null);
	}

	function add_document($param){
		
		$query_str = "INSERT INTO document(id, data_type, file_name, cdate) VALUES(?, ?, ?, ?)";
		$this->service_factory->query_util->query_update($this->service_factory->db, $query_str, $param);
	}

	function delete_document($param){
		$query_str = "DELETE FROM document WHERE id=?";
		$this->service_factory->query_util->query_update($this->service_factory->db, $query_str, $param);
	}
}
?>