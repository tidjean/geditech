<?php
/*
$db_host = 'sqlprive-rm319-001.privatesql';
$db_user = 'geditech';
$db_pass = 'Pthsknum24';
$db_name = 'geditech';
$db_sp = mysql_connect($db_host, $db_user, $db_pass);
mysql_select_db($db_name, $db_sp);
*/
include_once('../inc/db_sqlprive.inc'); //v2017 connexion Geditech

$sql="SELECT ident, DATE_FORMAT(created_on,'%y%m%d') FROM `sc_leads_4sale` WHERE created_on >='2015-01-18 00:00:00'";
$res=$db_sp->query($sql);
$a=$res->rowCount();
while ($r=$res->fetch()){ //fetch row
	$t[$r[0]][0]=$r[1];
}
//mysql_close($db_sp);
unset($db_sp);
/*
$db_host = 'mysql4.60gp';
$db_user = 'rachatde';
$db_pass = 'bgHtzes45';
$db_name = 'rachatde';
$db_rdc = mysql_connect($db_host, $db_user, $db_pass);
mysql_select_db($db_name, $db_rdc);
*/
include_once('../inc/db_rachatde.inc'); //v2017 connexion Rachatde

$sql="SELECT ident,date FROM `dossier`";
$res=$db_rc->query($sql);
$b=$res->rowCount();
$i=0;
$j=0;
while ($r=$res->fetch()){ //fetch row
	if (isset($t[$r[0]])){
		if ($t[$r[0]][0]!=$r[1]){
			echo "UPDATE dossier SET date='".$t[$r[0]][0]."' WHERE ident=".$r[0]." AND date='".$r[1]."';<br>";
			//echo $r[0]." ".$t[$r[0]][0]." ".$r[1]."<br>";
			//if ($r[1]=='000000') $j++;
			//$i++;
		}
	}
}
//echo $a." ".$i." ".$j."<br>";
//mysql_close($db_rdc);
unset($db_rc);
?>
