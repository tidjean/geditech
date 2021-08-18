<?php
header( 'Content-type: text/html; charset=utf-8' );
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
	header('WWW-Authenticate: Basic realm="Restricted area"');
	header('HTTP/1.0 401 Unauthorized');
	print 'Unauthorized area';
	exit(0);
}
/*
if (!($_SERVER['PHP_AUTH_USER'] == 'pollux' and $_SERVER['PHP_AUTH_PW'] == 'zebulon')) {
header('WWW-Authenticate: Basic realm="Restricted area"');
header('HTTP/1.0 401 Unauthorized');
print 'Unauthorized area';
exit;
}
*/
ob_start();
function all_char_pos($string,$find,$debut,&$char_positions){
	$pos = strpos($string,$find,$debut);
	if ($pos !== false) {
		$char_positions[]=$pos;
		//echo $char_positions."|";
		$debut=$pos+1;
		all_char_pos($string,$find,$debut,$char_positions);
	}
	$nb_occurence=count($char_positions);
	return $nb_occurence;
}
function extract_different_clause($clause,&$array_ouverture_fermeture){
	// recuperation de la position de toutes les parentheses de la where clause
	$array_pos_ouvre=array();
	$nb_pos_ouvre=all_char_pos($clause,'(',0,$array_pos_ouvre);
	$array_pos_ferme=array();
	$nb_pos_ferme=all_char_pos($clause,')',0,$array_pos_ferme);
	if ($nb_pos_ouvre!=$nb_pos_ferme){
		$message="L expression contient un nombre different de parenthese ouvrante et fermente<br>
		nombre de parenthese(s) ouverte(s) : $nb_pos_ouvre<br>
		nombre de parenthese(s) fermee(s) : $nb_pos_ferme";
		throw new Exception($message);
	}
	else{
		$parenthese_ouverte_deja_ferme=array();
		$nb_fermeture=0;
		for($i=0;$i<count($array_pos_ferme);$i++){
			//echo $i." ".$array_pos_ferme[$i]."<br>";
			//pour chaque parenthèse fermée on recherche quelle est la parenthèse ouverte associée soit :
			//celle dont la position est la plus élevée
			//mais inférieure à la position de la parenthese fermée ($array_pos_ouvre[$j] < $array_pos_ferme[$i])
			//et qui n'a pas déjà été associée à une parenthese fermée (!in_array($array_pos_ouvre[$j],$parenthese_ouverte_deja_ferme))
			for($j=0;$j<count($array_pos_ouvre) && $array_pos_ouvre[$j] < $array_pos_ferme[$i];$j++){
				if (!in_array($array_pos_ouvre[$j],$parenthese_ouverte_deja_ferme)){
					//echo $j." ".$array_pos_ouvre[$j]."<br>";
					$parenthese_ouverte=$array_pos_ouvre[$j];
					$array_ouverture_fermeture[$nb_fermeture]=array($array_pos_ouvre[$j],$array_pos_ferme[$i]);
				}
			}
			$parenthese_ouverte_deja_ferme[]=$parenthese_ouverte;//on stocke la position de la parentheses ouverte qui est fermee
			$nb_fermeture++;
			//echo "<hr>";

		}
		//print_r($array_ouverture_fermeture);
		//echo "<hr>";
		for ($i=0;$i<count($array_ouverture_fermeture)-1;$i++){
			//les positions stockees dans le dernier element du tableau sont forcement à prendrevcar contenant la posotion de la derniere paranthese fermante
			for ($j=1;$j<count($array_ouverture_fermeture);$j++){
				//Si l'expression entre une parathese ouverte est fermmee est contenu dans une autre parenthese il faut supprimer la position des parentheses
				if($array_ouverture_fermeture[$i][0]>$array_ouverture_fermeture[$j][0] && $array_ouverture_fermeture[$i][1]< $array_ouverture_fermeture[$j][1]){
					$unset[]=$i;
				}
			}
		}
		//suppression des positions de parenthese ouvrante fermante contenu contenues dans une autre parathese ouvrante fermante
		for($i=0;$i<count($unset);$i++){
			unset($array_ouverture_fermeture[$unset[$i]]);
		}
		//print_r($array_ouverture_fermeture);
		//echo "<hr>";
	}
	return true;
}
function gestion_error($message,$debug_mode){
	if ($debug_mode==true){
		die($message);
	}
	else{
		$message=preg_replace("~\R~u", " ", $message);
		$message= str_replace("\t"," ", $message);
		$message= str_replace("<br>"," ", $message);
		$message= str_replace(" "," ", $message);
		$message=trim($message);
		error_log($message);
	}
}
//include ('function.php');
$debug_mode=true;
$today=date('Y-m-d');
if ($debug_mode==false){
	$error_log_file=$today."_bug_rapport.txt";
	ini_set("log_errors", 1);
	ini_set("error_log",$error_log_file);
}
//read config.ini

//read db.ini
/*
$db_host = 'sqlprive-rm319-001.privatesql';
$db_name = 'geditech';
$db_user = 'geditech';
$db_pass = 'pherthft34';
*/
$now_less_one_hour= date('Y-m-d H:i:s', time() - 3600);
$today=date('Y-m-d');
$tomonth=date('Y-m');
/*
try{
// Connexion à la base de données
$db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
// Configuration du pilote : nous voulons des exceptions
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
gestion_error("Échec connexion sql prive :<br>".$e->getMessage(),$debug_mode);
}
*/
include_once('../inc/$db_sqlprive.inc'); //version 2017 - Connexion BDD
$db = $db_sp;

$sql="SELECT `sc_courtiers`.`id`, `sc_courtiers`.`uuid`, `sc_courtiers`.`code_courtier`,`sc_courtiers`.`interval_doubloons`, `sc_courtiers`.`order`, `sc_filtres`.`id` AS 'id_filtre', `sc_filtres`.`clause`, `sc_filtres`.`type`
FROM `sc_courtiers`
INNER JOIN `sc_filtres` ON `sc_filtres`.`id_courtier`= `sc_courtiers`.`id`
WHERE `sc_courtiers`.`deactivated`='no' AND `sc_courtiers`.`deleted`='no' AND `sc_filtres`.`status`='enabled' AND `sc_filtres`.`deleted`='no'
AND `sc_courtiers`.`id` IN (14,23)
ORDER BY `sc_filtres`.`type` ASC,  `sc_courtiers`.`order` ASC, `sc_filtres`.`order` ASC";

try{
	$res= $db->query($sql);
}
catch(Exception $e){
	$db = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}

$max_interval_doubloons=0;
$courtier=array();
$filtre=array();
$ifs="";
while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	if (substr($r['code_courtier'],0,4)=='hsc_') $r['code_courtier']=substr($r['code_courtier'],4);
	$id_courtier_geditech[$r['id']]=$r['code_courtier'];
	if (substr($r['clause'],0,4 )=='AND ') $r['clause']=substr($r['clause'],4);
	$courtier[$r['id']]=$r;
	$filtre[$r['id_filtre']]=$r;
	echo $r['clause']."<br>";
	$filtre_affiche[$r['code_courtier']]=$r['clause'];
	$filtre_affiche[$r['code_courtier']]=str_replace('   ','&nbsp;&nbsp;',$filtre_affiche[$r['code_courtier']]);
	$filtre_affiche[$r['code_courtier']]=nl2br($filtre_affiche[$r['code_courtier']]);
	$different_clause=array();
	//$r['clause']="abcd='toto'";;
	try{
		$extract_different_clause=extract_different_clause($r['clause'],$different_clause);
		if (count($different_clause)!=0){
			foreach ($different_clause as $key => $value){
				$debut=$value[0];
				$fin=$value[1];
				$longeur=$fin-$debut+1;
				$search  = array("`", "'");
				$replace = array("&", "~");
				$as=str_replace($search, $replace,substr($r['clause'],$debut,$longeur));
				$as='clause_courtier|_|'.$r['code_courtier']."|_|".$as;
				$ifs.="IF(".substr($r['clause'],$debut,$longeur).",'oui','non') AS '$as', ";
			}
		}
		else{
			$as=$r['code_courtier']."|_|".$as;
			$ifs.="IF(".$r['clause'].",'oui','non') AS '$as', ";
		}
	}
	catch (Exception $e){
		$db=null;
		exit ('Interruption script<hr>Exception reçue :<hr>'.($e->getMessage()));
	}
}
//echo "<hr>";
//echo $ifs."<hr>";
/*
if ($debug_mode==true){
//echo "<hr>";
//print_r($courtier);
//echo "<hr>";
}
*/
$ifs=substr($ifs,0,-2);//space and comma
$sql="SELECT * , $ifs
FROM `sc_leads_4sale`
WHERE ";
if (!isset($_GET['email']))$sql.="`created_on`>= CURDATE() - INTERVAL 1 HOUR";
else $sql.="`email`='".$_GET['email']."'";
//echo $sql."<br>";

try{
	$res= $db->query($sql);
}
catch(Exception $e){
	$db = null;
	gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
}
$tab_envoi=array();
$data_lead=array();

while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$affiche_result[]=$r;
}
$affiche_filtre=array();;
$affiche_lead=array();
for ($i=0;$i<count($affiche_result);$i++){
	foreach ($affiche_result[$i] as $key => $value){
		$pos=strpos($key,"|_|");
		if ($pos!==false){
			$search = array("&","~");
			$replace= array("`","'");
			$courtier_if=str_replace($search, $replace,$key);
			$courtier_if=explode("|_|",$courtier_if);
			$color='#000000';
			$color2='#009900';
			if ($value=='non'){
				$color='#FF00FF';
				$color2='#FF0000';
			}
			$pos_anti_quote=array();
			all_char_pos($courtier_if[2],'`',0,$pos_anti_quote);
			$values_fields_in_if="";
			//print_r($pos_anti_quote);
			//echo "<hr>";
			for ($j=0;$j<count($pos_anti_quote);$j++){
				$debut=$pos_anti_quote[$j]+1;
				$j++;
				$fin=$pos_anti_quote[$j];
				$longeur=$fin-$debut;
				$field=substr($courtier_if[2],$debut,$longeur);
				$field_already_exists=strpos($values_fields_in_if,$field);
				if ($field_already_exists===false){
					if (is_null($affiche_result[$i][$field])) $affiche_result[$i][$field]="NULL";
					if (empty($affiche_result[$i][$field])) $affiche_result[$i][$field]="empty";
					$values_fields_in_if.=$field." => ".$affiche_result[$i][$field]." ";
				}
			}
			//echo $values_fields_in_if."<br>";
			$affiche_filtre[$i][]="<tr style='color:$color; background:WHITE;'>
			<td style='padding-left:5px;'>".$courtier_if[1]."</td>
			<td style='padding-left:5px;padding-right:5px;'>".substr($courtier_if[2],1,-1)."</td>
			<td style='padding-left:5px;'>$value</td>
			</tr>
			<tr style='color:$color2; background:WHITE;'>
			<td style='padding-left:5px;'></td>
			<td style='padding-left:5px;padding-right:5px;'>$values_fields_in_if</td>
			<td style='padding-left:5px;'></td>
			</tr>";
			$affiche_clause[$i][0]=$filtre_affiche[$courtier_if[1]];
		}
		else {
			$affiche_lead[$i][]="<tr><td style='width:150px'>$key</td><td>$value</td></tr>";
		}
	}
}
for ($i=0;$i<count($affiche_lead);$i++){
	echo "<div style='width:1800px'>";
	echo "<div style='float:left;width:480px;'>";
	echo "<table BORDER=1 WIDTH=480><tbody>";
	for ($j=0;$j<count($affiche_lead[$i]);$j++){
		echo $affiche_lead[$i][$j];
	}
	echo "</tbody></table></div>";
	echo "<div style='float:left;margin-left:20px;width:1300px;'>";
	echo $affiche_clause[$i][0]."<br>";
	echo "<table BORDER=1 WIDTH=1300><tbody>";
	for ($j=0;$j<count($affiche_filtre[$i]);$j++){
		echo $affiche_filtre[$i][$j];
	}
	echo "</tbody></table></div>";
	echo "<div style='clear:both'>";
	echo "</div><hr>";
}

$db=null;
ob_end_flush();
?>
