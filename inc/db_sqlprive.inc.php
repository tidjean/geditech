<?php
# CMS :: security
//defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

// set
$db_sgbd = 'mysql';
$db_host = 'sqlprive-rm319-001.privatesql';
$db_user = 'geditech';
$db_pass = 'Pthsknum24';
$db_name = 'geditech';
try{
  // Connexion à la base de données par PDO.
  $db_sp = new PDO($db_sgbd.':host='.$db_host.';dbname='.$db_name.';charset=utf8', $db_user, $db_pass);
  //on configure l'objet PDO de connexion pour qu'il récupère les erreurs de requètes
  $db_sp->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
  printf("Echec de connexion BDD Ged : ".$e->getMessage());
  //exit;
}
// clean up
unset($db_host, $db_user, $db_pass, $db_name);
