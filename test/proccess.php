<?php
set_time_limit(120);
ini_set("log_errors", 1);
ini_set("error_log", "process.txt");
?>
<html>
<head>
</head>
<body>
    <?php
$sleep=10;
$db_rdc_host = 'mysql4.60gp';
$db_rdc_name = 'rachatde';
$db_rdc_user = 'rachatde';
$db_rdc_pass = 'bgHtzes45';
$file_name='process.txt';
$sep="_____________________________________________________________________________________________";
$line=date('Y-m-d H:i:s')."\n";
try{
	$db = new PDO("mysql:host=".$db_rdc_host.";dbname=".$db_rdc_name.";charset=utf8", $db_rdc_user, $db_rdc_pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(Exception $e){
	die("Échec connexion sql prive :<br>".$e->getMessage());

}

$sql="SHOW FULL PROCESSLIST";
$result = $db->query($sql);
while ($row = $db->fetch_assoc($result)){
	$line.=sprintf("ID : %s\nUser : %s\nHost : %s\ndb : %s\nCommand : %s\nTime : %s\nState : %s\nInfo : %s \n$sep\n", $row["Id"],$row["User"],$row["Host"], $row["db"],$row["Command"], $row["Time"],$row["State"], $row["Info"]);
}
$sql="SHOW STATUS LIKE 'Threads%'";
$result= $db->query($sql);
while ($row = $db->fetch_assoc($result)){
	if ($row['Variable_name']=='Threads_connected' || $row['Variable_name']=='Threads_running')
	$line.=sprintf("%s|%s\n",$row['Variable_name'],$row['Value']);
}
$line.=$sep."\n".$sep."\n";
file_put_contents($file_name, $line, FILE_APPEND | LOCK_EX);
sleep($sleep);
$db = null;
    ?>
</body>
</html>