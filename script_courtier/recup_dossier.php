<?php
#ob_start();
//--------------------------------------------modification 2015-05-02---------------------------------------------------
//nouveau temps pour rechargement pour géerer les envois différés du lundi on recharge toutes les 30 min le lundi entre 0 et 6h
//--------------------------------------------commentaire précédent rechargement----------------------------------------------------
# refresh
//in_array(date('H'), range(0, 7)) and header('Refresh:600;url='.basename(__file__));
# refresh
//in_array(date('H'), range(8, 19)) and header('Refresh:240;url='.basename(__file__));
# refresh
//in_array(date('H'), range(20, 23)) and header('Refresh:340;url='.basename(__file__));
//-----------------------------------------------------------------------------------------------------------------------------------
if (date('D')!='Mon'){
	//Conservation ancien rechargement pour tous les autres jour que Lundi
	# refresh
	in_array(date('H'), range(0, 7)) and header('Refresh:600;url='.basename(__file__));
	# refresh
	in_array(date('H'), range(8, 19)) and header('Refresh:240;url='.basename(__file__));
	# refresh
	in_array(date('H'), range(20, 23)) and header('Refresh:340;url='.basename(__file__));
}
else{
	//temps porté à 30 min pour la gestion des envois différés du lundi
	in_array(date('H'), range(0, 6)) and header('Refresh:1800;url='.basename(__file__));
	# refresh
	in_array(date('H'), range(7, 7)) and header('Refresh:600;url='.basename(__file__));
	# refresh
	in_array(date('H'), range(8, 19)) and header('Refresh:120;url='.basename(__file__));
	# refresh
	in_array(date('H'), range(20, 23)) and header('Refresh:340;url='.basename(__file__));
}
//----------------------------------------------------fin modification------------------------------------------------------------------------------
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="robots" content="none" />
	<title>Recup dossier</title>
</head>
<body>
	<?php
// geditech.com
#(bool)rand(0, 2) or print "<br /><iframe src='http://www.geditech.com/crons/relance_leads.php'></iframe><br />";
echo "<br />";
/**
* Exécution des scripts pour la nouvelle distribution
*/
//echo "<iframe src='http://www.rachatdecredit.org/script_courtier/include/recup_dossier2009.php' width='600' height='100'></iframe><br /><br />";
	//echo "<iframe src='http://www.rachatdecredit.org/affilies/webservice_solution_credit.php' style='width: 600; height: 100; border: 0 none;'></iframe>";
	echo "<iframe src='http://www.geditech.com/script_courtier/cron.php' style='width: 600; height: 100; border: 0 none;'></iframe>";
		echo "<iframe src='http://www.geditech.com/script_courtier/webservice.php' style='width: 600; height: 100; border: 0 none;'></iframe>";
        
        //echo "<iframe src='http://www.rachatdecredit.org/script_courtier/import_rachatde_sqlprive.php' style='width: 600; height: 100; border: 0 none;'></iframe>";
        
			//stop le 16 fevrier 2015
			// Envoyer les leads à Rouaix pause le 16 sept 2014
			//if (file_exists('script_courtier/include/envoi_leads_rouaix.inc')) {
			//include_once ('script_courtier/include/envoi_leads_rouaix.inc');
			//echo "rouaix ok";
			//}
			//elseif (file_exists('envoi_leads_rouaix.inc')) {
			//include_once ('envoi_leads_rouaix.inc');
			//echo "rouaix ok";
			//}
			//isset($db) and mysql_ping($db) and mysql_close($db);
			unset($db);
			echo "<br /><br />L'exécution du script recup_dossier.php est terminée.<br />";//solution-credit-ok";
			# refresh
			?>
		</body>
		</html>
		<?php #ob_end_flush(); ?>
