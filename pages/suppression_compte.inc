<?php
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

// check
if (!isset($_SESSION['my_account']) or !is_array($_SESSION['my_account'])) {
  return;
}
try {
  // On se connecte à MySQL
  /*
  $bdd_geditech = new PDO('mysql:host=sqlprive-rm319-001.privatesql;dbname=geditech;charset=utf8', 'geditech', 'Pthsknum24', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (Exception $e) {
// En cas d'erreur, on affiche un message et on arrête tout
die('Erreur : ' . $e->getMessage());
}
*/
include_once('../inc/db_sqlprive.inc');
$bdd_geditech = $db_sp;

//print_r($_SESSION);
$_email=$_SESSION['email'];
$_password=$_SESSION['password'];
$count=0;
$_content.='
<section>
<div class="container">';
if (!is_null($_email) and !is_null($_password)) {
  $sql=sprintf("UPDATE `demandeurs` SET `deleted` = 'yes' WHERE `email` = '%s' AND `password` = '%s' LIMIT 1;", $_email, $_password);
  //echo $sql."<br>";
  try{
    $res=$bdd_geditech->query($sql);
    $count = $res->rowCount();
    if ($count == 1) {
      $_content.="<h2>Votre compte a été effacé<br>Vous allez être redirigé à la page d'accueil.</h2>";
      unset($_SESSION['my_account']);
      header('Refresh: 5;url='.HTTP_AUTOFULL);
    }
    else{
      $_content.="<h2>Une erreur est survenue</h2>";
      header('Refresh: 5;url=http://www.geditech.com/mon-formulaire.html');
    }
  }
  catch (Exception $e) {
    die($sql."<br>".$e->getMessage());
  }
}
else {
  header('Refresh: 5;url='.HTTP_AUTOFULL);
}
$_content.='
<div>
</section>';
