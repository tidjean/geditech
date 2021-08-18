<?php
header( 'Content-type: text/html; charset=utf-8' );
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
	header('WWW-Authenticate: Basic realm="Restricted area"');
	header('HTTP/1.0 401 Unauthorized');
	print 'Unauthorized area';
	exit(0);
}
//ob_start();
/*
$db_rdc_host = 'mysql4.60gp';
$db_rdc_name = 'rachatde';
$db_rdc_user = 'rachatde';
$db_rdc_pass = 'bgHtzes45';
*/
function udate($format, $utimestamp = null){
	if (is_null($utimestamp))
	$utimestamp = microtime(true);
	$timestamp = floor($utimestamp);
	$milliseconds = round(($utimestamp - $timestamp) * 1000000);
	return date(preg_replace('`(?<!\\\\)u`', $milliseconds, $format), $timestamp);
}
function lead_vendu($array){
	if (strtolower($array['courtier'])=='babbad' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='bcfinance' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='bdc_conso' && substr(strtolower($array['info']),0,18)=='new file insertion') return true;
	if (strtolower($array['courtier'])=='boursedescredits' && substr(strtolower($array['info']),0,18)=='new file insertion') return true;
	if (strtolower($array['courtier'])=='central_finance' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='credit_immo' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='devisprox' && strtolower($array['info'])=='ok') return true;
	if (strtolower($array['courtier'])=='devisprox27' && strtolower($array['info'])=='ok') return true;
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
<link rel="stylesheet"
	href="../js/tabsorter/addons/pager/jquery.tablesorter.pager.css">
<script src="../js/tabsorter/js/widgets/widget-pager.js"></script>
<link rel="stylesheet"
	href="../js/datepicker/themes/base/jquery.ui.all.css">
<script src="../js/datepicker/jquery.ui.core.js"></script>
<script src="../js/datepicker/jquery.ui.widget.js"></script>
<script src="../js/datepicker/jquery.ui.datepicker.js"></script>
<script src="../js/datepicker/jquery.ui.datepicker-fr.js"></script>
<style id="css">
#container {
	margin-left: auto;
	margin-right: auto;
	margin-top: 20px;
	margin-bottom: 20px;
	width: 1400px;
}

#loader {
	position: absolute;
	left: 45%;
	bottom: 45%;
}

#result_ajax {
	display: table;
	min-height: 2px;
	margin: 5px 5px 5px 5px;
	padding: 8px 10px 5px 10px;
	/*font:20px Arial, helvetica, Garuda sans-serif;*/
	min-width: 1px;
	max-width: 1000px;
	color: rgba(0, 0, 0, 0);
	border: 0px;
	position: absolute;
	left: 40%;
	bottom: 40%;
}

#result_ajax.success {
	border: 1px solid green;
	color: green;
	background-color: #DBFF94;
}

#result_ajax.error {
	border: 1px solid red;
	color: red;
	background-color: #FFCCCC;
}

#table_relance tr.selected_tr td {
	color: red !important
}
/* use class names to hide content for jQuery v3.0 - see https://github.com/jquery/jquery/issues/2308 */
.hidden {
	display: none;
}

/* override child row hovering defined in the theme file */
#table2 tbody>tr.even.hover>td, #table2 tbody>tr.even:hover>td, #table2 tbody>tr.even:hover+tr.tablesorter-childRow>td,
	#table2 tbody>tr.even:hover+tr.tablesorter-childRow+tr.tablesorter-childRow>td
	{
	background-color: #fff;
}

#table2 tbody>tr.odd.hover>td, #table2 tbody>tr.odd:hover>td, #table2 tbody>tr.odd:hover+tr.tablesorter-childRow>td,
	#table2 tbody>tr.odd:hover+tr.tablesorter-childRow+tr.tablesorter-childRow>td
	{
	background-color: #ebf2fa;
}

#table2 tbody>tr.even:hover>td, #table2 tbody>tr.odd:hover>td {
	background-color: #d9d9d9;
}
</style>
<script id="js">
		$( function() {
			$.tablesorter.addParser({
				id: "select",
				is: function () {
					return false;
				},
				format: function (s, table, cell) {
					// since the select can get multiple results in an array,
					// we combine all the values using join(',')
					//bug on join return ($(cell).find('select').val() || []).join(',') || s;
					//this seems to work well
					//return ($.makeArray($(cell).find('select').val()) || []).join(',') || s;
					// but do to the fact that we only use one selected value we don't need to join
					return $(cell).find('select').val();
				},
				type: "text"
			});
			$.tablesorter.addParser({
				id: 'input',
				is: function(s) {
					return false;
				},
				format: function(s, table, cell, cellIndex) {
					var $c = $(cell);
					// return 1 for true, 2 for false, so true sorts before false
					if (!$c.hasClass('updateInput')) {
						$c
						.addClass('updateInput')
						.bind('keyup', function() {
							$(table).trigger('updateCell', [cell, false]); // false to prevent resort
						});
					}
					return $c.find('input').val();
				},
				type: 'text'
			});
			var $table1 = $( '#table_relance' )
			.tablesorter({
				sortList: [[0,1]],
				theme : 'blue',
				headers: { 5: { sorter: 'select'},6: { sorter: 'select'},7: { sorter: 'input'},8: { sorter: 'input'},9: { sorter: 'input'}},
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
			$( ".toggle" ).click(function() {
				$( this ).toggleClass( "plus" );
			});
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

		});
		</script>
<script src="../js/ajax/update_date.js"></script>
<script src="../js/ajax/select_lead.js"></script>
<script src="../js/ajax/update_note.js"></script>
<script src="../js/ajax/update_list.js"></script>
</head>
<body>
	<div id="result_ajax"></div>
	<div id="loader">
		<img src='../js/tabsorter/addons/pager/icons/loader.gif' height="84"
			width="84" title='loader' alt='' ;/></img>
	</div>
	<div id='container'>
		<h1>RELANCE</h1>
		<div class="pager" style='display: none;'>
			<br /> <img src="../js/tabsorter/addons/pager/icons/first.png"
				class="first" alt="First" /> <img
				src="../js/tabsorter/addons/pager/icons/prev.png" class="prev"
				alt="Prev" /> <span class="pagedisplay"></span>
			<!-- this can be any element, including an input -->
			<img src="../js/tabsorter/addons/pager/icons/next.png" class="next"
				alt="Next" /> <img src="../js/tabsorter/addons/pager/icons/last.png"
				class="last" alt="Last" /> <select class="pagesize"
				title="Select page size">
				<option value="10">10</option>
				<option value="20" selected='selected'>20</option>
				<option value="30">30</option>
				<option value="40">40</option>
			</select> &nbsp;&nbsp;&nbsp;<span style='margin-top: 3px;'>Page : </span><select
				class="gotoPage" title="Select page number"></select>
		</div>
		<div>
			<table id="table_relance" cellspacing="0"
				style="display: none; table-layout: fixed;">
				<colgroup>

					<col width="55" />
					<!-- ident -->
					<col width="150" />
					<!-- nom -->
					<col width="200" />
					<!-- email -->
					<col width="70" />
					<!-- date -->
					<col width="70" />
					<!-- tel -->
					<col width="120" />
					<!-- statut -->
					<col width="80" />
					<!-- email envoye -->
					<col width="110" />
					<!-- conatct -->
					<col width="110" />
					<!-- relance 2 -->
					<col width="110" />
					<!-- relance 3 -->
					<col width="60" />
					<!-- vente -->
					<col width="60" />
					<!-- selectionner -->
					<col width="60" />
					<!-- modifier -->

				</colgroup>
				<thead>
					<tr>
						<th data-placeholder="Search">Ident</th>
						<th class='filter-false'>Nom</th>
						<th data-placeholder="Search">Email</th>
						<th class='filter-false'>Date</th>
						<th class='filter-false'>Telephone</th>
						<th class='filter-false extractor-select'>Statut</th>
						<th class='filter-false'>email envoye</th>
						<th class='filter-false'>contacte par tel</th>
						<th class='filter-false'>relance 2</th>
						<th class='filter-false'>relance 3</th>
						<th class='filter-false'>Vente</th>
						<th class='sorter-false filter-false'></th>
						<th class='sorter-false filter-false'></th>
					</tr>
				</thead>
				<tbody>
						<?php
						include('../inc/connexion.inc.php');
						//$sql="SELECT * FROM `sc_leads_4sale` WHERE email='adelinemandin@sfr.fr' ORDER BY `ident` DESC";
						$sql ="SELECT `id`, `ident`, `e_nom`, `e_prenom`, `e_dob`, `e_profession`, `e_anciennete`, `e_contrat`, `e_revenus`, `c_nom`, `c_prenom`, `c_dob`, `c_profession`, `c_anciennete`,
						`c_contrat`, `c_revenus`, `adresse`, `cp`, `ville`, `tel_gsm`, `tel_fix`, `email`, `etat_civil`, `nb_enf`, `age_enf`, `rev_fonciers`, `rev_caf`, `rev_apl`, `rev_pens_alim`,
						`rev_autre`, `rev_autre_nature`, `logement`, `valeur_immo`, `loyer`, `dep_pens_alim`, `immo_crd`, `immo_mens`, `conso_crd`, `conso_mens`, `dettes_banque`, `dettes_autres`,
						`dettes_nature`, `tresorerie`, `rac_effectue`, `ficp`, `ib`, `date`, `ip`, `site_provenance`, `created_on`, `max_sales`, `total_sales`, `exclusif`,
						`id_courtier_exclusif`, `total_points` , `commentaires`
						FROM `sc_leads_4sale`
						ORDER BY `ident` DESC LIMIT 0, 1000";
						// on exécute la requête
						$res=$bdd->query($sql);
						$in_ident="";
						$in_id="";
						$t_ident_from_id=array();
						$t=array();
						$emails="";
						while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
							$t[$r['ident']]=$r;
							$t_ident_from_id[$r['id']]=$r['ident'];
							$t[$r['ident']]['nb_sale']=0;
							$in_ident.=$r['ident'].",";
							$in_id.=$r['id'].",";
							$emails.="'".$r['email']."',";
						}
						$res=null;
						$in_id=substr($in_id,0,-1);
						$in_ident=substr($in_ident,0,-1);
						$emails=substr($emails,0,-1);

						//--------------------calcul export de puis sc_stats_sale geditech-----------------------------------------------------------------
						/*
						$sql="SELECT `id_leads_4sale`
						FROM `sc_stats_sales`
						WHERE `id_leads_4sale` IN ($in_id);
						try{
						$res=$bdd->query($sql);
					}
					catch (Exception $e){
					$bdd = null;
					echo "Erreur sql : $sql<br>".$e->getMessage();
				}
				while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
				$t[$t_ident_from_id[$r['id_leads_4sale']]]['nb_sale']++;
			}
			*/
			//--------------------fin----------------------------------------------------------------------------------------------------------

			//--------------------calcul vente depuis leads_courtiers rdc -----------------------------------------------------------------
			//echo "debut rdc : ".udate('H:i:s.u')."<br />";
			//try{
				/*
				$db_rdc = new PDO("mysql:host=".$db_rdc_host.";dbname=".$db_rdc_name.";charset=utf8", $db_rdc_user, $db_rdc_pass);
				$db_rdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
			}
			catch(Exception $e){
			$bdd=null;
			$db_rdc=null;
			die("Échec connexion rdc :<br>".$e->getMessage());
		}
		*/
		include_once('../inc/db_rachatde.inc'); //regroupement des connexions
		//$db_rdc = $db_rc;

		/*
		$sql="SELECT `id_devis` AS 'ident', `code_courtier`, `info`
		FROM  `leads_courtiers`
		WHERE `id_devis` IN ($in_ident)";
		*/
		$sql="SELECT `ident` FROM  `stats_leads_vendus` WHERE `ident` IN ($in_ident)";

		try{
			$res=$db_rc->query($sql);
		}
		catch (Exception $e){
			$db_rc = null;
			echo "Erreur sql : $sql<br>".$e->getMessage();
		}
		$db_rc = null;
		//echo "fin rdc : ".udate('H:i:s.u')."<br />";
		while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
			//if (lead_vendu(array('courtier'=>$r['code_courtier'],'info'=>$r['info']))){
			$t[$r['ident']]['nb_sale']++;
			//}
		}
		//echo "debut nb vente : ".udate('H:i:s.u')."<br />";
		//--------------------fin-------------------------------------------------------------------------------------------------------------
		$sql="SELECT `ident`, `statut`, `email_envoye`, `contact`, `relance2`, `relance3`, `notes`, `select_from`
		FROM `sc_relance`
		WHERE `ident` IN ($in_ident)";
		try{
			$res=$bdd->query($sql);
		}
		catch (Exception $e){
			$bdd = null;
			echo "Erreur sql : $sql<br>".$e->getMessage();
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
			echo "Erreur sql : $sql<br>".$e->getMessage();
		}
		while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
			$statut_liste[$r['id']]=$r['value'];
		}
		/*
		$t[443415]['nb_sale']=5;
		$t[443416]['nb_sale']=1;
		$t[443417]['nb_sale']=2;
		*/
		//print_r($t);
		//$t=krsort($t);
		//calcul nombre de vente pour les doublons
		//echo "fin nb vente : ".udate('H:i:s.u')."<br />";
		foreach($t as $ident => $data){
			foreach($t as $ident2 => $data2){
				//t order by ident DESC
				if ($ident>$ident2 && $data['email']==$data2['email'] && $data['date']==$data2['date']){
					$t[$ident]['nb_sale']+=$t[$ident2]['nb_sale'];
				}
			}
			//echo $ident." ".$t[$ident]['nb_sale']."<br>";
		}
		//affectation du même nombre de vente au lead ayant le même email et supression de ceux qui ont un nombre de vente > 2 et qui ne sont pas selectionnés depuis stat_vente
		foreach($t as $ident => $data){
			foreach($t as $ident2 => $data2){
				if ($ident>$ident2 && $data['email']==$data2['email'] && $data['date']==$data2['date']){
					$t[$ident2]['nb_sale']=$t[$ident]['nb_sale'];
				}
			}
		}
		$nb_first_lead=0;
		foreach($t as $ident => $data){
			$nb_first_lead++;
			//echo $ident." ".$t_sc_relance[$ident]['select_from']." ".$data['nb_sale']."<hr>";
			foreach($t as $ident2 => $data2){
				//echo $ident2." ".$t_sc_relance[$ident2]['select_from']." ".$data2['nb_sale']."<hr>";
				if ($ident>$ident2 && $data['email']==$data2['email'] && $data['date']==$data2['date']){
					if ($t_sc_relance[$ident]['select_from']=='stat_vente' && $t_sc_relance[$ident2]['select_from']!='stat_vente') unset($t[$ident2]);
					else unset($t[$ident]);
				}
			}
			if (isset($t[$ident])
			&& ( ($nb_first_lead<8 && !isset($t_sc_relance[$ident]))
			|| ($t[$ident]['nb_sale'] > 2 && $t_sc_relance[$ident]['select_from']!='stat_vente') ) ){
				unset($t[$ident]);
			}
			//echo "<hr>";
		}
		$class_tr="even";
		$nb_first_lead=0;
		foreach($t as $ident => $data){
			foreach($data as $field_geditech => $value_geditech){
				if (is_null($value_geditech)) $data[$field_geditech]='';
				$data[$field_geditech]=stripslashes($value_geditech);
			}
			$show_button_select=false;
			if (!isset($t_sc_relance[$ident])){
				$t_sc_relance[$ident]=array('statut'=>'0', 'email_envoye'=>'', 'contact'=>'', 'relance_2'=>'', 'relance_3'=>'', 'notes'=>'', 'select_from'=>'');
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
			echo "<td><a href='#' class='toggle plus'>$ident</a></td>";
			echo "<td>".$data['e_nom']."</td>".PHP_EOL;
			echo "<td>".$data['email']."</td>".PHP_EOL;
			echo "<td>".$data['date']."</td>".PHP_EOL;
			$tel="";
			if ($data['tel_gsm']!='' && $data['tel_fix']!='') $tel = $data['tel_gsm']."<br>".$data['tel_fix'];
			else if($data['tel_gsm']!='')  $tel = $data['tel_gsm'];
			else if($data['tel_fix']!='')  $tel = $data['tel_fix'];
			echo "<td>".$tel."</td>".PHP_EOL;
			$option_list="";
			$id_selected="1";
			foreach ($statut_liste as $id_statut_liste => $value_statut_liste){
				$selected="";
				$style_list="";
				if(isset($t_sc_relance[$ident]) &&  $t_sc_relance[$ident]['statut']==$id_statut_liste){
					$selected="selected='selected'";
					$style_list='color:red';
					$id_selected=$id_statut_liste;
				}
				$option_list.="<option value='$id_statut_liste' $selected style='$style_list'>$value_statut_liste</option>".PHP_EOL;
			}
			echo "<td>".PHP_EOL;
			//echo "<input type='text' style='display:none;' id='hide_statut_$ident' value=$id_selected />".PHP_EOL;
			$style_select="style='display:block'";
			//if ($show_button_select) $style_select="style='display:none'";
			echo "<SELECT id='statut_$ident' class='statut_liste' name='statut_liste' size='1' $style_select>";
			echo $option_list.PHP_EOL;
			echo "</SELECT>".PHP_EOL;
			echo "</td>".PHP_EOL;
			echo "<td>".PHP_EOL;
			echo "<select id='email_envoye_$ident' class='email_envoye_liste' name='emil_envoye_liste' size='1' $style_select>";
			$selected="";
			$style_list="";
			if(isset($t_sc_relance[$ident]) &&  $t_sc_relance[$ident]['email_envoye']=='0'){
				$selected="selected='selected'";
				$style_list='color:red';
			}
			echo "<option value='0' $selected style='$style_list'>non</option>".PHP_EOL;
			$selected="";
			$style_list="";
			if(isset($t_sc_relance[$ident]) &&  $t_sc_relance[$ident]['email_envoye']=='1'){
				$selected="selected='selected'";
				$style_list='color:red';
			}
			echo "<option value='1' $selected style='$style_list'>oui</option>".PHP_EOL;
			echo "</select>".PHP_EOL;
			echo "</td>".PHP_EOL;
			$type_input="hidden";
			if (!$show_button_select) $type_input='text';
			echo "<td id='contact_$ident'>".PHP_EOL;
			echo "<input id='input_contact_$ident' type='$type_input' class='datetime' value='".$t_sc_relance[$ident]['contact']."' />".PHP_EOL;
			echo "</td>".PHP_EOL;
			echo "<td id='relance2_$ident'>".PHP_EOL;
			echo "<input id='input_relance2_$ident' type='$type_input' class='datetime' value='".$t_sc_relance[$ident]['relance2']."' />".PHP_EOL;
			echo "</td>".PHP_EOL;
			echo "<td id='relance3_$ident'>".PHP_EOL;
			echo "<input id='input_relance3_$ident' type='$type_input' class='datetime' value='".$t_sc_relance[$ident]['relance3']."' />".PHP_EOL;
			echo "</td>".PHP_EOL;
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
				echo "<td colspan=2>".PHP_EOL;
				echo "<span style='width:180px;'>".PHP_EOL;
				echo "<textarea id='note_backup_$ident' rows='15' cols='28' style='display:none;'>".stripslashes($t_sc_relance[$ident]['notes'])."</textarea>".PHP_EOL;
				echo "Notes :<br/><textarea id='note_$ident' rows='15' cols='28'>".stripslashes($t_sc_relance[$ident]['notes'])."</textarea>".PHP_EOL;
				echo "<span id='buttons_$ident' style='display:$display_buttons'>".PHP_EOL;
				echo "<button style='float:left;margin-left:10px;' type='button'  onclick='annuler_note(\"$ident\")'>Annuler</button>".PHP_EOL;
				echo "<button style='float:right;margin-right:10px;' type='button'  onclick='update_note(\"$ident\")'>Sauver</button>".PHP_EOL;
				echo "</span></span>".PHP_EOL;
				echo "</td>".PHP_EOL;
				echo "<td colspan='11'>".PHP_EOL;
				$encodage='UTF-8';
				$count_affiche_data=0;
				foreach ($data as $field_geditech => $value_geditech){
					if ($field_geditech!='nb_sale'){
						$count_affiche_data++;
						if($value_geditech=='') $value_geditech='_';
						echo "<span style='float:left;width:175px;padding-left:5px;padding-bottom:2px;padding-top:2px;border:1px solid black;'>$field_geditech</span>".PHP_EOL;
						echo "<span style='float:left;width:175px;padding-left:5px;padding-bottom:2px;padding-top:2px;border:1px solid black;color:blue;'>$value_geditech</span>".PHP_EOL;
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

$(document).ready(function (){
	$('#loader').hide();
});
</script>

</body>
</html>
<?php
$bdd=null;
//ob_end_flush();
?>
