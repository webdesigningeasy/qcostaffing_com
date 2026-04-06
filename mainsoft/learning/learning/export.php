<?
function exporttoexcell($data,$fieldname,$title){
		$writing = "";
		header("content-type: application/vnd.ms-excel");
		header("Content-disposition: attachment; filename=report.xls");
		header("cache-control: must-revalidate");
		header('cache-control: no-store, no-cache, must-revalidate');
		header("expires: 0");
		header('last-modified: '.gmdate('d,d m y h:i:s').' gmt');
		$now_date = date('m-d-y h:i');
		$export_title = "<B>COMPETENCIES DUE BY USERS excel report  on  date $now_date</B> <BR><BR>";
		##	$now_date = date('m-d-y h:i');
		$title = $export_title.$title;		//." excel report  on  date $now_date";
		$number_of_col= count($fieldname);
		$writing .= "<html><style type='text/css'>.subtitle{ color:#FFFFFF; font-weight:bold; background:#206E98; height:22; padding:0 0 0 5; }</style><BR><BR><table border=1><tr><td colspan=$number_of_col>$title</td></tr><TR>";
		
		$sep = ""; //tabbed character
		
		$no=count($data);
		if($no!=0){
			$data[$no][0]="<FONT SIZE=2 COLOR=red><B>Total Records</B></FONT> ( ".$no." )";
			for($i=1;$i<$number_of_col;$i++){
				$data[$no][$i]="  ";
			}
		 }
		foreach($fieldname as $element){
			$writing .= "<TD class='subtitle'>".$element."</TD>";
		}
		$writing .= "</TR>";
		if($no!=0){
		  foreach($data  as $row1){
			$schema_insert = "<TR>";
			for($j=0;$j<$number_of_col;$j++){
				if(!isset($row1[$j]))
					$schema_insert .= "<TD>n/a</TD>".$sep;
				elseif ($row1[$j] != "")
					$schema_insert .= "<TD>"."$row1[$j]"."</TD>";
				else
					$schema_insert .= "<TD>n/a</TD>".$sep;
			  }
			$schema_insert = str_replace($sep."$", "", $schema_insert);
			$schema_insert = preg_replace("/\r<BR>|<BR>\r|<BR>|\r/", " ", $schema_insert);
			$schema_insert .= "</TR>";
			$writing .= trim($schema_insert);
			$writing .= "";
		 }
		 echo $writing."</table></html>";
		}
		else{
			echo "total records ( 0 )";
			}
	   // echo "\n\n\nn/a--------------->not available";
 }
?>