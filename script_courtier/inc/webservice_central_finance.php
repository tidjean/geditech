<?php
//error_reporting(0);
/*$l=array(
"prix"=>  "15.00",
"ident"=>  "197597",
"e_nom"=>  "le moelle",
"e_prenom"=>  "patrice",
"e_dob"=>  "1979-06-27",
"e_profession"=>  "Contrat à durée indéterminée (CDI)",
"e_anciennete"=>  "",
"e_contrat"=>  "cdi",
"e_revenus"=>  "1600",
"c_nom"=>  "",
"c_prenom"=>  "",
"c_dob"=> "", "c_profession"=>  "applicateur",
"c_anciennete"=>  "",
"c_contrat"=>  "",
"c_revenus"=>  "",
"adresse"=>  "5 rue des ardoisiéres",
"cp"=>  "35660",
"ville"=>  "langon",
"tel_gsm"=>  "",
"tel_fix"=>  "0670322222",
"email"=>  "elena.lemoelle@bbox.fr",
"etat_civil"=>  "Marie",
"nb_enf"=>  "3",
"age_enf"=>  "3 - 6 -7",
"rev_fonciers"=>  "",
"rev_caf"=>  "",
"rev_apl"=>  "",
"rev_pens_alim"=>  "",
"rev_autre"=>  "1000",
"rev_autre_nature"=>  "",
"logement"=>  "Proprietaire",
"valeur_immo"=>  "170000",
"loyer"=>  "",
"dep_pens_alim"=>  "",
"immo_crd"=>  "135000",
"immo_mens"=>  "780",
"conso_crd"=>  "10000",
"conso_mens"=>  "216",
"dettes_banque"=>  "",
"dettes_autres"=>  "",
"dettes_nature"=>  "",
"tresorerie"=>  "",
"rac_effectue"=>  "",
"ficp"=>  "non",
"ib"=>  "Non",
"commentaires"=>  "renégocier prêt maison ( duré + montant )",
"date"=>  "2014-11-18",
"ip"=>  "89.83.160.109",
"site_provenance"=>  "13"
);
*/
function removeAccents($texte) {
	$texte = str_replace(
		array(
			'à', 'â', 'ä', 'á', 'ã', 'å',
			'î', 'ï', 'ì', 'í',
			'ô', 'ö', 'ò', 'ó', 'õ', 'ø',
			'ù', 'û', 'ü', 'ú',
			'é', 'è', 'ê', 'ë',
			'ç', 'ÿ', 'ñ',
			'À', 'Â', 'Ä', 'Á', 'Ã', 'Å',
			'Î', 'Ï', 'Ì', 'Í',
			'Ô', 'Ö', 'Ò', 'Ó', 'Õ', 'Ø',
			'Ù', 'Û', 'Ü', 'Ú',
			'É', 'È', 'Ê', 'Ë',
			'Ç', 'Ÿ', 'Ñ',
		),
		array(
			'a', 'a', 'a', 'a', 'a', 'a',
			'i', 'i', 'i', 'i',
			'o', 'o', 'o', 'o', 'o', 'o',
			'u', 'u', 'u', 'u',
			'e', 'e', 'e', 'e',
			'c', 'y', 'n',
			'A', 'A', 'A', 'A', 'A', 'A',
			'I', 'I', 'I', 'I',
			'O', 'O', 'O', 'O', 'O', 'O',
			'U', 'U', 'U', 'U',
			'E', 'E', 'E', 'E',
			'C', 'Y', 'N',
		),$texte);
		return $texte;
	}

	/*
	Ouvrier
	Cadre
	Chef entreprise
	Enseignant
	Etudiant
	Personne au foyer
	Fonctionnaire
	Profession libérale
	Professionnel de la Santé
	Retraité
	Demandeur emploi
	*/

	function profession($profession_contrat){
		if (preg_match("/employ/i", $profession_contrat)) $profession="Ouvrier";
		else if (preg_match("/ouvrie/i", $profession_contrat)) $profession= "ouvrier" ;
		else if (preg_match("/vrp/i", $profession_contrat)) $profession= "Cadre";
		else if (preg_match("/sentant/i", $profession_contrat)) $profession= "Cadre";
		else if (preg_match("/rale/i", $profession_contrat)) $profession= "Profession libérale";
		else if (preg_match("/ind(.*?)penda/i",$profession_contrat)) $profession= "Profession libérale";
		else if (preg_match("/agricul/i", $profession_contrat)) $profession= "Ouvrier";
		else if (preg_match("/artisan/i", $profession_contrat)) $profession= "Chef entreprise";
		else if (preg_match("/commer/i", $profession_contrat)) $profession= "Chef entreprise";
		else if (preg_match("/polic/i", $profession_contrat)) $profession= "Fonctionnaire";
		else if (preg_match("/gendar/i", $profession_contrat)) $profession= "Fonctionnaire";
		else if (preg_match("/milita/i", $profession_contrat)) $profession= "Fonctionnaire";
		else if (preg_match("/insti/i", $profession_contrat)) $profession= "Enseignant";
		else if (preg_match("/prof/i", $profession_contrat)) $profession= "Enseignant";
		else if (preg_match("/spital/i", $profession_contrat)) $profession= "Professionnel de la Santé";
		else if (preg_match("/dical/i", $profession_contrat)) $profession= "Professionnel de la Santé";
		else if (preg_match("/socia/i", $profession_contrat)) $profession= "Ouvrier";
		else if (preg_match("/foncti/i", $profession_contrat)) $profession= "Fonctionnaire";
		else if (preg_match("/agen/i", $profession_contrat)) $profession= "Ouvrier";
		else if (preg_match("/interm/i", $profession_contrat)) $profession= "Ouvrier";
		else if (preg_match("/cadre/i", $profession_contrat)) $profession= "Cadre";
		else if (preg_match("/nieur/i", $profession_contrat)) $profession= "Cadre" ;
		else if (preg_match("/g(.*?)rant/i", $profession_contrat)) $profession= "Profession libérale";
		else if (preg_match("/chef(.*?)prise/i", $profession_contrat)) $profession= "Profession libérale";
		else if (preg_match("/retrai/i", $profession_contrat)) $profession="Retraité";
		else if (preg_match("/ch(.*?)meur/i", $profession_contrat)) $profession= "Demandeur emploi";
		else if (preg_match("/tudiant/i", $profession_contrat)) $profession= "Etudiant";
		else if (preg_match("/foye/i", $profession_contrat)) $profession= "Demandeur emploi";
		else if (preg_match("/rentier/i", $profession_contrat)) $profession= "Demandeur emploi";
		else if (preg_match("/intermi/i", $profession_contrat)) $profession= "Ouvrier";
		else if (preg_match("/inactif/i", $profession_contrat)) $profession= "Demandeur emploi";
		else if (preg_match("/cdi/i",  $profession_contrat)) $profession= "Ouvrier" ;
		else if (preg_match("/dur(.*?)e(.*?)ind(.*?)termin/i",  $profession_contrat)) $profession= "Ouvrier" ;
		else if (preg_match("/cdd/i",  $profession_contrat)) $profession= "Ouvrier";
		else if (preg_match("/dur(.*?)e(.*?)d(.*?)termin/i",  $profession_contrat)) $profession= "Ouvrier";
		else if (preg_match("/ind(.*?)pendant/i",  $profession_contrat)) $profession= "Profession libérale";
		else if (preg_match("/stag/i",  $profession_contrat)) $profession= "Demandeur emploi";
		else $profession= "Ouvrier" ;
		return $profession;
	}

	/*CDI
	CDD
	INTERIM
	TNS
	AUTRE
	*/

	function contrat($profession_contrat){
		if (preg_match("/cdi/i", $profession_contrat)) return 'CDI';
		if (preg_match("/dur(.*?)e(.*?)ind(.*?)termin/i", $profession_contrat)) return 'CDI';
		if (preg_match("/cdd/i", $profession_contrat)) return 'CDD';
		if (preg_match("/dur(.*?)e(.*?)d(.*?)termin/i", $profession_contrat)) return 'CDD';
		if (preg_match("/ind(.*?)pendant/i", $profession_contrat)) return 'TNS';
		if (preg_match("/stag/i", $profession_contrat)) return 'AUTRE';
		if (preg_match("/interim/i", $profession_contrat)) return 'INTERIM';
		if (preg_match("/fonctionn/i", $profession_contrat)) return 'CDI';
		if (preg_match("/retrai/i", $profession_contrat)) return 'AUTRE';
		if (preg_match("/ch(.*?)meur/i", $profession_contrat)) return 'AUTRE';
		if (preg_match("/tudiant/i", $profession_contrat)) return 'AUTRE';
		if (preg_match("/rentier/i", $profession_contrat)) return 'AUTRE';
		if (preg_match("/foyer/i", $profession_contrat)) return 'AUTRE';
		if (preg_match("/intermi/i", $profession_contrat)) return 'AUTRE';
		if (preg_match("/inactif/i", $profession_contrat)) return 'AUTRE';
		if (preg_match("/emploi(.*?)service/i", $profession_contrat)) return 'CDI';
		return 'CDI';
	}
	function anciennete($anciennete){
		$tab_mois['janv'] = "1";
		$tab_mois['fevr'] = "2";
		$tab_mois['mars'] = "3";
		$tab_mois['avri'] = "4";
		$tab_mois['avr.'] = "4";
		$tab_mois['mai'] = "5";
		$tab_mois['juin'] = "6";
		$tab_mois['juil'] = "7";
		$tab_mois['aout'] = "8";
		$tab_mois['sept'] = "9";
		$tab_mois['octo'] = "10";
		$tab_mois['oct.'] = "10";
		$tab_mois['nove'] = "11";
		$tab_mois['nov.'] = "11";
		$tab_mois['dece'] = "12";
		$tab_mois['dec.'] = "12";
		if(preg_match('~\d{4}~',$anciennete , $matches)){
			$tab_anciennete[1]=$matches[0];
			$mois_code_lettre=substr($anciennete,0,4);
			$mois_code_lettre=trim($mois_code_lettre);// pour mai space
			$tab_anciennete[0]==$tab_mois[$mois_code_lettre];
		}
		elseif ($anciennete=='+10 ans'){
			$tab_anciennete[1]=date('Y')-10;
			$tab_anciennete[0]=date('n');
		}
		elseif ($anciennete=='+6ans'){
			$tab_anciennete[1]=date('Y')-7;
			$tab_anciennete[0]=date('n');
		}
		elseif ($anciennete=='-2ans'){
			$tab_anciennete[1]=date('Y')-2;
			$tab_anciennete[0]=date('n');
		}
		elseif ($anciennete=='-6ans'){
			$tab_anciennete[1]=date('Y')-5;
			$tab_anciennete[0]=date('n');
		}
		elseif ($anciennete=='0-2 ans'){
			$tab_anciennete[1]=date('Y')-1;
			$tab_anciennete[0]=date('n');
		}
		elseif ($anciennete=='2-5 ans'){
			$tab_anciennete[1]=date('Y')-3;
			$tab_anciennete[0]=date('n');
		}
		elseif ($anciennete=='5-10 ans'){
			$tab_anciennete[1]=date('Y')-7;
			$tab_anciennete[0]=date('n');
		}
		elseif ($anciennete=='-6 mois' || $anciennete=='-6mois'){
			$tab_anciennete[1]=date("Y", time() - 60 * 60 * 24 * 150);
			$tab_anciennete[0]=date("n", time() - 60 * 60 * 24 * 150);
		}
		else{
			$tab_anciennete[1]=date('Y')-3;
			$tab_anciennete[0]=date('n');
		}
		return $tab_anciennete;
	}
	function parse_tel($string){
		if (strlen($string)==9)
		$string="0".$string;
		if (substr($string,1,3)=='+33') $string="0".susbtr($string,3);
		//$string=wordwrap($string,2,".",1);
		return $string;
	}
	/*
	Propriétaire
	Propriétaire accédant
	Locataire
	Logé par employeur
	Hébergé à titre gratuit
	*/
	function logement($logement){
		if (strpos($logement, 'ocataire') !== false){
			$logement = 'Locataire';
		}
		elseif (strpos($logement, 'propri') !== false){
			$logement = 'Proprietaire';
		}
		elseif (strpos($logement, 'emp') !== false) {
			$logement = 'Logé par employeur';
		}
		elseif (strpos($logement, 'heberg') !== false){
			$logement="Hébergé à titre gratuit";
		}
		else {
			$logement = 'Proprietaire';
		}
		return $logement;
	}
	/*
	Célibataire
	Divorcé
	Marié
	Pacsé
	Union libre
	Veuf
	*/
	function situation_familiale($string){
		if (strpos($string, 'libataire') !== false){
			$situation = 'Célibataire';
		}
		elseif (strpos($string, 'mari') !== false){
			$situation = 'Marié';
		}
		elseif (strpos($string, 'pacs') !== false){
			$situation = 'Pacsé';
		}
		elseif (strpos($string, 'veu') !== false){
			$situation = 'Veuf';
		}
		elseif (strpos($string, 'oncubin') !== false or strpos($string, 'nion') !== false) {
			$situation  = 'Union libre';
		}
		elseif (strpos($string, 'separe') !== false ){
			$situation = 'Divorcé';
		}
		elseif (strpos($string, 'divorc') !== false){
			$situation = 'Divorcé';
		}
		elseif ($string == '' and $l['c_dob'] != ''){
			$situation = 'Marié';
		}
		else{
			$situation = 'Célibataire';
		}
		return $situation;
	}
	function nb_enf($val){
		if ($val=="") return $val;
		if ((int)$val >6 ) return 6;
		return (int)$val;
	}
	/*
	Aucun
	Interdiction Bancaire
	FICP
	*/
	function pbban($ficp,$ib){
		if ($ib=='oui') return 'Interdiction Bancaire';
		if ($ficp=='oui') return 'FICP';
		return 'Aucun';
	}
	//___________________________________________________________________fin fonctions_______________________________________________________________________________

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
	$t_fields['profession']=profession($profession_contrat);
	$t_fields['typecontrat']=contrat($profession_contrat);
	if ($t_fields['profession']=='Profession libérale') $t_fields['typecontrat']='TNS';
	$anciennete=anciennete(trim($l['e_anciennete']));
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
	$t_fields['salairecj']="";
	$t_fields['salaire']=0;
	if ($l['e_revenus']!="") $t_fields['salaire']=(int)$l['e_revenus'];
	$t_fields['periodsalaire']=12;//valeur par defaut


	if ($l['c_revenus']!="" && $l['c_revenus']!=0){//si coemprunteur
		$t_fields['civilitecj']='Mr';//valeur par defaut
		$t_fields['nomcj'] = $l['c_nom'];
		$t_fields['prenomcj'] = $l['c_prenom'];
		$date_naissance=explode('-',$l['c_dob']);
		$t_fields['dnatcj'] = $date_naissance[2]."/".$date_naissance[1]."/".$date_naissance[0];
		$t_fields['depnaisscj']=33; //valeur par défaut
		$t_fields['villenaisscj']='bordeaux'; //valeur par défaut
		$profession_contrat=$l['c_profession'].' '.$l['c_contrat'];
		$t_fields['professioncj']=profession($profession_contrat);
		$t_fields['typecontratcj']=contrat($profession_contrat);
		if ($t_fields['professioncj']=='Profession libérale') $t_fields['typecontrat']='TNS';
		$anciennete=anciennete(trim($l['c_anciennete']));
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
	$tel1=parse_tel($l['tel_gsm']);
	$tel2=parse_tel($l['tel_fix']);
	$t_fields['telfixe']=$tel2;
	$t_fields['telgsm']=$tel1;
	$t_fields['telpro']="";
	$t_fields['email']=strtolower(removeAccents($l['email']));
	$t_fields['statutlgmt']=logement(removeAccents($l['logement']));
	$t_fields['moislgmt']=1;//valeur par défaut
	$t_fields['anneelgmt']=2000;//valeur par défaut
	$t_fields['situfam']=situation_familiale(removeAccents($l['etat_civil']));
	$t_fields['nbenf']=nb_enf($l['nb_enf']);
	$t_fields['pbban']=pbban($l['ficp'], $l['ib']);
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
$mens2=($l['conso_mens']-$mens1)*$rand*0.01;
$mens3=$l['conso_mens']-$mens1-$mens2;
$montant1=$l['conso_crd']*$rand*0.01;
$montant1=round($montant1);
$montant2=($l['conso_crd']-$montant1)*$rand*0.01;
$montant3=$l['conso_crd']-$montant1-$montant2;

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


$t_fields['mensuconso3']="";
$t_fields['rdconso3']="";
$t_fields['typecrconso3']="";

if ($l['conso_crd']!="" && (int)$l['conso_crd']>=2000){
$t_fields['mensuconso3']=$mens3;
$t_fields['rdconso3']=$montant3;
$t_fields['typecrconso3']="PERSO";
}


$t_fields['orgprconso1']="";
$t_fields['orgprconso2']="";
//$t_fields['typecrconso3']="";
//$t_fields['mensuconso3']="";
//$t_fields['rdconso3']="";
$t_fields['orgprconso3']="";
$t_fields['typecrconso4']="";
$t_fields['mensuconso4']="";
$t_fields['rdconso4']="";
$t_fields['orgprconso4']="";


	$t_fields['tres']=0;
	if ($l['tresorerie']!='') $t_fields['tres']=$l['tresorerie'];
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



	$url= "https://financial.centralfinances.fr/Services/Service_Passerelle.php?src=i_cpl_geditech&affi=1";
	//$url= "https://financial.centralfinances.fr/Services/Service_Passerelle.php";
	//$t_fields['affi']="1";
	//$t_fields['ed']="35440";
	$fields="";
	echo "<table border=1>";
	foreach ($t_fields as $key => $value){
		echo "<tr><td>".$key."</td><td>".$value."</td></tr>";
		$fields.=$key."=".$value."&";
	}
	echo "</table>";

	$fields=substr($fields,0,-1);
	echo "<br><br>";
	echo $url.'?'.$fields;
	echo "<br><br>";
	echo http_build_query($t_fields) . "<br>";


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
	// On execute la requete
	$curl_retour= curl_exec($curl);
	$err= curl_errno($curl);
	$curl_error= curl_error($curl);
	$header= curl_getinfo($curl);

	// On ferme la ressource
	curl_close($curl);
	unset($curl);

	echo "<hr>";
	echo "<pre>".$curl_retour."</pre><br>";
	echo $err."<br>";
	echo $curl_error."<br>";
	print_r($header)."<br>";
	echo "<hr>";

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
		$t_status='error';
		$t_info='curl retour : '.$curl_retour.' curl error : '.$curl_error;
	}
	echo $t_info."<br>";
    echo"essai";
	//echo $cul_error."<br>";
	//echo "<hr><hr>";
	// debug
	//debug($curl_retour);
	//debug($curl_error);
	//link with v1
	$ident=$l['ident'];
	if (isset($db_sp)){
		$t = array();
		$t['code_courtier'] = 'central_finance';
		$t['id_devis'] = $l['ident'];
		$t['email'] = $l['email'];
		$t['transmis_le'] = 'NOW';
		$t['status'] = $t_status;
		$t['info'] = $t_info;
		$t['query'] = serialize($t_fields);
		$t = queryInsertRow('leads_courtiers', $t);
		echo $t."<hr>";
		#debug($t, true);
		$db_sp->query($t);
		unset($t);
	}
	if ($curl_retour!="1" || $curl_error!=''){
		echo "<p style='color:red'>";
		if ($curl_error !='') echo "erreur curl rencontree : $curl_error<br>le leads $ident n a pas ete envoye</p>";
		if ($curl_retour !='1') echo "curl retour: $curl_retour<br>le leads $ident n a pas ete accepte !";
		echo "</p>";
	}
	if ($curl_retour=="1"){
		echo "<p style='color:green'>";
		echo "le leads $ident a ete accepte";
        echo"essai";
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
