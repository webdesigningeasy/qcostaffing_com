<?
$subPath = "http://localhost/portal/upload/temp/";
//$subPath = "http://www.iristoolbar.enredados.com/llull/upload/temp/";
include "../../class/categoryClass.php";
if(isset($_REQUEST['upload']) || isset($_FILES['file'])){
	$fileName	= $_FILES['file']['name'];
	$fileSize	= $_FILES['file']['size'];
	 if (isset($_FILES['file']) && $fileName !="" && $fileSize!="0"){
		$uploaddir = "../../../upload/temp/";
		if ( !file_exists( $uploaddir ) ){
			mkdir( $uploaddir, 0777 ) ;
		}
		$uploadfile = $uploaddir.$_FILES['file']['name'];
			if(!file_exists($uploadfile) && $_FILES['file']['size']>0) {
				if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadfile)) {
					$fullPath = $subPath.$fileName;
					$error = 0;
					header("location:fck_image.php?ImageButton=''&txtUrl=$fullPath");
				}
			}else
			$msg="<div align=left><blockquote> &nbsp; <font color=red>File already exist.</font><br></blockquote></div> ";
	 }else
		 print "33333333333333";
		 if (isset($msg) && $msg=="") $msg="<div align=left> <blockquote> &nbsp; <font color=red>Your File Size is Large</font><br><br></blockquote></div>";
}

?>
<html>
	<head>
		<title>Image Properties</title>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<meta name="robots" content="noindex, nofollow">

		<script src="common/fck_dialog_common.js" type="text/javascript"></script>
		<script src="fck_image/fck_image.js" type="text/javascript"></script>

		<link href="common/fck_dialog_common.css" rel="stylesheet" type="text/css" />
		<SCRIPT LANGUAGE="JavaScript">
		<!--
		function submitUploding(){
			if (document.upload.file.value==""){
				alert("Please Browse Server");
				return false;
			}
			document.upload.submit();
		}
		//-->
		</SCRIPT>
	</head>
	<body scroll="no" style="OVERFLOW: hidden">
		<div id="divInfo">
			<table cellspacing="1" cellpadding="1" border="0" width="100%" height="100%">
				<tr>
					<td>
					<?
						if (isset($error) && $error == 0){
					?>
						<SCRIPT LANGUAGE="JavaScript"> 
						//document.getElementById('txtUrl').value = "ahmad";
						alert(UpdatePreview());
						UpdatePreview();
						</SCRIPT>
					<?
					}
					?>
					<span id="eUrl"></span>
						<table cellspacing="0" cellpadding="0" width="100%" border="0">
							<tr>
								<td width="20%">
									Upload Image
								</td>
								<td id="tdBrowse"width="100%" nowrap height="35">
								<form action="" name="upload" method="post" enctype="multipart/form-data">
								<?
								if (isset($msg) && $msg!="")
									print $msg;
								if (isset($_REQUEST['txtUrl']))
									$txtUrlVal = $_REQUEST['txtUrl'];
								?>
								
									<input type="file" size="36" value="Browse Server" NAME="file"><input type="button" value="Upload" name="upload" onclick="submitUploding();">
								
								</td>
								</form>
							</tr>
							<tr>
								<td colspan=2 >
								<?if(isset($txtUrlVal)) print "<FONT COLOR=red>Uploaded your file...</FONT>";?>
								</td>
							</tr>
							<tr>
								<td>
									<span fckLang="DlgImgURL">URL</span>
								</td>
								<td valign="top">
									<input id="txtUrl"<?if(isset($txtUrlVal)){ print "value=".$txtUrlVal;}?> style="WIDTH:60%" type="text" onblur="UpdatePreview();">
									<input type="button" value="Preview Image" onclick="UpdatePreview();">
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td>
						<span fckLang="DlgImgAlt">Short Description</span><br>
						<input id="txtAlt" style="WIDTH: 100%" type="text"><br>
					</td>
				</tr>
				<tr height="100%">
					<td valign="top">
						<table cellspacing="0" cellpadding="0" width="100%" border="0" height="100%">
							<tr>
								<td valign="top">
									<br>
									<table cellspacing="0" cellpadding="0" border="0">
										<tr>
											<td nowrap><span fckLang="DlgImgWidth">Width</span>&nbsp;</td>
											<td>
												<input type="text" size="3" id="txtWidth" onkeyup="OnSizeChanged('Width',this.value);"></td>
											<td nowrap rowspan="2">
												<div id="btnLockSizes" class="BtnLocked" onmouseover="this.className = (bLockRatio ? 'BtnLocked' : 'BtnUnlocked' ) + ' BtnOver';" onmouseout="this.className = (bLockRatio ? 'BtnLocked' : 'BtnUnlocked' );"
													title="Lock Sizes" onclick="SwitchLock(this);"></div>
												<div id="btnResetSize" class="BtnReset" onmouseover="this.className='BtnReset BtnOver';" onmouseout="this.className='BtnReset';"
													title="Reset Size" onclick="ResetSizes();"></div>
											</td>
										</tr>
										<tr>
											<td nowrap><span fckLang="DlgImgHeight">Height</span>&nbsp;</td>
											<td>
												<input type="text" size="3" id="txtHeight" onkeyup="OnSizeChanged('Height',this.value);"></td>
										</tr>
									</table>
									<br>
									<table cellspacing="0" cellpadding="0" border="0">
										<tr>
											<td nowrap><span fckLang="DlgImgBorder">Border</span>&nbsp;</td>
											<td>
												<input type="text" size="2" value="" id="txtBorder" onkeyup="UpdatePreview();"></td>
										</tr>
										<tr>
											<td nowrap><span fckLang="DlgImgHSpace">HSpace</span>&nbsp;</td>
											<td>
												<input type="text" size="2" id="txtHSpace" onkeyup="UpdatePreview();"></td>
										</tr>
										<tr>
											<td nowrap><span fckLang="DlgImgVSpace">VSpace</span>&nbsp;</td>
											<td>
												<input type="text" size="2" id="txtVSpace" onkeyup="UpdatePreview();"></td>
										</tr>
										<tr>
											<td nowrap><span fckLang="DlgImgAlign">Align</span>&nbsp;</td>
											<td><select id="cmbAlign" onchange="UpdatePreview();">
													<option value="" selected></option>
													<option fckLang="DlgImgAlignLeft" value="left">Left</option>
													<option fckLang="DlgImgAlignAbsBottom" value="absBottom">Abs Bottom</option>
													<option fckLang="DlgImgAlignAbsMiddle" value="absMiddle">Abs Middle</option>
													<option fckLang="DlgImgAlignBaseline" value="baseline">Baseline</option>
													<option fckLang="DlgImgAlignBottom" value="bottom">Bottom</option>
													<option fckLang="DlgImgAlignMiddle" value="middle">Middle</option>
													<option fckLang="DlgImgAlignRight" value="right">Right</option>
													<option fckLang="DlgImgAlignTextTop" value="textTop">Text Top</option>
													<option fckLang="DlgImgAlignTop" value="top">Top</option>
												</select>
											</td>
										</tr>
									</table>
								</td>
								<td>&nbsp;&nbsp;&nbsp;</td>
								<td width="100%" valign="top">
									<table cellpadding="0" cellspacing="0" width="100%" style="TABLE-LAYOUT: fixed">
										<tr>
											<td><span fckLang="DlgImgPreview">Preview</span></td>
										</tr>
										<tr>
											<td valign="top">
												<div class="ImagePreviewArea">
													<img id="imgPreview" style="DISPLAY: none">Magnus es, domine, et laudabilis 
													valde: magna virtus tua, et sapientiae tuae non est numerus. et laudare te vult 
													homo, aliqua portio creaturae tuae, et homo circumferens mortalitem suam, 
													circumferens testimonium peccati sui et testimonium, quia superbis resistis: et 
													tamen laudare te vult homo, aliqua portio creaturae tuae.tu excitas, ut laudare 
													te delectet, quia fecisti nos ad te et inquietum est cor nostrum, donec 
													requiescat in te. da mihi, domine, scire et intellegere, utrum sit prius 
													invocare te an laudare te, et scire te prius sit an invocare te. sed quis te 
													invocat nesciens te? aliud enim pro alio potest invocare nesciens. an potius 
													invocaris, ut sciaris? quomodo autem invocabunt, in quem non crediderunt? aut 
													quomodo credent sine praedicante? et laudabunt dominum qui requirunt eum. 
													quaerentes enim inveniunt eum et invenientes laudabunt eum. quaeram te, domine, 
													invocans te, et invocem te credens in te: praedicatus enim es nobis. invocat 
													te, domine, fides mea, quam dedisti mihi, quam inspirasti mihi per humanitatem 
													filii tui, per ministerium praedicatoris tui.
												</div>
											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</div>
		<div id="divAdvanced" style="DISPLAY: none">
			<table cellspacing="0" cellpadding="0" width="100%" align="center" border="0">
				<tr>
					<td valign="top" width="50%">Select Folder</td>
					<td valign="top" width="50%">
					<?
						$dir = "../../../upload/image";
						$viewFolder = new category;
						$result = $viewFolder->dirOpen($dir);
						print count($result);
					?>
						<select name="folder" class="style">
							<option>
						</select>
					</td>
				</tr>
			</table>
		</div>
	</body>
</html>
