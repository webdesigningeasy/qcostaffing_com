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

/*
	$this->user = 'dbm.qcostaffing.com';
    $this->pass = 'atrum';
	$this->host = 'sqlc6.megasqlservers.com';
	$this->dbName ='register_qcostaffing_com';
*/
	$this->user = 'fjmurta_staff';
    $this->pass = 'z7d1LEQ8eT6e';
	$this->host = 'localhost';
	$this->dbName ='fjmurta_staffing';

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
		$message = "there might have been a slight problem with the database of zenfinancial!\nthe problem may be:\n  • no connection with database,\n	\n	Error From: $ipaddr \n";*/
		header("Location:connectionerror.php");
    }
	return $db;
 }

 function close_connection($db){
	$db->disconnect();

 }
 
}
?>