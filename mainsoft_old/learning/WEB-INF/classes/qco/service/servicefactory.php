<?
include_once 'connection.php';
include_once 'queryutil.php';

class servicefactory {

  var $connection; 
  var $query_util;
  var $db;
  var $temp;

  function servicefactory() {
	 $this->connection = new connection(); 
	 $this->query_util = new queryutil();
  }

  function begin_txn() {
	  $this->db = $this->connection->get_connection();
  }

  function commit_txn() {
	  $this->connection->close_connection($this->db);
  }

  function rollback_txn() {
	  //$this->db->rollback();
	  //$this->db->disconnect();
  }


  function get_login_service() {
    return new loginservice($this->db,$this->query_util);
  }

   function get_publication_service() {
	   
    return new publicationservice($this->db,$this->query_util);
  }	   

  function get_staff_service() {
    return new staffservice($this->db,$this->query_util);
  }
  function get_events_service() {
    return new eventsservice($this->db,$this->query_util);
  }

   function get_profile_service() {		  
    return new profileservice($this->db,$this->query_util);
  }

  function get_link_service() {		  
    return new linkservice($this->db,$this->query_util);
  }

  function get_aboutus_service() {		  
    return new aboutusservice($this->db,$this->query_util);
  }
  function get_news_service() {		  
    return new newsservice($this->db,$this->query_util);
  }
  function get_register_service() {		  
    return new registerservice($this->db,$this->query_util);
  }

   function get_sitecontent_service() {		  
    return new sitecontentservice($this->db,$this->query_util);
  }

  function get_facility_service() {		  
    return new facilityservice($this->db,$this->query_util);
  }

 
  function get_forms_service() {		  
    return new formsservice($this->db,$this->query_util);
  }

  function get_tutorial_service() {		  
    return new tutorialservice($this->db,$this->query_util);
  }

  function get_ctutorial_service() {		  
    return new ctutorialservice($this->db,$this->query_util);
  }

  function get_schedule_service() {		  
    return new scheduleservice($this->db,$this->query_util);
  }
  
  function get_cfacility_service() {		  
    return new cfacilityservice($this->db,$this->query_util);
  }

  function get_cuser_service() {		  
    return new cuserservice($this->db,$this->query_util);
  }

  function get_creport_service() {		  
    return new creportservice($this->db,$this->query_util);
  }

  function get_category_service() {		  
    return new categoryservice($this->db,$this->query_util);
  }

  function get_group_service() {		  
    return new group_service($this->db,$this->query_util);
  }

  function get_systemservice() {		  
    return new systemservice($this->db,$this->query_util);
  }

  function get_importservice() {		  
    return new importservice($this->db,$this->query_util);
  }
  
}
?>