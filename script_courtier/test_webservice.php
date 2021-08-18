<?php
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

define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// incluse basic inc
require_once ('../inc/initializing.inc');
require_once ('../inc/functions.inc');

// HTML URI constants
define('HTTP_HOST', 'www.geditech.com');
define('HTTP_PROTOCOL', 'http://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');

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
include_once ('../inc/db_sqlprive.inc'); //db_sp
//(isset($db) and mysql_ping($db)) or exit('No connection to SQL Prive');
# rachatdecredit.org
include_once ('../inc/db_rachatde.inc');
//(isset($db_rdc) and mysql_ping($db_rdc)) or exit('No connection to SQL RDC');
//--------------modification 2015-03-22----------------------------
include_once ('./inc/function_webservice.php');
//--------------fin modification -------------------------------------
/*
$ident_in="276719,276716,276710,276699,276686";
$id_courtier=28;
$c['uuid']="0d96c626";//solution_credit
*/

$ident_in="8927075,8927074,8927073,8927072,8927071";
$id_courtier=2;
$c['uuid']='05e6c981';//solution_credit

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
  WHERE `l4s`.ident IN ($ident_in)"
  /*AND ss.id_courtier=$id_courtier",$c['id']*/
);
// append order and limit
$qsl .= ("ORDER BY DATE_FORMAT(`ss`.`datetime_sale`, '%Y%m%d%H%i%s') ASC, `ss`.`id` ASC LIMIT 0, 10");
$qsl = $db_sp->query($qsl);

# if results
if ((bool)$qsl->rowCount()) {
  // process
  while ($l = $qsl->fetch()) { //fetch assoc
    print_r($l);
    echo "<hr>";
    // reset error
    $l_error = array();
    // process
    #!!!# use include and not include_once
    //--------------modification 2015-03-22----------------------------
    //include ('./inc/webservice_'.$c['uuid'].'.inc');
    if (file_exists('./inc/webservice_'.$c['uuid'].'.php')) echo "include ok";
    include ('./inc/webservice_'.$c['uuid'].'.inc'); 
    //--------------fin modification -------------------------------------
  }
}
ob_end_flush();
?>
