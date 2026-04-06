<?
	$msg=$request->getAttribute("message");
	$result = $request->getAttribute("result");	
?>


<SCRIPT LANGUAGE="JavaScript">
<!--
function delete_action(path){
	var status = window.confirm("Are you sure? \n you want to delete");
	if (status){
		window.location=path;
	}
}
//-->
</SCRIPT>

			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" height=300>
				<TR>
					<TD valign=top align=center>
					<!------------MIDDLE TABEL START HERE---------------->
					
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<TD><font size="4">Client Tutorial...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
						
						<tr>
							<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
							<td class=red height=22 align=right><INPUT TYPE="button" class="button" value="Add New Tutorial" onclick="header('main.php?do=ctutorial&action=insert')"></td>
						 </tr>
					</TABLE>
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<?
								$sorting = '';
								$category= '';
								if (isset($_REQUEST['category']))
									$category = '&category='.$_REQUEST['category'];

								if (isset($_REQUEST['F']) && $_REQUEST['O']!=''){
									$F = $_REQUEST['F'];
									$O = $_REQUEST['O'];
									$sorting = "&F=".$F."&O=".$O; 
								}

							?>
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
											echo ' [<A HREF="main.php?do=ctutorial&action=home&page='.$link.$category.'" >'.$i.'</A>] ';
										}
									}
								}
								
							?>
							<A HREF="main.php?do=ctutorial&action=home&page=<?=$link.$category?>"> &nbsp; Last >></A>
							</TD>
						</TR>
						</TABLE>
						<?
							$keyword = '';							
							$keyword = $category;

							$O = 'DESC'.$keyword;
							if (isset($_REQUEST['O']) && $_REQUEST['O']=='DESC')
							$O = 'ASC'.$keyword.'&page='.$current;
							else if (isset($_REQUEST['O']) && $_REQUEST['O']=='ASC')
							$O = 'DESC'.$keyword.'&page='.$current;;
							
							$page = 0;
							if (isset($_REQUEST['page']) && $_REQUEST['page']!=''){
								$page = $_REQUEST['page'];
								
							}
							?>
					<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
						 
						  <tr>
						      <td height=22 width="50%"><B><A HREF="main.php?do=ctutorial&action=home&F=title&O=<?=$O?>&page=<?=$page?>"  title="<?=$O?>">Title</A></B></td>
							  <td height=22 width="35%"><B><A HREF="main.php?do=ctutorial&action=home&F=category_name&O=<?=$O?>&page=<?=$page?>"  title="<?=$O?>">Category Name</A></B></td>
							  <td height=22 width="15%" align=center><B>Hours</B></td>
						      <td align=center><B>Action</B></td>
						  </tr>

						  <?
						  if($result){							
							$counter = $perpage+$page;
							if ($counter > count($result)){
								$counter = count($result);
							}
							   for($i=$page; $i<$counter; $i++){?>
						  <tr>
						      <td height=22 valign=top><?=$result[$i]->gettitle()?></td>
						      <td height=22 valign=top><?=$result[$i]->getcategory_name()?></td>
						      <td height=22 valign=top align=center><?=$result[$i]->gethours()?></td>
						      
						      <td align=center valign=top NOWRAP><B><input type="button" class="button" <?if ($result[$i]->getactive()=="N"){ $active = "Y";?>value="Activate"<?}else{ $active = "N";?>value="deactivate"<?}?> onclick="header('main.php?do=ctutorial&action=home&active=<?=$active?>&id=<?=$result[$i]->getid().$category?>')"> &nbsp; <input type="button" class="button" value="Edit" onclick="header('main.php?do=ctutorial&action=update&id=<?=$result[$i]->getid()?>')"> &nbsp; <input type="button" class="button" value="Delete" onclick="delete_action('main.php?do=ctutorial&action=delete&id=<?=$result[$i]->getid().$category?>')"> &nbsp; <input type="button" class="button" value="Client Question" onclick="header('main.php?do=ctutorial&action=quizhome&id=<?=$result[$i]->getid()?>')"></B></td>
						  </tr>
						  <?	}
						  }?>
						</TABLE>
				</TD>

				</TR>

			</TABLE>
            