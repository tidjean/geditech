<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


$_content .= '<br clear="all" style="line-height:8px" />';


// check
if (!isset($_SESSION['my_account']) or !is_array($_SESSION['my_account'])) {
    $_content .= '
<h1>Accès restreint.</h1>
<p style="text-align:center;padding:10px 0;margin-top:3px; border:1px dashed red; text-decoration:blink; font-size:16px;font-weight:bold; color:red">
    En raison du caractère personnel du contenu, ce site est soumis à des restrictions utilisateurs.
    <br />
    Pour accéder à cette zone, merci de bien vouloir vous identifier.
</p>
';
    // redirect
    WGRSTUDIO or header('Refresh:5;url='.HTTP_AUTOFULL);
    return;
}


$dropdown = array();
$dropdown['emplois'] = array( //
    'a' => array( //
            'value' => "autre", //
            'label' => "Autre, inacitf, sans profession" //
            ), //
    'o' => array( //
            'value' => "independant", //
            'label' => "Artisan ou commerçant" //
            ), //
    'p' => array( //
            'value' => "independant", //
            'label' => "Assistant(e) m'aternelle" //
            ), //
    'q' => array( //
            'value' => "independant", //
            'label' => "Chef/gérant d'entreprise" //
            ), //
    'b' => array( //
            'value' => "autre", //
            'label' => "Congé parental" //
            ), //
    /*'c' => array( //
    'value' => "autre", //
    'label' => "Contrat d'accompagnement dans l'emploi (CAE)" //
    ), //*/
    'f' => array( //
            'value' => "cdd", //
            'label' => "Contrat à durée déterminée (CDD)" //
            ), //
    'm' => array( //
            'value' => "cdi", //
            'label' => "Contrat à durée indéterminée (CDI)" //
            ), //
    /*'g' => array( //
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
    ), //*/
    'r' => array( //
            'value' => "independant", //
            'label' => "Exploitant agricole" //
            ), //
    'n' => array( //
            'value' => "fonctionnaire", //
            'label' => "Fonctionnaire (contractuel, titulaire)" //
            ), //
    'd' => array( //
            'value' => "autre", //
            'label' => "Intermittent" //
            ), //
    's' => array( //
            'value' => "independant", //
            'label' => "Independant, Profession libérale" //
            ), //
    'e' => array( //
            'value' => "autre", //
            'label' => "Pré-retraite, Retraite" //
            ), //
    /*'j' => array( //
    'value' => "cdd", //
    'label' => "Stage (SIVP, rémunérés)" //
    ), //*/
    'k' => array( //
            'value' => "cdd", //
            'label' => "Travail temporaire (Intérim)" //
            ), //
    /*'l' => array( //
    'value' => "cdd", //
    'label' => "Travaux d'utilité collective (TUC)" //
    ), //*/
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


if (isset($_POST['v']) and $_POST['v'] == '2012') {
    unset($_POST['v']);

    $t = $_POST;
    unset($_POST);

    // fix
    $t['mail_emprunteur'] = $_SESSION['my_account']['email'];
    #$t['mail_emprunteur'] = strtolower($t['mail_emprunteur']);
    #!(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$t['mail_emprunteur']) and $t['mail_emprunteur'] = null;
    // detect spam
    foreach ($t as $a => $b) {
        strpos($b, '://') !== false and $t['mail_emprunteur'] = null;
        (string )$b == '0' and $t[$a] = null;
    }
    unset($a, $b);
    // si l'mail_emprunteur est un fake arrêter tout
    is_null($t['mail_emprunteur']) and exit('Hacking attempts !!!');
    // fix date : d-m-Y to Y-m-d
    !empty($t['e_date_naissance']) and $t['e_date_naissance'] = convertFormatDate($t['e_date_naissance']); # substr($t['e_date_naissance'], -4).'-'.substr($t['e_date_naissance'], 3, 2).'-'.substr($t['e_date_naissance'], 0, 2);
    !empty($t['c_date_naissance']) and $t['c_date_naissance'] = convertFormatDate($t['c_date_naissance']); # substr($t['c_date_naissance'], -4).'-'.substr($t['c_date_naissance'], 3, 2).'-'.substr($t['c_date_naissance'], 0, 2);

    empty($t['e_profession']) and $t['e_profession'] = 'none';
    empty($t['e_type_contrat']) and $t['e_type_contrat'] = 'none';
    foreach ($dropdown['emplois'] as $a => $b) {
        if ($t['e_emploi'] == $a) {
            $t['e_profession'] = $b['label'];
            $t['e_type_contrat'] = $b['value'];
        }
        if ($t['c_emploi'] == $a) {
            $t['c_profession'] = $b['label'];
            $t['c_type_contrat'] = $b['value'];
        }
    }
    unset($a, $b);
    empty($t['c_emploi']) and $t['c_profession'] = $t['c_type_contrat'] = '';


    // !isset
    !isset($t['autres']) and $t['autres'] = 'non';
    !isset($t['moyen_connu']) and $t['moyen_connu'] = 'non';


    // strtolower
    $t = array_map('strtolower', $t);

    // prepare $q
    $q = array();
    $q['nom_emprunteur'] = $t['emprunteur_nom'];
    $q['prenom_emprunteur'] = $t['emprunteur_prenom'];
    $q['date_naissance_emprunteur'] = $t['e_date_naissance'];
    $q['profession_emprunteur'] = $t['e_profession'];
    $q['anciennete_emprunteur'] = $t['e_anciennete'];
    $q['type_contrat_emprunteur'] = $t['e_type_contrat'];
    $q['nom_coemprunteur'] = $t['c_nom'];
    $q['prenom_coemprunteur'] = $t['c_prenom'];
    $q['date_naissance_coemprunteur'] = $t['c_date_naissance'];
    $q['profession_coemprunteur'] = $t['c_profession'];
    $q['anciennete_coemprunteur'] = $t['c_anciennete'];
    $q['type_contrat_coemprunteur'] = $t['c_type_contrat'];
    $q['adresse'] = $t['adresse'];
    $q['code_postal'] = $t['code_postal'];
    $q['ville'] = $t['ville'];
    $q['portable'] = $t['telephone_gsm'];
    $q['telephone'] = $t['telephone_fix'];
    $q['email'] = $t['mail_emprunteur'];
    $q['situation_famille'] = $t['situation_famille'];
    $q['nombre_enfants'] = $t['nombre_enfants'];
    $q['Revenus_nets_imposables'] = $t['e_revenus_nets_imposables'];
    $q['Revenus_nets_imposables2'] = $t['c_revenus_nets_imposables'];
    $q['revenus_fonciers'] = $t['revenus_fonciers'];
    $q['autres_revenus'] = $t['autres_revenus'];
    $q['Logement'] = $t['logement'];
    $q['loyer'] = $t['loyer'];
    $q['pension_alimentaire_versee'] = $t['pension_alimentaire_versee'];
    $q['total_solde_pret_immo_rachete'] = $t['total_solde_pret_immo_racheter'];
    $q['montant_mensualite_pret_immo'] = $t['montant_mensualite_pret_immo'];
    $q['total_solde_pret_conso_racheter'] = $t['total_solde_pret_conso_racheter'];
    $q['total_mensuel_pret'] = $t['montant_mensualite_pret_conso'];
    $q['montant_autres_dettes'] = $t['montant_autres_dettes'];
    $q['Nature_dettes'] = $t['nature_autres_dettes'];
    $q['bien_immo'] = $t['bien_immo'];
    $q['montant_investissement'] = $t['montant_investissement'];
    $q['motif'] = $t['motif'];
    $q['moyen_connu'] = $t['ficp'];
    $q['autres'] = $t['autres'];
    $q['commentaire'] = $t['commentaire'];
    // fix
    !empty($q['date_naissance_emprunteur']) and $q['date_naissance_emprunteur'] = convertFormatDate($q['date_naissance_emprunteur'], 'Y-m-d', 'd-m-Y');
    !empty($q['date_naissance_coemprunteur']) and $q['date_naissance_coemprunteur'] = convertFormatDate($q['date_naissance_coemprunteur'], 'Y-m-d', 'd-m-Y');
    #$q[''] = $t[''];

}


// check filters
if (isset($t)) {
    $_txt_filtres = array();
    #$_txt_filtres[] = "";


    ### ROUAIX

    # filtre 1
    if (!(bool)abs((int)$t['total_solde_pret_conso_racheter']) and !(bool)abs((int)$t['montant_autres_dettes'])) {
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
    $t['e_revenus_nets_imposables'] = preg_replace("/\D+/", '', (string )$t['e_revenus_nets_imposables']);
    $t['c_revenus_nets_imposables'] = preg_replace("/\D+/", '', (string )$t['c_revenus_nets_imposables']);
    if (((int)$t['e_revenus_nets_imposables'] + (int)$t['c_revenus_nets_imposables']) <= 1300) {
        $_txt_filtres[] = "vos revenus doivent être plus importants";
    }

    # filtre 5
    $t['total_solde_pret_immo_racheter'] = preg_replace("/\D+/", '', $t['total_solde_pret_immo_racheter']);
    $t['total_solde_pret_conso_racheter'] = preg_replace("/\D+/", '', $t['total_solde_pret_conso_racheter']);
    $t['montant_autres_dettes'] = preg_replace("/\D+/", '', $t['montant_autres_dettes']);
    if ((int)$t['total_solde_pret_immo_racheter'] + (int)$t['total_solde_pret_conso_racheter'] + (int)$t['montant_autres_dettes'] < 15000) {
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
    $t['montant_mensualite_pret_conso'] = preg_replace("/\D+/", '', $t['montant_mensualite_pret_conso']);
    $t['total_solde_pret_conso_racheter'] = preg_replace("/\D+/", '', $t['total_solde_pret_conso_racheter']);
    if (abs((int)$t['montant_mensualite_pret_conso']) <= 2 or abs((int)$t['total_solde_pret_conso_racheter']) <= 2) {
        $_txt_filtres[] = "on ne fais pas de rénégociation de crédit";
    }


    # filtre 8
    if ((int)$t['montant_mensualite_pret_conso'] + (int)$t['total_solde_pret_conso_racheter'] < 6000) {
        $_txt_filtres[] = "le solde total de votre prêt conso a racheter est insuffisant";
    }

    // if not allow
    if ((bool)count($_txt_filtres)) {
        unset($t);
    }


}


if (isset($t)) {

    if (HTTP_HOST == 'localhost') {
        $_content .= 'Your website run in localhost.';
        return;
    }

    // connect to db rachatdecredit.org
    $db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
    mysql_select_db('rachatde', $db_rc) or die(mysql_error($db_rc));
    mysql_ping($db_rc) or die('Not connected on RDC');
    mysql_query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;", $db_rc);


    function_exists('helper_mysql_real_escape_string') and $t = array_map('helper_mysql_real_escape_string', $t);

    // insertion dans table "dossier" de la base de données de rachatdecredit.org
    $q = sprintf("INSERT INTO `dossier` (
`nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `anciennete_emprunteur`, `type_contrat_emprunteur`,
`nom_coemprunteur`, `prenom_coemprunteur`, `date_naissance_coemprunteur`, `profession_coemprunteur`, `anciennete_coemprunteur`, `type_contrat_coemprunteur`,
`adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`,
`situation_famille`, `nombre_enfants`,
`Revenus_nets_imposables`, `Revenus_nets_imposables2`, `caf_parent`, `conge_dates`, `revenus_fonciers`, `pension_alimentaire_percue`,
`APL`, `autres_revenus`, `nature_autres_revenus`, `Logement`, `loyer`,
`hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`,
`total_solde_pret_immo_rachete`, `total_solde_pret_immo_non_rachete`, `montant_mensualite_pret_immo`,
`total_solde_pret_conso_racheter`, `total_solde_pret_conso_non_rachete`, `total_mensuel_pret`,
`montant_decouvert`, `montant_autres_dettes`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `bien_immo`,
`Indivision`, `autres_biens`, `projet`, `montant_investissement`, `apport`, `montant_apport`, `motif`, `reex`, `moyen_connu`, `autres`, `commentaire`,
`date`, `num`, `ip`)
VALUES (
'".$t['emprunteur_nom']."', '".$t['emprunteur_prenom']."', '".$t['e_date_naissance']."', '".$t['e_profession']."', '".$t['e_anciennete']."', '".$t['e_type_contrat']."',
'".$t['c_nom']."', '".$t['c_prenom']."', '".$t['c_date_naissance']."', '".$t['c_profession']."', '".$t['c_anciennete']."', '".$t['c_type_contrat']."',
'".$t['adresse']."', '".$t['code_postal']."', '".$t['ville']."', '".$t['telephone_gsm']."', '".$t['telephone_fix']."', '".$t['mail_emprunteur']."',
'".$t['situation_famille']."', '".$t['nombre_enfants']."',
'".$t['e_revenus_nets_imposables']."', '".$t['c_revenus_nets_imposables']."', '', '', '".$t['revenus_fonciers']."', '',
'', '".$t['autres_revenus']."', '', '".ucfirst($t['logement'])."', '".$t['loyer']."',
'', '".$t['pension_alimentaire_versee']."', '',
'".$t['total_solde_pret_immo_racheter']."', '', '".$t['montant_mensualite_pret_immo']."',
'".$t['total_solde_pret_conso_racheter']."', '', '".$t['montant_mensualite_pret_conso']."',
'', '".$t['montant_autres_dettes']."', '".$t['nature_autres_dettes']."', '', '', '".$t['bien_immo']."',
'', '', '', '".$t['montant_investissement']."', '', '', '".$t['motif']."', 'oui', '".$t['ficp']."', '".$t['autres']."', '".$t['commentaire']."',
'".date('ymd')."', 'Geditech', '".$_SERVER['REMOTE_ADDR']."');");
    #var_dump($q);
    mysql_query($q, $db_rc) or debug(mysql_error($db_rc), true);
    unset($q);
    mysql_close($db_rc);
    //unset($t);

    $from = "From:noreply@geditech.com<noreply@geditech.com>\n";
    $from .= "MIME-version: 1.0\n";
    $from .= "Content-type: text/html; charset= iso-8859-1\n";
    $objet = "Rachat crédit votre étude personnelle gratuite";
    $contenu = "<html><body>
<br />
<br />Votre etude personnelle : ".$t['emprunteur_nom']."
<br />
<br />Nous avons bien pris en compte votre demande, un courtier va rapidement prendre contact avec vous si votre demande est recevable.
<br />
<br />Pour les demandes inferieures à 15 000 euros il est conseillé de faire une demande de tresorerie supplémentaire ou de vous adresser directement à une société de credit <a href='http://clk.tradedoubler.com/click?p=87637&a=1647038&g=17710736' target='_blank'>Credits Sofinco</a>.
<br />Finadea est un courtier de banques spécialisé en rachat de credit pourfaire une <a href='http://clk.tradedoubler.com/click?p=75580&a=1647038&g=17461080' target='_blank'>demande en ligne</a>.
<br />Cordialement, <a href='www.geditech.com' target='_blank'>www.geditech.com</a>
<br /><br />Veuillez trouver aussi nos <a href='http://www.123finances.eu/mentions_legales_rc.php' target='_blank'>courtiers partenaires</a>
<br /></body></html>";
    mail($t['mail_emprunteur'], $objet, $contenu, $from);
    unset($objet, $contenu, $from);


    $_content .= '<p>Votre demande est bien enregistrée. Veuillez vérifier votre courriel électronique (dossier SPAM inclus). Un ou plusieurs courtiers vous contacterons très bientôt.</p>';

    unset($t);

    $_content .= '
<hr style="border-top:1px solid silver" />
<p style="text-align:center;padding:10px 0; font-size:14px">
    Autres organismes proposant de racheter vos credits.
    <script type="text/javascript"><!--
    google_ad_client = "ca-pub-9379055554418761";
    /* geditech */
    google_ad_slot = "3364066399";
    google_ad_width = 728;
    google_ad_height = 90;
    //-->
    </script>
    <script type="text/javascript"
    src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
    </script>
</p>

';


    // redirect
    #header('Refresh:30;url='.HTTP_AUTOFULL);
    return;
}

if (!isset($q)) {
    // connect to db rachatdecredit.org
    $db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
    mysql_select_db('rachatde', $db_rc) or die(mysql_error($db_rc));
    mysql_ping($db_rc) or die('Not connected on RDC');
    mysql_query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;", $db_rc);

    $q = mysql_query(sprintf("SELECT *, IF(`date` < DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 45 DAY), '%%y%%m%%d'), 'oui', NULL) as `relancer` FROM `dossier` WHERE `email` = '%s' AND `sDistribution` != '' ORDER BY `date` DESC LIMIT 1;", $_SESSION['my_account']['email']));
    if ((bool)mysql_num_rows($q)) {
        $q = mysql_fetch_assoc($q);
        unset($q['total_allocations_perçues']);
        unset($q['num'], $q['statut'], $q['ip'], $q['traitement'], $q['pass'], $q['bDistribue'], $q['dateDistribution'], $q['sDistribution']);

        foreach ($q as $a => $b) {
            if (strpos($a, 'total_allocations_per') !== false) {
                unset($q[$a]);
                break;
            }
        }
        unset($a, $b);

        // fix
        $q['date_naissance_emprunteur'] = convertFormatDate($q['date_naissance_emprunteur'], 'Y-m-d', 'd-m-Y');
        $q['date_naissance_emprunteur'] == '00-00-0000' and $q['date_naissance_emprunteur'] = null;

        $q['date_naissance_coemprunteur'] = convertFormatDate($q['date_naissance_coemprunteur'], 'Y-m-d', 'd-m-Y');
        $q['date_naissance_coemprunteur'] == '00-00-0000' and $q['date_naissance_coemprunteur'] = null;

        #debug($q);
    }
    else {
        $_content .= '
<p style="text-align:center;padding:10px 0; border:1px dashed red; text-decoration:blink; font-size:16px; color:red">
    Je ne parviens pas a retrouver votre demande. Veuillez en faire une. Merci.
</p>
';
        // redirect
        header('Refresh:5;url='.HTTP_AUTOFULL);
        return;
    }
}


/*
$_content .= '
<h1>Demande de rachat de crédit, votre étude personnelle.</h1>
<p style="text-align:center;padding:10px 0 0; font-size:17px; color:red">
Votre situation a changé ? Modifiez votre formulaire et resoumettez votre demande !
<br />
Avant de relancer votre demande de rachat de crédit, veuillez prendre connaisance
<br />
des principales raisons des refus de demande de restructuration.
</p>

<p style="text-align:left;padding:10px 0 0; font-size:14px;">
<strong>&bull; Revenus insufisants et pas de co-emprunteur - vos revenus sont insufisants.</strong>
Pour bénéficier d`un rachat de crédit vous pouvez faire appel a un co-emprunteur, ainsi vous obtenez des revenus plus importants et vous garantisez le rachat de prêt. Les revenus inferieurs a 1300 euros sont souvent considéré comme trop faibles.
<br />
<strong>&bull; CRD insufisant - le total de vos crédits à la consommation est insufisant pour effectuer un rachat de prêt.</strong>
Avez vous d`autres crédits ? Avez vous besoin d`une tresorerie supplementaire ? Si vous ajoutez un trésorerie supplémentaire pour un nouveau projet, alors le montant total de vos crédits sera suffisant pour effectuer un rachat de crédit (néanmoins attention a votre taux d`endettement!). 
</p>';
*/


$_content .= '
<table cellspacing="0" cellpadding="0" class="subheader" style="margin-left:0; margin-right:-20px">
    <tr>
        <td>
            <h1 style="margin:2px 5px 0 0;">Demande de rachat de crédit, votre étude personnelle.</h1>
            <p style="margin: 10px 10px 0 0; font-size: 15px; line-height: 21px;">
                Votre situation a changé ? Modifiez votre formulaire et resoumettez votre demande !
                <br />
                Avant de relancer votre demande de rachat de crédit, veuillez prendre connaisance des principales raisons des refus de demande de restructuration.
                <br /><br />
                <span style="color:orange;font-weight:bold; border-bottom:1px dashed orange">&bull; Revenus insufisants et pas de co-emprunteur - vos revenus sont insufisants.</span> Pour bénéficier d`un rachat de crédit vous pouvez faire appel a un co-emprunteur, ainsi vous obtenez des revenus plus importants et vous garantisez le rachat de prêt. Les revenus inferieurs a 1300 euros sont souvent considérés comme trop faibles.
                <br /><br />
                <span style="color:orange;font-weight:bold; border-bottom:1px dashed orange">&bull; CRD insufisant - le total de vos crédits à la consommation est insufisant pour effectuer un rachat de prêt.</span> Avez vous d`autres crédits ? Avez vous besoin d`une tresorerie supplementaire ? Si vous ajoutez un trésorerie supplémentaire pour un nouveau projet, alors le montant total de vos crédits sera suffisant pour effectuer un rachat de crédit (néanmoins attention a votre taux d`endettement!).
            </p>
        </td>
        <td>
            {{html_formulaire_mini}}
        </td>
    </tr>
</table>

<hr />
';


if (isset($_txt_filtres) and (bool)count($_txt_filtres)) {
    $_content .= '
<p style="text-align:left;padding:10px 0 10px 30px; border:1px dashed red; font-size:14px; color:red; font-weight:bold">
<span style="text-decoration:blink;font-size:16px;">ATTENTION !!!</span> Votre demande de rachat de crédit ne peut pas être relancée car :
<br /> &bull; '.implode('<br /> &bull; ', $_txt_filtres).'
</p>
';
}
else {
    $_content .= '
<!--p style="text-align:center;padding:10px 0; font-size:16px; color:red">
    En tenant compte des informations ci-dessus, veuillez compléter tous les champs du formulaire.
</p-->
';
}


// calcul taux endettement
$_taux_endettement = number_format(((int)$q['total_mensuel_pret'] + (int)$q['montant_mensualite_pret_immo'] + $q['loyer']) * 100 / ((int)$q['Revenus_nets_imposables'] + (int)$q['Revenus_nets_imposables2'] + (int)$q['revenus_fonciers'] + (int)$q['autres_revenus']), 0);


$_content .= '
<form action="{{current_url}}" method="post" target="_self" enctype="application/x-www-form-urlencoded" id="v2012">

    <p>
        <br />
        <span style="float:right;">Sous réserve des données fournis, votre taux d`endéttement actuel est de <strong>'.$_taux_endettement.'%</strong></span>
    </p>

    <fieldset>
        <legend>Demandeur(s)</legend>
        <table cellpadding="0" cellspacing="2" class="table" style="width:50%; float: left; clear: both;">
            <caption>Emprunteur</caption>
            <tr>
                <td><span>Vos nom et prénom(s)</span></td>
                <td>
                    <input type="text" name="emprunteur_nom" value="'.$q['nom_emprunteur'].'" maxlength="30" title="Nom" style="width:100px" />
                    <input type="text" name="emprunteur_prenom" value="'.$q['prenom_emprunteur'].'" maxlength="60" title="Prénom(s)" style="width:135px" />
                </td>
            </tr>
            <tr>
                <td><span>Date de naissance</span></td>
                <td><input type="text" name="e_date_naissance" value="'.$q['date_naissance_emprunteur'].'" maxlength="10" size="10" title="Date de naissance (format: jj-mm-aaaa)" onkeypress="javascript:isNumberKey(event)" /><em>jj-mm-aaaa</em></td>
            </tr>
            <tr>
                <td><span>Emploi</span></td>
                <td>
                    <select name="e_emploi" title="Selectionnez votre emploi" style="width: 243px;">';

foreach ($dropdown['emplois'] as $a => $b) {
    $_content .= '<option value="'.$a.'"'.(strtolower($q['type_contrat_emprunteur']) == $b['value']?' selected="selected"':'').'>'.$b['label'].'</option>';
}
unset($a, $b);

$_content .= '                    </select>
                </td>
            </tr>
            <tr>
                <td><span>Ancienneté</span></td>
                <td>
                    <select name="e_anciennete" title="Selectionnez votre ancienneté chez le dernier employeur">
                        <option value="">~</option>';

foreach ($dropdown['anciennete'] as $a => $b) {
    $_content .= '<option value="'.$a.'"'.($q['anciennete_emprunteur'] == $a?' selected="selected"':'').'>'.$b.'</option>';
}
unset($a, $b);

$_content .= '                    </select>
                </td>
            </tr>
        </table>

        <table cellpadding="0" cellspacing="2" class="table'.(empty($q['nom_coemprunteur'])?' red':'').'" style="width:49%; float: right; clear: right;">
            <caption>Co-emprunteur ou conjoint(e)</caption>
            <tr>
                <td><span>Son nom et prénom(s)</span></td>
                <td>
                    <input type="text" name="c_nom" value="'.$q['nom_coemprunteur'].'" maxlength="30" title="Nom" style="width:100px" />
                    <input type="text" name="c_prenom" value="'.$q['prenom_coemprunteur'].'" maxlength="60" title="Prénom(s)" style="width:135px" />
                </td>
            </tr>
            <tr>
                <td><span>Sa date de naissance</span></td>
                <td><input type="text" name="c_date_naissance" value="'.$q['date_naissance_coemprunteur'].'" maxlength="10" size="10" title="Date de naissance (format: jj-mm-aaaa)" onkeypress="javascript:isNumberKey(event)" /><em>jj-mm-aaaa</em></td>
            </tr>
            <tr>
                <td><span>Son emploi</span></td>
                <td>
                    <select name="c_emploi" title="Selectionnez son emploi" style="width: 243px;">
                        <option value="">~</option>';

foreach ($dropdown['emplois'] as $a => $b) {
    $_content .= '<option value="'.$a.'"'.(strtolower($q['profession_coemprunteur']) == $b['value']?' selected="selected"':'').'>'.$b['label'].'</option>';
}
unset($a, $b);

$_content .= '                    </select>
                </td>
            </tr>
            <tr>
                <td><span>Son ancienneté</span></td>
                <td>
                    <select name="c_anciennete" title="Selectionnez son ancienneté chez le dernier employeur">
                        <option value="">~</option>';

foreach ($dropdown['anciennete'] as $a => $b) {
    $_content .= '<option value="'.$a.'"'.($q['anciennete_coemprunteur'] == $a?' selected="selected"':'').'>'.$b.'</option>';
}
unset($a, $b);

$_content .= '                    </select>
                </td>
            </tr>
        </table>
    </fieldset>

    <fieldset>
        <legend>Foyer</legend>
        <table cellpadding="0" cellspacing="2" class="table" style="width:50%; float: left; clear: both;">
            <caption>Vos coordoonnées</caption>
            <tr>
                <td><span>Adresse (n°, rue)</span></td>
                <td><input type="text" name="adresse" value="'.$q['adresse'].'" maxlength="100" size="43" title="Adresse postale : numéro et rue" /></td>
            </tr>
            <tr>
                <td><span>Code postal</span></td>
                <td>
                    <input type="text" name="code_postal" value="'.$q['code_postal'].'" maxlength="5" size="5" title="Code postal de votre domicile" onkeypress="javascript:isNumberKey(event)" />
                    <span>Ville</span>
                    <input type="text" name="ville" value="'.$q['ville'].'" maxlength="30" title="Nom de la ville de votre domicile" style="width:189px" />
                </td>
            </tr>
            <tr>
                <td><span>Téléphone</span></td>
                <td>
                    <span>fixe</span>
                    <input type="text" name="telephone_fix" value="'.$q['telephone'].'" maxlength="10" size="10" title="Téléphone fixe (que des chiffres)" onkeypress="javascript:isNumberKey(event)" />
                    <span>et/ou portable</span>
                    <input type="text" name="telephone_gsm" value="'.$q['portable'].'" maxlength="10" size="10" title="Téléphone portable (que des chiffres)" onkeypress="javascript:isNumberKey(event)" style="width:80px" />
                </td>
            </tr>
            <tr>
                <td><span>E-mail</span></td>
                <td><input type="text" name="mail_emprunteur" value="'.$q['email'].'" maxlength="100" size="43" title="Votre adresse mail valide" readonly="readonly" /></td>
            </tr>
        </table>


        <table cellpadding="0" cellspacing="2" class="table" style="width:49%; float: right; clear: right;">
            <caption>Logement et situation familialle</caption>
            <tr>
                <td><span>Votre statut marital</span></td>
                <td>
                    <select name="situation_famille" title="Quel est votre statut marital?">';

foreach ($dropdown['statut_marital'] as $a => $b) {
    $_content .= '<option value="'.$a.'"'.($q['situation_famille'] == $a?' selected="selected"':'').'>'.$b.'</option>';
}
unset($a, $b);

$_content .= '                    </select>
                    <span>enfants à charge</span>
                    <select name="nombre_enfants" title="Nombre d\'enfants de moins de 16 ans à votre charge">';

for ($a = 0; $a < 10; $a++) {
    $_content .= '<option'.($q['nombre_enfants'] == $a?' selected="selected"':'').'>'.$a.'</option>';
}
unset($a);

$_content .= '                    </select>
                </td>
            </tr>
            <tr>
                <td><span>Vous êtes</span></td>
                <td>
                    <input type="radio" name="logement" value="heberge" title="Vous êtes hebergé par la famille, amis ou autre tiers"'.(strtolower($q['Logement']) == 'heberge'?' checked="checked"':'').' /><span>hebergé</span>
                    <input type="radio" name="logement" value="locataire" title="Vous occupez un logement en tant que locataire"'.((strtolower($q['Logement']) == 'locataire' or empty($q['Logement']))?' checked="checked"':'').' /><span>locataire</span>
                    <input type="radio" name="logement" value="proprietaire" title="Vous êtes proprietaire de votre logement"'.(strtolower($q['Logement']) == 'proprietaire'?' checked="checked"':'').' /><span>propriétaire</span>
                </td>
            </tr>
            <tr class="si_loc">
                <td><span>Votre loyer mensuel</span></td>
                <td><input type="text" name="loyer" value="'.$q['loyer'].'" maxlength="7" size="7" title="Montant de votre loyer (charges comprises)" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>charges comprises</em></td>
            </tr>
            <tr class="si_proprietaire">
                <td><span>Valeur bien immobilier</span></td>
                <td><input type="text" name="bien_immo" value="'.$q['bien_immo'].'" maxlength="7" size="7" title="La valeur du bien immobilier" onkeypress="javascript:isNumberKey(event)" /> &euro;</td>
            </tr>
        </table>
    </fieldset>

    <fieldset>
        <legend>Salaires, revenus et charges</legend>
        <table cellpadding="0" cellspacing="2" class="table" style="width:100%;">
            <tr>
                <td width="250"><span'.(((int)$q['Revenus_nets_imposables'] + (int)$q['Revenus_nets_imposables2'] < 1300)?' style="color:red"':'').' class="tooltip" title="Vos revenus NET imposables doivent être suffisament élevés pour pouvoir faire un rachat de crédit">Revenus NET imposables</span></td>
                <td><input type="text" name="e_revenus_nets_imposables" value="'.$q['Revenus_nets_imposables'].'" maxlength="7" size="7" title="Montant NET de vos revenus" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>votre revenu mensuel</em></td>
                <td><input type="text" name="c_revenus_nets_imposables" value="'.$q['Revenus_nets_imposables2'].'" maxlength="7" size="7" title="Montant NET de ses revenus" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>celui du co-emprunteur</em></td>
            </tr>
            <tr class="si_proprietaire">
                <td><span>Montant revenus fonciers</span></td>
                <td><input type="text" name="revenus_fonciers" value="'.$q['revenus_fonciers'].'" maxlength="7" size="7" title="Montant des revenus fonciers mensuels" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>mensuels</em></td>
                <td></td>
            </tr>
            <tr>
                <td><span>Autres revenus mensuels</span></td>
                <td><input type="text" name="autres_revenus" value="'.$q['autres_revenus'].'" maxlength="7" size="7" title="Montant des autres revenus mensuels" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>(pensions, allocations, etc.)</em></td>
                <td></td>
            </tr>
            <tr>
                <td><span>Pension(s) alimentaire(s) versée(s)</span></td>
                <td><input type="text" name="pension_alimentaire_versee" value="'.$q['pension_alimentaire_versee'].'" maxlength="7" size="7" title="Montant de la pension allimentaire versée" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>mensuels</em></td>
                <td></td>
            </tr>
        </table>
    </fieldset>

    <fieldset>
        <legend>Prêts en cours</legend>
        <table cellpadding="0" cellspacing="2" class="table'.(((int)$q['total_solde_pret_conso_racheter'] + (int)$q['total_solde_pret_immo_rachete'] + (int)$q['montant_autres_dettes'] < 15000)?' red':'').'" style="width:100%;">
            <tr>
                <td width="250"><span class="tooltip" title="Si le montant total de vos crédits à la consommation est inférieur à 15000 €, c`est insuffisant pour faire un rachat de crédit, mais si vous ajoutez une trésorerie supplémentaire ou un nouveau crédit a racheter, alors la somme sera peut-être atteinte.">Crédits consommation restant dûs</span></td>
                <td><input type="text" name="total_solde_pret_conso_racheter" value="'.$q['total_solde_pret_conso_racheter'].'" maxlength="7" size="7" title="Solde prêt consommation a racheter (total arrondi)" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>montant total</em></td>
                <td><input type="text" name="montant_mensualite_pret_conso" value="'.$q['total_mensuel_pret'].'" maxlength="7" size="7" title="Montant de la mensualité du prêt consommation" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>mensualité</em></td>
            </tr>
            <tr class="si_proprietaire">
                <td><span>Crédits immobiliers restant dûs</span></td>
                <td><input type="text" name="total_solde_pret_immo_racheter" value="'.$q['total_solde_pret_immo_rachete'].'" maxlength="7" size="7" title="Solde prêt immobilier a racheter (total arrondi)" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>montant total</em></td>
                <td><input type="text" name="montant_mensualite_pret_immo" value="'.$q['montant_mensualite_pret_immo'].'" maxlength="7" size="7" title="Montant de la mensualité du prêt immobilier" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>mensualité</em></td>
            </tr>
            <tr>
                <td><span>Autres dettes et leurs nature</span></td>
                <td><input type="text" name="montant_autres_dettes" value="'.$q['montant_autres_dettes'].'" maxlength="7" size="7" title="Montant des autres dettes (total arrondi)" onkeypress="javascript:isNumberKey(event)" /> &euro;<em>montant total</em></td>
                <td><input type="text" name="nature_autres_dettes" value="'.$q['Nature_dettes'].'" maxlength="50" size="30" title="La nature des dettes" /><em>champ libre</em></td>
            </tr>
        </table>
    </fieldset>

    <fieldset>
        <legend>Infos complémentaires</legend>
        <table cellpadding="0" cellspacing="2" class="table" style="width:50%; float: left; clear: both;">
            <caption>Divers</caption>
            <tr>
                <td><span'.(((int)$q['montant_investissement'] < 3000)?' style="color:red"':'').' class="tooltip" title="Si vous ajoutez un trésorerie supplémentaire pour un nouveau projet, alors le montant total de vos crédits consommation a racheter sera plus important et vous permettra peut-être de bénéficier d`un rachat de crédit (néanmoins attention a votre taux d`endettement!).">Trésorerie supplémentaire souhaitée</span></td>
                <td><input type="text" name="montant_investissement" value="'.$q['montant_investissement'].'" maxlength="7" size="7" title="Indiquez le montant de la trésorerie supplémentaire souhaitée" onkeypress="javascript:isNumberKey(event)" /> &euro;</td>
            </tr>
            <tr>
                <td><span>Motif de la demande de financement</span></td>
                <td><input type="text" name="motif" value="'.$q['motif'].'" maxlength="100" title="Motif de la demande de financement" style="width:130px" /></td>
            </tr>
            <tr>
                <td><span>Êtes-vous FICP ?</span></td>
                <td>
                    <input type="radio" name="ficp" value="oui" title="Oui"'.(strtolower($q['moyen_connu']) == 'oui'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="ficp" value="non" title="Non"'.((strtolower($q['moyen_connu']) == 'non' or empty($q['moyen_connu']))?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
            <tr>
                <td><span>Êtes-vous intérdit bancaire, chéquier, CB ?</span></td>
                <td>
                    <input type="radio" name="autres" value="oui" title="Oui"'.(strtolower($q['autres']) == 'oui'?' checked="checked"':'').' /><span>oui</span>
                    <input type="radio" name="autres" value="non" title="Non"'.((strtolower($q['autres']) == 'non' or empty($q['autres']))?' checked="checked"':'').' /><span>non</span>
                </td>
            </tr>
        </table>

        <table cellpadding="0" cellspacing="2" class="table" style="width:49%; float: right; clear: right;">
            <caption>Eléments pouvant compléter votre dossier</caption>
            <tr>
                <td><textarea name="commentaire" rows="7" cols="18" title="Précisez tout elément pouvant compléter votre dossier" style="width:382px; height:70px; overflow:visible">'.$q['commentaire'].'</textarea></td>
            </tr>
        </table>
    </fieldset>

    <p style="padding:0;margin:0; font-size:11px; text-align:left;">
      Si le total de vos crédit consommation a racheter est insuffisant vous pouvez contacter :<img src="http://ad.zanox.com/ppv/?18799481C1162786223" align="bottom" width="1" height="1" border="0" hspace="1"><a href="http://ad.zanox.com/ppc/?18799481C1162786223T" target="_blank"> Le rachats de crédits avec Cofidis ! </a>  </p>
    <p>
        <span>Vos données concernant cette demande sont transférées de manière confidentielle.</span>
        <input type="hidden" name="v" value="2012" />
        <input type="submit" value="Relancez" title="Relancez votre demande" />
    </p>

</form>

<script src="assets/jquery.maskedinput.js" type="text/javascript" charset="utf-8"></script>
<script type="text/javascript" charset="utf-8">$(document).ready(function(){$("input[name$=date_naissance]").mask("99-99-9999");});</script>

';

#$_content .= '<script src="assets/jquery.tooltip.js" type="text/javascript" charset="utf-8"></script>';


$_content .= '
<hr style="border-top:1px solid silver" />
<p style="text-align:center;padding:10px 0; font-size:14px">
    Autres organismes proposant de racheter vos credits.
    <script type="text/javascript"><!--
    google_ad_client = "ca-pub-9379055554418761";
    /* geditech */
    google_ad_slot = "3364066399";
    google_ad_width = 728;
    google_ad_height = 90;
    //-->
    </script>
    <script type="text/javascript"
    src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
    </script>
</p>
';


// close db
mysql_ping($db_rc) and mysql_close($db_rc);
unset($db_rc);


return;


/*
ideea este ca un cron sa trimita mailuri la toate row-urile din dossier unde un camp anume este egal cu sa zicem "relance".
de fiecare date in orice script un lead nu trece de filtrele puse de afiliati atunci acel câmp sa fie modificat din nul in "relance".



*/
