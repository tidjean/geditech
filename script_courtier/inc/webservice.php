<?php
//set_time_limit (360);
/**
* @software Script Courtier
* @version v2
* @date 2013-04-01
* @description distribution leads RAC
* @developpeur
* @proprietaire SARL GEDITECH
**/

// start php
ob_start();
# refresh
!isset($_GET['ym']) and header('Refresh:1800;url='.basename(__file__));
!isset($_GET['ym']) and header('Refresh:600;url='.basename(__file__));
!isset($_GET['ym']) and header('Refresh:350;url='.basename(__file__));
//!isset($_GET['ym']) and header('Refresh:240;url='.basename(__file__));
// Constants start time and memory usage
define('FILE_START_TIME', microtime(true));
define('FILE_START_MEMORY', memory_get_usage());
// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
// includes
//---------------------------modification 2015-06-20--------------------------------------
$path_parent_current_dir=dirname(dirname(__FILE__));
//------------------------------modification 2015-06-20------------------------------------------------
// check value of $_SERVER requires
//comment line 18 and 19
//(!isset($_SERVER['HTTP_HOST']) or empty($_SERVER['HTTP_HOST'])) and $_SERVER['HTTP_HOST'] = null;
//is_null($_SERVER['HTTP_HOST']) and exit('#'.__line__.' Oups! The value of $_SERVER["HTTP_HOST"] is required and she can not be empty.');
//replace by line 17 18 et 19 de cron.php to solve exit problem when script is executed by cron
(!isset($_SERVER['HTTP_HOST']) or empty($_SERVER['HTTP_HOST'])) and $_SERVER['HTTP_HOST'] = null;
$_SERVER['HOME'] = (!isset($_SERVER['HOME']) or empty($_SERVER['HOME']))?null:basename($_SERVER['HOME']);
is_null($_SERVER['HTTP_HOST']) and is_null($_SERVER['HOME']) and exit('#'.__line__.' Oups! The value of $_SERVER["HTTP_HOST"] or $_SERVER["HOME"] is required and she can not be empty.');
//------------------------------ fin modification 2015-06-20------------------------------------------------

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

// only if Internet
if (defined('WGRSTUDIO') and WGRSTUDIO) {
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

// Classes
# request
include_once ('../inc/lib.requests.inc');
$request = new Requests();

// predefine
$__ = array();
$__['YmdHis'] = date('YmdHis');
$__['Y-m-d H:i:s'] = date('Y-m-d H:i:s');
$__['Y-m-d'] = date('Y-m-d');
$__['H:i:s'] = date('H:i:s');
$__['Ym'] = date('Ym');
$__['Y'] = date('Y');
$__['Y-m-d H:i:s -2min'] = date('Y-m-d H:i:s', strtotime('-2 minute'));
#debug($__);

// Check valid requests
# date
is_null($request->get('date')) or ((bool)preg_match('~(20)\d{2}[\-](0?[1-9]|1[0-2])[\-](0?[1-9]|[12][0-9]|3[01])~', $request->get('date')) and $request->get('date') <= $__['Y-m-d']) or exit(header('Status : 401 Unauthorized').header('HTTP/1.1 401 Unauthorized'));

// connect to db
# geditech
include_once ('../inc/db_sqlprive.inc');
(isset($db_sp)) or exit('No connection to SQL Prive');
# rachatdecredit.org
//include_once ('../inc/db_rachatde.inc');
//(isset($db_rc)) or exit('No connection to SQL RDC');
include_once('./inc/function_webservice.php');
//-------modification 2015-07-11-----------------------------
//ajout include fonction devisprox
include_once('../apps/functions_devisprox.inc');
//-------fin modification-----------------------------
// log
$_log = array();
$_log[] = "lancement fichier ".INDEX."";

// ini
$t_i = array();
# sql
$q = "SELECT `key`, IF(`key` = 'strftime_day', DATE_FORMAT(CURDATE(), '%a'), `value`) as `value` FROM `sc_settings` ORDER BY `key`";
#debug($q, true);
# run
$q = $db_sp->query($q);
# if results
if ((bool)$q->rowCount()) {
  // process
  while ($t = $q->fetch()) {
    $t_i[$t['key']] = $t['value'];
  }
  unset($t);
  // log
  $_log[] = "#".__line__." récupération des paramètres du logiciel";
}
# optimize
//isset($q) and is_resource($q) and mysqli_free_result($q);
unset($q);

// fix $t_i
# prevent hacking
unset($t_i['admin_username'], $t_i['admin_password']);
#debug($t_i, true);

// get courtier
# query string
$qc = "SELECT * FROM `sc_courtiers` WHERE `export_method` = 'webservice' AND `deactivated` != 'yes' AND `deleted` != 'yes' ORDER BY `order`";
#debug($qc, true);
# run
$qc = $db_sp->query($qc);
# if results
if ((bool)$qc->rowCount()) {
  echo "Nombre de courtiers:".$qc->rowCount().'<br>';
  //print_r($qc->fetchAll());
  # fetch
  while ($c = $qc->fetch()) { //fetch assoc
    #debug($c);
    echo $c['uuid']." ".$c['id']." ".$c['fullname'];
    if (!file_exists('./inc/webservice_'.$c['uuid'].'.inc')) {
      echo "go to next courtier<br>";
      // go to next courtier
      continue;
    }
    
    // boucle des leads
    $qsl = sprintf("SELECT
      `ss`.`id`,
      `ss`.`prix`,
      `l4s`.`ident`,
      `l4s`.`e_nom`,
      `l4s`.`e_prenom`,
      `l4s`.`e_dob`,
      `l4s`.`e_profession`,
      `l4s`.`e_anciennete`,
      `l4s`.`e_contrat`,
      `l4s`.`e_revenus`,
      `l4s`.`c_nom`,
      `l4s`.`c_prenom`,
      `l4s`.`c_dob`,
      `l4s`.`c_profession`,
      `l4s`.`c_anciennete`,
      `l4s`.`c_contrat`,
      `l4s`.`c_revenus`,
      `l4s`.`adresse`,
      `l4s`.`cp`,
      `l4s`.`ville`,
      `l4s`.`tel_gsm`,
      `l4s`.`tel_fix`,
      `l4s`.`email`,
      `l4s`.`etat_civil`,
      `l4s`.`nb_enf`,
      `l4s`.`age_enf`,
      `l4s`.`rev_fonciers`,
      `l4s`.`rev_caf`,
      `l4s`.`rev_apl`,
      `l4s`.`rev_pens_alim`,
      `l4s`.`rev_autre`,
      `l4s`.`rev_autre_nature`,
      `l4s`.`logement`,
      `l4s`.`valeur_immo`,
      `l4s`.`loyer`,
      `l4s`.`dep_pens_alim`,
      `l4s`.`immo_crd`,
      `l4s`.`immo_mens`,
      `l4s`.`conso_crd`,
      `l4s`.`conso_mens`,
      `l4s`.`dettes_banque`,
      `l4s`.`dettes_autres`,
      `l4s`.`dettes_nature`,
      `l4s`.`tresorerie`,
      `l4s`.`rac_effectue`,
      `l4s`.`ficp`,
      `l4s`.`ib`,
      `l4s`.`commentaires`,
      `l4s`.`ip`,
      `l4s`.`site_provenance`,
      `l4s`.`date`,
      /*`l4s`.`created_on`,*/
      `ss`.`datetime_sale` as `created_on`
      FROM `sc_leads_4sale` `l4s`
      RIGHT JOIN `sc_stats_sales` `ss` ON `ss`.`id_leads_4sale` = `l4s`.`id`
      WHERE `ss`.`id_courtier` = '%d'
      AND `ss`.`exported` = 'no'
      ", //
      $c['id'] //
    );

    // append order and limit
    $qsl .= ("ORDER BY DATE_FORMAT(`ss`.`datetime_sale`, '%Y%m%d%H%i%s') ASC, `ss`.`id` ASC LIMIT 0, 5");
    #debug($qsl, true);
    //echo $qsl."<hr>";
    # run
    $qsl = $db_sp->query($qsl);
    # if results
    if ((bool)$qsl->rowCount()) {
      // process
      while ($l = $qsl->fetch()) { //fetch assoc
          
        // reset error
        $l_error = array();
           
        // process
        #!!!# use include and not include_once
        include('./inc/webservice_'.$c['uuid'].'.inc');
       echo $c['uuid'];
        // if error
        if (count($l_error)) {
          debug($l_error);
            
        }
        // else if anything it's ok
        else {
          // update datetime_export
          //mysqli_query($db, sprintf("UPDATE `sc_stats_sales` SET `datetime_export` = '%s', `exported` = 'webservice' WHERE `id` = '%d' AND `exported` = 'no' LIMIT 1", $__['Y-m-d H:i:s'], $l['id'])) or debug('#'.__line__.' '.mysqli_error($db), true);
          $db_sp->query(sprintf("UPDATE `sc_stats_sales` SET `datetime_export` = '%s', `exported` = 'webservice' WHERE `id` = '%d' AND `exported` = 'no' LIMIT 1", $__['Y-m-d H:i:s'], $l['id']));
        }
        // clean up
        unset($l_error);
        // flush
        flush();
        
        // clean up
        unset($l);
      }
      // clean up
      unset($cols);
    }
    else {
      print 'no leads for '.$c['fullname'].'<br />';
    }
    # optimize
    //is_resource($qsl) and mysqli_free_result($qsl);
    unset($qsl);

    // update last export
    //---------------------modification 2015-11-20--------------------------------------------
    //exclusion de la mise a jour du dernier export des courtiers impact1 et impact-loc car il récupère les données via url
    //mais qu'ils possèdent un webservice pour mettre a jour les données dans leads_courtiers pour pouvoir afficher les données dans stst_ventes et stats_distribution
    if ($c['id']!='7' && $c['id']!='30'){
      //WGRSTUDIO or mysqli_query($db, sprintf("UPDATE `sc_courtiers` SET `last_export` = '%s' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $c['id'])) or debug('#'.__line__.' '.mysqli_error($db), true);
      WGRSTUDIO or $db_sp->query(sprintf("UPDATE `sc_courtiers` SET `last_export` = '%s' WHERE `id` = '%d' LIMIT 1", $__['Y-m-d H:i:s'], $c['id']));
    }
    //----------------------------------fin modification--------------------------------------------
    // clean up
    unset($c);
    echo "<hr/>";
  }
}
else {
  print 'no courtiers';
}


$time    = microtime(true);
$mSecs   =  $time - floor($time);
$mSecs   =intval($mSecs*1000000);
$log_date=sprintf('%s.%s', date($dFormat), $mSecs );
$url_wget='http://www.geditech.com/script_courtier/cron.php';
$outputfile = "";
$log_geditech_cron="";
$unuse_array=array();
$return_var="";
$cmd = "wget -q \"$url_wget\" -O $outputfile $return_var";
exec($cmd,$unuse_array,$return_var);

# optimize
//isset($qc) and is_resource($qc) and mysqli_free_result($qc);
unset($qc);

// close db
//isset($db) and mysqli_close($db);
unset($db);

// clean up
unset($t_i);

// log
#debug($_log);
unset($_log);

// clean up
unset($__);
flush();

//if (false and WGRSTUDIO) {
// infos output
print //
sprintf('<br />Fichier %s exécuté le %s', INDEX, fix_strftime(date('Y-m-d H:i:s'), '%d %B %Y à', true)). //
sprintf('<br />Execution time : %s sec.', number_format((microtime(true) - FILE_START_TIME), 4)). //
sprintf('<br />Memory usage : start %s; end %s; real %s', convert_size(FILE_START_MEMORY), convert_size(memory_get_usage()), convert_size(memory_get_usage(true))) //
;
//}
//flush();
// end php
ob_end_flush();
// -EOF-
