<?php
$db_host = 'mysql4.60gp';
$db_user = 'rachatde';
$db_pass = 'bgHtzes45';
$db_name = 'rachatde';
// mysql_connection
$db_rdc = mysql_connect($db_host, $db_user, $db_pass) or debug(mysql_error(), true);
(mysql_ping($db_rdc) and mysql_select_db($db_name, $db_rdc)) or exit('SQL Server - ping timeout');
$db_host = 'sqlprive-rm319-001.privatesql';
$db_user = 'geditech';
$db_pass = 'pherthft34';
$db_name = 'geditech';
$db = mysql_connect($db_host, $db_user, $db_pass) or debug(mysql_error($db));
(mysql_ping($db) and mysql_select_db($db_name, $db)) or exit('SQL Server - ping timeout');
$email=$_GET['email'];
if(filter_var($email, FILTER_VALIDATE_EMAIL)==false){  
	echo "email erreur : ".$email."<br>";
}
else{
	$sql="SELECT * FROM `sc_leads_4sale` WHERE email='$email' order by ident DESC";
	$res=mysql_query($sql,$db) or die ($sql." ".mysql_error());
	$t=array();
	echo "<h2>Leads dans sc_leads_4sale</h2>";
	echo "<table Border=1>";
	while ($r=mysql_fetch_assoc($res)){
		$t[]=$r;
		echo "<tr><td>".$r['id']."</td><td>".$r['ident']."</td><td>".$r['email']."</td><td>".$r['created_on']."</td></tr>";
	}
	echo "</table>";
	echo "<h2>Leads exportes dans sc_stats_sales</h2>";
	echo "<table Border=1>";
	for ($i=0;$i<count($t);$i++){
		$sql="SELECT code_courtier,id_leads_4sale,sc_stats_sales.email,datetime_sale FROM  `sc_stats_sales` 
			LEFT JOIN sc_courtiers ON sc_courtiers.id=sc_stats_sales.id_courtier
			WHERE id_leads_4sale=".$t[$i]['id']; 
		//echo $sql."<br>";
		$res=mysql_query($sql,$db) or die ($sql." ".mysql_error());
		while ($r=mysql_fetch_assoc($res)){
			echo "<tr><td>".$r['code_courtier']."</td><td>".$r['id_leads_4sale']."</td><td>".$r['email']."</td><td>".$r['datetime_sale']."</td></tr>";
		}
	}
	echo "</table>";

	echo "<h2>resultat exportation</h2>";
	echo "<table Border=1>";
	for ($i=0;$i<count($t);$i++){
		$sql="SELECT code_courtier, id_devis,  `email` ,  `transmis_le` ,  `status` ,  `info` 
			FROM  `leads_courtiers` 
			WHERE id_devis=".$t[$i]['ident'];
		$sql.=" ORDER BY id_devis ASC";
		//echo $sql."<br>";
		$res=mysql_query($sql,$db_rdc) or die ($sql." ".mysql_error());
		while ($r=mysql_fetch_assoc($res)){
			echo "<tr><td>".$r['code_courtier']."</td><td>".$r['id_devis']."</td><td>".$r['email']."</td><td>".$r['transmis_le']."</td><td>".$r['status']."</td><td>".$r['info']."</td></tr>";
		}
	}
	echo "</table>";
}
?>