<?php



# CMS :: security

defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


$make_export=true;
$sql_export="SELECT `id_courtier`
FROM `sc_leads_4sale`
LEFT JOIN `sc_stats_sales` ON  `sc_stats_sales`.`id_leads_4sale`= `sc_leads_4sale`.id
WHERE `exported` !='no' AND `sc_leads_4sale`.`ident`='".$l['ident']."'";
//echo $sql_export."<br>";
//echo "<br>";
$nb_courtier=0;
//$res_export= mysqli_query($db, $sql_export) or debug('#'.__line__.' '.mysqli_error($db), true);
while($r_export=$res_export->fetch()){ //fetch row
	//echo $r_export[0]."<br>";
	$nb_courtier++;
	//if($r_export[0]==12) $make_export=false;// on ne realise pas l'export si le lead a été envoyé à place_des_leads id_coutier=12 table sc_courtier
}
//echo $l['ident']." ".$nb_courtier."<br>";
if ($nb_courtier>3) $make_export=false;// on ne realise pas l'export si le lead a déja été envoyé à plus de 3 courtiers.
if ($make_export==true){
	$t_fields = array();
	//$t_fields['ed']='35441';
	//recuperation de la value de l'input name='securecode';
	$html = file_get_contents('http://www.centralfinances.fr/regroupement-credits-simulation-i/?src=pid-display&ed=35441');
	$result = preg_match('/value="(.*?)" name="securecode"/i', $html, $matches);
	$t_fields['securecode']=$matches[1];
	$t_fields['nom_vous'] = $l['e_nom'];
	$t_fields['prenom_vous'] = $l['e_prenom'];

	$date_naissance=explode('-',$l['e_dob']);
	$t_fields['jour_vous'] = $date_naissance[2];
	$t_fields['mois_vous'] = $date_naissance[1];
	$t_fields['annee_vous'] = $date_naissance[0];
	$t_fields['tel1'] =  $l['tel_gsm'];
	if ($t_fields['tel1']=='') $t_fields['tel1']=$l['tel_fix'];
	$t_fields['cp'] =  $l['cp'];

	$t_fields['mail'] =  $l['email'];
	//$t_fields['mail'] =  'a.dupebe@gmail.com';
	$t_fields['profession_vous']= "";
	$profession_contrat=$l['e_profession'].' '.$l['e_contrat'];

	if (preg_match("/employ/i", $profession_contrat)) $t_fields['profession_vous']="employe";
	else if (preg_match("/ouvrie/i", $profession_contrat)) $t_fields['profession_vous']= "ouvrier" ;
	else if (preg_match("/vrp/i", $profession_contrat)) $t_fields['profession_vous']= "vrp";
	else if (preg_match("/sentant/i", $profession_contrat)) $t_fields['profession_vous']= "representant";
	else if (preg_match("/rale/i", $profession_contrat)) $t_fields['profession_vous']= "independant";
	else if (preg_match("/ind(.*?)penda/i",$profession_contrat)) $t_fields['profession_vous']= "independant";
	else if (preg_match("/agricul/i", $profession_contrat)) $t_fields['profession_vous']= "agriculteur";
	else if (preg_match("/artisan/i", $profession_contrat)) $t_fields['profession_vous']= "artisan";
	else if (preg_match("/commer/i", $profession_contrat)) $t_fields['profession_vous']= "commercant";
	else if (preg_match("/polic/i", $profession_contrat)) $t_fields['profession_vous']= "policier";
	else if (preg_match("/gendar/i", $profession_contrat)) $t_fields['profession_vous']= "gendarme";
	else if (preg_match("/milita/i", $profession_contrat)) $t_fields['profession_vous']= "militaire";
	else if (preg_match("/insti/i", $profession_contrat)) $t_fields['profession_vous']= "instituteur";
	else if (preg_match("/prof/i", $profession_contrat)) $t_fields['profession_vous']= "professeur";
	else if (preg_match("/spital/i", $profession_contrat)) $t_fields['profession_vous']= "agent hospitalier";
	else if (preg_match("/dical/i", $profession_contrat)) $t_fields['profession_vous']= "medecin";
	else if (preg_match("/socia/i", $profession_contrat)) $t_fields['profession_vous']= "assitant social";
	else if (preg_match("/foncti/i", $profession_contrat)) $t_fields['profession_vous']= "fonctionnaire";
	else if (preg_match("/agen/i", $profession_contrat)) $t_fields['profession_vous']= "agent de maitrise";
	else if (preg_match("/interm/i", $profession_contrat)) $t_fields['profession_vous']= "interimaire";
	else if (preg_match("/cadre/i", $profession_contrat)) $t_fields['profession_vous']= "cadre";
	else if (preg_match("/nieur/i", $profession_contrat)) $t_fields['profession_vous']= "ingenieur" ;
	else if (preg_match("/g(.*?)rant/i", $profession_contrat)) $t_fields['profession_vous']= "gerant";
	else if (preg_match("/chef(.*?)prise/i", $profession_contrat)) $t_fields['profession_vous']= "chef d entreprise";
	else if (preg_match("/retrai/i", $profession_contrat)) $t_fields['profession_vous']= "retraite";
	else if (preg_match("/ch(.*?)meur/i", $profession_contrat)) $t_fields['profession_vous']= "chomeur";
	else if (preg_match("/tudiant/i", $profession_contrat)) $t_fields['profession_vous']= "etudiant";
	else if (preg_match("/foye/i", $profession_contrat)) $t_fields['profession_vous']= "mere au foyer";
	else if (preg_match("/rentier/i", $profession_contrat)) $t_fields['profession_vous']= "rentier";
	else if (preg_match("/intermi/i", $profession_contrat)) $t_fields['profession_vous']= "intermitant";
	else if (preg_match("/inactif/i", $profession_contrat)) $t_fields['profession_vous']= "inactif";
	else if (preg_match("/cdi/i",  $profession_contrat)) $t_fields['profession_vous']= "employe" ;
	else if (preg_match("/dur(.*?)e(.*?)ind(.*?)termin/i",  $profession_contrat)) $t_fields['profession_vous']= "employe" ;
	else if (preg_match("/cdd/i",  $profession_contrat)) $t_fields['profession_vous']= "employe";
	else if (preg_match("/dur(.*?)e(.*?)d(.*?)termin/i",  $profession_contrat)) $t_fields['profession_vous']= "employe";
	else if (preg_match("/ind(.*?)pendant/i",  $profession_contrat)) $t_fields['profession_vous']= "independant";
	else if (preg_match("/stag/i",  $profession_contrat)) $t_fields['profession_vous']= "stagiaire";
	else $t_fields['profession_vous']= "employe" ;


	/*
	<select name="anciennete_vous" class="select small" title="Ancienneté *">
	<option value="" selected="selected">Ancienneté *</option>
	<option value="- 1 an">- 1 an</option>
	<option value="1">1 an</option>
	<option value="2">2 ans</option>
	<option value="3">3 ans</option>
	<option value="4">4 ans</option>
	<option value="5">5 ans</option>
	<option value="6">6 ans</option>
	<option value="7">7 ans</option>
	<option value="8">8 ans</option>
	<option value="9">9 ans</option>
	<option value="10">10 ans</option>
	<option value="11">11 ans</option>
	<option value="12">12 ans</option>
	<option value="13">13 ans</option>
	<option value="14">14 ans</option>
	<option value="15">15 ans</option>
	<option value="16">16 ans</option>
	<option value="17">17 ans</option>
	<option value="18">18 ans</option>
	<option value="19">19 ans</option>
	<option value="20">20 ans</option>
	<option value="21">+ 20 ans</option>
	</select>
	*/

	$year=date('Y');
	if (preg_match('~\d{4}~',  $l['e_anciennete'], $matches)){
		$t_fields['anciennete_vous']=$year-$matches[0];
	}
	elseif ($l['e_anciennete']=='+10 ans'){
		$t_fields['anciennete_vous']='10';
	}
	elseif ($l['e_anciennete']=='+6ans'){
		$t_fields['anciennete_vous']='7';
	}
	elseif ($l['e_anciennete']=='-2ans'){
		$t_fields['anciennete_vous']='1';
	}
	elseif ($l['e_anciennete']=='-6ans'){
		$t_fields['anciennete_vous']='5';
	}
	elseif ($l['e_anciennete']=='0-2 ans'){
		$t_fields['anciennete_vous']='1';
	}
	elseif ($l['e_anciennete']=='2-5 ans'){
		$t_fields['anciennete_vous']='3';
	}
	elseif ($l['e_anciennete']=='5-10 ans'){
		$t_fields['anciennete_vous']='7';
	}
	elseif ($l['e_anciennete']=='5-10 ans'){
		$t_fields['anciennete_vous']='7';
	}
	elseif ($l['e_anciennete']=='-6 mois' || $l['e_anciennete']=='-6mois'){
		$t_fields['anciennete_vous']='- 1 an';
	}
	elseif (is_numeric($l['e_anciennete'])){
		$t_fields['anciennete_vous']=$l['e_anciennete'];
	}
	else $t_fields['anciennete_vous']='3';
	if($t_fields['anciennete_vous']>20) $t_fields['anciennete_vous']='21';
	if($t_fields['anciennete_vous']==0) $t_fields['anciennete_vous']='- 1 an';

	$type_revenu=array('e_revenus','c_revenus');//,'rev_fonciers','rev_caf','rev_apl','rev_pens_alim','rev_autre')

	for ($count_type_revenu=0;$count_type_revenu<count($type_revenu);$count_type_revenu++){
		$t_fields['revenus_vous']+=$l[$type_revenu[$count_type_revenu]];
	}
	$mens_conso=0;
	if ($l['conso_mens']!='') $mens_conso=(int)$l['conso_mens'];
	$mens_immo=0;
	if ($l['immo_mens']!='') $mens_immo=(int)$l['immo_mens'];
	$t_fields['mensualite'] = array($mens_conso,$mens_immo);
	$crd_conso=0;
	if ($l['conso_crd']!='') $crd_conso=(int)$l['conso_crd'];
	$crd_immo=0;
	if ($l['immo_crd']!='') $crd_immo=(int)$l['immo_crd'];
	$t_fields['crd'] = array($crd_conso,$crd_immo);
	$t_fields['type_credit'] = array('Prêts personnels','Crédit Immobilier');

	/*
	<select name="logement" id="logement" class="select " title="Type de logement *"
	onChange="selectLoyer(this);">
	<option value="" selected="selected">Type de logement *</option>
	<option value="locataire">Locataire</option>
	<option value="proprietaire">Propriétaire</option>
	<option value="hebergement_gratuit">Hébérgé gratuitement</option>
	</select>
	*/

	if (strpos($l['logement'], 'ocataire') !== false) {
		$t_fields['logement'] = 'locataire';
	}
	elseif (strpos($l['logement'], 'propri') !== false) {
		$t_fields['logement'] = 'proprietaire';
	}
	elseif (strpos($l['logement'], 'heberg') !== false or strpos($l['logement'], 'loge') !== false) {
		$t_fields['logement'] = 'hebergement_gratuit';
	}
	else {
		$t_fields['logement'] = 'proprietaire';
	}
	/*
	$t_fields['loyer'] = "";
	$t_fields['charges'] = "";
	*/
	if ($t_fileds['logement']=='locataire'){
		$t_fields['loyer'] = (int)$l['loyer'];
		$t_fields['charges'] = '30';
	}

	/*
	<select id="higher" name="situation" class="taille1">
	<option selected="selected" value="">Actuellement vous êtes *</option>
	<option value="001">C&eacute;libataire</option>
	<option value="002">Mari&eacute;(e)</option>
	<option value="003">Pacs&eacute;(e)</option>
	<option value="004">Veuf/Veuve</option>
	<option value="005">En union libre</option>
	<option value="006">S&eacute;par&eacute;(e)</option>
	<option value="007">Divorc&eacute;(e)</option>
	</select>
	*/

	if (strpos($l['etat_civil'], 'libataire') !== false){
		$t_fields['situation'] = '001';
	}
	elseif (strpos($l['etat_civil'], 'mari') !== false){
		$t_fields['situation'] = '002';
	}
	elseif (strpos($l['etat_civil'], 'pacs') !== false){
		$t_fields['situation'] = '003';
	}
	elseif (strpos($l['etat_civil'], 'veu') !== false){
		$t_fields['situation'] = '004';
	}
	elseif (strpos($l['etat_civil'], 'oncubin') !== false or strpos($l['etat_civil'], 'nion') !== false) {
		$t_fields['situation']  = '005';
	}
	elseif (strpos($l['etat_civil'], 'separe') !== false ){
		$t_fields['situation'] = '006';
	}
	elseif (strpos($l['etat_civil'], 'divorc') !== false){
		$t_fields['situation'] = '007';
	}
	elseif ($l['etat_civil'] == '' and $l['c_dob'] != ''){
		$t_fields['situation'] = '002';
	}
	else {
		$t_fields['situation'] = '001';
	}
	/*
	<select name="enfants" class="taille1">
	<option value="" selected="selected">Nombre d'enfant(s) à charge *</option>
	<option value="0 ">0</option>
	<option value="1">1</option>
	<option value="2">2</option>
	<option value="3">3</option>
	<option value="4">4</option>
	<option value="5">5 ou +</option>
	</select>
	*/

	$t_fields['enfants']="0 ";
	if ($l['nb_enfant']>0){
		$t_fields['enfants']=$l['nb_enfant'];
	}
	if ($t_fields['enfants']>5) $t_fields['enfants']=5;
	$t_fields['bdf']='non';
	//$t_fields['src'] ='pid-display';
	?>
	<!--<head>
	<script type='text/javascript' src='http://www.centralfinances.fr/wp-includes/js/jquery/jquery.js?ver=1.10.2'></script>
	<script type='text/javascript' src='http://www.centralfinances.fr/wp-includes/js/jquery/jquery-migrate.min.js?ver=1.2.1'></script>
	<script type='text/javascript' src='http://www.centralfinances.fr/wp-content/themes/centralfinances.fr/js/menu.js?ver=3.8.1'></script>
	<script type='text/javascript' src='http://www.centralfinances.fr/wp-content/themes/centralfinances.fr/js/placeholder.js?ver=3.8.1'></script>
</head>
<body>
<form method="post" id="formulaire_simulation" action="http://www.centralfinances.fr/regroupement-credits-simulation-i/?src=pid-display&ed=35441">
<h1>SIMULEZ GRATUITEMENT VOTRE <br />RACHAT DE CRÉDITS CI-DESSOUS</h1>
<div class="separator"></div>
<input type="text" name="nom_vous" title="Votre nom *" placeholder="Votre nom *" class="input small" value="<?php //echo $t_fields['nom_vous']; ?>" />
<input type="text" name="prenom_vous" title="Votre prénom *" placeholder="Votre prénom *" class="input small" value="<?php //echo $t_fields['prenom_vous']; ?>"/><br /> Né(e) le

<input name="jour_vous" id="jour_vous" value="<?php //echo $t_fields['jour_vous']; ?>" class="date" onkeyup="numberCheck(this);" onchange="checkJour(this,true);" onclick="select()" onfocus="select();" />
<input name="mois_vous" id="mois_vous" value="<?php //echo $t_fields['mois_vous']; ?>" class="date" onkeyup="numberCheck(this);" onchange="checkMois(this,true);" onclick="select()" onfocus="select();" />
<input name="annee_vous" id="annee_vous" value="<?php //echo $t_fields['annee_vous']; ?>" class="annee" onkeyup="numberCheck(this);" onchange="checkAnnee(this,true);" onclick="select()" onfocus="select();" /> <br />

<input type="text" name="tel1" title="Téléphone *" maxlength="14" placeholder="Téléphone *" class="input " value="<?php //echo $t_fields['tel1']; ?>" /><br />
<input type="text" name="cp" title="Code Postal *" placeholder="Code Postal *" class="input " maxlength="5" value="<?php //echo $t_fields['cp']; ?>" /><br />
<input type="text" name="mail" title="Adresse Mail *" placeholder="Adresse Mail *" class="input mail" value="<?php //echo $t_fields['mail']; ?>"  /><br />
<input type="text" name="profession_vous" title="Profession *" placeholder="Profession *" class="input " value="<?php //echo $t_fields['profession_vous']; ?>" /><br />
<input type="text" name="anciennete_vous" class="select small" title="Ancienneté *" value="<?php //echo $t_fields['anciennete_vous']; ?>" />
<input type="text" name="revenus_vous"  value="<?php //echo $t_fields['revenus_vous']; ?>"  title="Revenu (€/mois) *" placeholder="Revenu (€/mois) *" class="input number small" onkeyup="numberCheck(this);"/>
<div class="highlight">
<h3 class="vert">Vos crédits à la consommation</h3>
<input class="first" type="text"  value="<?php //echo $t_fields['mensualite'][0]; ?>"  name="mensualite[]" title="Total des mensualités (€/mois)" placeholder="Total des mensualités (€/mois)" class="input number" onkeyup="numberCheck(this);"/>
<br/>
<input type="text" name="crd[]"   value="<?php //echo $t_fields['crd'][0]; ?>" title="Cumul de tous vos crédits " placeholder="Capital restant dû (€)" class="input number" onkeyup="numberCheck(this);"/>
<br/>
<input type="hidden" value="Prêts personnels" name="type_credit[]" />

<h3 class="bleu">Vos crédits immobiliers</h3>
<input class="first" type="text"  value="<?php //echo $t_fields['mensualite'][1]; ?>"  name="mensualite[]" title="Total des mensualités (€/mois)" placeholder="Total des mensualités (€/mois)" class="input number" onkeyup="numberCheck(this);"/>
<br/>
<input type="text" name="crd[]"  value="<?php //echo $t_fields['crd'][1]; ?>"  title="Capital restant dû (€/mois)" placeholder="Capital restant dû (€)" class="input number" onkeyup="numberCheck(this);"/>
<br/>
<input type="hidden" value="Crédit Immobilier" name="type_credit[]" />
</div>
<input type="text" name="logement"  id="logement" class="select " title="Type de logement *" value="<?php //echo $t_fields['logement']; ?>" />

<br/>
<input type="text" name="loyer" title="Loyer hors charges" placeholder="Loyer hors charges*" class="input number small loyer-satellite" onkeyup="numberCheck(this);"/>
<input type="text" name="charges" title="Charge" placeholder="Charges *" class="input number small charges-satellite" onkeyup="numberCheck(this);"/>
<br/>
<input type="text" name="situation" class="taille1" value="<?php //echo $t_fields['situation']; ?>" />
<input type="text" name="enfants" class="taille1" value="<?php //echo $t_fields['enfants']; ?>" />
<input type="text" name="bdf" class="select small" title="Choisissez *" value="non" />
<div class="submit" onclick="checkAndSubmitSatelite();">
<p>
<span>VALIDER VOTRE SIMULATION</span>
</p>
</div>
<input type="hidden" name="src" id="input_src" />
<input type="hidden" value="<?php //echo $t_fields['securecode']; ?>" name="securecode" id="securecode"/>
</form>
</aside>
<script type="text/javascript" src="http://www.centralfinances.fr/wp-content/themes/centralfinances.fr/js/jquery-ui.min.js"></script>
<script type="text/javascript" src="http://www.centralfinances.fr/wp-content/themes/centralfinances.fr/js/simulation.js"></script>
<script type="text/javascript" src="http://www.centralfinances.fr/wp-content/themes/centralfinances.fr/js/modernizr.js"></script>-->


<?php
print_r($t_fields);
echo "<hr>";
$post_items="";
foreach ($t_fields as $key => $value){
	if (is_array($value)){
		//print_r($value);
		for ($i=0;$i<count($value);$i++){
			$post_items.="&".$key .'['.$i.']='.$value[$i];
		}
	}
	else $post_items.="&".$key . '=' . $value;
}
echo "<br>";
$query=http_build_query($t_fields);
//$post_string = implode ('&', $post_items);
//echo $post_string."<br>";
$link="http://www.centralfinances.fr/regroupement-credits-simulation-i/\?src=pid-display&ed=35441";
$link=$link."&".$query."<br>";
echo $link."<br>";
echo "<a href='$link'>link</a><br>";
/*print_r($t_fields);
$curl = curl_init();
*/
// L'url est celle de la page courante pour que le script s'appel lui même
//$url_formulaire="http://www.centralfinances.fr/regroupement-credits-simulation-i/\?src=pid-display&ed=35441";
$url_formulaire="http://tracking.publicidees.com/clic.php?promoid=60918&progid=2352&partid=35441";
	curl_setopt($curl, CURLOPT_URL, $url_formulaire);
	//curl_setopt($curl, CURLOPT_URL, 'http://www.centralfinances.fr/regroupement-credits-simulation-i/?ok=ok&src=pid&mail='.$t_fields['maili'].'&qt=1');
	curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.1.2) Gecko/20090729 Firefox/3.5.2 GTB5');
	// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
	// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
	curl_setopt($curl, CURLOPT_HEADER, true);
	//on indique de ne pas suivre les redirections;
	curl_setopt($curl, CURLOPT_FOLLOWLOCATION, false);
	// On indique à curl d'envoyer une requete post
	curl_setopt($curl, CURLOPT_POST, true);
	// On donne les paramêtre de la requete post
	curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($t_fields));
	// On execute la requete
	$curl_retour = curl_exec($curl);
	$curl_info = curl_getinfo($curl);
	$headers = substr($curl_retour, 0, $curl_info["header_size"]);
	preg_match("!\r\n(?:Location|URI): *(.*?) *\r\n!", $headers, $matches);
	$url = $matches[1];
	//echo $url."<br>";
	$curl_error = curl_error($curl);
	// On ferme la ressource
	$t_status='OK';
	if ($curl_error!='')$t_status='error';
	curl_close($curl);
	$info_curl = curl_getinfo($curl);
	print_r($info_curl)."<br>";
	unset($curl);
	echo "<pre>";
	echo $curl_retour;
	echo "</pre>";
	echo "<hr>";
	echo "curl error : $curl_error<hr>";


	/*
	unset($curl_retour, $curl_error);
	// link with v1
	if (isset($db_rdc)){
	$t = array();
	$t['code_courtier'] = 'central_finance';
	$t['id_devis'] = $l['ident'];
	$t['email'] = $l['email'];
	$t['transmis_le'] = 'NOW';
	$t['status'] = $t_status;
	$t['info'] = $t_info;
	$t['query'] = serialize($t_fields);
	$t = queryInsertRow('leads_courtiers', $t);
	mysqli_query($db_rdc, $t) or debug(mysqli_error($db_rdc), true);
	unset($t);
}
*/
// clean up
unset($t_info, $t_status);
// optimize
unset($t_fields);

}
// ~EOF~
/*
INSERT INTO `geditech`.`sc_stats_sales` (`id_courtier`, `id_filter`, `id_leads_4sale`, `email`, `tel_fix`, `tel_gsm`, `prix`, `datetime_sale`, `sale_mode`, `total_sales`, `exported`, `datetime_export`, `dispute`, `comments`, `_preview`) VALUES ( '19', '24', '8864', 'karinecharnelet@yahoo.fr','0499043823',NULL, '0.00', '2014-03-14 18:04:00', 'auto', '1', 'no', NULL, 'no', NULL, 'no')
*/
?>
</body>
</html>
