<?php
/**
* 2012-08-29
* ce script permet de connaitre le nombre exact des leads uniques de la part de nouvodepart
**/

// Security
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
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
<head>
<title>Leads uniques venant de NouvoDepart</title>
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
$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'max5555');
mysql_select_db('rachatde', $db_rc);
mysql_ping($db_rc) or die('Not connected on RDC');
$db_rc->query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;", $db_rc);
*/
include_once('../inc/db_sqlprive.inc'); //db_sp

// request
$t_ym = ((isset($_GET['ym']) and ctype_digit($_GET['ym']) and strlen($_GET['ym']) == 6 and $_GET['ym'] >= 201001)?$_GET['ym']:date('Ym'));
// currently
$t_cm = substr($t_ym, -2);
$t_cy = substr($t_ym, 0, 4);
// currently
$t_cd = date('d');
$t_cm = substr($t_ym, -2);
$t_cy = substr($t_ym, 0, 4);
// currently ymd
$t_c_ymd = $t_cy.'-'.$t_cm.'-'.$t_cd;
$t_cymd = $t_cy.$t_cm.$t_cd;

// previous month
$t_lm = date('Ym', strtotime('-1 month', strtotime($t_c_ymd)));
$t_lmd = $t_lm.$t_cd;
// next month
$t_nm = date('Ym', strtotime('+1 month', strtotime($t_c_ymd)));
$t_nmd = $t_nm.$t_cd;

// thead
$t_ym > 201201 and print '&laquo; <a href="'.INDEX.'?ym='.$t_lm.'">'.fix_strftime($t_lmd, '%B %Y').'</a>';
print '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
$t_ym < date('Ym') and print '<a href="'.INDEX.'?ym='.$t_nm.'">'.fix_strftime($t_nmd, '%B %Y').'</a> &raquo;';
$t_ym == date('Ym') and print '<a href="'.INDEX.'">actualizer (F5)</a>';

print '<br /><br /><br />';

$q = sprintf("SELECT `email`
FROM `dossier`
WHERE `date` LIKE '%d%%'
AND `email` != ''
AND `num` = 'nouvodepart.com'
GROUP BY `email`
ORDER BY `date`
;", substr($t_ym,2));

// recupere les demandeurs
$q = $db_sp->query($q);

// results
if ((bool)($t_uniques = $q->rowCount())) {

  print sprintf('En <strong>%s</strong> depuis nouvodepart.com <strong>%d demandes</strong> sont enregistrés !', fix_strftime($t_c_ymd, '%B %Y'), $t_uniques);

  print '<br />Patience, je compte uniquement les leads uniques dans cette liste ...';

  // while
  while ($r = $q->fetch()) {

    // je vérifie que ce mail n'est pas aussi venu depuis un autre site que nouvodepart.com avant ou après la date
    $q1 = $db_sp->query(sprintf("SELECT `ident` FROM `dossier` WHERE `email` = '%s' AND `num` != 'nouvodepart.com'", $r['email']), $db_sp);

    // si c'est le cas je le décompte
    (bool)$q1->rowCount() and --$t_uniques;

    // optimise
    //is_resource($q1) and mysql_free_result($q1);
    unset($q1);
    unset($r);
  }
  print sprintf('<br />Au final il y as que <font color="red"><strong><ins>%d leads uniques</ins></strong></font> depuis ce site.', $t_uniques);
}
else {
  print '<br />Rien pour le mois demandé.';
}
unset($t_uniques);

// optimise
//is_resource($q) and mysql_free_result($q);
unset($q);

// close db
//mysql_ping($db_rc) and mysql_close($db_rc);
unset($db_sp);

print '</div></body></html>';
