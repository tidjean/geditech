<?php
ini_set('display_errors', true);

//session_name('name');
//ini_set('session.cookie_domain', '.geditech.com');
//ini_set('session.save_path', '/home/geditech/sessions/');
include_once('./pub-mobile.inc');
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
$portable = $portable = $_POST['portable']; //telephone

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
if (isset($_POST['nom_coemprunteur']) && $_POST['nom_coemprunteur']!=''){
	$date_naissance_coemprunteur = $_POST['annee_naissance_coemprunteur']."08"."06";
	if (isset($_POST['tel_coemprunteur']) && $_POST['tel_coemprunteur']!=''){
		$portable=$_POST['tel_coemprunteur'];
	}
}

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
	<script>(function(w,d,t,r,u){var f,n,i;w[u]=w[u]||[],f=function(){var o={ti:"5037137"};o.q=w[u],w[u]=new UET(o),w[u].push("pageLoad")},n=d.createElement(t),n.src=r,n.async=1,n.onload=n.onreadystatechange=function(){var s=this.readyState;s&&s!=="loaded"&&s!=="complete"||(f(),n.onload=n.onreadystatechange=null)},i=d.getElementsByTagName(t)[0],i.parentNode.insertBefore(n,i)})(window,document,"script","//bat.bing.com/bat.js","uetq");</script><noscript><img src="//bat.bing.com/action/0?ti=5037137&Ver=2" height="0" width="0" style="display:none; visibility: hidden;" /></noscript>
</head>
<body style="background-color:#FDFEFF;" onLoad="loaded();">
	<div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;">
		<div data-role="header" data-theme="b" style="border:none;">
			<div align="" style="background-color:#FDFEFF;">
				<img src="images/head-mobile-rac1.png" width="100%" height="110px" title="Geditech.com" alt="Simulation rachat de pret" onClick="window.location='index.php';" style="margin-bottom:-1px"/>
				<table cellpadding="0" cellspacing="0" class="bandeau">
					<tr>
						<td class="l"></td>
						<td class="e"></td>
						<td class="c"></td>
						<td class="e"></td>
						<td class="r"></td>
					</tr>
				</table>
			</div>
		</div>
	</div>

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

	//$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
	//mysql_select_db('rachatde');
	//mysql_ping($db_rc) or die('Not connected on RDC');
	//$db_rc->query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;", $db_rc);
	//include_once('../inc/db_rachatde.inc');
    include_once('../inc/db_sqlprive.inc'); //INSERTION CONNEXION sqlprive --> $bdd_sql_prive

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

	$portable1 = substr($portable, 0, 3);

	if ($portable1 == "336") {
		$portable = "0".substr($portable, -9);
	}

	$numemob = $num ."_mobile";

  if (($iam == 'Heberge') and (($travail == 'Fonctionnaire') or ($travail_co == 'Fonctionnaire' ))) {  
    
    $iam ='locataire';
}

  $req = "INSERT INTO dossier (`nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `profession_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `autres_revenus`, `Logement`, `loyer`, `pension_alimentaire_versee`, `total_solde_pret_immo_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_mensuel_pret`, `bien_immo`, `montant_investissement`, `reex`, `moyen_connu`, `autres`, `commentaire`, `date`, `num`, `ip`) VALUES (:nom_emprunteur, :prenom_emprunteur, :date_naissance_emprunteur, :profession_emprunteur, :type_contrat_emprunteur,:nom_coemprunteur, :prenom_coemprunteur, :profession_coemprunteur, :type_contrat_coemprunteur, :adresse, :code_postal, :ville, :portable, :telephone, :email, :situation_famille, :nombre_enfants, :Revenus_nets_imposables, :Revenus_nets_imposables2, :autres_revenus, :Logement, :loyer, :pension_alimentaire_versee, :total_solde_pret_immo_rachete, :montant_mensualite_pret_immo, :total_solde_pret_conso_racheter, :total_mensuel_pret, :bien_immo, :montant_investissement, :reex, :moyen_connu, :autres, :commentaire, :date, :num, :ip);";

			$req = $db_sp->prepare($req);
            
			$req->execute(array(
				'nom_emprunteur' => $nom,
				'prenom_emprunteur' => $prenom,
				'date_naissance_emprunteur' => $date_naissance_emprunteur,
				'profession_emprunteur' => $travail,
				'type_contrat_emprunteur' => $travail,
				'nom_coemprunteur' => $nom_coemprunteur,
				'prenom_coemprunteur' => $prenom_coemprunteur,
				'profession_coemprunteur' => $travail_co,
				'type_contrat_coemprunteur' => $travail_co,
				'adresse' => $adresse,
				'code_postal' => $code_postal,
				'ville' => $ville,
				'portable' => $portable,
				'telephone' => $telephone,
				'email' => $email,
				'situation_famille' => $famille,
				'nombre_enfants' => $nombre,
				'Revenus_nets_imposables' => $Revenus_nets_imposables,
				'Revenus_nets_imposables2' => $Revenus_nets_imposables2,
				'autres_revenus' => '',
				'Logement' => $iam,
				'loyer' => $montant_loyer,
				'pension_alimentaire_versee' => $nbrcredit,
				'total_solde_pret_immo_rachete' => $cap_immo,
				'montant_mensualite_pret_immo' => $mes_immo,
				'total_solde_pret_conso_racheter' => $cap_conso,
				'total_mensuel_pret' => $total_mensuel_pret,
				'bien_immo' => $valeurImmo,
				'montant_investissement' => $mon_souh,
				'reex' => 'oui',
				'moyen_connu' => $banque,
				'autres' => $banque,
				'commentaire' => '',
				'date' => date('ymd'),
				'num' => $numemob,
				'ip' => $_SERVER['REMOTE_ADDR']
			));
            



	#$requete2 = "insert into dossier values
#	('$ident','$nom',
#	'$prenom','$date_naissance_emprunteur',
#	'$travail','','$travail','$nom_coemprunteur',
#	'$prenom_coemprunteur','$date_naissance_coemprunteur',
#	'$travail_co','','$travail_co',
#	'$adresse','$codepostal','$ville','$portable','$telephone','$email','$famille','$nombre',
#	'$age','$Revenus_nets_imposables',
#	'$Revenus_nets_imposables2','','','','','','',
#	'','','$iam','$montant_loyer','','$nbrcredit','',
#	'$cap_immo','','$mes_immo','$cap_conso','','$total_mensuel_pret','','','','','','$valeurImmo','',
#	'','','$mon_souh','','','','$reex','','$banque','$situation','$dates','$numemob','$statut','$ip','exclusive','$pass','0','','0000-00-00 00:00:00');";
#	//,'0','','0000-00-00 00:00:00'
#
#	$db_rc->query($requete2);
#	//compte le nbr d'enregistrement d'une meme personne
#
#	$resultat_nbr = $db_rc->query("select ident from dossier where ip='$adresse_ip' and date = '$dates'");
#   
$resultat_nbr = "select ident from dossier where ip='$adresse_ip' and date = '$dates'";
$resu =  $db_sp->prepare($resultat_nbr);
$resu->execute();
$row_cnt = $resu->rowCount();

//echo $row_cnt."---------------------------------------";
	echo"
	<script type='text/javascript'> if (!window.mstag) mstag = {loadTag : function(){},time : (new Date()).getTime()};</script> <script id='mstag_tops' type='text/javascript' src='//flex.msn.com/mstag/site/96a5f2f8-028d-4d5c-b1a0-5f3af38b7664/mstag.js'></script> <script type='text/javascript'> mstag.loadTag('analytics', {dedup:'1',domainId:'2452896',type:'1',actionid:'234599'})</script> <noscript> <iframe src='//flex.msn.com/mstag/tag/96a5f2f8-028d-4d5c-b1a0-5f3af38b7664/analytics.html?dedup=1&domainId=2452896&type=1&actionid=234599' frameborder='0' scrolling='no' width='1' height='1' style='visibility:hidden;display:none'> </iframe> </noscript>";




	if ($banque!='non') {
	#	$partenaire = " <br><FONT COLOR='red'>Vous etes en situation de fichage, les courtiers de banques classiques ne pourront traiter votre demande, vous pouvez faire appel a un organisme qui ne demande pas de justificatifs ci dessous :</font><br />
#		<br />
#
#		<table width='100%' border='0' cellpadding='2' cellspacing='2'>
#
#		<tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
#		<td width='139' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633649&clickref=' target='_blank'><img src='https://www.awin1.com/cshow.php?s=633663&v=7054&q=310769&r=287111' align='left' width='120' height='60' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
#		<td width='' valign='middle' bgcolor='#EFEFEF'><br />
#		A partir de 3000 euros avec Cofidis <br />
#		<img src='https://www.awin1.com/cshow.php?s=633663&v=7054&q=310769&r=287111' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633649&clickref=' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
#		<td width='159' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633649&clickref=' target='_blank'><br />
#		<br />Simulation en ligne &gt;&gt;&gt;</a> </td>
#		</tr>
#		<tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
#		<td width='139' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><img src='http://impgb.tradedoubler.com/imp?type(img)g(21744040)a(2384242)' border='0' align='left'></a></td>
#		<td width='' valign='middle' bgcolor='#EFEFEF'><br />
#		Credit en ligne , pret perso, auto, travaux .. </td>
#		<td width='159' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><br />
#		<br />Simulation en ligne &gt;&gt;&gt;</a> </td>
#		</tr>
#		</table>
#
#		";
	}
	elseif (($total_solde_pret_conso_racheter + $mon_souh + $total_solde_pret_immo_rachete) <= 14500) {
	$partenaire = " <br><FONT COLOR='red'>Votre demande de Rachat est inferieure à 15000 euros, elle ne peut etre acceptée par un courtier de banques classique vous devez faire une demande à l' organisme specialisé ci dessous : </font> <br />
		<br />
#	<table width='100%' border='0' cellpadding='0' cellspacing='6'>
 
  <tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
  <td width='139' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'><img src='http://www.geditech.com/images/cofidis.gif' align='left' width='150' height='70' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
  <td width='' valign='middle' bgcolor='#EFEFEF'><br />
  A partir de 3000 euros avec Cofidis <br />
  <img src='' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
  <td width='159' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633643&clickref=' target='_blank'><br />
  <br />Simulation en ligne &gt;&gt;&gt;</a> </td>
  </tr>
  </table>

		";
	}
	elseif ($total_solde_pret_immo_rachete >= 1 and $total_solde_pret_conso_racheter <= 4000) {
		$partenaire = "Vous avez fait une demande renégociation de credit (1 seul credit immobilier) votre demande ne peut etre traitée par un courtier ordinaire<br />    </p>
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


		";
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

	//isset($db_rc) and mysql_ping($db_rc) and mysql_close($db_rc);
	unset($db_sp);


	// stats clics affilies
	#if (isset($_SESSION['stats_clics_affilies']) and !empty($_SESSION['stats_clics_affilies'])) {
	#    include_once ('../inc/db_sqlprive.inc');
	#    $db_rc->query(sprintf("UPDATE `stats_clics_affilies` SET `posted_on` = NOW() WHERE `id` = '%d' LIMIT 1;", $_SESSION['stats_clics_affilies']), $db_sp) or debug(mysql_error($db_sp), true);
	#    mysql_close($db_sp);
	#    unset($db_sp);
	#}
	#unset($_SESSION['stats_clics_affilies']);


	echo "<p>Monsieur, Madame <br /><br />";

	if ($banque!='non') {
		echo " <FONT COLOR='red'>Vous etes en situation de fichage, les courtiers de banques classiques ne pourront traiter votre demande, vous pouvez faire appel a un organisme qui ne demande pas de justificatifs ci dessous :</font><br />
		<br />

		<br><FONT COLOR='red'>Vous etes en situation de fichage, les courtiers de banques classiques ne pourront traiter votre demande, vous pouvez faire appel a un organisme qui ne demande pas de justificatifs ci dessous :</font><br />
		<br />

		<table width='100%' border='0' cellpadding='2' cellspacing='2'>

		<tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
		<td width='139' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633661&clickref' target='_blank'><img src='http://ad.zanox.com/ppv/?24106681C153529191' align='left' width='120' height='60' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
		<td width='' valign='middle' bgcolor='#EFEFEF'><br />
		A partir de 3000 euros avec Cofidis <br />
		<img src='https://www.awin1.com/cshow.php?s=633663&v=7054&q=310769&r=287111' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633661&clickref' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
		<td width='159' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633661&clickref' target='_blank'><br />
		<br />Simulation en ligne &gt;&gt;&gt;</a> </td>
		</tr>
	
		</table>


		<br />
		<br /><br />
		</p>";
		echo $pubgoogle;
	}
	elseif ($total_solde_pret_immo_rachete >= 1 and ($total_solde_pret_conso_racheter + $montant_autres_dettes) <= 4000) {
		echo "Vous avez fait une demande renegociation de credit (1 seul credit immobilier) votre demande ne peut etre traitée par un courtier ordinaire<br />Vous devez faire appel a un courtier specialisé en renégociation de credit, nous vous conseillons <br /><a href='http://tracker.affility.com/collecte/?action=mailredirect&c=griqwpa10bgsjjooa51cntklji3510'>Meilleurtaux.com spéciliste en renégociation de credit immobilier</a> </p>
		<br /><br /></p>";
		echo $pubgoogle;
	}
	elseif (($total_solde_pret_conso_racheter + $mon_souh + $total_solde_pret_immo_rachete) <= 14500) { echo "<FONT COLOR='red'>Votre demande de Rachat est inferieure à 15000 euros, elle ne peut etre acceptée par un courtier de banques classique vous devez faire une demande à l' organisme specialisé ci dessous : </font> <br />
		<br />


	<br />
		</p>";
        
        #	<table width='100%' border='0' cellpadding='2' cellspacing='2'>
#
#		<tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
#		<td width='139' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633649&clickref=' target='_blank'><img src='http://ad.zanox.com/ppv/?24106681C153529191' align='left' width='120' height='60' border='0' hspace='1' alt='Logo Cofidis 130x68'   > </a></td>
#		<td width='322' valign='middle' bgcolor='#EFEFEF'><br />
#		A partir de 3000 euros avec Cofidis <br />
#		<img src='https://www.awin1.com/cshow.php?s=633663&v=7054&q=310769&r=287111' align='bottom' width='1' height='1' border='0' hspace='1'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633649&clickref=' target='_blank'>Regroupez vos credits a la consommation en un seul et reduisez vos mensualites !</a> Sans justificatifs</td>
#		<td width='159' bgcolor='#EFEFEF'><a href='http://www.awin1.com/awclick.php?gid=310769&mid=7054&awinaffid=287111&linkid=633649&clickref=' target='_blank'><br />
#		<br />Simulation en ligne &gt;&gt;&gt;</a> </td>
#		</tr>
#		<tr style='border-top:1px solid #333333;border-bottom:1px solid #333333;border-left:1px solid #333333;border-right:1px solid #333333;'>
#		<td width='139' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><img src='http://impgb.tradedoubler.com/imp?type(img)g(21744040)a(2384242)' border='0' align='left'></a></td>
#		<td width='322' valign='middle' bgcolor='#EFEFEF'><br />
#		Credit en ligne , pret perso, auto, travaux .. </td>
#		<td width='159' bgcolor='#EFEFEF'><a href='http://clk.tradedoubler.com/click?p=233706&amp;a=2384242&amp;g=21744040&amp;url=http://www.franfinance.fr?idt=MM_2957-2' target='_blank'><br />
#		<br />Simulation en ligne &gt;&gt;&gt;</a> </td>
#		</tr>
#		</table>
#
#		<br />
#		<br />
        
		echo $pubgoogle;}


		else {
			// echo $pub;
			echo $pubgoogle;
		}
		//Si plusieurs enregistrements du meme utilisateur on ne compte qu'une converstion google
		//echo "<br>".$row_cnt;
		if($row_cnt>1)
		{//echo "--exist--";
		}
		else {
			

	      	}
         echo " <!-- Google Code for geditech Conversion Page -->
			<script type='text/javascript'>
			/* <![CDATA[ */
			var google_conversion_id = 1070396338;
			var google_conversion_language = 'en';
			var google_conversion_format = '3';
			var google_conversion_color = 'ffffff';
			var google_conversion_label = 'Y1IGCIHl1FwQsuez_gM';
			var google_remarketing_only = false;
			/* ]]> */
			</script>
			<script type='text/javascript' src='//www.googleadservices.com/pagead/conversion.js'>
			</script>
			<noscript>
			<div style='display:inline;'>
			<img height='1' width='1' style='border-style:none;' alt='' src='//www.googleadservices.com/pagead/conversion/1070396338/?label=Y1IGCIHl1FwQsuez_gM&amp;guid=ON&amp;script=0'/>
			</div>
			</noscript>";   
            
		echo " <iframe src=\"http://www.geditech.com/inc/bingconv.html\"  width=\"1px\" height=\"1px\"></iframe> ";
			?>
		</body>
		</html>
