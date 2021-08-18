<?php
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'Maxime4422')) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit;
}

//try {
  // On se connecte à MySQL
  /*
  $db_sp = new PDO('mysql:host=sqlprive-rm319-001.privatesql;dbname=geditech;charset=utf8', 'geditech', 'Pthsknum24', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (Exception $e) {
// En cas d'erreur, on affiche un message et on arrête tout
die('Erreur : ' . $e->getMessage());
}
*/
include_once('../inc/db_sqlprive.inc'); //$db_sp

/*
try {
// On se connecte à MySQL
$db_rc = new PDO('mysql:host=mysql4.60gp;dbname=rachatde;charset=utf8', 'rachatde', 'bgHtzes45', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (Exception $e) {
// En cas d'erreur, on affiche un message et on arrête tout
die('Erreur : ' . $e->getMessage());
}
*/

if ($_POST['date'] != date('ymd')) {
  $_POST['date'] = date('ymd');
}
$req = $db_sp->prepare('INSERT INTO dossier (nom_emprunteur, prenom_emprunteur, date_naissance_emprunteur, profession_emprunteur, anciennete_emprunteur, type_contrat_emprunteur, nom_coemprunteur, prenom_coemprunteur, date_naissance_coemprunteur, profession_coemprunteur, anciennete_coemprunteur, type_contrat_coemprunteur, adresse, code_postal, ville, portable, telephone, email, situation_famille, nombre_enfants, age_enfants, Revenus_nets_imposables, Revenus_nets_imposables2, caf_parent, conge_dates, revenus_fonciers, pension_alimentaire_percue, APL, autres_revenus, nature_autres_revenus, Logement, loyer, hebergement, pension_alimentaire_versee, age_enfants_concernes, total_solde_pret_immo_rachete, total_solde_pret_immo_non_rachete, montant_mensualite_pret_immo, total_solde_pret_conso_non_rachete, total_solde_pret_conso_racheter, total_mensuel_pret, montant_decouvert, montant_autres_dettes, Nature_dettes, retard_echeance_credits, rachat_credit, bien_immo, Indivision, autres_biens, projet, montant_investissement, apport, montant_apport, motif, reex, moyen_connu, autres, commentaire, date, num, statut, ip) VALUES(:nom, :prenom, :dob, :profession, :anciennete, :contrat, :nomco, :prenomco, :dobco, :professionco, :ancienneteco, :contratco, :adresse, :cp, :ville, :portable, :telephone, :email, :sitfamiliale, :nbrEnfant, :ageEnfant, :revenus,  :revenusco, :caf, :conge, :revenusFonciers, :alimentaire, :apl, :autreRevenus, :nAutreRevenus, :logement, :loyer, :hebergement, :pensionAlim, :ageEnfantConcernes, :pretImmoRachete, :pretImmoNonRachete, :mensPretImmo, :pretConsoNonRachete, :pretConsoRachete, :mensPretConso, :decouvert, :dettes, :natureDettes, :retardcredits, :rachatCredit, :bienImmo, :indivision, :autreBien, :projet, :investissement, :apport, :montantApport, :motif, :reex, :moyenConnu, :autres, :commentaire, :date, :num, :statut, :ip )');

$req->execute(array(
  'nom' => $_POST['nom'],
  'prenom' => $_POST['prenom'],
  'dob' => $_POST['dob'],
  'profession' => $_POST['profession'],
  'anciennete' => $_POST['anciennete'],
  'contrat' => $_POST['contrat'],
  'nomco' => $_POST['nomco'],
  'prenomco' => $_POST['prenomco'],
  'dobco' => $_POST['dobco'],
  'professionco' => $_POST['professionco'],
  'ancienneteco' => $_POST['ancienneteco'],
  'contratco' => $_POST['contratco'],
  'adresse' => $_POST['adresse'],
  'cp' => $_POST['cp'],
  'ville' => $_POST['ville'],
  'portable' => $_POST['portable'],
  'telephone' => $_POST['telephone'],
  'email' => $_POST['email'],
  'sitfamiliale' => $_POST['sitfamiliale'],
  'nbrEnfant' => $_POST['nbrEnfant'],
  'ageEnfant' => $_POST['ageEnfant'],
  'revenus' => $_POST['revenus'],
  'revenusco' => $_POST['revenusco'],
  'caf' => $_POST['caf'],
  'conge' => $_POST['conge'],
  'revenusFonciers' => $_POST['revenusFonciers'],
  'alimentaire' => $_POST['alimentaire'],
  'apl' => $_POST['apl'],
  'autreRevenus' => $_POST['autreRevenus'],
  'nAutreRevenus' => $_POST['nAutreRevenus'],
  'logement' => $_POST['logement'],
  'loyer' => $_POST['loyer'],
  'hebergement' => $_POST['hebergement'],
  'pensionAlim' => $_POST['pensionAlim'],
  'ageEnfantConcernes' => $_POST['ageEnfantConcernes'],
  'pretImmoRachete' => $_POST['pretImmoRachete'],
  'pretImmoNonRachete' => $_POST['pretImmoNonRachete'],
  'mensPretImmo' => $_POST['mensPretImmo'],
  'pretConsoRachete' => $_POST['pretConsoRachete'],
  'pretConsoNonRachete' => $_POST['pretConsoNonRachete'],
  'mensPretConso' => $_POST['mensPretConso'],
  'decouvert' => $_POST['decouvert'],
  'dettes' => $_POST['dettes'],
  'natureDettes' => $_POST['natureDettes'],
  'retardcredits' => $_POST['retardcredits'],
  'rachatCredit' => $_POST['rachatCredit'],
  'bienImmo' => $_POST['bienImmo'],
  'indivision' => $_POST['indivision'],
  'autreBien' => $_POST['autreBien'],
  'projet' => $_POST['projet'],
  'investissement' => $_POST['investissement'],
  'apport' => $_POST['apport'],
  'montantApport' => $_POST['montantApport'],
  'motif' => $_POST['motif'],
  'reex' => $_POST['reex'],
  'moyenConnu' => $_POST['moyenConnu'],
  'autres' => $_POST['autres'],
  'commentaire' => $_POST['commentaire'],
  'date' => $_POST['date'],
  'num' => $_POST['num'],
  'statut' => $_POST['statut'],
  'ip' => $_POST['ip']
));

$count_req = $req->rowCount();
if ($count_req != 0) {
  $message = "Insertion effectué dans la table dossier";
  $req_del_leads = $db_sp->prepare('DELETE FROM dossier WHERE ident = :ident ');
  $req_del_leads->execute(array('ident' => $_POST['ident']));
  $count_leads = $req_del_leads->rowCount();
  $req_del_leads->closeCursor(); // Termine le traitement de la requête
  if ($count_leads != 0) {
    $message_del_leads = "La ligne du leads " . $_POST['ident'] . " a été suprimé dans la table dossier ";
  } else {
    $message_del_leads = "La ligne du leads " . $_POST['ident'] . " n'a pas pu etre suprimé dans la table dossier car aucune correspondance n'a été trouvée avec ident";
  }
} else {
  $message = "Auncun insertiopn effectué dans la table dossier";
}
$req->closeCursor(); // Termine le traitement de la requête
//supprime la lignes de sc_leads_processed
$req_del_proc = $db_sp->prepare('DELETE FROM sc_leads_processed WHERE ident = :ident ');
$req_del_proc->execute(array('ident' => $_POST['ident']));
$count_proc = $req_del_proc->rowCount();
$req_del_proc->closeCursor(); // Termine le traitement de la requête

if ($count_proc != 0) {
  $message_del_proc = "La ligne du leads " . $_POST['ident'] . " a été suprimé dans la table sc_leads_processed ";
} else {
  $message_del_proc = "La ligne du leads " . $_POST['ident'] . " n'a pas pu etre suprimé dans la table sc_leads_processed car ident n'a pas trouvé de corespondance ";
}
//supprime les lignes de sc_leads_courtiers
$req_del_lc = $db_sp->prepare('DELETE FROM leads_courtiers WHERE id_devis = :ident ');
$req_del_lc->execute(array('ident' => $_POST['ident']));
$count_lc = $req_del_lc->rowCount();
$req_del_lc->closeCursor(); // Termine le traitement de la requête

if ($count_lc != 0) {
  $message_del_lc = $count_lc . " ligne du leads " . $_POST['ident'] . " a été suprimé de la table leads_courtiers ";
} else {
  $message_del_lc = "Aucune supression a eu lieu dans la table leads_courtiers pour le leads  " . $_POST['ident'] . " car ident n'a pas trouvé de corespondance à id_devis";
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="description" content="" />
  <meta name="keywords" lang="fr" content="" />
  <meta name="author" content="MarcR" />
  <title>modification leads</title>
  <!------------------------ CSS--------------------------------->
  <link rel="stylesheet" href="../assets/cssPageModifier/font-awesome.min.css"/>
  <link href="../assets/cssPageModifier/bootstrap.min.css" media="all" rel="stylesheet" type="text/css"/>
  <!-- Style commun a toutes les pages -->
  <link href="../assets/cssPageModifier/style.css" media="all" rel="stylesheet" type="text/css"/>
  <!-- Style perso a chaque page -->
</head>
<section>
  <div class="container">
    <h1><?php echo $message ?></h1>
    <p><?php echo $message_del_leads; ?></p>
    <p><?php echo $message_del_proc; ?> </p>
    <p><?php echo $message_del_lc; ?> </p>
    <a href="http://www.geditech.com/script_courtier/webservice.php">Excution du web service</a>
    <br>
    <a href="http://www.geditech.com/apps/stats_ventes.php">Retour à stats ventes</a>
  </div>
</section>
