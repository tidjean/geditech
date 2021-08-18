<?php

$mysql_db_hostname = "mysql4.60gp";
$mysql_db_user = "rachatde";
$mysql_db_password = "bgHtzes45";
$mysql_db_database = "rachatde";

try {
  $bdd = new PDO('mysql:host='.$mysql_db_hostname.';dbname='.$mysql_db_database, $mysql_db_user, $mysql_db_password);
}

catch(Exception $e){
  echo 'Une erreur est survenue !';
  die();
}

//include_once('../inc/db_rachatde.inc');
//$bdd = $db_rc;
?>
