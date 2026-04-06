<?
	if (isset($_POST['email']) && $_POST['email']=='excel' && isset($_POST['export_title']) && isset($_POST['export_fieldname']) && isset($_POST['data'])){
		
		include_once 'export.php';

		$export_title = stripslashes($_POST['export_title']);
		$data = $_POST['data'];
		$export_fieldname = $_POST['export_fieldname'];

		//echo '<PRE>';
		//var_dump($export_title, $data, $export_fieldname);
		exporttoexcell(unserialize(stripslashes("$data")), unserialize(stripslashes("$export_fieldname")),$export_title);
		/*echo '
			<SCRIPT LANGUAGE="JavaScript">
				alert("Your message has been send!");
				window.close();
			</SCRIPT>';*/
		exit;
	}

	if (isset($_POST['email']) && $_POST['email']=='pdf' && isset($_POST['export_title']) && isset($_POST['export_fieldname']) && isset($_POST['data'])){
		
		include_once 'export_pdf.php';

		$export_title = stripslashes(str_replace("<BR>","\n", $_POST['export_title']));
		$data = unserialize(stripslashes($_POST['data']));
		$export_fieldname = unserialize(stripslashes($_POST['export_fieldname']));

		//echo '<PRE>';
		//var_dump($export_title, $data, $export_fieldname);
		exporttopdf($data,$export_fieldname,$export_title);
		
	}
?>