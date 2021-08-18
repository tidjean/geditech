<?php

/**
* 2012-08-29
* ce script permet de connaitre l'historique des demandes faites par un email
**/

// Security  if (!in_array($_SERVER['REMOTE_ADDR'], array('')) and $_SERVER['HTTP_HOST'] != 'localhost' and !($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {

if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit;
}


# refresh
header('Refresh:300;url='.basename(__file__));


// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');
include_once ('../inc/lib.parser.inc');

// HTML URI constants
define('HTTP_HOST', env('HTTP_HOST'));
define('HTTP_PROTOCOL', 'http'.(env('HTTPS')?'s':'').'://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');

// include constants
include_once ('../inc/http.inc');




print '<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
<head>
<title>Historique des demandes faites par un email</title>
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
h1 {font-size:medium; font-weight:normal;font-family:Arial; font-size:12px}
h1 strong {color:red}
table {width:100%;margin-bottom:17px; border:1px solid #c9c9c9; font-family:Arial; background-color:#F1F1F1}
table caption {text-align:left; background-color:#D9D9D9; font-size:11px; padding:2px 5px; color:black}
table thead tr th {white-space:nowrap;background-color:#c9c9c9; font-size:11px; font-weight:normal; padding:1px 3px}
table tfoot tr td {background-color:#f1f1f1;border-top:1px solid #e1e1e1;text-align:left;font-size:11px; padding:2px 3px;}
table tbody tr td {white-space:nowrap;text-align:left; font-size:9px; padding:1px 0 1px 2px; border-right:1px solid #E1E1E1;border-top:1px solid #ffffff;}
-->
</style>
</head>
<body style="text-align:center">
<div>
';


// connect to db rachatdecredit.org
/*
$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
mysql_select_db('rachatde', $db_rc) or die(mysql_error($db_rc));
mysql_ping($db_rc) or die('Not connected on RDC');
$db_rc->query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;", $db_rc);
*/
include_once('../inc/db_rachatde.inc');

// recupere les demandeurs
$q = $db_rc->query("SELECT COUNT(DISTINCT `ident`) as `total`, `email`
FROM `dossier`
WHERE `date` >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 90 DAY), '%y%m%d')
AND `email` != ''
AND `num` = 'Geditech'
GROUP BY `email`
ORDER BY `date` DESC
/*LIMIT 100*/
;");

// results
if ((bool)$q->rowCount()) {

  print sprintf('<h1>Au total sur geditech.com <strong>%d relances</strong> dans les 90 dernières jours !</h1>', $q->rowCount());

  // while
  while ($r = $q->fetch()) {
  #if ($r['total'] == 1 or empty($r['email'])) {/*continue;*/}

  $q1 = $db_rc->query(sprintf("SELECT
  `ident` as `#`,
  `date`,
  `num` as `provenance`,
  `nom_emprunteur` as `nom`,
  `prenom_emprunteur` as `prenom`,
  `date_naissance_emprunteur` as `né le`,
  /*`profession_emprunteur` as `profession`,*/
  `type_contrat_emprunteur` as `contrat`,
  `nom_coemprunteur` as `(co) nom`,
  `prenom_coemprunteur` as `(co) prenom`,
  `date_naissance_coemprunteur` as `(co) né le`,
  /*`profession_coemprunteur` as `(co) profession`,*/
  `type_contrat_coemprunteur` as `(co) contrat`,
  `adresse`,
  `code_postal` as `cp`,
  `ville`,
  `portable`,
  `telephone`,
  `nombre_enfants` as `nb enf.`,
  `Revenus_nets_imposables` as `rev net`,
  `Revenus_nets_imposables2` as `(co) rev net`,
  `autres_revenus` as `rev autre`,
  `Logement`,
  `loyer`,
  /*`hebergement`,*/
  `total_solde_pret_immo_rachete` as `solde immo`,
  `montant_mensualite_pret_immo` as `mens immo`,
  `total_solde_pret_conso_racheter` as `solde conso`,
  `total_mensuel_pret` as `mens conso`,
  `montant_autres_dettes` as `dettes`,
  `moyen_connu` as `ficp`,
  `autres`
  FROM `dossier`
  WHERE `email` = '%s'
  ORDER BY `date`, `ident`
  ", $r['email']), $db_rc);

  # html
  print sprintf('<table cellpadding="0" cellspacing="0"><caption>%s</caption>', $r['email']);


  // while
  while ($r1 = $q1->fetch()) {

    if (!isset($_thead)) {
      print '<thead><tr><th>'.implode('</th><th>', array_keys($r1)).'</th></tr></thead>';
      $_thead = true;
    }

    if (!isset($_tfoot)) {
      print sprintf('<tfoot><tr><td colspan="%1$d">%2$d demandes, %3$d relance(s)</td></tr></tfoot>', count($r1), $q1->rowCount(), $r['total']);
      $_tfoot = true;

      print '<tbody>';
    }

    $r1 = array_map('fix_utf8_encode', $r1);
    #$r1 = array_map('strtolower', $r1);
    $r1['provenance'] == 'Geditech' and $r1['provenance'] = '<font color="red">'.$r1['provenance'].'</font>';
    print '<tr><td>'.implode('</td><td>', $r1).'</td></tr>';
    unset($r1);
  }

  // optimise
  //is_resource($q1) and mysql_free_result($q1);
  unset($q1);
  unset($_thead, $_tfoot);
  print '</tbody></table>';
  unset($r);
}
}

// optimise
//is_resource($q) and mysql_free_result($q);
unset($q);

// close db
//mysql_ping($db_rc) and mysql_close($db_rc);
unset($db_rc);

print '</div>
</body>
</html>';
