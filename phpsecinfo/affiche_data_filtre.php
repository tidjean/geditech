<?php
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
	header('WWW-Authenticate: Basic realm="Restricted area"');
	header('HTTP/1.0 401 Unauthorized');
	print 'Unauthorized area';
	exit(0);
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>analyse filtre</title>
	<script>

	function scroll_top(id) {
		var div = document.getElementById(id);
		var rect = div.getBoundingClientRect();
		var top=rect.top;
		//top=top-50;
		//if (top<0) top=0;
		window.scrollTo(0, top);
	}
	function show_hide_filtre(id) {
		var id_table='t'+id;
		var table = document.getElementById(id_table);
		if (table.style.display !== 'none') table.style.display = 'none';
		else table.style.display = 'block';
		var id_button='b'+id;
		var elem = document.getElementById(id_button);
		if (elem.value=="Afficher Filtre"){
			elem.value = "Cacher Filtre";
			elem.style.backgroundColor = "#000000";
		}
		else {
			elem.value = "Afficher Filtre";
			elem.style.backgroundColor = "#7790a1";
		}
		//scroll_top(id_table);
	}
	</script>
	<STYLE type="text/css">
	.master_table{
		border-collapse: collapse;
		width:1200px;
		background:#CEF6F5;
	}
	.master_table tr{
		border: 1px solid black;
	}
	.master_table .date{
		width:109px;/*border tr 1px*/
		text-align:left;
		padding-left:5px;
		border-right: 1px solid black;
	}
	.master_table .id{
		width:23px;/*border tr 1px*/
		text-align:left;
		padding-left:5px;
	}
	.master_table .id_value{
		width:48px;
		text-align:right;
		padding-right:5px;
		color:blue;
		border-right: 1px solid black;
	}
	.master_table .ident{
		width:45px;
		text-align:left;
		padding-left:5px;
	}
	.master_table .ident_value{
		width:94px;
		text-align:right;
		padding-right:5px;
		color:blue;
		border-right: 1px solid black;
	}
	.master_table .email{
		width:45px;
		text-align:left;
		padding-left:5px;
	}
	.master_table .email_value{
		width:344px;
		text-align:left;
		padding-left:5px;
		color:blue;
		border-right: 1px solid black;
	}
	.master_table .nom{
		width:45px;
		text-align:left;
		padding-left:5px;
	}
	.master_table .nom_value{
		width:244px;
		text-align:left;
		padding-left:5px;
		color:blue;
		border-right: 1px solid black;
	}
	.master_table .exclusif{
		width:45px;
		text-align:left;
		padding-left:5px;
	}
	.master_table .exclusif_value{
		/*width:44px;*/
		text-align:left;
		padding-left:5px;
		color:blue;
		border-right: 1px solid black;
	}
	.second_table{
		border-collapse: collapse;
		border-bottom: 1px solid black;
		width:1200px;
		margin-bottom:10px;
		background:#CEF6F5;
	}
	.second_table tr{
		border-left: 1px solid black;
		border-right: 1px solid black;
	}
	.second_table .courtier_nom{
		width:193px;/border tr 1px*/
		text-align:left;
		padding-left:5px;
		border-right: 1px solid black;
	}
	.second_table .courtier_filtre{
		width:145px;
		text-align:left;
		padding-left:5px;
		border-right: 1px solid black;
	}
	.second_table .courtier_value{
		width:45px;/border tr 1px*/
		text-align:left;
		padding-left:5px;
		border-right: 1px solid black;
	}
	.second_table .courtier_affiche{
		width:200px;
		text-align:center;
	}
	.filtre_regle{
		border-collapse: collapse;
	}
	.filtre_regle tr{
		border-left :1px solid black;
	}
	.filtre_regle .clause{
		width:643px;
		text-align:left;
		padding-left:5px;
		border-top: 1px solid black;
		border-right: 1px solid black;

	}
	.false{
		color:#B40404;
	}
	.true{
		color:#0404B4;
	}
	.filtre_regle .value_clause{
		width:44px;
		text-align:left;
		padding-left:5px;
		border-top: 1px solid black;
	}
	.filtre_regle .value_fields{
		text-align:left;
		padding-left:5px;
		border-right: 1px solid black;
	}
	.filtre_regle .value_fields.true{
		color:green!important;
	}
	.filtre_regle .value_fields.false{
		color:orange!important;
	}
	.table_filtre{
		width:1200px;
		border-collapse: collapse;
		border: 1px solid black;
		margin-top:5px;
		margin-bottom:5px;
		background:#E0F8EC;

	}
	.affiche_filtre{
		width:500px;
	}
	.btn {
		-webkit-border-radius: 28;
		-moz-border-radius: 28;
		border-radius: 28px;
		font-family: Arial;
		color: #ffffff;
		font-size: 12px;
		background: #7790a1;
		padding: 1px 5px 1px 5px;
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
		color:#04B404;
	}
	body{
		background-color:#F2F2F2;
	}
	</style>
</head>
<body>
	<h2>Analyse Filtres</h2>
	<a href="http://www.geditech.com/phpsecinfo/test_lead_filtre.php" target="_blank">A lancer avant utilisation</a>
	<?php
	$link=(!empty($_SERVER['HTTPS'])) ? "https://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'] : "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
	$link=str_replace('?'.$_SERVER['QUERY_STRING'],'',$link);
	$link.="?date=";
	$tab_lien=array();
	for($i=5;$i>0;$i--){
		$nb_days="-".$i." days";
		$date=date('Y-m-d',strtotime($nb_days));
		$mylink=$link."".$date;
		$jours=" jours";
		if ($i==1) $jours=" jour";
		$tab_lien[]=array('value'=>$i." $jours",'link'=>$mylink);
	}

	if (date('G')>=10){
		$date=date('Y-m-d');
		$mylink=$link."".$date;
		$tab_lien[]=array('value'=>"Aujourd'hui",'link'=>$mylink);
	}
	$links="";
	for ($i=0;$i<count($tab_lien);$i++){
		$link=$tab_lien[$i]['link'];
		$value=$tab_lien[$i]['value'];
		$links.="&nbsp;<a href='".$link."'>".$value."</a>&nbsp;|";
	}
	$links=substr($links,0,-1);
	echo $links."<br><br>";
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
	$array_affiche_sc_stats_sales=unserialize(base64_decode($decryptedtext));

	//print_r($array_affiche_lead);
	//echo "<hr>";
	//print_r($array_affiche_courtier);
	//echo "<hr>";
	//print_r($array_affiche_filtre);
	//echo "<hr>";
	//print_r($array_affiche_vente);
	//echo "<hr>";
	//print_r($array_affiche_sc_stats_sales);
	//echo "<hr>";
	//echo "<hr>";

	foreach ($array_affiche_lead as $key => $array){
		echo "<div><table class='master_table'><tr>
		<td class='date'>".substr($array['created_on'],5)."</td>
		<td class='id'>id</td><td class='id_value'>".$key."</td>
		<td class='ident'>ident</td><td class='ident_value'>".$array['ident']."</td>
		<td class='email'>email</td><td class='email_value'>".$array['email']."</td>
		<td class='nom'>nom</td><td class='nom_value'>".$array['e_nom']."</td>
		<td class='exclusif'>exclusif</td><td class='exclusif_value'>".$array['exclusif']."</td>
		</tr>";
		if (isset($array_affiche_vente[$array['email']])){
			foreach ($array_affiche_vente[$array['email']] as $email_vente => $value_vente){
				$info=strip_tags(preg_replace("/<br\W*?\/>/", " ",$value_vente['info']));
				$info=strtolower($info);
				if (strlen($info)>100) $info=substr($info,0,100);
				$code_courtier=$value_vente['code_courtier'];
				$style="";
				if ($code_courtier=='prefeo') $style="style='background-color:#BFFF00;color:#0404B4;'";
				echo "<tr $style>
				<td colspan=3>".$code_courtier."</td>
				<td colspan=2>".$value_vente['transmis_le']."</td>
				<td>".$value_vente['status']."</td>
				<td  colspan=5 WIDTH=700px;>".$value_vente['id_devis']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$info."</td>
				</tr>";
			}
		}
		echo "</table>";
		echo "<table class='second_table'>";
		foreach ($array as $key2 => $value){
			$table_id_show=array();
			if ($key2=='courtier_name'){
				for ($i=0;$i<count($array['courtier_name']);$i++){
					$courtier_filtre_name=$array['courtier_name'][$i];
					$explode_courtier_filtre_name=explode('filtre_',$courtier_filtre_name);
					$show_id=$key.$courtier_filtre_name;
					$id_table="t".$key.$courtier_filtre_name;
					$id_button="b".$key.$courtier_filtre_name;
					$true_false="true";
					if ($array_affiche_courtier[$key][$courtier_filtre_name]['value']=='non') $true_false="false";
					$courtier_code=substr($explode_courtier_filtre_name[0],0,-1);
					$filtre_id=$explode_courtier_filtre_name[1];
					$style="";
					if($courtier_code=='prefeo' && $true_false=='true') $style="style='background-color:#BFFF00;'";
					echo "<tr class='$true_false' $style>
					<td class='courtier_nom'>courtier : ".$courtier_code."</td>
					<td class='courtier_filtre'>filtre : ".$filtre_id."</td>
					<td class='courtier_value'>".$array_affiche_courtier[$key][$courtier_filtre_name]['value']."</td>
					<td style='width:210px;'>ajoute : ".$array_affiche_sc_stats_sales[$key][$filtre_id]['datetime_sale']."</td>
					<td style='width:210px;'>envoye : ".$array_affiche_sc_stats_sales[$key][$filtre_id]['datetime_export']."</td>
					<td style='width:80px;border-right:1px solid black;'>delai : ".$array_affiche_sc_stats_sales[$key][$filtre_id]['interval_older']."</td>
					<td class='courtier_affiche'><input id='$id_button' type='button' class='btn' value='Afficher Filtre' onclick='show_hide_filtre(\"$show_id\")' /></td>
					<td></td>
					</tr>";
					$table_id_show[]="<table id='$id_table' class='table_filtre' style='display:none;' >
					<caption><h3>Courtier : ".substr($explode_courtier_filtre_name[0],0,-1)." Filtre : ".$explode_courtier_filtre_name[1]."</h3></caption>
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
						$table_id_show[].="<tr><td class='clause $true_false'>".$array_affiche_filtre[$key][$courtier_filtre_name][$j]['clause']."</td>";
						$table_id_show[].="<td colspan=2 class='value_clause $true_false'>".$array_affiche_filtre[$key][$courtier_filtre_name][$j]['value_clause']."</td></tr>";
						$table_id_show[].="<tr><td class='value_fields $true_false'>".$array_affiche_filtre[$key][$courtier_filtre_name][$j]['value_fields']."</td></tr>";
					}
					$table_id_show[].="</table>
					</td>
					</tr>
					</table>";
				}
			}
			//echo "<hr>";
		}
		echo "</table>";
		for ($n=0;$n<count($table_id_show);$n++){
			echo $table_id_show[$n];
		}
		echo "</div>";
	}
	?>
</body>
</html>
