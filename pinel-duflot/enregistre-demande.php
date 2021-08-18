<?php
session_start();

error_reporting(0);
include_once('./pub.inc');
//include_once('http://www.rachatdecredit.org/inc/session_affiliation.inc');

# geditech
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
include_once('../inc/db_rachatde.inc');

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
//print_r($_POST);

//date_naissance_emprunteur
$civilite = $_POST['cemp'];
$nom = $_POST['nom']; //nom_emprunteur
$prenom = $_POST['prenom']; //prenom_emprunteur
$telephone = $telephone = $_POST['telephone']; //telephone
$email = $email = $_POST['email']; //email
//$adresse = $adresse = mysql_real_escape_string($_POST['adresse']); //adresse
$adresse = $adresse = $_POST['adresse']; //adresse
$code_postal = $codepostal = $_POST['codepostal']; //code_postal
//$ville = $ville = mysql_real_escape_string($_POST['ville']); //ville
$ville = $ville = $_POST['ville']; //ville
$date_naissance = $annee_naissance = $_POST['annee_naissance'];
$impot = $impot = $_POST['impot']; //Revenus_nets_imposables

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
?>
<html lang="fr">
<head>
  <title>Reception devis</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body style="background-color:#FDFEFF;" onLoad="loaded();">
  <div data-role="page" data-theme="a" data-add-back-btn="true" style="background-color:#FDFEFF;">
    <div data-role="header" data-theme="b" style="border:none;">
      <div align="" style="background-color:#FDFEFF;">
        <img src="entete-defisc.png" width="100%" height="110px" title="Defiscalisation PINEL-DUFLOT" alt="Pinel" onClick="window.location='index.php';" style="margin-bottom:-1px\">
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
  $cabinet = "Geditech";
  $Email = $email;
  $Email2 = "marcrenaudeaux@gmail.com";
  $from = "From:defiscalisation@geditech.com<contact@geditech.com>\n";
  $from .= "MIME-version: 1.0\n";
  $from .= "Content-type: text/html; charset= iso-8859-1\n";
  $ip = (getenv("HTTP_X_FORWARDED_FOR")?getenv("HTTP_X_FORWARDED_FOR"):getenv("REMOTE_ADDR")); //($ip tiens sur 1 seule ligne)
  $hote = @gethostbyaddr($HTTP_SERVER_VARS['REMOTE_ADDR']);
  $statut = "";

  $telephone1 = substr($telephone, 0, 3);

  if ($telephone1 == "336" || $telephone2 == "337") {
    $telephone = "0".substr($telephone, -9);
  }

  $numemob=$nume."_mobile";
  $tipe="Pinel-Duflot";
  //mysql_set_charset('utf8'); //v2017 rajouter du charset lors de la connexion PDO.
  $requete2 = "INSERT INTO DEFISCALISATION (`CIVILITE`,`NOM`, `PRENOM`, `DNAISSANCE`,`ADRESSE`, `CODEPOSTAL`, `VILLE`, `DEFISC`, `TELEPHONE`, `EMAIL`, `IMPOSTISION`, `DATEPOST`, `ip`)
  VALUES ('$civilite','$nom','$prenom','$date_naissance','$adresse','$code_postal','$ville','$tipe','$telephone','$email','$impot','$dates','$adresse_ip');";

  //$requete2 = "insert into geditech DEFISCALISATION values ('','','','','','','','','','','','');";
  //,'0','','0000-00-00 00:00:00'

  //echo $requete2 ;

  //mysql_query($requete2, $db_sp) or die(mysql_error($db_sp));
  //script transfo google echo
  echo"";
  $partenaire = " <br>";

  $objet = "$nom votre demande de defiscalisation";
  $contenu = "<html><body>

  <p>$nom votre demande de defiscalisation a $ville $code_postal a bien été reçue :<br> voici les solutions adaptées à votre demande :</p>".$partenaire."
  <br /><br />
  <br />Cordialement,
  <br />Le Webmaster
  <br />
  <br /></body></html>";

  mail($Email, $objet, $contenu, $from);

  //isset($db) and mysql_ping($db) and mysql_close($db);
  unset($db);

  // stats clics affilies
  #if (isset($_SESSION['stats_clics_affilies']) and !empty($_SESSION['stats_clics_affilies'])) {
  #    include_once ('../inc/db_sqlprive.inc');
  #    mysql_query(sprintf("UPDATE `stats_clics_affilies` SET `posted_on` = NOW() WHERE `id` = '%d' LIMIT 1;", $_SESSION['stats_clics_affilies']), $db_sp) or debug(mysql_error($db_sp), true);
  #    mysql_close($db_sp);
  #    unset($db_sp);
  #}
  #unset($_SESSION['stats_clics_affilies']);

  echo "<p>Monsieur, Madame <br /><br />";
  echo " Voici nos solutions : <br /><br /><br />";
  echo $pubgoogle;
  ?>
</body>
</html>
