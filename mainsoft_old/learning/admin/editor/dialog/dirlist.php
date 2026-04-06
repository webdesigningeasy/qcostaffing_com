<?
class dirlist {
	function deldir($dir) {
		$dh = opendir($dir);
		while( $file = readdir($dh) ) {
			if($file !="." && $file !=".." ) {
				$fullpath = $dir."/".$file;
				if(!is_dir($fullpath)) 
					unlink($fullpath);
				else 
					deldir($fullpath);
			}
		}
		closedir($dh);
		if(rmdir($dir))
			return true;
		 else 
			return false;
	}
	function dirOpen($path){
		// Open a known directory, and proceed to read its contents
			/*$dh = opendir($dir) or die("couldn't open directory");
			$arr = array();
			$i=0;
			while (!(( $file = readdir( $dh ) ) === false ) ) {
				if ( is_dir( "$dir" ) ){
					$arr[$i]= $file;
				}
				$i++;
			}
				
			closedir( $dh );
			var_dump($arr);
			//return $arr;*/

		if ($handle = opendir($path)){
			$curDir = substr($path, (strrpos(dirname($path."/."),"/")+1));
			$i=0;
			$j=0;
			$fileName = array();
			$dirName  = array();
			while (false !== ($file = readdir($handle))) {
				if ($file != "." && $file != ".."){
					$fName = $file;
					$file = $path.'/'.$file;
					if(is_file($file)) {
						$fileName[$i] = $fName;
						$i++;
					}
					if(is_dir($file)) {
						 $dirName[$j] = $fName;
						 $j++;
					}
				}
			}
			$arr = array($fileName,$dirName);
			return $arr;
			closedir($handle);
			
		}

	}
}
?>