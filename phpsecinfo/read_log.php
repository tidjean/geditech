<?php
/*$handle = fopen("geditech.com-16-02-2015.log", "r");
$findme='/apps/stats_distributions.php ';
$findme2='rachat';
if ($handle) {
while (($line = fgets($handle)) !== false) {
//echo $line."<br>";
$pos = stripos($line, $findme);
if ($pos !== false) {
$pos = stripos($line, $findme2);
//if ($pos !== false) {
$dates=explode("-",$line);
$lines[$dates[1]]=$line;
//}
}
}
fclose($handle);
}
else {
echo "le fichier $handle n existe pas";
}
foreach ($lines as $key=> $value){
echo $value."<br>";
}
*/
$m=array();
$name="source_vente.txt";
$findme='www.rachatdecredit.org';
$handle = fopen($name, "r");
if ($handle) {
	while (($line = fgets($handle)) !== false) {
		$matches=array();
		preg_match("/href=\"http:\/\/www.(.*?)\?/i", $line, $matches);
		if (isset($matches[1]))
		$links[]=$matches[1];
	}
}
else {
	echo "le fichier $name n existe pas";
}
$links=array_unique($links);
foreach ($links as $key => $value){
	echo $value."<br>";
}
?>
