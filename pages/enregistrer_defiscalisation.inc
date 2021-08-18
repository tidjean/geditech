<?php
//error_reporting(0);
include('pinel-duflot/pub.inc');
//print_r($_POST);
//------------------------C6nnex56n � la BDD------------//
/*
$db_host = 'sqlprive-rm319-001.privatesql';
$db_user = 'geditech';
$db_pass = 'Pthsknum24';
$db_name = 'geditech';
*/
// only if definned
//if (!empty($db_host) and !empty($db_user) and !empty($db_pass) and !empty($db_name)) {

// mysql_connection
//$db_sp = mysql_connect($db_host, $db_user, $db_pass) or debug(mysql_error($db_sp));
//(mysql_ping($db_sp) and mysql_select_db($db_name, $db_sp)) or exit('SQL Server - ping timeout');
include_once('../inc/db_sqlprive.inc');
/**
*     // utf-8
*     mysql_query("SET SQL_MODE = 'REAL_AS_FLOAT,PIPES_AS_CONCAT,ANSI_QUOTES,IGNORE_SPACE';", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET NAMES `utf8`;", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET CHARACTER SET `utf8`;", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET COLLATION_CONNECTION = 'utf8_general_ci';", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET COLLATION_SERVER = 'utf8_general_ci';", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET CHARACTER_SET_SERVER = 'utf8';", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET CHARACTER_SET_DATABASE = 'utf8';", $db_sp) or debug(mysql_error($db_sp));
*/
//}

// clean up
//unset($db_host, $db_user, $db_pass, $db_name);
$reponse='erreur';
//$code_html='';
if (isset($_POST) && isset($_POST['mail_emprunteur']) && $_POST['mail_emprunteur']!='' ){

	//include_once('pub.inc');
	//include_once('http://www.rachatdecredit.org/inc/session_affiliation.inc');

	# geditech

	session_start();
	//(!isset($nabi) or empty($nabi) or !is_numeric((int)$nabi)) and $nabi = 'mobile-rac123fi';
	$affilie=$_GET['nume'];
	//$num=$_GET['num'];
	$num=$_POST['nume'];
	(!isset($nume) or empty($nume) or !is_numeric((int)$nabi)) and $nume = 'mo-defisc';


	$adresse_ip=$_SERVER["REMOTE_ADDR"];
	$dates = date("ymd");
	$dates=date("Y-m-d H:i:s");
	//$date_naissance = ltrim($_POST['annee_naissance'], "-");//+ 1987-02-02 format date a  changer
	//$date_naissance = substr("$date_naissance", 2);

	//date_naissance_emprunteur
	//$civilite = $_POST['cemp'];
	$nom = $_POST['nom']; //nom_emprunteur
	$prenom = $_POST['prenom']; //prenom_emprunteur
	$telephone = $telephone = $_POST['telephone']; //telephone
	$email = $email = $_POST['mail_emprunteur']; //email
	//	$adresse = $adresse = mysql_real_escape_string($_POST['adresse']); //adresse
	$adresse = $adresse = $_POST['adresse']; //adresse
	$code_postal = $codepostal = $_POST['code_postal']; //code_postal
	//	$ville = $ville = mysql_real_escape_string($_POST['ville']); //ville
	$ville = $ville = $_POST['ville']; //ville
	$date_naissance = $annee_naissance = $_POST['annee_naissance']."-".$_POST['mois_naissance']."-".$_POST['jour_naissance'];
	$impot = $impot = $_POST['imposition']; //Revenus_nets_imposables

	//spam
	$oki = preg_match("/href/", $nom);
	$spamhttp = preg_match("/http/", $nom);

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

	// ------------------------- ECRITURE EMAIL ---------------------------------
	$cabinet = "Geditech";
	$Email = $email;
	$Email2 = "marcrenaudeaux@gmail.com";
	$from = "From:defiscalisation@geditech.com<contact@geditech.com>\n";
	$from .= "MIME-version: 1.0\n";
	$from .= "Content-type: text/html; charset= iso-8859-1\n";
	$ip = (getenv("HTTP_X_FORWARDED_FOR")?getenv("HTTP_X_FORWARDED_FOR"):getenv("REMOTE_ADDR")); //($ip tiens sur 1 seule ligne)
	$hote = @gethostbyaddr($HTTP_SERVER_VARS['REMOTE_ADDR']);
	$statut = "";

	//$db = mysql_connect("mysql4", "rachatde", "bgHtzes45") or mysql_die("Connexion impossible");
	//mysql_select_db("rachatde", $db);


	$telephone1 = substr($telephone, 0, 3);

	if ($telephone1 == "336" || $telephone2 == "337") {
		$telephone = "0".substr($telephone, -9);
	}

	$numemob=$nume."_mobile";
	$tipe="Pinel-Duflot";
	mysql_set_charset('utf8');
	$requete2 = "INSERT INTO DEFISCALISATION (`CIVILITE`,`NOM`, `PRENOM`, `DNAISSANCE`,`ADRESSE`, `CODEPOSTAL`, `VILLE`, `DEFISC`, `TELEPHONE`, `EMAIL`, `IMPOSTISION`, `DATEPOST`, `ip`)
	VALUES ('$civilite','$nom','$prenom','$date_naissance','$adresse','$code_postal','$ville','$tipe','$telephone','$email','$impot','$dates','$adresse_ip');";

	//$requete2 = "insert into geditech DEFISCALISATION values ('','','','','','','','','','','','');";
	//,'0','','0000-00-00 00:00:00'

	//echo $requete2 ;

	$res=false;
	$res=mysql_query($requete2, $db_sp);// or die(mysql_error($db_sp));
	//script transfo google echo


	if ($res==true){
		$objet = "$nom votre demande de defiscalisation";
		$contenu = "<html><body>

		<p><br><br>$nom votre demande de defiscalisation a $ville $code_postal a bien été reçue :<br> voici les solutions adaptées à votre demande :</p>".$partenaire."
		<br /><br />
		<br />Cordialement,
		<br />Le Webmaster
		<br />
		<br /></body></html>";


		mail($Email, $objet, $contenu, $from);

		$_content= '
		Votre demande a bien été prises en compte <br><br>
		Visualiser une selection de logement sur votre region :';

		$_content='
		<div class="container">
		Votre demande a bien été prises en compte <br><br>
		Visualiser une selection de logement sur votre region :<br>';
		$_content.='
		<script type="text/javascript">
		var uri = "http://impfr.tradedoubler.com/imp?type(img)g(21716524)a(1978242)" + new String (Math.random()).substring (2, 11);
		document.write(\'<a href="http://clk.tradedoubler.com/click?p=245864&a=1978242&g=21716524" target="_BLANK"><img src="\'+uri+\'" border=0></a>\');

		</script><br>';
		$_content.='<br><table><tr><td>'.$pubgoogle.'</td></tr></table>



		<!-- Google Code for defiscalisation Conversion Page -->
		<script type="text/javascript">
		/* <![CDATA[ */
		var google_conversion_id = 1041001104;
		var google_conversion_language = "en";
		var google_conversion_format = "2";
		var google_conversion_color = "ffffff";
		var google_conversion_label = "nCHcCI6kn1YQkNWx8AM";
		var google_remarketing_only = false;
		/* ]]> */
		</script>
		<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
		</script>
		<noscript>
		<div style="display:inline;">
		<img height="1" width="1" style="border-style:none;" alt="" src="//www.googleadservices.com/pagead/conversion/1041001104/?label=nCHcCI6kn1YQkNWx8AM&amp;guid=ON&amp;script=0"/>
		</div>
		</noscript>

		</div>  ';
	}
	else{
		$_content='
		<div class="container">
		Une erreur c\'est produite lors de l\'enregistrement<br> vous allez rediriger vers le formulaire
		<script type="text/javascript">
		setTimeout(function () {
			window.location.href = "defiscaliser.htm";
		}, 2000);
		</script>;
		</div>
		' ;

	}
}
else{
	$_content='<script type="text/javascript">
	window.location.href = "defiscaliser.htm";
	</script>;' ;
}

?>
