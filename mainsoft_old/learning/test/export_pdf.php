<?
function exporttopdf($data,$fieldname,$title){
  
  include ('../pdf/class.ezpdf.php');
  
  $pdf = new cezpdf('b5','landscape');
  $pdf->selectfont('../pdf/fonts/Helvetica.afm');
  $now_date = date('m-d-y h:i');
  $export_title = "<b>COMPETENCIES DUE BY USERS PDF report  on  date $now_date</b> \n\n";  
  $title = str_replace("<B>","<b>", $export_title.$title);
  $title = str_replace("</B>","</b>", $title);
  $title_array = explode('<FONT COLOR', $title);
  $title = '';
  $pdf->ezText($title_array[0], 12);
  
  $pdf->ezText('<FONT COLOR="red"><b>RED Date - </b></FONT>', 12);
  
  $title_next = explode(">-", $title_array[1]);
  $pdf->ezText($title_next[1], 12);


  $pdf->ezNewPage();
  $no=count($data);
  $data[$no][0]="total records(".$no.")";
  $field=count($fieldname);
  for($i=1;$i<$field;$i++){
   $data[$no][$i]=" ";
  }
  $pdf->eztable($data,$fieldname,$title="",array('showlines'=> 1,
             'showheadings' =>1,
             'shaded'=> 1,
             'fontsize' =>10,
             'titlefontsize' =>6,
             'rowgap' =>1,
             'width'=>650,
             'setColor'=>0
               ));

	  $userid="111111";
	  
	  $filepath="report.pdf";
	  if(file_exists($filepath)){
	   unlink($filepath);
	  }
	  $pdf->ezsetdy(-100);

	  $pdfcode = '<html><body>';
	  $pdfcode .= $pdf->output();
	  $pdfcode .= '</body></html>';

	  $fp=fopen($filepath,'wb');
	  fwrite($fp,$pdfcode);
	  fclose($fp);
	
	$filepath = 'report.pdf';
	header('Content-type: application/pdf');
	header('Content-Disposition: attachment; filename="download.pdf"');
	header('Content-Length: ' . filesize($filepath));
	readfile($filepath);
	
  }
 
//  $date = array(array("imtiaz",24), array("tret",25));
//  $fieldname = array("Name", "age");
// echo exporttopdf($date,$fieldname,"title");
 ?>