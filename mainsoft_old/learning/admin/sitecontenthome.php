
<?
$msg=$request->getAttribute("message");
$sitecontent_info=$request->getAttribute("sitecontent_info");

?>
<SCRIPT LANGUAGE="JavaScript">
  function calledit(id){
	if(id!=""){		
	 window.location="main.php?do=sitecontent&action=view&id=" + id;
	}
 }
  function calldelete(id){
	if(id!=""){		 
	 window.location="main.php?do=sitecontent&action=delete&id=" + id;
	}
 }

 

</SCRIPT>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" height=300>
				<TR>
					<TD valign=top align=center>
					
					<!------------MIDDLE TABEL START HERE---------------->
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<TD><font size="4">Site Content Home...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<tr>
						     <td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
							<td class=red height=22 colspan=4 align=right><INPUT TYPE="button" class="button" value="New Site Content" onclick="javascript:window.location='main.php?do=sitecontent&action=insert'"></td>
						 </tr>
					</TABLE>
					 
					<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
					  <tr>
					  <td height=22 ><b>Name</b></td>
					  <td width="80"><b>Title</b></td>
					  <td width="100"><b>Description</b></td>
					  <td  colspan=2 align="center"><b>Action<b></td>
					  </tr>
					
					<? if($sitecontent_info){
						foreach($sitecontent_info as $sitecontent_dto ){ 						
							$id=$sitecontent_dto->get_id();												
							$name_id=$sitecontent_dto->get_name_id();
							$title=$sitecontent_dto->get_title();
							$description=$sitecontent_dto->get_description();
							
				 ?>
				<tr>
					  <td><?=substr($name_id,0,15);?></td>
					  <td><?=substr($title,0,20);?></td>
					  <td><?=substr($description,0,40);?>.....</td>
					  <td  colspan=2 align="center">
						<input type="button" class="button" value="Edit" onclick="javascript:calledit('<?=$id?>');">
						<input type="button" class="button" value="Delete" onclick="javascript:calldelete('<?=$id?>');">						
				      </td>
				  </tr>
				<?		}}  ?>


					</table>
                   
					
				</TD>

				</TR>

			</TABLE>
            

</BODY>
</HTML>

