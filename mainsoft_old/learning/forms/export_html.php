<?
function exporttoexcell($data,$fieldname,$title){
		$writing = "";
		header("content-type: application/vnd.ms-excel");
		header("Content-disposition: attachment; filename=report.xls");
		header("cache-control: must-revalidate");
		header('cache-control: no-store, no-cache, must-revalidate');
		header("expires: 0");
		header('last-modified: '.gmdate('d,d m y h:i:s').' gmt');
		##	$now_date = date('m-d-y h:i');
		$title = "\t\t".$title;		//." excel report  on  date $now_date";
		$writing .= "$title\n\n";
		$sep = "\t"; //tabbed character
		$number_of_col= count($fieldname);
		$no=count($data);
		if($no!=0){
			$data[$no][0]="total records ( ".$no." )";
			for($i=1;$i<$number_of_col;$i++){
				$data[$no][$i]="  ";
			}
		 }
		foreach($fieldname as $element){
			$writing .= $element."\t";
		}
		$writing .= "\n";
		if($no!=0){
		  foreach($data  as $row1){
			$schema_insert = "";
			for($j=0;$j<$number_of_col;$j++){
				if(!isset($row1[$j]))
					$schema_insert .= "n/a".$sep;
				elseif ($row1[$j] != "")
					$schema_insert .= "$row1[$j]".$sep;
				else
					$schema_insert .= "n/a".$sep;
			  }
			$schema_insert = str_replace($sep."$", "", $schema_insert);
			$schema_insert = preg_replace("/\r\n|\n\r|\n|\r/", " ", $schema_insert);
			$schema_insert .= "\t";
			$writing .= trim($schema_insert);
			$writing .= "\n";
		 }
		}
		else{
			echo "total records ( 0 )";
			}
	   // echo "\n\n\nn/a--------------->not available";
 }
?>