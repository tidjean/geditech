<?php

$log_solution_credit=true;
if ($log_solution_credit==true){
	$file = "log_webservice_solution_credit.txt";
	$now_lancement=date('Y-m-d H:i:s');
	$line="lancement du script : ".$now_lancement."\n";
	file_put_contents($file,$line,FILE_APPEND);
}


$t_post = array();
$t_post['lieuNais']='';
$t_post['provenance']='aff29';
$t_post['email']=$l['email'];
$t_post['civilite']=1; //valuer par defaut 1 Mr
$t_post['nom']=$l['e_nom'];
$t_post['nom_jf']='';
$t_post['prenom']=$l['e_prenom'];
$t_post['adresse']=$l['adresse'];
$t_post['adresse2']='';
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
$t_post['situation_familiale']=situation_familiale_solution_credit($l['etat_civil']);
$tab_date_naissance_emprunteur=explode("-",$l['e_dob']);
$t_post['jour_naissance']=(int)$tab_date_naissance_emprunteur[2];
$t_post['mois_naissance']=(int)$tab_date_naissance_emprunteur[1];
$t_post['annee_naissance']=(int)$tab_date_naissance_emprunteur[0];
$t_post['pays_naissance']="FRANCE";
$t_post['cp_naissance']="49000";
$t_post['ville_naissance']="ANGERS";
$t_post['nationalite']="FR";
$t_post['nombre_enfants']=nb_enfant_solution_credit($l['nb_enf']);
$t_post['situation_immobiliere']=situation_immobiliere_solution_credit($l['logement']);
$t_post['mois_debut_proprietaire']=5; // Vu avec Marc 23/11/2016 - concerne aussi les locations
$t_post['annee_debut_proprietaire']=2000; // Vu avec Marc 23/11/2016 non alimentable - concerne aussi les locations
if($t_post['situation_immobiliere']==1) $t_post['nombre_biens']=1;
if($t_post['situation_immobiliere']==1) $t_post['valeur_actuelle']=(int)$l['valeur_immo'];
if($t_post['situation_immobiliere']==2 || $t_post['situation_immobiliere']==6) $t_post['loyer']=(int)$l['loyer'];
$t_post['autre_remboursement']=2;
$t_post['autre_rac']=2;
$t_post['fichage_banque']=2;
$t_post['type_fichage_banque']=0;
$t_post['tresorerie']=(int)$l['tresorerie'];
$t_post['profession']=profession_solution_credit($l['e_profession']." ".$l['e_contrat']);
$t_post['type_contrat']=type_contrat_solution_credit($l['e_profession']." ".$l['e_contrat']);
$date_anciennete=anciennete_solution_credit($l['e_anciennete'],'emprunteur');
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
	$rand=rand(3,8);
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
	$t_post['pays_naissance_coemprunteur']="FR";
	$t_post['profession_coemprunteur']=profession_solution_credit($l['c_profession']." ".$l['c_contrat']);
	$t_post['type_contrat_coemprunteur']=type_contrat_solution_credit($l['c_profession']." ".$l['c_contrat']);
	$date_anciennete=anciennete_solution_credit($l['c_anciennete'],'coemprunteur');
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
//http://www.solutioncredit.com/affiliation/post/Check_Email.php?email=
$c = curl_init();
curl_setopt($c, CURLOPT_URL, 'http://www.solutioncredit.com/affiliation/post/check_doublon.php?email='.$l['email']);
curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
curl_setopt($c, CURLOPT_HEADER, false);
$data = curl_exec($c);
$error_curl_mail=curl_error($c);
curl_close($c);
unset($c);
//echo "check email $data<br>";

$t_info='';
$t_status='';

$data = (int) $data;
//echo $data;

if($data==0) {
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, "http://www.solutioncredit.com/affiliation/post/post_in.php");
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $t_post);
	$data = curl_exec($ch);
	echo $data."<br>--";
	curl_close($ch);
	unset($ch);
	if ($log_solution_credit==true){
		$now_write=date('Y-m-d H:i:s');
		$line=$l['ident']." ".$l['email']." ".$now_write." $data : ".$data."\n";
		file_put_contents($file,$line,FILE_APPEND);
	}
	if ($data!==false){
		$data=substr($data, 0, 1);
		if($data=='P'){
			$t_status='ok';
			$t_info='OK';
		}
		if($data=='N'){
			$t_status='ok';
			$t_info='refuse';
		}
	}
}
if($data=='1'){
	$t_status ='error';
	$t_info='doublon : '.$l['email'];
}
echo "status : ".$t_status." info :".$t_info."<br>";

if(0){
	echo '<pre>';
	print_r($t_post);
	echo '</pre>';
	echo "<hr>";
	echo serialize($t_post);
	echo "<hr><hr>";
}

if (isset($db_sp)){

	$t = array();
	$t['code_courtier'] = 'solutioncredit';
	$t['id_devis'] = $l['ident'];
	$t['email'] = $l['email'];
	$t['transmis_le'] = 'NOW';
	$t['status'] = $t_status;
	$t['info'] = $t_info;
	$t['query'] = serialize($t_post);
	$t = queryInsertRow('leads_courtiers', $t);
    
	if ($log_solution_credit==true){
		$line=$t."\n\n";
		file_put_contents($file,$line,FILE_APPEND);
	}
    
	//echo $t."<hr>";
	#debug($t, true);
	$db_sp->query($t);
    
	//mysqli_query($db_rdc, $t) or die($t."<br>".mysqli_error($db_rdc));
	unset($t);
}
unset($t_post);
?>
