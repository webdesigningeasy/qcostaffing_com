<?
$result = $request->getAttribute("form",$form);
?>
<HTML>
<HEAD>
<TITLE> Site Content Home </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/style.css" type="text/css">
<SCRIPT LANGUAGE="JavaScript">
<!--
function setaction(id,searchkey,pagekey){
	var status = window.confirm('Are you sure you want to deleted !');
	
	if (status){
		window.location='main.php?do=nurse&action=delete&id='+id+'&search='+searchkey+'&page='+pagekey;
	}
}
//-->
</SCRIPT>
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
		<?include_once "inc/admintop.inc.php"; ?>
		<?include_once "inc/adminnav.inc.php";?>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 height=300>
				<TR>
					<TD valign=top align=center>
					
					<!------------MIDDLE TABEL START HERE---------------->
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<TD><font size="4">Nurse Home...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<tr>
						     <td><font color="red"> <?if(isset($_REQUEST["message"]) && $_REQUEST["message"]!="")  print $_REQUEST["message"];?></font></td>
						 </tr>
					</TABLE>
					<SCRIPT LANGUAGE="JavaScript">
					<!--
						function search_info(){
							if (document.form.search.value==''){
								alert('Enter search field');
								document.form.search.focus();
								return false
							}
						}
					//-->
					</SCRIPT>
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<?
								$sorting = '';
								$search= '';
								if (isset($_REQUEST['search']))
									$search = $_REQUEST['search'];

								if (isset($_REQUEST['F']) && $_REQUEST['O']!=''){
									$F = $_REQUEST['F'];
									$O = $_REQUEST['O'];
									$sorting = "&F=".$F."&O=".$O; 
								}

							?>
							<form action ="main.php?do=nurse&action=home" method="post" name="form" onsubmit="return search_info()">
							<TD width="75"><B>Seach Nurse:</B></TD>
							<TD width="75"><INPUT TYPE="TEXT" class="style" NAME="search" value="<?=$search?>"></TD>
							<TD><INPUT TYPE="submit" value="Search"  class="button"></TD></form>
							<TD align=right ><B>Pages:</B>
							<?
								$link = 0;
								$current = 0;
								$total = count($result);
								$perpage = 20;
								$getpage = ceil($total/$perpage);
								if (isset($_REQUEST['page']) && $_REQUEST['page']!=''){
									$current = $_REQUEST['page'];
								}
								for ($i=0; $i<=$getpage; $i++){
									if($i!=0){
										$link = $perpage*$i-$perpage;
										if ($current==$link){
											echo ' [<FONT COLOR="red"><B>'.$i.'</B></FONT>] ';
										}else{
											echo ' [<A HREF="main.php?do=nurse&action=home&page='.$link.'&search='.$search.$sorting.'" >'.$i.'</A>] ';
										}
									}
								}
								
							?>
							<A HREF="main.php?do=nurse&action=home&page=<?=$link?>&search=<?=$search.$sorting?>"> &nbsp; Last >></A>
							</TD>
						</TR>
					</TABLE>
					 <?
					 $keyword = '';
					 if ($search)
						$keyword = "&search=".$search;

					 $O = 'DESC'.$keyword;
					 if (isset($_REQUEST['O']) && $_REQUEST['O']=='DESC')
						$O = 'ASC'.$keyword.'&page='.$current;
					else if (isset($_REQUEST['O']) && $_REQUEST['O']=='ASC')
						$O = 'DESC'.$keyword.'&page='.$current;;

					 ?>
					<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
					  <tr>
					  <td height=22 width="5"><b>S.No</b></td>
					  <td height=22 nowrap><A HREF="main.php?do=nurse&action=home&F=fname&O=<?=$O?>" title="<?=$O?>"><U><B>First Name</B></U></A></td>
					  <td height=22 nowrap><A HREF="main.php?do=nurse&action=home&F=lname&O=<?=$O?>"  title="<?=$O?>"><U><b>Last Name</b></U></A></td>
					  <td nowrap><A HREF="main.php?do=nurse&action=home&F=last_login&O=<?=$O?>"  title="<?=$O?>"><U><b>Last Login</b></U></A></td>
					  <td width="80" nowrap><A HREF="main.php?do=nurse&action=home&F=email&O=<?=$O?>"  title="<?=$O?>"><U><b>Email</b></U></A></td>
					  
					  <!-- <td width="100"><b>Education</b></td> -->
					  <!-- <td width="100"><b>Work Number</b></td> -->
					  <td  colspan=2 align="center"><b>Action<b></td>
					  </tr>
					
					<?	
						$page = 0;
						if (isset($_REQUEST['page']) && $_REQUEST['page']!=''){
							$page = $_REQUEST['page'];
							
						}
						$counter = $perpage+$page;
						if ($counter > count($result)){
							$counter = count($result);
						}
						
						for($i=$page; $i<$counter; $i++){
							$id = $result[$i]->getid();
							$j = $i+1;
							
							$last_login = '<FONT COLOR="red">Never login</FONT>';
							if ($result[$i]->getlast_login()){
								$last_login = $result[$i]->getlast_login();
								$last_exp = explode("/", $last_login);
								$CMM= date("m");
								$CDD= date("d");
								$CYY= date("Y");

								$MM = $CMM - $last_exp[0];
								$DD = $CDD - $last_exp[1];
								$YY = $CYY - $last_exp[2];
								$last = date ("m/d/Y", mktime (0,0,0,$MM,$DD,$YY));
							}
				 ?>
				<tr>
					  <td><B><?=$j?></B></td>
					  <td><?=$result[$i]->getfname()?></B></td>
					  <td><?=$result[$i]->getlname();?></B></td>
					  <td><?=$last_login;?></B></td>
					  <td><A HREF="mailto:<?=$result[$i]->getemail()?>"><?=$result[$i]->getemail()?></A></td>
					  <!-- <td><?=$result[$i]->geteducation_type()?></td> -->
					  <!-- <td><?=$result[$i]->getwork_number()?></td> -->
					  <td  colspan=2 align="center" nowrap>
					  <input type="button" class="button" <?if ($result[$i]->getactive()=="N"){ $active = "Y";?>value="Activate"<?}else{ $active = "N";?>value="deactivate"<?}?> onclick="javascript:window.location='main.php?do=nurse&action=save&active=<?=$active?>&id=<?=$id?>&search=<?=$search?>&page=<?=$page?>';">
					  <input type="button" class="button" value="Application" onclick="javascript:window.location='main.php?do=nurse&action=detail&id=<?=$id?>';">
					<input type="button" class="button" value="Edit" onclick="javascript:window.location='main.php?do=nurse&action=view&id=<?=$id?>';">
					<input type="button" class="button" value="Exams" onclick="javascript:window.location='main.php?do=nurseexams&action=home&id=<?=$id?>';">
					<input type="button" class="button" value="Availability" onclick="javascript:window.location='main.php?do=nurseexams&action=home&id=<?=$id?>&display=schedule';">
						<input type="button" class="button" value="Delete" onclick="setaction('<?=$id?>','<?=$search?>','<?=$page?>');">						
				      </td>
				  </tr>
				<?		}
				  ?>


					</table>
                   
					
				</TD>

				</TR>

			</TABLE>
            <?include "inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td start here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>

<!-----------FRIST TABEL END HERE----------------->

</BODY>
</HTML>

