<?php
ob_start();

$uuid='6ea540fa';// uuid du courtier hsc_bdc_conso de la table sc_courtiers
$ident=$_GET['ident'];
echo $ident."<hr>";


ob_end_flush();
// -EOF-
