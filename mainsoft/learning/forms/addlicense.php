<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<TITLE> New Document </TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
</HEAD>

<BODY>
<table>
<tr class="light_blue">
	<td nowrap width="50%">Type of License or Certification: <font class="red">*</font></td>
	<td width="50%"><input type="text" name="license_certification" value="<?=$form->getlicense_certification()?>" class="style"></td>
</tr>
<tr class="row_white">
	<td nowrap>Number: <font class="red">*</font></td>
	<td><input type="text" name="number" value="<?=$form->getnumber()?>" class="style"></td>
</tr>
<tr class="light_blue">
	<td nowrap>Issuing organization or State: <font class="red">*</font></td>
	<td><input type="text" name="issuing_organization" value="<?=$form->getissuing_organization()?>" class="style"></td>
</tr>
<tr class="row_white">
	<td nowrap>Expiration Date: <font class="red">*</font></td>
	<td>
		<table width="100%" border="0" cellspacing="0" cellpadding="2">
			<tr> 
			  <td width="17%">
				  <SELECT NAME="expiration_dd" class="style">
					<OPTION value="">Day
					<?for ($i=1; $i<=31; $i++){?>
					<OPTION <?if ($form->getexpiration_dd()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
					<?}?>
				</SELECT>
				</td>
			  <td width="18%">
				<SELECT NAME="expiration_mm" class="style">
					<OPTION value="">Month
					<?for ($i=1; $i<count($month); $i++){?>
					<OPTION <?if ($form->getexpiration_mm()==$i){?> selected <?}?> value=<?=$i?>><?=$month[$i]?>
					<?}?>
				</SELECT>
				</td>
			  <td width="65%">
				  <SELECT NAME="expiration_yy" class="style">
					<OPTION value="">Year
					<?for ($i=2005; $i<=2099; $i++){?>
					<OPTION <?if ($form->getexpiration_yy()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
					<?}?>
				</SELECT></td>
			</tr>
		 </table>
	</td>
</tr>
</table>
</BODY>
</HTML>
