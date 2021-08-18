<?php
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'Maxime4422')) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit;
}
/*
try {
// On se connecte à MySQL
$db_sp = new PDO('mysql:host=sqlprive-rm319-001.privatesql;dbname=geditech;charset=utf8', 'geditech', 'Pthsknum24', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (Exception $e) {
// En cas d'erreur, on affiche un message et on arrête tout
die('Erreur : ' . $e->getMessage());
}
*/
include_once('../inc/db_sqlprive.inc'); //db_sp

if ($_POST['date'] != date('Y-m-d')) {
  $_POST['date'] = date('Y-m-d');
}
//Requette modification du lead
$req = $db_sp->prepare('UPDATE sc_leads_4sale SET  e_nom =  :e_nom, e_prenom=  :e_prenom, e_dob =  :e_dob, e_profession =  :e_profession, e_anciennete =  :e_anciennete, e_contrat=  :e_contrat, e_revenus =  :e_revenus, c_nom=  :c_nom, c_prenom=  :c_prenom, c_dob=  :c_dob, c_profession=  :c_profession, c_anciennete=  :c_anciennete, c_contrat=  :c_contrat, c_revenus=  :c_revenus, adresse=  :adresse, cp=  :cp, ville=  :ville, tel_gsm=  :tel_gsm, tel_fix=  :tel_fix, email=  :email, etat_civil=  :etat_civil, nb_enf = :nb_enf, age_enf = :age_enf, rev_fonciers = :rev_fonciers, rev_caf = :rev_caf, rev_apl = :rev_apl, rev_pens_alim = :rev_pens_alim, rev_autre = :rev_autre, rev_autre_nature = :rev_autre_nature, logement = :logement, valeur_immo = :valeur_immo,
  loyer = :loyer, dep_pens_alim=  :dep_pens_alim, immo_crd=  :immo_crd, immo_mens=  :immo_mens, conso_crd=  :conso_crd, conso_mens=  :conso_mens, dettes_banque=  :dettes_banque, dettes_autres=  :dettes_autres, dettes_nature=  :dettes_nature, tresorerie=  :tresorerie, rac_effectue=  :rac_effectue, ficp=  :ficp, ib=  :ib, commentaires=  :commentaires, date=  :date, ip=  :ip, site_provenance=  :site_provenance, created_on=  :created_on, max_sales=  :max_sales, total_sales=  :total_sales, exclusif=  :exclusif, id_courtier_exclusif=  :id_courtier_exclusif, total_points=  :total_points WHERE ident = :ident');

  $req->execute(array(
    'ident' => $_POST['ident'],
    'e_nom' => $_POST['nom'],
    'e_prenom' => $_POST['prenom'],
    'e_dob' => $_POST['dob'],
    'e_profession' => $_POST['profession'],
    'e_anciennete' => $_POST['anciennete'],
    'e_contrat' => $_POST['contrat'],
    'e_revenus' => $_POST['revenus'],
    'c_nom' => $_POST['nomco'],
    'c_prenom' => $_POST['prenomco'],
    'c_dob' => $_POST['dobco'],
    'c_profession' => $_POST['professionco'],
    'c_anciennete' => $_POST['ancienneteco'],
    'c_contrat' => $_POST['contratco'],
    'c_revenus' => $_POST['revenusco'],
    'adresse' => $_POST['adresse'],
    'cp' => $_POST['cp'],
    'ville' => $_POST['ville'],
    'tel_gsm' => $_POST['portable'],
    'tel_fix' => $_POST['telephone'],
    'email' => $_POST['email'],
    'etat_civil' => $_POST['etatCivil'],
    'nb_enf' => $_POST['nbrEnfant'],
    'age_enf' => $_POST['ageEnfant'],
    'rev_fonciers' => $_POST['revenusFonciers'],
    'rev_caf' => $_POST['caf'],
    'rev_apl' => $_POST['apl'],
    'rev_pens_alim' => $_POST['alimentaire'],
    'rev_autre' => $_POST['autreRevenus'],
    'rev_autre_nature' => $_POST['nAutreRevenus'],
    'logement' => $_POST['logement'],
    'valeur_immo' => $_POST['bienImmo'],
    'loyer' => $_POST['loyer'],
    'dep_pens_alim' => $_POST['pensionAlim'],
    'immo_crd' => $_POST['pretImmoRachete'],
    'immo_mens' => $_POST['mensPretImmo'],
    'conso_crd' => $_POST['pretConsoRachete'],
    'conso_mens' => $_POST['mensPretConso'],
    'dettes_banque' => $_POST['mensPretConso'],
    'dettes_autres' => $_POST['dettes'],
    'dettes_nature' => $_POST['natureDette'],
    'tresorerie' => $_POST['tresorerie'],
    'rac_effectue' => $_POST['racEffectue'],
    'ficp' => $_POST['ficp'],
    'ib' => $_POST['ib'],
    'commentaires' => $_POST['commentaire'],
    'date' => $_POST['date'],
    'ip' => $_POST['ip'],
    'site_provenance' => $_POST['siteProvenance'],
    'created_on' => $_POST['createdOn'],
    'max_sales' => $_POST['maxSales'],
    'total_sales' => $_POST['totalSales'],
    'exclusif' => $_POST['exclusif'],
    'id_courtier_exclusif' => $_POST['idCourtier'],
    'total_points' => $_POST['totalPoints']
  ));
    
    
  
    
    
  $count_req = $req->rowCount();
  if ($count_req != 0) {
    $message = "Modification effectué dans la table sc_lead_4sale";
  } else {
    $message = "Auncun modification effectué dans la table sc_lead_4sale";
  }
  $req->closeCursor(); // Termine le traitement de la requête
  //Requete qui recupere id du lead
  
  // table dossier
  //ident	nom_emprunteur	prenom_emprunteur	date_naissance_emprunteur	profession_emprunteur	anciennete_emprunteur	type_contrat_emprunteur	nom_coemprunteur	prenom_coemprunteur	date_naissance_coemprunteur	profession_coemprunteur	anciennete_coemprunteur	type_contrat_coemprunteur	adresse	code_postal	ville	portable	telephone	email	situation_famille	nombre_enfants	age_enfants	Revenus_nets_imposables	Revenus_nets_imposables2	total_allocations_per鐄es	caf_parent	conge_dates	revenus_fonciers	pension_alimentaire_percue	APL	autres_revenus	nature_autres_revenus	Logement	loyer	hebergement	pension_alimentaire_versee	age_enfants_concernes	total_solde_pret_immo_rachete	total_solde_pret_immo_non_rachete	montant_mensualite_pret_immo	total_solde_pret_conso_racheter	total_solde_pret_conso_non_rachete	total_mensuel_pret	montant_decouvert	montant_autres_dettes	Nature_dettes	retard_echeance_credits	rachat_credit	bien_immo	Indivision	autres_biens	projet	montant_investissement	apport	montant_apport	motif	reex	moyen_connu	autres	commentaire	date	num	statut	ip	traitement	pass	bDistribue	sDistribution	dateDistribution


//$req = "INSERT INTO dossier (`nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `profession_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `autres_revenus`, `Logement`, `loyer`, `pension_alimentaire_versee`, `total_solde_pret_immo_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_mensuel_pret`, `bien_immo`, `montant_investissement`, `reex`, `moyen_connu`, `autres`, `commentaire`, `date`, `num`, `ip`) VALUES (:nom_emprunteur, :prenom_emprunteur, :date_naissance_emprunteur, :profession_emprunteur, :type_contrat_emprunteur,:nom_coemprunteur, :prenom_coemprunteur, :profession_coemprunteur, :type_contrat_coemprunteur, :adresse, :code_postal, :ville, :portable, :telephone, :email, :situation_famille, :nombre_enfants, :Revenus_nets_imposables, :Revenus_nets_imposables2, :autres_revenus, :Logement, :loyer, :pension_alimentaire_versee, :total_solde_pret_immo_rachete, :montant_mensualite_pret_immo, :total_solde_pret_conso_racheter, :total_mensuel_pret, :bien_immo, :montant_investissement, :reex, :moyen_connu, :autres, :commentaire, :date, :num, :ip);";

  
  //  $req3 = $db_sp->prepare('UPDATE dossier SET  e_nom =  :e_nom, e_prenom=  :e_prenom, e_dob =  :e_dob, e_profession =  :e_profession, e_anciennete =  :e_anciennete, e_contrat=  :e_contrat, e_revenus =  :e_revenus, c_nom=  :c_nom, c_prenom=  :c_prenom, c_dob=  :c_dob, c_profession=  :c_profession, c_anciennete=  :c_anciennete, c_contrat=  :c_contrat, c_revenus=  :c_revenus, adresse=  :adresse, cp=  :cp, ville=  :ville, tel_gsm=  :tel_gsm, tel_fix=  :tel_fix, email=  :email, etat_civil=  :etat_civil, nb_enf = :nb_enf, age_enf = :age_enf, rev_fonciers = :rev_fonciers, rev_caf = :rev_caf, rev_apl = :rev_apl, rev_pens_alim = :rev_pens_alim, rev_autre = :rev_autre, rev_autre_nature = :rev_autre_nature, logement = :logement, valeur_immo = :valeur_immo,
  //loyer = :loyer, dep_pens_alim=  :dep_pens_alim, immo_crd=  :immo_crd, immo_mens=  :immo_mens, conso_crd=  :conso_crd, conso_mens=  :conso_mens, dettes_banque=  :dettes_banque, dettes_autres=  :dettes_autres, dettes_nature=  :dettes_nature, tresorerie=  :tresorerie, rac_effectue=  :rac_effectue, ficp=  :ficp, ib=  :ib, commentaires=  :commentaires, date=  :date, ip=  :ip, site_provenance=  :site_provenance, created_on=  :created_on WHERE ident = :ident');
  
  
  
  
  //$req = $bdd_sql_prive->prepare($req);
//            
//			$req->execute(array(
//				'nom_emprunteur' => $nom,
//				'prenom_emprunteur' => $prenom,
//				'date_naissance_emprunteur' => $emprunteur_date_naissance,
//				'profession_emprunteur' => $emprunteur_profession,
//				'type_contrat_emprunteur' => $emprunteur_profession,
//				'nom_coemprunteur' => $nomco,
//				'prenom_coemprunteur' => $prenomco,
//				'profession_coemprunteur' => $coemprunteur_profession,
//				'type_contrat_coemprunteur' => $coemprunteur_profession,
//				'adresse' => $adresse,
//				'code_postal' => $code_postal,
//				'ville' => $ville,
//				'portable' => $telephone_gsm,
//				'telephone' => $telephone_fix,
//				'email' => $courriel,
//				'situation_famille' => $situationM,
//				'nombre_enfants' => $nbrenfant,
//				'Revenus_nets_imposables' => $revenus,
//				'Revenus_nets_imposables2' => $revenusco,
//				'autres_revenus' => $autres_revenus,
//				'Logement' => $statut,
//				'loyer' => $montant_loyer,
//				'pension_alimentaire_versee' => $nbcredit,
//				'total_solde_pret_immo_rachete' => $immo_restant,
//				'montant_mensualite_pret_immo' => $immo_mois,
//				'total_solde_pret_conso_racheter' => $conso_restant,
//				'total_mensuel_pret' => $conso_mois,
//				'bien_immo' => $valeur_bien_immobilier,
//				'montant_investissement' => $tresorerie,
//				'reex' => 'oui',
//				'moyen_connu' => $ficp,
//				'autres' => $ficp,
//				'commentaire' => $commentaire,
//				'date' => date('ymd'),
//				'num' => $nabi,
//				'ip' => $_SERVER['REMOTE_ADDR']
//			));
            
  
  
  
  

 // $req3->execute(array(
//    'ident' => $_POST['ident'],
//    'e_nom' => $_POST['nom'],
//    'e_prenom' => $_POST['prenom'],
//    'e_dob' => $_POST['dob'],
//    'e_profession' => $_POST['profession'],
//    'e_anciennete' => $_POST['anciennete'],
//    'e_contrat' => $_POST['contrat'],
//    'e_revenus' => $_POST['revenus'],
//    'c_nom' => $_POST['nomco'],
//    'c_prenom' => $_POST['prenomco'],
//    'c_dob' => $_POST['dobco'],
//    'c_profession' => $_POST['professionco'],
//    'c_anciennete' => $_POST['ancienneteco'],
//    'c_contrat' => $_POST['contratco'],
//    'c_revenus' => $_POST['revenusco'],
//    'adresse' => $_POST['adresse'],
//    'cp' => $_POST['cp'],
//    'ville' => $_POST['ville'],
//    'tel_gsm' => $_POST['portable'],
//    'tel_fix' => $_POST['telephone'],
//    'email' => $_POST['email'],
//    'etat_civil' => $_POST['etatCivil'],
//    'nb_enf' => $_POST['nbrEnfant'],
//    'age_enf' => $_POST['ageEnfant'],
//    'rev_fonciers' => $_POST['revenusFonciers'],
//    'rev_caf' => $_POST['caf'],
//    'rev_apl' => $_POST['apl'],
//    'rev_pens_alim' => $_POST['alimentaire'],
//    'rev_autre' => $_POST['autreRevenus'],
//    'rev_autre_nature' => $_POST['nAutreRevenus'],
//    'logement' => $_POST['logement'],
//    'valeur_immo' => $_POST['bienImmo'],
//    'loyer' => $_POST['loyer'],
//    'dep_pens_alim' => $_POST['pensionAlim'],
//    'immo_crd' => $_POST['pretImmoRachete'],
//    'immo_mens' => $_POST['mensPretImmo'],
//    'conso_crd' => $_POST['pretConsoRachete'],
//    'conso_mens' => $_POST['mensPretConso'],
//    'dettes_banque' => $_POST['mensPretConso'],
//    'dettes_autres' => $_POST['dettes'],
//    'dettes_nature' => $_POST['natureDette'],
//    'tresorerie' => $_POST['tresorerie'],
//    'rac_effectue' => $_POST['racEffectue'],
//    'ficp' => $_POST['ficp'],
//    'ib' => $_POST['ib'],
//    'commentaires' => $_POST['commentaire'],
//    'date' => $_POST['date'],
//    'ip' => $_POST['ip'],
//    'site_provenance' => $_POST['siteProvenance'],
//    'created_on' => $_POST['createdOn'],
//  ));
//
// $count_req3 = $req3->rowCount();
//  if ($count_req3 != 0) {
//    $message2 = "Modification effectué dans la table dossier";
//  } else {
//    $message2 = "Auncun modification effectué dans la table dossier";
//  }
//  $req3->closeCursor();// Termine le traitement de la requête
//  



  $req_id = $db_sp->prepare('SELECT id FROM sc_leads_4sale WHERE ident = :ident ');
  $req_id->execute(array('ident' => $_POST['ident']));
  $donnees = $req_id->fetch();
  $id = $donnees['id'];
  $req_id->closeCursor(); // Termine le traitement de la requête
  //Requete qui modifie la table sc_stats_sales
  $req_udp = $db_sp->prepare('UPDATE sc_stats_sales SET  exported = \'no\', datetime_export = null WHERE id_leads_4sale = :id');
  $req_udp->execute(array('id' => $id));
  $count_udp = $req_udp->rowCount();
  $req_udp->closeCursor(); // Termine le traitement de la requête

  if ($count_udp != 0) {
    $message_del_udp = $count_udp . " ligne(s) du leads " . $_POST['ident'] . " a(ont) été modifié sur la table leads_courtiers ";
  } else {
    $req_existance = $db_sp->prepare('SELECT id FROM sc_stats_sales WHERE id_leads_4sale = :id ');
    $req_existance->execute(array('id' => $id));
    $count_existance = $req_existance->rowCount();
    $req_existance->closeCursor(); // Termine le traitement de la requête
    if ($count_existance != 0) {
      $message_del_udp = "Aucune modification a eu lieu dans la table leads_courtiers pour le leads " . $_POST['ident'] . " car les champs  exported = no et datetime_export = NULL <br>";
    } else {
      $message_del_udp = "Aucune modification a eu lieu dans la table leads_courtiers pour le leads " . $_POST['ident'] . " car l'id du leads n'a pas trouvé de corespondance à id_leads_4sale";
    }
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
  <body>
    <section>
      <div class="container">
        <h1><?php echo $message ?></h1>
        <h1><?php echo $message2 ?></h1>
        <p><?php echo $message_del_udp; ?> </p>
        <a href="http://www.geditech.com/script_courtier/webservice.php">Excution du web service</a>
        <br>
        <a href="http://www.geditech.com/apps/stats_ventes.php">Retour a stats ventes</a>
      </div>
    </section>
  </body>
  </html>
