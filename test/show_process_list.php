<?php
$db_rdc_host = 'sqlprive-rm319-001.privatesql';
$db_rdc_user = 'root';
$db_rdc_pass = 'Pthsknum24';
$file_name='process.txt';
$sep="_____________________________________________________________________________________________";
$line=date('Y-m-d H:i:s')."\n";
try{
	$db = new PDO("mysql:host=".$db_rdc_host. $db_rdc_user, $db_rdc_pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(Exception $e){
	die("Échec connexion sql prive :<br>".$e->getMessage());

}

$result = $db->list_processes();
$i=0;
echo "<h3>".date('Y-m-d H:i:s')."</h3>";
$sep="</td><td>";
echo "<table border=1>";
while ($r = $db->fetch_assoc($result)){
	$i++;
	$r['Info']=preg_replace("/\s+/", " ", $r['Info']);
	echo "<tr><td>".$i.$sep.$r["Id"].$sep.$r["Host"].$sep.$r["db"].$sep.$r["Command"].$sep.$r["Time"].$sep.$r['State'].$sep.$r['Info']."</td></tr>\n";
}
echo "</table>";
$db->free_result($result);
$db = null;
?>