<?php
/*
$mysql_db_hostname = "sqlprive-rm319-001.privatesql";
$mysql_db_user = "geditech";
$mysql_db_password = "Pthsknum24";
$mysql_db_database = "geditech";

try {
$bdd_sql_prive=new PDO('mysql:host='.$mysql_db_hostname.';dbname='.$mysql_db_database, $mysql_db_user, $mysql_db_password);
$bdd_sql_prive->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}

catch(PDOException $e){
die('Impossible de se connecter au sql priv�');
}
*/
include_once('./inc/db_sqlprive.inc');
$bdd_sql_prive = $db_sp;
?>
