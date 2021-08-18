<?php
$uuid_campaign='0576ae08';
$uuid_user='1';


$db_host = 'sqlprive-rm319-001.privatesql';
$db_name = 'emailing';
$db_user = 'emailing';
$db_pass = 'taverthg7765';
try{
	$db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(Exception $e){
	die("Échec connexion sql prive :<br>".$e->getMessage());
	
}
$sql="SELECT `id`, `uuid`, `body` FROM `campaigns`"; //WHERE `uuid`='".$uuid_campaign."'";
echo $sql."<br>";
try{
	$res=$db->query($sql);
}
catch(Exception $e){
	$db = null;
	die("Érreur sql :<br>$sql<br>".$e->getMessage());
}
$campaign=array();
while($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$campaign['body'].=$r['body']."<hr>";
}
/*
echo "<pre>";
foreach ($campaign as $key => $value){
	echo htmlspecialchars($value);
}
echo "</pre>";
*/
preg_match_all('/<a[^>]+href=([\'"])(.+?)\1[^>]*>/i', $campaign['body'], $results);
$result=array_unique($results[2]);//on ne conserve que les liens unique
print_r($result);
foreach ($result as $key => $link){
	$new_link="http://www.geditech.com/emailingv3/redirect_click_emailing.php?uuid_campaign=".$uuid_campaign."&uuid_user=".$uuid_user."&redirect=".(urlencode($link));
	$campaign['body']=str_replace($link, $new_link, $campaign['body']);
}
/*
echo "<hr><pre>";
echo htmlspecialchars($campaign['body']);
echo "</pre></hr>";
*/
echo $campaign['body'];
?>