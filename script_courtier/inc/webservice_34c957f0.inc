<?php



$verif = $db_sp->query("SELECT `id` FROM `leads_courtiers` WHERE (`code_courtier`='hsc_Rouaix-exclusif' OR `code_courtier`='Rouaix-exclusif') AND `id_devis` = '".$l['ident']."' AND `info` = 'ok' LIMIT 1");
if ((bool)$verif->rowCount()) {
	echo "ROUAIS Exclusif";
    exit();
}
else {


$t_fields = array();
$t_fields['ID']=$l['ident'];
$t_fields['civ']='Mr'; //valeur par défaut
$t_fields['nom'] = $l['e_nom'];
$t_fields['prenom'] = $l['e_prenom'];
$t_fields['njf']="";
$date_naissance=explode('-',$l['e_dob']);
$t_fields['dnat'] = $date_naissance[2]."/".$date_naissance[1]."/".$date_naissance[0];
$t_fields['depnaiss']=33; //valeur par défaut
$t_fields['villenaiss']='bordeaux'; //valeur par défaut
$t_fields['paysnaiss']='FR'; //valeur par défaut
$t_fields['nationalite']='FR'; //valeur par défaut
$profession_contrat=$l['e_profession'].' '.$l['e_contrat'];
$t_fields['profession']=profession_central_finance($profession_contrat);
$t_fields['typecontrat']=contrat_central_finance($profession_contrat);
if ($t_fields['profession']=='Profession libérale') $t_fields['typecontrat']='TNS';
$anciennete=anciennete_central_finance(trim($l['e_anciennete']));
$t_fields['moiscontrat']=$anciennete[0];
$t_fields['anneecontrat']=$anciennete[1];
$t_fields['nomemployeur']='geditech'; // valeur par défaut
$t_fields['civilitecj']="";
$t_fields['nomcj']="";
$t_fields['prenomcj']="";
$t_fields['njfcj']="";
$t_fields['dnatcj']="";
$t_fields['depnaisscj']="";
$t_fields['villenaisscj']="";
$t_fields['professioncj']="";
$t_fields['typecontratcj']="";
$t_fields['moiscontratcj']="";
$t_fields['anneecontratcj']="";
$t_fields['nomemplcj']="";
$t_fields['salaire']=0;
if ($l['e_revenus']!="") $t_fields['salaire']=(int)$l['e_revenus'];
$t_fields['periodsalaire']=12;//valeur par defaut
$t_fields['salairecj']="";

if ($l['c_revenus']!=""){//si coemprunteur
	$t_fields['civilitecj']='Mr';//valeur par defaut
	$t_fields['nomcj'] = $l['c_nom'];
	if ($t_fields['nomcj'] =='') $t_fields['nomcj'] = $l['e_nom'];
	$t_fields['prenomcj'] = $l['c_prenom'];
	if ($t_fields['prenomcj'] == '' && $l['c_nom'] == '' ) $t_fields['prenomcj'] = 'm';
	if ($l['c_dob']!='0000-00-00' && !is_null($l['c_dob'])){
		$date_naissance=explode('-',$l['c_dob']);
		$t_fields['dnatcj'] = $date_naissance[2]."/".$date_naissance[1]."/".$date_naissance[0];
	}
	$t_fields['depnaisscj']=33; //valeur par défaut
	$t_fields['villenaisscj']='bordeaux'; //valeur par défaut
	$profession_contrat=$l['c_profession'].' '.$l['c_contrat'];
	$t_fields['professioncj']=profession_central_finance($profession_contrat);
	$t_fields['typecontratcj']=contrat_central_finance($profession_contrat);
	if ($t_fields['professioncj']=='Profession libérale') $t_fields['typecontrat']='TNS';
	$anciennete=anciennete_central_finance(trim($l['c_anciennete']));
	$t_fields['moiscontratcj']=$anciennete[0];
	$t_fields['anneecontratcj']=$anciennete[1];
	$t_fields['nomemplcj']="geditech";//valeur par défaut
	$t_fields['salairecj']=0;
	if ($l['c_revenus']!="") $t_fields['salairecj']=(int)$l['c_revenus'];
	if($t_fields['salairecj']!=0) $t_fields['periodsalairecj']=12;//valeur par defaut
}

$t_fields['adr1']=$l['adresse'];
$t_fields['adr2']="";
$t_fields['cp']=$l['cp'];
$t_fields['ville']=$l['ville'];
$tel1=parse_tel_central_finance($l['tel_gsm']);
$tel2=parse_tel_central_finance($l['tel_fix']);
$t_fields['telfixe']=$tel2;
$t_fields['telgsm']=$tel1;
$t_fields['telpro']="";
$t_fields['email']=strtolower(removeAccents($l['email']));
$t_fields['statutlgmt']=logement_central_finance(removeAccents($l['logement']));
$t_fields['moislgmt']=1;//valeur par défaut
$t_fields['anneelgmt']=2000;//valeur par défaut
$t_fields['situfam']=situation_familiale_central_finance(removeAccents($l['etat_civil']));
$t_fields['nbenf']=nb_enf_central_finance($l['nb_enf']);
$t_fields['pbban']=pbban_central_finance($l['ficp'], $l['ib']);
$t_fields['valeurbien']=0;
if ($l['valeur_immo']!="") $t_fields['valeurbien']=(int)$l['valeur_immo'];
$t_fields['apl']=0;
if ($l['rev_apl']!="") $t_fields['apl']=(int)$l['rev_apl'];
$t_fields['allocs']=0;
if ($l['rev_caf']!="") $t_fields['allocs']=(int)$l['rev_caf'];
$t_fields['parecue']=0;
if ($l['rev_pens_alim']!="") $t_fields['parecue']=(int)$l['rev_pens_alim'];
$t_fields['autrerevenu']=0;
if ($l['rev_autre']!="") $t_fields['autrerevenu']=(int)$l['rev_autre'];
$t_fields['fraisgarde']=0;
$t_fields['paversee']=0;
if ($l['dep_pens_alim']!="") $t_fields['paversee']=(int)$l['dep_pens_alim'];
$t_fields['autrescharges']=0;



$t_fields['loyer']=0;
if ($l['loyer']!="") $t_fields['loyer']=(int)$l['loyer'];
$t_fields['mensuimmo']=0;
if ($l['immo_mens']!="") $t_fields['mensuimmo']=(int)$l['immo_mens'];
$t_fields['rdimmo']=0;
if ($l['immo_crd']!="") $t_fields['rdimmo']=(int)$l['immo_crd'];
$t_fields['orgprimmo']='banque';//valeur par defaut


//split credit conso
$rand=rand(20,80);
$mens1=$l['conso_mens']*$rand*0.01;
$mens1=round($mens1);
$mens2=$l['conso_mens']-$mens1;
$montant1=$l['conso_crd']*$rand*0.01;
$montant1=round($montant1);
$montant2=$l['conso_crd']-$montant1;

$t_fields['mensuconso1']="";
$t_fields['rdconso1']="";
$t_fields['typecrconso1']="";

if ($l['conso_crd']!="" && (int)$l['conso_crd']>=2000){
	$t_fields['typecrconso1']="PERSO";//valeur par défaut
	$t_fields['mensuconso1']=$mens1;
	$t_fields['rdconso1']=$montant1;
}

$t_fields['mensuconso2']="";
$t_fields['rdconso2']="";
$t_fields['typecrconso2']="";

if ($l['conso_crd']!="" && (int)$l['conso_crd']>=2000){
$t_fields['mensuconso2']=$mens2;
$t_fields['rdconso2']=$montant2;
$t_fields['typecrconso2']="PERSO";
}


$t_fields['orgprconso1']="";
$t_fields['orgprconso2']="";
$t_fields['typecrconso3']="";
$t_fields['mensuconso3']="";
$t_fields['rdconso3']="";
$t_fields['orgprconso3']="";
$t_fields['typecrconso4']="";
$t_fields['mensuconso4']="";
$t_fields['rdconso4']="";
$t_fields['orgprconso4']="";

$t_fields['tres']=0;
if ($l['tresorerie']!='') $t_fields['tres']=(int)$l['tresorerie'];
$t_fields['dejàfaitrachat']='Non';
if (strtolower($l['rac_effectue'])=='oui') $t_fields['dejàfaitrachat']='oui';
$t_fields['mensusouhaitee']='-100'; //valeur par défaut
$t_fields['banque']='Autre';
$t_fields['moisbanque']=1;//valeur par défaut
$t_fields['anneebanque']=2000;//valeur par defaut


$t_status = 'error';
$t_info = 'ko';
$curl_retour="";
$curl_error="";



$url= "https://financial.centralfinances.fr/Services/Service_Passerelle.php?src=geditech&affi=1";
//$url= "https://financial.centralfinances.fr/Services/Service_Passerelle.php?affi=1&ed=35440&src=i_cpl_geditech&affi=1";
//$url= "https://financial.centralfinances.fr/Services/Service_Passerelle.php";
//$t_fields['affi']="1";
//$t_fields['ed']="35440";
$fields="";
//echo "<table border=1>";
foreach ($t_fields as $key => $value){
	//echo "<tr><td>".$key."</td><td>".$value."</td></tr>";
	$fields.=$key."=".$value."&";
}
//echo "</table>";

$fields=substr($fields,0,-1);
/*
echo "<br><br>";
echo $url.'?'.$fields;
echo "<br><br>";
echo http_build_query($t_fields) . "<br>";
*/

$curl = curl_init();
// L'url est celle de la page courante pour que le script s'appel lui même
curl_setopt($curl, CURLOPT_URL,$url);
// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
curl_setopt($curl, CURLOPT_HEADER, false);
// On indique à curl d'envoyer une requete post
curl_setopt($curl, CURLOPT_POST, true);
// On donne les paramêtre de la requete post
curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($t_fields));
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
// On execute la requete
$curl_retour= curl_exec($curl);
$err= curl_errno($curl);
$curl_error= curl_error($curl);
$header= curl_getinfo($curl);
// On ferme la ressource
curl_close($curl);
unset($curl);


/*
echo "<hr>";
echo "<pre>".$curl_retour."</pre><br>";
echo $err."<br>";
echo $curl_error."<br>";
print_r($header)."<br>";
echo "<hr>";
*/
if ($curl_retour!==false){
	preg_match('/<ok>(.*?)<\/ok>/s', $curl_retour, $matches);
	//print_r($matches);
	$curl_retour_parse=$matches[1][0];

	if ($curl_retour_parse=="1"){
		$curl_retour=1;
		$t_status='ok';
		$t_info='ok';
	}
	else{
		//$l_error[]=$curl_retour." ".$curl_error;
		//$t_status='error';
		$t_status='ok';// pour faire apparaitre dans stats_ventes les leads envoyes non acceptes.
		preg_match('/<err>(.*?)<\/err>/s', $curl_retour, $matches);
		$curl_retour_parse=$matches[1];
		if($curl_retour_parse=='-1') $message_retour="Erreur central finance les contacter";
		if($curl_retour_parse=='-2') $message_retour="Doublon";
		if($curl_retour_parse=='-3') $message_retour="Renvenu inferieur a 1400";
		if($curl_retour_parse=='-4') $message_retour="Capitaux restant du < 12000";
		if($curl_retour_parse=='-5') $message_retour="Nb Credits < 2";
		if($curl_retour_parse=='-6') $message_retour="Client fiche";
        if($curl_retour_parse=='-7') $message_retour="Manque de prêt conso ou immo";
        if($curl_retour_parse=='-8') $message_retour="Dossier locataire alors que filtre uniquement propriétaire en place";
        if($curl_retour_parse=='-9') $message_retour="Dossier non CDI ou retraité";
		$t_info="erreur : ".$curl_retour_parse." ".$message_retour;
	}
}
else {
	$t_status='error';
	$t_info='curl error :'.$curl_error;
}
//echo $t_info."<br>";
//echo $cul_error."<br>";
//echo "<hr><hr>";
// debug
//debug($curl_retour);
//debug($curl_error);
//link with v1
$ident=$l['ident'];
if (isset($db_sp)){
	$t = array();
	$t['code_courtier'] = 'hsc_Central_fi-propr';
	$t['id_devis'] = $l['ident'];
	$t['email'] = $l['email'];
	$t['transmis_le'] = 'NOW';
	$t['status'] = $t_status;
	$t['info'] = $t_info;
	$t['query'] = serialize($t_fields);
	if (isset($manuel)) $t['query']=$manuel." ".$t['query'];
	$t = queryInsertRow('leads_courtiers', $t);
	//echo $t."<hr>";
	#debug($t, true);
	$db_sp->query($t);
	unset($t);
}

if ($curl_retour_parse!="1" || $curl_error!=''){
	echo "<p style='color:red'>";
	if ($curl_error !='') echo "erreur curl rencontree : $curl_error<br>le leads $ident n a pas ete envoye</p>";
	if ($curl_retour_parse !='1') echo "curl retour: $curl_retour_parse $message_retour<br>le leads $ident n a pas ete accepte";
	echo "</p>";
}
if ($curl_retour=="1"){
	echo "<p style='color:green'>";
	echo "le leads $ident a ete accepte";
	echo "</p>";
}


// clean up
unset($curl_retour, $curl_error);
unset($t_info, $t_status);
// optimize
unset($t_fields);
//echo "<hr><hr>";

// ~EOF~
}