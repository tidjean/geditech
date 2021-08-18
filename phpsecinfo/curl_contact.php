<?php
$t=array();
$t['name']='babar';
$t['email']='contact@geditech.com';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "www.geditech.com/contact_2.html");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($t));
$data = curl_exec($ch);
curl_close($ch);
unset($ch);
echo $data."<br>";
?>
