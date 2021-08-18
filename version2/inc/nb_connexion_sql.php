<?php
header('Refresh:300;url='.basename(__file__));
$db_host = 'sqlprive-rm319-001.privatesql';
$db_user = 'root';
$db_pass = 'pherthft34';
$db_name = 'geditech';
$link = mysql_connect($db_host, $db_user, $db_pass);
$result = mysql_list_processes($link);
$nb=0;
$date=date('Y-m-d H:i:s');
$content=$date."\n";
while ($row = mysql_fetch_assoc($result)){
	$nb++;
	$content.=$nb." ";
	foreach ($row as $key => $value){
		$content.=$key." : ".$value." | ";
	}
	$content.="\n";
	//printf("%s %s %s %s %s %s<br>",$nb, $row["Id"], $row["Host"], $row["db"],$row["Command"], $row["Time"]);
}
$content.="______________________________________________________________________________________________________\n";
mysql_free_result($result);
mysql_close($link);
//file_put_contents('log_sql.txt', $content, FILE_APPEND);
$content=nl2br($content);
echo $content;
?>