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

$req_existe = $db_sp->prepare("SELECT id FROM sc_leads_4sale WHERE ident = :ident ");
$req_existe->execute(array('ident' => $_GET['ident']));
$count = $req_existe->rowCount();
$req_existe->closeCursor(); // Termine le traitement de la requête

if ($count == 1) {
  $requete = $db_sp->prepare("SELECT * FROM sc_leads_4sale WHERE ident = :ident ");
  $requete->execute(array('ident' => $_GET['ident']));

  while ($donnees = $requete->fetch()) {
    $ident = $donnees['ident'];
    $e_nom = $donnees['e_nom'];
    $e_prenom = $donnees['e_prenom'];
    $e_dob = $donnees['e_dob'];
    $e_profession = $donnees['e_profession'];
    $e_anciennete = $donnees['e_anciennete'];
    $e_contrat = $donnees['e_contrat'];
    $c_nom = $donnees['c_nom'];
    $c_prenom = $donnees['c_prenom'];
    $c_dob = $donnees['c_dob'];
    $c_profession = $donnees['c_profession'];
    $c_anciennete = $donnees['c_anciennete'];
    $c_contrat = $donnees['c_contrat'];
    $adresse = $donnees['adresse'];
    $cp = $donnees['cp'];
    $ville = $donnees['ville'];
    $tel_gsm = $donnees['tel_gsm'];
    $tel_fix = $donnees['tel_fix'];
    $email = $donnees['email'];
    $etat_civil = $donnees['etat_civil'];
    $nb_enf = $donnees['nb_enf'];
    $age_enf = $donnees['age_enf'];
    $e_revenus = $donnees['e_revenus'];
    $c_revenus = $donnees['c_revenus'];
    $rev_caf = $donnees['rev_caf'];
    $rev_fonciers = $donnees['rev_fonciers'];
    $rev_pens_alim = $donnees['rev_pens_alim'];
    $rev_apl = $donnees['rev_apl'];
    $rev_autre = $donnees['rev_autre'];
    $rev_autre_nature = $donnees['rev_autre_nature'];
    $logement = $donnees['logement'];
    $loyer = $donnees['loyer'];
    $dep_pens_alim = $donnees['dep_pens_alim']; //aaaa
    $immo_crd = $donnees['immo_crd'];
    $immo_mens = $donnees['immo_mens'];
    $conso_crd = $donnees['conso_crd'];
    $conso_mens = $donnees['conso_mens'];
    $dettes_banque = $donnees['dettes_banque'];
    $dettes_autres = $donnees['dettes_autres'];
    $dettes_nature = $donnees['dettes_nature'];
    $tresorerie = $donnees['tresorerie'];
    $rac_effectue = $donnees['rac_effectue'];
    $valeur_immo = $donnees['valeur_immo'];
    $ib = $donnees['ib'];
    $ficp = $donnees['ficp'];
    $commentaires = $donnees['commentaires'];
    $date = $donnees['date'];
    $site_provenance = $donnees['site_provenance'];
    $ip = $donnees['ip'];
    $created_on = $donnees['created_on'];
    $max_sales = $donnees['max_sales'];
    $total_sales = $donnees['total_sales'];
    $exclusif = $donnees['exclusif'];
    $id_courtier_exclusif = $donnees['id_courtier_exclusif'];
    $total_points = $donnees['total_points'];
  }
  $requete->closeCursor(); // Termine le traitement de la requête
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
    <header>
      <div class="container">
        <h1>Modification du Lead de la bdd geditech</h1>

      </div>
    </header>
    <section>
      <div class="container">
        <form id="form" class="form-horizontal" action="modification-effectue-geditech.php" method="POST">
          <fieldset>
            <!-- Emprunteur -->
            <legend>Emprunteur</legend>
            <input type="HIDDEN" id="ident" name="ident" type="text" class="form-control input-md" value="<?php echo $ident ?>" >
            <!-- Prenom-->
            <div class="form-group">
              <label class="col-sm-4 control-label" for="prenom">Prenom : </label>
              <div class="col-sm-5">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                  <input id="prenom" name="prenom" type="text" class="form-control input-md" value="<?php echo $e_prenom ?>" >
                </div>
              </div>
            </div>
            <!-- Nom-->
            <div class=" form-group">
              <label class="col-sm-4 control-label" for="nom">Nom : </label>
              <div class="col-sm-5">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                  <input id="nom" name="nom" type="text" class="form-control input-md" value="<?php echo $e_nom; ?>" >
                </div>
              </div>
            </div>

            <!-- Date de naissance-->
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="dob">Date de naissance :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                  <input id="dob" name="dob" type="text"  class="form-control input-md"  value="<?php echo $e_dob; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="profession">Professione :</label>
              <div class="col-sm-8">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                  <input id="profession" name="profession" type="text"  class="form-control input-md" value="<?php echo $e_profession; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="anciennete">Anciennete :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                  <input id="anciennete" name="anciennete" type="text"  class="form-control input-md"  value="<?php echo $e_anciennete; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="contrat">Type de contrat :</label>
              <div class="col-sm-5 dates">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-file-text-o fa-fw"></i></span>
                  <input id="contrat" name="contrat" type="text"  class="form-control input-md"  value="<?php echo $e_contrat; ?>" >
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset>
            <!-- Emprunteur -->
            <legend>Co-emprunteur</legend>
            <!-- Prenom-->
            <div class="form-group">
              <label class="col-sm-4 control-label" for="prenomco">Prenom : </label>
              <div class="col-sm-5">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                  <input id="prenomco" name="prenomco" type="text" class="form-control input-md" value="<?php echo $c_prenom; ?>" >
                </div>
              </div>
            </div>
            <!-- Nom-->
            <div class="form-group">
              <label class="col-sm-4 control-label" for="nomco">Nom : </label>
              <div class="col-sm-5">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                  <input id="nomco" name="nomco" type="text" class="form-control input-md" value="<?php echo $c_nom; ?>" >
                </div>
              </div>
            </div>
            <!-- Date de naissance-->
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="dobco">Date de naissance :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                  <input id="dobco" name="dobco" type="text"  class="form-control input-md" value="<?php echo $c_dob; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="professionco">Profession :</label>
              <div class="col-sm-8">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                  <input id="professionco" name="professionco" type="text"  class="form-control input-md"   value="<?php echo $c_profession; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="ancienneteco">Anciennete :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                  <input id="ancienneteco" name="ancienneteco" type="text"  class="form-control input-md"   value="<?php echo $c_anciennete; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="contratco">Type de contrat :</label>
              <div class="col-sm-5">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-file-text-o fa-fw"></i></span>
                  <input id="contratco" name="contratco" type="text"  class="form-control input-md"   value="<?php echo $c_contrat; ?>" >
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset>
            <!-- Emprunteur -->
            <legend>Cordonnées</legend>
            <!-- Prenom-->
            <div class="form-group">
              <label class="col-sm-4 control-label" for="adresse">Adresse : </label>
              <div class="col-sm-8">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-home fa-fw"></i></span>
                  <input id="adresse" name="adresse" type="text" class="form-control input-md" value="<?php echo $adresse ?>" >
                </div>
              </div>
            </div>
            <!-- Nom-->
            <div class="form-group">
              <label class="col-sm-4 control-label" for="cp">Code postale : </label>
              <div class="col-sm-3">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                  <input id="cp" name="cp" type="text" class="form-control input-md" value="<?php echo $cp; ?>" >
                </div>
              </div>
            </div>
            <!-- Date de naissance-->
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="dobco">Ville :</label>
              <div class="col-sm-5">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                  <input id="ville" name="ville" type="text"  class="form-control input-md"   value="<?php echo $ville; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="portable">Portable :</label>
              <div class="col-sm-4">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-mobile fa-fw"></i></span>
                  <input id="portable" name="portable" type="text"  class="form-control input-md"  value="<?php echo $tel_gsm; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="telephone">Telephone :</label>
              <div class="col-sm-4">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                  <input id="telephone" name="telephone" type="text"  class="form-control input-md" value="<?php echo $tel_fix; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="email">Email :</label>
              <div class="col-sm-6 ">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                  <input id="email" name="email" type="text"  class="form-control input-md"  value="<?php echo $email; ?>" >
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset>
            <!-- Emprunteur -->
            <legend>Données Personnel</legend>
            <!-- Prenom-->
            <div class="form-group">
              <label class="col-sm-4 control-label" for="etatCivil">Etat civil : </label>
              <div class="col-sm-4">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                  <input id="etatCivil" name="etatCivil" type="text" class="form-control input-md" value="<?php echo $etat_civil ?>" >
                </div>
              </div>
            </div>
            <!-- Nom-->
            <div class="form-group">
              <label class="col-sm-4 control-label" for="nbrEnfant">Nombre d'enfants : </label>
              <div class="col-sm-2">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-users fa-fw"></i></span>
                  <input id="nbrEnfant" name="nbrEnfant" type="text" class="form-control input-md" value="<?php echo $nb_enf; ?>" >
                </div>
              </div>
            </div>
            <!-- Date de naissance-->
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="ageEnfant">Age enfant :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                  <input id="ageEnfant" name="ageEnfant" type="text"  class="form-control input-md"   value="<?php echo $age_enf; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="pensionAlim">Pension alimentaire verser :</label>
              <div class="col-sm-3">
                <div class="input-group">

                  <input id="pensionAlim" name="pensionAlim" type="text"  class="form-control input-md"   value="<?php echo $dep_pens_alim; ?>" >
                  <span class="input-group-addon"><i class="fa fa-eur fa-fw  fa"></i></span>
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset>
            <legend>Revenus</legend>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="revenus">Revenus nets :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="revenus" name="revenus" type="text"  class="form-control input-md"  value="<?php echo $e_revenus; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="revenusco">Revenus Coemprunteur :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="revenusco" name="revenusco" type="text"  class="form-control input-md" value="<?php echo $c_revenus; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="caf">Caf :</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="caf" name="caf" type="text"  class="form-control input-md"  value="<?php echo $rev_caf; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="revenusFonciers">Revenus fonciers</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="revenusFonciers" name="revenusFonciers" type="text"  class="form-control input-md"  value="<?php echo $rev_fonciers; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="alimentaire">Pension alimentaire :</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="alimentaire" name="alimentaire" type="text"  class="form-control input-md"  value="<?php echo $rev_pens_alim; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="apl">APL :</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="apl" name="apl" type="text"  class="form-control input-md"  value="<?php echo $rev_apl; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="autreRevenus">Autres_revenus :</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="autreRevenus" name="autreRevenus" type="text"  class="form-control input-md"  value="<?php echo $rev_autre; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="nAutreRevenus">Nature autres revenus :</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="nAutreRevenus" name="nAutreRevenus" type="text"  class="form-control input-md"  value="<?php echo $rev_autre_nature; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="tresorerie">Tresorerie:</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="tresorerie" name="tresorerie" type="text"  class="form-control input-md"  value="<?php echo $tresorerie; ?>" >
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset>
            <legend>Situation immobilier</legend>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="logement">Logement :</label>
              <div class="col-sm-4">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa fa-home fa-fw"></i></span>
                  <input id="logement" name="logement" type="text"  class="form-control input-md"  value="<?php echo $logement; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="loyer">Loyer :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="loyer" name="loyer" type="text"  class="form-control input-md" value="<?php echo $loyer; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="bienImmo">Valeur bien immo :</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="bienimmo" name="bienImmo" type="text"  class="form-control input-md"  value="<?php echo $valeur_immo; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset>
            <legend>Credits</legend>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="pretImmoRachete">Total pret immo rachete :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="pretImmoRachete" name="pretImmoRachete" type="text"  class="form-control input-md"  value="<?php echo $immo_crd; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="mensPretImmo">Montant mensuele pret immo :</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="mensPretImmo" name="mensPretImmo" type="text"  class="form-control input-md"  value="<?php echo $immo_mens; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="pretConsoRachete">Total pret conso rachete :</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="pretConsoRachete" name="pretConsoRachete" type="text"  class="form-control input-md"  value="<?php echo $conso_crd; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="mensPretConso">Montant mensuele pret conso  :</label>
              <div class="col-sm-3 dates">
                <div class="input-group">
                  <input id="mensPretConso" name="mensPretConso" type="number"  class="form-control input-md"  value="<?php echo $conso_mens; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset>
            <legend>Dettes</legend>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="decouvert">Dettes banque :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="decouvert" name="decouvert" type="text" class="form-control input-md"  value="<?php echo $dettes_banque; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="dettes">Montant autres dettes :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="dettes" name="dettes" type="text"  class="form-control input-md" value="<?php echo $dettes_autres; ?>" >
                  <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="natureDette">Nature dettes :</label>
              <div class="col-sm-8 dates">
                <div class="input-group">
                  <input id="natureDette" name="natureDette" type="text"  class="form-control input-md"  value="<?php echo $dettes_nature; ?>" >
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset>

            <legend>Autres</legend>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="racEffectue">Rac effectue :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="racEffectue" name="racEffectue" type="text" class="form-control input-md"  value="<?php echo $rac_effectue; ?>" >
                </div>
              </div>
            </div>

            <div class="form-group ">
              <label class="col-sm-4 control-label" for="ib">interdit bancaire :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="ib" name="ib" type="text"  class="form-control input-md" value="<?php echo $ib; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="ficp">Ficp :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="ficp" name="ficp" type="text"  class="form-control input-md" value="<?php echo $ficp; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="commentaire">Commentaire :</label>
              <div class="col-sm-8">
                <div class="input-group">
                  <textarea class="form-control" id="commentaire" name="commentaire"><?php echo $commentaires; ?></textarea>
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="date">Date :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                  <input id="date" name="date" type="text"  class="form-control input-md" value="<?php echo $date; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="siteProvenance">Site provenance :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="siteProvenance" name="siteProvenance" type="text"  class="form-control input-md" value="<?php echo $site_provenance; ?>" >
                </div>
              </div>
            </div>

            <div class="form-group ">
              <label class="col-sm-4 control-label" for="ip">Ip :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="ip" name="ip" type="text"  class="form-control input-md" value="<?php echo $ip; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="createdOn">created on :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="createdOn" name="createdOn" type="text"  class="form-control input-md" value="<?php echo $created_on; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="maxSales">max sales :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="maxSales" name="maxSales" type="text"  class="form-control input-md" value="<?php echo $max_sales; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="totalSales">total sales :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="totalSales" name="totalSales" type="text"  class="form-control input-md" value="<?php echo $total_sales; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="exclusif">exclusif :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="exclusif" name="exclusif" type="text"  class="form-control input-md" value="<?php echo $exclusif; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="idCourtier">id courtier exclusif :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="idCourtier" name="idCourtier" type="text"  class="form-control input-md" value="<?php echo $id_courtier_exclusif; ?>" >
                </div>
              </div>
            </div>
            <div class="form-group ">
              <label class="col-sm-4 control-label" for="totalPoints">Total points :</label>
              <div class="col-sm-3">
                <div class="input-group">
                  <input id="totalPoints" name="totalPoints" type="text"  class="form-control input-md" value="<?php echo $total_points; ?>" >
                </div>
              </div>
            </div>
            <div class="text-center" style="margin-bottom: 50px; margin-top:20px">
              <input class="bouton" name="v" type="submit" value="Envoyer">
            </div>
          </fieldset>
        </form>
      </div>
    </section>
  </body>
  </html>
  <?php
} else {
  //try {
    // On se connecte à MySQL
    /*
    $bdd_rachatde = new PDO('mysql:host=mysql4.60gp;dbname=rachatde;charset=utf8', 'rachatde', 'bgHtzes45', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
  } catch (Exception $e) {
  // En cas d'erreur, on affiche un message et on arrête tout
  die('Erreur : ' . $e->getMessage());
}
*/
//include_once('../inc/db_rachatde.inc');
//$bdd_rachatde = $db_rc;

$requete = $db_sp->prepare("SELECT * FROM dossier WHERE ident = :ident ");
$requete->execute(array('ident' => $_GET['ident']));

while ($donnees = $requete->fetch()) {
  $ident = $donnees['ident'];
  $nom_emprunteur = $donnees['nom_emprunteur'];
  $prenom_emprunteur = $donnees['prenom_emprunteur'];
  $date_naissance_emprunteur = $donnees['date_naissance_emprunteur'];
  $profession_emprunteur = $donnees['profession_emprunteur'];
  $anciennete_emprunteur = $donnees['anciennete_emprunteur'];
  $type_contrat_emprunteur = $donnees['type_contrat_emprunteur'];
  $nom_coemprunteur = $donnees['nom_coemprunteur'];
  $prenom_coemprunteur = $donnees['prenom_coemprunteur'];
  $date_naissance_coemprunteur = $donnees['date_naissance_coemprunteur'];
  $profession_coemprunteur = $donnees['profession_coemprunteur'];
  $anciennete_coemprunteur = $donnees['anciennete_coemprunteur'];
  $type_contrat_coemprunteur = $donnees['type_contrat_coemprunteur'];
  $adresse = $donnees['adresse'];
  $code_postal = $donnees['code_postal'];
  $ville = $donnees['ville'];
  $portable = $donnees['portable'];
  $telephone = $donnees['telephone'];
  $email = $donnees['email'];
  $situation_famille = $donnees['situation_famille'];
  $nombre_enfants = $donnees['nombre_enfants'];
  $age_enfants = $donnees['age_enfants'];
  $Revenus_nets_imposables = $donnees['Revenus_nets_imposables'];
  $Revenus_nets_imposables2 = $donnees['Revenus_nets_imposables2'];
  $total_allocations_perçues = $donnees['total_allocations_perçues'];
  $caf_parent = $donnees['caf_parent'];
  $conge_dates = $donnees['conge_dates'];
  $revenus_fonciers = $donnees['revenus_fonciers'];
  $pension_alimentaire_percue = $donnees['pension_alimentaire_percue'];
  $APL = $donnees['APL'];
  $autres_revenus = $donnees['autres_revenus'];
  $nature_autres_revenus = $donnees['nature_autres_revenus'];
  $Logement = $donnees['Logement'];
  $loyer = $donnees['loyer'];
  $hebergement = $donnees['hebergement'];
  $pension_alimentaire_versee = $donnees['pension_alimentaire_versee']; //aaaa
  $age_enfants_concernes = $donnees['age_enfants_concernes']; //aaaa
  $total_solde_pret_immo_rachete = $donnees['total_solde_pret_immo_rachete'];
  $total_solde_pret_immo_non_rachete = $donnees['total_solde_pret_immo_non_rachete'];
  $montant_mensualite_pret_immo = $donnees['montant_mensualite_pret_immo'];
  $total_solde_pret_conso_racheter = $donnees['total_solde_pret_conso_racheter'];
  $total_solde_pret_conso_non_rachete = $donnees['total_solde_pret_conso_non_rachete'];
  $total_mensuel_pret = $donnees['total_mensuel_pret'];
  $montant_decouvert = $donnees['montant_decouvert'];
  $montant_autres_dettes = $donnees['montant_autres_dettes'];
  $Nature_dettes = $donnees['Nature_dettes'];
  $retard_echeance_credits = $donnees['retard_echeance_credits'];
  $rachat_credit = $donnees['rachat_credit'];
  $bien_immo = $donnees['bien_immo'];
  $indivision = $donnees['Indivision'];
  $autres_biens = $donnees['autres_biens'];
  $projet = $donnees['projet'];
  $montant_investissement = $donnees['montant_investissement'];
  $apport = $donnees['apport'];
  $montant_apport = $donnees['montant_apport'];
  $motif = $donnees['motif'];
  $reex = $donnees['reex'];
  $moyen_connu = $donnees['moyen_connu'];
  $autres = $donnees['autres'];
  $commentaire = $donnees['commentaire'];
  $date = $donnees['date'];
  $num = $donnees['num'];
  $statut = $donnees['statut'];
  $ip = $donnees['ip'];
  $traitement = $donnees['traitement'];
  $pass = $donnees['pass'];
  $bDistribue = $donnees['bDistribue'];
  $sDistribution = $donnees['sDistribution'];
  $dateDistribution = $donnees['dateDistribution'];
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
  <header>
    <div class="container">
      <h1>Modification du Lead de la bdd rachatde</h1>

    </div>
  </header>
  <section>
    <div class="container">
      <form id="form" class="form-horizontal" action="modification-effectue-rachatde.php" method="POST">
        <fieldset>
          <!-- Emprunteur -->
          <legend>Emprunteur</legend>
          <input type="HIDDEN" id="ident" name="ident" type="text" class="form-control input-md" value="<?php echo $ident ?>" >
          <!-- Prenom-->
          <div class="form-group">
            <label class="col-sm-4 control-label" for="prenom">Prenom : </label>
            <div class="col-sm-5">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                <input id="prenom" name="prenom" type="text" class="form-control input-md" value="<?php echo $prenom_emprunteur ?>" >
              </div>
            </div>
          </div>
          <!-- Nom-->
          <div class=" form-group">
            <label class="col-sm-4 control-label" for="nom">Nom : </label>
            <div class="col-sm-5">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                <input id="nom" name="nom" type="text" class="form-control input-md" value="<?php echo $nom_emprunteur; ?>" >
              </div>
            </div>
          </div>

          <!-- Date de naissance-->
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="dob">Date de naissance :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                <input id="annees" name="dob" type="text"  class="form-control input-md"  value="<?php echo $date_naissance_emprunteur; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="profession">Professione :</label>
            <div class="col-sm-8">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                <input id="profession" name="profession" type="text"  class="form-control input-md" value="<?php echo $profession_emprunteur; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="anciennete">Anciennete :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                <input id="anciennete" name="anciennete" type="text"  class="form-control input-md"  value="<?php echo $anciennete_emprunteur; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="contrat">Type de contrat :</label>
            <div class="col-sm-5 dates">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-file-text-o fa-fw"></i></span>
                <input id="contrat" name="contrat" type="text"  class="form-control input-md"  value="<?php echo $type_contrat_emprunteur; ?>" >
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <!-- Emprunteur -->
          <legend>Co-emprunteur</legend>
          <!-- Prenom-->
          <div class="form-group">
            <label class="col-sm-4 control-label" for="prenomco">Prenom : </label>
            <div class="col-sm-5">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                <input id="prenomco" name="prenomco" type="text" class="form-control input-md" value="<?php echo $prenom_coemprunteur; ?>" >
              </div>
            </div>
          </div>
          <!-- Nom-->
          <div class="form-group">
            <label class="col-sm-4 control-label" for="nomco">Nom : </label>
            <div class="col-sm-5">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                <input id="nomco" name="nomco" type="text" class="form-control input-md" value="<?php echo $nom_coemprunteur; ?>" >
              </div>
            </div>
          </div>
          <!-- Date de naissance-->
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="dobco">Date de naissance :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                <input id="dobco" name="dobco" type="text"  class="form-control input-md" value="<?php echo $date_naissance_coemprunteur; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="professionco">Profession :</label>
            <div class="col-sm-8">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                <input id="professionco" name="professionco" type="text"  class="form-control input-md"   value="<?php echo $profession_coemprunteur; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="ancienneteco">Anciennete :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                <input id="ancienneteco" name="ancienneteco" type="text"  class="form-control input-md"   value="<?php echo $anciennete_coemprunteur; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="contratco">Type de contrat :</label>
            <div class="col-sm-5">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-file-text-o fa-fw"></i></span>
                <input id="contratco" name="contratco" type="text"  class="form-control input-md"   value="<?php echo $type_contrat_coemprunteur; ?>" >
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <!-- Emprunteur -->
          <legend>Cordonnées</legend>
          <!-- Prenom-->
          <div class="form-group">
            <label class="col-sm-4 control-label" for="adresse">Adresse : </label>
            <div class="col-sm-8">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-home fa-fw"></i></span>
                <input id="adresse" name="adresse" type="text" class="form-control input-md" value="<?php echo $adresse ?>" >
              </div>
            </div>
          </div>
          <!-- Nom-->
          <div class="form-group">
            <label class="col-sm-4 control-label" for="cp">Code postale : </label>
            <div class="col-sm-3">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                <input id="cp" name="cp" type="text" class="form-control input-md" value="<?php echo $code_postal; ?>" >
              </div>
            </div>
          </div>
          <!-- Date de naissance-->
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="dobco">Ville :</label>
            <div class="col-sm-5">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                <input id="ville" name="ville" type="text"  class="form-control input-md"   value="<?php echo $ville; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="portable">Portable :</label>
            <div class="col-sm-4">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-mobile fa-fw"></i></span>
                <input id="portable" name="portable" type="text"  class="form-control input-md"  value="<?php echo $portable; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="telephone">Telephone :</label>
            <div class="col-sm-4">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                <input id="telephone" name="telephone" type="text"  class="form-control input-md" value="<?php echo $telephone; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="email">Email :</label>
            <div class="col-sm-6 ">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                <input id="email" name="email" type="text"  class="form-control input-md"  value="<?php echo $email; ?>" >
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <!-- Emprunteur -->
          <legend>Données Personnel</legend>
          <!-- Prenom-->
          <div class="form-group">
            <label class="col-sm-4 control-label" for="sitfamiliale">situation familiale : </label>
            <div class="col-sm-4">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                <input id="sitfamiliale" name="sitfamiliale" type="text" class="form-control input-md" value="<?php echo $situation_famille ?>" >
              </div>
            </div>
          </div>
          <!-- Nom-->
          <div class="form-group">
            <label class="col-sm-4 control-label" for="nbrEnfant">Nombre d'enfants : </label>
            <div class="col-sm-2">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-users fa-fw"></i></span>
                <input id="nbrEnfant" name="nbrEnfant" type="text" class="form-control input-md" value="<?php echo $nombre_enfants; ?>" >
              </div>
            </div>
          </div>
          <!-- Date de naissance-->
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="ageEnfant">Age enfant :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                <input id="ageEnfant" name="ageEnfant" type="text"  class="form-control input-md"   value="<?php echo $age_enfants; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="pensionAlim">Pension alimentaire verser :</label>
            <div class="col-sm-3">
              <div class="input-group">

                <input id="pensionAlim" name="pensionAlim" type="text"  class="form-control input-md"   value="<?php echo $pension_alimentaire_versee; ?>" >
                <span class="input-group-addon"><i class="fa fa-eur fa-fw  fa"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="ageEnfantConcernes">Age enfant concerne :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                <input id="ageEnfantConcernes" name="ageEnfantConcernes" type="text"  class="form-control input-md"   value="<?php echo $age_enfants_concernes; ?>" >
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <legend>Revenus</legend>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="revenus">Revenus nets :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="revenus" name="revenus" type="text"  class="form-control input-md"  value="<?php echo $Revenus_nets_imposables; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="revenusco">Revenus Coemprunteur :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="revenusco" name="revenusco" type="text"  class="form-control input-md" value="<?php echo $Revenus_nets_imposables2; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="alloc">Total allocation perçues :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="alloc" name="alloc" type="text"  class="form-control input-md"  value="<?php echo $total_allocations_perçues; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="caf">Caf :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="caf" name="caf" type="text"  class="form-control input-md"  value="<?php echo $caf_parent; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="conge">Conge dates :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="conge" name="conge" type="text"  class="form-control input-md"  value="<?php echo $conge_dates; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="revenusFonciers">Revenus fonciers</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="revenusFonciers" name="revenusFonciers" type="text"  class="form-control input-md"  value="<?php echo $revenus_fonciers; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="alimentaire">Pension alimentaire :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="alimentaire" name="alimentaire" type="text"  class="form-control input-md"  value="<?php echo $pension_alimentaire_percue; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="apl">APL :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="apl" name="apl" type="text"  class="form-control input-md"  value="<?php echo $APL; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="autreRevenus">Autres_revenus :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="autreRevenus" name="autreRevenus" type="text"  class="form-control input-md"  value="<?php echo $autres_revenus; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="nAutreRevenus">Nature autres revenus :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="nAutreRevenus" name="nAutreRevenus" type="text"  class="form-control input-md"  value="<?php echo $nature_autres_revenus; ?>" >
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <legend>Situation immobilier</legend>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="logement">Logement :</label>
            <div class="col-sm-4">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-home fa-fw"></i></span>
                <input id="logement" name="logement" type="text"  class="form-control input-md"  value="<?php echo $Logement; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="loyer">Loyer :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="loyer" name="loyer" type="text"  class="form-control input-md" value="<?php echo $loyer; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="hebergement">hebergement :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="hebergement" name="hebergement" type="text"  class="form-control input-md"  value="<?php echo $hebergement; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="bienImmo">Valeur bien immo :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="bienimmo" name="bienImmo" type="text"  class="form-control input-md"  value="<?php echo $bien_immo; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="autreBien">Autre bien :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="autreBien" name="autreBien" type="text"  class="form-control input-md"  value="<?php echo $autres_biens; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <legend>Credits</legend>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="pretImmoRachete">Total pret immo rachete :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="pretImmoRachete" name="pretImmoRachete" type="text"  class="form-control input-md"  value="<?php echo $total_solde_pret_immo_rachete; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="pretImmoNonRachete">Total pret immo non rachete :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="pretImmoNonRachete" name="pretImmoNonRachete" type="text"  class="form-control input-md" value="<?php echo $total_solde_pret_immo_non_rachete; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="mensPretImmo">Montant mensuele pret immo :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="mensPretImmo" name="mensPretImmo" type="text"  class="form-control input-md"  value="<?php echo $montant_mensualite_pret_immo; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="pretConsoRachete">Total pret conso rachete :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="pretConsoRachete" name="pretConsoRachete" type="text"  class="form-control input-md"  value="<?php echo $total_solde_pret_conso_racheter; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="pretConsoNonRachete">Total pret conso non rachete :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="pretConsoNonRachete" name="pretConsoNonRachete" type="text"  class="form-control input-md"  value="<?php echo $total_solde_pret_conso_non_rachete; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="mensPretConso">Montant mensuele pret conso  :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="mensPretConso" name="mensPretConso" type="text"  class="form-control input-md"  value="<?php echo $total_mensuel_pret; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <legend>Dettes</legend>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="decouvert">Montant decouvert :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="decouvert" name="decouvert" type="text" class="form-control input-md"  value="<?php echo $montant_decouvert; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="dettes">Montant autres dettes :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="dettes" name="dettes" type="text"  class="form-control input-md" value="<?php echo $montant_autres_dettes; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="natureDettes">Nature dettes :</label>
            <div class="col-sm-8 dates">
              <div class="input-group">
                <input id="natureDettes" name="natureDettes" type="text"  class="form-control input-md"  value="<?php echo $Nature_dettes; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="retardcredits">Retard echeance credits :</label>
            <div class="col-sm-3 dates">
              <div class="input-group">
                <input id="retardcredits" name="retardcredits" type="text"  class="form-control input-md"  value="<?php echo $retard_echeance_credits; ?>" >
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <legend>Divers</legend>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="rachatCredit">Rachat credit :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="rachatCredit" name="rachatCredit" type="text" class="form-control input-md"  value="<?php echo $rachat_credit; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="indivision">Indivision :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="indivision" name="indivision" type="text"  class="form-control input-md" value="<?php echo $indivision; ?>" >
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <legend>Projet</legend>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="projet">Projet :</label>
            <div class="col-sm-8">
              <div class="input-group">
                <input id="projet" name="projet" type="text" class="form-control input-md"  value="<?php echo $projet; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="investissement">Montant_investissement :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="investissement" name="investissement" type="text"  class="form-control input-md" value="<?php echo $montant_investissement; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="apport">Apport :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="apport" name="apport" type="text"  class="form-control input-md" value="<?php echo $apport; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="montantApport">Montant apport :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="montantApport" name="montantApport" type="text"  class="form-control input-md" value="<?php echo $montant_apport; ?>" >
                <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
              </div>
            </div>
          </div>
        </fieldset>
        <fieldset>
          <legend>Autres</legend>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="motif">Motif :</label>
            <div class="col-sm-8">
              <div class="input-group">
                <input id="motif" name="motif" type="text" class="form-control input-md"  value="<?php echo $motif; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="reex">Reex :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="reex" name="reex" type="text"  class="form-control input-md" value="<?php echo $reex; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="moyenConnu">Moyen connu :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="moyenConnu" name="moyenConnu" type="text"  class="form-control input-md" value="<?php echo $moyen_connu; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="autres">Autres :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="autres" name="autres" type="text"  class="form-control input-md" value="<?php echo $autres; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="commentaire">Commentaire :</label>
            <div class="col-sm-8">
              <div class="input-group">
                <textarea class="form-control" id="commentaire" name="commentaire"><?php echo $commentaire; ?></textarea>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="date">Date :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                <input id="date" name="date" type="text"  class="form-control input-md" value="<?php echo $date; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="num">Num :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="num" name="num" type="text"  class="form-control input-md" value="<?php echo $num; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="statut">Statut :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="statut" name="statut" type="text"  class="form-control input-md" value="<?php echo $statut; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="ip">Ip :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="ip" name="ip" type="text"  class="form-control input-md" value="<?php echo $ip; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="pass">Traitement :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="traitement" name="traitement" type="text"  class="form-control input-md" value="<?php echo $traitement; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="pass">Pass :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="pass" name="pass" type="text"  class="form-control input-md" value="<?php echo $pass; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="bDistribue">bDistribue :</label>
            <div class="col-sm-3">
              <div class="input-group">
                <input id="bDistribue" name="bDistribue" type="text"  class="form-control input-md" value="<?php echo $bDistribue; ?>" >
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="bDistribue">sDistribution :</label>
            <div class="col-sm-8">
              <div class="input-group">
                <textarea class="form-control" id="sDistribution" name="sDistribution"><?php echo $sDistribution; ?></textarea>
              </div>
            </div>
          </div>
          <div class="form-group ">
            <label class="col-sm-4 control-label" for="dateDistribution">dateDistribution :</label>
            <div class="col-sm-4">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                <input id="dateDistributione" name="dateDistribution" type="text"  class="form-control input-md" value="<?php echo $dateDistribution; ?>" >
              </div>
            </div>
          </div>
          <div class="text-center" style="margin-bottom: 50px; margin-top:20px">
            <input class="bouton" name="v" type="submit" value="Envoyer">
          </div>
        </fieldset>
      </form>
    </div>
  </section>
</body>
</html>
<?php
}
?>
