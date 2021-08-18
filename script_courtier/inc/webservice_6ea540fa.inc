<?php
$post_keys=array('partner_key','statut_logement','immo_mensualite','immo_capital','conso_mensualite','conso_capital',
'interdit','impayes','rachat_passe','tresorerie','valeur_immo','co_emprunt','civilite','nom','prenom','mail','fixe',
'mobile','bureau','adresse','cp','ville','date_naissance','situation_famille','nb_foyer','contrat','anciennete','revenus',
'nb_revenus','revenus_plus_1','revenus_plus_2','charges_1','charges_2','civilite_co','nom_co','prenom_co','date_naissance_co',
'situation_famille_co','contrat_co','anciennete_co','revenus_co','nb_revenus_co');
for ($i=0;$i<count($post_keys);$i++){
	$t_fields[$post_keys[$i]]="";
}

$t_fields['partner_key']='fa4334c04447076c1aa1b679775d9a4ac9ac12ef';


//_____________________________________________________________________________________________________________________________________
//statut_logement
//1 : Locataire, 2 : Propri�taire, 3 : H�berg� � titre gratuit
if (strpos($l['logement'], 'ocataire') !== false) {
	$t_fields['statut_logement'] ='1';
}
elseif (strpos($l['logement'], 'propri') !== false) {
	$t_fields['statut_logement'] = '2';
}
elseif (strpos($l['logement'], 'heberg') !== false or strpos($l['logement'], 'loge') !== false) {
	$t_fields['statut_logement'] = '3';
}
else {
	$t_fields['statut_logement'] = '1';
}
//echo "1 : Locataire, 2 : Propri�taire, 3 : H�berg� � titre gratuit<br>";
//echo "statut_logement : ".$l['logement']." | ".$t_fields['statut_logement']."<br>";
//_____________________________________________________________________________________________________________________________________
//immo_mensualite
if ($l['immo_mens']!='') $t_fields['immo_mensualite']=(int)$l['immo_mens'];
//echo "immo_mensualite : ".$l['immo_mens']." | ".$t_fields['immo_mensualite']."<br>";
//_____________________________________________________________________________________________________________________________________
//immo_capital
if ($l['immo_crd']!='') $t_fields['immo_capital']=(int)$l['immo_crd'];
//echo "immo_capital : ".$l['immo_crd']." | ".$t_fields['immo_capital']."<br>";
//_____________________________________________________________________________________________________________________________________
//conso_mensualite
if ($l['conso_mens']!='') $t_fields['conso_mensualite']=(int)$l['conso_mens'];
//echo "conso_mensualite : ".$l['conso_mens']." | ".$t_fields['conso_mensualite']."<br>";
//_____________________________________________________________________________________________________________________________________
//conso_capital
if ($l['conso_crd']!='') $t_fields['conso_capital']=(int)$l['conso_crd'];
//echo "conso_capital : ".$l['conso_crd']." | ".$t_fields['conso_capital']."<br>";
//_____________________________________________________________________________________________________________________________________
//interdit
//0 : Non, 1 : Oui
if ($l['ib']=='yes') $t_fields['interdit']=1;
else $t_fields['interdit']=0;
//echo "0 : Non, 1 : Oui<br>";
//echo "interdit : ".$l['ib']." | ".$t_fields['interdit']."<br>";
//_____________________________________________________________________________________________________________________________________
//impayes
//0 : Non, 1 : Oui
if ($l['ficp']=='yes') $t_fields['impayes']=1;
else $t_fields['impayes']=0;
//echo "0 : Non, 1 : Oui<br>";
//echo "impayes : ".$l['ficp']." | ".$t_fields['impayes']."<br>";
//_____________________________________________________________________________________________________________________________________
//rachat_passe
//0 : Non, 1 : Oui
if ($l['rac_effectue']=='yes') $t_fields['rachat_passe']=1;
else $t_fields['rachat_passe']=0;
//echo "0 : Non, 1 : Oui<br>";
//echo "rachat_passe : ".$l['rac_effectue']." | ".$t_fields['rachat_passe']."<br>";
//_____________________________________________________________________________________________________________________________________
//tresorerie
if ($l['tresorerie']!='') $t_fields['tresorerie']=(int)$l['tresorerie'];
//echo "tresorerie : ".$l['tresorerie']." | ".$t_fields['tresorerie']."<br>";
//_____________________________________________________________________________________________________________________________________
//valeur_immo
if ($l['valeur_immo']!='') $t_fields['valeur_immo']=(int)$l['valeur_immo'];
//echo "valeur_immo : ".$l['valeur_immo']." | ".$t_fields['valeur_immo']."<br>";
//_____________________________________________________________________________________________________________________________________
//co_emprunt
//0 : Non, 1 : Oui
if ($l['c_nom']!='' || $l['c_revenus']!=0) $t_fields['co_emprunt']=1;
else $t_fields['co_emprunt']=0;
//echo "0 : Non, 1 : Oui<br>";
//echo "co_emprunt : ".$l['c_nom']." ".$l['c_revenus']." | ".$t_fields['co_emprunt']."<br>";
//_____________________________________________________________________________________________________________________________________
//civilite
//mme, mlle, m
//----------------valeur par defaut-------------------//
$t_fields['civilite']='m';
//echo "civilite non present ".$t_fields['civilite']."<br>";
//_____________________________________________________________________________________________________________________________________
//nom
$t_fields['nom']=$l['e_nom'];
//echo "nom : ".$l['e_nom']." | ".$t_fields['nom']."<br>";
//_____________________________________________________________________________________________________________________________________
//prenom
$t_fields['prenom']=$l['e_prenom'];
//echo "prenom : ".$l['e_prenom']." | ".$t_fields['prenom']."<br>";
//_____________________________________________________________________________________________________________________________________
//mail
$t_fields['mail']=$l['email'];
//echo "mail : ".$l['email']." | ".$t_fields['mail']."<br>";
//_____________________________________________________________________________________________________________________________________
//fixe
if ($l['tel_fix']!='') $t_fields['fixe']=$l['tel_fix'];
//echo "fixe : ".$l['tel_fix']." | ".$t_fields['fixe']."<br>";
//_____________________________________________________________________________________________________________________________________
//mobile
if ($l['tel_gsm']!='') $t_fields['mobile']=$l['tel_gsm'];
//echo "mobile : ".$l['tel_gsm']." | ".$t_fields['mobile']."<br>";
//_____________________________________________________________________________________________________________________________________
//bureau
//-----------------------------------absent base non obligatoire --------------------//
//echo "bureau : absent ".$t_fields['bureau']."<br>";
//_____________________________________________________________________________________________________________________________________
//adresse
$t_fields['adresse']=$l['adresse'];
//echo "adresse : ".$l['adresse']." | ".$t_fields['adresse']."<br>";
//_____________________________________________________________________________________________________________________________________
//cp
$t_fields['cp']=$l['cp'];
//echo "cp : ".$l['cp']." | ".$t_fields['cp']."<br>";
//_____________________________________________________________________________________________________________________________________
//ville
$t_fields['ville']=$l['ville'];
//echo "ville : ".$l['ville']." | ".$t_fields['ville']."<br>";
//_____________________________________________________________________________________________________________________________________
//date_naissance
//dd.mm.yyyy
if ($l['e_dob']!=''){
	$tab_dob=explode("-",$l['e_dob']);
	$t_fields['date_naissance']=$tab_dob[2].".".$tab_dob[1].".".$tab_dob[0];
}
else{
	//----------------valeur par defaut-------------------//
	$t_fields['date_naissance']="01.01.1950";
}
//echo "date_naissance : ".$l['e_dob']." | ".$t_fields['date_naissance']." valeur par defaut : 01.01.1950<br>";
//_____________________________________________________________________________________________________________________________________
//situation_famille
//1 : C�libataire, 2 : Mari�(e), 3 : En concubinage, 4 : PACS, 5 : Divorc�(e), 6 : S�par�(e), 7 : Veuf/veuve
if (strpos($l['etat_civil'], 'libataire') !== false){
	$t_fields['situation_famille'] = '1';
}
elseif (strpos($l['etat_civil'], 'mari') !== false){
	$t_fields['situation_famille'] = '2';
}
elseif (strpos($l['etat_civil'], 'oncubin') !== false or strpos($l['etat_civil'], 'nion') !== false) {
	$t_fields['situation_famille']  = '3';
}
elseif (strpos($l['etat_civil'], 'pacs') !== false){
	$t_fields['situation_famille'] = '4';
}
elseif (strpos($l['etat_civil'], 'divorc') !== false){
	$t_fields['situation_famille'] = '5';
}
elseif (strpos($l['etat_civil'], 'separe') !== false ){
	$t_fields['situation_famille'] = '6';
}
elseif (strpos($l['etat_civil'], 'veu') !== false){
	$t_fields['situation_famille'] = '7';
}
elseif ($l['etat_civil'] == '' and $l['c_dob'] != ''){
	$t_fields['situation_famille'] = '2';
}
else {
	$t_fields['situation_famille'] = '1';
}

//echo "1 : C�libataire, 2 : Mari�(e), 3 : En concubinage, 4 : PACS, 5 : Divorc�(e), 6 : S�par�(e), 7 : Veuf/veuve<br>";
//echo "situation_famille : ".$l['etat_civil']." | ".$t_fields['situation_famille']."<br>";
//_____________________________________________________________________________________________________________________________________
//nb_foyer
if ($l['nb_enf']!='') $t_fields['nb_foyer']=(int)$l['nb_enf'];
//echo "nb_foyer : ".$l['nb_enf']." | ".$t_fields['nb_foyer']."<br>";
//_____________________________________________________________________________________________________________________________________
//contrat
//0: "Aucun", 1 : "CDI", 2 : "CDD", 3 : "Int�rim", 4 : "Secteur public", 5 : "Travailleur ind�pendant", 6 : "Autre"
$profession_contrat=$l['e_profession'].' '.$l['e_contrat'];
if (strpos($profession_contrat, 'cdi') !== false) {
	$t_fields['contrat'] = '1';
}
elseif (strpos($profession_contrat, 'cdd') !== false) {
	$t_fields['contrat'] = '2';
}
elseif (strpos($profession_contrat, 'rim') !== false) {
	$t_fields['contrat'] = '3';
}
elseif (strpos($profession_contrat, 'fonctionnaire') !== false || strpos($profession_contrat, 'public') !== false ) {
	$t_fields['contrat'] = '4';
}
elseif (strpos($profession_contrat, 'travailleur') !== false || strpos($profession_contrat, 'independant') !== false || strpos($profession_contrat, 'chef') !== false) {
	$t_fields['contrat'] = '5';
}
elseif (strpos($profession_contrat, 'retrait') !== false) {
	$t_fields['contrat'] = '6';
}
elseif (strpos($profession_contrat, 'rmi') !== false) {
	$t_fields['contrat'] = '6';
}
elseif (strpos($profession_contrat, 'autre') !== false) {
	$t_fields['contrat'] = '6';
}
else {
	$t_fields['contrat'] = '1';
}
//
//echo "0: Aucun, 1 : CDI, 2 : CDD, 3 : Int�rim, 4 : Secteur public, 5 : Travailleur ind�pendant, 6 : Autre<br>";
//echo "contrat : ".$l['e_profession']." ".$l['e_contrat']." | ".$t_fields['contrat']."<br>";
//_____________________________________________________________________________________________________________________________________
//anciennete
//dd.mm.yyyy
$jour_anciennete='01';
$annee_en_cours=date('Y');
$mois_en_cours=date('m');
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
	$t_fields['anciennete']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
}
elseif ($anciennete=='+10 ans'){
	$mois_anciennete=$mois_en_cours;
	$annee_anciennete=$annee_en_cours-10;
	$t_fields['anciennete']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
}
elseif ($anciennete=='+6ans'){
	$mois_anciennete=$mois_en_cours;
	$annee_anciennete=$annee_en_cours-8;
	$t_fields['anciennete']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
}
elseif ($anciennete=='-2ans'){
	$mois_anciennete=$mois_en_cours;
	$annee_anciennete=$annee_en_cours-2;
	$t_fields['anciennete']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
}
elseif ($anciennete=='-6ans'){
	$mois_anciennete=$mois_en_cours;
	$annee_anciennete=$annee_en_cours-5;
	$t_fields['anciennete']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
}
elseif ($anciennete=='0-2 ans'){
	$mois_anciennete=$mois_en_cours;
	$annee_anciennete=$annee_en_cours-1;
	$t_fields['anciennete']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
}
elseif ($anciennete=='2-5 ans'){
	$mois_anciennete=$mois_en_cours;
	$annee_anciennete=$annee_en_cours-4;
	$t_fields['anciennete']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
}
elseif ($anciennete=='5-10 ans'){
	$mois_anciennete=$mois_en_cours;
	$annee_anciennete=$annee_en_cours-7;
	$t_fields['anciennete']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
}

elseif ($anciennete=='-6 mois' || $anciennete=='-6mois'){
	$mois_annee_anciennete=date("m-Y", strtotime("-6 months"));
	$t_fields['anciennete']=$jour_anciennete.".".$mois_annee_anciennete;
}

else{
	$annee_anciennete=date('Y');
	$annee_anciennete=$annee_anciennete-3;
	$mois_anciennete=date('m');
	$t_fields['anciennete']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
}
//echo "anciennete : ".$l['e_anciennete']." | ".$t_fields['anciennete']."<br>";

//_____________________________________________________________________________________________________________________________________
//revenus
if ($l['e_revenus']!='') $t_fields['revenus']=(int)$l['e_revenus'];
//echo "revenus : ".$l['e_revenus']." | ".$t_fields['revenus']."<br>";
//_____________________________________________________________________________________________________________________________________
//nb_revenus
//-----------------------------------absent base non obligatoire --------------------//
//_____________________________________________________________________________________________________________________________________
//revenus_plus_1 Revenus locatifs
if ($l['rev_fonciers']!='') $t_fields['revenus_plus_1']=(int)$l['rev_fonciers'];
//echo "revenus_plus_1 Revenus locatifs : ".$l['rev_fonciers']." | ".$t_fields['revenus_plus_1']."<br>";
//_____________________________________________________________________________________________________________________________________
//revenus_plus_2 Autres revenus

$t_fields['revenus_plus_2']=0;
if ($l['rev_caf']!='') $t_fields['revenus_plus_2']+=(int)$l['rev_caf'];
if ($l['rev_apl']!='') $t_fields['revenus_plus_2']+=(int)$l['rev_apl'];
if ($l['rev_pens_alim']!='') $t_fields['revenus_plus_2']+=(int)$l['rev_pens_alim'];
if ($l['rev_autre']!='') $t_fields['revenus_plus_2']+=(int)$l['rev_autre'];
//echo "revenus_plus_2 Autres revenus : ".$l['rev_caf']." ".$l['rev_apl']." ".$l['rev_pens_alim']." ".$l['rev_autre']." | ".$t_fields['revenus_plus_2']."<br>";
//_____________________________________________________________________________________________________________________________________
//charges_1 Loyers
if ($l['loyer']!='') $t_fields['charges_1']=(int)$l['loyer'];
//echo "charges_1 Loyers : ".$l['loyer']." | ".$t_fields['charges_1']."<br>";
//_____________________________________________________________________________________________________________________________________
//charges_2 Autres charges
if ($l['dep_pens_alim']!='') $t_fields['charges_2']=(int)$l['dep_pens_alim'];
//echo "charges_2 Autres charges ".$l['dep_pens_alim']." | ".$t_fields['charges_2']."<br>";
if ($t_fields['co_emprunt']==1){
	//_____________________________________________________________________________________________________________________________________
	//civilite_co
	//-----------------------------------valeur par defaut--------------------//
	$t_fields['civilite_co']='m';
	//echo "civilite_co : valeur par defaut".$t_fields['civilite_co']."<br>";
	//_____________________________________________________________________________________________________________________________________
	//nom_co
	if ($l['c_nom']!='') $t_fields['nom_co']=$l['c_nom'];
	//echo "nom_co : ".$l['c_nom']." | ".$t_fields['nom_co']."<br>";
	//_____________________________________________________________________________________________________________________________________
	//prenom_co
	if ($l['c_prenom']!='') $t_fields['prenom_co']=$l['c_prenom'];
	//echo "prenom_co : ".$l['c_prenom']." | ".$t_fields['prenom_co']."<br>";
	//_____________________________________________________________________________________________________________________________________
	//date_naissance_co
	//dd.mm.yyyy
	if ($l['c_dob']!=''){
		$tab_dob=explode("-",$l['c_dob']);
		$t_fields['date_naissance_co']=$tab_dob[2].".".$tab_dob[1].".".$tab_dob[0];
	}
	else $t_fields['date_naissance_co']='01.01.1950';
	//echo "date_naissance_co : ".$l['c_dob']." | ".$t_fields['date_naissance_co']." valeur par defaut : 01.01.1950<br>";
	//_____________________________________________________________________________________________________________________________________
	//situation_famille_co
	//-----------------------------------absent base on prend la valeur de situation familliale car obligatoire--------------------//
	$t_fields['situation_famille_co'] = $t_fields['situation_famille'];
	//echo "1 : C�libataire, 2 : Mari�(e), 3 : En concubinage, 4 : PACS, 5 : Divorc�(e), 6 : S�par�(e), 7 : Veuf/veuve<br>";
	//echo "situation_famille_co : ".$l['etat_civil']." | ".$t_fields['situation_famille_co']."<br>";
	//_____________________________________________________________________________________________________________________________________
	//contrat_co
	$profession_contrat=$l['c_profession'].' '.$l['c_contrat'];
	if (strpos($profession_contrat, 'cdi') !== false) {
		$t_fields['contrat_co'] = '1';
	}
	elseif (strpos($profession_contrat_co, 'cdd') !== false) {
		$t_fields['contrat_co'] = '2';
	}
	elseif (strpos($profession_contrat_co, 'rim') !== false) {
		$t_fields['contrat_co'] = '3';
	}
	elseif (strpos($profession_contrat_co, 'fonctionnaire') !== false || strpos($profession_contrat_co, 'public') !== false ) {
		$t_fields['contrat_co'] = '4';
	}
	elseif (strpos($profession_contrat_co, 'travailleur') !== false || strpos($profession_contrat_co, 'independant') !== false || strpos($profession_contrat_co, 'chef') !== false) {
		$t_fields['contrat_co'] = '5';
	}
	elseif (strpos($profession_contrat_co, 'retrait') !== false) {
		$t_fields['contrat_co'] = '6';
	}
	elseif (strpos($profession_contrat_co, 'rmi') !== false) {
		$t_fields['contrat_co'] = '6';
	}
	elseif (strpos($profession_contrat_co, 'autre') !== false) {
		$t_fields['contrat_co'] = '6';
	}
	else {
		$t_fields['contrat_co'] = '6';
	}
	//echo "0: Aucun, 1 : CDI, 2 : CDD, 3 : Int�rim, 4 : Secteur public, 5 : Travailleur ind�pendant, 6 : Autre<br>";
	//echo "contrat_co : ".$l['c_profession']." ".$l['c_contrat']." | ".$t_fields['contrat_co']."<br>";
	//_____________________________________________________________________________________________________________________________________
	//anciennete_co
	$anciennete=trim($l['c_anciennete']);
	if (preg_match('~\d{4}~',$anciennete, $matches)){
		$annee_anciennete=$matches[0];
		$mois_code_lettre=substr($anciennete,0,4);
		$mois_code_lettre=trim($mois_code_lettre);// pour mai space
		$mois_anciennete=$tab_mois[$mois_code_lettre];
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
	}
	elseif ($anciennete=='+10 ans'){
		$mois_anciennete=$mois_en_cours;
		$annee_anciennete=$annee_en_cours-10;
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
	}
	elseif ($anciennete=='+6ans'){
		$mois_anciennete=$mois_en_cours;
		$annee_anciennete=$annee_en_cours-8;
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
	}
	elseif ($anciennete=='-2ans'){
		$mois_anciennete=$mois_en_cours;
		$annee_anciennete=$annee_en_cours-2;
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
	}
	elseif ($anciennete=='-6ans'){
		$mois_anciennete=$mois_en_cours;
		$annee_anciennete=$annee_en_cours-5;
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
	}
	elseif ($anciennete=='0-2 ans'){
		$mois_anciennete=$mois_en_cours;
		$annee_anciennete=$annee_en_cours-1;
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
	}
	elseif ($anciennete=='2-5 ans'){
		$mois_anciennete=$mois_en_cours;
		$annee_anciennete=$annee_en_cours-4;
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
	}
	elseif ($anciennete=='5-10 ans'){
		$mois_anciennete=$mois_en_cours;
		$annee_anciennete=$annee_en_cours-7;
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
	}
	elseif ($anciennete=='-6 mois' || $anciennete=='-6mois'){
		$mois_anne_anciennete=date('m-Y',strtotime("-6 month"));
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anne_anciennete;
	}
	else{
		//----------valeur par defaut--------------------//
		$annee_anciennete=date('Y');
		$annee_anciennete=$annee_anciennete-3;
		$mois_anciennete=date('m');
		$t_fields['anciennete_co']=$jour_anciennete.".".$mois_anciennete.".".$annee_anciennete;
	}
	//echo "anciennete_co : ".$l['c_anciennete']." | ".$t_fields['anciennete_co']."<br>";
	//_____________________________________________________________________________________________________________________________________
	//revenus_co
	if ($l['c_revenus']!='') $t_fields['revenus_co']=(int)$l['c_revenus'];
	//echo "revenus_co : ".$l['c_revenus']." | ".$t_fields['revenus_co']."<br>";
	//_____________________________________________________________________________________________________________________________________
	//nb_revenus_co
	//-----------------------------------absent base non obligatoire --------------------//
}

//echo "<div style='float:left;width:500px;border:1px solid blue;'>";
/*foreach ($l as $key => $value){
echo $key." : ".$value."<br>";
}*/
//echo "</div>";
//echo "<div style='float:left;width:500px;border:1px solid blue;'>";
/*foreach ($t_fields as $key => $value){
echo $key." : ".$value."<br>";
}*/
//echo "</div>";
//echo "<div style='clear:both'></div>";
//print_r($t_fields);


$t_status = 'ok';
$t_info = 'ok';
// Initialisation de la ressource curl
$curl = curl_init();
// L'url est celle de la page courante pour que le script s'appel lui m�mehttp://www.boursedescredits.com/crm/reception_flux/bdc_rac_ws.php
curl_setopt($curl, CURLOPT_URL, 'http://crm.boursedescredits.com/crm/reception_flux/bdc_rac_ws.php');
// On indique � curl de nous retourner le contenu de la requ�te plut�t que de l'afficher
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
// On indique � curl de ne pas retourner les headers http de la r�ponse dans la chaine de retour
curl_setopt($curl, CURLOPT_HEADER, false);
// On indique � curl d'envoyer une requete post
curl_setopt($curl, CURLOPT_POST, true);
// On donne les param�tre de la requete post
curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($t_fields));
// On execute la requete
$curl_retour = curl_exec($curl);
$curl_error = curl_error($curl);
// On ferme la ressource
curl_close($curl);
unset($curl);
//echo "curl retour ".$curl_retour."<hr>";
//echo "curl_error ".$curl_error."<hr>";

$findme   = 'success';
$pos = strpos($curl_retour, $findme);


if ($pos !== false) {
	$t_status = 'ok';
	$t_info = $curl_retour;
}
else {
	$t_status = 'error';
	$t_info = $curl_retour;
	//$l_error[]='error';
}
if($curl_retour === false){
	$l_error[]=$curl_error;
}




// debug
debug($curl_retour);
debug($curl_error);

// link with v1

if (isset($db_sp)){
	$t = array();
	$t['code_courtier'] = 'bdc_conso';
	//if ($t_fields['statut_logement']==2)  $t['code_courtier'] = 'boursedescredits';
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


// clean up
unset($curl_retour, $curl_error);
unset($t_info, $t_status);





// optimize

unset($t_fields);

//echo "<hr><hr>";

// ~EOF~
