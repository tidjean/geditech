<?php
header( 'Content-type: text/html; charset=utf-8' );
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
	header('WWW-Authenticate: Basic realm="Restricted area"');
	header('HTTP/1.0 401 Unauthorized');
	print 'Unauthorized area';
	exit(0);
}
$affiche=true;
function remove_accents($texte) {
	$texte = str_replace(
		array(
			'à', 'â', 'ä', 'á', 'ã', 'å',
			'î', 'ï', 'ì', 'í',
			'ô', 'ö', 'ò', 'ó', 'õ', 'ø',
			'ù', 'û', 'ü', 'ú',
			'é', 'è', 'ê', 'ë',
			'ç', 'ÿ', 'ñ',
			'À', 'Â', 'Ä', 'Á', 'Ã', 'Å',
			'Î', 'Ï', 'Ì', 'Í',
			'Ô', 'Ö', 'Ò', 'Ó', 'Õ', 'Ø',
			'Ù', 'Û', 'Ü', 'Ú',
			'É', 'È', 'Ê', 'Ë',
			'Ç', 'Ÿ', 'Ñ',
		),
		array(
			'a', 'a', 'a', 'a', 'a', 'a',
			'i', 'i', 'i', 'i',
			'o', 'o', 'o', 'o', 'o', 'o',
			'u', 'u', 'u', 'u',
			'e', 'e', 'e', 'e',
			'c', 'y', 'n',
			'A', 'A', 'A', 'A', 'A', 'A',
			'I', 'I', 'I', 'I',
			'O', 'O', 'O', 'O', 'O', 'O',
			'U', 'U', 'U', 'U',
			'E', 'E', 'E', 'E',
			'C', 'Y', 'N',
		),$texte);
		return $texte;
	}
	function fields_rdc_to_geditech($fields){
		$rdc_to_geditech=array();
		$rdc_to_geditech['ident']='ident';
		$rdc_to_geditech['nom_emprunteur']='e_nom';
		$rdc_to_geditech['prenom_emprunteur']='e_prenom';
		$rdc_to_geditech['date_naissance_emprunteur']='e_dob';
		$rdc_to_geditech['profession_emprunteur']='e_profession';
		$rdc_to_geditech['anciennete_emprunteur']='e_anciennete';
		$rdc_to_geditech['type_contrat_emprunteur']='e_contrat';
		$rdc_to_geditech['Revenus_nets_imposables']='e_revenus';
		$rdc_to_geditech['nom_coemprunteur']='c_nom';
		$rdc_to_geditech['prenom_coemprunteur']='c_prenom';
		$rdc_to_geditech['date_naissance_coemprunteur']='c_dob';
		$rdc_to_geditech['profession_coemprunteur']='c_profession';
		$rdc_to_geditech['anciennete_coemprunteur']='c_anciennete';
		$rdc_to_geditech['type_contrat_coemprunteur']='c_contrat';
		$rdc_to_geditech['Revenus_nets_imposables2']='c_revenus';
		$rdc_to_geditech['adresse']='adresse';
		$rdc_to_geditech['code_postal']='cp';
		$rdc_to_geditech['ville']='ville';
		$rdc_to_geditech['portable']='tel_gsm';
		$rdc_to_geditech['telephone']='tel_fix';
		$rdc_to_geditech['email']='email';
		$rdc_to_geditech['situation_famille']='etat_civil';
		$rdc_to_geditech['nombre_enfants']='nb_enf';
		$rdc_to_geditech['age_enfants']='age_enf';
		$rdc_to_geditech['revenus_fonciers']='rev_fonciers';
		$rdc_to_geditech['caf_parent']='rev_caf';
		$rdc_to_geditech['APL']='rev_apl';
		$rdc_to_geditech['pension_alimentaire_percue']='rev_pens_alim';
		$rdc_to_geditech['autres_revenus']='rev_autre';
		$rdc_to_geditech['nature_autres_revenus']='rev_autre_nature';
		$rdc_to_geditech['Logement']='logement';
		$rdc_to_geditech['bien_immo']='valeur_immo';
		$rdc_to_geditech['loyer']='loyer';
		$rdc_to_geditech['pension_alimentaire_versee']='dep_pens_alim';
		$rdc_to_geditech['total_solde_pret_immo_rachete']='immo_crd';
		$rdc_to_geditech['montant_mensualite_pret_immo']='immo_mens';
		$rdc_to_geditech['total_solde_pret_conso_racheter']='conso_crd';
		$rdc_to_geditech['total_mensuel_pret']='conso_mens';
		$rdc_to_geditech['montant_decouvert']='dettes_banque';
		$rdc_to_geditech['montant_autres_dettes']='dettes_autres';
		$rdc_to_geditech['Nature_dettes']='dettes_nature';
		$rdc_to_geditech['montant_investissement']='tresorerie';
		$rdc_to_geditech['rachat_credit']='rac_effectue';
		$rdc_to_geditech['moyen_connu']='ficp';
		$rdc_to_geditech['autres']='ib';
		$rdc_to_geditech['commentaire']='commentaires';
		$rdc_to_geditech['ip']='ip';
		$rdc_to_geditech['num']='site_provenance';
		$rdc_to_geditech['date']='created_on';
		if (isset($rdc_to_geditech[$fields])) return $rdc_to_geditech[$fields];
		else return 'unkown';
	}
	function format_date($date){
		$tab_month=array('01'=>'Jan','02'=>'Fev','03'=>'Mar','04'=>'Avr','05'=>'Mai','06'=>'Jui','07'=>'Jul','08'=>'Aou','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec');
		if($date!='' && !is_null($date)){
			$findme=' ';
			$pos=strpos($date, $findme);
			$heure='';
			if($pos!==false){
				$tab_date=explode(' ',$date);
				$date=$tab_date[0];
				$heure=$tab_date[1];
			}
			$tab_date=array();
			$tab_date=explode('-',$date);
			$year=substr($tab_date[0],2,2);
			$month=$tab_month[$tab_date[1]];
			$date=$tab_date[2]."-".$month."-".$year;
			if ($heure!='') $date.=" ".$heure;
		}
		return $date;
	}
	$keys_data_filtre = array('daily_quota_min','daily_quota_max','weekly_quota','monthly_quota','ratio_auto2manual','hourly_quota','order','prix','prix_manual', 'limit',
	'reduction','start_date','end_date','validity_daily','start_time','end_time','monday_leads_weekend','daily_quota_weekend','skip_first_weekend','interval_sale','limit_sales_cron');
	/**/
	//ob_start();
	?>
	<!DOCTYPE html>
	<html>
	<head>
		<title>analyse lead</title>

		<script>
		window.onbeforeunload = function(){
			window.scrollTo(0,0);
		}
		function show_hide(type,id) {
			var id_table=type+"_t_"+id;
			var table = document.getElementById(id_table);
			var id_button=type+'_b_'+id;
			var elem = document.getElementById(id_button);
			//#E0F8F7
			if (table.style.display !== 'none'){
				table.style.display = 'none';
				if (type=='filtre'){
					elem.value = "Afficher "+type;
					elem.style.backgroundColor = "#000000";
				}
				if (type=='data'){
					elem.style.backgroundColor = "#000000";
					elem.style.color = "#FFFFFF";
					elem.style.border="none";
				}
			}
			else{
				table.style.display = '';
				if (type=='filtre'){
					elem.value = "Cacher "+type;
					elem.style.backgroundColor = "#7790a1";
				}
				if (type=='data'){
					elem.style.backgroundColor = "#FFFFFF";
					elem.style.color = "#000000";
					elem.style.border="none";
				}
			}
		}
		</script>
		<STYLE type="text/css">
		html, body {
			background-color:#E6E6E6;
			margin: 0;
			padding: 0;
			width: 100%;
			height: 100%;
			display: table;
			font-family: Arial, Verdana, sans-serif;
			font-size:12px;
		}
		#content {
			display: table-cell;
			text-align: center;
			width:1200px;
			vertical-align: top;
			padding-bottom:30px;
		}
		.master_table{
			border-collapse: collapse;
			width:1200px;
			background:#E0F8F7;
			text-align:left;
			border:5px solid #8181F7;
		}
		.master_table tr{
			border-left: 1px solid #8181F7;
			border-bottom: 3px solid #8181F7;
		}
		.master_table tr.data_lead{
			border-bottom:10px solid #8181F7;
		}
		.master_table tr.data_lead_rdc.false{
			background:black!important;
			color:white!important;
		}
		.master_table tr.data_lead_rdc.false td.ident_value{
			background:black!important;
			color:white!important;
		}
		.master_table tr.data_lead_rdc.false td.email_value{
			background:black!important;
			color:white!important;
		}
		.master_table tr.data_lead_rdc.false td.nom_value{
			background:black!important;
			color:white!important;
		}
		.master_table tr.data_lead_rdc.false td.exclusif{
			background:black!important;
			color:white!important;
		}
		.master_table tr.data_lead_rdc.false td.exclusif_value{
			background:black!important;
			color:white!important;
		}
		.master_table td{
			padding-left:5px;
		}
		.master_table tr.lead_vendu{
			background:#9FF781!important;
			color:#0B2161!important;
			font-weight:bold!important;
		}
		.master_table tr.lead_vendu.other_lead_sale{
			background:#0B2161!important;
			color:#9FF781!important;
			font-weight:bold;
			font-style:italic;
		}
		.master_table tr.lead_vendu_before{
			background:#F4FA58;
			color:#0B2161;
			font-weight:bold;
		}
		.master_table tr.lead_vendu_before.other_lead_sale{
			<!--color:#F4FA58;
			background:#0B2161;-->
			background:#0B2161!important;
			color:#9FF781!important;
			font-weight:bold;
			font-style:italic;
		}
		.master_table tr.lead_vendu_after{
			background:#0431B4;
			color:#9FF781!important;
			font-weight:bold;
		}
		.master_table tr.lead_vendu_after.other_lead_sale{
			color:9FF781!important;
			background:#0431B4;
			font-weight:bold;
			font-style:italic;
		}
		.master_table tr.lead_non_vendu{
			background:#F6CECE;
			color:#610B0B;
		}
		.master_table tr.other_lead_sale.lead_non_vendu{
			color:#F6CECE;
			background:#610B0B;
			font-style:italic;
		}
		.master_table .date{
			width:134px;/*border tr 1px*/
			text-align:left;
			padding-left:5px;
			border-right: 1px solid #8181F7;
		}
		.master_table .id{
			width:20px;/*border tr 1px*/
			text-align:left;
			padding-left:5px;
		}
		.master_table .id_value{
			width:110px;
			text-align:left;
			padding-left:5px;
			/*padding-right:53px;*/
			color:blue;
			/*border-right: 1px solid #8181F7;*/
		}
		.master_table .ident{
			width:40px;
			text-align:left;
			padding-left:5px;
		}
		.master_table .ident_value{
			width:44px;
			text-align:left;
			padding-left:5px;
			color:blue;
			border-right: 1px solid #8181F7;
		}
		.master_table .email{
			width:50px;
			text-align:left;
			padding-left:5px;
		}
		.master_table .email_value{
			width:344px;
			text-align:left;
			padding-left:5px;
			color:blue;
			border-right: 1px solid #8181F7;
		}
		.master_table .nom{
			width:45px;
			text-align:left;
			padding-left:5px;
		}
		.master_table .nom_value{
			text-align:left;
			padding-left:5px;
			color:blue;
			border-right: 1px solid #8181F7;
		}
		.master_table .exclusif{
			width:65px;
			text-align:left;
			padding-left:5px;
		}
		.master_table .exclusif_value{
			/*width:44px;*/
			text-align:right;
			padding-right:5px;
			color:blue;
			border-right: 1px solid #8181F7;
		}
		.master_table .status{
			padding-left:10px;
		}
		.data_table{
			border-collapse: collapse;
			width:1200px;
			background:white;
			border:5px solid #8181F7;
		}
		.data_table td{
			width:150px;
			text-align:left;
			padding-left:5px;
			border:1px solid #8181F7;
			font-size:9px!important;
		}
		.second_table{
			border-collapse: collapse;
			border:5px solid #8181F7;
			width:1200px;
			background:#E6E6E6;
		}
		.second_table th{
			text-align:center!important;
		}
		.second_table tr{
			border-bottom :1px solid #8181F7;
		}
		.second_table .not_exported{
			background : orange!important;
		}
		.second_table .previous_exported{
			background : gray!important;
		}
		.second_table .courtier_nom{
			width:124px;/*border tr 1px*/
			text-align:left;
			padding-left:5px;
			border-right: 1px solid #8181F7;
		}
		.second_table .id_courtier{
			width:18px;/*border tr 1px*/
			text-align:left;
			padding-left:5px;
		}
		.second_table .value_id_courtier{
			width:20px;/*border tr 1px*/
			text-align:right;
			padding-right:5px;
			border-right: 1px solid #8181F7;
		}
		.second_table .uuid{
			width:60px;/*border tr 1px*/
			text-align:right;
			padding-right:5px;
			border-right: 5px solid #8181F7;
		}
		.second_table .id_leads{
			width:40px;/*border tr 1px*/
			text-align:right;
			padding-right:5px;
			border-right: 1px solid #8181F7;
		}
		.second_table .ident_leads{
			width:45px;/*border tr 1px*/
			text-align:right;
			padding-right:5px;
			border-right: 1px solid #8181F7;
		}
		.second_table .stats_sales{
			width:110px;/*border tr 1px*/
			text-align:right;
			padding-right:5px;
			border-right: 1px solid #8181F7;
		}
		.second_table .envoye{
			width:110px;/*border tr 1px*/
			text-align:right;
			padding-right:5px;
			border-right: 5px solid #8181F7;
		}
		.second_table .id_filtre{
			width:45px;
			text-align:left;
			padding-left:5px;
			/*border-right: 1px solid #8181F7;*/
		}
		.second_table .value_id_filtre{
			width:17px;
			text-align:right;
			padding-right:5px;
			border-right: 1px solid #8181F7;
		}
		.second_table .courtier_value{
			width:25px;/*border tr 1px*/
			padding-left:10px;
			border-right: 1px solid #8181F7;
		}
		.second_table .interval_older{
			width:25px;
			text-align:right;
			padding-right:3px;
			border-right: 1px solid #8181F7;
		}
		.second_table .courtier_affiche{
			width:80px;
			border-right : 5px solid #8181F7;
			text-align:center;
		}
		.second_table .abs_leads_courtiers{
			width:100px;
			border-right : 5px solid #8181F7;
			text-align:center;
		}
		.second_table .vente_manuelle{
			width:100px;
			border-right : 5px solid #8181F7;
			text-align:center;
		}
		.table_vente_manuelle{
			border-collapse: collapse;
			width:1200px;
			background:#E0F8F7;
			text-align:left;
			border: 5px solid #8181F7;
		}
		.table_filtre{
			border-collapse: collapse;
			width:1191px;
			background:#E0F8F7;
			border:5px solid #8181F7;
			padding-bottom : 10px;
			font-size:10px!important;
		}
		.table_filtre tr{
			vertical-align:top;
			/*padding-left:5px;*/
			/*font-size:small;*/
		}
		.affiche_filtre{
			width:500px;
			text-align:left;
			border-collapse: collapse;
		}
		.filtre_regle{
			width:685px;
			border-collapse: collapse;
			border:1px solid #8181F7;
			border-spacing:0px 0px;
		}
		.filtre_regle tr{
			border-left:1px solid #8181F7;
		}
		.filtre_regle tr .clause{
			text-align:left;
			padding-left:5px;
			border-top:1px solid #8181F7;
		}
		.filtre_regle .value_clause{
			width:44px;
			text-align: center;
			vertical-align: middle;
			padding-left:5px;
			border:1px solid #8181F7;
		}
		.filtre_regle tr .value_fields{
			text-align:left;
			padding-left:5px;
			border-bottom:1px solid #8181F7;
		}
		.filtre_regle .value_fields.true{
			color:green!important;
		}
		.filtre_regle .value_fields.false{
			color:orange!important;
		}
		.filtre_regle .value_fields.false{
			color:#FF8000;
		}
		.filtre_regle .value_fields.true{
			color:green;
		}
		.false{
			color:#B40404!important;
		}
		.true{
			color:#0404B4!important;
		}
		.btn_data {
			color: magenta;
			padding:0px;
			font-size: 12px;
			background:#E0F8F7;
			text-decoration: none;
			border:none;
		}
		.btn_data:hover {
			background: magenta;
			color: #E0F8F7;
			border:none;
		}
		.btn_data_filtre{
			color: blue;
			padding: 1px 2px 1px 2px;
			font-size: 12px;
			font-family: Arial;
			text-decoration: none;
			border:none;
			background:transparent;
		}
		.btn_data_filtre:hover {
			background: grey;
			border:none;
		}
		.btn {
			-webkit-border-radius: 28;
			-moz-border-radius: 28;
			border-radius: 28px;
			font-family: Arial;
			color: #ffffff;
			font-size: 10px;
			background: #3B0B39;
			padding: 1px 2px 1px 2px;
			text-decoration: none;
		}

		.btn:hover {
			background: #3cb0fd;
			background-image: -webkit-linear-gradient(top, #3cb0fd, #3498db);
			background-image: -moz-linear-gradient(top, #3cb0fd, #3498db);
			background-image: -ms-linear-gradient(top, #3cb0fd, #3498db);
			background-image: -o-linear-gradient(top, #3cb0fd, #3498db);
			background-image: linear-gradient(to bottom, #3cb0fd, #3498db);
			text-decoration: none;
		}
		h3{
			text-align:left;
			padding-left:400px;
			color:#04B404;
		}
		.space-bottom{
			padding-bottom:10px;
			width:1200px;
			margin : 0 auto;
		}
		a:link {
			color: blue;
			text-decoration: none;
		}
		a:visited {
			color: blue;
			text-decoration: none;
		}
		a:hover{
			color: magenta;
			text-decoration: none;
		}
		a:active{
			color: magenta;
			text-decoration: none;
		}
		a.selected{
			color: black;
			text-decoration: none;
		}
		</style>
	</head>
	<body>
		<div id="content">
			<h2>Analyse Envois Leads</h2>
			<!--<a href="http://www.geditech.com/phpsecinfo/test_lead_filtre.php" target="_blank">A lancer avant utilisation</a>-->
			<?php
			/*
			if (empty($_SERVER['QUERY_STRING'])){
			include('./test_lead_filtre.php');
		}
		else {
		//class cepher is used in test_lead_filtre.php
		class Cipher {
		private $securekey, $iv;
		function __construct($textkey) {
		$this->securekey = hash('sha256',$textkey,TRUE);
		$this->iv = mcrypt_create_iv(32);
	}
	function encrypt($input) {
	return base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $this->securekey, $input, MCRYPT_MODE_ECB, $this->iv));
}
function decrypt($input) {
return trim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, $this->securekey, base64_decode($input), MCRYPT_MODE_ECB, $this->iv));
}
}
}
*/
if(!isset($_GET['date'])) $_GET['date']=date('Y-m-d');
$link=(!empty($_SERVER['HTTPS'])) ? "https://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'] : "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
$link=str_replace('?'.$_SERVER['QUERY_STRING'],'',$link);
$tab_lien=array();
for($i=5;$i>=0;$i--){
	if ($i==0){
		$mylink=$link;
		$jour="Aujourd'hui";
		$date=date('Y-m-d');
	}
	else{
		$date=date('Y-m-d',strtotime("-".$i." days"));
		$mylink=$link."?date=".$date;
		$jour="$i jours";
		if ($i==1) $jour="$i jour";
	}
	$selected='';
	if ($_GET['date']==$date) $selected='selected';
	$tab_lien[]=array('value'=>$jour,'link'=>$mylink,'selected'=>$selected);
}
$links="";
for ($i=0;$i<count($tab_lien);$i++){
	$link=$tab_lien[$i]['link'];
	$value=$tab_lien[$i]['value'];
	$class=$tab_lien[$i]['selected'];
	$links.="&nbsp;<a href='".$link."' class='".$class."'>".$value."</a>&nbsp;|";
}
$links=substr($links,0,-1);
echo $links."<br><br>";
if(isset($_GET['date'])){
	$date=$_GET['date'];
}
else{
	$date=date('Y-m-d');
}
//echo $date."<br>";
$time=strtotime($dates[0]." -1 year");
$date_min=date("Y-m-d", $time)." 00:00:00";
$array_date=explode('-',$date);
$year=$array_date[0];
$month=$array_date[1];
$day=$array_date[2];
//print_r($array_date);
//echo $year." ".$month." ".$day."<br>";
include('./test_lead_filtre2.php');
//print_r($array_affiche_lead);
/*
if (isset($_GET['date'])){
$date_file=str_replace('-','_',$_GET['date']);
$file="data_filtre/$date_file.txt";
}
else{
$dir = "data_filtre";
$dh  = opendir($dir);
$files=array();
while (false !== ($filename = readdir($dh))) {
if ($filename!='.' && $filename!='..')
$files[]= $dir.'/'.$filename;
}
//print_r($files);
rsort($files);
$file=$files[0];
}

$array_affiche_lead=array();
$array_affiche_courtier=array();
$array_affiche_filtre=array();
$lines=array();
if (file_exists($file)){
$handle = fopen($file, "r");
if ($handle) {
while (($line = fgets($handle)) !== false) {
$lines[]=$line;
}
fclose($handle);
}
}
else die("il n'y a pas de fichier pour la date demandée");
$cipher = new Cipher('babar et celeste vont au ski a cauteret');
$decryptedtext = $cipher->decrypt($lines[0]);
$array_affiche_lead=unserialize(base64_decode($decryptedtext));
$decryptedtext = $cipher->decrypt($lines[1]);
$array_affiche_courtier=unserialize(base64_decode($decryptedtext));
$decryptedtext = $cipher->decrypt($lines[2]);
$array_affiche_filtre=unserialize(base64_decode($decryptedtext));
$decryptedtext = $cipher->decrypt($lines[3]);
$array_affiche_vente=unserialize(base64_decode($decryptedtext));
$decryptedtext = $cipher->decrypt($lines[4]);
$array_affiche_lead_sc_stats_sales=unserialize(base64_decode($decryptedtext));
//print_r($array_affiche_lead_sc_stats_sales);
//print_r($array_affiche_lead);
//echo "<hr>";
//print_r($array_affiche_courtier);
//echo "<hr>";
//print_r($array_affiche_filtre);
//print_r($array_affiche_vente);
*/
function lead_vendu($array){
	if (strtolower($array['courtier'])=='babbad' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='bcfinance' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='bdc_conso' && substr(strtolower($array['info']),0,18)=='new file insertion') return 'lead_vendu';
	if (strtolower($array['courtier'])=='boursedescredits' && substr(strtolower($array['info']),0,18)=='new file insertion') return 'lead_vendu';
	if (strtolower($array['courtier'])=='central_finance' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='credit_immo' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='devisprox' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='hsc_bcfinance' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='neodevis_conso' && strtolower($array['info'])=='le lead a ete transfere avec succes') return 'lead_vendu';
	if (strtolower($array['courtier'])=='neodevis_immo' && strtolower($array['info'])=='le lead a ete transfere avec succes') return 'lead_vendu';
	if (strtolower($array['courtier'])=='panoranet' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='placedesleads' && strtolower($array['info'])=='1') return 'lead_vendu';
	if (strtolower($array['courtier'])=='placedesleads_scv2' && strtolower($array['info'])=='1') return 'lead_vendu';
	if (strtolower($array['courtier'])=='platinium' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='prefeo' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='rouaix' && strtolower($array['info'])=='succes : ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='solutioncredit' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='impact1' && strtolower($array['info'])=='ok') return 'lead_vendu';
	if (strtolower($array['courtier'])=='impact2' && strtolower($array['info'])=='ok') return 'lead_vendu';
	return 'lead_non_vendu';
}
if (count($array_affiche_lead)==0) echo "<h2>Pas de leads</h2>";
$list_email=array();
//foreach ($array_affiche_lead as $key => $array){
foreach ($dossier as $ident => $data_dossier){
	$vente_manuelle=$data_dossier;
	$id_lead=$id_from_ident[$ident];
	$key=$id_lead;
	$array=$array_affiche_lead[$id_lead];
	//print_r($array);
	$class_traitement='false';
	$class_traitement_tr='false';
	if(!in_array($data_dossier['email'],$list_email)){
		if (!isset($leads_processed[$ident])) $traitement_value='NON TRAITE';
		else if($leads_processed[$ident]['result']!='accepted') $traitement_value=strtoupper($leads_processed[$ident]['comments'].' '.$leads_processed[$ident]['result']);
		else{
			$traitement_value='accepted';
			$class_traitement='true';
			$class_traitement_tr='';
		}
		$ident_button_data="data_b_".$ident;
		$ident_table_data="data_t_".$ident;
		echo "<div class='space-bottom'>";
		echo "<table class='master_table'>";
		echo "<tr class='data_lead_rdc $class_traitement_tr'>
		<td class='date'>".substr(chunk_split($data_dossier['date'], 2, '-'), 0, -1)."</td>
		<td class='id'>Etat</td>
		<td class='id_value $class_traitement'>".$traitement_value."</td>
		<td class='ident'>ident</td><td class='ident_value'><input id='$ident_button_data' type='button' class='btn_data' value='$ident' onclick='show_hide(\"data\",\"$ident\")' /></td>
		<td class='email'>email</td><td class='email_value'>".$data_dossier['email']."</td>
		<td class='nom'>nom</td><td class='nom_value'>".$data_dossier['nom_emprunteur']."</td>
		<td class='exclusif'>Provenance <td class='exclusif_value'>".$data_dossier['num']."</td>
		</tr>";

		if($traitement_value=='accepted'){
			echo "<tr class='data_lead'>
			<td class='date'>".format_date($array['created_on'])."</td>
			<td class='id'>id</td><td class='id_value'>".$id_lead."</td>
			<td class='ident'>ident</td><td class='ident_value'>".$array['ident']."</td>
			<td class='email'>email</td><td class='email_value'>".$array['email']."</td>
			<td class='nom'>nom</td><td class='nom_value'>".$array['e_nom']."</td>
			<td class='exclusif'>exclusif</td><td class='exclusif_value'>".$array['exclusif']."</td>
			</tr>";
			echo "<tr class='data_lead'>
			<th colspan=2 style='padding-left:10px;'>Courtier</th>
			<th colspan=2 style='padding-left:10px;'>Date vente</th>
			<th style='padding-left:10px;'>Ident</th>
			<th colspan=2>Info Vente</th>
			<th colspan=2>Email</th>
			<th colspan=2>Type Vente</th>
			</tr>";
			if (isset($array_affiche_vente[$array['email']])){
				foreach ($array_affiche_vente[$array['email']] as $ident_lead => $array_affiche_vente_email_id_lead){
					foreach($array_affiche_vente_email_id_lead as $id_entry => $value_ventes){
						foreach($value_ventes as $code_courtier => $value_vente){
							//echo "<hr>";
							$my_value_courtier_key=$value_vente['code_courtier'];
							if($my_value_courtier_key=='placedesleads_scv2') $my_value_courtier_key='placedesleads';
							$leads_courtiers_data[$ident_lead][$my_value_courtier_key]=$value_vente['code_courtier'];
							$info=strip_tags(preg_replace("/<br\W*?\/>/", "   ",$value_vente['info']));
							$info=strtolower($info);
							//if (strlen($info)>100) $info=substr($info,0,100);
							$exported_sc_stats_sales='RDC';
							foreach ($array as $key2 => $value){
								if ($key2=='courtier_name'){
									for ($i=0;$i<count($array['courtier_name']);$i++){
										//if($array['courtier_name'][$i]=='platinium'){
										$courtier_filtre_name=$array['courtier_name'][$i];
										$explode_courtier_filtre_name=explode('filtre_',$courtier_filtre_name);
										$courtier_name=substr($explode_courtier_filtre_name[0],0,-1);
										$id_filtre=$explode_courtier_filtre_name[1];
										$my_id_lead=$array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead'];
										$courtier_name=substr($explode_courtier_filtre_name[0],0,-1);
										$courtier_compare=$value_vente['code_courtier'];
										if($courtier_compare=='placedesleads_scv2') $courtier_compare='placedesleads';
										if($courtier_name==$courtier_compare){
											//print_r($full_array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]);
											//echo "<br>";
											if(isset($full_array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']])
											&& in_array($id_from_ident[$value_vente['id_devis']],$full_array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]))
											$exported_sc_stats_sales='Geditech';
										}
									}
								}
							}
							$lead_vendu=lead_vendu(array('courtier'=>$value_vente['code_courtier'],'info'=>$info));
							if(is_null($info) || $info=='') $info=$value_vente['status'];
							if($lead_vendu=='lead_vendu' && substr($value_vente['transmis_le'],0,10)<$_GET['date']) $lead_vendu.='_before';
							if($lead_vendu=='lead_vendu' && substr($value_vente['transmis_le'],0,10)>$_GET['date']) $lead_vendu.='_after';
							if($array['ident']!=$value_vente['id_devis']) $lead_vendu.=' other_lead_sale';
							if($value_vente['id_devis']<=$array['ident']){
								echo "
								<tr class='$lead_vendu'>
								<!--<td colspan=1>".$value_vente['id']."</td>-->
								<td colspan=2>".$value_vente['code_courtier']."</td>
								<td colspan=2>".format_date($value_vente['transmis_le'])."</td>
								<!--<td class='status'>".$value_vente['status']."</td>-->
								<td>".$value_vente['id_devis']."</td>
								<td colspan=2 style='padding-left:5px'>".$info."</td>
								<td colspan=2 style='padding-left:5px'>".$value_vente['email']."</td>
								<td colspan=2>".$exported_sc_stats_sales."</td>
								</tr>";
							}
						}
					}
				}
			}
			echo "</table>";
		}
		echo "<table id='$ident_table_data' class='data_table' style='display:none'><tr>";
		$count_affiche_data=0;
		$encodage='utf8';
		foreach ($data_dossier as $field_rdc => $value_field_rdc){
			if (substr($field_rdc,0,5)!='href_'){//on affiche pas les resultats des test de vente manuelle
				$count_affiche_data++;
				$field_rdc=utf8_encode($field_rdc);
				if (is_null($value_field_rdc) || $value_field_rdc=='') $value_field_rdc='empty';
				if (mb_detect_encoding($value_field_rdc, 'UTF-8', true) === false) {
					$encodage="iso";
					$value_field_rdc = utf8_encode($value_field_rdc);
				}
				if($field_rdc=='num' && $encodage=='iso') $value_field_rdc.=" <span style='color:red'>encodage : ".strtoupper($encodage)."</span>";
				//echo mb_detect_encoding($value_field_rdc, 'UTF-8, ISO-8859-1');
				$field_geditech=fields_rdc_to_geditech($field_rdc);
				$value_field_geditech=$array[$field_geditech];
				if (is_null($value_field_geditech) || $value_field_geditech=='') $value_field_geditech='empty';
				$nb_px='5px';
				if ($count_affiche_data%4==0)$nb_px='0px'; ;
				echo "<td>$field_rdc<br><span style='color:blue;font-size:10px!important;'>$value_field_rdc</span></td><td style='border-right:$nb_px solid #8181F7'>".$field_geditech."<br><span style='color:green;font-size:10px!important;'>".$value_field_geditech."</span></td>";
				if ($count_affiche_data%4==0) echo "</tr><tr>";
			}
		}
		echo "</tr></table>";
		if($traitement_value=='accepted'){
			//print_r($leads_courtiers_data);
			echo "<table class='second_table'>
			<tr style='border-bottom:2px solid #8181F7'>
			<th colspan=3 style='border-right:5px solid #8181F7'>COURTIER</th>
			<th colspan=4 style='border-right:5px solid #8181F7'>LEAD</th>
			<th colspan=4 style='border-right:5px solid #8181F7'>FILTRE</th>
			<th style='border-right:5px solid #8181F7'>Leads Courtiers</th>
			<th style='border-right:5px solid #8181F7'></th>
			<th></th>
			</tr>
			<tr style='border-bottom:5px solid #8181F7'>
			<th class='courtier_nom'>nom</th><th class='value_id_courtier'>id</th><th class='uuid'>uuid</th>
			<th class='id_leads'>id</th><th class='ident_leads'>ident</th><th class='stats_sales'>exporte le</th><th class='envoye'>envoye le</th>
			<th class='value_id_filtre'>id</th><th class='courtier_value'>val</th><th class='interval_older'>delai</th><th class='courtier_affiche'>affiche filtre</th>
			<th class='abs_leads_courtiers'></th>
			<th class='vente_manuelle'></th>
			<th></th>
			</tr>";
			if(isset($array_affiche_lead[$id_lead])){
				foreach ($array as $key2 => $value){
					$table_id_show=array();

					if ($key2=='courtier_name'){
						for ($i=0;$i<count($array['courtier_name']);$i++){
							$courtier_filtre_name=$array['courtier_name'][$i];
							$explode_courtier_filtre_name=explode('filtre_',$courtier_filtre_name);
							$show_id=$key.$courtier_filtre_name;
							$id_table="filtre_t_".$key.$courtier_filtre_name;
							$id_button="filtre_b_".$key.$courtier_filtre_name;
							$true_false="true";
							$courtier_name=substr($explode_courtier_filtre_name[0],0,-1);
							$id_filtre=$explode_courtier_filtre_name[1];
							$courtier_affiche_name=$filtre[$id_filtre]['affiche_nom_courtier'];
							$id_button_parametre_filtre="parametre_filtre_b_".$key.$courtier_filtre_name;
							$id_table_parametre_filtre="parametre_filtre_t_".$key.$courtier_filtre_name;
							if ($filtre[$id_filtre]['courtier_actif']=='oui'){
								if($array_affiche_courtier[$key][$courtier_filtre_name]['value']=='non') $true_false="false";
								if($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']=='' && $true_false=="true") $true_false='true not_exported';
								if($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']!='' && $array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']<$key) $true_false.=' previous_exported';
								echo "<tr class='$true_false'>
								<td class='courtier_nom'><input id='$id_button_parametre_filtre' type='button' class='btn_data_filtre' value='$courtier_affiche_name' onclick='show_hide(\"parametre_filtre\",\"$show_id\")' /></td>";
								echo "<td class='value_id_courtier'>".$filtre[$id_filtre]['id']."</td>
								<td class='uuid'>".chunk_split($filtre[$id_filtre]['uuid'],4,' ')."</td>
								<td class='id_leads'>";
								if ($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']<=$key) echo $array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead'];
								echo "</td>
								<td class='ident_leads'>";
								if ($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']<=$key) {
									$my_ident_lead=$ident_from_id[$array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']];
									echo $my_ident_lead;
								}
								echo "</td>
								<td class='stats_sales'>";
								if ($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']<=$key) echo format_date($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['ajout']);
								echo "</td>
								<td class='envoye'>";
								if ($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']<=$key) echo format_date($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['envoye']);
								echo "</td>
								<td class='value_id_filtre'>".$id_filtre."</td>
								<td class='courtier_value'>".$array_affiche_courtier[$key][$courtier_filtre_name]['value']."</td>
								<td class='interval_older'>".$filtre[$id_filtre]['interval_older']."</td>
								<td class='courtier_affiche'><input id='$id_button' type='button' class='btn' value='Afficher filtre' onclick='show_hide(\"filtre\",\"$show_id\")' /></td>
								<td class='abs_leads_courtiers'>";

								if($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']!=''
								&& $array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['id_lead']<=$key
								&& !isset($leads_courtiers_data[$my_ident_lead][$courtier_name])
								&& !is_null($array_affiche_lead_sc_stats_sales[$id_filtre][$array['email']]['envoye'])
								)
								echo "<font color='#610B0B'>ABSENT</font>";
								echo "</td><td class='vente_manuelle'>";
								//if ($data_dossier['href_'.$courtier_affiche_name]==1) echo "$courtier_affiche_name $ident";
								echo "</td>
								<td></td></tr>";
								echo "<tr id='".$id_table_parametre_filtre."' style='display:none;'>
								<td colspan=14>
								<table style='width:1200px;border-collapse:collapse;font-size:11px;'>";
								echo "<tr>";
								$nb_key_afiche=0;
								foreach ($filtre[$id_filtre] as $key_data_filtre => $value_data_filtre){
									if(in_array($key_data_filtre,$keys_data_filtre)){
										$nb_key_afiche++;
										if(is_null($value_data_filtre)) $value_data_filtre='empty';
										echo "<td style='border:1px solid black;width:124px;text-align:left;padding-left:5px;color:blue'>".$key_data_filtre."</td>
										<td style='border:1px solid black;width:74px;text-align:right;padding-right:5px;'>".$value_data_filtre."</td>";
										if($nb_key_afiche%6==0) echo "</tr><tr>";
									}
								}
								echo "</tr></table></td></tr>";
								$table_id_show[]="<table class='table_filtre' id='$id_table' style='display:none;'>
								<tr><td colspan=2><h3>Courtier : ".substr($explode_courtier_filtre_name[0],0,-1)." Filtre : ".$explode_courtier_filtre_name[1]."</h3></td></tr>
								<tr>
								<td>
								<table class='affiche_filtre'>
								<tr>
								<td>".$array_affiche_courtier[$key][$courtier_filtre_name]['filtre']."</td>
								</tr>
								</table>
								</td>
								<td>
								<table class='filtre_regle'>";
								for ($j=0;$j<count($array_affiche_filtre[$key][$courtier_filtre_name]);$j++){
									$true_false="true";
									if ($array_affiche_filtre[$key][$courtier_filtre_name][$j]['value_clause']=='non') $true_false="false";
									$table_id_show[].="<tr><td class='clause $true_false'>".str_replace('`','',$array_affiche_filtre[$key][$courtier_filtre_name][$j]['clause'])."</td>";
									$table_id_show[].="<td rowspan=2 class='value_clause $true_false'>".$array_affiche_filtre[$key][$courtier_filtre_name][$j]['value_clause']."</td></tr>";
									$table_id_show[].="<tr><td class='value_fields $true_false'>".$array_affiche_filtre[$key][$courtier_filtre_name][$j]['value_fields']."</td></tr>";
								}
								$table_id_show[].="</table>
								</td>
								</tr>
								</table>";
							}
						}
					}
					//echo "<hr>";
				}
			}
			echo "</table>";
			for ($n=0;$n<count($table_id_show);$n++){
				echo $table_id_show[$n];
			}
		}
		else echo "</table>";
		$nb_td=1;
		/*
		echo "<table class='table_vente_manuelle'><tr>";
		foreach ($vente_manuelle as $key_href => $value_link){
		if (substr($key_href,0,5)=='href_' && $value_link==1){
		echo "<td style='width:194px;border-right:1px solid black;border-bottom:1px solid black;padding-left:5px;'>vends à ".substr($key_href,5)."</td>";
		if ($nb_td%6==0) echo "</tr><tr>";
		$nb_td++;
	}
}
while ($nb_td%6!=0){
echo "<td></td>";
$nb_td++;
}
echo "<td></td></tr></table>";
*/
echo "</div>";
}
//if (!isset($_GET['all']) || $_GET['all']!='all')
//$list_email[]=$data_dossier['email'];
}
//echo "<br><br>".$links;
?>
</div>
</body>
</html>
<?php
//ob_end_flush();
exit(0);
?>
