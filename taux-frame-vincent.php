<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<title>123Finances : http://www.123finances.eu</title>
	<link href="http://www.geditech.com/taux.css" rel="stylesheet" type="text/css"/>
</head>
<body>
	<div class="dossier2_haut"><span>Taux de credit immobilier </span></div>
	<div class="dossier2_mil">
		<div>
			<table width="190" border="0" align="center" cellpadding="0" cellspacing="0">
				<?php
				/*
				$serveur = 'sqlprive-rm319-001.privatesql';
				$baseDeDonnee = 'geditech';
				$login = 'root';
				$motDePasse = 'Pthsknum24';
				*/
				// on se connecte a MySQL
				include_once('./inc/db_sqlprive.inc'); //Connexion à BDD geditech db_sp
				//$connexion = mysql_connect($serveur, $login, $motDePasse);

				// si probleme a la connexion
				//if (!$connexion)
				//die("Connexion impossible: ".mysql_error());

				// on selectionne la base
				//mysql_select_db($baseDeDonnee, $connexion);
				//unset($serveur, $login, $motDePasse, $baseDeDonnee);
				//var_dump ($db_sp);

				setlocale(LC_TIME, "fr_FR");
				$mois_courant = strftime("%B");
				//$res_taux_evolutif = mysql_query("Select * from taux_evolutif where mois='".$mois_courant."'") or mysql_die("Erreur sur le type de contrat de travail");

				$res_taux_evolutif = $db_sp->query("SELECT * from taux_evolutif where mois='".$mois_courant."'");
				//while ($liste_taux_evolutif = mysql_fetch_array($res_taux_evolutif))
				while ($liste_taux_evolutif = $res_taux_evolutif->fetch())
				{
					echo "<tr>";
					echo "<td width='120' height='16' style=''>".$liste_taux_evolutif['duree_pret']." &nbsp;.................</td>";
					echo "<td width='50' height='16'style=''>".$liste_taux_evolutif['valeur_taux']." </td>";
					echo "</tr>";
				}
				unset($liste_taux_evolutif, $res_taux_evolutif);
				//mysql_close($connexion);
				//unset($connexion);
				?>
				<!--
				<tr>
				<td width="120" height="16" style="">10 ans  &nbsp;.................</td>
				<td width="50" height="16"style="">2,60 % </td>
			</tr>
			<tr>
			<td width="120" height="16" style="">15 ans  &nbsp;.................</td>
			<td width="50" height="16">2,95 % </td>
		</tr>
		<tr>
		<td height="16"style="">20 ans  &nbsp;.................</td>
		<td height="16">3,10 % </td>
	</tr>
	<tr>
	<td height="18">25 ans  &nbsp;.................</td>
	<td>3,39 % </td>
</tr>
<tr>
<td height="19">30 ans  &nbsp;.................</td>
<td>3,69 % </td>
</tr>
<tr>
<td height="23">35 ans  &nbsp;.................</td>
<td>3,95 % </td>
</tr>
<tr>
<td height="19">40 ans  &nbsp;.................</td>
<td>4 % </td>
</tr>
-->
<tr>
	<td height="21" colspan="2"><hr style="margin-left:-10px;width:100%" /></td>
</tr>
</table>
</div>
<div class="tableau-taux">Tx nominaux hors assur mai 2013 </div>
</div>
<div class="dossier2_bas">&nbsp;</div>
</body>
</html>
