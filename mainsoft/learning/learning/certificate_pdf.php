<?
session_start();
include ('../pdf/class.ezpdf.php');

if (isset($_POST['logo']) && $_POST['logo']!='' && isset($_POST['export_title']) && isset($_POST['export_fieldname']) && isset($_POST['data'])){
	
	$logo = $_POST['logo'];
	$export_title	= stripslashes($_POST['export_title']);
	$group_name		= stripslashes($_POST['group_name']);
	$data = $_POST['data'];
	$export_fieldname = $_POST['export_fieldname'];
	$name = $_POST['name'];
	
	$data_array = unserialize(stripslashes("$data"));
	$name_array = unserialize(stripslashes("$name"));
	$export_fieldname = unserialize(stripslashes("$export_fieldname"));
	$facility_name = "QCO Staffing";
	$facility_name = $_SESSION['client_facility_name'];
//	text_convert_to_image($facility_name);
	create_image($logo);
	$pdf = new cezpdf('b5','portrait');
	$pdf->selectfont('../pdf/fonts/Helvetica.afm');
	$pdf->ezText($export_title, 12);
	
	for ($i=0; $i<count($name_array); $i++){
		$pdf = exporttopdf($data_array[$i], $export_fieldname, $export_title, $pdf, $name_array[$i], $logo, $facility_name, $group_name);
	}

	$pdfcode = '<html><body>';
	$pdfcode .= $pdf->output();
	$pdfcode .= '</body></html>';


	header('Content-type: application/pdf');
	header('Content-Disposition: attachment; filename="download.pdf"');
	echo $pdfcode;
}
function ros_logo(&$pdf,$x,$y,$height,$wl=0,$wr=0, $text){
  $pdf->saveState();
  $h=100;
  $factor = $height/$h;
  $pdf->selectFont('./fonts/Helvetica-Bold.afm');
  //$text = 'R&OS';
  $ts=100*$factor;
  $th = $pdf->getFontHeight($ts);
  $td = $pdf->getFontDecender($ts);
  $tw = $pdf->getTextWidth($ts,$text);
  $pdf->setColor(0.6,0,0);
  $z = 0.86;
  $pdf->filledRectangle($x-$wl,$y-$z*$h*$factor,$tw*1.2+$wr+$wl,$h*$factor*$z);
  $pdf->setColor(1,1,1);
  $pdf->addText($x,$y-$th-$td,$ts,$text);
  $pdf->restoreState();
  return $height;
}

function background(&$pdf){
  $pdf->saveState();
  $pdf->filledRectangle($pdf->y-100,80,150,200);
  $pdf->ezImage("../images/background_certificate.jpg", 0, 648, "none", "center", null);
  $pdf->restoreState();
  return $pdf;
}

function exporttopdf($data,$export_fieldname,$title, $pdf, $name, $logo, $facility_name, $group_name){
	
	$pdf->ezNewPage();
	
//	$logo = "../logo/".$logo;
	$logo = "../logo/pdf_logo.jpg";
	list($width, $height, $type, $attr) = getimagesize($logo);
	//background($pdf);
	$pdf->ezImage($logo, 0, $width, "none", "center", null);
	$pdf->ezText('<b>'.strtoupper($facility_name).'</b>'."\n",30, array('justification'=>'centre'));
	$pdf->ezImage("../images/new_certificate.jpg", 25, 290, "none", "center", null);
	$pdf->ezText('<FONT COLOR="red"><b>'.strtoupper($name).'</b></FONT>'."\n",30, array('justification'=>'centre'));
	$pdf->eztable($data,$export_fieldname,$title="",array('showlines'=> 1,
             'showheadings' =>1,
             'shaded'=> 1,
             'fontsize' =>10,
             'titlefontsize' =>6,
             'rowgap' =>1,
             'width'=>450,
             'setColor'=>0
               ));
	$pdf->addText(50,34,6,'Group Name: '.$group_name);
	$pdf->addText(400,34,6,'Date: '.date("m-d-Y"));
	$pdf->ezsetdy(-100);
	
	return $pdf;
 }

 function create_image($logo){
	
	$mark = "../logo/".$logo;
	$file = "../logo/facility_name.jpg";
	$newfile = "../logo/pdf_logo.jpg";

	list( $sourcewidth, $sourceheight ) = getimagesize($file); // Size of source photo for resizing
	list( $markwidth, $markheight ) = getimagesize($mark); // Size of source photo for resizing

	$width = $markwidth; //900; // Width of picture after resizing
	$height = $markheight ; //200; // Height of picture after resizing

	// Load pictures
	$source = imagecreatefromjpeg( $mark ); // Source photo
	if (stristr($mark, "gif"))
		$watermark = imagecreatefromgif( $mark ); // This is our watermark.
	else
		$watermark = imagecreatefromjpeg( $mark ); // This is our watermark.
	
	// Resizing
	$resized = imagecreatetruecolor( $width, $height ); // Create memory space for resized picture
	imagecopyresampled( $resized, $watermark, 0, 0, 0, 0, $width, $height, $width, $height ); // Resize the source picture with a proper algorithm to avoid jaggies. Use imagezopyresized if you are in a hurry.

	// Watermarking
	//imagecopymerge( $resized, $watermark, $sourcewidth - $markwidth, 10, 0, 0, $markwidth, $markheight, 100 ); // Note 65% transparency of the NON-TRANSPARENT parts of the picture. This will put the watermark at the bottom-left corner of the picture, 10px from the edge.

	// Saving
	imagejpeg( $resized, "$newfile" ) or die ( 'Could not save picture! Please check permissions.' ); // Save file on disk

	// Cleaning up
	imagedestroy( $watermark ); // Clear memory
	imagedestroy( $source ); // Clear memory
	imagedestroy( $resized ); // Clear memory 
 }

 function text_convert_to_image($text){
	 ####################### BEGIN USER EDITS #######################
	$imagewidth = 900;
	$imageheight = 200;
	$fontsize = "30";
	$fontangle = "0";
	$font = "arial.ttf";
	$text = $text; //"Talha ";
	$backgroundcolor = "FFFFFF";
	$textcolor = "161D79";
	######################## END USER EDITS ########################

	### Convert HTML backgound color to RGB
	if( eregi( "([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})", $backgroundcolor, $bgrgb ) )
	{$bgred = hexdec( $bgrgb[1] );  $bggreen = hexdec( $bgrgb[2] );  $bgblue = hexdec( $bgrgb[3] );}

	### Convert HTML text color to RGB
	if( eregi( "([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})", $textcolor, $textrgb ) )
	{$textred = hexdec( $textrgb[1] );  $textgreen = hexdec( $textrgb[2] );  $textblue = hexdec( $textrgb[3] );}

	### Create image
	$im = imagecreate( $imagewidth, $imageheight );

	### Declare image's background color
	$bgcolor = imagecolorallocate($im, $bgred,$bggreen,$bgblue);

	### Declare image's text color
	$fontcolor = imagecolorallocate($im, $textred,$textgreen,$textblue);

	### Get exact dimensions of text string
	$box = imageTTFBbox($fontsize,$fontangle,$font,$text);

	### Get width of text from dimensions
	$textwidth = abs($box[4] - $box[0]);

	### Get height of text from dimensions
	$textheight = abs($box[5] - $box[1]);

	### Get x-coordinate of centered text horizontally using length of the image and length of the text
	$xcord = 25;

	### Get y-coordinate of centered text vertically using height of the image and height of the text
	$ycord = ($imageheight/2)+($textheight/2);

	### Declare completed image with colors, font, text, and text location
	imagettftext ( $im, $fontsize, $fontangle, $xcord, $ycord, $fontcolor, $font, $text );

	### Display completed image as PNG
	imagejpeg($im, "../logo/facility_name.jpg");

	### Close the image
	imagedestroy($im);
 }
 ?>