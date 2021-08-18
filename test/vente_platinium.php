<?php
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

$db_host = 'mysql4.60gp';
$db_name = 'rachatde';
$db_user = 'rachatde';
$db_pass = 'bgHtzes45';
try{
	// Connexion à la base de données
	$db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
	// Configuration du pilote : nous voulons des exceptions
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
	die("Échec connexion sql prive :<br>".$e->getMessage());
}
$sql="SELECT `id_devis` as ident,`code_courtier`,`transmis_le`, `info`
	FROM `leads_courtiers` 
		WHERE `transmis_le` > '2015-10-31 23:59:59' 
			AND `id_devis` > 410545
	ORDER BY `transmis_le` ASC";
try{
	$res= $db->query($sql);
	$db=null;
}
catch(Exception $e){
	$db=null;
	die("Érreur sql :<br>$sql<br>".$e->getMessage());
}

$t=array();
$result=array();
while ($r=$res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
	$date=substr($r['transmis_le'],0,7);
	if(!isset($t[$r['ident']]['Y_m'])) $t[$r['ident']]['Y_m']=$date;
	if(!isset($t[$r['ident']]['platinium_envoye'])) $t[$r['ident']]['platinium_envoye']=0;
	if(!isset($t[$r['ident']]['platinium_vendu'])) $t[$r['ident']]['platinium_vendu']=0;
	$t[$r['ident']][$r['code_courtier']]['envoye']=1;
	if ($r['code_courtier']=='platinium') $t[$r['ident']]['platinium_envoye']=1;
	if(!isset($t[$r['ident']][$r['code_courtier']]['vendu'])) $t[$r['ident']][$r['code_courtier']]['vendu']=0;
	if (lead_vendu(array('courtier'=>$r['code_courtier'],'info'=>$r['info']))){
		$t[$r['ident']][$r['code_courtier']]['vendu']=1;
		if ($r['code_courtier']=='platinium') $t[$r['ident']]['platinium_vendu']=1;
	}
	$result[$date]['platinium_envoye']=0;
	$result[$date]['total_envoye']=0;
	$result[$date]['platinium_vendu']=0;
	$result[$date]['total_vendu']=0;
}
foreach($t as $ident => $envois){
	$date=$envois['Y_m'];
	if($envois['platinium_envoye']==1){
		$result[$date]['platinium_envoye']++;
	}
	if($envois['platinium_vendu']==1){
		$result[$date]['platinium_vendu']++;
	}
	foreach($envois as $key => $array){
		if($envois['platinium_envoye']==1){
			$result[$date]['total_envoye']++;
			if ($envois['platinium_vendu']==1 && $array['vendu']==1)
				$result[$date]['total_vendu']++;
		}
	}
}
$resilt=ksort($result);
echo "<h2>Leads platinium</h2>";
echo "<table border=1 ><tr style='text-align:center'><td style='width:120px;'>date</td>
<td style='width:200px;'>nombre envois platinium</td>
<td style='width:200px;'>nombre d envois moyen</td>
<td style='width:200px;'>nombre vente platinium</td>
<td style='width:200px;'>nombre de ventes moyen</td>
<td style='width:200px;'>ratio vente/envoi</td></tr>";
foreach ($result as $date => $array){
	$nb_vente=$array['total_vendu']/$array['platinium_vendu'];
	$nb_vente=round($nb_vente,3);
	$nb_envois=$array['total_envoye']/$array['platinium_envoye'];
	$nb_envois=round($nb_envois,3);
	$ratio=$array['platinium_vendu']/$array['platinium_envoye']*100;
	echo "<tr><td style='text-align:center'>".$date."</td>
	<td style='text-align:right;padding-right:10px;'>".number_format($result[$date]['platinium_envoye'],0,'.',' ')."</td>
	<td style='text-align:right;padding-right:10px;'>".number_format($nb_envois,3,',',' ')."</td>
	<td style='text-align:right;padding-right:10px;'>".number_format($result[$date]['platinium_vendu'],0,'.',' ')."</td>
	<td style='text-align:right;padding-right:10px;'>".number_format($nb_vente,3,',',' ')."</td>
	<td style='text-align:right;padding-right:10px;'>".number_format($ratio,2,',',' ')."%</td>
	</tr>";
}
echo "</table>";
?>