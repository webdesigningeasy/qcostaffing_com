<?
	$result = $request->getAttribute("result");
	$category = $request->getAttribute("category");
	if($result){
		$id = $result->getid();
        $title = $result->gettitle();
        $hours = $result->gethours();
		$description = $result->getdescription1();
		$category_id = $result->getcategory();
    }
	else{
		$hours = '';
		$id = "";
        $title = "";
        $category_id = "";
		$description = "Give Your Site Content  Detail here";
	}
?>

			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=100% height=300>
				<TR>
					<TD valign=top align=center>
					<!------------MIDDLE TABEL START HERE---------------->
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<TD><font size="4">Add Tutorial...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					 <script language="javascript" type="text/javascript">
						<!--
						function CheckForm() {
							var doc = document.form;
							if (doc.category.value==""){
								alert("Select Category");
								doc.category.focus();
								return false;
							}

							if (doc.title.value==""){
								alert("Enter Title");
								doc.title.focus();
								return false;
							}
							cat_name = doc.category.options[doc.category.selectedIndex].text;
							doc.category_name.value = cat_name;							
						}
						//-->
						</script>
						
                    <?if ($id){?>
					<form action="main.php?do=ctutorial&action=update" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					
					<?}else{?>
					<form action="main.php?do=ctutorial&action=insert" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					<input type="hidden" name="id" value="<?=md5(uniqid(rand(), true));?>">
					
					<?}?>
					<input type="hidden" name="category_name">
					<table width="97%" border="0" cellspacing="1" cellpadding="2" class=border>
					<tr>
	                  <td class="bgcolor"><b>Select Category :</b><font color=red>*</font></td>
	                  <td width="85%">
						<select name="category">
						<option value=""> Select Category
						<?for($i=0; $i<count($category); $i++){?>
							<option value="<?=$category[$i]->getid()?>" <?if ($category_id==$category[$i]->getid()) echo 'selected';?>><?=$category[$i]->getcategory()?>
						<?}?>
						</select>
					  </td>
	                </tr>
	                <tr>
	                  <td class="bgcolor"><b>Title :</b><font color=red>*</font></td>
	                  <td width="85%"><input class="style" type="text" name="title" style="width:350;" value="<?=$title?>"></td>
	                </tr>
					<tr>
	                  <td class="bgcolor"><b>Hours :</b><font color=red>*</font></td>
	                  <td width="85%"><input class="style" type="text" name="hours" value="<?=$hours?>"></td>
	                </tr>
					<tr>
	                  <td class="bgcolor" height=22 valign=top><b>Description :</b><font color=red>*</font></td>
					  
	                </tr>
					<tr>
	                  <td colspan=4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<!-- <textarea  name="description" cols="42" rows="15"><?//=$description?></textarea> -->

						<?
								include ("admin/fckeditor.php");

								$sBasePath = 'admin/';

								$oFCKeditor = new FCKeditor("description1") ;
								$oFCKeditor->BasePath = $sBasePath ;

								$oFCKeditor->Value = $description;
								$oFCKeditor->Create() ;
							?>
					  </td>
	                </tr>
					<TR>
							<TD align=center></TD>
							<TD>
							<?if ($id){?>
								<INPUT TYPE="hidden" name="mode" value="update">
								<INPUT TYPE="hidden" name="id" value="<?=$id?>">
								<INPUT TYPE="submit" name="submit" value="Update" class="button">
							<?}else{?>
								<INPUT TYPE="submit" name="submit" value="Submit" class="button">
							<?}?>
							<INPUT TYPE="button" name="cancel" value="Cancel" onclick="javascript:window.location='main.php?do=staff&action=cancel'" class="button" class="button"></TD>
						</TR>
					
	                </table>
	                
					</form>
				</TD>

				</TR>

			</TABLE>
            