<?php
include_once 'MDB2.php';
class connection {
  var $connection;
  var $user;
  var $pass;
  var $host;
  var $dbName;
  var $dbType;
  var $info;
  var $db;
  var $dsn;
  function  connection() {
	
	$this->user = 'dbm.qcostaffing.com';
    $this->pass = 'atrum';
	$this->host = 'sqlc6.megasqlservers.com';
	$this->dbName ='register_qcostaffing_com';
    $this->dbType = 'mysql';

	$this->dsn['username'] = $this->user;
    $this->dsn['password'] = $this->pass;
    $this->dsn['hostspec'] = $this->host;
    $this->dsn['phptype'] = $this->dbType;
	$this->dsn['database'] = $this->dbName;      
    $this->info= get_class($this).':';
  }
  
 function get_connection(){
	$this->info.=__LINE__ +1;
	$db =& MDB2::connect($this->dsn);
	// With MDB2::isError you can differentiate between an error or
    // a valid connection.
	if (MDB2::isError($db)) {		
		/*$ipaddr = $_SERVER['REMOTE_ADDR'];
		$adminemail = 'saudrashid@rediffmail.com';
		$message = "there might have been a slight problem with the database of zenfinancial!\nthe problem may be:\n  • no connection with database,\n	\n	Error From: $ipaddr \n";
		mail($adminemail,'zenfinancialdatabaseerror',$message,'from:mis1@zenfinancial.com');*/
		header("Location:connectionerror.php");
    }
	return $db;
 }

 function close_connection($db){
	$db->disconnect();

 }
 
}
?>