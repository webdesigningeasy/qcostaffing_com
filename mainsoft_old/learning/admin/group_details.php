<?
$tutorial			= $request->getAttribute("tutorial");
$tutorial			= $tutorial[0];
$result				= $request->getAttribute("result");
$id = '';
if (isset($_REQUEST['uid']) && $_REQUEST['uid']!=''){
	$id = $_REQUEST['uid'];
}
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
function set_array(id){
	document.getElementById("fullarray").value = document.getElementById("div_"+id).innerHTML;
	document.show_result.submit();

}
//-->
</SCRIPT>
<form name="show_result" action="main.php?do=cuser&action=score" target="_blank" method="post">
	<input type="hidden" name="fullarray" id="fullarray">
</form>

<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 WIDTH="100%">
	<TR>
		<TD><font size="4">Group Name: <?=$tutorial[1]?></font></TD>
		<TD align=right><input type="button" value="Back" onclick="header('main.php?do=cuser&action=detail&id=<?=$id?>')"></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
</TABLE>


<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="97%">
	<tr>
		<td class="subtitle" >Tutorial</td>
		<td class="subtitle" align=center>Score</td>
		<td class="subtitle" align=center>Date</td>
		<td class="subtitle" align=center>Next Due Date</td>
		<td class="subtitle" align=center>Hit</td>
		<td class="subtitle" nowrap align=center>Hours</td>
		<td class="subtitle" align=center>S1</td>
		<td class="subtitle" align=center>D1</td>
		<td class="subtitle" align=center>S2</td>
		<td class="subtitle" align=center>D2</td>
		<td class="subtitle" align=center>S3</td>
		<td class="subtitle" align=center>D3</td>
		<td class="subtitle" align=center>Y<sub>1</sub>S<sub>1</sub></td>
		<td class="subtitle" align=center>Y<sub>1</sub>D<sub>1</sub></td>
		<td class="subtitle" align=center>Y<sub>2</sub>S<sub>2</sub></td>
		<td class="subtitle" align=center>Y<sub>2</sub>D<sub>2</sub></td>
	</tr>
	<? 
	$set_date			= '';
	$set_due_date		= '';
	$print_permission	= 1;	
	$set_result			= 0;

	$exp_tutorial		= explode("|", $tutorial['title']);
	$exp_tutorial_id	= explode("|", $tutorial['id']);
	$exp_hours			= explode("|", $tutorial['hours']);

	for ($j=0; $j<count($exp_tutorial_id)-1; $j++){
		$tutorial		= $exp_tutorial[$j];
		$tutorial_id	= $exp_tutorial_id[$j];
		$hours			= $exp_hours[$j];
	?>
	<tr class="forms">
		<td height="25" ><?=$tutorial?></td></td>
		<td align=center>
		<?
			$hit = 0;$full_array = '';
			$s1 = $d1 = $s2 = $d2 = $s3 = $d3 = $y1s1 = $y1d1 = $y2s2 = $y2d2 = '-';
			for ($i=0; $i<count($result['tutorialid']); $i++){
				if ($result['tutorialid'][$i]==$tutorial_id){
					$set_result		= $result['mark'][$i];
					if ($set_result!='') $set_result = $set_result.'%';
					$set_date		= $result['date'][$i];
					$set_due_date	= $result['due_date'][$i];
					$hit			= $result['hit'][$i];
					$s1				= $result['s1'][$i];
					if ($s1!='') $s1 = $s1.'%';
					$d1				= $result['d1'][$i];
					$s2				= $result['s2'][$i];
					if ($s2!='') $s2 = $s2.'%';
					$d2				= $result['d2'][$i];
					$s3				= $result['s3'][$i];
					if ($s3!='') $s3 = $s3.'%';
					$d3				= $result['d3'][$i];
					$y1s1			= $result['y1s1'][$i];
					if ($y1s1!='') $y1s1 = $y1s1.'%';
					$y1d1			= $result['y1d1'][$i];
					$y2s2			= $result['y2s2'][$i];
					if ($y2s2!='') $y2s2 = $y2s2.'%';
					$y2d2			= $result['y2d2'][$i];
					$full_array		= $result['array'][$i];
				}
			}
			if ($set_result){echo '<A HREF="#a" onclick="set_array('.$j.');">'.$set_result.'</A>'; $set_result="";} else{ echo "-";$print_permission=0;}

			if ($full_array) echo'<div id="div_'.$j.'" style="display:none;">'.$full_array.'</div>';
				$full_array = '';
		?>
		</td>
		<td align=center>
		<?if ($set_date){echo $set_date; $set_date="";} else{ echo "-";$print_permission=0;}?>
		</td>
		<td align=center>
		<?if ($set_due_date){echo $set_due_date; $set_due_date="";} else{ echo "-";$print_permission=0;}?>
		</td>
		<td><?=$hit?></td>
		<td><?=$hours?></td>
		<td><?=$s1?></td>
		<td><?=$d1?></td>
		<td><?=$s2?></td>
		<td><?=$d2?></td>
		<td><?=$s3?></td>
		<td><?=$d3?></td>
		<td><?=$y1s1?></td>
		<td><?=$y1d1?></td>
		<td><?=$y2s2?></td>
		<td><?=$y2d2?></td>
	</tr>

	<?
	$i++;	
	}
	?>
	<input type="hidden" id="print_permission" value="<?=$print_permission?>">

	</table>