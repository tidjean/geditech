<?php
session_start(); 
$affilie=$_GET['nume'];
$nume=$_GET['nume'];

//session_register
 $_SESSION['nume'] = (bool)abs(intval($_GET['nume']))?(int)$_GET['nume']:'mo-rac-ged';

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

$html['bootstrap']="extension_formulaire/css/bootstrap2.min.css";
include_once('extension_formulaire/dbconn.php');

if (isset($_POST['envoyer'])) {
    $telephone_gsm = "";
    $statut = $_POST['statut'];
    $num = htmlspecialchars($_POST['num']);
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
    $obligatoireSansFiltre = array('prenom', 'nom', 'adresse', 'ville');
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

        $req = $bdd->prepare("INSERT INTO dossier (`nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `profession_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `autres_revenus`, `Logement`, `loyer`, `pension_alimentaire_versee`, `total_solde_pret_immo_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_mensuel_pret`, `bien_immo`, `montant_investissement`, `reex`, `moyen_connu`, `autres`, `commentaire`, `date`, `num`, `ip`) 
	VALUES (:nom_emprunteur, :prenom_emprunteur, :date_naissance_emprunteur, :profession_emprunteur, :type_contrat_emprunteur,:nom_coemprunteur, :prenom_coemprunteur, :profession_coemprunteur, :type_contrat_coemprunteur, :adresse, :code_postal, :ville, :portable, :telephone, :email, :situation_famille, :nombre_enfants, :Revenus_nets_imposables, :Revenus_nets_imposables2, :autres_revenus, :Logement, :loyer, :pension_alimentaire_versee, :total_solde_pret_immo_rachete, :montant_mensualite_pret_immo, :total_solde_pret_conso_racheter, :total_mensuel_pret, :bien_immo, :montant_investissement, :reex, :moyen_connu, :autres, :commentaire, :date, :num, :ip);");
        $req->execute(array(
            'nom_emprunteur' => $nom,
            'prenom_emprunteur' => $prenom,
            'date_naissance_emprunteur' => $emprunteur_date_naissance,
            'profession_emprunteur' => $emprunteur_profession,
            'type_contrat_emprunteur' => $emprunteur_profession,
            'nom_coemprunteur' => $nomco,
            'prenom_coemprunteur' => $prenomco,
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
            'num' => 'www.geditech.com',
            'ip' => $_SERVER['REMOTE_ADDR']
        ));



    if (($conso_restant + $immo_restant) <= 15000) {
        $contenu_partenaire = "
Votre demande de Rachat est inferieure à 15000 euros, elle ne peut etre accepté par un courtier de banques classique vous devez faire une demande à l'organisme specialisé ci dessous :
<br /><br />
<img src='../images/fleche-orange.jpg' width='50' height='37' align='absmiddle'/>&nbsp;&nbsp;
<a href='http://clk.tradedoubler.com/click?p=87637&amp;a=1647038&amp;g=17841958' target='_blank'>
    <strong>Faire une demande de Rachat de credit entre 3000 et 15000 euros</strong>
</a>
<img src='http://impfr.tradedoubler.com/imp?type(inv)g(17841958)a(1647038)' />
<br /><br />
<img src='http://ad.zanox.com/ppv/?23687390C1994379661' align='bottom' width='1' height='1' border='0' hspace='1'>
<a href='http://ad.zanox.com/ppc/?23687390C1994379661T' target='_blank'>
    Réduisez vos mensualités sans frais de dossier : simulation en ligne !
</a>
<br /><br />
        ";
    }
    elseif ($immo_restant >= 1 and $conso_restant  <= 1) {
        $contenu_partenaire = "
        Vous avez fait une demande renégociation de credit (1 seul credit immobilier) votre demande ne peut etre traitée par un courtier ordinaire.
        <br />
        Vous devez faire appel a un courtier spécialisé en renégociation de credit, nous vous conseillons
        <br />
        <a href='http://tracker.affility.com/collecte/?action=mailredirect&amp;c=griqwpa10bgsjjooa51cntklji3510' target='_blank'>
            Meilleurtaux.com spéciliste en renégociation de credit immobilier
        </a>
        ";
    }
    else {
        $contenu_partenaire = "
       Votre demande est bien enregistrée. <br />Nous vous conseillons apres pré-etude de votre demande de faire appel à ces organismes :

   <br /> <br />
       <table width='640' border='0'>
		    <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='120' bgcolor='#EFEFEF'><a href='http://tracking.publicidees.com/clic.php?partid=23092&progid=2937&promoid=76838' target='_blank'><img src='http://tracking.publicidees.com/banner.php?partid=23092&progid=2937&promoid=76838' border='0' align='middle' /></a></td>
        <td width='306' valign='middle' bgcolor='#EFEFEF'><br /><br />
          &nbsp;&nbsp;Courtier en rachat de credit </td>
        <td width='200' bgcolor='#EFEFEF'><a href='http://tracking.publicidees.com/clic.php?partid=23092&progid=2937&promoid=76838' target='_blank'><br /><br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr>
	   <tr style='border-bottom:1px solid #333333;border-top:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td bgcolor='#EFEFEF'><a href='http://tracking.publicidees.com/clic.php?partid=23092&progid=2132&promoid=72708' target='_blank'><img src='http://tracking.publicidees.com/banner.php?partid=23092&progid=2132&promoid=72708' width='120' height='60' border='0' /></a></td>
        <td valign='middle' bordercolor='0' bgcolor='#EFEFEF'> <br />
        <br />&nbsp; Courtier en rachat de credit  </td>
        <td bgcolor='#EFEFEF'><a href='http://tracking.publicidees.com/clic.php?partid=23092&progid=2132&promoid=72708' target='_blank'><br /><br />Simulation en ligne &gt;&gt;&gt;</a></td>
      </tr>
       <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='120' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=55606&a=1363241&g=16691264&url=https://www.gemoneybank.fr/rdc/secure/regroupement-de-prets-gel.do' target='_blank'><img src='../images/ge-money-bank-logo.jpg' alt='Ge money Bank' width='120' height='60' border='0' /></a></td>
        <td width='306' valign='middle' bgcolor='#EFEFEF'><br /><br />
          &nbsp;&nbsp;Banque de   rachat de credit </td>
        <td width='200' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=55606&a=1363241&g=16691264&url=https://www.gemoneybank.fr/rdc/secure/regroupement-de-prets-gel.do' target='_blank'><br /><br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr>


    </table>

	<br /><br />
        ";
    }


    $from = "From:webmaster@geditech.com<webmaster@geditech.com>\n";
    $from .= "MIME-version: 1.0\n";
    $from .= "Content-type: text/html; charset= iso-8859-1\n";
    $objet = "Rachat crédit votre étude personnelle gratuite";
    $contenu = "<html><body>
<a href='http://www.geditech.com' target='_blank'>geditech.com</a>
<p>Etude personnelle gratuite : ".$t['emprunteur_nom']."</p>

".$contenu_partenaire."

<br /><br /><br />
Cordialement,
<br />
Le webmaster de <a href='http://www.geditech.com' target='_blank'>www.geditech.com</a>
<br />
<a href='http://www.123finances.eu/mentions_legales_rc.php' target='_blank'>Courtiers partenaires</a>
</body>
</html>";
    mail($courriel, $objet, $contenu, $from);
    unset($objet, $contenu, $from);
    unset($contenu_partenaire);

    $_content .= '<p><br /><br />Votre demande est bien enregistrée. Plusieurs courtiers vous contacterons très bientôt.<br />Vous recevrez donc plusieurs devis de courtiers différents!<br /><br /></p>';

    /* annonce desactivé */
    $_content_ = '<script type="text/javascript"><!--
google_ad_client = "ca-pub-9379055554418761";
/* RGVC */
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
                    <h3 style="text-shadow: -1px 0 0 rgba(3, 22, 46, 0.2), 2px 0 0 rgba(3, 22, 46, 0.8),0 -1px 0 rgba(3, 22, 46, 0.2),0 2px 0 rgba(3, 22, 46, 0.8);"><span style="color:#B8D3F3;font-size:30px;">Rachat <span style="font-size:14px">&</span> renégociation <span style="font-size:14px">de</span> Crédits</span></h3>
                    <noscript>
                        <h2>Veuillez réactiver Javascript sur votre navigateur</h2>
                    </noscript>
                    <p style="color:white;text-shadow: -1px 0 0 rgba(3, 22, 46, 0.2), 1px 0 0 rgba(3, 22, 46, 0.8),0 -1px 0 rgba(3, 22, 46, 0.2),0 1px 0 rgba(3, 22, 46, 0.8);">Votre demande en ligne
                        <br> Trouvez la banque au meilleur taux</p>
                </div>
                <div class="text-right col-xs-3">
                    <img style="margin-bottom:-14px;margin-top:9px" alt="label qualite" src="extension_formulaire/img/logo-qualite2.png">
                </div>
            </div>
        </div>
    </div>
    <form id="formulaires" class="form-horizontal inputs" action="" method="post" role="form" >
        <fieldset id="situationImmo">
            <input type="text" style="display:none" id="num" name="num" value="<?php echo $num;?>" />
            <legend class="color"><i class="fa fa-home"> </i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);"> Situation personnelle *</span></legend>
            <div class="container">
                <div class="form-group">
                    <div class="text-center">
                        <div class="btn-group" data-toggle="buttons">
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
            <legend class="color"><i class="fa fa-user"></i><i class="fa fa-user"></i> <span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);"> Co-emprunteur ou conjoint ? </span></legend>
            <div class="container">
                <div class=" form-group">
                    <div class="text-center">
                        <div class="btn-group" data-toggle="buttons">
                            <label for="conjoint1" class="btn btn-default">
                                <input type="radio" name="conjoint" value="oui" id="conjoint1" go="ficp" /><span class="outer"><span class="inner"></span></span> oui
                            </label>
                            <label for="conjoint2" class="btn btn-default">
                                <input type="radio" name="conjoint" value="non" id="conjoint2" go="ficp" /><span class="outer"><span class="inner"></span></span> non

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
            <legend class="color"><i class="fa fa-credit-card"></i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);">  FICP ou interdit bancaire ? </span></legend>
            <div class="container">
                <div class="form-group">
                    <div class="text-center">
                        <div class="btn-group" data-toggle="buttons">
                            <label for="ficp1" class="btn btn-default">
                                <input type="radio" name="ficp" value="oui" id="ficp1" go="coordonees" /><span class="outer"><span class="inner"></span></span> oui
                            </label>
                            <label for="ficp2" class="btn btn-default">
                                <input type="radio" name="ficp" value="non" id="ficp2" go="coordonees" /><span class="outer"><span class="inner"></span></span> non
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
            <legend class="color"><i class="fa fa-user"></i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);">  Vos coordonées</span></legend>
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
            <legend class="color"><i class="fa fa-globe"></i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);">  Vos coordonées</span></legend>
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
                            <input value="'.$mini_cp.'" type="text" name="code_postal" id="code_postal" class="form-control" />
                        </div>
                        <span id="alertcp" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="ville" class="col-xs-4 control-label">Ville *</label>
                    <div class="col-xs-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input value="'.$mini_ville.'" type="text" name="ville" id="ville" class="form-control" />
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
            <legend class="color"><i class="fa fa-exchange"></i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);">  Vos coordonées</span></legend>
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
            <legend class="color"><i class="fa fa-user fa-fw"></i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);">  Vos données personnelles</span></legend>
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
                    <div class="col-xs-3">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                            <input placeholder="ex: 1980" type="text" name="annees" id="annees" class="form-control" />
                        </div>
                        <span id="alertdate" class="alerterreur"></span>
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
            <legend class="color"><i class="fa fa-money"></i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);">  Vos données personnelles</span></legend>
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
            <legend class="color"><i class="fa fa-home"></i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);">  Votre prêt immobilier</span></legend>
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
            <legend class="color"><i class="fa fa-money"></i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);">  Vos crédits conso</span></legend>
            <div class="container">
                <div class="form-group">
                    <label for="nbcredit" class="col-xs-4 control-label">Nombre de credits a regrouper</label>

                    <div class="btn-group col-xs-4" data-toggle="buttons">
                        <label class="btn btn-default">
                            <input type="radio" name="nbcredit" id="nbcredit1" value="1">1
                        </label>
                        <label class="btn btn-default">
                            <input type="radio" name="nbcredit" id="nbcredit2" value="2">2
                        </label>
                        <label class="btn btn-default">
                            <input type="radio" name="nbcredit" id="nbcredit3" value="2">3+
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
            <legend class="color"><i class="fa fa-file-text"></i><span style="margin-left:6px;text-shadow: 1px 1px 1px rgba(0,0,0,0.2),-1px -2px 0 rgba(255,255,255,1);">  Vos commentaires</span></legend>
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

                        <input id="btnsend" type="submit" name="envoyer" value="Envoyer" class="suivant waves-effect waves-button waves-light waves-float" go="pretImmo"></input>
                    </div>
                </div>
            </div>
        </fieldset>
    </form>

    <section id="footer" style="margin-top:-9px">
        <div class="text-center container">
            <h4 class="color" style="color:white;text-shadow: -1px 0 0 rgba(3, 22, 46, 0.2), 1px 0 0 rgba(3, 22, 46, 0.8),0 -1px 0 rgba(3, 22, 46, 0.2),0 1px 0 rgba(3, 22, 46, 0.8);"><span style="">Devis de RACHAT de CREDIT</span></h4>
            <p>Un crédit vous engage et doit être remboursé. Vérifiez vos capacités de remboursement avant de vous engager.
                <br>Aucun versement, de quelque nature que ce soit ne peut étre exigé d\'un particulier, avant l obtention d un ou de plusieurs prêts d\'argent.</p>
        </div>
    </section>
    </div>
    <script src="extension_formulaire/js/bootstrap.min.js"></script>';

}
?>

