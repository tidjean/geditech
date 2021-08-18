<?php
$ip = (getenv("HTTP_X_FORWARDED_FOR")?getenv("HTTP_X_FORWARDED_FOR"):getenv("REMOTE_ADDR")); //($ip tiens sur 1 seule ligne)
if ($ip == "64.41.82.244") // c'est sûrement dû à un robot
    {
    echo "erreur de saisie du formulaire : adresse incorrecte <br /> Veuillez recommencer (fleche gauche) de votre navigateur !!!";
    exit();
}
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));
$html['script_more']='<script type="text/javascript" src="js/assurance.js"></script>';

#$_content .= '<h1>L’assurance de crédit ou rachat de crédits.</h1>';
#$_content .= '<br clear="all" style="line-height:8px" />';
// check
if (!WGRSTUDIO and isset($_SESSION['already_assurance_pret']) and (bool) $_SESSION['already_assurance_pret']) {
    $_content .= '
	<div class="container">
		<p class="restreint"">
			Vous avez déjà effectué une demande d`étude pour une assurance de prêt.
			<br />
			Si vous n`avez pas de réponse c`est qu`elle n`as pas encore été traitée.
			<br />
			Merci de patienter 48h de plus ou de nous contacter !
		</p>
</div>
';
    #return;
}


$dropdown = array();
$dropdown['statut'] = array(//
    'Cadre' => "Cadre", //
    'AssimileCadre' => "Assimilé cadre", //
    'SalarieNonCadre' => "Salarié non cadre", //
    'ProfessionLiberale' => "Profession libérale", //
    'Artisan' => "Artisan", //
    'Commercant' => "Commerçant", //
    'ExploitantAgricole' => "Exploitant agricole", //
    'Intermittent' => "Intermittent", //
    'RetraiteCadreOuAssimileOuLiberale' => "Retraité(e) ou Assimilé(e) Cadre", //
    'RetraiteAutre' => "Retraité(e) Autre (non cadre)", //
    'SansProfession' => "Sans profession", //
);


// reset
$q = array();
$q['codeapporteur'] = "2321";
$q['numContrat'] = "03/7266";
$q['str'] = "afpJQwpoI1"; // aleatoire
$q['nb_emprunteur'] = "1"; // 2 si co-emprunteur
$q['optin'] = "0";
$q['autreProduits'] = "undefined";
// coordonnées
$q['email'] = "";
$q['telephone'] = "";
$q['mobile'] = "";
$q['adresse'] = "";
$q['codepostal'] = "";
$q['ville'] = "";
// emprunteur
$q['civilite'] = "Mr"; // Mr;Mlle;Mme
$q['nom'] = "";
$q['prenom'] = "";
$q['datenaissance'] = ""; // d/m/Y
$q['fumeur'] = "0"; // 1 si fumeur
$q['profession'] = "";
$q['statut'] = "SansProfession";
// emprunteur autres
$q['optionSenior'] = "undefined";
$q['epargne'] = "0";
$q['manuel'] = "0"; // 1 si travail manuel
$q['hauteur'] = "0"; // 1 si travail en hauteur
$q['nbkm'] = "0"; // 1 si plus de 1500km par an
$q['formule'] = "DC - PTIA"; // DC - PTIA;DC - PTIA - IPT - ITT;DC - PTIA - IPT - ITT - PE
// co-emprunteur
$q['civilite_coemprunteur'] = "";
$q['nom_coemprunteur'] = "";
$q['prenom_coemprunteur'] = "";
$q['datenaissance_coemprunteur'] = ""; // d-m-Y
$q['fumeur_coemprunteur'] = ""; // 1 si fumeur
$q['profession_coemprunteur'] = "";
$q['statut_coemprunteur'] = "";
// co-emprunteur autres
$q['optionSenior_coemprunteur'] = "undefined";
$q['epargne_coemprunteur'] = "0";
$q['manuel_coemprunteur'] = ""; // 1 si travail manuel
$q['hauteur_coemprunteur'] = ""; // 1 si travail en hauteur
$q['nbkm_coemprunteur'] = ""; // 1 si plus de 1500km par an
$q['formule_coemprunteur'] = "DC - PTIA"; // DC - PTIA;DC - PTIA - IPT - ITT;DC - PTIA - IPT - ITT - PE
// autres
$q['nb_prets'] = '1';
$q['montant_total_prets'] = '';
$q['situationProjet'] = "Debut"; // Debut;Recherche;Compromis
$q['commentaire'] = "";

// connect to db rachatdecredit.org
$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
mysql_select_db('rachatde', $db_rc) or die(mysql_error($db_rc));
mysql_ping($db_rc) or die('Not connected on RDC');


// process post
if (isset($_POST['_produit']) and $_POST['_produit'] == 'assurance_pret') {
    unset($_POST['_produit']);
    $t = $_POST;


    // validate email
    !(bool) preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string) $t['email']) and $t['email'] = null;

    // prevent hack
    foreach ($t as $a => $b) {
        strpos($b, '://') !== false and $t['email'] = null;
        $t[$a] = trim(str_replace("'", '`', $b));
    }
    unset($a, $b);


    // predefine
    #$t['saved_on'] = 'NOW';
    $t['saved_on'] = date('Y-m-d H:i:s');

    // fix
    $t['datenaissance'] = convertFormatDate($t['datenaissance']);
    !empty($t['datenaissance_coemprunteur']) and $t['datenaissance_coemprunteur'] = convertFormatDate($t['datenaissance_coemprunteur']);

    if (empty($t['nom_coemprunteur']) or empty($t['prenom_coemprunteur']) or empty($t['datenaissance_coemprunteur'])) {
        unset($t['civilite_coemprunteur'], $t['nom_coemprunteur'], $t['prenom_coemprunteur'], $t['datenaissance_coemprunteur'], $t['fumeur_coemprunteur'], $t['profession_coemprunteur'], $t['statut_coemprunteur'], $t['optionSenior_coemprunteur'], $t['epargne_coemprunteur'], $t['manuel_coemprunteur'], $t['hauteur_coemprunteur'], $t['nbkm_coemprunteur'], $t['formule_coemprunteur']);
    } else {
        $t['formule_coemprunteur'] = $t['formule'];
    }


    if (!is_null($t['email'])) {

        // include db settings
        include_once (CMS_INC . 'config.inc');

        #$t = array_map('mysql_real_escape_string', $t);
        #debug(queryInsertRow('leads_assurance_pret', $t, $db), true);
        mysql_query(queryInsertRow('leads_assurance_pret', $t, $db), $db) or debug(mysql_error($db), true);

        // doublons
        $_SESSION['already_assurance_pret'] = mysql_insert_id($db);

        // mail nouveau devis
        $mail_body = $parser->parse(CMS_TPL . 'mail_nouveau_devis.tpl', array('array' => print_r($t, true)));
        $mail_p = new Mailer();
        $mail_p->IsHTML('html');
        $mail_p->SetFrom('noreply@geditech.com', 'GEDITECH Assurance pret'); // expediteur
        $mail_p->AddTo('patrick@ascourtage.fr', 'Courtier Assurance'); // destinataire
        $mail_p->AddCC('marcrenaudeaux@gmail.com', 'Marc RENAUDEAUX'); // destinataire
        #$mail_p->AddBCC(WGR_MAIL); // destinataire
        $mail_p->setSubject('Nouvelle simulation du ' . date('Y-m-d H:i') . '');
        $mail_p->MsgHTML($mail_body);
        unset($mail_body);
        HTTP_HOST == 'localhost' or $mail_p->Send();
        unset($mail_p);


        unset($t);


        $_content .= '
		<div class="container">
			<p>Votre demande est bien enregistrée. Veuillez vérifier votre courriel électronique (dossier SPAM inclus).<br />Vous allez être contacté très bientôt par l`un de nos partenaires en assurance de crédit.</p>
		</div>';
	} else {
        exit(header('Status : 404 Not Found') . header('HTTP/1.1 404 Not Found') . 'Hacking attempts !!!');
    }

    return;
}


// only if required
if (isset($_GET['ident']) and (bool) abs((int) $_GET['ident']) and isset($_GET['email']) and ! empty($_GET['email'])) {
    // validate email
    !(bool) preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string) $_GET['email']) and $_GET['email'] = null;

    // run query string
    $q1 = mysql_query(sprintf("
     SELECT
            `nom_emprunteur` as `nom`,
            `prenom_emprunteur` as `prenom`,
            DATE_FORMAT(`date_naissance_emprunteur`, '%%d-%%m-%%Y') as `datenaissance`,
            `profession_emprunteur` as `profession`,

            `nom_coemprunteur` as `nom_coemprunteur`,
            `prenom_coemprunteur` as `prenom_coemprunteur`,
            DATE_FORMAT(`date_naissance_coemprunteur`, '%%d-%%m-%%Y') as `datenaissance_coemprunteur`,
            `profession_coemprunteur` as `profession_coemprunteur`,

            `adresse` as `adresse`,
            `code_postal` as `codepostal`,
            `ville` as `ville`,
            `portable` as `mobile`,
            `telephone` as `telephone`,
            `email` as `email`,

            (`total_solde_pret_immo_rachete` + `total_solde_pret_conso_racheter`) as `montant_total_prets`,
            `commentaire` as `commentaire`

       FROM `dossier`

      WHERE `ident` = '%d' AND  `email` = '%s'

      LIMIT 1
      ;", $_GET['ident'], $_GET['email']), $db_rc) or debug(mysql_error($db_rc), true);

    // if results
    if ((bool) mysql_num_rows($q1)) {
        $q1 = mysql_fetch_assoc($q1);

        // fix
        $q1['datenaissance'] == '00-00-0000' and $q1['datenaissance'] = '';
        $q1['datenaissance_coemprunteur'] == '00-00-0000' and $q1['datenaissance_coemprunteur'] = '';

        // overwrite
        foreach ($q1 as $a => $b) {
            // replace default values
            isset($q[$a]) and $q[$a] = stripslashes(trim($b));
        }
        unset($a, $b);
    }

    // optimize
    is_resource($q1) and mysql_free_result($q1);
    unset($q1);
}
unset($_GET['ident'], $_GET['email']);


// close db
mysql_ping($db_rc) and mysql_close($db_rc);
unset($db_rc);


$_content .= '
<section id="enTete">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 ">
                <h1 class="titre">L’assurance de crédit ou rachat de crédits.</h1>
                <p><span class="color">Le saviez vous ?</span> Au moment de finaliser votre demande de credit ou de rachat de credit, la banque qui vous avancera l’argent vous demandera une assurance, bien que non obligatoire, cela securise l’organisme de pret et sans cette assurance il est possible que l’operation n’arrive pas a sont terme. La banque peut alors vous proposer son propre organisme d’assurance de prêt, mais celui ci est souvent bien plus chere que des organismes indépendants. Notre formulaire vous offre la possibilité comparer les differentes offres du marché.
                </p>
                <p><span class="color">Le saviez vous ?</span> Vous avez la possibilité de changé d’organisme d’assurance meme une fois votre pret ou regroupement de pret réaliser et cela 1 an apres la signature de votre contrat. Realisez ainsi de belles economies !
                </p>
            </div>
        </div>

        <div id="flash">
            <a class="page-scroll" href="{{current_url}}#assurance-credit">
                <object data="flash/je-fais-ma-demande-maintenant.swf" type="application/x-shockwave-flash">
                    <param name="movie" value="flash/je-fais-ma-demande-maintenant.swf">
                    <param name="quality" value="high">
                    <param name="wmode" value="transparent">
                </object>
            </a>
        </div>

    </div>
</section>
';


$_content .= '
<section id="formulaire">
    <div class="container">

        <form id="assurance-credit" class="form-horizontal" action="{{current_url}}" method="post">
            <h2 class="text-center">Assuré(s)</h2>
            <fieldset>

                <legend>Emprunteur</legend>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12 control-label" for="civilite">Civilité</label>

                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label  '.($q['civilite'] == 'Mr'?' class="btn btn-default active"':'').' class="btn btn-default" >
                            <input title="Monsieur" type="radio" name="civilite" id="civiliteMr" value="Mr" '.($q['civilite'] == 'Mr'?' checked="checked"':'').'>Mr.
                        </label>
                        <label '.($q['civilite'] == 'Mme'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Madame" type="radio" name="civilite" id="civiliteMme" value="Mme" '.($q['civilite'] == 'Mme'?' checked="checked"':'').'>Mme.
                        </label>
                        <label '.($q['civilite'] == 'Mlle'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Mademoiselle" type="radio" name="civilite" id="civiliteMlle" value="Mlle" '.($q['civilite'] == 'Mlle'?' checked="checked"':'').'>Mlle.
                        </label>
                    </div>
                </div>
                <!-- Prenom-->
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="prenom">* Prenom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input title="Prenom" id="prenom" name="prenom" type="text" class="form-control input-md" value="' . $q['prenom'] . '">
                        </div>
                    </div>
                </div>
                <!-- Nom-->
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="nom">* Nom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input title="Nom" id="nom" name="nom" type="text" class="form-control input-md" value="' . $q['nom'] . '">
                        </div>

                    </div>
                </div>
                <!-- Date de naissance-->
                <div class="form-group ">
                    <label class="col-sm-3  control-label" for="annees">Date de naissance :</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>

                            <input title="Date de naissance" placeholder="jj-mm-aaaa" id="datenaissance" name="datenaissance" type="text" class="form-control input-md" value="' . $q['datenaissance'] . '">
                        </div>
                    </div>

                </div>
                <div class="form-group ">
                    <label class="col-sm-3  control-label" for="annees">Profession</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                            <input title="profession" id="profession" name="profession" type="text" class="form-control input-md"  value="' . $q['profession'] . '">
                        </div>
                    </div>

                </div>

                <div class="form-group">
                    <!-- Emploi-->
                    <label class="col-sm-3 control-label" for="emploi">Statut :</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select id="statut" name="statut" class="form-control">

                                <!--option value="">~</option-->';
								foreach ($dropdown['statut'] as $a => $b) {
									$_content .= '<option value="' . $a . '"' . ($q['statut'] == $a ? ' selected="selected"' : '') . '>' . $b . '</option>';
								}
								unset($a, $b);

								$_content .= ' 

                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12 control-label" for="fumeur">Fumeur ?</label>
                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label '.($q['fumeur'] == '1'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Oui" type="radio" name="fumeur" id="fumeurOui" value="1" '.($q['fumeur'] == '1'?' checked="checked"':'').'>Oui
                        </label>
                        <label '.($q['fumeur'] == '1'?' class="btn btn-default':'').' class="btn btn-default active"  >
                            <input title="Non" type="radio" name="fumeur" id="fumeurNon" value="0" '.($q['fumeur'] == '0'?' checked="checked"':'').'>Non
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12  control-label" for="manuel">Travail manuel ?</label>
                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label '.($q['manuel'] == '1'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Oui" type="radio" name="manuel" id="manuelOui" value="1" '.($q['manuel'] == '1'?' checked="checked"':'').'>Oui
                        </label>
                        <label '.($q['manuel'] == '1'?' class="btn btn-default"':'').' class="btn btn-default active">
                            <input title="Non" type="radio" name="manuel" id="manuelNon" value="0" '.($q['manuel'] == '0'?' checked="checked"':'').'>Non
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12  control-label" for="hauteur">Travail en hauteur ?</label>
                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label '.($q['hauteur'] == '1'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Oui" type="radio" name="hauteur" id="hauteurOui" value="1" '.($q['hauteur'] == '1'?' checked="checked"':'').'>Oui
                        </label>
                        <label '.($q['hauteur'] == '1'?' class="btn btn-default"':'').' class="btn btn-default active">
                            <input title="Non" type="radio" name="hauteur" id="hauteurNon" value="0" '.($q['hauteur'] == '0'?' checked="checked"':'').'>Non
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12  control-label" for="nbkm">Plus de 1500km/an ?</label>
                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label '.($q['nbkm'] == '1'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Oui" type="radio" name="nbkm" id="nbkmOui" value="1" '.($q['nbkm'] == '1'?' checked="checked"':'').' >Oui
                        </label>
                        <label '.($q['nbkm'] == '1'?' class="btn btn-default"':'').' class="btn btn-default active">
                            <input title="Non" type="radio" name="nbkm" id="nbkmNon" value="0" '.($q['nbkm'] == '0'?' checked="checked"':'').'>Non
                        </label>
                    </div>
                </div>
            </fieldset>

            <div class=" text-center conjoint">
                <p class="col-xs-12" for="conjoint">Avez vous un Co-emprunteur/conjoint(e) ?</p>
                <div class="btn-group" data-toggle="buttons">
                    <label for="conjointOui" class="btn btn-default">
                        <input title="Oui" type="radio" name="conjoint" id="conjointOui" value="oui" autocomplete="off">Oui
                    </label>
                    <label for="conjointNon" class="btn btn-default active">
                        <input title="Non"  type="radio" name="conjoint" id="conjointNon" value="non" autocomplete="off">Non
                    </label>
                </div>
            </div>
            <fieldset id="conjoint">
                <legend>Co-emprunteur ou conjoint(e)</legend>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12 control-label" for="civilite_coemprunteur">Civilité</label>

                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label '.($q['civilite_coemprunteur'] == 'Mr'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Monsieur" type="radio" name="civilite_coemprunteur" id="civilite_coemprunteurMr" value="Mr" '.($q['civilite_coemprunteur'] == 'Mr'?' checked="checked"':'').'>Mr.
                        </label>
                        <label '.($q['civilite_coemprunteur'] == 'Mme'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Madame" type="radio" name="civilite_coemprunteur" id="civilite_coemprunteurMme" value="Mme" '.($q['civilite_coemprunteur'] == 'Mme'?' checked="checked"':'').'>Mme.
                        </label>
                        <label '.($q['civilite_coemprunteur'] == 'Mlle'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Mademoiselle" type="radio" name="civilite_coemprunteur" id="civilite_coemprunteurMlle" value="Mlle" '.($q['civilite_coemprunteur'] == 'Mlle'?' checked="checked"':'').'>Mlle.
                        </label>
                    </div>
                </div>
                <!-- Prenom-->
                <div class="form-group">
                    <label class="col-sm-3  control-label" for="prenom_coemprunteur">Prenom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input title="Prenom" id="prenom_coemprunteur" name="prenom_coemprunteur" type="text" class="form-control input-md" value="' . $q['prenom_coemprunteur'] . '">
                        </div>
                    </div>
                </div>
                <!-- Nom-->
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="nom_coemprunteur"> Nom : </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input title="Nom" id="nom_coemprunteur" name="nom_coemprunteur" type="text" class="form-control input-md" value="' . $q['nom_coemprunteur'] . '">
                        </div>

                    </div>
                </div>
                <!-- Date de naissance-->
                <div class="form-group ">
                    <label class="col-sm-3 control-label" for="datenaissance_coemprunteur">Date de naissance :</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>

                            <input title="Date de naissance" placeholder="jj-mm-aaaa" id="datenaissance_coemprunteur" name="datenaissance_coemprunteur" type="text" class="form-control input-md" value="' . $q['datenaissance_coemprunteur'] . '">
                        </div>
                    </div>

                </div>
                <div class="form-group ">
                    <label class="col-sm-3   control-label" for="annees">Profession</label>
                    <div class="col-sm-3 dates">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                            <input title="Profession" id="profession_coemprunteur" name="profession_coemprunteur" type="text" class="form-control input-md" value="' . $q['profession_coemprunteur'] . '">
                        </div>
                    </div>

                </div>

                <!-- Emploi et ancienneté-->
                <div class="form-group">
                    <!-- Emploi-->
                    <label class="col-sm-3 control-label" for="statut_coemprunteur">Statut :</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select id="statut_coemprunteur" name="statut_coemprunteur" class="form-control">';

                            foreach ($dropdown['statut'] as $a => $b) {
                                $_content .= '<option value="' . $a . '"' . ($q['statut_coemprunteur'] == $a ? ' selected="selected"' : '') . '>' . $b . '</option>';
                            }
                            unset($a, $b);

                            $_content .= ' 

                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12 control-label" for="fumeur">Fumeur ?</label>
                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label '.($q['fumeur_coemprunteur'] == '1'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Oui" type="radio" name="fumeur" id="fumeurOui" value="1" '.($q['fumeur_coemprunteur'] == '1'?' checked="checked"':'').'>Oui
                        </label>
                        <label '.($q['fumeur_coemprunteur'] == '1'?' class="btn btn-default"':'').' class="btn btn-default active">
                            <input title="Non" type="radio" name="fumeur" id="fumeurNon" value="0" '.($q['fumeur_coemprunteur'] == '0'?' checked="checked"':'').'>Non
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12  control-label" for="manuel">Travail manuel ?</label>
                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label '.($q['manuel_coemprunteur'] == '1'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Oui" type="radio" name="manuel" id="manuelOui" value="1" '.($q['manuel_coemprunteur'] == '1'?' checked="checked"':'').'>Oui
                        </label>
                        <label '.($q['manuel_coemprunteur'] == '0'?' class="btn btn-default"':'').' class="btn btn-default active">
                            <input title="Non" type="radio" name="manuel" id="manuelNon" value="0" '.($q['manuel_coemprunteur'] == '0'?' checked="checked"':'').'>Non
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12  control-label" for="hauteur">Travail en hauteur ?</label>
                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label '.($q['hauteur_coemprunteur'] == '1'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Oui" type="radio" name="hauteur" id="hauteurOui" value="1" '.($q['hauteur_coemprunteur'] == '1'?' checked="checked"':'').'>Oui
                        </label>
                        <label '.($q['hauteur_coemprunteur'] == '1'?' class="btn btn-default"':'').' class="btn btn-default active">
                            <input title="Non" type="radio" name="hauteur" id="hauteurNon" value="0" '.($q['hauteur_coemprunteur'] == '0'?' checked="checked"':'').' >Non
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 col-xs-12  control-label" for="nbkm">Plus de 1500km/an ?</label>
                    <div class="btn-group col-sm-5" data-toggle="buttons">
                        <label '.($q['nbkm_coemprunteur'] == '1'?' class="btn btn-default active"':'').' class="btn btn-default">
                            <input title="Oui" type="radio" name="nbkm" id="nbkmOui" value="1" '.($q['nbkm_coemprunteur'] == '1'?' checked="checked"':'').'>Oui
                        </label>
                        <label '.($q['nbkm_coemprunteur'] == '1'?' class="btn btn-default"':'').' class="btn btn-default active">
                            <input title="Non" type="radio" name="nbkm" id="nbkmNon" value="0" '.($q['nbkm_coemprunteur'] == '0'?' checked="checked"':'').'>Non
                        </label>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Vos coordoonnées</legend>
                <!-- Adresse-->
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="adresse">* Adresse (n°,rue...) : </label>
                    <div class="col-sm-8">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-home fa-fw"></i></span>
                            <input title="Adresse" id="adresse" name="adresse" type="text" class="form-control input-md" value="' . $q['adresse'] . '">
                        </div>
                    </div>
                </div>
                <!-- Code postal et ville-->
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="codepostal">* Code postal:</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                            <input title="Code postale" id="codepostal" name="codepostal" type="text" class="form-control input-md"  value="' . $q['codepostal'] . '">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="ville">* Ville :</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                            <input title="Ville" id="locality" name="ville" type="text" class="form-control input-md" value="' . $q['ville'] . '">
                        </div>
                    </div>
                </div>
                <!-- Telephone fixe protable-->
                <div class="form-group">

                    <label class="col-sm-3 control-label" for="telephone">* Télephone fixe :</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                            <input title="Telephone fixe" id="telephone" name="telephone" type="tel" class="form-control input-md" pattern="^((\+\d{1,3}(-| )?\(?\d\)?(-| )?\d{1,5})|(\(?\d{2,6}\)?))(-| )?(\d{3,4})(-| )?(\d{4})(( x| ext)\d{1,5}){0,1}$" value="' . $q['telephone'] . '">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="mobile">Télephone portable :</label>
                    <!-- portable-->
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-mobile fa-fw"></i></span>
                            <input title="Telephone portable" id="mobile" name="mobile" type="tel" class="form-control input-md" pattern="^((\+\d{1,3}(-| )?\(?\d\)?(-| )?\d{1,5})|(\(?\d{2,6}\)?))(-| )?(\d{3,4})(-| )?(\d{4})(( x| ext)\d{1,5}){0,1}$" value="' . $q['mobile'] . '">
                        </div>
                    </div>
                </div>
                <!-- E-mail-->
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="email">* E-mail : </label>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                            <input title="Email" id="email" name="email" type="email" class="form-control input-md" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" value="' . $q['email'] . '">
                        </div>
                    </div>
                </div>
                <!-- End coordonnées -->
            </fieldset>
            <fieldset>
                <legend>Autres infos</legend>
                <!-- Emploi et ancienneté-->
                <div class="form-group">
                    <!-- Demarche-->
                    <label class="col-md-3 col-sm-4 control-label" for="situationprojet">Etape de vos demarches :</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="situationprojet" class="form-control">
                                <option value="Debut">début</option>
                                <option value="Recherche">recherche</option>
                                <option value="Compromis">compromis</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <!-- Demarche-->
                    <label class="col-md-3 col-sm-4 control-label" for="nb_prets">Nombre de prêts à assurer</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="nb_prets" class="form-control">
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option value="5">5+</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 col-sm-4 control-label" for="montant_total_prets">Montant total</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <input title="Montant total prets" id="montant_total_prets" name="montant_total_prets" type="number" class="form-control input-md" min="0" value="' . $q['montant_total_prets'] . '">
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <!-- Demarche-->
                    <label class="col-md-3 col-sm-4 control-label" for="nb_prets">Formule choisie
                        <abbr title="Perte Totale et Irréversible d`Autonomie">PTIA</abbr>
                        <abbr title="Invalidité Permanente Totale">IPT</abbr>
                        <abbr title="Incapacité Temporaire Totale">ITT</abbr>
                    </label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="formule" class="form-control">
                                <option value="DC - PTIA" title="DC - PTIA">formule obligatoire</option>
                                <option value="DC - PTIA - IPT - ITT" title="DC - PTIA - IPT - ITT">formule plus</option>
                                <option value="DC - PTIA - IPT - ITT - PE" title="DC - PTIA - IPT - ITT - PE">formule complète</option>
                            </select>

                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Détails des prêts </legend>
                <div class="pret" id="pret1">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_type_1">Type de crédit</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-money fa-fw"></i></span>

                                        <select name="pret_type_1" class="form-control">
                                            <!--option value="">&nbsp;</option-->
                                            <option value="Consommation">Prêt à la consommation</option>
                                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                                            <option value="FineParticulier">Pret in fine au particulier</option>
                                            <option value="Hypothecaire">Prêt hypothecaire</option>
                                            <option value="Relais">Prêt relais</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_duree_1">Durée (mois)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Duree" id="montant_total_prets" name="pret_duree_1" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_taux_1">Taux(%)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Taux" id="pret_taux_1" name="pret_taux_1" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_montant_1">Montant (€)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Montant" id="pret_montant_1" name="pret_montant_1" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_quotite_1">Quotité(%)</label>
                                <div class="col-lg-12">
                                    <div class="input-group">


                                        <select name="pret_quotite_1" class="form-control">
                                            <option>100</option>
                                            <option>90</option>
                                            <option>80</option>
                                            <option>70</option>
                                            <option>60</option>
                                            <option>50</option>
                                            <option>40</option>
                                            <option>30</option>
                                            <option>20</option>
                                            <option>10</option>
                                        </select>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="text-center">
                        <button type="button" class="waves-effect waves-button waves-light waves-float" id="boutonAjouter1"><i class="fa fa-plus-circle"></i> Ajouter un pret </button>
                    </div>
                </div>
                <div class="pret" id="pret2">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_type_2">Type de crédit</label>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-money fa-fw"></i></span>

                                        <select name="pret_type_2" class="form-control">
                                            <option value="">&nbsp;</option>
                                            <option value="Consommation">Prêt à la consommation</option>
                                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                                            <option value="FineParticulier">Pret in fine au particulier</option>
                                            <option value="Hypothecaire">Prêt hypothecaire</option>
                                            <option value="Relais">Prêt relais</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_duree_2">Durée (mois)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Duree" id="montant_total_prets" name="pret_duree_2" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_taux_2">Taux(%)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Taux" id="pret_taux_1" name="pret_taux_2" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_montant_2">Montant (€)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input id="pret_montant_1" name="pret_montant_2" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_quotite_2">Quotité(%)</label>
                                <div class="col-lg-12">
                                    <div class="input-group">


                                        <select name="pret_quotite_2" class="form-control">
                                            <option>100</option>
                                            <option>90</option>
                                            <option>80</option>
                                            <option>70</option>
                                            <option>60</option>
                                            <option>50</option>
                                            <option>40</option>
                                            <option>30</option>
                                            <option>20</option>
                                            <option>10</option>
                                        </select>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="text-center">
                        <button type="button" class="waves-effect waves-button waves-light waves-float" id="boutonAjouter2"><i class="fa fa-plus-circle"></i> Ajouter un pret</button>
                        <button type="button" class="waves-effect waves-button waves-light waves-float" id="boutonRetirer2"><i class="fa fa-minus-circle"></i> Retirer un pret</button>
                    </div>
                </div>
                <div class="pret" id="pret3">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_type_3">Type de crédit</label>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-money fa-fw"></i></span>
                                        <select name="pret_type_3" class="form-control">
                                            <option value="">&nbsp;</option>
                                            <option value="Consommation">Prêt à la consommation</option>
                                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                                            <option value="FineParticulier">Pret in fine au particulier</option>
                                            <option value="Hypothecaire">Prêt hypothecaire</option>
                                            <option value="Relais">Prêt relais</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_duree_3">Durée (mois)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Duree" id="montant_total_prets" name="pret_duree_3" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_taux_3">Taux(%)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Taux" id="pret_taux_1" name="pret_taux_3" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_montant_3">Montant (€)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Montant" id="pret_montant_1" name="pret_montant_3" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_quotite_3">Quotité(%)</label>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <select name="pret_quotite_3" class="form-control">
                                            <option>100</option>
                                            <option>90</option>
                                            <option>80</option>
                                            <option>70</option>
                                            <option>60</option>
                                            <option>50</option>
                                            <option>40</option>
                                            <option>30</option>
                                            <option>20</option>
                                            <option>10</option>
                                        </select>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="text-center">
                        <button type="button" class="waves-effect waves-button waves-light waves-float" id="boutonAjouter3"><i class="fa fa-plus-circle"></i> Ajouter un pret</button>
                        <button type="button" class="waves-effect waves-button waves-light waves-float" id="boutonRetirer3"><i class="fa fa-minus-circle"></i> Retirer un pret</button>
                    </div>
                </div>
                <div class="pret" id="pret4">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_type_4">Type de crédit</label>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-money fa-fw"></i></span>
                                        <select name="pret_type_4" class="form-control">
                                            <option value="">&nbsp;</option>
                                            <option value="Consommation">Prêt à la consommation</option>
                                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                                            <option value="FineParticulier">Pret in fine au particulier</option>
                                            <option value="Hypothecaire">Prêt hypothecaire</option>
                                            <option value="Relais">Prêt relais</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_duree_4">Durée (mois)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Duree" id="montant_total_prets" name="pret_duree_4" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_taux_4">Taux(%)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Taux" id="pret_taux_1" name="pret_taux_4" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_montant_4">Montant (€)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Montant" id="pret_montant_1" name="pret_montant_4" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_quotite_4">Quotité(%)</label>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <select name="pret_quotite_4" class="form-control">
                                            <option>100</option>
                                            <option>90</option>
                                            <option>80</option>
                                            <option>70</option>
                                            <option>60</option>
                                            <option>50</option>
                                            <option>40</option>
                                            <option>30</option>
                                            <option>20</option>
                                            <option>10</option>
                                        </select>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="text-center">
                        <button type="button" class="waves-effect waves-button waves-light waves-float" id="boutonAjouter4"><i class="fa fa-plus-circle"></i> Ajouter un pret</button>
                        <button type="button" class="waves-effect waves-button waves-light waves-float" id="boutonRetirer4"><i class="fa fa-minus-circle"></i> Retirer un pret</button>
                    </div>
                </div>
                <div class="pret" id="pret5">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_type_5">Type de crédit</label>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-money fa-fw"></i></span>
                                        <select name="pret_type_5" class="form-control">
                                            <option value="">&nbsp;</option>
                                            <option value="Consommation">Prêt à la consommation</option>
                                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                                            <option value="FineParticulier">Pret in fine au particulier</option>
                                            <option value="Hypothecaire">Prêt hypothecaire</option>
                                            <option value="Relais">Prêt relais</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_duree_5">Durée (mois)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Duree" id="montant_total_prets" name="pret_duree_5" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa  fa-calendar fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_taux_5">Taux(%)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input  title="Taux" id="pret_taux_1" name="pret_taux_5" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="col-lg-12 control-label" for="pret_montant_5">Montant (€)</label>
                                <div class="col-xs-12">
                                    <div class="input-group">
                                        <input title="Montant" id="pret_montant_1" name="pret_montant_5" type="number" class="form-control input-md" min="0">
                                        <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <!-- Demarche-->
                                <label class="col-lg-12 control-label" for="pret_quotite_5">Quotité(%)</label>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <select name="pret_quotite_5" class="form-control">
                                            <option>100</option>
                                            <option>90</option>
                                            <option>80</option>
                                            <option>70</option>
                                            <option>60</option>
                                            <option>50</option>
                                            <option>40</option>
                                            <option>30</option>
                                            <option>20</option>
                                            <option>10</option>
                                        </select>
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="text-center">
                        <button type="button" class="waves-effect waves-button waves-light waves-float" id="boutonRetirer5"><i class="fa fa-minus-circle"></i> Retirer un pret</button>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <legend>Commentaires</legend>
                <div id="commentaire" class=" form-group">
                    <label class="col-xs-12 control-label" for="element">Eléments pouvant compléter votre demande :</label>
                    <div class="text-center col-sm-6">
                        <textarea class="form-control" id="element" name="element">' . $q['commentaire'] . '</textarea>
                    </div>
                </div>
            </fieldset>
            <div class="submit text-center">
               <p>Vos données concernant cette demande sont transférées de manière confidentielle.</p>
                <input type="hidden" name="_produit" value="assurance_pret" />
                <input class="waves-effect waves-button waves-light waves-float" type="submit" value="Envoyer">
            </div>
        </form>
    </div>
</section>
';
$_content .= '
<section id="contenue">
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <div class="row">
                    <div class="col-sm-2">
                        <div class="text-center">
                            <img class="responsive-img" src="images/assuarnce4.jpg" alt="assuarnce de pret">
                        </div>
                    </div>
                    <div class="col-sm-10">
                        <p>La plupart des banques et autres organismes financiers exigent des garanties de la part de leur client, avant d’octroyer un crédit. Bien que ce ne soit pas une obligation légale, il arrive que la souscription soit réclamée avant tout octroi d’emprunt. Pendant une période prolongée, certaines banques ont poussé la pratique jusqu’à conditionner l’octroi de crédit avec la souscription d’une assurance de leur choix. Ce qui a été dénoncé et rectifié par la Loi Lagarde.

                        </p>
                    </div>
                </div>
                <h2>Les principes de l’assurance emprunteur.</h2>
                <div class="row">
                    <div class="col-sm-2">
                        <div class=" text-center">
                            <img class="responsive-img" src="images/assurance2.jpg" alt="assureur">
                        </div>
                    </div>
                    <div class="col-sm-10">
                        <p> En souscrivant une assurance emprunteur, le client fournit la garantie que son emprunt sera remboursé en totalité. C’est le montant, objet de l’emprunt, qui est couvert. Concrètement, le client va payer à l’assureur une prime. Celle-ci sera majorée de quelques frais supplémentaires, notamment pour la garantie et les frais de gestion. Cela étant, l’assureur interviendra pour rembourser la banque dans des cas précis, spécifiés clairement dans le contrat. Il s’agit notamment de la survenue d’événements tels que le débiteur ne peut plus rembourser l`organisme preteur.
                            <br> Les cas les plus courants sont l’invalidité totale ou partielle, le chômage, et parfois le décès du débiteur. Cette assurance profite donc aussi bien à la banque qu’au débiteur et à sa famille. Si en effet celui-ci devait décéder, ses héritiers n’auraient pas à rembourser l’emprunt, puisque c’est à l’assureur de le faire.
                        </p>
                    </div>
                </div>
                <h3>L’assurance collective.</h3>
                <p>
                    Lorsque le banquier propose une assurance emprunteur en même temps que l’octroi du crédit, l’on parle d’assurance crédit collective. Il s’agit effectivement d’une assurance globale conclu en prévision de garantir tous les crédits qu’elle va fournir. Les clauses sont donc, d’une certaine manière, établies de façon standard, quel que soit le profil du débiteur.</p>
                <p> Ainsi que nous l’avons mentionné précédemment, la souscription a souvent été posée par les établissements de créances comme une condition à l’octroi de prêt. Cette pratique est pourtant interdite, et <strong class="color">la Loi Lagarde </strong>a pointé du doigt les établissements qui s’y adonnaient. Certes, l’obtention de garantie est incontournable pour l’établissement préteur. Cependant, il ne peut obliger ses clients de s’assurer a un organisme tiers et independant (souvent moins chere).
                </p>
                <h3>L’assurance individuelle.</h3>
                <p>La Loi Lagarde a donc établi de manière légale les marges de liberté du débiteur tout en maintenant le principe de garanties. Les banquiers ont donc l’obligation d’informer le client sur la possibilité de choisir son propre organisme. Les établissements financiers sont donc tenus de présenter un formulaire à tout demandeur de réorganisation de finances. Ledit formulaire doit être rempli conjointement par le preteur et le client. Il s’agit de déterminer clairement, de manière conjointe, le besoin de réamenagement d’une part, et de présenter l’assureur proposé par le banquier d’autre part.
                </p>
                <p>Le client n’est pas contraint de souscrire à cette assurance emprunteur collective. Il a la possibilité d’établir une assurance de son choix, donc individuelle. Celle-ci doit toutefois fournir des garanties au moins équivalentes à celle proposée par l’organisme prêteur.
                </p>
            </div>
        </div>
    </div>
</section>
<script type="text/javascript">
$(document).ready(function () {
	$("#conjoint").hide();
	$("input[name=conjoint]").change(function () {
		if ($(this).val() == "non") {
			$("#conjoint").hide("slow");
		} else {
			$("#conjoint").show("slow");

		}
	});
});
</script>

';

return;
