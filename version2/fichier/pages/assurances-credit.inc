<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


#$_content .= '<h1>L’assurance de crédit ou rachat de crédits.</h1>';

#$_content .= '<br clear="all" style="line-height:8px" />';

// check
if (!WGRSTUDIO and isset($_SESSION['already_assurance_pret']) and (bool)$_SESSION['already_assurance_pret']) {
    $_content .= '
<p style="text-align:center;padding:10px 0; border:1px dashed red; text-decoration:blink; font-size:16px; color:red">
    Vous avez déjà effectué une demande d`étude pour une assurance de prêt.
    <br />
    Si vous n`avez pas de réponse c`est qu`elle n`as pas encore été traitée.
    <br />
    Merci de patienter 48h de plus ou de nous contacter !
</p>
';
    #return;
}


$dropdown = array();
$dropdown['statut'] = array( //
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
    !(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$t['email']) and $t['email'] = null;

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
    }
    else {
        $t['formule_coemprunteur'] = $t['formule'];
    }


    if (!is_null($t['email'])) {

        // include db settings
        include_once (CMS_INC.'config.inc');

        #$t = array_map('mysql_real_escape_string', $t);

        #debug(queryInsertRow('leads_assurance_pret', $t, $db), true);
        mysql_query(queryInsertRow('leads_assurance_pret', $t, $db), $db) or debug(mysql_error($db), true);

        // doublons
        $_SESSION['already_assurance_pret'] = mysql_insert_id($db);

        // mail nouveau devis
        $mail_body = $parser->parse(CMS_TPL.'mail_nouveau_devis.tpl', array('array' => print_r($t, true)));
        $mail_p = new Mailer();
        $mail_p->IsHTML('html');
        $mail_p->SetFrom('noreply@geditech.com', 'GEDITECH Assurance pret'); // expediteur
        $mail_p->AddTo('patrick@ascourtage.fr', 'Courtier Assurance'); // destinataire
        $mail_p->AddCC('marcrenaudeaux@gmail.com', 'Marc RENAUDEAUX'); // destinataire
        #$mail_p->AddBCC(WGR_MAIL); // destinataire
        $mail_p->setSubject('Nouvelle simulation du '.date('Y-m-d H:i').'');
        $mail_p->MsgHTML($mail_body);
        unset($mail_body);
        HTTP_HOST == 'localhost' or $mail_p->Send();
        unset($mail_p);


        unset($t);


        $_content .= '<p>Votre demande est bien enregistrée. Veuillez vérifier votre courriel électronique (dossier SPAM inclus).<br />Vous allez être contacté très bientôt par l`un de nos partenaires en assurance de crédit.</p>';
    }
    else {
        exit(header('Status : 404 Not Found').header('HTTP/1.1 404 Not Found').'Hacking attempts !!!');
    }

    return;
}


// only if required
if (isset($_GET['ident']) and (bool)abs((int)$_GET['ident']) and isset($_GET['email']) and !empty($_GET['email'])) {
    // validate email
    !(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$_GET['email']) and $_GET['email'] = null;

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
    if ((bool)mysql_num_rows($q1)) {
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
<br clear="all" style="line-height:8px" />
<table cellspacing="0" cellpadding="0" class="subheader" style="margin-left:0;margin-right:-20px">
    <tr>
        <td>
            <h1>L’assurance de crédit ou rachat de crédits.</h1>
            <p>
                <span style="color:orange;font-weight:bold; border-bottom:1px dashed orange">Le saviez vous ?</span> Au moment de finaliser votre demande de credit ou de  rachat de credit, la banque qui vous avancera l’argent vous demandera une assurance, bien que non obligatoire, cela securise l’organisme de pret et sans cette assurance il est possible que l’operation n’arrive pas a sont terme. La banque peut alors vous proposer son propre organisme d’assurance de prêt, mais celui ci est souvent bien plus chere que des organismes indépendants. Notre formulaire vous offre la possibilité comparer les differentes offres du marché.
                <br /><br />
                <span style="color:orange;font-weight:bold; border-bottom:1px dashed orange">Le saviez vous ?</span> Vous avez la possibilité de changé d’organisme d’assurance meme une fois votre pret ou regroupement de pret réaliser et cela 1 an apres la signature de votre contrat. Realisez ainsi de belles economies !
            </p>
        </td>
        <td>
            {{html_formulaire_mini}}
        </td>
    </tr>
</table>

<br clear="all" />

<div id="flash">
    <object data="flash/je-fais-ma-demande-maintenant.swf" type="application/x-shockwave-flash">
        <param name="movie" value="flash/je-fais-ma-demande-maintenant.swf" />
        <param name="quality" value="high" />
        <param name="wmode" value="transparent" />
    </object>
    <div>
        <a href="{{current_url}}#assurance-credit"></a>
    </div>
</div>
';


$_content .= '
<br clear="all" /><br />
<a name="assurance-credit"></a>
<form action="{{current_url}}" method="post" target="_self" enctype="application/x-www-form-urlencoded" id="assurance_pret">
    <fieldset>
        <legend>Assuré(s)</legend>
        <table cellpadding="0" cellspacing="2" class="table" style="width:50%; float: left; clear: both;">
            <caption>Emprunteur</caption>
            <tr>
                <td><span>Civilité</span></td>
                <td>
                    <input type="radio" name="civilite" value="Mr" title="Monsieur"'.($q['civilite'] == 'Mr'?' checked="checked"':'').' /><span>Mr.</span>
                    <input type="radio" name="civilite" value="Mme" title="Madame"'.($q['civilite'] == 'Mme'?' checked="checked"':'').' /><span>Mme.</span>
                    <input type="radio" name="civilite" value="Mlle" title="Mademoiselle"'.($q['civilite'] == 'Mlle'?' checked="checked"':'').' /><span>Mlle.</span>
                </td>
            </tr>
            <tr>
                <td><span>Vos nom et prénom(s)</span></td>
                <td>
                    <input type="text" name="nom" value="'.$q['nom'].'" maxlength="30" title="Nom" style="width:100px" />
                    <input type="text" name="prenom" value="'.$q['prenom'].'" maxlength="60" title="Prénom(s)" style="width:135px" />
                </td>
            </tr>
            <tr>
                <td><span>Date de naissance</span></td>
                <td><input type="text" name="datenaissance" value="'.$q['datenaissance'].'" maxlength="10" size="10" title="Date de naissance (format: jj-mm-aaaa)" onkeypress="javascript:isNumberKey(event)" /><em>jj-mm-aaaa</em></td>
            </tr>
            <tr>
                <td><span>Profession</span></td>
                <td><input type="text" name="profession" value="'.$q['profession'].'" title="Précisez votre profession" style="width: 243px;" /></td>
            </tr>
            <tr>
                <td><span>Statut</span></td>
                <td>
                    <select name="statut" title="Selectionnez votre statut">
                        <!--option value="">~</option-->';

foreach ($dropdown['statut'] as $a => $b) {
    $_content .= '<option value="'.$a.'"'.($q['statut'] == $a?' selected="selected"':'').'>'.$b.'</option>';
}
unset($a, $b);

$_content .= '                    </select>
                </td>
            </tr>
            <tr style="border-top:3px double silver">
                <td><span>Fumeur ?</span></td>
                <td>
                    <input type="radio" name="fumeur" value="1" title="Oui"'.($q['fumeur'] == '1'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="fumeur" value="0" title="Non"'.($q['fumeur'] == '0'?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
            <tr>
                <td><span>Travail manuel ?</span></td>
                <td>
                    <input type="radio" name="manuel" value="1" title="Oui"'.($q['manuel'] == '1'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="manuel" value="0" title="Non"'.($q['manuel'] == '0'?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
            <tr>
                <td><span>Travail en hauteur ?</span></td>
                <td>
                    <input type="radio" name="hauteur" value="1" title="Oui"'.($q['hauteur'] == '1'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="hauteur" value="0" title="Non"'.($q['hauteur'] == '0'?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
            <tr>
                <td><span>Plus de 1500km/an ?</span></td>
                <td>
                    <input type="radio" name="nbkm" value="1" title="Oui"'.($q['nbkm'] == '1'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="nbkm" value="0" title="Non"'.($q['nbkm'] == '0'?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
        </table>

        <table cellpadding="0" cellspacing="2" class="table" style="width:49%; float: right; clear: right;">
            <caption>Co-emprunteur ou conjoint(e)</caption>
            <tr>
                <td><span>Sa civilité</span></td>
                <td>
                    <input type="radio" name="civilite_coemprunteur" value="Mr" title="Monsieur"'.($q['civilite_coemprunteur'] == 'Mr'?' checked="checked"':'').' /><span>Mr.</span>
                    <input type="radio" name="civilite_coemprunteur" value="Mme" title="Madame"'.($q['civilite_coemprunteur'] == 'Mme'?' checked="checked"':'').' /><span>Mme.</span>
                    <input type="radio" name="civilite_coemprunteur" value="Mlle" title="Mademoiselle"'.($q['civilite_coemprunteur'] == 'Mlle'?' checked="checked"':'').' /><span>Mlle.</span>
                </td>
            </tr>
            <tr>
                <td><span>Son nom et prénom(s)</span></td>
                <td>
                    <input type="text" name="nom_coemprunteur" value="'.$q['nom_coemprunteur'].'" maxlength="30" title="Nom" style="width:100px" />
                    <input type="text" name="prenom_coemprunteur" value="'.$q['prenom_coemprunteur'].'" maxlength="60" title="Prénom(s)" style="width:135px" />
                </td>
            </tr>
            <tr>
                <td><span>Sa date de naissance</span></td>
                <td><input type="text" name="datenaissance_coemprunteur" value="'.$q['datenaissance_coemprunteur'].'" maxlength="10" size="10" title="Date de naissance (format: jj-mm-aaaa)" onkeypress="javascript:isNumberKey(event)" /><em>jj-mm-aaaa</em></td>
            </tr>
            <tr>
                <td><span>Sa profession</span></td>
                <td><input type="text" name="profession_coemprunteur" value="'.$q['profession_coemprunteur'].'" title="Indiquez sa profession" style="width: 243px;" /></td>
            </tr>
            <tr>
                <td><span>Son statut</span></td>
                <td>
                    <select name="statut_coemprunteur" title="Selectionnez son statut">
                        <option value="">~</option>';

foreach ($dropdown['statut'] as $a => $b) {
    $_content .= '<option value="'.$a.'"'.($q['statut_coemprunteur'] == $a?' selected="selected"':'').'>'.$b.'</option>';
}
unset($a, $b);

$_content .= '                    </select>
                </td>
            </tr>
            <tr style="border-top:3px double silver">
                <td><span>Fumeur(se) ?</span></td>
                <td>
                    <input type="radio" name="fumeur_coemprunteur" value="1" title="Oui"'.($q['fumeur_coemprunteur'] == '1'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="fumeur_coemprunteur" value="0" title="Non"'.($q['fumeur_coemprunteur'] == '0'?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
            <tr>
                <td><span>Travail manuel ?</span></td>
                <td>
                    <input type="radio" name="manuel_coemprunteur" value="1" title="Oui"'.($q['manuel_coemprunteur'] == '1'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="manuel_coemprunteur" value="0" title="Non"'.($q['manuel_coemprunteur'] == '0'?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
            <tr>
                <td><span>Travail en hauteur ?</span></td>
                <td>
                    <input type="radio" name="hauteur_coemprunteur" value="1" title="Oui"'.($q['hauteur_coemprunteur'] == '1'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="hauteur_coemprunteur" value="0" title="Non"'.($q['hauteur_coemprunteur'] == '0'?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
            <tr>
                <td><span>Plus de 1500km/an ?</span></td>
                <td>
                    <input type="radio" name="nbkm_coemprunteur" value="1" title="Oui"'.($q['nbkm_coemprunteur'] == '1'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="nbkm_coemprunteur" value="0" title="Non"'.($q['nbkm_coemprunteur'] == '0'?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
        </table>
    </fieldset>

    <fieldset>
        <legend>Coordonnées et autres infos</legend>
        <table cellpadding="0" cellspacing="2" class="table" style="width:50%; float: left; clear: both;">
            <caption>Vos coordoonnées</caption>
            <tr>
                <td><span>Adresse (n°, rue)</span></td>
                <td><input type="text" name="adresse" value="'.$q['adresse'].'" maxlength="100" size="43" title="Adresse postale : numéro et rue" /></td>
            </tr>
            <tr>
                <td><span>Code postal</span></td>
                <td>
                    <input type="text" name="codepostal" value="'.$q['codepostal'].'" maxlength="5" size="5" title="Code postal de votre domicile" onkeypress="javascript:isNumberKey(event)" />
                    <span>Ville</span>
                    <input type="text" name="ville" value="'.$q['ville'].'" maxlength="30" title="Nom de la ville de votre domicile" style="width:189px" />
                </td>
            </tr>
            <tr>
                <td><span>Téléphone</span></td>
                <td>
                    <span>fixe</span>
                    <input type="text" name="telephone" value="'.$q['telephone'].'" maxlength="10" size="10" title="Téléphone fixe (que des chiffres)" onkeypress="javascript:isNumberKey(event)" />
                    <span>et/ou portable</span>
                    <input type="text" name="mobile" value="'.$q['mobile'].'" maxlength="10" size="10" title="Téléphone portable (que des chiffres)" onkeypress="javascript:isNumberKey(event)" style="width:80px" />
                </td>
            </tr>
            <tr>
                <td><span>E-mail</span></td>
                <td><input type="text" name="email" value="'.$q['email'].'" maxlength="100" size="43" title="Votre adresse mail valide" /></td>
            </tr>
        </table>

        <table cellpadding="0" cellspacing="2" class="table" style="width:49%; float: right; clear: right;">
            <caption>Autres infos</caption>
            <tr>
                <td><span>Etape de vos demarches</span></td>
                <td>
                    <select name="situationprojet" title="Selectionnez le stade de vos demarches">
                        <option value="Debut">début</option>
                        <option value="Recherche">recherche</option>
                        <option value="Compromis">compromis</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><span>Nombre de prêts à assurer</span></td>
                <td>
                    <select name="nb_prets" title="Selectionnez le nombre de prêts à assurer">
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                        <option value="5">5+</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><span>Montant total</span></td>
                <td><input type="text" name="montant_total_prets" value="'.$q['montant_total_prets'].'" maxlength="7" size="7" title="Total arrondi du montant à assurer" onkeypress="javascript:isNumberKey(event)" /> &euro;</td>
            </tr>
            <tr>
                <td>
                    <span>Formule choisie</span>
                    <abbr title="Perte Totale et Irréversible d`Autonomie">PTIA</abbr>
                    <abbr title="Invalidité Permanente Totale">IPT</abbr>
                    <abbr title="Incapacité Temporaire Totale">ITT</abbr>
                    <abbr title="Perte d`Emploi">PE</abbr>
                </td>
                <td>
                    <select name="formule" title="Selectionnez la formule">
                        <option value="DC - PTIA" title="DC - PTIA">formule obligatoire</option>
                        <option value="DC - PTIA - IPT - ITT" title="DC - PTIA - IPT - ITT">formule plus</option>
                        <option value="DC - PTIA - IPT - ITT - PE" title="DC - PTIA - IPT - ITT - PE">formule complète</option>
                    </select>
                </td>
            </tr>
        </table>
    </fieldset>

    <fieldset>
        <legend>Détails des prêts</legend>
        <table cellpadding="0" cellspacing="2" class="table" style="width:100%;">
            <thead>
                <tr>
                    <th width="10"></th>
                    <th>Type de crédit</th>
                    <th>Durée (mois)</th>
                    <th>Taux (%)</th>
                    <th>Montant (&euro;)</th>
                    <th>Quotité (%)</th>
                    <th width="120"></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span>1</span></td>
                    <td>
                        <select name="pret_type_1">
                            <!--option value="">&nbsp;</option-->
                            <option value="Consommation">Prêt à la consommation</option>
                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                            <option value="FineParticulier">Pret in fine au particulier</option>
                            <option value="Hypothecaire">Prêt hypothecaire</option>
                            <option value="Relais">Prêt relais</option>
                        </select>
                    </td>
                    <td><input type="text" name="pret_duree_1" maxlength="7" size="7" title="Durée" onkeypress="javascript:isNumberKey(event)" /> mois</td>
                    <td><input type="text" name="pret_taux_1" maxlength="5" size="5" title="Taux" /> %</td>
                    <td><input type="text" name="pret_montant_1" maxlength="7" size="7" title="Montant du crédit" onkeypress="javascript:isNumberKey(event)" /> &euro;</td>
                    <td>
                        <select name="pret_quotite_1" title="Quotité à assurer">
                            <option>'.implode('</option><option>', range(100, 10, 10)).'</option>
                        </select>
                        %
                    </td>
                    <td class="add_row"><strong>ajouter un prêt</strong></td>
                </tr>
                <tr style="display: none;">
                    <td><span>2</span></td>
                    <td>
                        <select name="pret_type_2">
                            <option value="">&nbsp;</option>
                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                            <option value="Consommation">Prêt à la consommation</option>
                            <option value="FineParticulier">Pret in fine au particulier</option>
                            <option value="Hypothecaire">Prêt hypothecaire</option>
                            <option value="Relais">Prêt relais</option>
                        </select>
                    </td>
                    <td><input type="text" name="pret_duree_2" maxlength="7" size="7" title="Durée" onkeypress="javascript:isNumberKey(event)" /> mois</td>
                    <td><input type="text" name="pret_taux_2" maxlength="5" size="5" title="Taux" /> %</td>
                    <td><input type="text" name="pret_montant_2" maxlength="7" size="7" title="Montant du crédit" onkeypress="javascript:isNumberKey(event)" /> &euro;</td>
                    <td>
                        <select name="pret_quotite_2" title="Quotité à assurer">
                            <option value="">&nbsp;</option><option>'.implode('</option><option>', range(100, 10, 10)).'</option>
                        </select>
                        %
                    </td>
                    <td class="add_row"><strong>ajouter un prêt</strong></td>
                </tr>
                <tr style="display: none;">
                    <td><span>3</span></td>
                    <td>
                        <select name="pret_type_3">
                            <option value="">&nbsp;</option>
                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                            <option value="Consommation">Prêt à la consommation</option>
                            <option value="FineParticulier">Pret in fine au particulier</option>
                            <option value="Hypothecaire">Prêt hypothecaire</option>
                            <option value="Relais">Prêt relais</option>
                        </select>
                    </td>
                    <td><input type="text" name="pret_duree_3" maxlength="7" size="7" title="Durée" onkeypress="javascript:isNumberKey(event)" /> mois</td>
                    <td><input type="text" name="pret_taux_3" maxlength="5" size="5" title="Taux" /> %</td>
                    <td><input type="text" name="pret_montant_3" maxlength="7" size="7" title="Montant du crédit" onkeypress="javascript:isNumberKey(event)" /> &euro;</td>
                    <td>
                        <select name="pret_quotite_3" title="Quotité à assurer">
                            <option value="">&nbsp;</option><option>'.implode('</option><option>', range(100, 10, 10)).'</option>
                        </select>
                        %
                    </td>
                    <td class="add_row"><strong>ajouter un prêt</strong></td>
                </tr>
                <tr style="display: none;">
                    <td><span>4</span></td>
                    <td>
                        <select name="pret_type_4">
                            <option value="">&nbsp;</option>
                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                            <option value="Consommation">Prêt à la consommation</option>
                            <option value="FineParticulier">Pret in fine au particulier</option>
                            <option value="Hypothecaire">Prêt hypothecaire</option>
                            <option value="Relais">Prêt relais</option>
                        </select>
                    </td>
                    <td><input type="text" name="pret_duree_4" maxlength="7" size="7" title="Durée" onkeypress="javascript:isNumberKey(event)" /> mois</td>
                    <td><input type="text" name="pret_taux_4" maxlength="5" size="5" title="Taux" /> %</td>
                    <td><input type="text" name="pret_montant_4" maxlength="7" size="7" title="Montant du crédit" onkeypress="javascript:isNumberKey(event)" /> &euro;</td>
                    <td>
                        <select name="pret_quotite_4" title="Quotité à assurer">
                            <option value="">&nbsp;</option><option>'.implode('</option><option>', range(100, 10, 10)).'</option>
                        </select>
                        %
                    </td>
                    <td class="add_row"><strong>ajouter un prêt</strong></td>
                </tr>
                <tr style="display: none;">
                    <td><span>5</span></td>
                    <td>
                        <select name="pret_type_5">
                            <option value="">&nbsp;</option>
                            <option value="AmortissableImmobilier">Prêt amortissable immobilier</option>
                            <option value="AmortissableProfessionnel">Prêt amortissable professionnel</option>
                            <option value="Consommation">Prêt à la consommation</option>
                            <option value="FineParticulier">Pret in fine au particulier</option>
                            <option value="Hypothecaire">Prêt hypothecaire</option>
                            <option value="Relais">Prêt relais</option>
                        </select>
                    </td>
                    <td><input type="text" name="pret_duree_5" maxlength="7" size="7" title="Durée" onkeypress="javascript:isNumberKey(event)" /> mois</td>
                    <td><input type="text" name="pret_taux_5" maxlength="5" size="5" title="Taux" /> %</td>
                    <td><input type="text" name="pret_montant_5" maxlength="7" size="7" title="Montant du crédit" onkeypress="javascript:isNumberKey(event)" /> &euro;</td>
                    <td>
                        <select name="pret_quotite_5" title="Quotité à assurer">
                            <option value="">&nbsp;</option><option>'.implode('</option><option>', range(100, 10, 10)).'</option>
                        </select>
                        %
                    </td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </fieldset>

    <fieldset>
        <legend>Commentaires</legend>
        <table cellpadding="0" cellspacing="2" class="table" style="width:100%;">
            <caption>Eléments pouvant compléter votre demande</caption>
            <tr>
                <td><textarea name="commentaire" rows="7" cols="20" title="Précisez tout elément pouvant compléter votre demande" style="width:99%; height:67px; overflow:visible">'.$q['commentaire'].'</textarea></td>
            </tr>
        </table>
    </fieldset>

    <p>
        <span>Vos données concernant cette demande sont transférées de manière confidentielle.</span>
        <input type="hidden" name="_produit" value="assurance_pret" />
        <input type="submit" value="Envoyer" title="Demandez votre simulation" />
    </p>

</form>

<script src="assets/jquery.maskedinput.js" type="text/javascript" charset="utf-8"></script>
<script type="text/javascript" charset="utf-8">$(document).ready(function(){$("input[name^=datenaissance]").mask("99-99-9999");});</script>
';


$_content .= '
<br /><hr /><br />
<div class="page">
    <p>
        <img src="images/assuarnce4.jpg" alt="assuarnce de pret" />
        La plupart des banques et autres organismes financiers exigent des garanties de la part de leur client, avant d’octroyer un crédit. Bien que ce ne soit pas une obligation légale, il arrive que la souscription soit réclamée avant tout octroi d’emprunt. Pendant une période prolongée, certaines banques ont poussé la pratique jusqu’à conditionner l’octroi de crédit avec la souscription d’une assurance de leur choix. Ce qui a été dénoncé et rectifié par la Loi Lagarde.
    </p>

<br clear="all" /><br />

    <h2>Les principes de l’assurance emprunteur.</h2>
    <p>
        <img src="images/assurance2.jpg" alt="assureur" />
        En souscrivant une assurance emprunteur, le client fournit la garantie que son emprunt sera remboursé en totalité. C’est le montant, objet de l’emprunt, qui est couvert. Concrètement, le client va payer à l’assureur une prime. Celle-ci sera majorée de quelques frais supplémentaires, notamment pour la garantie et les frais de gestion. Cela étant, l’assureur interviendra pour rembourser la banque dans des cas précis, spécifiés clairement dans le contrat. Il s’agit notamment de la survenue d’événements tels que le débiteur ne peut plus rembourser l`organisme preteur.
        <br />
        Les cas les plus courants sont l’invalidité totale ou partielle, le chômage, et parfois le décès du débiteur. Cette assurance profite donc aussi bien à la banque qu’au débiteur et à sa famille. Si en effet celui-ci devait décéder, ses héritiers n’auraient pas à rembourser l’emprunt, puisque c’est à l’assureur de le faire.
    </p>

    <h3>L’assurance collective.</h3>
    <p>
        Lorsque le banquier propose une assurance emprunteur en même temps que l’octroi du crédit, l’on parle d’assurance crédit collective. Il s’agit effectivement d’une assurance globale conclu en prévision de garantir tous les crédits qu’elle va fournir. Les clauses sont donc, d’une certaine manière, établies de façon standard, quel que soit le profil du débiteur.
        <br /><br />
        Ainsi que nous l’avons mentionné précédemment, la souscription a souvent été posée par les établissements de créances comme une condition à l’octroi de prêt. Cette pratique est pourtant interdite, et <strong>la Loi Lagarde </strong>a pointé du doigt les établissements qui s’y adonnaient. Certes, l’obtention de garantie est incontournable pour l’établissement préteur. Cependant, il ne peut obliger ses clients de s’assurer a un organisme tiers et independant (souvent moins chere).
    </p>

    <h3>L’assurance individuelle.</h3>
    <p>
        La Loi Lagarde a donc établi de manière légale les marges de liberté du débiteur tout en maintenant le principe de garanties. Les banquiers ont donc l’obligation d’informer le client sur la possibilité de choisir son propre organisme. Les établissements financiers sont donc tenus de présenter un formulaire à tout demandeur de réorganisation de finances. Ledit formulaire doit être rempli conjointement par le preteur et le client. Il s’agit de déterminer clairement, de manière conjointe, le besoin de réamenagement d’une part, et de présenter l’assureur proposé par le banquier d’autre part.
        <br /><br />
        Le client n’est pas contraint de souscrire à cette assurance emprunteur collective. Il a la possibilité d’établir une assurance de son choix, donc individuelle. Celle-ci doit toutefois fournir des garanties au moins équivalentes à celle proposée par l’organisme prêteur.
    </p>
</div>
';


return;
