<?php
//echo "<div>";
$post_keys=array('Emp1_Civilite','Emp1_Nom','Emp1_NomJF','Emp1_Prenom','Emp1_Email','Emp1_Date_Naissance','Emp1_CP_Travail','Emp1_Dep_Naissance',
'Emp1_Pays_Naissance','Emp1_Banque','Emp1_Domaine_Activite','Emp1_CSP','Emp1_Type_Contrat','Emp1_Anciennete','Emp1_Nationalite','Emp1_Situation_Familiale',
'Emp1_Qual_Logement','E_Operation','Emp2_Civilite','Emp2_Nom','Emp2_NomJF','Emp2_Prenom','Emp2_Date_Naissance','Emp2_CP_Travail','Emp2_Dep_Naissance',
'Emp2_Pays_Naissance','Emp2_Domaine_Activite','Emp2_CSP','Emp2_Type_Contrat','Emp2_Anciennete','Emp2_Nationalite','E_Adresse','E_Code_Postal',
'E_Ville','E_Telephone_Domicile','E_Telephone_Pro','E_Telephone_Mobile','R_Salaire_1','R_Mois_Salaire_1','R_Prime_Annuelle_1','R_Salaire_2',
'R_Mois_Salaire_2','R_Prime_Annuelle_2','R_Allocations_Familiales','R_Revenus_Locatifs_Percus','R_Revenus_Autres','C_Loyer','C_Autres_Loyers',
'C_Pensions_Versees','C_Impayes_Immo','C_Impayes_Court_Terme','C_Credit_Type_1','C_Credit_Mensualite_1','C_Credit_Echeance_1','C_Credit_CRD_1',
'C_Credit_Racheter_1','C_Credit_Nature_Bien_1','C_Credit_Type_Residence_1','C_Credit_Valeur_Actuelle_1','C_Credit_Type_2','C_Credit_Mensualite_2',
'C_Credit_Echeance_2','C_Credit_CRD_2','C_Credit_Racheter_2','C_Credit_Nature_Bien_2','C_Credit_Type_Residence_2','C_Credit_Valeur_Actuelle_2','P_Tresorerie'
);
$t_fields=array();
for ($i=0;$i<count($post_keys);$i++){
	$t_fields[$post_keys[$i]]="";
}

//$t_fields['Emp1_Civilite']=1;
$t_fields['Emp1_Nom']=$l['e_nom'];
$t_fields['Emp1_Prenom']=$l['e_prenom'];
$t_fields['Emp1_Email']=$l['email'];
$t_fields['Emp1_Date_Naissance']=$l['e_dob'];

//14 : Agriculteur12 : Artisan4 : Cadre5 : Cadre superieur15 : Chef d'entreprise17 : Ch�mage13 : Commer�ant2 : Employ�
// 6 : Enseignant16 : Etudiant10 : Fonctionnaire3 : Ouvrier1 : Profession lib�rale8 : Retrait�9 : Salari� : Autre11 : Sans profession

//1 : CDI2 : CDI (essai)3 : CDD ou Interim4 : Secteur public6 : Intermittent du spectacle7 : Travailleur ind�pendant5 : Autre

//seul les cdi et les fonctionnaires passent le filtre
if (strpos($l['e_profession'].' '.$l['e_contrat'], 'cdi') !== false) {
	$t_fields['Emp1_CSP']='2';
	$t_fields['Emp1_Type_Contrat']='1';
}
elseif (strpos($l['e_profession'].' '.$l['e_contrat'], 'fonctionnaire') !== false) {
	$t_fields['Emp1_CSP']='10';
	$t_fields['Emp1_Type_Contrat']='1';
}
else {
	$t_fields['Emp1_CSP']='11';
	$t_fields['Emp1_Type_Contrat']='5';
}

$anciennete=trim($l['e_anciennete']);
$tab_mois['janv'] = "01";
$tab_mois['fevr'] = "02";
$tab_mois['mars'] = "03";
$tab_mois['avri'] = "04";
$tab_mois['avr.'] = "04";
$tab_mois['mai'] = "05";
$tab_mois['juin'] = "06";
$tab_mois['juil'] = "07";
$tab_mois['aout'] = "08";
$tab_mois['sept'] = "09";
$tab_mois['octo'] = "10";
$tab_mois['oct.'] = "10";
$tab_mois['nove'] = "11";
$tab_mois['nov.'] = "11";
$tab_mois['dece'] = "12";
$tab_mois['dec.'] = "12";
if(preg_match('~\d{4}~',$anciennete , $matches)){
	$annee_anciennete=$matches[0];
	$mois_code_lettre=substr($anciennete,0,4);
	$mois_code_lettre=trim($mois_code_lettre);// pour mai space
	$mois_anciennete=$tab_mois[$mois_code_lettre];
	$date_anciennete=$anne_anciennete."-".$mois_anciennete."-01";
	$time=strtotime('now');
	$time_anciennete=strtotime($date_anciennete);
	$diff=abs($time - $time_anciennete);
	$diff_mois=intval($diff/(60*60*24*30));
	$t_fields['Emp1_Anciennete']=$diff_mois;
}
elseif ($anciennete=='+10 ans'){
	$t_fields['Emp1_Anciennete']=120;
}
elseif ($anciennete=='+6ans'){
	$t_fields['Emp1_Anciennete']=84;
}
elseif ($anciennete=='-2ans'){
	$mois_anciennete=$mois_en_cours;
	$t_fields['Emp1_Anciennete']=22;
}
elseif ($anciennete=='-6ans'){
	$t_fields['Emp1_Anciennete']=60;
}
elseif ($anciennete=='0-2 ans'){
	$t_fields['Emp1_Anciennete']=12;
}
elseif ($anciennete=='2-5 ans'){
	$t_fields['Emp1_Anciennete']=36;
}
elseif ($anciennete=='5-10 ans'){
	$t_fields['Emp1_Anciennete']=84;
}
elseif ($anciennete=='-6 mois' || $anciennete=='-6mois'){
	$t_fields['Emp1_Anciennete']=5;
}
else{
	$t_fields['Emp1_Anciennete']=36;
}

//1 : C�libataire 2 : Mari�(e) contrat de mariage 3 : Mari�(e) communaut� de biens 4 : Concubin(e)/Vie maritale 5 : PACS 6 : Divorc�(e) 7 : S�par�(e) 8 : Veuf/Veuve
if (strpos($l['etat_civil'], 'libataire') !== false) {
	$l['etat_civil'] = '1';
}
elseif (strpos($l['etat_civil'], 'oncubin') !== false or strpos($l['etat_civil'], 'nion') !== false) {
	$l['etat_civil'] = '4';
}
elseif (strpos($l['etat_civil'], 'mari') !== false or strpos($l['etat_civil'], 'pacs') !== false) {
	$l['etat_civil'] = '3';
}
elseif (strpos($l['etat_civil'], 'separe') !== false or strpos($l['etat_civil'], 'divorc') !== false) {
	$l['etat_civil'] = '7';
}
elseif (strpos($l['etat_civil'], 'veu') !== false) {
	$l['etat_civil'] = '8';
}
elseif ($l['etat_civil'] == '' and $l['c_dob'] != '') {
	$l['etat_civil'] = '3';
}
else {
	$l['etat_civil'] = '1';
}

$t_fields['Emp1_Situation_Familiale']=$l['etat_civil'];

//1 : Propri�taire 2 : Locataire 3 : Log� par la famille 4 : Log� par l'employeur 5 : Log� par un tiers 6 : Acc�dant � la propri�t� 7 : Autre
if (strpos($l['logement'], 'ocataire') !== false) {
	$t_fields['Emp1_Qual_Logement'] = '2';
}
elseif (strpos($l['logement'], 'propri') !== false) {
	$t_fields['Emp1_Qual_Logement'] = '1';
}
elseif (strpos($l['logement'], 'heberg') !== false or strpos($l['logement'], 'loge') !== false) {
	$t_fields['Emp1_Qual_Logement'] = '3';
}
else {
	$t_fields['Emp1_Qual_Logement'] = '1';
}

//1 : seul(e) 2 : avec un coemprunteur
if ($l['c_nom']!='' || $l['c_revenus']!=0) $t_fields['E_Operation']=2;
else $t_fields['E_Operation']=1;

if ($t_fields['E_Operation']==2){
	//'Emp2_Nom','Emp2_Prenom','Emp2_Date_Naissance','Emp2_CSP','Emp2_Type_Contrat','Emp2_Anciennete'
	$t_fields['Emp2_Nom']=$l['c_nom'];
	if ($t_fields['Emp2_Nom']=="") $t_fields['Emp2_Nom']='coemprunteur';
	$t_fields['Emp2_Prenom']=$l['c_prenom'];
	if ($t_fields['Emp2_Prenom']=="") $t_fields['Emp2_Prenom']='prenomcoemp';
	$t_fields['Emp2_Date_Naissance']=$l['c_dob'];
	if ($t_fields['Emp2_Date_Naissance']=="") $t_fields['Emp2_Date_Naissance']='19700215';
	if ($l['c_revenus']!='') $t_fields['R_Salaire_2']=(int)$l['c_revenus'];
	$t_fields['R_Mois_Salaire_2']=12;

	//14 : Agriculteur12 : Artisan4 : Cadre5 : Cadre superieur15 : Chef d'entreprise17 : Ch�mage13 : Commer�ant2 : Employ�
	// 6 : Enseignant16 : Etudiant10 : Fonctionnaire3 : Ouvrier1 : Profession lib�rale8 : Retrait�9 : Salari� : Autre11 : Sans profession

	//1 : CDI2 : CDI (essai)3 : CDD ou Interim4 : Secteur public6 : Intermittent du spectacle7 : Travailleur ind�pendant5 : Autre

	//seul les cdi et les fonctionnaires passent le filtre
	if (strpos($l['c_profession'].' '.$l['c_contrat'], 'cdi') !== false) {
		$t_fields['Emp2_CSP']='2';
		$t_fields['Emp2_Type_Contrat']='1';
	}
	elseif (strpos($l['c_profession'].' '.$l['c_contrat'], 'fonctionnaire') !== false) {
		$t_fields['Emp2_CSP']='10';
		$t_fields['Emp2_Type_Contrat']='1';
	}
	else{
		$t_fields['Emp2_CSP']='11';
		$t_fields['Emp2_Type_Contrat']='5';
	}

	$anciennete=trim($l['c_anciennete']);
	$tab_mois['janv'] = "01";
	$tab_mois['fevr'] = "02";
	$tab_mois['mars'] = "03";
	$tab_mois['avri'] = "04";
	$tab_mois['avr.'] = "04";
	$tab_mois['mai'] = "05";
	$tab_mois['juin'] = "06";
	$tab_mois['juil'] = "07";
	$tab_mois['aout'] = "08";
	$tab_mois['sept'] = "09";
	$tab_mois['octo'] = "10";
	$tab_mois['oct.'] = "10";
	$tab_mois['nove'] = "11";
	$tab_mois['nov.'] = "11";
	$tab_mois['dece'] = "12";
	$tab_mois['dec.'] = "12";
	if(preg_match('~\d{4}~',$anciennete , $matches)){
		$annec_anciennete=$matches[0];
		$mois_codc_lettre=substr($anciennete,0,4);
		$mois_codc_lettre=trim($mois_codc_lettre);// pour mai space
		$mois_anciennete=$tab_mois[$mois_codc_lettre];
		$datc_anciennete=$annc_anciennete."-".$mois_anciennete."-01";
		$time=strtotime('now');
		$timc_anciennete=strtotime($datc_anciennete);
		$diff=abs($time - $timc_anciennete);
		$diff_mois=intval($diff/(60*60*24*30));
		$t_fields['Emp2_Anciennete']=$diff_mois;
	}
	elseif ($anciennete=='+10 ans'){
		$t_fields['Emp2_Anciennete']=120;
	}
	elseif ($anciennete=='+6ans'){
		$t_fields['Emp2_Anciennete']=84;
	}
	elseif ($anciennete=='-2ans'){
		$mois_anciennete=$mois_en_cours;
		$t_fields['Emp2_Anciennete']=22;
	}
	elseif ($anciennete=='-6ans'){
		$t_fields['Emp2_Anciennete']=60;
	}
	elseif ($anciennete=='0-2 ans'){
		$t_fields['Emp2_Anciennete']=12;
	}
	elseif ($anciennete=='2-5 ans'){
		$t_fields['Emp2_Anciennete']=36;
	}
	elseif ($anciennete=='5-10 ans'){
		$t_fields['Emp2_Anciennete']=84;
	}
	elseif ($anciennete=='-6 mois' || $anciennete=='-6mois'){
		$t_fields['Emp2_Anciennete']=5;
	}
	else{
		$t_fields['Emp2_Anciennete']=36;
	}
}
/*
else{
$t_fields['Emp2_Nom']='coemprunteur';
$t_fields['Emp2_Prenom']='prenomcoemp';
$t_fields['Emp2_Date_Naissance']='19700215';
$t_fields['Emp2_CSP']='4';
$t_fields['Emp2_Type_Contrat']='1';
$t_fields['R_Salaire_2']='3500';
$t_fields['R_Mois_Salaire_2']='13';
$t_fields['Emp2_Anciennete']='36';
}
*/
//'E_Code_Postal','E_Ville','E_Telephone_Domicile','E_Telephone_Mobile',
$t_fields['E_Adresse']=$l['adresse'];
$t_fields['E_Code_Postal']=$l['cp'];
$t_fields['E_Ville']=$l['ville'];
if (is_null($l['tel_gsm'])) $l['tel_gsm']="";
if (is_null($l['tel_fix'])) $l['tel_fix']="";
if (substr($l['tel_gsm'],0,3)=='+33') $l['tel_gsm']="0".substr($l['tel_gsm'],3);
if (substr($l['tel_fix'],0,3)=='+33') $l['tel_fix']="0".substr($l['tel_fix'],3);
$t_fields['E_Telephone_Domicile']=$l['tel_fix'];
$t_fields['E_Telephone_Mobile']=$l['tel_gsm'];


//'R_Salaire_1','R_Salaire_2','R_Allocations_Familiales','R_Revenus_Locatifs_Percus','R_Revenus_Autres',
//'rev_fonciers', 'rev_caf', 'rev_apl', 'rev_pens_alim', 'rev_autre'
if ($l['e_revenus']!='') $t_fields['R_Salaire_1']=(int)$l['e_revenus'];
$t_fields['R_Mois_Salaire_1']=12;
if ($l['rev_fonciers']!='') $t_fields['R_Revenus_Locatifs_Percus']=(int)$l['rev_fonciers'];
if ($l['rev_caf']!='') $t_fields['R_Allocations_Familiales']=(int)$l['rev_caf'];
if ($l['rev_apl']!='') $l['rev_apl']=(int)$l['rev_apl'];
else $l['rev_apl']=0;
if ($l['rev_pens_alim']!='') $l['rev_pens_alim']=(int)$l['rev_pens_alim'];
else $l['rev_pens_alim']=0;
if ($l['rev_autre']!='') $l['rev_autre']=(int)$l['rev_autre'];
else $l['rev_autre']=0;
$t_fields['R_Revenus_Autres']=$l['rev_apl']+$l['rev_pens_alim']+$l['rev_autre'];

if ($t_fields['Emp1_Qual_Logement'] != '1'){
	$t_fields['C_Loyer']=(int)$l['loyer'];
	if($t_fields['C_Loyer']==0) $t_fields['C_Loyer']=1;
}
//split credit conso
$rand=rand(20,80);
$mens1=$l['conso_mens']*$rand*0.01;
$mens1=round($mens1);
$mens2=$l['conso_mens']-$mens1;
$montant1=$l['conso_crd']*$rand*0.01;
$montant1=round($montant1);
$montant2=$l['conso_crd']-$montant1;

echo $montant1."<br>".$montant2;
//'C_Credit_Type_1','C_Credit_Mensualites_1','C_Credit_Echeance_1','C_Credit_CRD_1','C_Credit_Racheter_1','C_Credit_Valeur_Actuelle_1','C_Credit_Nature_Bien_1','C_Credit_Type_Residence_1'
if ($l['immo_crd']!=0){
	$t_fields['C_Credit_Type_1']=1;
	$t_fields['C_Credit_Mensualite_1']=$l['immo_mens'];
	//$t_fields['C_Credit_Echeance_1']='2020-12';
	$t_fields['C_Credit_CRD_1']=$l['immo_crd'];
	$t_fields['C_Credit_Racheter_1']=1;
	$t_fields['C_Credit_Valeur_Actuelle_1']=(int)$l['valeur_immo'];
	$t_fields['C_Credit_Nature_Bien_1']=1;
	$t_fields['C_Credit_Type_Residence_1']=1;
}
else{
	$t_fields['C_Credit_Type_1']=2;
	$t_fields['C_Credit_Mensualite_1']=$mens1;
	//$t_fields['C_Credit_Echeance_1']='2020-12';
	$t_fields['C_Credit_CRD_1']=$montant1;
	$t_fields['C_Credit_Racheter_1']=1;

	$t_fields['C_Credit_Type_2']=2;
	$t_fields['C_Credit_Mensualite_2']=$mens2;
	//$t_fields['C_Credit_Echeance_2']='2020-12';
	$t_fields['C_Credit_CRD_2']=$montant2;
	$t_fields['C_Credit_Racheter_2']=1;
}
if ($l['immo_crd']!=0 && $l['conso_crd']!=0){
	$t_fields['C_Credit_Type_2']=2;
	$t_fields['C_Credit_Mensualite_2']=$mens1;
	//$t_fields['C_Credit_Echeance_2']='2020-12';
	$t_fields['C_Credit_CRD_2']=$montant1;
	$t_fields['C_Credit_Racheter_2']=1;

	$t_fields['C_Credit_Type_3']=2;
	$t_fields['C_Credit_Mensualite_3']=$mens2;
	//$t_fields['C_Credit_Echeance_3']='2020-12';
	$t_fields['C_Credit_CRD_3']=$montant2;
	$t_fields['C_Credit_Racheter_3']=1;
}

$t_fields['P_Tresorerie']=(int)$l['tresorerie'];

//print_r($t_fields);




$t_fields['code']='S5IG4O';


$list_key=array();
$list_key_unique=array();
$matches=array();
$matches2=array();
$fields_test=array();
$fields="";

$content="&code=S5IG4O&Emp1_Civilite=1&Emp1_Nom=HAGOS&Emp1_Prenom=Abeba&Emp1_Email=abeba.hagos@panoranet.com&E_Adresse=89+RUE+REAUMUR&E_Code_Postal=75002&E_Ville=PARIS&E_Telephone_Domicile=0144556666&E_Telephone_Mobile=0622332233&E_Telephone_Professionnel=&Emp1_Date_Naissance=19700120&Emp2_Civilite=2&Emp2_Nom=coemprunteur&Emp2_Prenom=prenomcoemp&Emp2_Date_Naissance=19700215&Emp2_CSP=4&Emp2_Type_Contrat=1&R_Salaire_2=3500&R_Mois_Salaire_2=13&Emp2_Anciennete=36&C_Credit_Nature_Bien_1=1&C_Credit_Type_Residence_1=1&C_Credit_Valeur_Actuelle_1=150000&C_Credit_Mensualite_1=500&C_Credit_CRD_1=15000&C_Credit_Type_1=1&C_Credit_Racheter_1=1&C_Credit_Nature_Bien_2=&C_Credit_Type_Residence_2=&C_Credit_Valeur_Actuelle_2=&C_Credit_Mensualite_2=100&C_Credit_CRD_2=1500&C_Credit_Type_2=4&C_Credit_Racheter_2=1&C_Credit_Nature_Bien_3=&C_Credit_Type_Residence_3=&C_Credit_Valeur_Actuelle_3=&C_Credit_Mensualite_3=250&C_Credit_CRD_3=4500&C_Credit_Type_3=2&C_Credit_Racheter_3=1&R_Salaire_1=4500&R_Mois_Salaire_1=12&R_Revenus_Autres=&R_Allocations_Familiales=&C_Loyer=&R_Revenus_Locatifs_Percus=&C_Pensions_Versees=100&Emp1_CSP=10&Emp1_Type_Contrat=1&Emp1_Anciennete=24&Emp1_Situation_Familiale=2&Emp1_Qual_Logement=1&E_Operation=1&P_Tresorerie=2000";
preg_match_all('/&(.*?)=/', $content, $matches);
preg_match_all('/=(.*?)&/', $content, $matches2);


foreach($t_fields as $key => $value){
	$list_key[]=$key;
}
for ($i=0;$i<count($matches[1]);$i++)
$fields_test[$matches[1][$i]]=$matches2[1][$i];
ksort($fields_test);
foreach ($fields_test as $key =>$value){
	$list_key[]=$key;
}
$list_key=array_unique($list_key);
foreach ($list_key as $key => $value)
$list_key_unique[]=$value;

sort($list_key_unique);

echo "<table BORDER=1>";
echo "<tr><td>champs</td><td>donnee envoyees</td><td>donnee test</td></tr>";
for ($i=0;$i<count($list_key_unique);$i++){
	$key=$list_key_unique[$i];
	echo "<tr><td>".$key."</td><td>".$t_fields[$key]."</td><td>".$fields_test[$key]."</td></tr>";
}
echo "</table>";

foreach ($t_fields as $key => $value) $fields.= $key."=".$value."&";
$fields=substr($fields,0,-1);
//$fields=str_replace(' ','+',$fields);
//$fields=str_replace('-','',$fields);

$t_status = 'error';
$t_info = 'ko';
$curl_retour="";
$curl_error="";

$url='http://www.panoranet.com/rachat-credit/blanc/leads_cr.php';
//$url='http://www.panoranet.com.panoranet-back-pub.panoranet.lbn.fr/rachat-credit/blanc/leads_cr.php';


echo "<br><br>";
echo $url.'?'.$fields;
echo "<br><br>";


$curl = curl_init();
// L'url est celle de la page courante pour que le script s'appel lui m�me
curl_setopt($curl, CURLOPT_URL,$url);
// On indique � curl de nous retourner le contenu de la requ�te plut�t que de l'afficher
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
// On indique � curl de ne pas retourner les headers http de la r�ponse dans la chaine de retour
curl_setopt($curl, CURLOPT_HEADER, false);
// On indique � curl d'envoyer une requete post
curl_setopt($curl, CURLOPT_POST, true);
// On donne les param�tre de la requete post
curl_setopt($curl, CURLOPT_POSTFIELDS, $fields);
// On execute la requete
$curl_retour = curl_exec($curl);
$curl_error = curl_error($curl);
// On ferme la ressource
curl_close($curl);
unset($curl);
/*
echo "<br>";
echo $curl_retour;
*/
if ($curl_retour==1){
	$t_status='ok';
	$t_info='ok';
}
else{
	//$l_error[]=$curl_retour." ".$curl_error;
	$t_status='error';
	$t_info='curl retour : '.$curl_retour.' curl error : '.$curl_error;
}
/*
echo $cul_error."<br>";
echo "<hr><hr>";
*/

// debug
debug($curl_retour);
debug($curl_error);



// link with v1
if (isset($db_sp)){
	$t = array();
	$t['code_courtier'] = 'panoranet';
	$t['id_devis'] = $l['ident'];
	$t['email'] = $l['email'];
	$t['transmis_le'] = 'NOW';
	$t['status'] = $t_status;
	$t['info'] = $t_info;
	$t['query'] = serialize($t_fields);
	$t = queryInsertRow('leads_courtiers', $t);
	//echo $t."<hr>";
	#debug($t, true);
	$db_sp->query($t);
	unset($t);
}

if ($curl_retour!=1 || $curl_error!=''){
	echo "<p style='color:red'>";
	if ($curl_error !='') echo "erreur curl rencontree : $curl_error<br>le leads $ident n a pas ete envoye</p>";
	if ($curl_error =='') echo "curl retour: $curl_retour<br>le leads $ident n a pas ete accepte";
	echo "</p>";
}
if ($curl_retour==1){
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

?>
