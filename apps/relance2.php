<?php
//script pour relancer les clients manuellement ou telephoniquement etudier leur dossier
header( 'Content-type: text/html; charset=utf-8' );
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
	header('WWW-Authenticate: Basic realm="Restricted area"');
	header('HTTP/1.0 401 Unauthorized');
	print 'Unauthorized area';
	exit(0);
}
ob_start();
function lead_vendu($array){
	if (strtolower($array['courtier'])=='babbad' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='bcfinance' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='bdc_conso' && substr(strtolower($array['info']),0,18)=='new file insertion') return true;
	if (strtolower($array['courtier'])=='boursedescredits' && substr(strtolower($array['info']),0,18)=='new file insertion') return true;
	if (strtolower($array['courtier'])=='central_finance' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='credit_immo' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='devisprox' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='hsc_bcfinance' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='neodevis_conso' && strtolower($array['info'])=='le lead a ete transfere avec succes') return true;
	if (strtolower($array['courtier'])=='neodevis_immo' && strtolower($array['info'])=='le lead a ete transfere avec succes') return true;
	if (strtolower($array['courtier'])=='panoranet' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='placedesleads' && strtolower($array['info'])=='1') return true;
	if (strtolower($array['courtier'])=='placedesleads_scv2' && strtolower($array['info'])=='1') return true;
	if (strtolower($array['courtier'])=='platinium' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='prefeo' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='rouaix' && strtolower($array['info'])=='succes : ok') return true;
	if (strtolower($array['courtier'])=='solutioncredit' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='impact1' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='impact2' && strtolower($array['info'])=='ok') return true;
	return false;
}
?>
<!doctype html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Relance</title>
	<style type="text/css">
	body {
		font-family: Arial, Helvetica, sans-serif;
		font-size: smaller;
	}
	.bold {
		font-weight: bold !important;
	}
	.pager {
		padding: 0 20px 5px 20px;
	}
	/* define table skin */
	table.grid {
		margin: 0;
		padding: 0;
		border-collapse: separate;
		border-spacing: 0;
		width: 100%;
	}
	table.grid * {
		font: 11px Arial, Helvetica, sans-serif;
		vertical-align: top;
		text-align: left;
	}
	table.grid thead, table.grid .collapsible {
		background-color: #e6edc1;
	}
	/* use the below style below to hide the collapsed rows via CSS, you must also set the showCollapsed setting to true */
	/*
	table.grid tr.expand-child td {
	display: none;
}
*/
table.grid th {
	color: #565770;
	padding: 4px 16px 4px 0;
	cursor: pointer;
}
table.grid tr.selected_tr td {
	color:red!important
}
table.grid td {
	color: #565770;
	padding: 4px 6px;
}
table.grid th.headerSortUp {
	background: #e6edc1 url(../img/tablesorter_bkgrd.png) no-repeat 100% -80px;
}
table.grid th.headerSortUp span {
	background: #e6edc1 url(../img/tablesorter_bkgrd.png) no-repeat 0 -80px;
}
table.grid th.headerSortDown {
	background: #e6edc1 url(../img/tablesorter_bkgrd.png) no-repeat 100% 2px;
}
table.grid th.headerSortDown span {
	background: #e6edc1 url(../img/tablesorter_bkgrd.png) no-repeat 0 2px;
}
table.grid th span {
	padding: 4px 0 4px 6px;
	font-weight: bold;
}
table.grid a:link,
table.grid a:visited,
table.grid a:focus,
table.grid a:hover {
	color: #565770;
	font-weight: bold;
	text-decoration: underline;
}
table.grid a:hover {
	color: #d07c57;
}
table.grid tr.even {
	background-color: #f0f0f0;
}
/* expand/collapse */
table.grid .collapsible {
	padding: 0 0 3px 0;
}
.collapsible a.collapsed {
	margin: 2px;
	display: block;
	width: 15px;
	height: 15px;
	background: url(../img/tablesorter_expand.png) no-repeat 3px 3px;
	outline: 0;
}
.collapsible a.expanded {
	margin: 2px;
	display: block;
	width: 15px;
	height: 15px;
	background: url(../img/tablesorter_expand.png) no-repeat -24px 3px;
	outline: 0;
}
</style>
<!--<script type="text/javascript" src="../firebug/firebug.js"></script>-->
<script type="text/javascript" src="../js/jquery-1.2.3.js"></script>
<script type="text/javascript" src="../js/jquery.tablesorter.mod.js"></script>
<script type="text/javascript" src="../js/jquery.tablesorter.pager.js"></script>
<script type="text/javascript" src="../js/jquery.tablesorter.collapsible.js"></script>
<script type="text/javascript">
$(document).ready(function (){
	$(".tablesorter")
	/*
	* td.collapsible = collapse to the first table row and show +/-
	* td.collapsible_alt = anchor to order number
	*/
	.collapsible("td.collapsible", {collapse: true})
	.tablesorter({
		// set default sort column
		sortList: [[1,0]],
		// don't sort by first column
		headers: {0: {sorter: false}}
		// set the widgets being used - zebra stripping
		, widgets: ['zebra']
		, onRenderHeader: function (){
			this.wrapInner("<span></span>");
		}
		, debug: false
	})
	.tablesorterPager({container: $("#pager"), positionFixed: false});
});
</script>
<script src="../js/ajax/select_lead.js"></script>
</head>
<body>
	<h2>RELANCE</h2>
	<div id="pager" class="pager">
		<form>
			<input type="button" value="&lt;&lt;" class="first" />
			<input type="button" value="&lt;" class="prev" />
			<input type="text" class="pagedisplay"/>
			<input type="button" value="&gt;" class="next" />
			<input type="button" value="&gt;&gt;" class="last" />
			<select class="pagesize">
				<option selected="selected"  value="10">10</option>
				<option value="20">20</option>
				<option value="30">30</option>
				<option value="40">40</option>
			</select>
		</form>
	</div>
	<table id="table_relance" class="grid tablesorter" cellspacing="0" style="width: auto;display:none;">
		<colgroup>
			<col width="19" />
			<col width="85" />
			<col width="120" />
			<col width="250" />
			<col width="90" />
			<col width="70" />
			<col width="70" />
			<col width="120" />
			<col width="120" />
			<col width="120" />
			<col width="120" />
			<col width="19" />
			<col width="60" />
			<col width="60" />

		</colgroup>
		<thead>
			<tr>
				<th style="padding: 0; margin: 0;"></th>
				<th>Ident</th>
				<th>Nom</th>
				<th>Email</th>
				<th>Date</th>
				<th>Telephone</th>
				<th>Statut</th>
				<th>email envoye</th>
				<th>contacte par tel</th>
				<th>relance 2</th>
				<th>relance 3</th>
				<th>Vente</th>
				<th></th>
				<th></th>
			</tr>
		</thead>
		<tbody>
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
	include_once('../inc/db_sqlprive.inc');
	$bdd_geditech = $db_sp;

	$sql = 'SELECT * FROM `dossier` ORDER BY `ident` DESC LIMIT 10,100';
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
		$bdd = null;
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
	//$t=krsort($t);
	foreach($t as $ident => $data){
		if ($data['nb_sale']>2) unset($t[$ident]);
	}
	echo "<h3>Nombre de leads : ".count($t)."</h3>";
	$class_tr="even";
	foreach($t as $ident => $data){
		$show_button_select=false;
		if (!isset($t_sc_relance[$ident])){
			$t_sc_relance[$ident]=array('statut'=>'0', 'email_envoye'=>'', 'contact'=>'', 'relance_2'=>'', 'relance_3'=>'', 'notes'=>'', 'select_from_modifier'=>'');
			$show_button_select=true;
		}
		if($calss_tr=="even") $class_tr="";
		else $calss_tr="even";
		$style='';
		$class_selected_tr='';
		if (count($array_ident_in_sc_relance)>0 && in_array($ident,$array_ident_in_sc_relance)){
			$class_selected_tr='selected_tr';
		}
		echo "<tr id='ident_$ident' class='$class_selected_tr $class_tr'>".PHP_EOL;
		echo "<td rowspan='2' class='collapsible'></td>";
		echo "<td class='collapsible_alt'>$ident</td>";
		echo "<td>".$data['nom_emprunteur']."</td>".PHP_EOL;
		echo "<td>".$data['email']."</td>".PHP_EOL;
		echo "<td>".$data['date']."</td>".PHP_EOL;
		echo "<td>".$data['telephone']."<br>".$data['portable']."</td>".PHP_EOL;
		echo "<td>".PHP_EOL;
		echo "<SELECT id='statut_$ident' class='statut_liste' name='statut_liste' size='1'>";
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
		echo "<td style='text-align:center'>".$data['nb_sale']."</td>".PHP_EOL;
		echo "<td>";
		if ($show_button_select) echo "<button type='button' id='select_lead_".$ident."' onclick='select_lead(\"$ident\",\"relance\")'>selectionner</button>";
		echo "</td>".PHP_EOL;
		echo "<td id='modifier_$ident'>";
		if (!$show_button_select) echo "<a href='http://www.geditech.com/apps/modifier2.php?ident=$ident' target='_blank'>Modifier</a>";
			echo "</td>".PHP_EOL;
			echo "</tr>".PHP_EOL;


			echo "<tr class='expand-child'>".PHP_EOL;
			echo "<td colspan='2' style='border:1px solid blue'>Notes :<br/><textarea rows='20' cols='30'>".$data['note']."</textarea></td>".PHP_EOL;
			echo "<td colspan='12' style='border:2px solid green'>".PHP_EOL;
			echo "<div class='bold'>".PHP_EOL;
			echo "<div style='width:1210px'>".PHP_EOL;
			$encodage='UTF-8';
			$count_affiche_data=0;
			foreach ($data as $field_rdc => $value_field_rdc){
				if ($field_rdc!='sDistribution'){
					$count_affiche_data++;
					$field_rdc=utf8_encode($field_rdc);
					if (is_null($value_field_rdc) || $value_field_rdc=='') $value_field_rdc='_';
					if (mb_detect_encoding($value_field_rdc, $encodage, true) === false) {
						$value_field_rdc = utf8_encode($value_field_rdc);
					}
					echo "<span style='float:left;width:200px;'>$field_rdc</span>".PHP_EOL;
					echo "<span style='float:left;width:200px;color:blue;'>$value_field_rdc</span>".PHP_EOL;
					if ($count_affiche_data%3==0) echo "</div><div style='width:1210px'>";
				}
			}
			echo "</div>".PHP_EOL;
			echo "</div>".PHP_EOL;
			echo "</td>".PHP_EOL;
			echo "</tr>".PHP_EOL;
		}
		?>

	</tbody>
</table>
<script>
$(document).ready(function (){
	$('#table_relance').show();
});
</script>
</body>
</html>
<?php
ob_end_flush();
?>
