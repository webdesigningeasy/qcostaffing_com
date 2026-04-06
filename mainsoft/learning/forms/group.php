<?
	$sitecontent_dto	= $request->getAttribute("sitecontent_dto");
	$all_group			= $request->getAttribute("all_group");
	$getFacilityById	= $request->getAttribute("getFacilityById");

	$msg5 = (isset($getFacilityById[0]["msg5"])) ? $getFacilityById[0]["msg5"] : "";
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/base_path.inc.php';?>
<link rel="stylesheet" type="text/css" href="../images/style.css">

</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		
		<TD width="167" bgcolor="#206E98" align=center valign=top><BR>
			<?
				include_once 'inc/client_left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

		<TD width="611" valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
					
					<!-- image tr start here -->
				
					<tr>
						<td class="title"> &nbsp; Groups</td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					
					<tr>
						<td align="center">
							
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top" height="25" class="big_font">
									
									Welcome <?=strtoupper($_SESSION["client_fname_sessionid"])?> <?=strtoupper($_SESSION["client_lname_sessionid"])?><BR><BR>
									<?//=$sitecontent_dto->get_description();?></td> 
								</tr>
								
							</table>
							<BR>
							<?if ($msg5){?>
								<TABLE cellspacing="0" cellpadding="5" style="border:solid 1px red;" border="0" width="97%">
									<tr><td style="font-size:12px;" height="25"><B>Message:</B></td></tr>
									<tr><td style="font-size:12px;"><?=$msg5?></td></tr>
								</TABLE>
								<?}?>
							<br><br>
							<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="97%">
								<tr>
									<td class="subtitle">Group Name</td>
									<td class="subtitle" align=center>Date Completed</td>
									<td class="subtitle" align=center>Certificate</td>
								</tr>
								<?
								$j=1; $cdate = '-';
								for ($i=0; $i<count($all_group); $i++){
									$cdate = '-';
									$id		= $all_group[$i][0];
									$name	= $all_group[$i][1];
									if ($all_group[$i][3] && $all_group[$i][3] != '00/00/00')
									$cdate	= $all_group[$i][3];
									$status	= $all_group[$i][4];
									$certificate = 'Not Complete';
									if ($status=='C'){ 
										if (isset($_SESSION['client_facility_print']) && $_SESSION['client_facility_print'] == 'Y'){
											$certificate = "Completed";
											
										}else{
											$certificate = '<A HREF="main.php?do=cforms&action=home&groupid='.$id.'&mode=print&display=tutorial" target="_blank">Print Certificate</A>';
										}
									}
								?>
								<tr>
									<td height="22"> &nbsp; <B><?=$j?>. <A HREF="main.php?do=cforms&action=home&groupid=<?=$id?>"><?=$name?></B></A></td>
									<td align=center><?=$cdate?></td>
									<td align=center><?=$certificate?></td>
								</tr>
								<?
									$j++;
								}?>
							</table>
							<?
							if (isset($_SESSION['client_admin']) && $_SESSION['client_admin']=='Y'){
							?>
								<BR>
								<TABLE cellspacing="0" cellpadding="0"  border="0" width="97%">
								<tr>
									<td height="35" >
									<input type="button" class="button" onclick="javascript:window.location='main.php?do=creport&action=home'" value="Competencies Due by Users"> <BR>
									<B>Help:</B> This report gives a list of users who have their competency due before a particular due date.
									<BR><BR>

									<input type="button" class="button" onclick="javascript:window.location='main.php?do=creport&action=detail'" value="Print User Certificates"><BR>
									<B>Help:</B> This report is used to print certificates for users who have completed their competencies in a particular time frame.
									<BR><BR>
									<input type="button" class="button" onclick="javascript:window.location='main.php?do=creport&action=delete'" value="Report User Group"><BR>
									</td>
								</tr></TABLE>
								<BR>
								<?}?>
								
							<BR><BR><BR><BR><BR><BR><BR><BR><BR><BR><BR><BR><BR><BR><BR><BR><BR><BR>
			           </td>
		            </tr>
					
	           </table>
			   
		</TD>
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>

