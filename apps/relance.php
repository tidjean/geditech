<?php
//script pour relancer les clients manuellement ou telephoniquement etudier leur dossier
function lead_vendu($array){
	//if (strtolower($array['courtier'])=='babbad' && strtolower($array['info'])=='ok') return true;
//	if (strtolower($array['courtier'])=='bcfinance' && strtolower($array['info'])=='ok') return true;
//	if (strtolower($array['courtier'])=='bdc_conso' && substr(strtolower($array['info']),0,18)=='new file insertion') return true;
//	if (strtolower($array['courtier'])=='boursedescredits' && substr(strtolower($array['info']),0,18)=='new file insertion') return true;
//	if (strtolower($array['courtier'])=='central_finance' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='credit_immo' && strtolower($array['info'])=='ok') return true;
//	if (strtolower($array['courtier'])=='devisprox' && strtolower($array['info'])=='ok') return true;
//	if (strtolower($array['courtier'])=='hsc_bcfinance' && strtolower($array['info'])=='ok') return true;
//	if (strtolower($array['courtier'])=='neodevis_conso' && strtolower($array['info'])=='le lead a ete transfere avec succes') return true;
//	if (strtolower($array['courtier'])=='neodevis_immo' && strtolower($array['info'])=='le lead a ete transfere avec succes') return true;
//	if (strtolower($array['courtier'])=='panoranet' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='placedesleads' && strtolower($array['info'])=='1') return true;
	if (strtolower($array['courtier'])=='placedesleads_scv2' && strtolower($array['info'])=='1') return true;
	if (strtolower($array['courtier'])=='platinium' && strtolower($array['info'])=='ok') return true;
//	if (strtolower($array['courtier'])=='prefeo' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='rouaix' && strtolower($array['info'])=='succes : ok') return true;
	if (strtolower($array['courtier'])=='solutioncredit' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='Rouaix-exclusif' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='rescuefinance' && strtolower($array['info'])=='ok') return true;
	return false;
}
function barre_navigation ($nb_total,$nb_affichage_par_page,$debut,$nb_liens_dans_la_barre) {
	$barre = '';
	// on recherche l'URL courante munie de ses paramètre auxquels on ajoute le paramètre 'debut' qui jouera le role du premier élément de notre LIMIT
	if ($_SERVER['QUERY_STRING'] == "") {
		$query = $_SERVER['PHP_SELF'].'?debut=';
	}
	else {
		$tableau = explode ("debut=", $_SERVER['QUERY_STRING']);
		$nb_element = count ($tableau);
		if ($nb_element == 1) {
			$query = $_SERVER['PHP_SELF'].'?'.$_SERVER['QUERY_STRING'].'&debut=';
		}
		else {
			if ($tableau[0] == "") {
				$query = $_SERVER['PHP_SELF'].'?debut=';
			}
			else {
				$query = $_SERVER['PHP_SELF'].'?'.$tableau[0].'debut=';
			}
		}
	}
	// on calcul le numéro de la page active
	$page_active = floor(($debut/$nb_affichage_par_page)+1);
	// on calcul le nombre de pages total que va prendre notre affichage
	$nb_pages_total = ceil($nb_total/$nb_affichage_par_page);

	// on calcul le premier numero de la barre qui va s'afficher, ainsi que le dernier ($cpt_deb et $cpt_fin)
	// exemple : 2 3 4 5 6 7 8 9 10 11 << $cpt_deb = 2 et $cpt_fin = 11
	if ($nb_liens_dans_la_barre%2==0) {
		$cpt_deb1 = $page_active - ($nb_liens_dans_la_barre/2)+1;
		$cpt_fin1 = $page_active + ($nb_liens_dans_la_barre/2);
	}
	else {
		$cpt_deb1 = $page_active - floor(($nb_liens_dans_la_barre/2));
		$cpt_fin1 = $page_active + floor(($nb_liens_dans_la_barre/2));
	}

	if ($cpt_deb1 <= 1) {
		$cpt_deb = 1;
		$cpt_fin = $nb_liens_dans_la_barre;
	}
	elseif ($cpt_deb1>1 && $cpt_fin1<$nb_pages_total) {
		$cpt_deb = $cpt_deb1;
		$cpt_fin = $cpt_fin1;
	}
	else {
		$cpt_deb = ($nb_pages_total-$nb_liens_dans_la_barre)+1;
		$cpt_fin = $nb_pages_total;
	}
	if ($nb_pages_total <= $nb_liens_dans_la_barre) {
		$cpt_deb=1;
		$cpt_fin=$nb_pages_total;
	}
	// si le premier numéro qui s'affiche est différent de 1, on affiche << qui sera un lien vers la premiere page
	if ($cpt_deb != 1) {
		$cible = $query.(0);
		$lien = '<A HREF="'.$cible.'">&lt;&lt;</A>&nbsp;&nbsp;';
	}
	else {
		$lien='';
	}
	$barre .= $lien;

	// on affiche tous les liens de notre barre, tout en vérifiant de ne pas mettre de lien pour la page active
	for ($cpt = $cpt_deb; $cpt <= $cpt_fin; $cpt++) {
		if ($cpt == $page_active) {
			if ($cpt == $nb_pages_total) {
				$barre .= $cpt;
			}
			else {
				$barre .= $cpt.'&nbsp;-&nbsp;';
			}
		}
		else {
			if ($cpt == $cpt_fin) {
				$barre .= "<A HREF='".$query.(($cpt-1)*$nb_affichage_par_page);
				$barre .= "'>".$cpt."</A>";
			}
			else {
				$barre .= "<A HREF='".$query.(($cpt-1)*$nb_affichage_par_page);
				$barre .= "'>".$cpt."</A>&nbsp;-&nbsp;";
			}
		}
	}
	$fin = ($nb_total - ($nb_total % $nb_affichage_par_page));
	if (($nb_total % $nb_affichage_par_page) == 0) {
		$fin = $fin - $nb_affichage_par_page;
	}
	// si $cpt_fin ne vaut pas la dernière page de la barre de navigation, on affiche un >> qui sera un lien vers la dernière page de navigation
	if ($cpt_fin != $nb_pages_total) {
		$cible = $query.$fin;
		$lien = '&nbsp;&nbsp;<A HREF="'.$cible.'">&gt;&gt;</A>';
	}
	else {
		$lien='';
	}
	$barre .= $lien;
	return $barre;
}
?>

<html>
<head>
	<title>Relance</title>
	<style type="text/css">
	.statut_liste option:checked {
	}
	.div_table{
		width:1200px;
		border:5px solid #8181F7;
		background:pink;
	}

	.data_table{
		border-collapse: collapse;
	}
	.data_table td{
		width:294px;
		text-align:left;
		padding-left:5px;
		border:1px solid #8181F7;
		font-size:14px!important;
	}
	</style>
	<script>
	function show_hide(id) {
		var id_table='table_'+id;
		var table = document.getElementById(id_table);
		if (table.style.display !== 'none'){
			table.style.display = 'none';
		}
		else{
			table.style.display = '';
		}
	}
	</script>
	<script src="../js/jquery-1.11.2.js"></script>
	<script src="../js/ajax/select_lead.js"></script>
</head>

<body>
	<?php
	// on se connecte à notre base
	/*
	try {
	$bdd_rachatde = new PDO('mysql:host=mysql4.60gp;dbname=rachatde;charset=utf8', 'rachatde', 'bgHtzes45', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
}
catch (Exception $e) {
// En cas d'erreur, on affiche un message et on arrête tout
die('Erreur Connexion bdd : ' . $e->getMessage());
}
*/
//include_once('../inc/db_rachatde.inc');
//$bdd_rachatde = $db_rc;
    
//include_once('../inc/db_sqlprive.inc');

// on prépare une requête permettant de calculer le nombre total d'éléments qu'il faudra afficher sur nos différentes pages
$sql  = 'SELECT COUNT(*) FROM dossier';
try{
	$res=$db_sp->query($sql);
}
catch (Exception $e){
	$db_sp = null;
	echo "Erreur sql : ".$e->getMessage();
}
while ($r=$res->fetch(PDO::FETCH_NUM, PDO::FETCH_ORI_NEXT)){
	$nb_total=$r;
}
//print_r($nb_total);

// on teste si ce nombre de vaut pas 0
if (($nb_total = $nb_total[0]) == 0) {
	echo 'Aucune réponse trouvée';
}
else {

	// sinon, on regarde si la variable $debut (le x de notre LIMIT) n'a pas déjà été déclarée, et dans ce cas, on l'initialise à 0
	if (!isset($_GET['debut']) || !is_int($_GET['debut']) || $_GET['debut']>$nb_total) $_GET['debut'] = 0;
	$nb_affichage_par_page = 100;
	// Préparation de la requête avec le LIMIT
	$sql = 'SELECT * FROM `dossier` ORDER BY `ident` DESC LIMIT '.$_GET['debut'].','.$nb_affichage_par_page;
	// on exécute la requête
	$res=$db_sp->query($sql);
	$in_ident="";
	while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
		$t[$r['ident']]=$r;
		$t[$r['ident']]['nb_sale']=0;
		$in_ident.=$r['ident'].",";
	}
	$res=null;
	$in_ident=substr($in_ident,0,-1);
	$sql="SELECT `id_devis` AS 'ident',`code_courtier`, `info` FROM `leads_courtiers` WHERE `id_devis` IN ($in_ident)";
	try{
		$res=$db_sp->query($sql);
	}
	catch (Exception $e){
		$db_sp = null;
		echo "Erreur sql : ".$e->getMessage();
	}
	while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
		if (lead_vendu(array('courtier'=>$r['code_courtier'],'info'=>$r['info']))){
			$t[$r['ident']]['nb_sale']++;
		}
	}
	$sql="SELECT `ident`, `statut`, `email_envoye`, `contact`, `relance2`, `relance3`, `notes`, `select_from`
	FROM `sc_relance`
	WHERE `ident` IN ($in_ident)";
	include('../inc/connexion.inc.php');
	try{
		$res=$bdd->query($sql);
	}
	catch (Exception $e){
		$bdd = null;
		echo "Erreur sql : ".$e->getMessage();
	}
	while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
		$t_sc_relance[$r['ident']]=$r;
		$array_ident_in_sc_relance[]=$r['ident'];
	}
	//print_r($t_sc_relance);
	$res=null;
	$sql="SELECT `id`,`value` FROM `sc_relance_liste_statut` ORDER BY id ASC";
	try{
		$res=$bdd->query($sql);
	}
	catch (Exception $e){
		$bdd = null;
		echo "Erreur sql : ".$e->getMessage();
	}
	while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
		$statut_liste[$r['id']]=$r['value'];
	}
	//print_r($t);
	echo "<table BORDER=1 class='principal'>
	<tr style='background-color:gray'>
	<td>ident</td>
	<td>nom</td>
	<td>email</td>
	<td>date</td>
	<td>telephone</td>
	<td>statut</td>
	<td>email envoye</td>
	<td>contacte par tel</td>
	<td>relance 2</td>
	<td>relance 3</td>
	<td>Note</td>
	<td>Detail</td>
	<td>nb ventes</td>
	</tr>";
	foreach($t as $ident => $data){
		//`ident`, `statut`, `email_envoye`, `contact`, `relance`, `relance_3`, `notes`, `select_from_modifier`
		$show_button_select=false;
		if (!isset($t_sc_relance[$ident])){
			$t_sc_relance[$ident]=array('statut'=>'0', 'email_envoye'=>'empty', 'contact'=>'empty', 'relance_2'=>'empty', 'relance_3'=>'empty', 'notes'=>'empty', 'select_from_modifier'=>'empty');
			$show_button_select=true;
		}
		$style='style=';
		if (count($array_ident_in_sc_relance)>0 && in_array($ident,$array_ident_in_sc_relance)){
			$style.="'color:red;'";
		}
		echo "<tr id='ident_$ident' $style><td>".$ident."</td>".PHP_EOL;
		//if ($data['nb_sale']<=2)
		echo "<td>".$data['nom_emprunteur']."</td>".PHP_EOL;
		echo "<td>".$data['email']."</td>".PHP_EOL;
		echo "<td>".$data['date']."</td>".PHP_EOL;
		echo "<td>".$data['telephone']."<br>".$data['portable']."</td>".PHP_EOL;
		echo "<td>".PHP_EOL;
		echo '<SELECT class="statut_liste" name="statut_liste" size="1">';
		foreach ($statut_liste as $id_statut_liste => $value_statut_liste){
			$selected="";
			$style_list="";
			if(isset($t_sc_relance[$ident]) &&  $t_sc_relance[$ident]['statut']==$id_statut_liste){
				$selected="selected='selected'";
				$style_list='color:red';
			}
			echo "<option value='$id_statut_liste' $selected style='$style_list'>$value_statut_liste</option>".PHP_EOL;
		}
		//else echo "<td></td><td></td>";
		echo "</SELECT>".PHP_EOL;
		echo "</td>".PHP_EOL;
		echo "<td>email envoye</td>".PHP_EOL;
		echo "<td id='contact_$ident'>".$t_sc_relance[$ident]['contact']."</td>".PHP_EOL;
		echo "<td id='relance_2_$ident'>".$t_sc_relance[$ident]['relance_2']."</td>".PHP_EOL;
		echo "<td id='relance_3_$ident'>".$t_sc_relance[$ident]['relance_3']."</td>".PHP_EOL;
		echo "<td><textarea rows='4' cols='10'></textarea></td>".PHP_EOL;
		echo "<td><button type='button' onclick='show_hide($ident)'>data</button>";
		echo "<div id='table_$ident' class='div_table' style='position:absolute;width:1200px;top:50px;left:50px;display:none;'>";
		echo "<table class='data_table'><tr>";
		$count_affiche_data=0;
		$encodage='utf8';
		foreach ($data as $field_rdc => $value_field_rdc){
			$count_affiche_data++;
			$field_rdc=utf8_encode($field_rdc);
			if (is_null($value_field_rdc) || $value_field_rdc=='') $value_field_rdc='empty';
			if (mb_detect_encoding($value_field_rdc, 'UTF-8', true) === false) {
				$encodage="iso";
				$value_field_rdc = utf8_encode($value_field_rdc);
			}
			echo "<td>$field_rdc<br><span style='color:blue;'>$value_field_rdc</span></td>";
			if ($count_affiche_data%4==0) echo "</tr><tr>";
		}
		echo "</tr></table><button style='width:1200px;' type='button' onclick='show_hide($ident)'>HIDE</button></div>";
		echo "</td>".PHP_EOL;
		echo "<td>".$data['nb_sale']."</td>".PHP_EOL;
		echo "<td>update</td>".PHP_EOL;
		echo "<td>";
		if ($show_button_select) echo "<button type='button' id='select_lead_".$ident."' onclick='select_lead(\"$ident\",\"relance\")'>selectionner</button>";
		echo "</td>".PHP_EOL;
		echo "</tr>".PHP_EOL;
	}
	echo '</table><br />';
	// on affiche enfin notre barre
	echo '<b>'.barre_navigation($nb_total, $nb_affichage_par_page, $_GET['debut'], 15).'</b>';
}
// on ferme la connexion à la base de données.
$bdd=null;
$bdd_rachatde=null;
?>
</body>
</html>
