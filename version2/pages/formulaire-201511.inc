<?php

/*
$affilie=$_GET['nume'];
$nume=$_GET['nume'];

//if (isset($_GET['nume'])) {
  //  $_SESSION['nabi'] = (bool)abs(intval($_GET['nume']))?(int)$_GET['nume']:'888';
//}

if ($nume != '') {
    session_start();
    $nabi = $nume;
    session_register('nabi');
}
else { $nabi="www.geditech.com";}
*/
//valeur par defaut de nume 1229
//si aucun nume n'est passé en parametre GET à http://www.geditech.com/formulaire.html alors $_SESSION['num_affilie'] n'est pas defini
//on lui donne alors la valeur par defaut
if(!isset($_SESSION['num_affilie'])) $_SESSION['num_affilie']='1229';
//la valeur utilisé dans la requete pour le champ num étant $nabi ligne 197 on stocke la valeur de $_SESSION['num_affilie'] dans $nabi
$nabi=$_SESSION['num_affilie'];
//echo $nabi."<br>";
//print_r($_SESSION);

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

$html['bootstrap']="extension_formulaire/css/bootstrap.min.css";
include_once('extension_formulaire/dbconn.php');

if (isset($_POST['envoyer'])) {
    $telephone_gsm = "";
    $statut = $_POST['statut'];
    $num = htmlspecialchars($_POST['$nabi']);
    $ficp = $_POST['ficp'];
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $nomco = htmlspecialchars($_POST['nomco']);
    $prenomco = htmlspecialchars($_POST['prenomco']);
    $adresse = htmlspecialchars($_POST['adresse']);
    $code_postal = htmlspecialchars($_POST['code_postal']);
    $ville = htmlspecialchars($_POST['ville']);
    $telephone_fix = htmlspecialchars($_POST['telephone_fix']);
    $telephone_gsm = htmlspecialchars($_POST['telephone_gsm']);
    $courriel = htmlspecialchars($_POST['courriel']);
    $situationM = $_POST['situationM'];
    $emprunteur_date_naissance = htmlspecialchars($_POST['annees']) . "-01-01";
	$coemprunteur_date_naissance ='0000-00-00';
	if (is_numeric($_POST['annees_co']))
		$coemprunteur_date_naissance = htmlspecialchars($_POST['annees_co']) . "-01-01";
    $nbrenfant = $_POST['nbrenfant'];
    $revenus = htmlspecialchars($_POST['revenus']);
    $revenusco = htmlspecialchars($_POST['revenus_co']);
    $autres_revenus = htmlspecialchars($_POST['autres_revenus']);
    $emprunteur_profession = htmlspecialchars($_POST['emprunteur_profession']);
    $coemprunteur_profession = htmlspecialchars($_POST['co-emprunteur_profession']);
    $montant_loyer = htmlspecialchars($_POST['montant_loyer']);
    $valeur_bien_immobilier = htmlspecialchars($_POST['valeur_bien_immobilier']);
    $immo_mois = htmlspecialchars($_POST['immo_mois']);
    $immo_restant = htmlspecialchars($_POST['immo_restant']);
    $nbcredit = $_POST['nbcredit'];
    $conso_mois = htmlspecialchars($_POST['conso_mois']);
    $conso_restant = htmlspecialchars($_POST['conso_restant']);
    $tresorerie = htmlspecialchars($_POST['tresorerie']);
    $commentaire = htmlspecialchars($_POST['commentaire']);
    $dateL = date("ymd");
	 
if(empty($nbcredit)){
$nbcredit="";
}

// Création d'un filtre de validation du tel 
    function validerNumero($telATester) {
//Retourne le numéro s'il est valide, sinon false.

        return preg_match('`^(+33|33|0)[0-9]{9}$`', $telATester) ? $telATester : false;
    }                      
    // Création d'un filtre de validation du tel 
    function validerCp($cpATester) {
//Retourne le numéro s'il est valide, sinon false.

        return preg_match('`^[0-9]{5,5}$`', $cpATeste) ? $cpATeste : false;
    }

// Filtre plusieurs donnees grace a un tableau 
    $obligatoire = array(
        'annees' => array(
            'filter' => FILTER_VALIDATE_INT,
            'options' => array(
                'min_range' => 1890,
                'max_range' => 2100
            )),
        'courriel' => (FILTER_VALIDATE_EMAIL),
        'revenus' => (FILTER_VALIDATE_FLOAT)

        
    );
    $resultatObligatoire = filter_input_array(INPUT_POST, $obligatoire);
//Enregistrer des messages d'erreur perso.
    $messageErreur = array(
        'annees' => 'L\'année de naissance n\'est pas valide.',
        'courriel' => 'L\'adresse de messagerie n\'est pas valide.r .',
        'code_postal' => 'Le code-postal n\'est pas valide',
        'revenus' => 'Le revenue mensuel n\'est pas valide.',
        'telephone_fix' => 'Le numero telephone n\'est pas valide'
    );

    foreach ($obligatoire as $cle => $valeur) { //Parcourir tous les champs voulus.
        if (empty($_POST[$cle])) { //Si le champ est vide.
            ${'m' . $cle} = ' le champ ' . $cle . ' obligatoire est vide.<br/>';
            $nbrErreurs++;
        } elseif ($resultatObligatoire[$cle] === false) { //S'il n'est pas valide.
            ${'m' . $cle} = $messageErreur[$cle] . '<br/>';
            $nbrErreurs++;
        }
    }
//test si prenom, nom, adresse ,ville existes
    $obligatoireSansFiltre = array('prenom', 'nom', 'adresse');
    foreach ($obligatoireSansFiltre as $cle) { //Parcourir tous les champs voulus.
        if (empty($_POST[$cle])) { //Si le champ est vide.
            ${'m' . $cle} = ' le champ ' . $cle . ' obligatoire est vide.<br/>';
            $nbrErreurs++;
        }
    }

// Filtre plusieurs donnees grace a un tableau
    $nonObligatoire = array(
        'revenus_co' => (FILTER_VALIDATE_FLOAT),
        'autres_revenus' => (FILTER_VALIDATE_FLOAT),
        'montant_loyer' => (FILTER_VALIDATE_FLOAT),
        'valeur_bien_immobilier' => (FILTER_VALIDATE_FLOAT),
        'immo_mois' => (FILTER_VALIDATE_FLOAT),
        'immo_restant' => (FILTER_VALIDATE_FLOAT),
        'conso_mois' => (FILTER_VALIDATE_FLOAT),
        'conso_restant' => (FILTER_VALIDATE_FLOAT),
        'tresorerie' => (FILTER_VALIDATE_FLOAT),
    );
    $resultatnonObligatoire = filter_input_array(INPUT_POST, $nonObligatoire);

//Enregistrer des messages d'erreur perso.
    $messageErreur = array(
        'revenus_co' => 'Le revenue du co-emprunteur  n\'est pas valide.',
        'autres_revenus' => 'Les autres revenus n\'est pas valide.',
        'montant_loyer' => 'Le montant du loyer n\'est pas valide.',
        'valeur_bien_immobilier' => 'La valeur du bien immmobilier n\'est pas valide.',
        'immo_mois' => 'Veuillez entrer un nombre entier positif pour votre creditCMontantTotal.',
        'immo_restant' => 'Veuillez entrer un nombre entier positif pour votre creditCMensuel.',
        'conso_mois' => 'Veuillez entrer un nombre entier positif pour votre creditsIMontantTotal.',
        'conso_restant' => 'Veuillez entrer un nombre entier positif pour votre creditsIMensuel.',
        'tresorerie' => 'Veuillez entrer un nombre entier positif pour votre dettes.'
    );
    foreach ($nonObligatoire as $cle => $valeur) { //Parcourir tous les champs voulus.
        if (!empty($_POST[$cle]) && $resultatnonObligatoire[$cle] === false) { //Si le champ est vide.
            ${'m' . $cle} = $messageErreur[$cle] . '<br/>';
            $nbrErreurs++;
        }
    }

    if ($nbrErreurs == 0) {

        $req = $bdd->prepare("INSERT INTO dossier (`nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `date_naissance_coemprunteur`, `profession_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `autres_revenus`, `Logement`, `loyer`, `pension_alimentaire_versee`, `total_solde_pret_immo_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_mensuel_pret`, `bien_immo`, `montant_investissement`, `reex`, `moyen_connu`, `autres`, `commentaire`, `date`, `num`, `ip`) 
	VALUES (:nom_emprunteur, :prenom_emprunteur, :date_naissance_emprunteur, :profession_emprunteur, :type_contrat_emprunteur,:nom_coemprunteur, :prenom_coemprunteur, :date_naissance_coemprunteur, :profession_coemprunteur, :type_contrat_coemprunteur, :adresse, :code_postal, :ville, :portable, :telephone, :email, :situation_famille, :nombre_enfants, :Revenus_nets_imposables, :Revenus_nets_imposables2, :autres_revenus, :Logement, :loyer, :pension_alimentaire_versee, :total_solde_pret_immo_rachete, :montant_mensualite_pret_immo, :total_solde_pret_conso_racheter, :total_mensuel_pret, :bien_immo, :montant_investissement, :reex, :moyen_connu, :autres, :commentaire, :date, :num, :ip);");
        $req->execute(array(
            'nom_emprunteur' => $nom,
            'prenom_emprunteur' => $prenom,
            'date_naissance_emprunteur' => $emprunteur_date_naissance,
            'profession_emprunteur' => $emprunteur_profession,
            'type_contrat_emprunteur' => $emprunteur_profession,
            'nom_coemprunteur' => $nomco,
            'prenom_coemprunteur' => $prenomco,
			'date_naissance_coemprunteur' => $coemprunteur_date_naissance,
            'profession_coemprunteur' => $coemprunteur_profession,
            'type_contrat_coemprunteur' => $coemprunteur_profession,
            'adresse' => $adresse,
            'code_postal' => $code_postal,
            'ville' => $ville,
            'portable' => $telephone_gsm,
            'telephone' => $telephone_fix,
            'email' => $courriel,
            'situation_famille' => $situationM,
            'nombre_enfants' => $nbrenfant,
            'Revenus_nets_imposables' => $revenus,
            'Revenus_nets_imposables2' => $revenusco,
            'autres_revenus' => $autres_revenus,
            'Logement' => $statut,
            'loyer' => $montant_loyer,
            'pension_alimentaire_versee' => $nbcredit,
            'total_solde_pret_immo_rachete' => $immo_restant,
            'montant_mensualite_pret_immo' => $immo_mois,
            'total_solde_pret_conso_racheter' => $conso_restant,
            'total_mensuel_pret' => $conso_mois,
            'bien_immo' => $valeur_bien_immobilier,
            'montant_investissement' => $tresorerie,
            'reex' => 'oui',
            'moyen_connu' => $ficp,
            'autres' => $ficp,
            'commentaire' => $commentaire,
            'date' => date('ymd'),
            'num' => $nabi,
            'ip' => $_SERVER['REMOTE_ADDR']
        ));
	//$arr = $req->errorInfo();
	//print_r($arr);
include_once('inc/pub.inc');
$pren=ucfirst($prenom); 
$name1=ucfirst($nom);

echo "<!-- Google Code for Geditech_pc Conversion Page -->
<script type='text/javascript'>
/* <![CDATA[ */
var google_conversion_id = 1070396338;
var google_conversion_language = 'fr';
var google_conversion_format = '3';
var google_conversion_color = 'ffffff';
var google_conversion_label = 'dwCDCL3y8lwQsuez_gM';
var google_remarketing_only = false;
/* ]]> */
</script>
<script type='text/javascript' src='//www.googleadservices.com/pagead/conversion.js'>
</script>
<noscript>
<div style='display:inline;'>
<img height='1' width='1' style='border-style:none;' alt='' src='//www.googleadservices.com/pagead/conversion/1070396338/?label=dwCDCL3y8lwQsuez_gM&amp;guid=ON&amp;script=0'/>
</div>
</noscript>";


    if (($conso_restant + $immo_restant) <= 15000) {
        $_content = "
<table width='80%' border='0' style='margin-left:60px'>
  <tr>
    <td><br><bR><h3>$pren $name1</h3><p style='margin-top:12px'><bR><bR>Votre demande de Rachat est inferieure à 15000 euros, elle ne peut etre accepté par un courtier de banques classique vous devez faire une demande à l'organisme specialisé ci dessous :<br>

<br />


    <strong>Faire une demande de Rachat de credit entre 3000 et 15000 euros</strong><br />
<br />
<img src='http://ad.zanox.com/ppv/?31396838C1966093311' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://ad.zanox.com/ppc/?31396838C1966093311T' target='_blank'><img src='http://www.geditech.com/images/cofidis.gif' width='166' height='78' border='0' alt='Cofidis Rachat de credit''><br />
    Réduisez vos mensualités sans frais de dossier : simulation en ligne !
</a>
<br /><br />&nbsp;</p></td>
  
  </tr>
</table>


        ";
    }
    elseif ($immo_restant >= 1 and $conso_restant  <= 1) {
        $_content = "
      <table width='80%' border='0' style='margin-left:60px'>
  <tr>
    <td><br><bR><h3>$pren $name1</h3><p style='margin-top:12px'><bR><bR>  Vous avez fait une demande renégociation de credit (1 seul credit immobilier), il faut faire appel a un courtier en crédit immobilier.
      <br /><br />&nbsp;</p></td>
  
  </tr>
</table>  ";
    }
    else {
        $_content = $pubbonlead ;
    }

$mail = $courriel; // Déclaration de l'adresse de destination.
if (!preg_match("#^[a-z0-9._-]+@(hotmail|live|msn).[a-z]{2,4}$#", $mail)) // On filtre les serveurs qui rencontrent des bogues.
{
	$passage_ligne = "\r\n";
}
else
{
	$passage_ligne = "\n";
}
//=====Déclaration des messages au format HTML.
$message_html = "<html><body>
<a href='http://www.geditech.com' target='_blank'><img src='http://www.geditech.com/images/logo-geditech.png' Alt='GeDitech.Com Votre demande de Rachat de crédit' width='300px' height='94px'></a>
<p>Etude personnelle gratuite : ".$t['emprunteur_nom']."</p>

".$_content."

<br /><br /><br />
Cordialement,
<br />
Le webmaster de <a href='http://www.geditech.com' target='_blank'>www.geditech.com</a>
<br />
<a href='http://www.123finances.eu/mentions_legales_rc.php' target='_blank'>Courtiers partenaires</a>
</body>
</html>";
//==========
 
//=====Création de la boundary
$boundary = "-----=".md5(rand());
//==========
 
//=====Définition du sujet.
$sujet = "Rachat crédit votre étude personnelle gratuite";
//=========
 
//=====Création du header de l'e-mail.
$header = "From: \"webmaster\"<webmaster@geditech.com>".$passage_ligne;
$header.= "Reply-to: \"WeaponsB\" <webmaster@geditech.com>".$passage_ligne;
$header.= "MIME-Version: 1.0".$passage_ligne;
$header.= "Content-Type: multipart/alternative;".$passage_ligne." boundary=\"$boundary\"".$passage_ligne;
//==========
 
//=====Création du message.
$message = $passage_ligne."--".$boundary.$passage_ligne;

//=====Ajout du message au format HTML
$message.= "Content-Type: text/html; charset=\"ISO-8859-1\"".$passage_ligne;
$message.= "Content-Transfer-Encoding: 8bit".$passage_ligne;
$message.= $passage_ligne.$message_html.$passage_ligne;
//==========
$message.= $passage_ligne."--".$boundary."--".$passage_ligne;
$message.= $passage_ligne."--".$boundary."--".$passage_ligne;
//==========
 
//=====Envoi de l'e-mail.
mail($mail,$sujet,$message,$header);


    


    $_content_ = '<script type="text/javascript"><!--
google_ad_client = "ca-pub-9379055554418761";

google_ad_slot = "0519210664";
google_ad_width = 250;
google_ad_height = 250;
//-->
</script>
<script type="text/javascript" src="http://pagead2.googlesyndication.com/pagead/show_ads.js"></script>';

    // redirect
    #WGRSTUDIO or header('Refresh:120;url='.HTTP_AUTOFULL);
    return;
}else{
 $_content = '  <div class="container text-center">
                <h1>Erreur de saisie</h1>
                <p><?php echo ucfirst($prenom) ." ".ucfirst($nom); ?> votre demande n\'as pas étais enregistree.</p> 
            </div>
        </header>
        <div class="container">
        '.
         $mannees.
         $mcourriel.
         $mcode_postal.
         $mrevenus.
         $mtelephone_fix.
         $mprenom.
         $mnom.
         $madresse.
         $mville.
         $mrevenus_co.
         $mautres_revenus.
         $montant_loyer.
         $mvaleur_bien_immobilier.
         $mimmo_mois.
         $mimmo_restant.
         $mconso_mois.
         $mconso_restant.
         $mtresorerie
       .'
        <p>Remplir a nouveaux avec les bonnes données <a href="http://www.geditech.com/formulaire.htm">ici</a><p>
    </body>';
}}

$nom_prenom = htmlspecialchars($_POST['nom']);
$nom = explode(" ", $nom_prenom);
$mini_nom = $nom[0] ;
$mini_prenom = $nom[1];
$mini_tel = htmlspecialchars($_POST['telephone']);
$mini_mail = htmlspecialchars($_POST['mail_emprunteur']);
$mini_ville = htmlspecialchars($_POST['ville']);
$mini_cp = htmlspecialchars($_POST['code_postal']);

if (!isset($_POST['envoyer'])){
$_content = '
<script type="text/javascript" src="extension_formulaire/js/waves.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        Waves.displayEffect();
    });
</script>
<div id="complet">
    <div class="text-center" id="wizard-entete">
        <div class="container">
            <div class="row">
                <div class=" col-xs-offset-3 col-xs-6">
                    <h3>Rachat <span class="tailleTitre">&</span> renégociation <span class="tailleTitre">de</span> Crédits</h3>
                    <noscript>
                        <h2>Veuillez réactiver Javascript sur votre navigateur</h2>
                    </noscript>
                    <p>Votre demande en ligne
                        <br> Trouvez la banque au meilleur taux</p>
                </div>
                <div class="text-right col-xs-3">
                    <img alt="label qualite" src="extension_formulaire/img/logo-qualite2.png">
                </div>
            </div>
        </div>
    </div> 
    <form id="formulaires" class="form-horizontal inputs" action="" method="post" role="form">
        <fieldset id="situationImmo">
            <input type="text" style="display:none" id="num" name="num" value="<?php echo $nume;?>" />
            <legend class="color"><i class="fa fa-home"> </i> Situation personnelle *</legend>
            <div class="container">
                <div class="form-group">
                    <div class="text-center">
                        <div class="btn-group immo" data-toggle="buttons">
                            <label for="statut1" class="btn btn-default">
                                <input type="radio" name="statut" value="locataire" id="statut1" go="conjoint" />locataire
                            </label>
                            <label for="statut2" class="btn btn-default">
                                <input type="radio" name="statut" value="heberge" id="statut2" go="conjoint" />hébergé
                            </label>
                            <label for="statut3" class="btn btn-default">
                                <input type="radio" name="statut" value="proprietaire" id="statut3" go="conjoint" />propriétaire
                            </label>
                        </div>
                        <br>
                        <span id="alerthabitat" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar">
                        <div class="col-xs-6">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="10" style="width: 0%;">
                                    <span class="sr-only">0% Complete</span>
                                </div>
                            </div>
                            <p id="firstBar">Progression 0%
                                <p>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button id="b1" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="conjoint">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="conjoint">
            <legend class="color"><i class="fa fa-user"></i><i class="fa fa-user"></i> Co-emprunteur ou conjoint ? *</legend>
            <div class="container">
                <div class=" form-group">
                    <div class="text-center">
                        <div class="btn-group" data-toggle="buttons">
                            <label for="conjoint1" class="btn btn-default">
                                <input type="radio" name="conjoint" value="oui" id="conjoint1" go="ficp" /> oui
                            </label>
                            <label for="conjoint2" class="btn btn-default">
                                <input type="radio" name="conjoint" value="non" id="conjoint2" go="ficp" />non
                            </label>
                        </div>
                        <br>
                        <span id="alertconj" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="1" aria-valuemin="0" aria-valuemax="10" style="width: 10%;">
                                <span class="sr-only">10% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="situationImmo"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b2" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="ficp">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="ficp">
            <legend class="color"><i class="fa fa-credit-card"></i> FICP ou interdit bancaire ? *</legend>
            <div class="container">
                <div class="form-group">
                    <div class="text-center">
                        <div class="btn-group" data-toggle="buttons">
                            <label for="ficp1" class="btn btn-default">
                                <input type="radio" name="ficp" value="oui" id="ficp1" go="coordonees" /> oui
                            </label>
                            <label for="ficp2" class="btn btn-default">
                                <input type="radio" name="ficp" value="non" id="ficp2" go="coordonees" /> non
                            </label>
                        </div>
                        <br>
                        <span id="alertficp" class=" alerterreur">  </span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="2" aria-valuemin="0" aria-valuemax="10" style="width: 20%;">
                                <span class="sr-only">20% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="conjoint"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b3" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="coordonees">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>
        <fieldset id="coordonees">
            <legend class="color"><i class="fa fa-user"></i> Vos coordonées</legend>
            <div class="container">
                <div class="form-group">
                    <label for="nom" class="col-xs-4 control-label">Nom *</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input value="'.$mini_nom .'" id="nom" name="nom" type="text" class="form-control">
                        </div>
                        <span id="alertnom" class="alerterreur"> </span>
                        <span class="help-block votre"></span>
                    </div>
                    <div id="conom" class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="nomco" name="nomco" type="text" class="form-control">
                        </div>
                        <span id="alertnomco" class="alerterreur"> </span>
                        <span class="help-block">Celui du co-emprunteur</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="prenom" class="col-xs-4  control-label">Prénom *</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input value="'.$mini_prenom .'" id="prenom" name="prenom" type="text" class="form-control">
                        </div>
                        <span id="alertprenom" class="alerterreur"> </span>
                        <span class="help-block votre"></span>
                    </div>
                    <div id="coprenom" class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="prenomco" name="prenomco" type="text" class="form-control">
                        </div>
                        <span id="alertprenomco" class="alerterreur"> </span>
                        <span class="help-block">Celui du co-emprunteur</span>

                    </div>

                </div>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="3" aria-valuemin="0" aria-valuemax="10" style="width: 30%;">
                                <span class="sr-only">30% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="ficp"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b4" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="coordonees2">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="coordonees2">
            <legend class="color"><i class="fa fa-globe"></i> Vos coordonées</legend>
            <div class="container">
                <div class="form-group">
                    <label for="adresse" class="col-xs-4 control-label">Adresse *</label>
                    <div class="col-xs-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-home fa-fw"></i></span>
                            <input type="text" name="adresse" id="adresse" class="form-control" />
                        </div>
                        <span id="alertadresse" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="code_postal" class="col-xs-4 control-label">Cp *</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                            <input value="'.$mini_cp.'" type="text" name="code_postal" id="postal_code" class="form-control" />
                        </div>
                        <span id="alertcp" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="ville" class="col-xs-4 control-label">Ville</label>
                    <div class="col-xs-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input value="'.$mini_ville.'" type="text" name="ville" id="locality" class="form-control" />
                        </div>
                        <span id="alertville" class="alerterreur"></span>
                    </div>

                </div>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="4" aria-valuemax="10" style="width: 40%;">
                                <span class="sr-only">40% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="coordonees"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b5" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="coordonees3">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
                <div class="container">
        </fieldset>

        <fieldset id="coordonees3">
            <legend class="color"><i class="fa fa-exchange"></i> Vos coordonées</legend>
            <div class="container">
                <div class="form-group">
                    <label for="telephone_fix" class="col-xs-4 control-label">Téléphone *</label>
                    <div class="col-xs-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                            <input value="'.$mini_tel.'" id="telephone_fix" name="telephone_fix" type="tel" class="form-control">
                        </div>
                        <span id="alerttel" class="alerterreur"></span>
                    </div>
                </div>
                <!--
                <div class="form-group">
                    <label class="col-xs-4 control-label">Portable</label> 
                    <div class="col-xs-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input type="text" name="telephone_gsm" id="telephone_gsm" class="borduregris"/>
                        </div>
                    </div>
                </div>
                -->
                <div class="form-group">
                    <label for="courriel" class="col-xs-4 control-label">Mail *</label>
                    <div class="col-xs-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                            <input value="'.$mini_mail .'" type="email" name="courriel" id="courriel" class="form-control" />
                        </div>
                        <span id="alertmail" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="5" aria-valuemin="0" aria-valuemax="10" style="width: 50%;">
                                <span class="sr-only">50% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class=" col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="coordonees2"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b6" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="personelles">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="personelles">
            <legend class="color"><i class="fa fa-user fa-fw"></i> Vos données personnelles</legend>
            <div class="container">
                <div class="form-group">
                    <label for="situationM" class="col-xs-4 control-label">Situation matrimoniale</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="situationM" id="situationM" class="form-control">
                                <option value="Celibataire">Célibataire</option>
                                <option value="Marie">Marié(e)</option>
                                <option value="Union libre">Union libre</option>
                                <option value="divorce(e)">Divorcé(e)</option>
                                <option value="Veuf">Veuf(ve)</option>

                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-xs-4 control-label" for="annees">Anneés de naissance *</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                            <input placeholder="AAAA" type="text" name="annees" id="annees" class="form-control" />
                        </div>
						<span class="help-block">La votre</span>
                        <span id="alertdate" class="alerterreur"></span>
                    </div>
					<div id="coemprunteurA">
						<div class="col-xs-4">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
								<input placeholder="AAAA" type="text" name="annees_co" id="annees_co" class="form-control"/>
							</div>
							 <span class="help-block">Celle du co-emprunteur</span>
						</div>
					</div>
                </div>
                <div class="form-group">
                    <label for="nbrenfant" class="col-xs-4 control-label">Nombre d\'enfant(s) </label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-users fa-fw"></i></span>
                            <select name="nbrenfant" id="nbrenfant" class="form-control">
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                        <span class="help-block">de - 18 ans</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="emprunteur_profession" class="col-xs-4 control-label">Emploi</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="emprunteur_profession" id="emprunteur_profession" class="form-control">
                                <option value="CDI">CDI</option>
                                <option value="CDD">CDD/interim</option>
                                <option value="Fonctionnaire">Fonctionnaire</option>
                                <option value="independant">Independant, Prof. libérale</option>
                                <option value="artisant">Artisan ou commerçant</option>
                                <option value="retraite">Retraité</option>
                                <option value="sans emploi">Sans emploi</option>
                                <option value="autre">Autres</option>
                            </select>
                        </div>
                        <span class="help-block votre"></span>
                    </div>
                    <div id="coemprunteurE" class="col-xs-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="co-emprunteur_profession" id="co-emprunteur_profession" class="form-control">
                                <option value="CDI">CDI</option>
                                <option value="CDD">CDD/interim</option>
                                <option value="Fonctionnaire">Fonctionnaire</option>
                                <option value="independant">Independant, Prof. libérale</option>
                                <option value="artisant">Artisan ou commerçant</option>
                                <option value="retraite">Retraité</option>
                                <option value="sans emploi">Sans emploi</option>
                                <option value="autre">Autres</option>
                            </select>
                        </div>
                        <span class="help-block">Celui du co-emprunteur</span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="6" aria-valuemin="0" aria-valuemax="10" style="width: 60%;">
                                <span class="sr-only">10% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="coordonees3"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b7" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="personelles2">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="personelles2">
            <legend class="color"><i class="fa fa-money"></i> Vos données personnelles</legend>
            <div class="container">
                <div class="form-group">
                    <label for="revenus" class="col-xs-4 control-label">Revenus mensuels *</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <input type="text" name="revenus" id="revenus" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertrevenus" class="alerterreur"></span>
                        <span class="help-block votre"></span>
                    </div>
                    <div id="coemprunteurR" class=" col-xs-4">
                        <div class="input-group">
                            <input type="text" name="revenus_co" id="revenus_co" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertrevenusco" class="alerterreur"></span>
                        <span class="help-block">Celui du co-emprunteur</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="autres_revenus" class="col-xs-4 control-label">Autres revenus</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <input type="text" name="autres_revenus" id="autres_revenus" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertautresrevenus" class="alerterreur"></span>
                    </div>
                </div>
                <div id="loyer" class=" form-group">
                    <label for="montant_loyer" class="col-xs-4 control-label">Mon loyer</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <input type="text" name="montant_loyer" id="montant_loyer" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertloyer" class="alerterreur"></span>
                    </div>
                </div>
                <div id="bienimmo" class="form-group">
                    <label for="valeur_bien_immobilier" class="col-xs-4  control-label">Valeur bien(s) immobilier(s)</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <input type="text" name="valeur_bien_immobilier" id="valeur_bien_immobilier" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertbienimmo" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="7" aria-valuemin="0" aria-valuemax="10" style="width: 70%;">
                                <span class="sr-only">70% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="personelles"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="hideImmoS" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="pretImmo">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="pretImmo">
            <legend class="color"><i class="fa fa-home"></i> Votre prêt immobilier</legend>
            <div class="container">
                <div class="form-group">
                    <label for="immo_mois" class="col-xs-4 control-label">Montant mensuel</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <input type="text" name="immo_mois" id="immo_mois" class="form-control" /><span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertimmo" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="immo_restant" class="col-xs-4 control-label">Capitaux restants dûs</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <input type="text" name="immo_restant" id="immo_restant" class="form-control" /><span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertimmo2" class="alerterreur"></span>
                    </div>

                </div>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="8" aria-valuemin="0" aria-valuemax="10" style="width: 80%;">
                                <span class="sr-only">80% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="personelles2"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b8" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="pretConso">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="pretConso">
            <legend class="color"><i class="fa fa-money"></i> Vos crédits conso</legend>
            <div class="container">
                <div class="form-group">
                    <label for="nbcredit" class="col-xs-4 control-label">Nombre de credits a regrouper</label>

                    <div class="btn-group col-xs-4" data-toggle="buttons">
                        <label class="btn btn-default">
                            <input type="radio" name="nbcredit" id="nbcredit1" value="1"/>1
                        </label>
                        <label class="btn btn-default">
                            <input type="radio" name="nbcredit" id="nbcredit2" value="2"/>2
                        </label>
                        <label class="btn btn-default">
                            <input type="radio" name="nbcredit" id="nbcredit3" value="3"/>3+
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="conso_mois" class="col-xs-4 control-label">Mensualité crédits conso </label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <input type="text" name="conso_mois" id="conso_mois" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertconso" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="conso_restant" class="col-xs-4 control-label">Capitaux restants dûs </label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <input type="text" name="conso_restant" id="conso_restant" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertcapitaux" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-xs-4 control-label" for="tresorerie">Montant trésorerie supplémentaire souhaitée</label>
                    <div class="col-xs-4">
                        <div class="input-group">
                            <input type="text" name="tresorerie" id="tresorerie" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alerttresorerie" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="9" aria-valuemin="0" aria-valuemax="10" style="width: 90%;">
                                <span class="sr-only">90% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="pretImmo"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b9" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="commentaire">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="commentaire">
            <legend class="color"><i class="fa fa-file-text"></i> Vos commentaire</legend>
            <div class="container">
                <div class="text-center form-group">
                    <label class=" control-label">Commentaires</label>
                    <div class="input-group commentaire">
                        <textarea name="commentaire" id="textcommentaire" rows="3" cols="42" title="Indiquer le montant"></textarea>
                    </div>
                </div>

                <span id="alertmerci"> </span>
                <div class="row">
                    <div class="bar col-xs-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="10" style="width: 100%;">
                                <span class="sr-only">100% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="pretConso"><i class="fa fa-caret-left"></i> Précédent</button>

                        <input id="btnsend" type="submit" name="envoyer" value="Envoyer" class="waves-effect waves-button waves-light waves-float" go="pretImmo"></input>
                    </div>
                </div>
            </div>
        </fieldset>
    </form>

    <section id="footer">
        <div class="text-center container">
            <h4 class="color">Devis de RACHAT de CREDIT</h4>
            <p>Un crédit vous engage et doit être remboursé. Vérifiez vos capacités de remboursement avant de vous engager.
                <br>Aucun versement, de quelque nature que ce soit ne peut étre exigé d\'un particulier, avant l obtention d un ou de plusieurs prêts d\'argent.</p>
        </div>
    </section>
    </div>
    <script src="extension_formulaire/js/bootstrap.min.js"></script>';

}
?>

