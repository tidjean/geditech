<?php

// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');


// security
if (!WGRSTUDIO and !($_SERVER['PHP_AUTH_USER'] == "geditech" and $_SERVER['PHP_AUTH_PW'] == "maxime44")) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit(0);
}


// connect to db rachatdecredit.org
/*
//$db_rdc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rdc));
mysql_select_db('rachatde', $db_rdc) or die(mysql_error($db_rdc));
mysql_ping($db_rdc) or die('Not connected on RDC');
*/
include_once('../inc/db_rachatde.inc');

print '<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
<head>
<title>Leads traités par Géditech</title>
<meta name="robots" content="none" />
<!--[if IE]><meta http-equiv="ImageToolbar" content="No" /><![endif]-->
<meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7" />
<meta http-equiv="Content-Script-Type" content="text/javascript" />
<meta http-equiv="Content-Style-Type" content="text/css" />
<meta http-equiv="Content-Language" content="fr" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta http-equiv="Pragma" content="no-cache" />
<style type="text/css">
<!--
body{background-color:white; font:Verdana 11px}
h1 {font-size:medium; font-weight:normal;font-family:Arial; font-size:12px}
h1 strong {color:red}
table {width:100%;margin-bottom:17px; border:1px solid #c9c9c9; font-family:Arial; background-color:#F1F1F1}
table caption {text-align:left; background-color:#D9D9D9; font-size:11px; padding:2px 5px; color:black}
table thead tr th {white-space:nowrap;background-color:#c9c9c9; font-size:13px; font-weight:normal; padding:1px 3px}
table tfoot tr td {background-color:#f1f1f1;border-top:1px solid #e1e1e1;text-align:left;font-size:12px; padding:2px 3px;}
table tbody tr td {white-space:nowrap;text-align:left; font-size:11px; padding:1px 0 1px 2px; /*border-right:1px solid #E1E1E1;border-top:1px solid #ffffff;*/}
table tbody tr:nth-child(even) {background-color:white}
-->
</style>
</head>
<body style="text-align:center">
<div style="text-align:left">
';

include_once('../inc/db_sqlprive.inc');

if (isset($_GET['rc']) and is_numeric($_GET['rc'])) {
  $q = $db_sp->query(sprintf("SELECT * FROM `dossier` WHERE `ident` = '%d' LIMIT 1;", $_GET['rc']));
  // if results
  if ((bool)$q->rowCount()) {
    $q = $q->fetch();

    print sprintf('<pre>%s</pre>', print_r($q, true));
  }
}
else {
  isset($_GET['ymd']) or header('Refresh:120;url='.INDEX);

  // request
  $t_ymd = ((isset($_GET['ymd']) and ctype_digit($_GET['ymd']) and strlen($_GET['ymd']) == 8 and $_GET['ymd'] >= 20121001)?$_GET['ymd']:date('Ymd'));
  // currently
  $t_cd = substr($t_ymd, -2);
  $t_cm = substr($t_ymd, -4, 2);
  $t_cy = substr($t_ymd, 0, 4);
  // currently ymd
  $t_c_ymd = $t_cy.'-'.$t_cm.'-'.$t_cd;
  $t_cymd = $t_cy.$t_cm.$t_cd;


  // previous
  $t_lmd = date('Ymd', strtotime('-1 day', strtotime($t_c_ymd)));
  // next
  $t_nmd = date('Ymd', strtotime('+1 day', strtotime($t_c_ymd)));


  // thead
  $t_cymd > 20130601 and print '&laquo; <a href="'.INDEX.'?ymd='.$t_lmd.'">'.fix_strftime($t_lmd, '%d %B %Y').'</a>';
  print '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
  $t_ymd < date('Ymd') and print '<a href="'.INDEX.'?ymd='.$t_nmd.'">'.fix_strftime($t_nmd, '%d %B %Y').'</a> &raquo;';
  $t_ymd == date('Ymd') and print '<a href="'.INDEX.'">actualizer (F5)</a>';


  // query
  $q = sprintf("SELECT
  `d`.`ident` as `#`,
  `d`.`nom_emprunteur` as `e_nom`,
  `d`.`prenom_emprunteur` as `e_prenom`,
  `d`.`date_naissance_emprunteur` as `e_dob`,
  `d`.`profession_emprunteur` as `e_prof`,
  `d`.`type_contrat_emprunteur` as `e_contrat`,
  `d`.`Revenus_nets_imposables` as `e_net`,
  `d`.`nom_coemprunteur` as `c_nom`,
  `d`.`prenom_coemprunteur` as `c_prenom`,
  `d`.`date_naissance_coemprunteur` as `c_dob`,
  `d`.`profession_coemprunteur` as `c_prof`,
  `d`.`type_contrat_coemprunteur` as `c_contrat`,
  `d`.`Revenus_nets_imposables2` as `c_net`,
  `d`.`Logement` as `logement`,
  `d`.`loyer` as `loyer`,
  `d`.`bien_immo` as `immo`,
  `d`.`adresse` as `adresse`,
  `d`.`code_postal` as `cp`,
  `d`.`ville` as `ville`,
  `d`.`portable` as `tel_gsm`,
  `d`.`telephone` as `tel_fix`,
  `d`.`email` as `email`,
  `d`.`total_solde_pret_immo_rachete` as `i_crd`,
  `d`.`montant_mensualite_pret_immo` as `i_mens`,
  `d`.`total_solde_pret_conso_racheter` as `c_crd`,
  `d`.`total_mensuel_pret` as `c_mens`,
  `d`.`autres_revenus`,
  `d`.`revenus_fonciers`,
  `d`.`num` as `website`
  FROM `dossier` `d`
  WHERE `d`.`date` = '%d'
  /*AND `code_postal` REGEXP '!^(75|78|91|93)'*/
  /*AND `d`.`code_postal` REGEXP '^(01|03|05|07|21|25|58|39|42|43|38|63|69|26|71|73|74|33)'*/
  AND (`d`.`total_solde_pret_conso_racheter` + `d`.`montant_autres_dettes` + `d`.`montant_investissement`) <= '50000'
  AND (`d`.`total_solde_pret_conso_racheter` + `d`.`montant_autres_dettes` + `d`.`montant_investissement`) >= '4000'
  /*AND (`d`.`Revenus_nets_imposables` + `d`.`Revenus_nets_imposables2` + `d`.`autres_revenus`>= '2500')*/
  AND (`d`.`Revenus_nets_imposables` + `d`.`Revenus_nets_imposables2` + `d`.`autres_revenus`>= '3000')
  AND `d`.`montant_investissement` <= '20000'
  AND (LOWER(`d`.`moyen_connu`) != 'oui' AND LOWER(`d`.`autres`) != 'oui')
  AND (LOWER(`d`.`type_contrat_emprunteur`) REGEXP '(cdi|fonctionnaire|public|independant)' OR LOWER(`d`.`type_contrat_coemprunteur`) REGEXP '(cdi|fonctionnaire|public|independant)')
  AND `d`.`email` LIKE '%%@%%.%%'
  GROUP BY `d`.`email`
  ORDER BY `d`.`date` DESC, `d`.`ident` ASC
  LIMIT 0, 2
  ;", substr($t_cymd, 2));

  // run query
  $q = $db_sp->query($q);
  // if results
  if ((bool)$q->rowCount()) {

    print '<table>';
    isset($_thead) or $_thead = null;
    isset($_tfoot) or $_tfoot = null;

    $i = 0;

    while ($r = $q->fetch()) {
      // fix
      # lower case all
      $r = array_map('_strtolower', $r);
      # e
      isset($r['e_nom']) and $r['e_nom'] = _strtoupper($r['e_nom']);
      isset($r['e_nom']) and $r['e_prenom'] = _ucwords($r['e_prenom']);
      # c
      isset($r['c_nom']) and $r['c_nom'] = _strtoupper($r['c_nom']);
      isset($r['c_prenom']) and $r['c_prenom'] = _ucwords($r['c_prenom']);
      # tel
      $r['tel_gsm'] = preg_replace('/\D+/', '', $r['tel_gsm']);
      $r['tel_fix'] = preg_replace('/\D+/', '', $r['tel_fix']);
      strlen($r['tel_gsm']) < 10 and $r['tel_gsm'] = '';
      strlen($r['tel_fix']) < 10 and $r['tel_fix'] = '';
      # net
      isset($r['e_net']) and $r['e_net'] = preg_replace('/\D+/', '', $r['e_net']);
      isset($r['c_net']) and $r['c_net'] = preg_replace('/\D+/', '', $r['c_net']);
      # revenus
      isset($r['autres_revenus']) and $r['autres_revenus'] = preg_replace('/\D+/', '', $r['autres_revenus']);
      isset($r['revenus_fonciers']) and $r['revenus_fonciers'] = preg_replace('/\D+/', '', $r['revenus_fonciers']);
      # zero 0
      isset($r['e_net']) and (string )$r['e_net'] == '0' and $r['e_net'] = '';
      isset($r['c_net']) and (string )$r['c_net'] == '0' and $r['c_net'] = '';
      isset($r['loyer']) and (string )$r['loyer'] == '0' and $r['loyer'] = '';
      isset($r['immo']) and (string )$r['immo'] == '0' and $r['immo'] = '';
      isset($r['i_crd']) and (string )$r['i_crd'] == '0' and $r['i_crd'] = '';
      isset($r['i_mens']) and (string )$r['i_mens'] == '0' and $r['i_mens'] = '';
      isset($r['c_crd']) and (string )$r['c_crd'] == '0' and $r['c_crd'] = '';
      isset($r['c_mens']) and (string )$r['c_mens'] == '0' and $r['c_mens'] = '';
      # dob
      isset($r['e_dob']) and (string )$r['e_dob'] == '0000-00-00' and $r['e_dob'] = '';
      isset($r['c_dob']) and (string )$r['c_dob'] == '0000-00-00' and $r['c_dob'] = '';
      # couple fields
      !empty($r['i_mens']) and empty($r['i_crd']) and $r['i_crd'] = '???';
      !empty($r['c_mens']) and empty($r['c_crd']) and $r['c_crd'] = '???';

      // hide fields
      unset($r['e_prof'], $r['c_prof'], $r['loyer'], $r['immo'], $r['c_dob'], $r['e_contrat'], $r['c_contrat'], $r['autres_revenus'], $r['revenus_fonciers']);

      // html
      strlen($r['adresse']) > 35 and $r['adresse'] = wordwrap($r['adresse'], 27, '<br />');

      // append
      # details
      $r['#'] = sprintf('<a href="%1$s?rc=%2$d" target="_blank">%2$d</a>', INDEX, $r['#']);

      // html thead
      is_null($_thead) and print '<thead><tr align="center"><th>'.implode('</th><th>', array_keys($r)).'</th></tr></thead><tbody>' and $_thead = true;
      // html tfoot
      is_null($_tfoot) and $_tfoot = count($r);
      // html tbody tr
      print '<tr><td>'.implode('</td><td>', array_values($r)).'</td></tr>';

      #print '<pre>'.print_r($r, true).'</pre>';
      unset($r);

      ++$i;
    }

    print '<tr><td colspan="'.$_tfoot.'"><strong>'.$i.' leads</strong></td></tr></tbody></table>';
    unset($_thead, $_tfoot, $i);
  }
  else {
    print '<br />Rien pour la date demandée.';
  }
}

// optimisation
//isset($q) and is_resource($q) and mysql_free_result($q);
unset($q);

// db close
//isset($db_rdc) and mysql_ping($db_rdc) and mysql_close($db_rdc);
unset($db_rdc);

print '</div></body></html>';
