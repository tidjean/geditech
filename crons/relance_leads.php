<?php
// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// fix
define('HTTP_HOST', 'www.geditech.com');

// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');
//include_once ('../inc/config.inc');
include_once ('../inc/db_sqlprive.inc');


// connect to db rachatdecredit.org
//$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
//mysql_select_db('rachatde', $db_rc) or die(mysql_error($db_rc));
//mysql_ping($db_rc) or die('Not connected on RDC');
//mysql_query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;", $db_rc);
//include_once('../inc/db_rachatde.inc');

// obtiens tous les leads du jour
$q = ("SELECT
`ident`,
`nom_emprunteur`,
`prenom_emprunteur`,
`email`,
`total_solde_pret_conso_racheter`,
`montant_autres_dettes`,
`moyen_connu`,
`autres`,
`Revenus_nets_imposables`,
`Revenus_nets_imposables2`,
`total_solde_pret_immo_rachete`,
`total_solde_pret_conso_racheter`,
`code_postal`,
`total_mensuel_pret`
FROM `dossier`
WHERE `date` < DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 15 DAY), '%y%m%d')
AND `date` >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 150 DAY), '%y%m%d')
AND `sDistribution` != '' /* parce que il doit etre deja envoye */
AND `email` LIKE '%@%.%'
GROUP BY `email`
ORDER BY `ident`
"); // query

// query
$q = $db_sp->query($q);

// results
if ((bool)$q->rowCount()) {

  # limit
  $l = 100;

  // while
  while ($t = $q->fetch()) {
    // double stripslashes
    $t = array_map('stripslashes', $t);
    $t = array_map('stripslashes', $t);

    debug('<br />#'.__line__.' - '.$t['email']);

    // check if already account
    $q1 = sprintf("SELECT `id` FROM `demandeurs` WHERE `email` = '%s' LIMIT 1;", $t['email']);
    // query
    $q1 = $db_sp->query($q1);
    // results
    if ((bool)$q1->rowCount()) {
      // optimise
      //is_resource($q1) and mysql_free_result($q1);
      unset($q1);
      // skip this $t
      continue;
    }

    // optimise
    //is_resource($q1) and mysql_free_result($q1);
    unset($q1);
    /**
    * ROUAIX
    **/
   
    $_txt_filtres = array();

    # filtre 1
  if (!(bool)abs((int)$t['total_solde_pret_conso_racheter']) /* and !(bool)abs((int)$t['montant_autres_dettes'])*/ ) {
    $_txt_filtres[] = "solde prêt consomation et/ou montant des autres dêttes inférieures au plafonds requis";
  }

  # filtre 2
  if ($t['moyen_connu'] == 'oui') {
    $_txt_filtres[] = "malheureusement on accepte pas les dossiers dont le demandeur est FICP";
  }

  # filtre 3
  if (strtolower($t['autres']) == 'oui') {
    $_txt_filtres[] = "malheureusement on accepte pas les dossiers dont le demandeur est interdit bancaire";
  }

  # filtre 4
  $t['Revenus_nets_imposables'] = preg_replace("/\D+/", '', (string )$t['Revenus_nets_imposables']);
  $t['Revenus_nets_imposables2'] = preg_replace("/\D+/", '', (string )$t['Revenus_nets_imposables2']);
  if (((int)$t['Revenus_nets_imposables'] + (int)$t['Revenus_nets_imposables2']) <= 1300) {
    $_txt_filtres[] = "vos revenus doivent être plus importants";
  }

  # filtre 5
  $t['total_solde_pret_immo_rachete'] = preg_replace("/\D+/", '', $t['total_solde_pret_immo_rachete']);
  $t['total_solde_pret_conso_racheter'] = preg_replace("/\D+/", '', $t['total_solde_pret_conso_racheter']);
  $t['montant_autres_dettes'] = preg_replace("/\D+/", '', $t['montant_autres_dettes']);
  if ((int)$t['total_solde_pret_immo_rachete'] + (int)$t['total_solde_pret_conso_racheter'] /* + (int)$t['montant_autres_dettes']*/ < 20000) {
    $_txt_filtres[] = "le capital restant dûs a racheter est insuffisant";
  }

  # filtre 6
  $t['code_postal'] = preg_replace("/\D+/", '', $t['code_postal']);
  empty($t['code_postal']) and $t['code_postal'] = '92000';
  !empty($t['code_postal']) and $t['code_postal'] = str_pad($t['code_postal'], 5, '0', STR_PAD_LEFT);
  if (in_array((int)substr($t['code_postal'], 0, 2), array(99, 97))) {
    $_txt_filtres[] = "on opére pas dans les départements 99 et le 97";
  }

  # filtre 7
  $t['total_mensuel_pret'] = preg_replace("/\D+/", '', $t['total_mensuel_pret']);
  $t['total_solde_pret_conso_racheter'] = preg_replace("/\D+/", '', $t['total_solde_pret_conso_racheter']);
  if (abs((int)$t['total_mensuel_pret']) <= 2 or abs((int)$t['total_solde_pret_conso_racheter']) <= 2) {
    $_txt_filtres[] = "on ne fais pas de rénégociation de crédit";
  }

  # filtre 8
  if ((int)$t['total_mensuel_pret'] + (int)$t['total_solde_pret_conso_racheter'] < 6000) {
    $_txt_filtres[] = "le solde total de votre prêt conso a racheter est insuffisant";
  }

  // if all filters passed
  if (!(bool)count($_txt_filtres)) {
    unset($_txt_filtres);
    // skip this $t
    continue;
  }

  // check if already exists in leads_courtier
  $q1 = sprintf("SELECT `id`
  FROM `leads_courtiers`
  WHERE `code_courtier` IN ('rouaix')
  AND DATE_FORMAT(`transmis_le`, '%%Y-%%m-%%d') >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)
  AND `email` = '%s'
  AND `info` NOT LIKE '%%succes : ok%%'
  AND `info` NOT LIKE '%%echec : doublon %%'
  LIMIT 1
  ", $t['email']);

  // query
  $q1 = $db_sp->query($q1);
  // results
  if ((bool)$q1->rowCount()) {
    //is_resource($q1) and mysql_free_result($q1);
    unset($q1);
    // skip this $t
    continue;
  }

  // optimise
  //is_resource($q1) and mysql_free_result($q1);
  unset($q1);

  /**
  * ### ROUAIX
  **/

  // load class
  class_exists('Mailer', false) or include_once ('../inc/lib.mailer.inc');

  // all fields to lower case
  $t = array_map('strtolower', $t);

  // set account password
  $t['password'] = uniqueID(null, 8);

  $_mail_body = "Bonjour !\n\nEn l'etat votre demande de Rachat de crédit ne peut etre accepté, veuillez la completer en ligne, un compte a votre nom viens d'être crée, \nayant pour identifiant cette adresse mail {{email}} et le mot de passe suivant : {{password}}\nPour accéder a ce compte veuillez vous rendre sur : {{http_autofull}}\n\nCordialement\n\nP.S. : Veuillez ne pas répondre à cet email car les messages reçus à cette adresse ne sont pas lus.";
  $_mail_body = str_replace('{{email}}', $t['email'], $_mail_body);
  $_mail_body = str_replace('{{password}}', $t['password'], $_mail_body);
  //$_mail_body = str_replace('{{http_autofull}}', 'http://www.geditech.com/', $_mail_body);
  $link_min_form='http://www.geditech.com/mon-formulaire.html?email='.$t['email'].'&password='.$t['password'];
    $_mail_body = str_replace('{{http_autofull}}', $link_min_form, $_mail_body);
    #$_mail_body = str_replace('{{reason}}', implode("\n", $_txt_filtres), $_mail_body);
    $_mail_body = nl2br($_mail_body);
    // mailer
    $mail_p = new Mailer();
    $mail_p->IsHTML();
    $mail_p->SetFrom('noreply@geditech.com', 'Site GEDITECH'); // expediteur
    $mail_p->AddTo($t['email'], fix_fullname($t['nom_emprunteur'], $t['prenom_emprunteur']));
    #$mail_p->AddBCC(WGR_MAIL);
    $mail_p->setSubject('Votre compte de rachat de crédit: demande a compléter'); // subject - Identifiants de connexion
    $mail_p->MsgHTML($_mail_body); // body content
  //    echo $mail_p;
    //echo $_mail_body;
    if ($mail_p->Send()) {
      // real escape string
      $t = array_map('helper_mysql_real_escape_string', $t);

      // insert
      $q1 = sprintf("INSERT HIGH_PRIORITY INTO `demandeurs` (`uuid`, `fullname`, `email`, `password`, `created_on`) VALUES ('%s', '%s:%s', '%s', '%s', NOW()) ON DUPLICATE KEY UPDATE `password` = '%5\$s';", $t['password'], $t['nom_emprunteur'], $t['prenom_emprunteur'], $t['email'], strrev($t['password']));
      $db_sp->query($q1);
      unset($q1);
    }
    //echo $mail_p;
  //  echo $_mail_body;
    #$_content .= $mail_p->getLog();
    unset($mail_p);
    unset($_mail_body);
    debug(' - ok');

    # limit
    if (--$l <= 0) {
      break;
    }

  }
  unset($t);
  debug('<br />');
}
//is_resource($q) and mysql_free_result($q);
unset($q);

// close connection with db
//mysql_ping($db_rc) and mysql_close($db_rc);
//unset($db_rc);

// close connection with db
//mysql_ping($db) and mysql_close($db);
unset($db_sp);

print (basename(__file__).' - Done !!!');
// -- EOF --
