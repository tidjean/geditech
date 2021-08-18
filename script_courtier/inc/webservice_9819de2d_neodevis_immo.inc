<?php
function statut_professionel_neodevis($profession_contrat){
	if (preg_match("/employ/i", $profession_contrat)) $profession=1;
	else if (preg_match("/ouvrie/i", $profession_contrat)) $profession= 1 ;
	else if (preg_match("/vrp/i", $profession_contrat)) $profession= 3;
	else if (preg_match("/sentant/i", $profession_contrat)) $profession= 3;
	else if (preg_match("/rale/i", $profession_contrat)) $profession= 3;
	else if (preg_match("/ind(.*?)penda/i",$profession_contrat)) $profession= 3;
	else if (preg_match("/agricul/i", $profession_contrat)) $profession= 23;
	else if (preg_match("/artisan/i", $profession_contrat)) $profession= 2;
	else if (preg_match("/commer/i", $profession_contrat)) $profession= 12;
	else if (preg_match("/polic/i", $profession_contrat)) $profession= 4;
	else if (preg_match("/gendar/i", $profession_contrat)) $profession= 8;
	else if (preg_match("/milita/i", $profession_contrat)) $profession= 8;
	else if (preg_match("/insti/i", $profession_contrat)) $profession= 7;
	else if (preg_match("/prof/i", $profession_contrat)) $profession= 7;
	else if (preg_match("/spital/i", $profession_contrat)) $profession= 4;
	else if (preg_match("/dical/i", $profession_contrat)) $profession= 14;
	else if (preg_match("/socia/i", $profession_contrat)) $profession= 1;
	else if (preg_match("/foncti/i", $profession_contrat)) $profession= 4;
	else if (preg_match("/agen/i", $profession_contrat)) $profession= 1;
	else if (preg_match("/interm/i", $profession_contrat)) $profession= 10;
	else if (preg_match("/cadre/i", $profession_contrat)) $profession= 14;
	else if (preg_match("/nieur/i", $profession_contrat)) $profession= 14 ;
	else if (preg_match("/g(.*?)rant/i", $profession_contrat)) $profession= 13;
	else if (preg_match("/chef(.*?)prise/i", $profession_contrat)) $profession= 13;
	else if (preg_match("/retrai/i", $profession_contrat)) $profession= 5;
	else if (preg_match("/ch(.*?)meur/i", $profession_contrat)) $profession= 6;
	else if (preg_match("/tudiant/i", $profession_contrat)) $profession= 9;
	else if (preg_match("/foye/i", $profession_contrat)) $profession= 11;
	else if (preg_match("/rentier/i", $profession_contrat)) $profession= 11;
	else if (preg_match("/intermi/i", $profession_contrat)) $profession= 1;
	else if (preg_match("/inactif/i", $profession_contrat)) $profession= 11;
	else if (preg_match("/cdi/i",  $profession_contrat)) $profession= 1 ;
	else if (preg_match("/dur(.*?)e(.*?)ind(.*?)termin/i",  $profession_contrat)) $profession= 1 ;
	else if (preg_match("/cdd/i",  $profession_contrat)) $profession= 1;
	else if (preg_match("/dur(.*?)e(.*?)d(.*?)termin/i",  $profession_contrat)) $profession= 1;
	else if (preg_match("/ind(.*?)pendant/i",  $profession_contrat)) $profession= 3;
	else if (preg_match("/stag/i",  $profession_contrat)) $profession= 7;
	else $profession= 1 ;
	return $profession;
}
function contrat_neodevis($profession_contrat){
	if (preg_match("/cdi/i", $profession_contrat)) return 1;
	if (preg_match("/dur(.*?)e(.*?)ind(.*?)termin/i", $profession_contrat)) return 1;
	if (preg_match("/cdd/i", $profession_contrat)) return 2;
	if (preg_match("/dur(.*?)e(.*?)d(.*?)termin/i", $profession_contrat)) return 2;
	if (preg_match("/ind(.*?)pendant/i", $profession_contrat)) return 8;
	if (preg_match("/stag/i", $profession_contrat)) return 7;
	if (preg_match("/interim/i", $profession_contrat)) return 4;
	if (preg_match("/fonctionn/i", $profession_contrat)) return 1;
	if (preg_match("/retrai/i", $profession_contrat)) return 8;
	if (preg_match("/ch(.*?)meur/i", $profession_contrat)) return 8;
	if (preg_match("/tudiant/i", $profession_contrat)) return 8;
	if (preg_match("/rentier/i", $profession_contrat)) return 8;
	if (preg_match("/foyer/i", $profession_contrat)) return 8;
	if (preg_match("/intermi/i", $profession_contrat)) return 8;
	if (preg_match("/inactif/i", $profession_contrat)) return 8;
	if (preg_match("/emploi(.*?)service/i", $profession_contrat)) return 1;
	return 1;
}
function situation_familiale_neodevis($string){
	if (strpos($string, 'libataire') !== false){
		$situation = 1;
	}
	elseif (strpos($string, 'mari') !== false){
		$situation = 2;
	}
	elseif (strpos($string, 'pacs') !== false){
		$situation = 4;
	}
	elseif (strpos($string, 'veu') !== false){
		$situation = 6;
	}
	elseif (strpos($string, 'oncubin') !== false or strpos($string, 'nion') !== false) {
		$situation  = 5;
	}
	elseif (strpos($string, 'separe') !== false ){
		$situation = 7;
	}
	elseif (strpos($string, 'divorc') !== false){
		$situation = 3;
	}
	elseif ($string == '' and $l['c_dob'] != ''){
		$situation = 2;
	}
	else{
		$situation = 1;
	}
	return $situation;
}
function anciennete_neodevis($string,$nature){
	$year=date('Y');
	//donnee par defaut
	$date['mois']=9;
	$date['annee']=1999;
	if ($nature=='coemprunteur'){
		$date['mois']=8;
		$date['annee']=2007;
	}
	//_______________________
	if (preg_match('~\d{4}~',  $string, $matches)){
		$date['mois']=1;
		$date['annee']=$year-$matches[0];
	}
	if ($string=='+10 ans'){
		$date['mois']=1;
		$date['annee']=$year-10;
	}
	if ($string=='+6ans'){
		$date['mois']=1;
		$date['annee']=$year-8;
	}
	if ($string=='-2ans'){
		$date['mois']=1;
		$date['annee']=$year-2;
	}
	if ($string=='-6ans'){
		$date['mois']=1;
		$date['annee']=$year-5;
	}
	if ($string=='0-2 ans'){
		$date['mois']=1;
		$date['annee']=$year-1;
	}
	if ($string=='2-5 ans'){
		$date['mois']=1;
		$date['annee']=$year-3;
	}
	if ($string=='5-10 ans'){
		$date['mois']=1;
		$date['annee']=$year-7;
	}
	if ($string=='5-10 ans'){
		$date['mois']=1;
		$date['annee']=$year-7;
	}
	if ($string=='-6 mois' || $string=='-6mois'){
		$date_string=date('m-Y',strtotime("-6 month"));
		$tab_date_string=explode("-",$date_string);
		$date['mois']=$tab_date_string[0];
		$date['annee']=$tab_date_string[1];
	}
	if (is_numeric($string)){
		$date['mois']=1;
		$date['annee']=$year-$string;
	}
	if ($date['mois']<10) $date['mois']="0".$date['mois'];
	$date['jour']='01';
	$date_yyyy_mm_dd=$date['annee']."-".$date['mois']."-".$date['jour'];
	return $date_yyyy_mm_dd;
}
function nombre_enfant_neodevis($string){
	if (is_numeric($string)) return $string;
	else return 0;
}
function tab_percent_credit_neodevis($nb_credit){
	echo "nb credit : ".$nb_credit."<br>";
	$tab_rand=array();
	$total_rand=0;
	for($i=0;$i<$nb_credit;$i++){
		$rand=rand(20,100);
		$tab_rand[]=$rand;
		$total_rand+=$rand;
	}
	print_r($tab_rand);

	$total_value=0;
	for($i=0;$i<$nb_credit-1;$i++){
		$value=round($tab_rand[$i]/$total_rand*100);
		$tab_rand[$i]=$value;
		$total_value+=$value;
	}
	$tab_rand[$nb_credit-1]=100-$total_value;
	return $tab_rand;
}
function logement_neodevis($string,$immo_crd){
	if (preg_match("/prop/i", $string)){
		if ($immo_crd<=100) return 5;
		else return 1;
	}
	if (preg_match("/loc/i", $string)) return 2;
	if (preg_match("/heberge/i", $string)) return 3;
	if (preg_match("/employeur/i", $string)) return 6;
}
echo "neodevis<br>";
$t_post=array();
$t_post['login']='geditech';
$t_post['password']='f3c407ca4026a9d887c75332da8b4137';
$t_post['categorie']=142;
$t_post['from_lead_id']=$l['ident'];
$t_post['url_provenance']='http://www.geditech.com';
$t_post['creation_date']=date('Y-m-d H:i:s');
$t_post['civilite']=2;//valeur par défaut Monsieur
$t_post['last_name']=strtolower(removeAccents(trim($l['e_nom'])));
$t_post['first_name']=strtolower(removeAccents(trim($l['e_prenom'])));
if ($t_post['first_name']=='') $t_post['first_name']='a';
$t_post['birthdate']=$l['e_dob'];
$t_post['email']=strtolower(removeAccents(trim($l['email'])));
$t_post['phone']=trim($l['tel_fix']);
if ($t_post['phone']=='')  $t_post['phone']=trim($l['tel_gsm']);
else if(trim($l['tel_gsm'])!='') $t_post['mobile']=$l['tel_gsm'];
$t_post['address']=strtolower(removeAccents(trim($l['adresse'])));
$t_post['zip_code']=trim($l['cp']);
$t_post['city']=$l['ville'];
if ($t_post['city']=='') $t_post['city']='bordeaux';
$t_post['statut_social']=statut_professionel_neodevis(strtolower(removeAccents(trim($l['e_profession'])." ".trim($l['e_contrat']))));
$t_post['contrat_travail']=contrat_neodevis(strtolower(removeAccents(trim($l['e_profession'])." ".trim($l['e_contrat']))));
$t_post['profession']=strtolower(removeAccents(trim($l['e_profession'])));
$t_post['nom_employeur']='inconnu';
$t_post['depuis']=anciennete_neodevis($l['e_anciennete'],'emprunteur');
$t_post['situation_familiale']=situation_familiale_neodevis(strtolower(removeAccents(trim($l['etat_civil']))));
$t_post['enfant_a_charge']=nombre_enfant_neodevis($l['nb_enf']);
$t_post['credit_conso']=1;
$t_post['mensualite_restante_conso']=(int)$l['conso_mens'];
$t_post['total_restant_conso']=(int)$l['conso_crd'];

$t_post['ressource_mensuelle_foyer']=(int)$l['e_revenus']+(int)$l['c_revenus'];
$t_post['interdit_bancaire']=0;
if ((int)$l['tresorerie']>100){
	$t_post['besoin_tresorerie']=1;
	$t_post['montant_besoin']=(int)$l['tresorerie'];
}
$t_post['statut_residence_principale']=logement_neodevis($l['logement'],(int)$l['immo_crd']);
if ($t_post['statut_residence_principale']==1) {
	$t_post['valeur_du_bien']=(int)$l['valeur_immo'];
	$t_post['mensualite_restante']=(int)$l['immo_mens'];
	$t_post['total_restant']=(int)$l['immo_crd'];
}
if ($t_post['statut_residence_principale']==2) $t_post['montant_loyer']=(int)$l['loyer'];
if ($t_post['statut_residence_principale']==5) $t_post['valeur_du_bien']=(int)$l['valeur_immo'];
$t_post['co_emprunteur']=0;
if((int)$l['c_revenus']){
	$t_post['co_emprunteur']=1;
	if(trim($l['c_nom'])!='') $t_post['nom_co_emprunteur']=strtolower(removeAccents(trim($l['c_nom'])));
	else $t_post['nom_co_emprunteur']=$t_post['first_name'];
	$t_post['nom_de_naissance_co_emprunteur']=$t_post['nom_co_emprunteur'];
	if(trim($l['c_prenom'])!='') $t_post['prenom_co_emprunteur']=strtolower(removeAccents(trim($l['c_prenom'])));
	else $t_post['prenom_co_emprunteur']='a';
	$t_post['date_naissance_co_emprunteur']=$l['c_dob'];
	if ($t_post['date_naissance_co_emprunteur']=='' || $t_post['date_naissance_co_emprunteur']=='0000-00-00') $t_post['date_naissance_co_emprunteur']='1970-01-01';
	$t_post['revenus_net_mensuels_conjoint']=(int)$l['c_revenus'];
	$t_post['statut_co_emprunteur']=statut_professionel_neodevis(strtolower(removeAccents(trim($l['e_profession'])." ".trim($l['e_contrat']))));
	$t_post['contrat_co_emprunteur']=contrat_neodevis(strtolower(removeAccents(trim($l['e_profession'])." ".trim($l['e_contrat']))));

}
echo "<hr>";
print_r($t_post);
echo "<hr>";
$ch = curl_init();
//curl_setopt($ch, CURLOPT_URL, 'http://www.neo-devis.com/webservice/test');
curl_setopt($ch, CURLOPT_URL,'http://www.neo-devis.com/webservice');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($t_post));
$data = curl_exec($ch);
$status='';
$t_info='';
if(curl_errno($ch)){
	$l_error[0]='error_curl '.curl_errno($ch);
	$curl_retour=$l_error[0];
}
else{
	$array_data=json_decode(utf8_decode($data), true);
	if($array_data['status']==true){
		$t_status='ok';
	}
	else{
		$t_status='error';
	}
	if($status=='error') echo "<font color='red'>ERROR : ".$array_data['message']."<hr></font>";
	$t_info=strtolower(removeAccents(trim($array_data['message'])));
	if (isset($db_rdc)){
		$t = array();
		$t['code_courtier'] = 'neodevis_immo';
		$t['id_devis'] = $l['ident'];
		$t['email'] = $l['email'];
		$t['transmis_le'] = 'NOW';
		$t['status'] = $t_status;
		$t['info'] = $t_info;
		$t['query'] = serialize($t_post);
		$t = queryInsertRow('leads_courtiers', $t);
		//echo $t."<hr>";
		#debug($t, true);
		//mysqli_query($db_rdc, $t) or debug(mysqli_error($db_rdc), true);
		$db_rc->query($t);
		unset($t);
	}
}
curl_close($ch);
unset($ch);
?>
