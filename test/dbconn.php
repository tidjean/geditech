<?php

  try {
  // On se connecte Ã  MySQL
  $bdd = new PDO('mysql:host=mysql4.60gp;dbname=rachatde;charset=utf8', 'rachatde', 'bgHtzes45', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
  } catch (Exception $e) {
  // En cas d'erreur, on affiche un message et on arrÃªte tout
  die('Erreur : ' . $e->getMessage());
  }
?>