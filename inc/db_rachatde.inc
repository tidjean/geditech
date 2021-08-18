<?php //Version 2017
//Connexion BDD rachatde
$db_sgbd = 'mysql';
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'p6W)ee+Pw8JrXG@';
$db_name = 'geditech';
try {
  $db_rc = new PDO(SGBD.':host='.HOST.';dbname='.BASE.';charset=utf8', USER, PASSWD);
  $db_rc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  printf("Échec de connexion RD : ".$e->getMessage());
}
?>
