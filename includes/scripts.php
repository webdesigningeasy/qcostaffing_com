		<script type="text/javascript">			
 			$(document).ready(function(){ 
        		$("ul.sf-menu").supersubs({ 
            		minWidth:    2,   // minimum width of sub-menus in em units 
            		maxWidth:    30,   // maximum width of sub-menus in em units 
            		extraWidth:  1     // extra width can ensure lines don't sometimes turn over 
				}).superfish();  // call supersubs first, then superfish, so that subs are 
				
				$("ul.sf-menu2").supersubs({ 
            		minWidth:    2,   // minimum width of sub-menus in em units 
            		maxWidth:    30,   // maximum width of sub-menus in em units 
            		extraWidth:  1     // extra width can ensure lines don't sometimes turn over 
				}).superfish();  // call supersubs first, then superfish, so that subs are 
  			}); 
		</script>
        
         <script type="text/javascript">
			$(function() {
			$('#home').cycle({ 
			fx: 'none',
			timeout: 300,
			delay: 500,
			autostop: 3
			});
			}); 
		</script>

<script type="text/javascript">
  $(function() {
    $('.error').hide();
	submitform = true;
    $(".button_nro").click(function() {
		// validate and process form here

      $('.error').hide();
	  	
  	  	var email = $("input#email_address").val();
			
			if (email == "") {
			$("label#email_address_error").show();
			$("input#email_address").focus();
			submitform == false;
			return false;
			}
			else if (!email.match(/^[A-Za-z0-9_-]+([.][A-Za-z0-9_-]+){0,4}[@][A-Za-z0-9_-]+([.][A-Za-z0-9_-]+){1,3}$/)) {
			$("label#email_address_error2").show();
			$("input#email_address").focus();
			submitform == false;
			return false;
			}
		
		if(submitform == true){
		$('#signupbox').hide("slide", { direction: "up" });	
		}
    });
  });
  
</script>
 
 <?php
if($page == 'contact-us'){
?>        
<script type="text/javascript">
  $(function() {
    $('.error').hide();
	submitformContact = true;
    $(".button_contact").click(function() {
		// validate and process form here

      $('.error').hide();
	  	
  	  	var name = $("input#name").val();
  		
		if (name == "") {
        $("label#name_error").show();
        $("input#name").focus();
        submitformContact == false;
		return false;
      	}
		
		var zip = $("input#zip").val();
  		
		if (zip == "") {
        $("label#zip_error").show();
        $("input#zip").focus();
		submitformContact == false;
        return false;
      	}
		
		var email = $("input#email").val();
  		
		if (email == "") {
        $("label#email_error").show();
        $("input#email").focus();
		submitformContact == false;
        return false;
      	}
	  	else if (!email.match(/^[A-Za-z0-9_-]+([.][A-Za-z0-9_-]+){0,4}[@][A-Za-z0-9_-]+([.][A-Za-z0-9_-]+){1,3}$/)) {
		$("label#email_error2").show();
        $("input#email").focus();
		submitformContact == false;
        return false;
		}
		
    });
  });
  
</script>

<?php
}
if($page == 'email-archives'){
?>
<script type="text/javascript">
  $(function() {
    $('.error').hide();
	submitform = true;
    $(".button_email_archive").click(function() {
		// validate and process form here

      $('.error').hide();
	  	
  	  	var email = $("input#email").val();
			
			if (email == "") {
			$("label#email_error").show();
			$("input#email").focus();
			submitform == false;
			return false;
			}
			else if (!email.match(/^[A-Za-z0-9_-]+([.][A-Za-z0-9_-]+){0,4}[@][A-Za-z0-9_-]+([.][A-Za-z0-9_-]+){1,3}$/)) {
			$("label#email_error2").show();
			$("input#email").focus();
			submitform == false;
			return false;
			}
    });
  });
  
</script>
<?php
}
?>      

        <!--Popout signup box-->
		<script type="text/javascript">
        function signup () {
        $('#signupbox').show("slide", { direction: "up" });
        }
        function closesignup () {
        $('#signupbox').hide("slide", { direction: "up" });
        }
        </script>
        
        <!--Hide signup box-->
		<script type="text/javascript">
		$(document).ready(function (){
		if ($.browser.msie && $.browser.version < 7) return;
		$('#signupbox').hide();
		});
		</script>