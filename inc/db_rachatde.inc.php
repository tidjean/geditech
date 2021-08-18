<?php //Version 2017
//Connexion BDD rachatde
define('SGBD',"mysql");
define('HOST',"mysql4.60gp");
define('USER',"rachatde");
define('PASSWD',"bgHtzes45");
define('BASE',"rachatde");
try {
  $db_rc = new PDO(SGBD.':host='.HOST.';dbname='.BASE.';charset=utf8', USER, PASSWD);
  $db_rc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  printf("Échec de connexion RD : ".$e->getMessage());
}

?>