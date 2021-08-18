<?php
$sapi_type = php_sapi_name();
//si le script n'est pas lancer à la ligne de commande (via cron) on demande le login.
if (substr($sapi_type, 0, 3) !== 'cli') {
	// check $_SERVER['HTTP_HOST'] values
	(!isset($_SERVER['HTTP_HOST']) or empty($_SERVER['HTTP_HOST'])) and exit('Oups! The value of $_SERVER["HTTP_HOST"] is required and she can not be empty.');
	// restrict acces
	if (!in_array($_SERVER['REMOTE_ADDR'], array('11.235.98.245')) and $_SERVER['HTTP_HOST'] != 'localhost' and !($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
		header('WWW-Authenticate: Basic realm="Restricted area"');
		header('HTTP/1.0 401 Unauthorized');
		print 'Unauthorized area';
		exit;
	}
}
$db_ini = array(
	'host' => "sqlprive-rm319-001.privatesql",
	'user' => "emailing", 
	'pass' => "taverthg7765",
	'name' => "emailing",
);
$db = mysql_connect($db_ini['host'], $db_ini['user'], $db_ini['pass']) or die(mysql_error($db));
mysql_select_db($db_ini['name'], $db) or die(mysql_error($db));
$sql="SELECT `COLUMN_NAME` 
	FROM `INFORMATION_SCHEMA`.`COLUMNS` 
	WHERE `TABLE_SCHEMA`='".$db_ini['name']."' 
		AND `TABLE_NAME`='users'
		AND LENGTH(`COLUMN_NAME`)=8
		AND `COLUMN_NAME` REGEXP '([a-z0-9]{8})'";
$res=mysql_query($sql) or die($sql."<hr>".mysql_error());
while($r=mysql_fetch_row($res)){
	$fields.="`".$r[0]."`,";
	$val_campaign.="IFNULL(`".$r[0]."`,''), ";
}
$fields=substr($fields,0,-1);
$val_campaign=substr($val_campaign,0,-2);
$j=0;
$sql="SELECT `id`, `email`, $fields 
	FROM `users` 
	WHERE `group` !='insuscrib' 
		AND CONCAT($val_campaign) LIKE '%unsubscribe%'";
$res=mysql_query($sql) or die($sql."<hr>".mysql_error());
echo mysql_num_rows($res)."<br>";
$r=mysql_fetch_row($res);
$id_in="";
while($r=mysql_fetch_row($res)){
	$id_in.=$r[0].", ";
}
$id_in=substr($id_in,0,-2);
$sql="UPDATE `users` SET  `users`.`deleted`='yes' WHERE id IN ($id_in);";
//echo $sql."<br>";
$res=mysql_query($sql) or die($sql."<br>".mysql_error());
?>