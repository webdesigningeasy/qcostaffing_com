<?
session_start();
define("aplicationPath","http://www.qcostaffing.com/");
//define("aplicationPath","http://localhost/qco/");
$folder = "temp/";
$subPath = aplicationPath.$folder;
include_once "dirlist.php";

if(isset($_REQUEST['files']) && $_REQUEST['files'] !=""){
	$fullPath = $_REQUEST['files'];
	header("location:fck_image.php?ImageButton=''&txtUrl=$fullPath");
}

if(isset($_REQUEST['upload']) || isset($_FILES['file'])){

	$fileName	= $_FILES['file']['name'];

	$fileSize	= $_FILES['file']['size'];

	 if (isset($_FILES['file']) && $fileName !="" && $fileSize!="0"){

		$uploaddir = "../../../".$folder;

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

		<div id="divInfo" <?
		if(isset($_REQUEST['folder']))
			print 'style="DISPLAY: none"';
		?>>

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

		<div id="divAdvanced" 
		<?	if(isset($_REQUEST['folder']))
				print 'style="DISPLAY: show"';
			else
				print 'style="DISPLAY: none"';
		?>
		>
		<SCRIPT LANGUAGE="JavaScript">
		<!--
		function selectFolder(){
			document.folder.submit();
		}
		function checkImage(){
			if (document.image.files.value==""){
				alert("Please Select Image");
				return false;
			}
		}
		//-->
		</SCRIPT>
			<table cellspacing="0" cellpadding="0" width="100%" align="center" border="0">
				<tr><td height=25 colspan=2><b>
				<?	if(isset($_REQUEST['folder'])){
							$folderName = $_REQUEST['folder'];
						}
						else {
							$folderName = "";
						}
						$dir = "../../../temp".$folderName;
						print $dir;
						$viewFolder		= new dirlist;
						$existRootDir	= $viewFolder->dirOpen($dir);
						$existFile	= $existRootDir[0];
						$existDir	= $existRootDir[1];			
					?></b>
				</td></tr>
				<tr>
					<td valign="top" width="75">Select Folder:</td>
					<td valign="top">
					<form action="" method=post name="folder">
					<IMG SRC='../../../images/folder.gif' WIDTH=16  HEIGHT=13 BORDER=0 >
						<select name="folder" class="style" style="width:200;"   onchange="selectFolder();" >
							<option value="">--- Root ---
							<?
							if(isset($_REQUEST['folder']) && $_REQUEST['folder'] !="" && count($existDir) >0) {
								$folderName = $_REQUEST['folder'];
								for($i=0; $i<count($existDir); $i++){
								print "<option value='".$folderName."/".$existDir[$i]."'>".$existDir[$i]; 
								}
							}
							else{
								for($i=0; $i<count($existDir); $i++){
									print "<option value='".$existDir[$i]."'>".$existDir[$i]; 
								}
							}
							?>
							
						</select>
						<?
						if(isset($_REQUEST['folder'])){
							print "<input type=button value=Up onclick=selectFolder();>";
						}
						?>
						</form>
					</td>
				</tr>
				<form action="" method="post" name="image">
				<tr>
					<td valign="top" width="75">
					<?
						$fileExp = explode("../",$dir);
						//$filePath = "http://localhost/portal/".$fileExp[3];
						$filePath = aplicationPath.$fileExp[3];
					?>
					Select Files:</td>
					<td valign="top">
					
					<select name="files" size=5 style="width:300;height:200;" class="style" >
							<?
							for($i=0; $i<count($existFile); $i++){
								print "<option value='".$filePath.'/'.$existFile[$i]."'> ".$existFile[$i]; 
							}
							?>
						</select>
					
					</td>
				</tr>
				<tr><td height="25"><INPUT TYPE="submit" value="Select Image" onclick="return checkImage();"></td></tr>
				</form>
			</table>	
			<input id="cmbAttLangDir" value="" style="WIDTH:0%; display:none;"  type="hidden">
			<input id="txtAttId" style="WIDTH:0%; display:none;" type="hidden">
			<input id="txtAttLangCode" style="WIDTH:0%; display:none;" type="hidden">
			<input id="txtLongDesc" style="WIDTH:0%; display:none;" type="hidden">
			<input id="txtAttClasses" style="WIDTH:0%; display:none;" type="hidden">
			<input id="txtAttTitle" style="WIDTH:0%; display:none;"  type="hidden">
			<input id="txtAttStyle" style="WIDTH:0%; display:none;" type="hidden">

		</div>

	</body>

</html>

