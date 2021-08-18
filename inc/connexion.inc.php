<?php
//Connexion à GEDITECH
try
{
	// On se connecte à MySQL
	$bdd = new PDO('mysql:host=sqlprive-rm319-001.privatesql;dbname=geditech;charset=utf8', 'geditech', 'Pthsknum24', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
}
catch(Exception $e)
{
	// En cas d'erreur, on affiche un message et on arrête tout
	die('Erreur BDD Ged: '.$e->getMessage());
}
