<?
	$result				= $request->getAttribute("fullarray");
	$all_report_email	= $request->getAttribute("all_report_email");
	$group_info			= $request->getAttribute("group_info");
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/base_path.inc.php';?>
<?include_once 'config.php';?>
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
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/client_left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD width="611" align=center valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="95%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"><?=$result['tutorial'];?></td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top" height="20"><font size="2"><B>Date <FONT  COLOR="red"><?=date("m-d-Y")?></FONT></B></td> 
								</tr>
								<tr>
									<td valign="top" height="20"><font size="2"><B>Total Questions <FONT  COLOR="red"><?=count($result['array']['qid'])?></FONT></B></td> 
								</tr>
								<tr>
									<td valign="top" height="20"><font size="2"><B>Skip Questions <FONT  COLOR="red"><?=$result['skip']?></FONT></B></td> 
								</tr>
								<tr>
									<td valign="top" height="20"><font size="2"><B>Total Marks <FONT  COLOR="red"><?=$result['total']?>%</FONT></B></td> 
								</tr>
							</table>

							<table cellspacing="0" cellpadding="4" border="1" style="border-collapse:collapse;"  width="97%">
								<tr>
									<td class="subtitle" align=center >S.No</td>
									<td class="subtitle" align=center width="85">Question</td>
									<td class="subtitle" align=center width="85">Your Answer</td>
									<td class="subtitle" align=center width="85">Status</td>
									<td class="subtitle" align=center width="85">Right Answer</td>
								</tr>
								<?
								$j=1;
								
								for($i=0; $i<count($result['array']['qid']); $i++){
									if (isset($result['array']['selectquestion'][$i])){
								?>
								<tr>
									<td height="20" width="25"><?=$j?>. </td> 
									<td height="20"><?=$result['array']['q'][$i]?></td> 
									<td height="20"><?=$result['array']['selectquestion'][$i]?></td> 
									<td height="20"><IMG SRC="../images/<?if ($result['array']['selectquestion'][$i]==$result['array']['ans'][$i]){ echo 'tick.gif';} else {echo 'cross.gif';} ?>" WIDTH="16" HEIGHT="16" BORDER="0" ALT=""></td> 
									<td height="20"><?=$result['array']['ans'][$i]?></td> 
									
								</tr>
								<?$j++;
									}
									
								}
								if (isset($_SESSION['left_tutorial']) && $_SESSION['left_tutorial']!='' && isset($_SESSION['client_facility_score'])){
									$left_tutorial_array = explode("|", $_SESSION['left_tutorial']);
									$left_tutorial = $left_tutorial_array[0];
									if ($left_tutorial <= 1 && $_SESSION['client_facility_score'] <= $result['total']){
										send_mail($all_report_email, $group_info);
									}
								}
								?>
								
							</table>
							<BR>
							<TABLE>
								<tr>
									<td align="center" height="25" colspan="5">
									<?if (isset($_SESSION['group_sesssion_id']) && $_SESSION['group_sesssion_id']!=''){?>
									<INPUT TYPE="button" value="Back to Tutorial" onclick="javascript:window.location='main.php?do=cforms&action=home&groupid=<?=$_SESSION['group_sesssion_id']?>'" class="button" class="button"> &nbsp; 
									<INPUT TYPE="button" value="Back to Group" onclick="javascript:window.location='main.php?do=cforms&action=home'" class="button" class="button">
									<?}else{?>
									<INPUT TYPE="button" value="Back to Exams" onclick="javascript:window.location='main.php?do=cforms&action=home'" class="button" class="button">
									<?}?>
									</td> 
								</tr>
							</TABLE>

							<?
							$mailbody = '
								<HTML>
								<HEAD>
								<TITLE>Quality Care Options</TITLE>
								<META NAME="Generator" CONTENT="EditPlus">
								<META NAME="Author" CONTENT="Quality Care Options">
								<META NAME="Keywords" CONTENT="Quality Care Options">
								<META NAME="Description" CONTENT="Quality Care Options">
								<link rel="stylesheet" type="text/css" href="http://www.qcostaffing.com/images/style.css">
								</head>
								<body>

								<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
									<tr>
										<td class="subtitle">Client Name :</td> 
										<td>'.$_SESSION["client_fname_sessionid"].' '.$_SESSION["client_lname_sessionid"].'</td> 
									</tr>
									<tr>
										<td class="subtitle">Toutorial name:</td> 
										<td>'.$result["tutorial"].'</td> 
									</tr>
									<tr>
										<td class="subtitle">Score :</td> 
										<td>'.$result["total"].'</td> 
									</tr>
									<tr>
										<td class="subtitle">Date of Exam :</td> 
										<td>'.date("m-d-Y").'</td> 
									</tr>
								</table>
								</body>
							</html>';
								$from	= $_SESSION["client_email_sessionid"];	//'mohd@maqbool';
								$to		= $_SESSION["client_facility_email"];	//$_SESSION["admin_email"];
								$subject  = "Nurse Test Notification !";
								$headers  = "MIME-Version: 1.0\r\n";
								$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
								$headers .= "From:$from";
							
								//mail($to, $subject, $mailbody, $headers);
							?>
			           </td>
		            </tr>
					
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	function send_mail($all_report_email, $group_info){
		$group_name = 'certificate';
		if (isset($group_info[0][1]) && $group_info[0][1]!=''){
			$group_name = $group_info[0][1].' Group';
		}
		$subject = "Certificate Ready notification";
		$group_id	= $_SESSION['group_sesssion_id'];
		$admin_email= $_SESSION['admin_email'];
		$client_fname_sessionid = $_SESSION['client_fname_sessionid'];
		$client_lname_sessionid = $_SESSION['client_lname_sessionid'];
		$client_id_sessionid	= $_SESSION['client_id_sessionid'];
		$client_fid	= $_SESSION['client_fid'];
		$mailbody = '
				<HTML>
				<HEAD>
				<TITLE>Quality Care Options</TITLE>
				<link rel="stylesheet" type="text/css" href="http://www.qcostaffing.com/images/style.css">
				</head>
				<body>

				<table cellspacing="0" cellpadding="5" border="0" class="border" width="97%">
					
				';
		for($i=0; $i<count($all_report_email); $i++){
			$msg = $mailbody = '';
			$firstname	= $all_report_email[$i][1];
			$lastname	= $all_report_email[$i][2];
			$email		= $all_report_email[$i][3];
			
			/*
			$msg .= "Hello ".$firstname." ".$lastname." \n";
			$msg .= $client_fname_sessionid." ".$client_lname_sessionid." has been completed this certificate ".URL."main.php?do=cforms&action=home&groupid=".$group_id."&mode=print&display=tutorial&direct_uid=".$client_id_sessionid."&fid=".$client_fid;
			mail($email, $subject, $msg, "From:$admin_email");
			*/
			
			
			$mailbody .= '<tr><td height="35"><B>Hello '.$firstname.' '.$lastname.'</B></td></tr>';
			$mailbody .= '<tr><td>'.$client_fname_sessionid.' '.$client_lname_sessionid.' has been completed the  '.$group_name.'. Please click here to -  <A HREF="'.URL.'main.php?do=cforms&action=home&groupid='.$group_id.'&mode=print&display=tutorial&direct_uid='.$client_id_sessionid.'&fid='.$client_fid.'">Print Certificate</A> </td></tr>';
			$mailbody .= '</table></body></html>';
			
			$headers  = "MIME-Version: 1.0\r\n";
			$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
			$headers .= "From:$admin_email";
			
			mail($email, $subject, $mailbody, $headers);
		}
	}
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>

