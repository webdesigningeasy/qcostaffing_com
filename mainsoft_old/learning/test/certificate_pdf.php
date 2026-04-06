<?
if (isset($_POST['logo']) && $_POST['logo']!='' && isset($_POST['export_title']) && isset($_POST['export_fieldname']) && isset($_POST['data'])){
	
	$logo = $_POST['logo'];
	$export_title = stripslashes($_POST['export_title']);
	$data = $_POST['data'];
	$export_fieldname = $_POST['export_fieldname'];
	$name = $_POST['name'];
	
	$data = unserialize(stripslashes("$data"));
	$export_fieldname = unserialize(stripslashes("$export_fieldname"));

  exporttopdf($data,$export_fieldname,$export_title, $logo, $name);
}

function exporttopdf($data,$export_fieldname,$title, $logo, $name){
	include ('../pdf/class.ezpdf.php');
	
	create_image($logo);

	$pdf = new cezpdf('b5','portrait');
	$pdf->selectfont('../pdf/fonts/Helvetica.afm');
	$pdf->ezText($title, 12);
	$pdf->ezNewPage();

	$pdf->ezImage("../logo/pdf_logo.jpg", 0, 450, "none", null, null);	
	$pdf->ezImage("../images/congratulation.jpg", 15, 430, "none", "left", null);
	$pdf->ezImage("../images/up_name.jpg", 5, 300, "none", "center", null);
	$pdf->ezText('<FONT COLOR="red"><b>'.$name.'</b></FONT>', 12, array('justification'=>'centre'));
	$pdf->ezImage("../images/down_name.jpg", 25, 300, "none", "center", null);
	$pdf->eztable($data,$export_fieldname,$title="",array('showlines'=> 1,
             'showheadings' =>1,
             'shaded'=> 1,
             'fontsize' =>10,
             'titlefontsize' =>6,
             'rowgap' =>1,
             'width'=>450,
             'setColor'=>0
               ));
	$pdf->addText(400,34,6,'Date: '.date("m-d-Y"));
	$pdf->ezsetdy(-100);

	$pdfcode = '<html><body>';
	$pdfcode .= $pdf->output();
	$pdfcode .= '</body></html>';


	header('Content-type: application/pdf');
	header('Content-Disposition: attachment; filename="download.pdf"');
	echo $pdfcode;
	
 }

 function create_image($logo){
	
	$mark = "../logo/".$logo;
	$file = "../images/company_logo.jpg";
	$newfile = "../logo/pdf_logo.jpg";

	list( $sourcewidth, $sourceheight ) = getimagesize($file); // Size of source photo for resizing
	list( $markwidth, $markheight ) = getimagesize($mark); // Size of source photo for resizing

	$width = 900; // Width of picture after resizing
	$height = 200; // Height of picture after resizing

	// Load pictures
	$source = imagecreatefromjpeg( $file ); // Source photo
	if (stristr($mark, "gif"))
		$watermark = imagecreatefromgif( $mark ); // This is our watermark.
	else
		$watermark = imagecreatefromjpeg( $mark ); // This is our watermark.
	
	// Resizing
	$resized = imagecreatetruecolor( $width, $height ); // Create memory space for resized picture
	imagecopyresampled( $resized, $source, 0, 0, 0, 0, $width, $height, $sourcewidth, $sourceheight ); // Resize the source picture with a proper algorithm to avoid jaggies. Use imagezopyresized if you are in a hurry.

	// Watermarking
	imagecopymerge( $resized, $watermark, $sourcewidth - $markwidth, 10, 0, 0, $markwidth, $markheight, 100 ); // Note 65% transparency of the NON-TRANSPARENT parts of the picture. This will put the watermark at the bottom-left corner of the picture, 10px from the edge.

	// Saving
	imagejpeg( $resized, "$newfile" ) or die ( 'Could not save picture! Please check permissions.' ); // Save file on disk

	// Cleaning up
	imagedestroy( $watermark ); // Clear memory
	imagedestroy( $source ); // Clear memory
	imagedestroy( $resized ); // Clear memory 
 }
 ?>