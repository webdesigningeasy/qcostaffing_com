<?php
//error_reporting(E_ALL);
//ini_set('display_errors', '1');
ini_set('memory_limit', '128M');
// Usage
// http://myhost.com/phpmvc/Main.php?do=stdLogon
/* ---------- Application Paths ---------- */
$path= getcwd();
//$path= "/usr/local/share/doc/vhost/zen.web2011.com/httpdocs/callcenter";
//$path=  '/usr/home/webhosti/public_html/testcrm/';
//$path=  'C:\localhost\callcenter';
//Find out the Application Path

// Set php.MVC library root directory
$appServerRootDir	= "$path";	// no trailing slash

// Set the application path
$moduleRootDir = "$path";	// no trailing slash

// Setup the application default path with no "do=action" query string (Main.php)
// Note: this will eventually be moved to something like an "web.xml" configuration
// file. [<welcome-path>welcomeAction</welcome-path>
$welcome_path = ''; // 'welcomeAction';
/* ---------- Application Paths ---------- */
// Setup the application specific ActionDispatcher (RequestDispatcher)
$actionDispatcher = 'ActionDispatcher';
// Set the OS Type [Optional] [UNIX|WINDOWS|MAC] if we have
// trouble detecting the server OS type. Eg: path errors.
$osType = 'linux';
// Relative path to the phpmvc configuration files
$configPath = './WEB-INF'; // no trailing slash
// Setup application class paths first
include $appServerRootDir.'/WEB-INF/classes/phpmvc/utils/ClassPath.php';
// Setup the app server paths
include $appServerRootDir.'/WEB-INF/GlobalPaths.php';
include $appServerRootDir.'/WEB-INF/classes/phpmvc/utils/FileUtils.php';
$globalPaths = GlobalPaths::getGlobalPaths();
$gPath = ClassPath::getClassPath($appServerRootDir, $globalPaths, $osType);
// Setup the module paths
// Note: In standalone modules, these paths will be in ModulePaths.php file
// Eg: "kooka/WEB-INF/ModulePaths.php"
$subAppPaths = array();
$subAppPaths[] = 'WEB-INF/classes/example';// starting with the sub-application home directory
$mPath = ClassPath::getClassPath($moduleRootDir, $subAppPaths, $osType);
$cPath = ClassPath::concatPaths($gPath, $mPath, $osType);
// And set the 'include_path' variables, as used by the file functions
ini_set('include_path', $cPath);
define('CLASSPATH', True);
$globalPrependFiles = $appServerRootDir.'/WEB-INF/globalPrepend.php';
include_once $globalPrependFiles;
include_once $actionDispatcher.'.php';
$start = FileUtils::utime();
// Startup configuration information for an php.MVC Web app
$appServerConfig	= new AppServerConfig;
$appServerContext	= new AppServerContext;
$appServerContext->setInitParameter('ACTION_DISPATCHER', $actionDispatcher);
$appServerConfig->setInitParameter('mapping', 'ActionMappingXXX');
$appServerConfig->setAppServerContext($appServerContext);
// Setup the php.MVC Web application controller
$actionServer = new ActionServer;
// Load Application Configuration
$oApplicationConfig = '';
$bootUtils = new BootUtils;
$oApplicationConfig = $bootUtils->loadAppConfig($actionServer, $appServerConfig,
																$configPath);
if($oApplicationConfig == NULL) {
	exit;
}
// Setup HTTP Request and add request attributes
$request = new HttpRequestBase;
$request->setAttribute(Action::getKey('APPLICATION_KEY'), $oApplicationConfig);
$request->setRequestURI($_SERVER['PHP_SELF']);
// Note: $_REQUEST was introduced in 4.1.0. There is no
// equivalent array in earlier versions.
$actionID = 'do';
if($_REQUEST != '') {
	// Retrieve the 'action path'. Eg: index.php?do=[logonForm]
	$doPath = BOOTUtils::getActionPath($_REQUEST, $actionID);
} else {
	//	kill !!!
}
// If we have no path query string, try the application default path
if($doPath == NULL) {
	$doPath = $welcome_path;
}
// See: RequestProcessor->processPath(...) !!!
// <action    path = "/stdLogon" ...> => "LogonAction"
// Note: We should catch any dodgy 'do=badHackerFile' path hacks
//       in RequestProcessor->processMapping(...)
$request->setAttribute('ACTION_DO_PATH', $doPath);
// Setup HTTP Response and add request attributes
$response = new HttpResponseBase;
// Start processing the php.MVC Web application
// Note: Usage of depreciated $_POST type variables
//       will be eventually replaced with the new PHP Superglobals.
//       Eg: $_GET, $_POST, $_FILES. See: PHP manual- Predefined Variables
// Note: Consider ALL input data as tainted (insecure). All inputs should be
//       checked for correctness and valid character/numeric ranges.
//       Eg: "username "=> "^[a-z0-9]{8}$". See: /classes/DemoForm.php

if( isset($_SERVER['CMDLINE']) ) {
	// Command line: Simulate a HTTP POST
	$_POST['username'] = "joe";
	$_POST['password'] = "xyz";
	$_POST['ckbox_use_js'] = "true";
	$_POST['submit'] = "xxx";
	$request->setMethod('POST');
	$actionServer->doPost($request, $response,
									$_POST, $_FILES);
} else {
	if( $_SERVER['REQUEST_METHOD'] == 'GET' ) {
		// Some dummy GET data
		$_GET['username'] = "jblogs";
		$_GET['password'] = "secret";
		$actionServer->doGet($request, $response,
									$_GET);
	} elseif( $_SERVER['REQUEST_METHOD'] == 'POST' ) {
		$actionServer->doPost($request, $response,
									$_POST, $_FILES);
	}
}
$end = FileUtils::utime();
$run = $end - $start;
//echo substr($run, 0, 5) . " secs.";
?>

<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-10121669-39']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>