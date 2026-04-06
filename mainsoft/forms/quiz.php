<?
	$tutorial = $request->getAttribute("tutorial");
	$quiz = $request->getAttribute("quiz");	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/meta_header.inc.php';?>
<link rel="stylesheet" type="text/css" href="images/style.css">
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<!-- <TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				//include_once 'inc/left.inc.php';
			?>
		</TD> -->
		<!--------------Nav TD End Here--------------------->
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
		<TD valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="95%"align=center >
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"><?=$tutorial->gettitle();?></td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td>
						<form name="form" action="main.php?do=clientforms&action=save" method="post">
						<input type="hidden" name="resultid" value="<?=md5(uniqid(rand(), true));?>">
						<input type="hidden" name="id" value="<?=$tutorial->getid();?>">
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<?
								$j=1;
								$i=0;
								for ($i=0; $i<count($quiz); $i++){?>
								<tr>
									<td valign="top"><B><?=$j?>. <?=$quiz[$i]->getq();?></B>
									<blockquote>
										<input type="radio" name="selectquestion<?=$i?>" value="<?=$quiz[$i]->getq1();?>"><?=$quiz[$i]->getq1();?><BR>
										<input type="radio" name="selectquestion<?=$i?>" value="<?=$quiz[$i]->getq2();?>"><?=$quiz[$i]->getq2();?><BR>
										<input type="radio" name="selectquestion<?=$i?>" value="<?=$quiz[$i]->getq3();?>"><?=$quiz[$i]->getq3();?><BR>
										<input type="radio" name="selectquestion<?=$i?>" value="<?=$quiz[$i]->getq4();?>"><?=$quiz[$i]->getq4();?><BR>
									</blockquote>
									<input type="hidden" value="<?=$quiz[$i]->getqid();?>" name="qid<?=$i?>">
									</td> 
								</tr>
								<?
								$j++;	
								}?>
								<tr>
									<td align="center" height="25"><input type="hidden" name="size" value="<?=$i?>"><input type="submit" value="Submit" class="button"></td> 
								</tr>
							</table>
							</form>
			           </td>
		            </tr>
					
	           </table>
			   <BR><BR>
		</TD>
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

