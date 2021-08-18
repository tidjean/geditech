<?php
function uuid(){
//echo $_SERVER['REQUEST_URI'];
	$mystring = $_SERVER['REQUEST_URI'];
	$findme   = '.html';
	//page accesible par http://www.1rachatcredit.com/emailing-mirror-12345678.html?email= voir .htaccess
	$pos = strpos($mystring, $findme);
	if ($pos!==false)
		$tab_uri=explode($findme,$_SERVER['REQUEST_URI']);
	$findme   = '.php';
	//page accesible par http://www.1rachatcredit.com/emailingv3/emailing-mirror-uuid.php?email= voir .htaccess
	$pos = strpos($mystring, $findme);
	if ($pos!==false)
		$tab_uri=explode($findme,$_SERVER['REQUEST_URI']);
	$tab_uuid=explode('-',$tab_uri[0]);
	$uuid=$tab_uuid[count($tab_uuid)-1];
	return $uuid;
}
?>