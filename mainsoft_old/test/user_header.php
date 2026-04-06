<?
	if (isset($_POST['export_data']) && $_POST['export_data']=='excel' && isset($_POST['data'])){
		$data = stripslashes($_POST['data']);
		header("content-type: application/vnd.ms-excel");
		header("Content-disposition: attachment; filename=user_certificates.xls");
		header("cache-control: must-revalidate");
		header('cache-control: no-store, no-cache, must-revalidate');
		header("expires: 0");
		header('last-modified: '.gmdate('d,d m y h:i:s').' gmt');
		echo $data;
		exit;
	}

	if (isset($_POST['email']) && $_POST['email']=='pdf' && isset($_POST['export_data_title']) && isset($_POST['export_data_fieldname']) && isset($_POST['data'])){
		
		include_once 'export_data_pdf.php';

		$export_data_title = stripslashes(str_replace("<BR>","\n", $_POST['export_data_title']));
		$data = unserialize(stripslashes($_POST['data']));
		$export_data_fieldname = unserialize(stripslashes($_POST['export_data_fieldname']));

		//echo '<PRE>';
		//var_dump($export_data_title, $data, $export_data_fieldname);
		export_datatopdf($data,$export_data_fieldname,$export_data_title);
		
	}
?>