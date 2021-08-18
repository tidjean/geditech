<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));




if (!isset($_SESSION['my_account']) or ! is_array($_SESSION['my_account'])) {
    $_content .= '
	<div  class="restreint container text-center">
		<h1>Accès restreint.</h1>
		<p>En raison du caractère personnel du contenu, ce site est soumis à des restrictions utilisateurs.
		<br/>
		Pour accéder à cette zone, merci de bien vouloir vous identifier.
		</p>
	</div>
	
';
    // redirect
    WGRSTUDIO or header('Refresh:5;url=' . HTTP_AUTOFULL);
    return;
}

$dropdown = array();
$dropdown['emplois'] = array(//
    'a' => array(//
        'value' => "autre", //
        'label' => "Autre, inacitf, sans profession" //
    ), //
    'o' => array(//
        'value' => "independant", //
        'label' => "Artisan ou commerçant" //
    ), //
    'p' => array(//
        'value' => "independant", //
        'label' => "Assistant(e) m'aternelle" //
    ), //
    'q' => array(//
        'value' => "independant", //
        'label' => "Chef/gérant d'entreprise" //
    ), //
    'b' => array(//
        'value' => "autre", //
        'label' => "Congé parental" //
    ), //
    /* 'c' => array( //
      'value' => "autre", //
      'label' => "Contrat d'accompagnement dans l'emploi (CAE)" //
      ), // */
    'f' => array(//
        'value' => "cdd", //
        'label' => "Contrat à durée déterminée (CDD)" //
    ), //
    'm' => array(//
        'value' => "cdi", //
        'label' => "Contrat à durée indéterminée (CDI)" //
    ), //
    /* 'g' => array( //
      'value' => "cdd", //
      'label' => "Contrat d'insertion(Civis, CIP)" //
      ), //
      'h' => array( //
      'value' => "cdd", //
      'label' => "Contrat emploi consolidé (CEC)" //
      ), //
      'i' => array( //
      'value' => "cdd", //
      'label' => "Contrat emploi-solidarité (CES)" //
      ), // */
    'r' => array(//
        'value' => "independant", //
        'label' => "Exploitant agricole" //
    ), //
    'n' => array(//
        'value' => "fonctionnaire", //
        'label' => "Fonctionnaire (contractuel, titulaire)" //
    ), //
    'd' => array(//
        'value' => "autre", //
        'label' => "Intermittent" //
    ), //
    's' => array(//
        'value' => "independant", //
        'label' => "Independant, Profession libérale" //
    ), //
    'e' => array(//
        'value' => "autre", //
        'label' => "Pré-retraite, Retraite" //
    ), //
    /* 'j' => array( //
      'value' => "cdd", //
      'label' => "Stage (SIVP, rémunérés)" //
      ), // */
    'k' => array(//
        'value' => "cdd", //
        'label' => "Travail temporaire (Intérim)" //
    ), //
        /* 'l' => array( //
          'value' => "cdd", //
          'label' => "Travaux d'utilité collective (TUC)" //
          ), // */
);
$dropdown['anciennete'] = array(
    '-6mois' => "moins de 6 mois", //
    '-2ans' => "moins de 2 ans", //
    '-6ans' => "moins de 6 ans", //
    '+6ans' => "plus de 6 ans", //
);
$dropdown['statut_marital'] = array(
    'celibataire' => "célibataire", //
    'union libre' => "union libre", //
    'pacses' => "pacsés", //
    'maries' => "mariés", //
    'divorce(e)' => "divorcé(e)", //
    'veuf(ve)' => "veuf(ve)", //
);

try {
    // On se connecte à MySQL
    $bdd_geditech = new PDO('mysql:host=sqlprive-rm319-001.privatesql;dbname=geditech;charset=utf8', 'geditech', 'pherthft34', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (Exception $e) {
    // En cas d'erreur, on affiche un message et on arrête tout
    die('Erreur : ' . $e->getMessage());
}

try {
    // On se connecte à MySQL
    $bdd_rachatde = new PDO('mysql:host=mysql4.60gp;dbname=rachatde;charset=utf8', 'rachatde', 'bgHtzes45', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (Exception $e) {
    // En cas d'erreur, on affiche un message et on arrête tout
    die('Erreur : ' . $e->getMessage());
}

include_once ('inc/modification.php');

$req_existe = $bdd_geditech->query("SELECT id FROM sc_leads_4sale WHERE email = '" . $_SESSION['my_account']['email'] . "' ");
$count = $req_existe->rowCount();
$req_existe->closeCursor(); // Termine le traitement de la requête

if ($count != 0) {
    $requete = $bdd_geditech->query("SELECT * FROM sc_leads_4sale WHERE email = '" . $_SESSION['my_account']['email'] . "' ");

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
        $adresse = $donnees['adresse'];
        $cp = $donnees['cp'];
        $ville = $donnees['ville'];
        $tel_fix = $donnees['tel_fix'];
        $email = $donnees['email'];
        $etat_civil = $donnees['etat_civil'];
        $nb_enf = $donnees['nb_enf'];
        $e_revenus = $donnees['e_revenus'];
        $c_revenus = $donnees['c_revenus'];
        $rev_autre = $donnees['rev_autre'];
        $logement = $donnees['logement'];
        $loyer = $donnees['loyer'];
        $dep_pens_alim = $donnees['dep_pens_alim']; //nbre de credit
        $immo_crd = $donnees['immo_crd'];
        $immo_mens = $donnees['immo_mens'];
        $conso_crd = $donnees['conso_crd'];
        $conso_mens = $donnees['conso_mens'];
        $tresorerie = $donnees['tresorerie'];
        $valeur_immo = $donnees['valeur_immo'];
        $ib = $donnees['ib'];
        $ficp = $donnees['ficp'];
        $commentaires = $donnees['commentaires'];
        $date = $donnees['date'];
    }
    $requete->closeCursor(); // Termine le traitement de la requête
    $e_dob = explode("-", $e_dob);
    $c_dob = explode("-", $c_dob);

    if ($nbrErreurs !== 0 && isset($_POST['modification_geditech'])) {
        $e_nom = $_POST['nom'];
        $e_prenom = $_POST['prenom'];
        $e_dob = $_POST['dob'];
        $e_profession = $_POST['profession'];
        $e_anciennete = $_POST['anciennete'];
        $e_contrat = $_POST['revenus'];
        $c_nom = $_POST['nomco'];
        $c_prenom = $_POST['prenomco'];
        $c_dob = $_POST['dobco'];
        $c_profession = $_POST['professionco'];
        $c_anciennete = $_POST['ancienneteco'];
        $adresse = $_POST['adresse'];
        $cp = $_POST['cp'];
        $ville = $_POST['ville'];
        $tel_fix = $_POST['telephone'];
        $email = $_POST['email'];
        $etat_civil = $_POST['etatCivil'];
        $nb_enf = $_POST['nbrEnfant'];
        $e_revenus = $_POST['revenus'];
        $c_revenus = $_POST['revenusco'];
        $rev_autre = $_POST['autreRevenus'];
        $logement = $_POST['logement'];
        $loyer = $_POST['loyer'];
        $dep_pens_alim = $_POST['pensionAlim'];
        $immo_crd = $_POST['pretImmoRachete'];
        $immo_mens = $_POST['mensPretImmo'];
        $conso_crd = $_POST['pretConsoRachete'];
        $conso_mens = $_POST['mensPretConso'];
        $tresorerie = $_POST['tresorerie'];
        $valeur_immo = $_POST['bienImmo'];
        $ib = $_POST['ib'];
        $ficp = $_POST['ficp'];
        $commentaires = $_POST['commentaire'];
    }

    $_content .= '
	<section id="enTete">
    <div class="container">
        <div class="row">
            <div class="col-md-8 ">
				<h1 class="bold titre">Demande de rachat de crédit, votre étude personnelle.</h1>
				<p>
                Votre situation a changé ? Modifiez votre formulaire et resoumettez votre demande !
                <br>
                Avant de relancer votre demande de rachat de crédit, veuillez prendre connaisance des principales raisons des refus de demande de restructuration.
               </p>
			   <p>
                <span class="orange">• Revenus insufisants et pas de co-emprunteur - vos revenus sont insufisants.</span> Pour bénéficier d`un rachat de crédit vous pouvez faire appel a un co-emprunteur, ainsi vous obtenez des revenus plus importants et vous garantisez le rachat de prêt. Les revenus inferieurs a 1300 euros sont souvent considérés comme trop faibles.
                </p><p>
                <span class="orange">• CRD insufisant - le total de vos crédits à la consommation est insufisant pour effectuer un rachat de prêt.</span> Avez vous d`autres crédits ? Avez vous besoin d`une tresorerie supplementaire ? Si vous ajoutez un trésorerie supplémentaire pour un nouveau projet, alors le montant total de vos crédits sera suffisant pour effectuer un rachat de crédit (néanmoins attention a votre taux d`endettement!).
				</p>
				<h2 class="text-center">'.$message.'</h2>
			</div>
            <div class="col-md-4">
                {{html_formulaire_mini}}
            </div>
        </div>
	</div>	
</section>	

<section>
    <div class="container">
        <form id="mon-formulaire" class="form-horizontal" action="" method="POST">
            <fieldset>
                <!-- Emprunteur -->
                <legend>Emprunteur</legend>
                <input type="HIDDEN" id="ident" name="ident" type="text" class="form-control input-md" value="' . $ident . '" >
                <input type="HIDDEN" id="date" name="date" type="text" class="form-control input-md" value="' . $date . '" >                
<!-- Prenom-->
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="prenom">Prenom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="prenom" name="prenom" type="text" class="form-control input-md" value="' . $e_prenom . '" >
                        </div>
                        <span class="erreur">' . $mprenom . '</span>
                    </div>
                </div>
                <!-- Nom-->
                <div class=" form-group">
                    <label class="col-sm-4 control-label" for="nom">Nom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="nom" name="nom" type="text" class="form-control input-md" value="' . $e_nom . '" >
                        </div>
                        <span class="erreur">' . $mnom . '</span>
                    </div>
                </div>

                <!-- Date de naissance-->
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="dob">Années de naissance :</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                            <input id="dob" name="dob" type="text"  class="form-control input-md"  value="' . $e_dob[0] . '" >
                        </div>
                        <span class="erreur">' . $mdob . '</span>
                    </div>
                </div>
                 <div class="form-group">
                    <label for="emprunteur_profession" class="col-sm-4 control-label">Emploi :</label>
                    <div  class="col-sm-5" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="profession" id="profession" class="form-control">';
    foreach ($dropdown['emplois'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($e_profession) == $b['value'] ? ' selected="selected"' : '') . '>' . $b['label'] . '</option>';
    }
    unset($a, $b);

    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 
                <div class="form-group">
                    <label for="anciennete" class="col-sm-4 control-label">Ancienneté :</label>
                    <div  class="col-sm-4" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="anciennete" id="anciennete" class="form-control">
                                <option value="">~</option>';
    foreach ($dropdown['anciennete'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($e_anciennete) == $a ? ' selected="selected"' : '') . '>' . $b . '</option>';
    }
    unset($a, $b);


    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 
            </fieldset>
           <div class="text-center conjoint ">
                <p class="col-xs-12">Avez vous un Co-emprunteur/conjoint(e)</p>
                <div class="text-center">
                    <div class="btn-group" data-toggle="buttons">
                        <label id="lconjointOui"  for="conjointOui" class="btn btn-default">
                            <input type="radio" name="conjoint" id="conjointOui" value="oui" autocomplete="off">Oui
                        </label>
                        <label id="lconjointNon" for="conjointNon" class="btn btn-default">
                            <input type="radio" name="conjoint" id="conjointNon" value="non" autocomplete="off">Non
                        </label>
                    </div>
                </div>
            </div>
            <fieldset id="conjoint">
                <!-- Emprunteur -->
                <legend>Co-emprunteur</legend>
                <!-- Prenom-->
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="prenomco">Prenom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="prenomco" name="prenomco" type="text" class="form-control input-md" value="' . $c_prenom . '" >
                        </div>
                    </div>
                </div>
                <!-- Nom-->
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="nomco">Nom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="nomco" name="nomco" type="text" class="form-control input-md" value="' . $c_nom . '" >
                        </div>
                    </div>
                </div>
                <!-- Date de naissance-->
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="dobco">Années de naissance :</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                            <input id="dobco" name="dobco" type="text"  class="form-control input-md" value="' . $c_dob[0] . '" >
                        </div>
                        <span class="erreur">' . $mdobco . '</span>
                    </div>
                </div>                <div class="form-group">
                    <label for="professionco" class="col-sm-4 control-label">Emploi :</label>

                    <div id="coemprunteurE" class="col-sm-5" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="professionco" id="professionco" class="form-control">';
    foreach ($dropdown['emplois'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($c_profession) == $b['value'] ? ' selected="selected"' : '') . '>' . $b['label'] . '</option>';
    }
    unset($a, $b);

    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 
                <div class="form-group">
                    <label for="ancienneteco" class="col-sm-4 control-label">Ancienneté :</label>
                    <div id="coemprunteurE" class="col-sm-4" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="ancienneteco" id="ancienneteco" class="form-control">
                                <option value="">~</option>';

    foreach ($dropdown['anciennete'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($c_anciennete) == $a ? ' selected="selected"' : '') . '>' . $b . '</option>';
    }
    unset($a, $b);


    $_content .= '
                            </select>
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
                            <input id="adresse" name="adresse" type="text" class="form-control input-md" value="' . $adresse . '" >
                        </div>
                        <span class="erreur">' . $madresse . '</span>
                    </div>
                </div>
                <!-- Nom-->
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="cp">Code postale : </label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                            <input id="cp" name="cp" type="text" class="form-control input-md" value="' . $cp . '" >
                        </div>
                        <span class="erreur">' . $mcp . '</span>
                    </div>
                </div>
                <!-- Date de naissance-->
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="dobco">Ville :</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                            <input id="ville" name="ville" type="text"  class="form-control input-md"   value="' . $ville . '" >
                        </div>
                    </div>
                </div>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="telephone">Telephone :</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                            <input id="telephone" name="telephone" type="text"  class="form-control input-md" value="' . $tel_fix . '" >
                        </div>
						<span class="erreur">' . $mtelephone . '</span>
                    </div>
                </div>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="email">Email :</label>
                    <div class="col-sm-6 ">                          
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                            <input id="email" name="email" type="text"  class="form-control input-md"  value="' . $email . '" >
                        </div>
                        <span class="erreur">' . $memail . '</span>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <!-- Emprunteur -->
                <legend>Données Personnel</legend>
                                <div class="form-group">
                    <label for="etatCivil" class="col-sm-4 control-label">Votre statut marital :</label>
                    <div id="coemprunteurE" class="col-sm-4" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="etatCivil" id="etatCivil" class="form-control">';
    foreach ($dropdown['statut_marital'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($etat_civil) == $a ? ' selected="selected"' : '') . '>' . $b . '</option>';
    }
    unset($a, $b);


    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 
                                <div class="form-group">
                    <label for="nbrEnfant" class="col-sm-4 control-label">Enfants à charge :</label>
                    <div id="coemprunteurE" class="col-sm-4" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="nbrEnfant" id="co-emprunteur_profession" class="form-control">';
    for ($a = 0; $a < 10; $a++) {
        $_content .= '<option' . ($nb_enf == $a ? ' selected="selected"' : '') . '>' . $a . '</option>';
    }
    unset($a);

    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 
            </fieldset>
            <fieldset>
                <legend>Revenus</legend>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="revenus">Revenus mensuels :</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input id="revenus" name="revenus" type="text"  class="form-control input-md"  value="' . $e_revenus . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="erreur">' . $mrevenus . '</span>
                    </div>
                    <div class="revenusco col-sm-3">
                        <div class="input-group">
                            <input id="revenusco" name="revenusco" type="text"  class="form-control input-md" value="' . $c_revenus . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="help-block">Celui du co-emprunteur</span>
                        <span class="erreur">' . $mrevenusco . '</span>                    
                        </div>
                </div>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="autreRevenus">Autres revenus :</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="autreRevenus" name="autreRevenus" type="text"  class="form-control input-md"  value="' . $rev_autre . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="erreur">' . $mautresRevenus . '</span>  
                    </div>
                </div>

            </fieldset>
            <fieldset>
                <legend>Situation immobilier</legend>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="logement">Logement :</label>
                    <div class="col-sm-5">
                        <div class="btn-group immo" data-toggle="buttons">
                
                            <label ' . (strtolower($logement) == 'locataire' ? ' class="btn btn-default active"' : '') . ' for="statut1" class="btn btn-default" >
                                <input type="radio" name="logement" value="locataire" id="logementLoc"  ' . (strtolower($logement) == 'locataire' ? ' checked="checked"' : '') . '>locataire
                            </label>
                            <label ' . (strtolower($logement) == 'heberge' ? ' class="btn btn-default active"' : '') . ' for="statut2" class="btn btn-default"  >
                                <input type="radio" name="logement" value="heberge" id="logementHeb"  ' . (strtolower($logement) == 'heberge' ? ' checked="checked"' : '') . '>hébergé
                            </label>
                            <label ' . (strtolower($logement) == 'proprietaire' ? ' class="btn btn-default active"' : '') . ' for="statut3" class="btn btn-default" >
                                <input type="radio" name="logement" value="proprietaire" id="logementProp" ' . (strtolower($logement) == 'proprietaire' ? ' checked="checked"' : '') . '>propriétaire
                            </label>
                        </div>
                        <br>
                        <span id="alerthabitat" class="alerterreur"></span>
                    </div>
                </div>
                <div class="si_loc  form-group ">
                    <label class="col-sm-4 control-label" for="loyer">Loyer :</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input id="loyer" name="loyer" type="text"  class="form-control input-md" value="' . $loyer . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="erreur">' . $mloyer . '</span>  
                    </div>
                </div>
                <div class="si_proprietaire  form-group ">
                    <label class="col-sm-4 control-label" for="bienImmo">Valeur bien immo :</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="bienimmo" name="bienImmo" type="text"  class="form-control input-md"  value="' . $valeur_immo . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="erreur">' . $mbienImmo . '</span>  
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Credits</legend>
                                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="pensionAlim">Nombre de credits :</label>
                    <div class="col-sm-4">
                        <div class="btn-group" data-toggle="buttons">

                            <label ' . (strtolower($dep_pens_alim) == '1' ? ' class="btn btn-default active"' : '') . ' for="pensionAlim1" class="btn btn-default" >
                                <input type="radio" name="pensionAlim" value="1" id="statut1"  ' . (strtolower($pension_alimentaire_versee) == '1' ? ' checked="checked"' : '') . '>1
                            </label>
                            <label ' . (strtolower($dep_pens_alim) == '2' ? ' class="btn btn-default active"' : '') . ' for="pensionAlim2" class="btn btn-default"  >
                                <input type="radio" name="pensionAlim" value="2" id="statut2"  ' . (strtolower($dep_pens_alim) == '2' ? ' checked="checked"' : '') . '>2
                            </label>
                            <label ' . ((strtolower($dep_pens_alim) == '3' or strtolower($dep_pens_alim) == '3+') ? ' class="btn btn-default active"' : '') . ' for="pensionAlim3" class="btn btn-default" >
                                   <input type="radio" name="pensionAlim" value="3+" id="statut3"  ' . ((strtolower($dep_pens_alim) == '3' or strtolower($dep_pens_alim) == '3+') ? ' checked="checked"' : '') . '>3+
                            </label>
                        </div>
                       <span class="erreur">' . $mlogement . '</span>
                    </div>
                </div> 
                <div class="si_proprietaire form-group ">
                    <label class="col-sm-4 control-label" for="pretImmoRachete">Credit immobillier :</label>
                    <div class="col-sm-3">
                        <div class="input-group">                                
                            <input id="pretImmoRachete" name="pretImmoRachete" type="text"  class="form-control input-md"  value="' . $immo_crd . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="help-block">Montant total</span>
                        <span class="erreur">' . $mpretImmoRachete . '</span>  
                    </div>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="mensPretImmo" name="mensPretImmo" type="text"  class="form-control input-md"  value="' . $immo_mens . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="help-block">Mensualité</span>
                        <span class="erreur">' . $mmensPretImmo . '</span>  
                    </div>
                </div>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="pretConsoRachete">Credit consommation :</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="pretConsoRachete" name="pretConsoRachete" type="text"  class="form-control input-md"  value="' . $conso_crd . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                         <span class="help-block">Montant total</span>
                          <span class="erreur">' . $mpretConsoRachete . '</span>  
                    </div>
                   <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="mensPretConso" name="mensPretConso" type="text"  class="form-control input-md"  value="' . $conso_mens . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="help-block">Mensualité</span>
                        <span class="erreur">' . $mmensPretConso . '</span>
                    </div>
                </div>
				<div class="form-group ">
                    <label class="col-sm-4 control-label" for="tresorerie">Tresorerie:</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="tresorerie" name="tresorerie" type="text"  class="form-control input-md"  value="' . $tresorerie . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>                       
                        </div>
                        <span class="erreur">' . $mtresorerie . '</span>  
                    </div>
                </div>
            </fieldset>
            <fieldset>
         <legend>Autres</legend>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="moyenConnu">Êtes-vous FICP ?</label>
                    <div class="col-sm-4">
                        <div class="btn-group" data-toggle="buttons">

                            <label ' . (strtolower($ib) == 'yes' ? ' class="btn btn-default active"' : '') . ' for="moyenConnu" class="btn btn-default" >
                                <input type="radio" name="ib" value="yes" id="moyenConnuOui"  ' . (strtolower($ib) == 'yes' ? ' checked="checked"' : '') . '>Oui
                            </label>
                            <label ' . (strtolower($ib) == 'no' ? ' class="btn btn-default active"' : '') . ' for="moyenConnu" class="btn btn-default"  >
                                <input type="radio" name="ib" value="no" id="moyenConnuNon"  ' . (strtolower($ib) == 'no' ? ' checked="checked"' : '') . '>Non
                            </label>
                        </div>
                        <span class="erreur">' . $mficp . '</span>
                    </div>
                </div> 
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="ficp">Êtes-vous intérdit bancaire, chéquier, CB ?</label>
                    <div class="col-sm-4">
                        <div class="btn-group immo" data-toggle="buttons">
                            <label  ' . (strtolower($ficp) == 'yes' ? ' class="btn btn-default active"' : '') . ' for="autres" class="btn btn-default">
                                <input type="radio" name="ficp" value="yes" id="ficpOui"  ' . (strtolower($ficp) == 'yes' ? ' checked="checked"' : '') . '>Oui
                            </label>
                            <label ' . (strtolower($ficp) == 'no' ? ' class="btn btn-default active"' : '') . '  for="autres" class="btn btn-default"  >
                                <input type="radio" name="ficp" value="no" id="ficpNon"  ' . (strtolower($ficp) == 'no' ? ' checked="checked"' : '') . '>Non
                            </label>
                        </div>
                        <span class="erreur">' . $mib . '</span>
                    </div>
                </div> 
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="commentaire">Commentaire :</label>
                    <div class="col-sm-8">
                        <div class="input-group">
                            <textarea class="form-control" id="commentaire" name="commentaire">' . $commentaires . '</textarea>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <input class="bouton" name="modification_geditech" type="submit" value="Relancer">
                </div>
            </fieldset>
        </form>
    </div>   
</section>
<script src="js/jquery.validate.min.js" type="text/javascript"></script>
<script src="js/additional-methods.min.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function () {
        var now = new Date();
        var annee = now.getFullYear();
        var dobmin = annee - 100;
        var dobmax = annee - 18;
        $("#mon-formulaire").validate({
            errorPlacement: function (error, element) {
                error.insertAfter($(element).parent());
            },
            rules: {
                prenom: {
                    required: true
                },
                nom: {
                    required: true
                },
                dob: {
                    required: true,
                    min: dobmin,
                    max: dobmax
                },
                dobco: {
                    min: dobmin,
                    max: dobmax
                },
                adresse: {
                    required: true
                },
                cp: {
                    required: true,
                    number: true,
                    minlength: 5,
                    maxlength: 5

                },
				telephone: {
                    required: true,
                    regex: /^(\+33|33|0)[0-9]{9}$/
                },
                email: {
                    required: true,
                    email: true
                },
                revenus: {
                    required: true,
                    number: true
                },
                revneusco: {
                    number: true
                },
                autreRevenus: {
                    number: true
                },
                bienImmo: {
                    number: true
                },
				loyer: {
				 number: true
				},
				pretImmoRachete:{
				 number: true
				},
                mensPretImmo: {
                    number: true
                },
                pretConsoRachete: {
                    required: true,
                    number: true
                },
                mensPretConso: {
                    number: true
                },
                tresorerie: {
                    number: true
                }
            }

        });
 jQuery.validator.addMethod(
                "regex",
                function (value, element, regexp) {
                    if (regexp.constructor != RegExp)
                        regexp = new RegExp(regexp);
                    else if (regexp.global)
                        regexp.lastIndex = 0;
                    return this.optional(element) || regexp.test(value);
                }, "Veuillez fournir une numero de telephone valide"
            );
        jQuery.extend(jQuery.validator.messages, {
            required: "Ce champ est obligatoire.",
            email: "Veuillez fournir une adresse électronique valide.",
            number: "Veuillez fournir un numéro valide.",
            maxlength: jQuery.validator.format("Veuillez fournir au maximun {0} caractères."),
            minlength: jQuery.validator.format("Veuillez fournir au moins {0} caractères."),
            max: jQuery.validator.format("Veuillez fournir une valeur égale au inferieur a  {0}."),
            min: jQuery.validator.format("Veuillez fournir une valeur égale au superieur a {0}.")
        });
    });
</script>
        ';
} else {



    $requete = $bdd_rachatde->query("SELECT * FROM dossier WHERE email = '" . $_SESSION['my_account']['email'] . "' ");


    while ($donnees = $requete->fetch()) {
        $ident = $donnees['ident'];
        $nom_emprunteur = $donnees['nom_emprunteur'];
        $prenom_emprunteur = $donnees['prenom_emprunteur'];
        $date_naissance_emprunteur = $donnees['date_naissance_emprunteur'];
        $profession_emprunteur = $donnees['profession_emprunteur'];
        $anciennete_emprunteur = $donnees['anciennete_emprunteur'];
        $nom_coemprunteur = $donnees['nom_coemprunteur'];
        $prenom_coemprunteur = $donnees['prenom_coemprunteur'];
        $date_naissance_coemprunteur = $donnees['date_naissance_coemprunteur'];
        $profession_coemprunteur = $donnees['profession_coemprunteur'];
        $anciennete_coemprunteur = $donnees['anciennete_coemprunteur'];
        $adresse = $donnees['adresse'];
        $code_postal = $donnees['code_postal'];
        $ville = $donnees['ville'];
        $telephone = $donnees['telephone'];
        $email = $donnees['email'];
        $situation_famille = $donnees['situation_famille'];
        $nombre_enfants = $donnees['nombre_enfants'];
        $Revenus_nets_imposables = $donnees['Revenus_nets_imposables'];
        $Revenus_nets_imposables2 = $donnees['Revenus_nets_imposables2'];
        $autres_revenus = $donnees['autres_revenus'];
        $logement = $donnees['Logement'];
        $loyer = $donnees['loyer'];
        $pension_alimentaire_versee = $donnees['pension_alimentaire_versee']; //nbr credit
        $total_solde_pret_immo_rachete = $donnees['total_solde_pret_immo_rachete'];
        $montant_mensualite_pret_immo = $donnees['montant_mensualite_pret_immo'];
        $total_solde_pret_conso_racheter = $donnees['total_solde_pret_conso_racheter'];
        $total_mensuel_pret = $donnees['total_mensuel_pret'];
        $bien_immo = $donnees['bien_immo'];
        $montant_investissement = $donnees['montant_investissement'];
        $moyen_connu = $donnees['moyen_connu'];
        $autres = $donnees['autres'];
        $commentaire = $donnees['commentaire'];
        $date = $donnees['date'];
    }
    $date_naissance_emprunteur = explode("-", $date_naissance_emprunteur);
    if ($date_naissance_coemprunteur == 0000 - 00 - 00) {
        $date_naissance_coemprunteur = NULL;
    } else {
        $date_naissance_coemprunteur = explode("-", $date_naissance_coemprunteur);
    }
    if ($nbrErreurs !== 0 && isset($_POST['modification_rachatde'])) {
        $nom_emprunteur = $_POST['nom'];
        $prenom_emprunteur = $_POST['prenom'];
        $date_naissance_emprunteur = $_POST['dob'];
        $profession_emprunteur = $_POST['profession'];
        $anciennete_emprunteur = $_POST['anciennete'];
        $nom_coemprunteur = $_POST['nomco'];
        $prenom_coemprunteur = $_POST['prenomco'];
        $date_naissance_coemprunteur = $_POST['dobco'];
        $profession_coemprunteur = $_POST['professionco'];
        $anciennete_coemprunteur = $_POST['ancienneteco'];
        $adresse = $_POST['adresse'];
        $code_postal = $_POST['cp'];
        $ville = $_POST['ville'];
        $telephone = $_POST['telephone'];
        $email = $_POST['email'];
        $situation_famille = $_POST['sitfamiliale'];
        $nombre_enfants = $_POST['nbrEnfant'];
        $Revenus_nets_imposables = $_POST['revenus'];
        $Revenus_nets_imposables2 = $_POST['revenusco'];
        $autres_revenus = $_POST['autreRevenus'];
        $logement = $_POST['logement'];
        $loyer = $_POST['loyer'];
        $pension_alimentaire_versee = $_POST['pensionAlim']; //nbr credit
        $total_solde_pret_immo_rachete = $_POST['pretImmoRachete'];
        $montant_mensualite_pret_immo = $_POST['mensPretImmo'];
        $total_solde_pret_conso_racheter = $_POST['pretConsoRachete'];
        $total_mensuel_pret = $_POST['mensPretConso'];
        $bien_immo = $_POST['bienImmo'];
        $montant_investissement = $_POST['investissement'];
        $moyen_connu = $_POST['moyenConnu'];
        $autres = $_POST['autres'];
        $commentaire = $_POST['commentaire'];
    }


    $_content = '
	<section id="enTete">
    <div class="container">
        <div class="row">
            <div class="col-md-8 ">
				<h1 class="bold titre">Demande de rachat de crédit, votre étude personnelle.</h1>
				<p>
                Votre situation a changé ? Modifiez votre formulaire et resoumettez votre demande !
                <br>
                Avant de relancer votre demande de rachat de crédit, veuillez prendre connaisance des principales raisons des refus de demande de restructuration.
               </p>
			   <p>
                <span class="orange">• Revenus insufisants et pas de co-emprunteur - vos revenus sont insufisants.</span> Pour bénéficier d`un rachat de crédit vous pouvez faire appel a un co-emprunteur, ainsi vous obtenez des revenus plus importants et vous garantisez le rachat de prêt. Les revenus inferieurs a 1300 euros sont souvent considérés comme trop faibles.
                </p><p>
                <span class="orange">• CRD insufisant - le total de vos crédits à la consommation est insufisant pour effectuer un rachat de prêt.</span> Avez vous d`autres crédits ? Avez vous besoin d`une tresorerie supplementaire ? Si vous ajoutez un trésorerie supplémentaire pour un nouveau projet, alors le montant total de vos crédits sera suffisant pour effectuer un rachat de crédit (néanmoins attention a votre taux d`endettement!).
				</p>
				<h2 class="text-center">'.$message.'</h2>
			</div>
            <div class="col-md-4">
                {{html_formulaire_mini}}
            </div>
        </div>
	</div>	
</section>	
<section>
    <div class="container">
        <form id="mon-formulaire" class="form-horizontal" action="" method="POST">
            <fieldset>
                <!-- Emprunteur -->
                <legend>Emprunteur</legend>
                <input type="HIDDEN" id="ident" name="ident" type="text" class="form-control input-md" value="' . $ident . '" >
                <!-- Prenom-->
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="prenom">Prenom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="prenom" name="prenom" type="text" class="form-control input-md" value="' . $prenom_emprunteur . '"  >
                        </div>
                         <span class="erreur">' . $mprenom . '</span>
                    </div>
                </div>
                <!-- Nom-->
                <div class=" form-group">
                    <label class="col-sm-4 control-label" for="nom">Nom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="nom" name="nom" type="text" class="form-control input-md" value="' . $nom_emprunteur . '" >
                        </div>
                         <span class="erreur">' . $mnom . '</span>
                    </div>
                </div>

                <!-- Date de naissance-->
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="dob">Années de naissance :</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                            <input id="annees" name="dob" type="text"  class="form-control input-md"  value="' . $date_naissance_emprunteur[0] . '" >
                        </div>
                         <span class="erreur">' . $mdob . '</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="emprunteur_profession" class="col-sm-4 control-label">Emploi</label>

                    <div id="coemprunteurE" class="col-sm-5" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="profession" id="profession" class="form-control">';
    foreach ($dropdown['emplois'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($profession_emprunteur) == $b['value'] ? ' selected="selected"' : '') . '>' . $b['label'] . '</option>';
    }
    unset($a, $b);

    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 
                <div class="form-group">
                    <label for="emprunteur_profession" class="col-sm-4 control-label">Ancienneté</label>

                    <div id="emprunteur_profession" class="col-sm-4" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="anciennete" id="co-emprunteur_profession" class="form-control">
                                <option value="">~</option>';
    foreach ($dropdown['anciennete'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($anciennete_emprunteur) == $a ? ' selected="selected"' : '') . '>' . $b . '</option>';
    }
    unset($a, $b);


    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 
            </fieldset>
            <div class="text-center conjoint ">
                <p class="col-xs-12">Avez vous un Co-emprunteur/conjoint(e)</p>
                <div class="text-center">
                    <div class="btn-group" data-toggle="buttons">
                        <label id="lconjointOui"  for="conjointOui" class="btn btn-default">
                            <input type="radio" name="conjoint" id="conjointOui" value="oui" autocomplete="off">Oui
                        </label>
                        <label id="lconjointNon" for="conjointNon" class="btn btn-default">
                            <input type="radio" name="conjoint" id="conjointNon" value="non" autocomplete="off">Non
                        </label>
                    </div>
                </div>
            </div>
            <fieldset id="conjoint">
                <!-- Emprunteur -->
                <legend>Co-emprunteur</legend>
                <!-- Prenom-->
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="prenomco">Prenom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="prenomco" name="prenomco" type="text" class="form-control input-md" value="' . $prenom_coemprunteur . '" >
                        </div>
                    </div>
                </div>
                <!-- Nom-->
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="nomco">Nom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="nomco" name="nomco" type="text" class="form-control input-md" value="' . $nom_coemprunteur . '" >
                        </div>
                    </div>
                </div>
                <!-- Date de naissance-->
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="dobco">Années de naissance :</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                            <input id="dobco" name="dobco" type="text"  class="form-control input-md" value="' . $date_naissance_coemprunteur[0] . '" >
                        </div>
                         <span class="erreur">' . $mdobco . '</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="emprunteur_profession" class="col-sm-4 control-label">Emploi :</label>

                    <div id="coemprunteurE" class="col-sm-5" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="professionco" id="co-emprunteur_profession" class="form-control">';
    foreach ($dropdown['emplois'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($profession_coemprunteur) == $b['value'] ? ' selected="selected"' : '') . '>' . $b['label'] . '</option>';
    }
    unset($a, $b);

    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 
                <div class="form-group">
                    <label for="emprunteur_profession" class="col-sm-4 control-label">Ancienneté :</label>
                    <div id="coemprunteurE" class="col-sm-4" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="ancienneteco" id="ancienneteco" class="form-control">
                                <option value="">~</option>';

    foreach ($dropdown['anciennete'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($anciennete_coemprunteur) == $a ? ' selected="selected"' : '') . '>' . $b . '</option>';
    }
    unset($a, $b);


    $_content .= '
                            </select>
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
                            <input id="adresse" name="adresse" type="text" class="form-control input-md" value="' . $adresse . '" >
                        </div>
                         <span class="erreur">' . $madresse . '</span>
                    </div>
                </div>
                <!-- Nom-->
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="cp">Code postale : </label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                            <input id="cp" name="cp" type="text" class="form-control input-md" value="' . $code_postal . '" >
                        </div>
                         <span class="erreur">' . $mcp . '</span>
                    </div>
                </div>

                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="dobco">Ville :</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                            <input id="ville" name="ville" type="text"  class="form-control input-md"   value="' . $ville . '" >
                        </div>
                    </div>
                </div>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="telephone">Telephone :</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                            <input id="telephone" name="telephone" type="text"  class="form-control input-md" value="' . $telephone . '" >
                        </div>
                    </div>
                </div>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="email">Email :</label>
                    <div class="col-sm-6 ">                          
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                            <input id="email" name="email" type="text"  class="form-control input-md"  value="' . $email . '" >
                        </div>
                         <span class="erreur">' . $memail . '</span>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <!-- Emprunteur -->
                <legend>Données Personnel</legend>
                <div class="form-group">
                    <label for="sitfamiliale" class="col-sm-4 control-label">Votre statut marital :</label>
                    <div id="coemprunteurE" class="col-sm-4" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="sitfamiliale" id="co-emprunteur_profession" class="form-control">';
    foreach ($dropdown['statut_marital'] as $a => $b) {
        $_content .= '<option value="' . $a . '"' . (strtolower($situation_famille) == $a ? ' selected="selected"' : '') . '>' . $b . '</option>';
    }
    unset($a, $b);


    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 
                <div class="form-group">
                    <label for="nbrEnfant" class="col-sm-4 control-label">Enfants à charge :</label>
                    <div id="coemprunteurE" class="col-sm-4" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="nbrEnfant" id="co-emprunteur_profession" class="form-control">';
    for ($a = 0; $a < 10; $a++) {
        $_content .= '<option' . ($nombre_enfants == $a ? ' selected="selected"' : '') . '>' . $a . '</option>';
    }
    unset($a);

    $_content .= '
                            </select>
                        </div>
                    </div>
                </div> 

            </fieldset>
            <fieldset>
                <legend>Revenus</legend>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="revenus">Revenus mensuels :</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input id="revenus" name="revenus" type="text"  class="form-control input-md"  value="' . $Revenus_nets_imposables . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                         <span class="erreur">' . $mrevenus . '</span>
                    </div>
                    <div class="revenusco col-sm-3">
                        <div class="input-group">
                            <input id="revenusco" name="revenusco" type="text"  class="form-control input-md" value="' . $Revenus_nets_imposables2 . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="help-block">Celui du co-emprunteur</span>
                        <span class="erreur">' . $mrevenusco . '</span>
                    </div>
                  </div>

                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="autreRevenus">Autres revenus :</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="autreRevenus" name="autreRevenus" type="text"  class="form-control input-md"  value="' . $autres_revenus . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                         </div>
                          <span class="erreur">' . $mautreRevenus . '</span>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Situation immobilier</legend>
                <div  class="form-group ">
                    <label class="col-sm-4 control-label" for="logement">Logement :</label>
                    <div class="col-sm-5">
                        <div class="btn-group immo" data-toggle="buttons">

                            <label ' . (strtolower($logement) == 'locataire' ? ' class="btn btn-default active"' : '') . ' for="logement" class="btn btn-default" >
                                <input type="radio" name="logement" value="locataire" id="logementLoc" ' . (strtolower($logement) == 'locataire' ? ' checked="checked"' : '') . '>locataire
                            </label>
                            <label ' . (strtolower($logement) == 'heberge' ? ' class="btn btn-default active"' : '') . ' for="logement" class="btn btn-default"  >
                                <input type="radio" name="logement" value="heberge" id="logementheb"  ' . (strtolower($logement) == 'heberge' ? ' checked="checked"' : '') . '>hébergé
                            </label>
                            <label ' . (strtolower($logement) == 'proprietaire' ? ' class="btn btn-default active"' : '') . ' for="logement" class="btn btn-default" >
                                <input type="radio" name="logement" value="proprietaire" id="logementProp"  ' . (strtolower($logement) == 'proprietaire' ? ' checked="checked"' : '') . '>propriétaire
                            </label>
                        </div>
                        <br>
                         <span class="erreur">' . $mlogement . '</span>
                    </div>
                </div> 
                <div  class="si_loc form-group ">
                    <label class="col-sm-4 control-label" for="loyer">Loyer :</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input id="loyer" name="loyer" type="text"  class="form-control input-md" value="' . $loyer . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                             <span class="erreur">' . $mloyer . '</span>
                        </div>
                    </div>
                </div>
                <div class="si_proprietaire form-group ">
                    <label class="col-sm-4 control-label" for="bienImmo">Valeur bien immo :</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="bienimmo" name="bienImmo" type="text"  class="form-control input-md"  value="' . $bien_immo . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                         </div>
                         <span class="erreur">' . $mbienImmo . '</span>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Credits</legend>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="pensionAlim">Nombre de credits :</label>
                    <div class="col-sm-4">
                        <div class="btn-group immo" data-toggle="buttons">

                            <label ' . (strtolower($pension_alimentaire_versee) == '1' ? ' class="btn btn-default active"' : '') . ' for="pensionAlim1" class="btn btn-default" >
                                <input type="radio" name="pensionAlim" value="1" id="statut1"  ' . (strtolower($pension_alimentaire_versee) == '1' ? ' checked="checked"' : '') . '>1
                            </label>
                            <label ' . (strtolower($pension_alimentaire_versee) == '2' ? ' class="btn btn-default active"' : '') . ' for="pensionAlim2" class="btn btn-default"  >
                                <input type="radio" name="pensionAlim" value="2" id="statut2"  ' . (strtolower($pension_alimentaire_versee) == '2' ? ' checked="checked"' : '') . '>2
                            </label>
                            <label ' . ((strtolower($pension_alimentaire_versee) == '3' or strtolower($pension_alimentaire_versee) == '3+') ? ' class="btn btn-default active"' : '') . ' for="pensionAlim3" class="btn btn-default" >
                                   <input type="radio" name="pensionAlim" value="3+" id="statut3"  ' . ((strtolower($pension_alimentaire_versee) == '3' or strtolower($pension_alimentaire_versee) == '3+') ? ' checked="checked"' : '') . '>3+
                            </label>
                        </div>
                        <br>
                        <span id="alerthabitat" class="alerterreur"></span>
                    </div>
                </div> 
                <div class="si_proprietaire form-group ">
                    <label class="col-sm-4 control-label" for="pretImmoRachete">Credit immobillier :</label>
                    <div class="col-sm-3">
                        <div class="input-group">                                
                            <input id="pretImmoRachete" name="pretImmoRachete" type="text"  class="form-control input-md"  value="' . $total_solde_pret_immo_rachete . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="help-block">Montant total</span>
                    </div>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="mensPretImmo" name="mensPretImmo" type="text"  class="form-control input-md"  value="' . $montant_mensualite_pret_immo . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="help-block">Mensualité</span>
                         <span class="erreur">' . $mmensPretImmo . '</span>
                    </div>
                </div>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="pretConsoRachete">Credit consommation:</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="pretConsoRachete" name="pretConsoRachete" type="text"  class="form-control input-md"  value="' . $total_solde_pret_conso_racheter . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="help-block">Montant total</span>
                         <span class="erreur">' . $mpretConsoRachete . '</span>
                    </div>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <input id="mensPretConso" name="mensPretConso" type="text"  class="form-control input-md"  value="' . $total_mensuel_pret . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="help-block">Mensualité</span>
                         <span class="erreur">' . $mmensPretConso . '</span>
                    </div>
                </div>
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="investissement">Montant trésorerie supplémentaire souhaitée:</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input id="investissement" name="investissement" type="text"  class="form-control input-md" value="' . $montant_investissement . '" >
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span class="erreur">' . $minvestissement . '</span>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Autres</legend>   
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="moyenConnu">Êtes-vous FICP ?</label>
                    <div class="col-sm-4">
                        <div class="btn-group immo" data-toggle="buttons">

                            <label ' . (strtolower($moyen_connu) == 'oui' ? ' class="btn btn-default active"' : '') . ' for="moyenConnu" class="btn btn-default" >
                                <input type="radio" name="moyenConnu" value="oui" id="moyenConnuOui"  ' . (strtolower($moyen_connu) == 'oui' ? ' checked="checked"' : '') . '>Oui
                            </label>
                            <label ' . (strtolower($moyen_connu) == 'non' ? ' class="btn btn-default active"' : '') . ' for="moyenConnu" class="btn btn-default"  >
                                <input type="radio" name="moyenConnu" value="non" id="moyenConnuNon"  ' . (strtolower($moyen_connu) == 'non' ? ' checked="checked"' : '') . '>Non
                            </label>
                        </div>
                        <br>
                         <span class="erreur">' . $mmoyenConnu . '</span>
                    </div>
                </div> 
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="autres">Êtes-vous intérdit bancaire, chéquier, CB ?</label>
                    <div class="col-sm-4">
                        <div class="btn-group immo" data-toggle="buttons">
                            <label  ' . (strtolower($autres) == 'oui' ? ' class="btn btn-default active"' : '') . ' for="autres" class="btn btn-default">
                                <input type="radio" name="autres" value="oui" id="autresOui"  ' . (strtolower($moyen_connu) == 'oui' ? ' checked="checked"' : '') . '>Oui
                            </label>
                            <label ' . (strtolower($autres) == 'non' ? ' class="btn btn-default active"' : '') . '  for="autres" class="btn btn-default"  >
                                <input type="radio" name="autres" value="non" id="autresNon"  ' . (strtolower($autres) == 'non' ? ' checked="checked"' : '') . '>Non
                            </label>
                        </div>
                        <br>
                         <span class="erreur">' . $mautres . '</span>
                    </div>
                </div> 
                <div class="form-group ">
                    <label class="col-sm-4 control-label" for="commentaire">Commentaire :</label>
                    <div class="col-sm-8">
                        <div class="input-group">
                            <textarea class="form-control" id="commentaire" name="commentaire">' . $commentaire . '</textarea>
                        </div>
                    </div>
                </div>
            </fieldset>
			<div class="text-center">
                    <input id="submit" class="bouton" name="modification_rachatde" type="submit" value="Relancer">
           </div>
        </form>
    </div>   
</section>
<script src="js/jquery.validate.min.js" type="text/javascript"></script>
<script src="js/additional-methods.min.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function () {
        var now = new Date();
        var annee = now.getFullYear();
        var dobmin = annee - 100;
        var dobmax = annee - 18;
        $("#mon-formulaire").validate({
            errorPlacement: function (error, element) {
                error.insertAfter($(element).parent());
            },

            rules: {
                prenom: {
                    required: true
                },
                nom: {
                    required: true
                },
                dob: {
                    required: true,
                    min: dobmin,
                    max: dobmax
                },
                dobco: {
                    min: dobmin,
                    max: dobmax
                },
                adresse: {
                    required: true
                },
                cp: {
                    required: true,
                    number: true,
                    minlength: 5,
                    maxlength: 5

                },
                telephone: {
                    required: true,
                    regex: /^(\+33|33|0)[0-9]{9}$/
                },
                email: {
                    required: true,
                    email: true
                },
                revenus: {
                    required: true,
                    number: true
                },
                revneusco: {
                    number: true
                },
                autreRevenus: {
                    number: true
                },
                bienImmo: {
                    number: true
                },
                mensPretImmo: {
                    number: true
                },
                pretConsoRachete: {
                    required: true,
                    number: true
                },
                mensPretConso: {
                    number: true
                },
                investissement: {
                    number: true
                }
            }

        });
 jQuery.validator.addMethod(
                "regex",
                function (value, element, regexp) {
                    if (regexp.constructor != RegExp)
                        regexp = new RegExp(regexp);
                    else if (regexp.global)
                        regexp.lastIndex = 0;
                    return this.optional(element) || regexp.test(value);
                }, "Veuillez fournir une numero de telephone valide"
            );
        jQuery.extend(jQuery.validator.messages, {
            required: "Ce champ est obligatoire.",
            email: "Veuillez fournir une adresse électronique valide.",
            number: "Veuillez fournir un numéro valide.",
            maxlength: jQuery.validator.format("Veuillez fournir au maximun {0} caractères."),
            minlength: jQuery.validator.format("Veuillez fournir au moins {0} caractères."),
            max: jQuery.validator.format("Veuillez fournir une valeur égale au inferieur a  {0}."),
            min: jQuery.validator.format("Veuillez fournir une valeur égale au superieur a {0}.")
        });
    });
</script>

 ';
}
?>
