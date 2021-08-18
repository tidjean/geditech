<?php
$log_solution_credit=false;
if ($log_solution_credit==true){
	$file = "log_webservice_solution_credit.txt";
	$now_lancement=date('Y-m-d H:i:s');
	$line="lancement du script : ".$now_lancement."\n";
	file_put_contents($file,$line,FILE_APPEND);
}
function situation_familiale($string){
	if (preg_match("/libataire/i", $string)) return 1;
	if (preg_match("/mar/i", $string)) return 2;
	if (preg_match("/pacs/i", $string)) return 3;
	if (preg_match("/divor/i", $string)) return 4;
	if (preg_match("/veuf/i", $string)) return 5;
	if (preg_match("/union/i", $string)) return 6;
	if (preg_match("/par/i", $string)) return 7;
	return 1;
}
function nb_enfant($string){
	if (is_numeric($string)) return $string;
	return 0;
}
function situation_immobiliere($string){
	if (preg_match("/prop/i", $string)) return 1;
	if (preg_match("/locat/i", $string)) return 2;
	if (preg_match("/fami/i", $string)) return 3;
	if (preg_match("/emplo/i", $string)) return 4;
	if (preg_match("/tiers/i", $string)) return 5;
	if (preg_match("/par un/i", $string)) return 5;
	if (preg_match("/cieux/i", $string)) return 5;
	return 2;
}
function profession($string){
	if (preg_match("/employ/i", $string)) return 100;
	if (preg_match("/ouvrie/i", $string)) return 101;
	if (preg_match("/vrp/i", $string)) return 102;
	if (preg_match("/sentant/i", $string)) return 102;
	if (preg_match("/rale/i", $string)) return 103;
	if (preg_match("/ind(.*?)penda/i",$string)) return 103;
	if (preg_match("/agricul/i", $string)) return 105;
	if (preg_match("/artisan/i", $string)) return 106;
	if (preg_match("/commer/i", $string)) return 108;
	if (preg_match("/polic/i", $string)) return 109;
	if (preg_match("/gendar/i", $string)) return 110;
	if (preg_match("/milita/i", $string)) return 110;
	if (preg_match("/insti/i", $string)) return 111;
	if (preg_match("/prof/i", $string)) return 112;
	if (preg_match("/spital/i", $string)) return 113;
	if (preg_match("/dical/i", $string)) return 114;
	if (preg_match("/socia/i", $string)) return 115;
	if (preg_match("/foncti/i", $string)) return 116;
	if (preg_match("/agen/i", $string)) return 117;
	if (preg_match("/interm/i", $string)) return 118;
	if (preg_match("/cadre/i", $string)) return 119;
	if (preg_match("/nieur/i", $string)) return 119;
	if (preg_match("/g(.*?)rant/i", $string)) return 120;
	if (preg_match("/chef(.*?)prise/i", $string)) return 121;
	if (preg_match("/retrai/i", $string)) return 122;
	if (preg_match("/ch(.*?)meur/i", $string)) return 123;
	if (preg_match("/tudiant/i", $string)) return 124;
	if (preg_match("/foye/i", $string)) return 125;
	if (preg_match("/rentier/i", $string)) return 126;
	if (preg_match("/intermi/i", $string)) return 127;
	if (preg_match("/inactif/i", $string)) return 128;
	return 100;
}
function type_contrat($string){
	if (preg_match("/cdi/i", $string)) return 1;
	if (preg_match("/dur(.*?)e(.*?)ind(.*?)termin/i", $string)) return 1;
	if (preg_match("/cdd/i", $string)) return 2;
	if (preg_match("/dur(.*?)e(.*?)d(.*?)termin/i", $string)) return 2;
	if (preg_match("/ind(.*?)pendant/i", $string)) return 103;
	if (preg_match("/stag/i", $string)) return 104;
	if (preg_match("/interim/i", $string)) return 105;
	if (preg_match("/fonctionn/i", $string)) return 106;
	if (preg_match("/retrai/i", $string)) return 110;
	if (preg_match("/ch(.*?)meur/i", $string)) return 111;
	if (preg_match("/tudiant/i", $string)) return 112;
	if (preg_match("/rentier/i", $string)) return 113;
	if (preg_match("/foyer/i", $string)) return 114;
	if (preg_match("/intermi/i", $string)) return 115;
	if (preg_match("/inactif/i", $string)) return 115;
	if (preg_match("/emploi(.*?)service/i", $string)) return 117;
	return 1;
}
function profession_valide($nom_emprunteur,$profession_emprunteur,$nom_coemprunteur,$profession_coemprunteur){
	$profession_interdite=array(103,106,108,120,121);
	$value_profession_emprunteur=profession($profession_emprunteur);
	$value_profession_coemprunteur=103;
	if ($nom_coempruteur!=''){
		$value_profession_coemprunteur=profession($profession_coemprunteur);
	}
	$profession_valide_emprunteur=true;
	if (in_array($value_profession_emprunteur, $profession_interdite)) {
		$profession_valide_emprunteur=false;
	}
	$profession_valide_coemprunteur=true;
	if (in_array($value_profession_coemprunteur, $profession_interdite)) {
		$profession_valide_coemprunteur=false;
	}
	$profession_valide=true;
	if ($profession_valide_emprunteur==false && $profession_valide_coemprunteur==false){
		$profession_valide=false;
	}
	return $profession_valide;
}
function anciennete($string,$nature){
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
	return $date;
}
//---------------------------------------------------------------fin fonction--------------------------------------------------------------------
$t_post['provenance']='aff29';
$t_post['email']=$l['email'];
$t_post['civilite']=1; //valuer par defaut 1 Mr
$t_post['nom']=$l['e_nom'];
$t_post['prenom']=$l['e_prenom'];
$t_post['adresse']=$l['adresse'];
$t_post['pays_residence']='FR'; //valeur par d�faut
$t_post['code_postal']=$l['cp'];
$t_post['ville']=$l['ville'];
if($l['tel_fix']!=''){
	$t_post['tel1']=$l['tel_fix'];
	if($l['tel_gsm']!=''){
		$t_post['tel2']=$l['tel_gsm'];
	}
}
else{
	$t_post['tel1']=$l['tel_gsm'];
}
$t_post['coemprunteur']=2;

if ($l['c_nom']!=''){
	$t_post['coemprunteur']=1;
}
if ($l['c_revenus']!=''){
	$t_post['coemprunteur']=1;
}
if ($l['c_contrat']!=''){
	$t_post['coemprunteur']=1;
}
$t_post['situation_familiale']=situation_familiale($l['etat_civil']);
$tab_date_naissance_emprunteur=explode("-",$l['e_dob']);
$t_post['jour_naissance']=(int)$tab_date_naissance_emprunteur[2];
$t_post['mois_naissance']=(int)$tab_date_naissance_emprunteur[1];
$t_post['annee_naissance']=(int)$tab_date_naissance_emprunteur[0];
$t_post['pays_naissance']="FRANCE";
$t_post['cp_naissance']="49000";
$t_post['ville_naissance']="ANGERS";
$t_post['nationalite']="FR";
$t_post['nombre_enfants']=nb_enfant($l['nb_enf']);
$t_post['situation_immobiliere']=situation_immobiliere($l['logement']);
if($t_post['situation_immobiliere']==1) $t_post['mois_debut_proprietaire']=5;
if($t_post['situation_immobiliere']==1) $t_post['annee_debut_proprietaire']=2000;
if($t_post['situation_immobiliere']==1) $t_post['nombre_biens']=1;
if($t_post['situation_immobiliere']==1) $t_post['valeur_actuelle']=(int)$l['valeur_immo'];
if($t_post['situation_immobiliere']==2) $t_post['loyer']=(int)$l['loyer'];
$t_post['autre_remboursement']=2;
$t_post['autre_rac']=2;
$t_post['fichage_banque']=2;
$t_post['type_fichage_banque']=0;
$t_post['tresorerie']=(int)$l['tresorerie'];
$t_post['profession']=profession($l['e_profession']." ".$l['e_contrat']);
$t_post['type_contrat']=type_contrat($l['e_profession']." ".$l['e_contrat']);
$date_anciennete=anciennete($l['e_anciennete'],'emprunteur');
$t_post['mois_depuis']=$date_anciennete['mois'];
$t_post['annee_depuis']=$date_anciennete['annee'];
if ($t_post['type_contrat']==2){
	$t_post['mois_fin_contrat']=12;
	$t_post['annee_fin_contrat']=date('Y');
}
$t_post['revenus_mensuels']=(int)$l['e_revenus'];
$t_post['nombre_mois_revenus']=12;
// Autre revenus
$t_post['presence_autres_revenus']=2;

if (((int)$l['rev_pens_alim']+(int)$l['rev_apl']+(int)$l['rev_autre']+(int)$l['rev_fonciers'])>0){
	$t_post['presence_autres_revenus']=1;
	$t_post['allocations_familiales']=0;
	$t_post['allocations_logement']=(int)$l['rev_apl'];
	$t_post['pension_alimentaire']=(int)$l['rev_pens_alim'];
	$t_post['autres_revenus']=(int)$l['rev_autre']+(int)$l['rev_fonciers'];
}
$t_post['nb_ligne_credits']=2;
if ((int)$l['immo_crd']>0 && (int)$l['conso_crd']>0){
	$t_post['nb_ligne_credits']=3;
}
$count=0;
if ((int)$l['immo_crd']>0){
	$count++;
	$t_post['type_credit_'.$count]=3;
	$t_post['montant_credit_'.$count]=(int)$l['immo_crd'];
	$t_post['mensualite_credit_'.$count]=(int)$l['immo_mens'];
}
if ((int)$l['conso_crd']>0){
	//modification du 2014-11-22 21:30
	//______________________________________________________________________________________________________________________
	//version prod avant 2014-11-22 21:30
	/*
	$count++;
	$t_post['type_credit_'.$count]=6;
	//ajouter autre dettes ..
	$t_post['montant_credit_'.$count]=((int)$l['conso_crd']+ (int)$l['dettes_autres']);
	$t_post['mensualite_credit_'.$count]=(int)$l['conso_mens'];
	*/
	//________________________________________________________________________________________________________________________
	//calcul des montants des credits
	$montant_conso=((int)$l['conso_crd']+ (int)$l['dettes_autres']);
	$mensualite_conso=(int)$l['conso_mens'];
	$rand=rand(2,8);
	$montant1=$montant_conso*$rand*0.1;
	$montant1=round($montant1);
	$montant2=$montant_conso-$montant1;
	$mens1=$mensualite_conso*$rand*0.1;
	$mens1=round($mens1);
	$mens2=$mensualite_conso-$mens1;
	//_____________________________________________________________________________________________________________________________
	$count++;
	$t_post['type_credit_'.$count]=6;
	//ajouter autre dettes ..
	$t_post['montant_credit_'.$count]=$montant1;
	$t_post['mensualite_credit_'.$count]=$mens1;
	$count++;
	$t_post['type_credit_'.$count]=6;
	//ajouter autre dettes ..
	$t_post['montant_credit_'.$count]=$montant2;
	$t_post['mensualite_credit_'.$count]=$mens2;
	//_______________fin modification________________________________________________________________________________________________

}


if($t_post['coemprunteur']==1){
	$t_post['civilite_coemprunteur']=1;
	$t_post['nom_coemprunteur']=$l['c_nom'];
	$t_post['prenom_coemprunteur']=$l['c_prenom'];
	$tab_date_naissance_coemprunteur=explode("-",$l['c_dob']);
	$t_post['jour_naissance_coemprunteur']=(int)$tab_date_naissance_coemprunteur[2];
	$t_post['mois_naissance_coemprunteur']=(int)$tab_date_naissance_coemprunteur[1];
	$t_post['annee_naissance_coemprunteur']=(int)$tab_date_naissance_coemprunteur[0];
	$t_post['code_postal_naissance_coemprunteur']="49000";
	$t_post['ville_naissance_coemprunteur']="ANGERS";
	$t_post['nationalite_coemprunteur']="FR";
	$t_post['pays_naissance_coemprunteur']="FRANCE";
	$t_post['profession_coemprunteur']=profession($l['c_profession']." ".$l['c_contrat']);
	$t_post['type_contrat_coemprunteur']=type_contrat($l['c_profession']." ".$l['c_contrat']);
	$date_anciennete=anciennete($l['c_anciennete'],'coemprunteur');
	$t_post['mois_depuis_coemprunteur']=$date_anciennete['mois'];
	$t_post['annee_depuis_coemprunteur']=$date_anciennete['annee'];
	if ($t_post['type_contrat_coemprunteur']==2){
		$t_post['mois_fin_contrat_coemprunteur']=12;
		$t_post['annee_fin_contrat_coemprunteur']=date('Y');
	}
	$t_post['revenus_mensuels_coemprunteur']=(int)$l['c_revenus'];
	$t_post['nombre_mois_revenus_coemprunteur']=12;
}
$t_post['optin_solutiondevis']=0;
$t_post['optin_partenaire']=0;
$t_post['divers']="N";
foreach ($t_post as $key => $value){
	$t_post_string.="'".$key."' => ".$value."\n";
}
if ($log_solution_credit==true){
	$line=$t_post_string."\n\n";
	file_put_contents($file,$line,FILE_APPEND);
}
$c = curl_init();
curl_setopt($c, CURLOPT_URL, 'http://www.solutioncredit.com/affiliation/post/Check_Email.php?email='.$l['email']);
curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
curl_setopt($c, CURLOPT_HEADER, false);
$data = curl_exec($c);
$error_curl_mail=curl_errno($c);
curl_close($c);
unset($c);
echo "check email $data<br>";
$t_info='';
$t_status='';
if($data==='0') {
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, "http://www.solutioncredit.com/affiliation/post/post_in.php");
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $t_post);
	$data = curl_exec($ch);
	curl_close($ch);
	unset($ch);
	if ($log_solution_credit==true){
		$now_write=date('Y-m-d H:i:s');
		$line=$l['ident']." ".$l['email']." ".$now_write." curl_retour : ".$data."\n";
		file_put_contents($file,$line,FILE_APPEND);
	}
	if ($data!==false){
		$data=substr($data, 0, 1);
		if($data=='P'){
			$t_staus='ok';
			$t_info='OK';
		}
		if($data=='N'){
			$t_staus='ok';
			$t_info='refuse';
		}
	}
}
if($data==='1'){
	$t_staus='error';
	$t_info='doublon : '.$l['email'];
}
if (isset($db_rdc)){
	$t = array();
	$t['code_courtier'] = 'solutioncredit';
	$t['id_devis'] = $l['ident'];
	$t['email'] = $l['email'];
	$t['transmis_le'] = 'NOW';
	$t['status'] = $t_staus;
	$t['info'] = $t_info;
	$t['query'] = serialize($t_post);
	$t = queryInsertRow('leads_courtiers', $t);
	if ($log_solution_credit==true){
		$line=$t."\n\n";
		file_put_contents($file,$line,FILE_APPEND);
	}
	echo $t."<hr>";
	#debug($t, true);
	$db_rc->query($t);
	//mysqli_query($db_rdc, $t) or die($t."<br>".mysqli_error($db_rdc));
	unset($t);

}
?>
