<?php
// restrict acces
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44' || 'maxime45')) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit;
}

// only on bureau Cenon
//(isset($_SERVER['PHP_AUTH_PW']) and $_SERVER['PHP_AUTH_PW'] == 'gianni') and define('WGRSTUDIO', true);

# refresh
header('Refresh:1800;url='.basename(__file__));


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
/*
$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
mysql_select_db('rachatde');
mysql_ping($db_rc) or die('Not connected on RDC');
#$db_rc->query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;");
*/
include_once('../inc/db_rachatde.inc');

// reset
$requetes = array();
// get courtiers from DB
$q = "SELECT `idcli`, `login`, `requete` FROM `client` WHERE `login` != '' ORDER BY `login`";
// run query
$q = $db_rc->query($q);
// if results
if ((bool)$q->rowCount()) {
  // while
  while ($r = $q->fetch()) {
    $requetes[$r['login']] = $r['requete'];
  }
  unset($r);
}
//is_resource($q) and mysql_free_result($q);
unset($q);

// tpl
$l = array();
$l['http_autofull'] = HTTP_AUTOFULL;
$l['href_actualizer'] = '<a href="'.INDEX.'">actualizer (F5)</a>';

//query
$q = sprintf("SELECT
`d`.`ident` as `#`,
`d`.`nom_emprunteur`,
`d`.`prenom_emprunteur`,
`d`.`date_naissance_emprunteur`,
`d`.`profession_emprunteur`,
`d`.`anciennete_emprunteur`,
`d`.`type_contrat_emprunteur`,
`d`.`nom_coemprunteur`,
`d`.`prenom_coemprunteur`,
`d`.`date_naissance_coemprunteur`,
`d`.`profession_coemprunteur`,
`d`.`anciennete_coemprunteur`,
`d`.`type_contrat_coemprunteur`,
`d`.`adresse`,
`d`.`code_postal`,
`d`.`ville`,
`d`.`portable`,
`d`.`telephone`,
`d`.`email`,
`d`.`situation_famille`,
`d`.`nombre_enfants`,
`d`.`age_enfants`,
`d`.`Revenus_nets_imposables`,
`d`.`Revenus_nets_imposables2`,
`d`.`caf_parent`,
`d`.`revenus_fonciers`,
`d`.`pension_alimentaire_percue`,
`d`.`APL`,
`d`.`autres_revenus`,
`d`.`nature_autres_revenus`,
`d`.`Logement`,
`d`.`loyer`,
`d`.`pension_alimentaire_versee`,
`d`.`total_solde_pret_immo_rachete`,
`d`.`montant_mensualite_pret_immo`,
`d`.`total_solde_pret_conso_racheter`,
`d`.`total_mensuel_pret`,
`d`.`montant_decouvert`,
`d`.`montant_autres_dettes`,
`d`.`Nature_dettes`,
`d`.`rachat_credit`,
`d`.`bien_immo`,
`d`.`montant_investissement`,
`d`.`moyen_connu`,
`d`.`autres`,
CONCAT(`d`.`motif`, ' ', `d`.`commentaire`) as `commentaire`,
`d`.`date`,
REPLACE( REPLACE( IFNULL(`a`.`Url`, `d`.`num`) , 'www.', '') , 'http://', '') as `num`,
/*`d`.`num`,*/
`d`.`ip`,
`d`.`traitement`,
`d`.`dateDistribution`
FROM `dossier` `d`
LEFT JOIN `affiliers` `a` ON `a`.`num` = `d`.`num`
WHERE `d`.`date` >= '%d'
AND `d`.`email` LIKE '%%@%%.%%'
AND `d`.`sDistribution` NOT LIKE '%%VIDE%%'
AND `d`.`sDistribution` NOT LIKE '%%DOUBLON%%'
AND `d`.`sDistribution` NOT LIKE '%%0000-00-00%%'
AND `d`.`sDistribution` NOT LIKE '%%bldeveloppement%%'
AND `d`.`sDistribution` NOT LIKE '%%devisprox%%'
ORDER BY `d`.`ident` ASC
", date('ymd', strtotime('-0 day', time())));
#debug($q, true);
// run query
$q = $db_rc->query($q);

// if results
if ((bool)$q->rowCount()) {
  // while
  while ($r = $q->fetch()) {
    $r = array_map('fix_utf8_encode', $r);
    $r = array_map('_strtolower', $r);

    // fix
    switch (true):
      case strpos($r['situation_famille'], 'mari') !== false:
      $r['situation_famille'] .= ' à';
      break;
      case strpos($r['situation_famille'], 'pacs') !== false:
      $r['situation_famille'] .= ' a';
      break;
      default:
    endswitch;

    empty($r['nom_coemprunteur']) and $r['nom_coemprunteur'] = 'co-emprunteur non renseigné';

    $r[''] = '';

    // tpl
    $_l = array();

    # caption
    $_l['ident'] = $r['#'];
    $_l['num'] = $r['num'];
    $_l['date'] = fix_strftime('20'.trim(chunk_split($r['date'], 2, '-'), '-'));
    $_l['taux_endettement'] = 0;

    # emprunteur(s)
    $_l['e_nom_complet'] = fix_fullname($r['nom_emprunteur'], $r['prenom_emprunteur']);
    $_l['e_date_naissance'] = fix_strftime($r['date_naissance_emprunteur']);
    $r['date_naissance_emprunteur'] != '0000-00-00' and $_l['e_age'] = floor((time() - strtotime($r['date_naissance_emprunteur'])) / (60 * 60 * 24 * 365)).' ans';
    $_l['situation_famille'] = $r['situation_famille'].' <br />';
    $_l['c_nom_complet'] = strpos($r['nom_coemprunteur'], 'renseigné') === false?fix_fullname($r['nom_coemprunteur'], $r['prenom_coemprunteur']):$r['nom_coemprunteur'];
    $_l['c_date_naissance'] = fix_strftime($r['date_naissance_coemprunteur']);
    $r['date_naissance_coemprunteur'] != '0000-00-00' and $_l['c_age'] = floor((time() - strtotime($r['date_naissance_coemprunteur'])) / (60 * 60 * 24 * 365)).' ans';
    $_l['nombre_enfants'] = (int)$r['nombre_enfants'];
    $_l['age_enfants'] = $r['age_enfants'];

    # coordonnées
    !empty($r['bien_immo']) and $_l['bien_immo'] = $r['bien_immo'].' &euro;';
    $_l['logement'] = $r['Logement'];
    $_l['adresse'] = $r['adresse'];
    $_l['code_postal'] = $r['code_postal'];
    $_l['ville'] = $r['ville'];
    $_l['tel_fix'] = fix_prefix_tel($r['telephone']);
    !empty($r['portable']) and $_l['tel_gsm'] = '<br />'.fix_prefix_tel($r['portable']);
    $_l['email'] = $r['email'];

    # revenus
    $_l['e_rev'] = $r['Revenus_nets_imposables'].' &euro;';
    $_l['e_profession'] = $r['profession_emprunteur'];
    $_l['e_anciennete'] = $r['anciennete_emprunteur'];
    $_l['e_contrat'] = $r['type_contrat_emprunteur'];
    !empty($r['Revenus_nets_imposables2']) and $_l['c_rev'] = $r['Revenus_nets_imposables2'].' &euro;';
    $_l['c_profession'] = $r['profession_coemprunteur'];
    $_l['c_anciennete'] = $r['anciennete_coemprunteur'];
    $_l['c_contrat'] = $r['type_contrat_coemprunteur'];
    !empty($r['caf_parent']) and $_l['caf'] = $r['caf_parent'].' &euro;';
    !empty($r['APL']) and $_l['apl'] = $r['APL'].' &euro;';
    $_l['nature_autres_revenus'] = $r['nature_autres_revenus'];
    !empty($r['autres_revenus']) and $_l['autres_revenus'] = $r['autres_revenus'].' &euro;';
    !empty($r['revenus_fonciers']) and $_l['revenus_fonciers'] = $r['revenus_fonciers'].' &euro;';
    !empty($r['pension_alimentaire_percue']) and $_l['pension_alimentaire_percue'] = $r['pension_alimentaire_percue'].' &euro;';

    # dépenses
    $_l['loyer'] = $r['loyer'];
    $_l['pension_alimentaire_versee'] = $r['pension_alimentaire_versee'];

    # crédits
    !empty($r['total_mensuel_pret']) and $_l['cons_mens'] = $r['total_mensuel_pret'].' &euro;';
    !empty($r['total_solde_pret_conso_racheter']) and $_l['cons_crd'] = $r['total_solde_pret_conso_racheter'].' &euro;';
    !empty($r['montant_mensualite_pret_immo']) and $_l['immo_mens'] = $r['montant_mensualite_pret_immo'].' &euro;';
    !empty($r['total_solde_pret_immo_rachete']) and $_l['immo_crd'] = $r['total_solde_pret_immo_rachete'].' &euro;';
    $_l['nature_dettes'] = $r['Nature_dettes'];
    !empty($r['montant_autres_dettes']) and $_l['montant_autres_dettes'] = $r['montant_autres_dettes'].' &euro;';
    !empty($r['montant_decouvert']) and $_l['montant_decouvert'] = $r['montant_decouvert'].' &euro;';

    # autres infos
    $_l['moyen_connu'] = $r['moyen_connu'];
    $_l['autres'] = $r['autres'];
    $_l['rachat_credit'] = $r['rachat_credit'];
    !empty($r['montant_investissement']) and $_l['montant_investissement'] = $r['montant_investissement'];

    # actions
    $_l['href_sale'] = '';
    $_l['href_sale'] .= '<a href="javascript:void(0);" title="nouvodepart2">nouvodepart</a>';
    $_l['href_sale'] .= '<a href="javascript:void(0);" title="tousnoscredits5">tousnoscredits</a>';
    $_l['href_sale'] .= '<a href="javascript:void(0);" title="impact1">impact</a>';
    $_l['href_sale'] .= '<a href="javascript:void(0);" title="prosante_2">prosante</a>';
    $_l['href_sale'] .= '<a href="javascript:void(0);" title="horizoncons55">horizon</a>';
    $_l['href_sale'] .= '<a href="javascript:void(0);" title="devisprox">devisprox</a>';
    $_l['href_sale'] .= '<a href="javascript:void(0);" title="placedesleads">placedesleads</a>';
    $_l['href_sale'] .= '';
    #$_l['href_sale'] .= '';

    #$_l[''] = $r[''];

    # totaux
    $_l['total_revenus'] = ($r['Revenus_nets_imposables'] + $r['Revenus_nets_imposables2'] + $r['autres_revenus'] + $r['caf_parent'] + $r['APL'] + $r['revenus_fonciers']);
    $_l['total_depenses'] = ($r['loyer'] + $r['pension_alimentaire_versee']);
    $_l['total_crd'] = ($r['total_solde_pret_conso_racheter'] + $r['total_solde_pret_immo_rachete']);
    $_l['total_mens'] = ($r['total_mensuel_pret'] + $r['montant_mensualite_pret_immo']);

    // total_depenses * 100 / total_revenus
    $_l['formule_taux_endettement'] = sprintf('(parseInt(%s) + parseInt(%s) + parseInt(%s) + parseInt(%s)) * 100 / (parseInt(%s) + parseInt(%s) + parseInt(%s) + parseInt(%s) + parseInt(%s) + parseInt(%s))', // formule
    (int)$r['loyer'], (int)$r['pension_alimentaire_versee'], (int)$r['total_mensuel_pret'], (int)$r['montant_mensualite_pret_immo'], // depenses
    (int)$r['Revenus_nets_imposables'], (int)$r['Revenus_nets_imposables2'], (int)$r['autres_revenus'], (int)$r['caf_parent'], (int)$r['APL'], (int)$r['revenus_fonciers'] // revenus
  );

  # commentaires
  $_l['commentaires'] = $r['commentaire'];
  $_l['ip'] = $r['ip'];
  #$_l[''] = $r[''];

  // append
  $l['leads'][$r['#']] = $_l;
  unset($_l);

  // order desc
  krsort($l['leads']) or debug("Imposible de changer d'ordre");
}
unset($r);
}

// optimize
//is_resource($q) and mysql_free_result($q);
unset($q);

// parse
print $parser->parse('../tpl/apps_stats_ventes2.tpl', $l);
unset($l);

// close db
//mysql_ping($db_rc) and mysql_close($db_rc);
unset($db_rc);
// ~EOF~
