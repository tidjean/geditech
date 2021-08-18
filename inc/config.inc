<?php
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

// set
switch (HTTP_HOST):

  case 'localhost':
  $db_host = 'localhost';
  $db_user = 'root';
  $db_pass = 'p6W)ee+Pw8JrXG@';
  $db_name = 'geditech';
  break;

  case 'www.geditech.com':
  case 'www.xn--rachatdecrdit-khb.info':
  $db_host = 'sqlprive-rm319-001.privatesql';
  $db_user = 'geditech';
  $db_pass = 'Pthsknum24';
  $db_name = 'geditech';
  //include_once('../inc/db_sqlprive.inc');
  //$db = $db_sp;
  break;

  default:
  $db_host = 'localhost';
  $db_user = 'root';
  $db_pass = 'p6W)ee+Pw8JrXG@';
  $db_name = 'geditech';
endswitch;

$db_sgbd = 'mysql';

try{
  // Connexion à la base de données par PDO.
  $db = new PDO($db_sgbd.':host='.$db_host.';dbname='.$db_name.';charset=utf8', $db_user, $db_pass);
  //on configure l'objet PDO de connexion pour qu'il récupère les erreurs de requètes
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
  printf("Echec de connexion BDD : ".$e->getMessage());
  //exit;
}


/*
// only if definned
if (!empty($db_host) and !empty($db_user) and !empty($db_pass) and !empty($db_name)) {

// mysql_connection
$db = mysql_connect($db_host, $db_user, $db_pass) or debug(mysql_error($db));
(mysql_ping($db) and mysql_select_db($db_name, $db)) or exit('SQL Server - ping timeout');

// utf-8
mysql_query("SET SQL_MODE = 'REAL_AS_FLOAT,PIPES_AS_CONCAT,ANSI_QUOTES,IGNORE_SPACE';", $db) or debug(mysql_error($db));
mysql_query("SET NAMES `utf8`;", $db) or debug(mysql_error($db));
mysql_query("SET CHARACTER SET `utf8`;", $db) or debug(mysql_error($db));
mysql_query("SET COLLATION_CONNECTION = 'utf8_general_ci';", $db) or debug(mysql_error($db));
mysql_query("SET COLLATION_SERVER = 'utf8_general_ci';", $db) or debug(mysql_error($db));
mysql_query("SET CHARACTER_SET_SERVER = 'utf8';", $db) or debug(mysql_error($db));
mysql_query("SET CHARACTER_SET_DATABASE = 'utf8';", $db) or debug(mysql_error($db));
}
*/
// clean up
unset($db_host, $db_user, $db_pass, $db_name);
