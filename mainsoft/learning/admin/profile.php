<?
  $profile_dto=$request->getAttribute("profile");  
  if(isset($profile_dto)){
	 $id=$profile_dto->get_id();
	 $user_name=$profile_dto->get_user_name();
	 $password=$profile_dto->get_password();
	 $company=$profile_dto->get_company();
	 $email=$profile_dto->get_email();
	 $phone=$profile_dto->get_phone();
	 $fax=$profile_dto->get_fax();

  }
  else{
	 $id="";
	 $user_name="";
	 $password="";
	 $company="";
	 $email="";
	 $phone="";
	 $fax="";
			
  }

?>
 <script language="javascript" type="text/javascript">
		
	function CheckForm() {
		var doc = document.form;
		
		if (doc.user_name.value==""){								
			alert("User Name is required");
			doc.user_name.focus();
			return false;
		}
		if (doc.password.value==""){								
			alert("Password is required");
			doc.password.focus();
			return false;
		}
		if (doc.confirm_password.value==""){								
			alert("Password is required");
			doc.confirm_password.focus();
			return false;
		}

		if (doc.confirm_password.value!=doc.password.value){								
			alert("Password and Confirm Password mismatch ");
			doc.confirm_password.focus();
			return false;
		}

		if (doc.company.value==""){								
			alert("Company is required");
			doc.company.focus();
			return false;
		}
		if (doc.email.value==""){								
			alert("Email is required");
			doc.email.focus();
			return false;
		} 
		
		return true;
	}
			


 function callcancel(){

  window.location="main.php?do=profile&action=home";
  
  
 }

</SCRIPT>

			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" height=300>
				<TR>
					<TD valign=top align=center>
					<!------------MIDDLE TABEL START HERE---------------->
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<TD><font size="4">Change Profile...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1>
						
												  
						
						</TD></TR>
						
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					
						
                    <?if(isset($msg) && $msg!="")  print $msg;?>
					<form action="main.php?do=profile&action=update" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					
					<input type="hidden" name="id" value="<?=$id?>">
					<table width="97%" border="0" cellspacing="1" cellpadding="2" class="border">
	               
					<tr>
	                  <td nowrap class="bgcolor"><b>User Name :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="user_name" value="<?=$user_name?>" style="width:350;">
					  </td>
	                </tr>
					<tr>
	                  <td nowrap class="bgcolor"><b>Password :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="password" name="password" value="<?=$password?>" style="width:350;">
					  </td>
	                </tr>

					<tr>
	                  <td nowrap class="bgcolor"><b>Confirm Password :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="password" name="confirm_password" value="<?=$password?>" style="width:350;">
					  </td>
	                </tr>

					<tr>
	                  <td nowrap class="bgcolor"><b>Company :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="company" value="<?=$company?>" style="width:350;">
					  </td>
	                </tr>

					<tr>
	                  <td nowrap class="bgcolor"><b>Email :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="email" value="<?=$email?>" style="width:350;">
					  </td>
	                </tr>

					<tr>
	                  <td nowrap class="bgcolor"><b>Phone :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="phone" value="<?=$phone?>" style="width:350;">
					  </td>
	                </tr>

					<tr>
	                  <td nowrap class="bgcolor"><b>Fax :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="fax" value="<?=$fax?>" style="width:350;">
					  </td>
	                </tr>
					
					<TR>
							<TD></TD>
							<TD><INPUT TYPE="submit" name="submit" value="Submit" class="button">
								<INPUT TYPE="button" name="cancel" onclick="callcancel();" value="Cancel" class="button">
								
							</TD>
						</TR>
	                </table>
	                
					</form>
				</TD>

				</TR>

			</TABLE>
           