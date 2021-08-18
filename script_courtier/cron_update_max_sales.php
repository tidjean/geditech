<?php
echo "debut<br>";
/**
* @software Script Courtier
* @version v2
* @date 2013-02-01
* @description distribution leads RAC
* @developpeur
* @proprietaire SARL GEDITECH
**/

// start php
ob_start();

// check value of $_SERVER requires
(!isset($_SERVER['HTTP_HOST']) or empty($_SERVER['HTTP_HOST'])) and $_SERVER['HTTP_HOST'] = null;
$_SERVER['HOME'] = (!isset($_SERVER['HOME']) or empty($_SERVER['HOME']))?null:basename($_SERVER['HOME']);
is_null($_SERVER['HTTP_HOST']) and is_null($_SERVER['HOME']) and exit('#'.__line__.' Oups! The value of $_SERVER["HTTP_HOST"] or $_SERVER["HOME"] is required and she can not be empty.');

// Constants start time and memory usage
define('FILE_START_TIME', microtime(true));
define('FILE_START_MEMORY', memory_get_usage());

// set constants
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
define('DS', DIRECTORY_SEPARATOR);
define('CMS_ROOT', '.'.DS);

// Set the full path to the docroot
define('PATH_ROOT', (defined('__DIR__')?__dir__:dirname(realpath(__file__))).DS);

// If the front controller is a symlink, change to the real path root
is_link(PATH_ROOT) and chdir(dirname(realpath(__file__)));

// incluse basic inc
require_once ('../inc/initializing.inc');
require_once ('../inc/functions.inc');

// HTML URI constants
define('HTTP_HOST', 'www.geditech.com');
define('HTTP_PROTOCOL', 'http://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');

// Check if this request is released by ADMIN
define('IS_MANUAL', (isset($_GET['run_mode']) and $_GET['run_mode'] == 'manual'));
//define('IS_MANUAL');

// only if Internet
if (!defined('WGRSTUDIO') or !WGRSTUDIO) {
  // Check if this request is released by OVH CRON
  define('IS_CRON', (isset($_SERVER['CRON_ID']) and !empty($_SERVER['CRON_ID'])));

  // check again
  IS_CRON or IS_MANUAL or exit('#'.__line__.' Cron not allowed on this hostname.');
}
else {
  error_reporting(E_ALL | E_STRICT);
  ini_set('display_errors', true);
  ini_set('html_errors', true);
  ini_set('display_startup_errors', true);
  ini_set('log_errors', true);
  ini_set('error_prepend_string', '<font color="red">');
  ini_set('error_append_string', '</font>');
  ini_set('ignore_repeated_errors', false);
}

// check again
(defined('WGRSTUDIO') and is_bool(WGRSTUDIO)) or define('WGRSTUDIO', false);

// connect to db
# geditech
include_once ('./inc/db_sqlprive.inc');
//(isset($db) and mysql_ping($db)) or exit('No connection to SQL Prive');
# rachatdecredit.org
include_once ('./inc/db_rachatdecredit.org.inc');
//(isset($db_rdc) and mysql_ping($db_rdc)) or exit('No connection to SQL RDC');

// classes
# mailer
require_once ('../inc/lib.mailer.inc');

// log
$_log = array();
$_log[] = "lancement fichier ".INDEX."";

// predefine
$__ = array();
$__['Y-m-d H:i:s'] = date('Y-m-d H:i:s');
$__['YmdHis'] = date('YmdHis');
$__['Y-m-d H:i:s -30min'] = date('Y-m-d H:i:s', strtotime('-30 minute'));
$__['Y-m-d H:i:s -1h'] = date('Y-m-d H:i:s', strtotime('-1 hour'));
$__['Y-m-d'] = date('Y-m-d');
$__['Y-m-d -7d'] = date('Y-m-d H:i:s', strtotime('-7 day'));
$__['H:i:s'] = date('H:i:s');
$__['Ym'] = date('Ym');
$__['Y-m'] = date('Y-m');
$__['Y'] = date('Y');
$__['Y-m-d last Saturday'] = date('Y-m-d', strtotime('last Saturday', strtotime(date('Y-m-d'))));
$__['Y-m-d last Sunday'] = date('Y-m-d', strtotime('last Sunday', strtotime(date('Y-m-d'))));
$__['Y-m-d next Saturday'] = date('Y-m-d', strtotime('next Saturday', strtotime(date('Y-m-d'))));
$__['Y-m-d next Sunday'] = date('Y-m-d', strtotime('next Sunday', strtotime(date('Y-m-d'))));
#$__['Y-m-d -1d'] = date('Y-m-d', strtotime('yesterday'));
#debug($__);
//**************************************************************************************************************************************
//-----------------------------------------------2015-03-05-----------------------------------------------------
//update max_sales (table sc_leads_4sale) pour gérer le cas de leads envoyés au client mais non vendus.
if (!file_exists('./include_cron_update_max_sales.php')) echo 'le fichier include_cron_update_max_sales.php n existe pas<hr>';
else include_once('./include_cron_update_max_sales.php');
//-----------------------------------------------fin modification-----------------------------------------------
//**************************************************************************************************************************************
// ini
ob_end_flush();
?>
