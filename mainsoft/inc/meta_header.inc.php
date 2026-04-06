<?
$NEWSITE_IMG_PATH = "../";
?>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />


<meta name="description" content="Quality Care Options is an industry-leading Joint Commission Certified healthcare staffing agency offering nursing services, healthcare staffing, direct care workers and other healthcare professionals for hospitals and healthcare facilities in Southeast Pennsylvania and surrounding areas in Delaware and New Jersey. From urgent per diem needs to long-term or temporary-to-permanent placement, Quality Care Options is your medical staffing solution." />
<meta name="keywords" content="Healthcare Staffing, Healthcare Professionals, Direct Care Workers, Joint Commission Certified, Nursing Services, Temporary Staffing, Staffing Solutions, Nursing Jobs" />
<title>Quality Care Options | Healthcare staffing leaders</title>
	  

<link rel="shortcut icon" href="<?=$NEWSITE_IMG_PATH?>images/favicon.ico" />


<link rel="stylesheet" type="text/css" href="<?=$NEWSITE_IMG_PATH?>css/qco.css" />
<link rel="stylesheet" type="text/css" href="<?=$NEWSITE_IMG_PATH?>css/dropdown.css" />

<script type="text/javascript" src="<?=$NEWSITE_IMG_PATH?>js/jquery-1.5.1.min.js"></script>
<script type="text/javascript">jQuery.ajaxSettings.traditional = true;</script>
<script type="text/javascript" src="<?=$NEWSITE_IMG_PATH?>js/jquery-ui-1.7.2.custom.min.js"></script>

<script type="text/javascript" src="<?=$NEWSITE_IMG_PATH?>js/jquery-cycle.js"></script>
<script type="text/javascript" src="https://use.typekit.com/arl5ukb.js"></script>
<script type="text/javascript">try{Typekit.load();}catch(e){}</script>

<script type="text/javascript" src="<?=$NEWSITE_IMG_PATH?>js/supersubs.js"></script>
<script type="text/javascript" src="<?=$NEWSITE_IMG_PATH?>js/superfish.js"></script>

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