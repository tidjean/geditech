<?php
$uuid_campaign=$_GET['uuid_campaign'];
$uuid_user=$_GET['uuid_user'];
$file="./view/".$uuid_campaign.".txt";
$date=date('Y-m-d H:i:s');
file_put_contents($file,$uuid_user.";".$date.PHP_EOL, FILE_APPEND);
?>