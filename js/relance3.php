<?php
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
<head>
	<meta charset="utf-8">
	<title>jQuery tablesorter 2.0 - Child Rows with Filter Widget</title>

	<!-- jQuery -->
	<script src="../js/tabsorter/js/jquery.min.js"></script>

	<!-- Demo stuff -->
	<link rel="stylesheet" href="../js/tabsorter/css/jq.css">
	<link href="../js/tabsorter/css/prettify.css" rel="stylesheet">
	<script src="../js/tabsorter/js/prettify.js"></script>
	<script src="../js/tabsorter/js/docs.js"></script>

	<!-- Tablesorter: required -->
	<link rel="stylesheet" href="../js/tabsorter/css/theme.blue.css">
	<script src="../js/tabsorter/js/jquery.tablesorter.js"></script>
	<!--<script src="../js/jquery.tablesorter.widgets.js"></script>-->
	<script src="../js/tabsorter/js/widgets/widget-storage.js"></script>
	<script src="../js/tabsorter/js/widgets/widget-filter.js"></script>

	<!-- Tablesorter: pager -->
	<link rel="stylesheet" href="../js/tabsorter/addons/pager/jquery.tablesorter.pager.css">
	<script src="../js/tabsorter/js/widgets/widget-pager.js"></script>

	<style id="css">
	#container{
	margin-left: auto;
	margin-right: auto;
	margin-top:20px;
	margin-bottom:20px;
	width:1400px;
	}
#table_relance tr.selected_tr td {
	color:red!important
}
/* use class names to hide content for jQuery v3.0 - see https://github.com/jquery/jquery/issues/2308 */
.hidden { display: none; }

/* override child row hovering defined in the theme file */
#table2 tbody > tr.even.hover > td,
#table2 tbody > tr.even:hover > td,
#table2 tbody > tr.even:hover + tr.tablesorter-childRow > td,
#table2 tbody > tr.even:hover + tr.tablesorter-childRow + tr.tablesorter-childRow > td {
	background-color: #fff;
}
#table2 tbody > tr.odd.hover > td,
#table2 tbody > tr.odd:hover > td,
#table2 tbody > tr.odd:hover + tr.tablesorter-childRow > td,
#table2 tbody > tr.odd:hover + tr.tablesorter-childRow + tr.tablesorter-childRow > td {
	background-color: #ebf2fa;
}
#table2 tbody > tr.even:hover > td,
#table2 tbody > tr.odd:hover > td {
	background-color: #d9d9d9;
}
</style>
	<script id="js">
	$( function() {
	var $table1 = $( '#table_relance' )
		.tablesorter({
			sortList: [[0,1]],
			theme : 'blue',
			// this is the default setting
			cssChildRow : "tablesorter-childRow",

			// initialize zebra and filter widgets
			widgets : [ "zebra", "filter", "pager" ],

			widgetOptions: {
				// output default: '{page}/{totalPages}'
				// possible variables: {page}, {totalPages}, {filteredPages}, {startRow}, {endRow}, {filteredRows} and {totalRows}
				//pager_output: '{startRow} - {endRow} / {filteredRows} ({totalRows})',
				pager_output: '{startRow} - {endRow} sur {filteredRows}',
				pager_removeRows: false,
				// include child row content while filtering, if true
				filter_childRows  : false,
				// class name applied to filter row and each input
				filter_cssFilter  : 'tablesorter-filter',
				// search from beginning
				filter_startsWith : false,
				// Set this option to false to make the searches case sensitive
				filter_ignoreCase : true
			}
		});

	// hide child rows - get in the habit of not using .hide()
	// See http://jsfiddle.net/Mottie/u507846y/ & https://github.com/jquery/jquery/issues/1767
	// and https://github.com/jquery/jquery/issues/2308
	// This won't be a problem in jQuery v3.0+
	$table1.find( '.tablesorter-childRow td' ).addClass( 'hidden' );

	// Toggle child row content (td), not hiding the row since we are using rowspan
	// Using delegate because the pager plugin rebuilds the table after each page change
	// "delegate" works in jQuery 1.4.2+; use "live" back to v1.3; for older jQuery - SOL
	$table1.delegate( '.toggle', 'click' ,function() {
		// use "nextUntil" to toggle multiple child rows
		// toggle table cells instead of the row
		$( this )
			.closest( 'tr' )
			.nextUntil( 'tr.tablesorter-hasChildRow' )
			.find( 'td' )
			.toggleClass( 'hidden' );
		return false;
	});

	// Toggle filter_childRows option
	$( 'button.toggle-combined' ).click( function() {
		var wo = $table1[0].config.widgetOptions,
		o = !wo.filter_childRows;
		wo.filter_childRows = o;
		$( '.state1' ).html( o.toString() );
		// update filter; include false parameter to force a new search
		$table1.trigger( 'search', false );
		return false;
	});
	
});</script>
<script src="../js/ajax/select_lead.js"></script>
<script src="../js/ajax/note.js"></script>

</head>
<body>
<div id='container'>
<h1>RELANCE</h1>
<div class="pager" style='display:none;'>
	<br />
		<img src="../js/tabsorter/addons/pager/icons/first.png" class="first" alt="First" />
		<img src="../js/tabsorter/addons/pager/icons/prev.png" class="prev" alt="Prev" />
		<span class="pagedisplay"></span> <!-- this can be any element, including an input -->
		<img src="../js/tabsorter/addons/pager/icons/next.png" class="next" alt="Next" />
		<img src="../js/tabsorter/addons/pager/icons/last.png" class="last" alt="Last" />
		<select class="pagesize" title="Select page size">
			<option value="10">10</option>
			<option value="20" selected='selected'>20</option>
			<option value="30">30</option>
			<option value="40">40</option>
		</select>
		&nbsp;&nbsp;&nbsp;<span style='margin-top:3px;'>Page : </span><select class="gotoPage" title="Select page number"></select>
	</div>
<div>
<table id="table_relance" cellspacing="0" style="width:1400px;display:none;">
	<colgroup>
		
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
			<th class='filter-false'>Ident</th>
			<th class='filter-false'>Nom</th>
			<th data-placeholder="Search">Email</th>
			<th class='filter-false'>Date</th>
			<th class='filter-false'>Telephone</th>
			<th class='filter-false'>Statut</th>
			<th class='filter-false'>email envoye</th>
			<th class='filter-false'>contacte par tel</th>
			<th class='filter-false'>relance 2</th>
			<th class='filter-false'>relance 3</th>
			<th class='filter-false'>Vente</th>
			<th class='filter-false'></th>
			<th class='filter-false'></th>
		</tr>
	</thead>
	<tbody>
<?php
// on se connecte à notre base
try {
	$bdd_rachatde = new PDO('mysql:host=mysql4.60gp;dbname=rachatde;charset=utf8', 'rachatde', 'bgHtzes45', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
}
catch (Exception $e) {
	// En cas d'erreur, on affiche un message et on arrête tout
	die('Erreur Connexion bdd : ' . $e->getMessage());
}
$sql = 'SELECT * FROM `dossier` ORDER BY `ident` DESC LIMIT 10,100';
	// on exécute la requête
	$res=$bdd_rachatde->query($sql);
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
		$res=$bdd_rachatde->query($sql);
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
	$sql="SELECT `ident`, `statut`, `email_envoye`, `contact`, `relance_2`, `relance_3`, `notes`, `select_from_modifier` 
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
	//echo "<h3>Nombre de leads : ".count($t)."</h3>";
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
		//echo "<td rowspan='2' class='collapsible'>test</td>";
		echo "<td><a href='#' class='toggle'>$ident</a></td>";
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
		$display_buttons='none';
		if (!$show_button_select) $display_buttons=block;
		echo "<tr class='tablesorter-childRow'>".PHP_EOL;
		echo "<td colspan='2' style='border:1px solid blue'>".PHP_EOL;
		echo "Notes :<br/><textarea id='note_$ident' rows='15' cols='25'>".$data['note']."</textarea>".PHP_EOL;
		echo "<span id='buttons_$ident' style='display:$display_buttons'>".PHP_EOL;
		echo "<button style='float:left;' type='button'  onclick='annuler_note(\"$ident\",\"".$data['note']."\")'>Annuler</button>".PHP_EOL;
		echo "<button style='float:right;' type='button'  onclick='update_note(\"$ident\")'>Sauver</button>".PHP_EOL;
		echo "</span>".PHP_EOL;
		echo "</td>".PHP_EOL;
		echo "<td colspan='11'>".PHP_EOL;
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
				echo "<span style='float:left;width:195px;'>$field_rdc</span>".PHP_EOL;
				echo "<span style='float:left;width:195px;color:blue;'>$value_field_rdc</span>".PHP_EOL;
				if ($count_affiche_data%3==0) echo "<span style='clear:both'></span>";
			}
		}
		echo "<span style='clear:both'></span></td>".PHP_EOL;
		echo "</tr>".PHP_EOL;
	}
?>

	</tbody>
</table>
</div>
<script>
$(document).ready(function (){
	$('#table_relance').css({'font-family':'Arial, Helvetica, sans-serif','font-size':'8px!important'});
	$('.pager').show();
	$('#table_relance').show();
});
</script>
</body>
</html>
<?php
ob_end_flush();
?>