<?php
// restrict acces
if (!in_array($_SERVER['REMOTE_ADDR'], array('82.145.98.045')) and $_SERVER['HTTP_HOST'] != 'localhost' and !($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit;
}

// Timezone - set this before all called function date() and time()
is_callable('date_default_timezone_set') and date_default_timezone_set('Europe/Paris');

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

// Classes
$parser = new Parser;

// connect to db rachatdecredit.org
//$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
//mysql_select_db('rachatde', $db_rc) or die(mysql_error($db_rc));
//mysql_ping($db_rc) or die('Not connected on RDC');
#mysql_query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;", $db_rc) or die(mysql_error($db_rc));
include_once('../inc/db_sqlprive.inc');
// process
if (isset($_POST['do']) and $_POST['do'] == 'reset') {
  // query
  $q = sprintf("UPDATE `dossier` SET `date` = '%d', `dateDistribution` = '', `sDistribution` = '' WHERE `ident` IN ('%s');", date('ymd'), implode("','", $_POST['ident']));
  #debug($q, true);

  // run query
  $q = $db_sp->query($q);

  unset($q);
  // set ymd
  isset($_POST['ymd']) and $_GET['ymd'] = $_POST['ymd'];
}
unset($_POST);


// -7 days
$t_y_7 = date('Ymd', strtotime('-7 day', time()));
// default
$t_y_ymd = date('Ymd', strtotime('-1 day', time()));
// request
$t_c_ymd = ((isset($_GET['ymd']) and ctype_digit($_GET['ymd']) and strlen($_GET['ymd']) == 8 and $_GET['ymd'] >= $t_y_7)?$_GET['ymd']:$t_y_ymd);
// previous day
$t_yesterday = date('Ymd', strtotime('-1 day', strtotime($t_c_ymd)));
// next day
$t_tomorrow = date('Ymd', strtotime('+1 day', strtotime($t_c_ymd)));


// tpl
$l = array();
$l['http_autofull'] = HTTP_AUTOFULL;
$l['href_refresh'] = '<a href="'.INDEX.'">actualizer (F5)</a>';

$l['href_action'] = INDEX;
$l['input_submit'] = '<input type="hidden" name="do" value="reset" />';
$l['input_submit'] .= '<input type="hidden" name="ymd" value="'.$t_c_ymd.'" />';
$l['input_submit'] .= '<input type="submit" value="Relancer pour aujourd`hui" />';

// thead
$t_c_ymd > $t_y_7 and $l['href_prev_date'] = '&laquo; <a href="'.INDEX.'?ymd='.$t_yesterday.'">'.fix_strftime($t_yesterday, '%d %b').'</a>';
$l['href_next_date'] = '<a href="'.INDEX.'?ymd='.$t_tomorrow.'">'.fix_strftime($t_tomorrow, '%d %b').'</a> &raquo;';
$l['href_index'] = '<a href="'.INDEX.'">jour en cours</a>';
$t_y_ymd == $t_c_ymd and $l['href_next_date'] = '<a href="'.INDEX.'">actualizer (F5)</a>' and $l['href_index'] = '';
$l['currently_date'] = fix_strftime($t_c_ymd, '%d %B %Y');


// query
# obtenir la dernière date du passage du lancement de recup_dossier.php par un CRON ou une personne
$q = sprintf("SELECT `ident`
FROM `dossier`
WHERE `date` = '%d'
AND `sDistribution` NOT LIKE '%%VIDE%%'
AND `sDistribution` NOT LIKE '%%DOUBLON%%'
AND `sDistribution` NOT LIKE '%%0000-00-00%%'
AND `sDistribution` NOT LIKE '%%bldeveloppement%%'
AND `sDistribution` NOT LIKE '%%devisprox%%'
AND `sDistribution` NOT LIKE '%%exclusive%%'
AND `traitement` NOT LIKE '%%|%%'
/*AND `num` != 'Geditech'*/
ORDER BY `dateDistribution` DESC
LIMIT 1
;", substr($t_c_ymd, 2));

#debug($q, true);

// run query
$q = $db_sp->query($q);

// if results
if ((bool)$q->rowCount()) {
  $q = $q->fetch();

  $q1 = sprintf("SELECT
  `nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `anciennete_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `date_naissance_coemprunteur`, `profession_coemprunteur`, `anciennete_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `situation_famille`, `nombre_enfants`, `age_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `caf_parent`, `conge_dates`, `revenus_fonciers`, `pension_alimentaire_percue`, `APL`, `autres_revenus`, `nature_autres_revenus`, `Logement`, `loyer`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_rachete`, `total_solde_pret_immo_non_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_solde_pret_conso_non_rachete`, `total_mensuel_pret`, `montant_decouvert`, `montant_autres_dettes`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `bien_immo`, `Indivision`, `autres_biens`, `projet`, `montant_investissement`, `apport`, `montant_apport`, `motif`, `reex`, `moyen_connu`, `autres`, `commentaire`, `ip`,
  `ident`, `email`, `date`, `num`, /*`sDistribution`,*/ `dateDistribution`
  FROM `dossier`
  WHERE `date` = '%d'
  AND `ident` > '%d'
  AND `sDistribution` NOT LIKE '%%VIDE%%'
  AND `sDistribution` NOT LIKE '%%DOUBLON%%'
  AND `sDistribution` NOT LIKE '%%0000-00-00%%'
  AND `sDistribution` NOT LIKE '%%bldeveloppement%%'
  AND `sDistribution` NOT LIKE '%%devisprox%%'
  AND `sDistribution` NOT LIKE '%%exclusive%%'
  AND `traitement` NOT LIKE '%%|%%'
  ORDER BY `ident`
  ;", substr($t_c_ymd, 2), $q['ident']);
  #debug($q1, true);

  // run query
  $q1 = $db_sp->query($q1);
  // if results
  if ((bool)$q1->rowCount()) {
    while ($r = $q1->fetch()) {
      #debug($r);
      $_l = array();
      $_l['preview'] = '';

      /*
      $_l['preview'] = trim($r['sDistribution'], '}{');
      $_l['preview'] = explode('}{', $_l['preview']);
      $courtiers = array();
      foreach ($_l['preview'] as $a => $b) {
      list($a, $b) = explode(' ', $b, 2);
      $courtiers[$a] = str_pad($a, 3, '0', STR_PAD_LEFT).' '.$b;
    }
    unset($a, $b);
    ksort($courtiers);

    $_l['preview'] = implode("\n", $courtiers);
    $_l['preview'] = nl2br($_l['preview']);
    #$_l['preview'] = str_replace(array('<', '>', "'", '"'), array('&lt;', '&gt;', '&#39;', '&quot;'), $_l['preview']);

    $_l['preview'] = '<span class="tooltip" title="'.$_l['preview'].'">recup_dossier2009</span>';
    /**/

    $t = $r;
    unset($t['email'], $t['ident'], $t['email'], $t['date'], $t['num'], $t['dateDistribution']);
    $_l['preview'] = stripslashes(print_r($t, true));
    unset($t);
    $_l['preview'] = substr($_l['preview'], 7);
    $_l['preview'] = substr($_l['preview'], 0, -2);
    $_l['preview'] = trim($_l['preview'], "\n");
    #$_l['preview'] = str_replace(array('<', '>', "'", '"'), array('&lt;', '&gt;', '&#39;', '&quot;'), $_l['preview']);
    #$_l['preview'] = nl2br($_l['preview']);
    $_l['preview'] = str_replace("\n", ' ', $_l['preview']);
    $_l['preview'] = str_replace('"', '&quot;', $_l['preview']);
    //$_l['preview'] = str_replace('<br /><br />', '<br />', $_l['preview']);
    $_l['preview'] = '<span class="tooltip" title="'.$_l['preview'].'">aperçu</span>';
    $_l['ident'] = $r['ident'];
    $_l['email'] = $r['email'];
    $_l['date'] = $r['date'];
    $_l['num'] = $r['num'];
    $_l['preview'] = $_l['preview'];
    $_l['dateDistribution'] = $r['dateDistribution'];
    $_l['input_checkbox'] = sprintf('<input name="ident[]" value="%d" type="checkbox" title="case cochée = lead à relancer" />', $r['ident']);
    // append
    $l['tbody'][] = $_l;
    unset($_l);
  }
  unset($r);
}
else {
  $l['text_no_results'] = 'aucun résultat pour le jour sélétionnée.';
  unset($l['input_submit']);
}
// optimize
//is_resource($q1) and mysql_free_result($q1);
unset($q1);

}
// optimize
//is_resource($q) and mysql_free_result($q);
unset($q);

// parse
print $parser->parse('../tpl/apps_leads_invendus.tpl', $l);
unset($l);
unset($t_date);
// close db
//mysql_ping($db_rc) and mysql_close($db_rc);
unset($db_sp);
// ~EOF~
