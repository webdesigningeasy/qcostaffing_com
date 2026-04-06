http = null;
http_new = null;
http_nav = null;

if(window.XMLHttpRequest) {

	http = new XMLHttpRequest();
	http_new = new XMLHttpRequest();
	http_nav = new XMLHttpRequest();
}
else if(window.ActiveXObject) {

	http = new ActiveXObject("Microsoft.XMLHTTP");
	http_new = new ActiveXObject("Microsoft.XMLHTTP");
	http_nav = new ActiveXObject("Microsoft.XMLHTTP");
}

function getYoffset() {
	if (navigator.appName == "Microsoft Internet Explorer") {
		var position = document.body.scrollTop;
	}
	else {
		var position = window.pageYOffset;
	}

	return position;
}

//create loading div start
function createLoadingDiv() {

	loading_Obj = '<div id="loading_mask_div" style="display:none;z-index:209;" class="select-free"></div><div id="loading_div" style="z-index:210; position:absolute; left:40%; top:40%; visibility:hidden;"><TABLE CELLSPACING="0" CELLPADDING="0" BORDER="0"><TR>				<TD WIDTH="180" valign="top" align="center">					<TABLE CELLSPACING="0" CELLPADDING="0" BORDER="0" width="100%">												<tr>							<td colspan="3">								<TABLE CELLSPACING="0" CELLPADDING="0" BORDER="0" width="100%">									<TR>										<TD><IMG SRC="../images/up_left_corner.gif" WIDTH="8" HEIGHT="7" BORDER="0" ALT=""></TD>										<TD background="../images/up_bg.gif" HEIGHT="7" BORDER="0" ALT="" width="100%"></TD>										<TD><IMG SRC="../images/up_right_corner.gif" WIDTH="8" HEIGHT="7" BORDER="0" ALT=""></TD>									</TR>								</TABLE>							</td>						</tr>					<tr>						<td colspan="3">								<TABLE CELLSPACING="0" CELLPADDING="0" BORDER="0" bgcolor="#FFFFFF" width="100%">									<TR>										<TD bgcolor="#C64934" height="2"><IMG SRC="../images/form_spacer.gif" WIDTH="2" HEIGHT="1" BORDER="0" ALT=""></TD>										<TD width="293" align="center"><TABLE cellspacing=0 cellpadding=0><TR><TD align=center height=20><img SRC="../images/loading6.gif"></TD>												</TR></TABLE>										</TD>										<TD bgcolor="#C64934" height="2"><IMG SRC="../images/spacer.gif" WIDTH="2" HEIGHT="1" BORDER="0" ALT=""></TD></TR></TABLE></td></tr><tr><td colspan="3"><TABLE CELLSPACING="0" CELLPADDING="0" BORDER="0" width="100%"><TR><TD><IMG SRC="../images/down_left_corner.gif" WIDTH="8" HEIGHT="7" BORDER="0" ALT=""></TD><TD background="../images/form_bg1.gif" HEIGHT="7" BORDER="0" ALT="" width="100%"></TD><TD><IMG SRC="../images/down_right_corner.gif" WIDTH="8" HEIGHT="7" BORDER="0" ALT=""></TD></TR></TABLE></td></tr></TABLE></TD></TR></TABLE></div>';

	document.write(loading_Obj);
}
//create loading div end

function show_box() {	
	box_Obj = '<div id="box" style="background:#FFFFFF;width:300;" class="select-free" id="dd3"><TABLE cellpadding=0 cellspacing=0 border=0 style="border:1 solid #C64934;" width="300"><TR><TD class="box_title"><div id="title"></div></TD><TD class="box_title"><A HREF="#a" onclick="close_box();"><img SRC="../images/close.gif" border=0></A></TD></TR><TR><TD valign=top colspan=2><div id="body"></div></TD></TR></TABLE><!--[if lte IE 6.5]><iframe></iframe><![endif]--></div>';
	return box_Obj;
}

function close_box(){
	document.getElementById("showing_box").innerHTML		=  "";
	document.getElementById("loading_mask_div").style.display = "none";
}

// ##  common functions 
function showLoading() {

	position = getYoffset();
	
	document.getElementById("loading_div").style.visibility = "visible";
	document.getElementById("loading_div").style.top = position + 250;
	document.getElementById("loading_mask_div").style.display = "block";
}

function hideLoading() {

	document.getElementById("loading_div").style.visibility = "hidden";
	document.getElementById("loading_mask_div").style.display = "none";
}


// ####################################### Client Functions

function select_tutorial_by_category_id(obj) {
	
	str = '';	
	for (i=0; i<obj.length; i++)
	{
		if (obj[i].selected==true)
		{
			str += "&category[]="+obj[i].value;
		}		
	}
	url = "main.php?do=cfacility&action=detail"+str;
	
	http.open("GET", url, true);
	http.onreadystatechange = function getResponse() {
	
		if(http.readyState == 1) {

			showLoading();
		}
		if(http.readyState == 4) {
			document.getElementById("view_all_tutorial_id").innerHTML = http.responseText;
			hideLoading();
		}
	}

	http.send(null);
}

function assign_tutorial() {
	tutorial_obj = document.getElementById("tutorial");
	groups_obj = document.getElementById("groups");
	fid = document.getElementById("fid").value;

	str = '';
	str += '&fid='+fid;
	if (tutorial_obj.value=='')
	{
		alert("Select Tutorial");
		tutorial_obj.focus();
		return false;
	}

	if (groups_obj.value=='')
	{
		alert("Select Group");
		groups_obj.focus
		return false;
	}
	for (i=0; i<groups_obj.length; i++)
	{
		if (groups_obj[i].selected==true)
		{
			str += "&groups_id="+groups_obj[i].value;
			str += "&groups="+groups_obj[i].text;			
		}		
	}
	
	counter = 0;	
	for (i=0; i<tutorial_obj.length; i++)
	{
		if (tutorial_obj[i].selected==true)
		{
			str += "&tutorial_id[]="+tutorial_obj[i].value;
			str += "&tutorial[]="+tutorial_obj[i].text;			
			counter++;
		}		
	}
	if (counter > 15)
	{
		alert("you can select Maximum 15 Tutorial for one group");
		tutorial_obj.focus();
		return false;
	}
	
	url = "main.php?do=cfacility&action=saveNew"+str;

	http.open("GET", url, true);
	http.onreadystatechange = function getResponse() {
	
		if(http.readyState == 1) {

			showLoading();
		}
		if(http.readyState == 4) {
			document.getElementById("assign_id").innerHTML = http.responseText;
			hideLoading();
		}
	}

	http.send(null);
}


function delete_groups(id) {
	
	status = window.confirm("Are you sure! you want delete");
	if (status=="true")
	{
		fid = document.getElementById("fid").value;
		str = '&fid='+fid;
		str += "&group_id="+id;

		url = "main.php?do=cfacility&action=cancel"+str;
		http.open("GET", url, true);
		http.onreadystatechange = function getResponse() {
		
			if(http.readyState == 1) {

				showLoading();
			}
			if(http.readyState == 4) {
				document.getElementById("assign_id").innerHTML = http.responseText;
				hideLoading();
			}
		}

		http.send(null);
	}	
}

function edit_groups(id) {
	
	fid = document.getElementById("fid").value;
	str = '&fid='+fid;
	str += "&group_id="+id;

	url = "main.php?do=cfacility&action=edit"+str;
	
	http.open("GET", url, true);
	http.onreadystatechange = function getResponse() {
	
		if(http.readyState == 1) {

			showLoading();
		}
		if(http.readyState == 4) {
			document.getElementById("assign_id").innerHTML = http.responseText;
			hideLoading();
		}
	}

	http.send(null);
	
}

function view_all_tutorial() {
	
	url = "main.php?do=cfacility&action=edit";
	
	http.open("GET", url, true);
	http.onreadystatechange = function getResponse() {
	
		if(http.readyState == 1) {

			showLoading();
		}
		if(http.readyState == 4) {
			document.getElementById("view_all_tutorial_id").innerHTML = http.responseText;
			hideLoading();
		}
	}

	http.send(null);
	
}