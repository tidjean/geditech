<?php
$uuid_campaign='0576ae08';
$desired_length =8;
$unique = uniqid();
$uuid_user=substr($unique, 0, $desired_length);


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
$sql="SELECT `id`, `uuid`, `body` FROM `campaigns` WHERE `uuid`='".$uuid_campaign."'";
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
	$campaign['body']=$r['body'];
}
$db=null;
echo "<h1>ORIGINAL BODY</h1>";
echo $campaign['body'];
echo "<hr><hr><hr>";
//$campaign['body']=(preg_replace('/<body[^>]*>/i','',$campaign['body']));
//$campaign['body']=str_replace('<\/body>','',$campaign['body']);
/*
echo "<pre>";
foreach ($campaign as $key => $value){
	echo htmlspecialchars($value);
}
echo "</pre>";
*/
$base="http://www.geditech.com/";
$dir="test/";
$base.=$dir;
$results=array();
$result=array();
preg_match_all('/<a[^>]+href=([\'"])(.+?)\1[^>]*>/i', $campaign['body'], $results);
$result=array_unique($results[2]);//on ne conserve que les liens unique
foreach ($result as $key => $link){
	$new_link=$base."redirect_click_emailing.php?uuid_campaign=".$uuid_campaign."&uuid_user=".$uuid_user."&redirect=".(urlencode($link));
	$campaign['body']=str_replace($link, $new_link, $campaign['body']);
}
/*
$results=array();
$result=array();
preg_match_all('#(<img alt=\"stats\" .*?>)#',$campaign['body'], $results);
$result=array_unique($results[1]);//on ne conserve que les liens 

foreach ($result as $key => $img){
	$campaign['body']=str_replace($img,"<!--".$img."-->", $campaign['body']);
}
*/
$img='<img src="'.$base.'email_view.php?uuid_campaign='.$uuid_campaign.'&uuid_user='.$uuid_user.'" alt="view"  BORDER="0" HEIGHT="0" WIDTH="0" />';
$campaign['body'].=$img;
/*
echo "<hr><pre>";
echo htmlspecialchars($campaign['body']);
echo "</pre></hr>";
*/
echo "<h1>MODIFY BODY</h1>";
echo $campaign['body'];
?>