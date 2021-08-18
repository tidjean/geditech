<?php
$heure=date('G');
var_dump($heure);
$heure=intval($heure);
var_dump($heure);
if (intval(date('G'))<12)
	echo "c est le matin";
else echo "c est l apres-midi";

?>