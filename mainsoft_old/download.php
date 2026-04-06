<?php
session_start();
if(isset($_SESSION['userid'], $_GET['download_file']) && $_SESSION['userid']!="" && $_GET['download_file']!=""){

	// place this code inside a php file and call it f.e. "download.php"
	$path = $_SERVER['DOCUMENT_ROOT']."/resume/"; // change the path to fit your websites document structure
	$fullPath = $path.urldecode(stripslashes($_GET['download_file']));
	 
	if ($fd = fopen ($fullPath, "r")) {
		$fsize = filesize($fullPath);
		$path_parts = pathinfo($fullPath);
		$ext = strtolower($path_parts["extension"]);
		if(!is_null($ext)) {
            switch($ext) {
                case 'txt':
                    $documenttype = 'text/plain';
                    break;
                case 'odt':
                    $documenttype = 'application/vnd.oasis.opendocument.text';
                    break;
                case 'doc':
                    $documenttype = 'application/msword';
                    break;
                case 'docx':
                    $documenttype = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
                    break;
                case 'jpg':
                    $documenttype = 'image/jpeg';
                    break;
                case 'png':
                    $documenttype = 'image/png';
                    break;
                case 'pdf':
                    $documenttype = 'application/pdf';
                    break;
                default:
                    break;
            }
        }
		header('Content-Type: ' . $documenttype);
		header("Content-Disposition: filename=\"".$path_parts["basename"]."\"");
		header("Content-length: $fsize");
		header("Pragma: public");
		header("Expires: 0");
		header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
		header("Cache-Control: private",false);
		while(!feof($fd)) {
			$buffer = fread($fd, 2048);
			echo $buffer;
		}
	}
	fclose ($fd);
	exit;
}
?>