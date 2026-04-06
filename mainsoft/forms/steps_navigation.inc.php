<TABLE cellspacing="0" cellpadding="3" border="0" width="100%" style="height:45px;">
	<TR>
		<?
		$action_url = "application";
		if($_SESSION['nurse_sessionid']){
			$action_url = "update_application";
		}
		$i=0;$j=0;
		foreach($tab_array as $k=>$v){

			$class = "gray";
			$linkActive = false;
			if (isset($_SESSION[$k])){
				$class = "green";
				$linkActive = true;
			}
			if ($step_curr == $k){
				$class = "yellow";
				$j = $i;
			}
			//$class = "green";
			?>
			<TD align="center" class="<?=$class?>">
			<?if ($linkActive){?>
			<a href="javascript:goSteps('main.php?do=<?=$action_url?>&action=<?=$k?>&step=<?=$k?>');void(0);">
			<?}?><?=$v?></a></TD>
			
		<?
			$i++;
		}
		?>												
	</TR>
</TABLE>
<?
$i=0;
foreach($tab_array as $key=>$val){
	if ($i<$j){
		if (!isset($_SESSION[$key])){
			echo '<SCRIPT LANGUAGE="JavaScript">window.location="main.php?do='.$action_url.'&action=personal_data";</SCRIPT>';
		}
	}	
	$i++;
}
?>