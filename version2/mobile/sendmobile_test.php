
<?php
include_once('pub-mobile.inc');
include_once('../inc/session_affiliation.inc');

session_start(); 
//(!isset($nabi) or empty($nabi) or !is_numeric((int)$nabi)) and $nabi = 'mobile-rac123fi';
$affilie=$_GET['nume'];
//$num=$_GET['num'];
$num = $_POST['nume'];
(!isset($nume) or empty($nume) or !is_numeric((int)$nabi)) and $nume = 'mo-rac-ged';
//(!isset($num) or empty($num) or !is_numeric((int)$num)) and $num = 'mobile-rac123fi';
// duplicate datas on sqlprive
//$t_duplicate_data = $_POST;
//file_exists('../inc/duplicate_rac_sqlprive.inc') and require_once ('../inc/duplicate_rac_sqlprive.inc');
//unset($t_duplicate_data);

$adresse_ip=$_SERVER["REMOTE_ADDR"];
$dates = date("ymd");

//$date_naissance_emprunteur1 = ltrim($_POST['annee_naissance_emprunteur'], "-");//+ 1987-02-02 format date a  changer
//$date_naissance_emprunteur = substr("$date_naissance_emprunteur1", 2);
$date_naissance_emprunteur = $_POST['annee_naissance_emprunteur']."03"."04";

//date_naissance_emprunteur
$nom_emprunteur = $nom = $_POST['nom']; //nom_emprunteur
$prenom_emprunteur = $prenom = $_POST['prenom']; //prenom_emprunteur
$nom_coemprunteur = $nom_coemprunteur = $_POST['nom_coemprunteur']; //nom_coemprunteur
$prenom_coemprunteur = $prenom_coemprunteur = $_POST['prenom_coemprunteur']; //prenom_emprunteur
$situation_famille = $famille = $_POST['famille']; //situation_famille
$telephone = $telephone = $_POST['telephone']; //telephone
$nombre_enfants = $nombre = $_POST['nombre']; //nombre_enfants
$contact = $_POST['contact']; //
$email = $email = $_POST['email']; //email
$cemp = $_POST['cemp']; //
$prets = $_POST['prets']; //
$nbrcredit= $_POST['nbrcredit']; //inserer dans pension_alimentaire_versee
$valeurImmo= $_POST['valeurImmo'];
$montant_mensualite_pret_immo = $mes_immo = $_POST['mes_immo']; //montant_mensualite_pret_immo
$total_solde_pret_immo_rachete = $cap_immo = $_POST['cap_immo']; //total_solde_pret_immo_rachete
$total_mensuel_pret = $mes_conso = $_POST['mes_conso']; //total_mensuel_pret
$total_solde_pret_conso_racheter = $cap_conso = $_POST['cap_conso']; //total_solde_pret_conso_racheter
$mon_souh = $_POST['mon_souh']; //
$banque = $_POST['banque']; //
$Logement = $iam = $_POST['iam']; //Logement
$loyer = $montant_loyer = $_POST['montant_loyer']; //loyer
$adresse = $adresse = $_POST['adresse']; //adresse
$code_postal = $codepostal = $_POST['codepostal']; //code_postal
$ville = $ville = $_POST['ville']; //ville
$type_contrat_emprunteur = $travail = $_POST['travail']; //type_contrat_emprunteur
$type_contrat_coemprunteur = $travail_co = $_POST['travail_co']; //type_contrat_coemprunteur
$profession_emprunteur = $_POST["travail"];
$profession_coemprunteur = $_POST["travail_co"];
$date_naissance_coemprunteur ="0000-00-00";
if (isset($_POST['nom_coemprunteur']) && $_POST['nom_coemprunteur']!='')
	$date_naissance_coemprunteur = $_POST['annee_naissance_emprunteur']."08"."06";

$Revenus_nets_imposables = $salaire = $_POST['salaire']; //Revenus_nets_imposables
$Revenus_nets_imposables2 = $salaire_co = $_POST['salaire_co']; //Revenus_nets_imposables 2

$reex="oui";
	
//spam
$oki = preg_match("/href/", $prenom);
$spamhttp = preg_match("/http/", $prenom);


if (($oki) || ($spamhttp)) {
    echo "Erreur de saisie du formulaire !!! <br /> Veuillez recommencer fleche de votre navigateur !!!";
    exit();
}

// SPAM =  d�tecter si le champ "adresse" = champ "email"
$oki2 = preg_match("/href/", $codepostal);
if ($oki2) {
    echo "Erreur de saisie du formulaire !!! <br /> Veuillez recommencer fleche de votre navigateur !!!";
    exit();
}

if ($email == $adresse) // c'est s�rement d� � un robot
    {
    echo "Erreur de saisie du formulaire : adresse incorrecte <br /> Veuillez recommencer (fleche gauche) de votre navigateur !!!";
    exit();
}
?>
<html lang="fr">
  <head>

    <title>

   Reception devis

    </title>

		<meta name="viewport" content="width=device-width, initial-scale=1">

		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
         </head>

  
  <body style="background-color:#FDFEFF;" onLoad="loaded();">

    <div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;">

      <div data-role="header" data-theme="b" style="border:none;">
	  <div align="" style="background-color:#FDFEFF;">

  <img src="images/head-mobile-rac1.png" width="100%" height="110px" title="Rachatdecredit.org" alt="Simulation rachat de pret" onClick="window.location='index.php';" style="margin-bottom:-1px"/>


            <table cellpadding="0" cellspacing="0" class="bandeau">

                <tr>

                    <td class="l"></td>

                    <td class="e"></td>

                    <td class="c"></td>

                    <td class="e"></td>

                    <td class="r"></td>

                </tr>

            </table>
			
      </div>  </div> </div>
  
<?php
// ------------------------- ECRITURE EMAIL ---------------------------------

$cabinet = "Geditech.com";
$Email = $email;
$Email2 = "marcrenaudeaux@gmail.com";
$from = "From:contact@geditech.com<contact@geditech.com>\n";
$from .= "MIME-version: 1.0\n";
$from .= "Content-type: text/html; charset= iso-8859-1\n";
$ip = (getenv("HTTP_X_FORWARDED_FOR")?getenv("HTTP_X_FORWARDED_FOR"):getenv("REMOTE_ADDR")); //($ip tiens sur 1 seule ligne)
$hote = @gethostbyaddr($HTTP_SERVER_VARS['REMOTE_ADDR']);

$statut = "";

 $db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
    mysql_select_db('rachatde', $db_rc) or die(mysql_error($db_rc));
    mysql_ping($db_rc) or die('Not connected on RDC');
    mysql_query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;", $db_rc);


    function_exists('helper_mysql_real_escape_string') and $t = array_map('helper_mysql_real_escape_string', $t);
//------------------------C6nnex56n � la BDD------------//

// utf8


$mon_souh = $mon_souh."";
$age_enfants = "";
$non_rachete = "";
$non = "";
$retard = "";
$rachat = "";
$indivision = "";
$pass = "";

$telephone1 = substr($telephone, 0, 3);

if ($telephone1 == "336") {
    $telephone = "0".substr($telephone, -9);
}

$numemob = $num ."_mobile";

$requete2 = "insert into dossier values
('$ident','$nom',
'$prenom','$date_naissance_emprunteur',
'$travail','','$travail','$nom_coemprunteur',
'$prenom_coemprunteur','$date_naissance_coemprunteur',
'$travail_co','','$travail_co',
'$adresse','$codepostal','$ville','','$telephone','$email','$famille','$nombre',
'$age','$Revenus_nets_imposables',
'$Revenus_nets_imposables2','','','','','','',
'','','$iam','$montant_loyer','','$nbrcredit','',
'$cap_immo','','$mes_immo','$cap_conso','','$total_mensuel_pret','','','','','','$valeurImmo','',
'','','$mon_souh','','','','$reex','','$banque','$situation','$dates','$numemob','$statut','$ip','exclusive','$pass','0','','0000-00-00 00:00:00');";
//,'0','','0000-00-00 00:00:00'

mysql_query($requete2, $db_rc) or die(mysql_error($db_rc));

echo "

<script type='text/javascript'>
var google_conversion_id = 1041001104;
var google_conversion_language = 'fr';
var google_conversion_format = '3';
var google_conversion_color = 'ffffff';
var google_conversion_label = 'je9DCI7f7QMQkNWx8AM';
var google_conversion_value = 0;
</script>
<script type='text/javascript' src='http://www.googleadservices.com/pagead/conversion.js'>
</script>
<noscript>
<div style='display:inline;'>
<img height='1' width='1' style='border-style:none;' alt='' src='http://www.googleadservices.com/pagead/conversion/1041001104/?value=0&amp;label=je9DCI7f7QMQkNWx8AM&amp;guid=ON&amp;script=0'/>
</div>
</noscript>"; 

echo"
<script type='text/javascript'> if (!window.mstag) mstag = {loadTag : function(){},time : (new Date()).getTime()};</script> <script id='mstag_tops' type='text/javascript' src='//flex.msn.com/mstag/site/96a5f2f8-028d-4d5c-b1a0-5f3af38b7664/mstag.js'></script> <script type='text/javascript'> mstag.loadTag('analytics', {dedup:'1',domainId:'2452896',type:'1',actionid:'234599'})</script> <noscript> <iframe src='//flex.msn.com/mstag/tag/96a5f2f8-028d-4d5c-b1a0-5f3af38b7664/analytics.html?dedup=1&domainId=2452896&type=1&actionid=234599' frameborder='0' scrolling='no' width='1' height='1' style='visibility:hidden;display:none'> </iframe> </noscript>";




if ($banque!='non') {
    $partenaire = " <br><FONT COLOR='red'>Vous etes en situation de fichage, les courtiers de banques classiques ne pourront traiter votre demande, vous pouvez faire appel a un organisme qui ne demande pas de justificatifs ci dessous :</font><br />
                          <br />

 <table width='100%' border='0' cellpadding='2' cellspacing='2'>
		    
 <tr style='border-bottom:1px solid #333333;border-top:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27345794C1408056123T' target='_blank'><img src='http://ad.zanox.com/ppv/?27345794C1408056123' align='left' border='0' hspace='1' alt='Cetelem'></td>
    <td valign='middle' bordercolor='0' bgcolor='#EFEFEF'> <br />
      Credit et rachat de credit avec ou sans tresorerie inferieur a 15 000 euros sans justificatifs</td>
        <td bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27345794C1408056123T' target='_blank'><br /><br />Simulation en ligne &gt;&gt;&gt;</a></td>
   </tr>
	 
	  <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='139' bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?18799481C1162786223T' target='_blank'><img src='http://ad.zanox.com/ppv/?24106681C153529191' align='left' width='120' height='60' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
        <td width='' valign='middle' bgcolor='#EFEFEF'><br />
        A partir de 3000 euros avec Cofidis <br />
<img src='http://ad.zanox.com/ppv/?27360292C2023777554' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://ad.zanox.com/ppc/?27360292C2023777554T' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
        <td width='159' bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27360292C2023777554T' target='_blank'><br />
        <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr> 
	   <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='139' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><img src='http://impgb.tradedoubler.com/imp?type(img)g(21744040)a(2384242)' border='0' align='left'></a></td>
        <td width='' valign='middle' bgcolor='#EFEFEF'><br />
        Credit en ligne , pret perso, auto, travaux .. </td>
        <td width='159' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><br />
         <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr>
</table>
";
}
elseif (($total_solde_pret_conso_racheter + $mon_souh + $total_solde_pret_immo_rachete) <= 15000) {
    $partenaire = " <br><FONT COLOR='red'>Votre demande de Rachat est inferieure à 16000 euros, elle ne peut etre acceptée par un courtier de banques classique vous devez faire une demande à l' organisme specialisé ci dessous : </font> <br />
                          <br />
 <table width='100%' border='0' cellpadding='2' cellspacing='2'>
		    
 <tr style='border-bottom:1px solid #333333;border-top:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27345794C1408056123T' target='_blank'><img src='http://ad.zanox.com/ppv/?27345794C1408056123' align='left' border='0' hspace='1' alt='Cetelem'></td>
    <td valign='middle' bordercolor='0' bgcolor='#EFEFEF'> <br />
      Credit et rachat de credit avec ou sans tresorerie inferieur a 15 000 euros sans justificatifs</td>
        <td bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27345794C1408056123T' target='_blank'><br /><br />Simulation en ligne &gt;&gt;&gt;</a></td>
   </tr>
	 
	  <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='139' bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?18799481C1162786223T' target='_blank'><img src='http://ad.zanox.com/ppv/?24106681C153529191' align='left' width='120' height='60' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
        <td width='322' valign='middle' bgcolor='#EFEFEF'><br />
        A partir de 3000 euros avec Cofidis <br />
<img src='http://ad.zanox.com/ppv/?27360292C2023777554' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://ad.zanox.com/ppc/?27360292C2023777554T' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
        <td width='159' bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27360292C2023777554T' target='_blank'><br />
        <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr> 
	   <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='139' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><img src='http://impgb.tradedoubler.com/imp?type(img)g(21744040)a(2384242)' border='0' align='left'></a></td>
        <td width='322' valign='middle' bgcolor='#EFEFEF'><br />
        Credit en ligne , pret perso, auto, travaux .. </td>
        <td width='159' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><br />
         <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr>
</table>
";
}
elseif ($total_solde_pret_immo_rachete >= 1 and $total_solde_pret_conso_racheter <= 4000) {
    $partenaire = "Vous avez fait une demande renégociation de credit (1 seul credit immobilier) votre demande ne peut etre traitée par un courtier ordinaire<br />Vous devez faire appel a un courtier spécialisé en renégociation de credit, nous vous conseillons <br /><a href='http://tracker.affility.com/collecte/?action=mailredirect&c=griqwpa10bgsjjooa51cntklji3510'>Meilleurtaux.com spéciliste en renégociation de credit immobilier</a><br /><br />    </p>
<br /><br />
";
}

else {
    $partenaire = "Ce service est un comparateur de rachat de credit votre demande à été transmises à plusieurs de courtiers de banques  .
<br />
Vous recevrez plusieurs propositions de differents organismes dans les heures voir minutes qui suivent.
<br /><br />
<strong>Vous n'avez pas été contacté ? : Voici une petite liste de courtiers en rachat de pret suceptibles de repondre &agrave; votre demande: </strong>
<br />
<br />
<a href='http://ad.zanox.com/ppc/?18799481C1162786223T' target='_blank'><img src='http://ad.zanox.com/ppv/?24106681C153529191' align='middle' width='120' height='60' border='0' hspace='1' alt='Logo Cofidis 130x68'   >Simulez en ligne vos rachats de crédits avec Cofidis ! </a>

<br />
<a href='http://tracking.publicidees.com/clic.php?partid=23092&progid=2937&promoid=76838' target='_blank'>
    <img src='http://www.meilleurs-credits.com/images/123credit.jpg' border='0' align='middle'>
    Courtier de banques specialiste du rachat de credit
</a>
";

}

$objet = "$nom votre demande rachat credit";
$contenu = "<html><body>

<p>$nom $prenom votre étude personnelle gratuite : </p>".$partenaire."
<br /><br />
<br />Cordialement,
<br />Le Webmaster
<br />
<br /></body></html>";

$contenu2 = "Demande de rachat $nume  $nom bien reçut";

mail($Email, $objet, $contenu, $from);
mail($Email2, $objet, $contenu2, $from);

isset($db_rc) and mysql_ping($db_rc) and mysql_close($db_rc);
unset($db_rc);


// stats clics affilies
#if (isset($_SESSION['stats_clics_affilies']) and !empty($_SESSION['stats_clics_affilies'])) {
#    include_once ('../inc/db_sqlprive.inc');
#    mysql_query(sprintf("UPDATE `stats_clics_affilies` SET `posted_on` = NOW() WHERE `id` = '%d' LIMIT 1;", $_SESSION['stats_clics_affilies']), $db_sp) or debug(mysql_error($db_sp), true);
#    mysql_close($db_sp);
#    unset($db_sp);
#}
#unset($_SESSION['stats_clics_affilies']);


echo "<p>Monsieur, Madame <br /><br />";

if ($banque!='non') {
    echo " <FONT COLOR='red'>Vous etes en situation de fichage, les courtiers de banques classiques ne pourront traiter votre demande, vous pouvez faire appel a un organisme qui ne demande pas de justificatifs ci dessous :</font><br />
                          <br />

 <table width='100%' border='0' cellpadding='2' cellspacing='2'>
		    
 <tr style='border-bottom:1px solid #333333;border-top:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27345794C1408056123T' target='_blank'><img src='http://ad.zanox.com/ppv/?27345794C1408056123' align='left' border='0' hspace='1' alt='Cetelem'></td>
    <td valign='middle' bordercolor='0' bgcolor='#EFEFEF'><br />
      Credit et rachat de credit avec ou sans tresorerie inferieur a 15 000 euros sans justificatifs</td>
        <td bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27345794C1408056123T' target='_blank'><br /><br />Simulation en ligne &gt;&gt;&gt;</a></td>
   </tr>
	 
	  <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='139' bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?18799481C1162786223T' target='_blank'><img src='http://ad.zanox.com/ppv/?24106681C153529191' align='left' width='120' height='60' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
        <td width='322' valign='middle' bgcolor='#EFEFEF'><br />
        A partir de 3000 euros avec Cofidis <br />
<img src='http://ad.zanox.com/ppv/?27360292C2023777554' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://ad.zanox.com/ppc/?27360292C2023777554T' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
        <td width='159' bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27360292C2023777554T' target='_blank'><br />
        <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr> 
	   <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='139' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><img src='http://impgb.tradedoubler.com/imp?type(img)g(21744040)a(2384242)' border='0' align='left'></a></td>
        <td width='322' valign='middle' bgcolor='#EFEFEF'><br />
        Credit en ligne , pret perso, auto, travaux .. </td>
        <td width='159' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><br />
         <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr>
</table>

<br />
<br /><br />
</p>";
 echo $pubgoogle;
}
elseif ($total_solde_pret_immo_rachete >= 1 and ($total_solde_pret_conso_racheter + $montant_autres_dettes) <= 5000) {
    echo "Vous avez fait une demande renegociation de credit (1 seul credit immobilier) votre demande ne peut etre traitée par un courtier ordinaire<br />Vous devez faire appel a un courtier specialisé en renégociation de credit, nous vous conseillons <br /><a href='http://tracker.affility.com/collecte/?action=mailredirect&c=griqwpa10bgsjjooa51cntklji3510'>Meilleurtaux.com spéciliste en renégociation de credit immobilier</a> </p>
<br /><br /></p>";
 echo $pubgoogle;
}
elseif (($total_solde_pret_conso_racheter + $mon_souh + $total_solde_pret_immo_rachete) <= 15000) { echo "<FONT COLOR='red'>Votre demande de Rachat est inferieure à 16000 euros, elle ne peut etre acceptée par un courtier de banques classique vous devez faire une demande à l' organisme specialisé ci dessous : </font> <br />
                          <br />


 <table width='100%' border='0' cellpadding='2' cellspacing='2'>
		    
 <tr style='border-bottom:1px solid #333333;border-top:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27345794C1408056123T' target='_blank'><img src='http://ad.zanox.com/ppv/?27345794C1408056123' align='left' border='0' hspace='1' alt='Cetelem'></td>
    <td valign='middle' bordercolor='0' bgcolor='#EFEFEF'> <br />
      Credit et rachat de credit avec ou sans tresorerie inferieur a 15 000 euros sans justificatifs</td>
        <td bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27345794C1408056123T' target='_blank'><br /><br />Simulation en ligne &gt;&gt;&gt;</a></td>
   </tr>
	 
	  <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='139' bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?18799481C1162786223T' target='_blank'><img src='http://ad.zanox.com/ppv/?24106681C153529191' align='left' width='120' height='60' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
        <td width='322' valign='middle' bgcolor='#EFEFEF'><br />
        A partir de 3000 euros avec Cofidis <br />
<img src='http://ad.zanox.com/ppv/?27360292C2023777554' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://ad.zanox.com/ppc/?27360292C2023777554T' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
        <td width='159' bgcolor='#EFEFEF'><a href='http://ad.zanox.com/ppc/?27360292C2023777554T' target='_blank'><br />
        <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr> 
	   <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
        <td width='139' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><img src='http://impgb.tradedoubler.com/imp?type(img)g(21744040)a(2384242)' border='0' align='left'></a></td>
        <td width='322' valign='middle' bgcolor='#EFEFEF'><br />
        Credit en ligne , pret perso, auto, travaux .. </td>
        <td width='159' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><br />
         <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
      </tr>
</table> 

<br />
<br /><br />
</p>";
echo $pubgoogle;}


else {
    echo $pub;
    echo $pubgoogle;
}

    ?>
   <!-- Google Code for geditech Conversion Page -->
<script type="text/javascript">
/* <![CDATA[ */
var google_conversion_id = 1070396338;
var google_conversion_language = "en";
var google_conversion_format = "3";
var google_conversion_color = "ffffff";
var google_conversion_label = "Y1IGCIHl1FwQsuez_gM";
var google_remarketing_only = false;
/* ]]> */
</script>
<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
</script>
<noscript>
<div style="display:inline;">
<img height="1" width="1" style="border-style:none;" alt="" src="//www.googleadservices.com/pagead/conversion/1070396338/?label=Y1IGCIHl1FwQsuez_gM&amp;guid=ON&amp;script=0"/>
</div>
</noscript>


</body></html>
