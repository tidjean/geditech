<?php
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

	//--------------------fonction 05e6c981 hsc_solutioncredit-------------------------
	function situation_familiale_solution_credit($string){
		if (preg_match("/libataire/i", $string)) return 1;
		if (preg_match("/mar/i", $string)) return 2;
		if (preg_match("/pacs/i", $string)) return 3;
		if (preg_match("/divor/i", $string)) return 4;
		if (preg_match("/veuf/i", $string)) return 5;
		if (preg_match("/union/i", $string)) return 6;
		if (preg_match("/par/i", $string)) return 7;
		return 1;
	}
	function nb_enfant_solution_credit($string){
		if (is_numeric($string)) return $string;
		return 0;
	}
	function situation_immobiliere_solution_credit($string){
		if (preg_match("/prop/i", $string)) return 1;
		if (preg_match("/locat/i", $string)) return 2;
		if (preg_match("/fami/i", $string)) return 3;
		if (preg_match("/emplo/i", $string)) return 4;
		if (preg_match("/tiers/i", $string)) return 5;
		if (preg_match("/par un/i", $string)) return 5;
		if (preg_match("/cieux/i", $string)) return 5;
		return 2;
	}
	function profession_solution_credit($string){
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
	function type_contrat_solution_credit($string){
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
	function profession_valide_solution_credit($nom_emprunteur,$profession_emprunteur,$nom_coemprunteur,$profession_coemprunteur){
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
	function anciennete_solution_credit($string,$nature){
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
	//----------------------------------------------------------------------------------

	//--------------------fonction 05e6cf3f hsc_rouaix----------------------------------
	//----------------------------------------------------------------------------------

	//--------------------fonction 05e6e6fb hsc_placedesleads---------------------------
	//----------------------------------------------------------------------------------

	//--------------------fonction 0d96c626 hsc_credit_immo-----------------------------

	function get_3_random_sum_equal_10_credit_immo(){
		$ayn[0]=rand(2,6);
		do{
			$ayn[1] = rand(2,6);
		}while(($ayn[0]+$ayn[1])> 8);
		$ayn[2]=10-$ayn[0]-$ayn[1];
		return $ayn;
	}

	function split_pret_conso_credit_immo($capital,$mens,$ayn){
		$split_pret=array();
		$total_capital=0;
		$total_mens=0;
		for ($i=0;$i<(count($ayn)-1);$i++){
			$split_pret[$i]['capital']=round($capital*$ayn[$i]*0.1,0);
			$total_capital+=$split_pret[$i]['capital'];
			$split_pret[$i]['mens']=round($mens*$ayn[$i]*0.1,0);
			$total_mens+=$split_pret[$i]['mens'];
		}
		$split_pret[$i]['capital']=$capital-$total_capital;
		$split_pret[$i]['mens']=$mens-$total_mens;
		return $split_pret;
	}

	function object_to_array_credit_immo($data){
		if (is_array($data) || is_object($data)){
			$result = array();
			foreach ($data as $key => $value){
				$result[$key] = object_to_array_credit_immo($value);
			}
			return $result;
		}
		return $data;
	}
	function recursive_array_replace_credit_immo($find, $replace, $array){
		if (!is_array($array)) {
			return str_replace($find, $replace, $array);
		}
		$newArray = array();
		foreach ($array as $key => $value) {
			$newArray[$key] = recursive_array_replace_credit_immo($find, $replace, $value);
		}
		return $newArray;
	}

	function date_naissance_parse_credit_immo($date_yyyy_mm_dd){
		$tab_date=array('','','');
		if ($date_yyyy_mm_dd!='0000-00-00')
		$tab_date=explode('-',$date_yyyy_mm_dd);
		return $tab_date;
	}
	function situation_familiale_credit_immo($string){
		if ($string=="") return 'Celibataire';
		else return(removeAccents($string));
	}
	function situation_professionnelle_credit_immo($string){
		if (preg_match("/cdi/i", $string)) return 7;
		if (preg_match("/dur(.*?)e(.*?)ind(.*?)termin/i", $string)) return 7;
		if (preg_match("/cdd/i", $string)) return 5;
		if (preg_match("/dur(.*?)e(.*?)d(.*?)termin/i", $string)) return 5;
		if (preg_match("/ind(.*?)pendant/i", $string)) return 8;
		if (preg_match("/stag/i", $string)) return 17;
		if (preg_match("/interim/i", $string)) return 4;
		if (preg_match("/fonctionn/i", $string)) return 2;
		if (preg_match("/retrai/i", $string)) return 8;
		if (preg_match("/ch(.*?)meur/i", $string)) return 1;
		if (preg_match("/tudiant/i", $string)) return 17;
		if (preg_match("/rentier/i", $string)) return 1;
		if (preg_match("/foyer/i", $string)) return 1;
		if (preg_match("/intermi/i", $string)) return 9;
		if (preg_match("/inactif/i", $string)) return 1;
		if (preg_match("/emploi(.*?)service/i", $string)) return 7;
		if (preg_match("/artisan/i", $string)) return 11;
		if (preg_match("/agri/i", $string)) return 18;
		if (preg_match("/chef/i", $string)) return 12;
		if (preg_match("/assist(.*?)maternelle/i", $string)) return 13;
		return 7;
	}
	function anciennete_credit_immo($string){
		$year=date('Y');

		//_______________________

		if (preg_match('~\d{4}~',  $string, $matches)){
			$duree=($year-$matches[0])*12;

			if ($duree>0 and $duree <1){
				return 6;
			}
			if ($duree>=1 and $duree <2){
				return 12;
			}
			if ($duree>=2 and $duree <3){
				return 24;
			}
			if ($duree>=3 and $duree <5){
				return 36;
			}
			if ($duree>=5 and $duree <10){
				return 60;
			}
			if ($duree>=5 and $duree <10){
				return 60;
			}
			if ($duree>=10){
				return 120;
			}
		}
		if (is_numeric($string)){
			$duree=($year-$string)*12;
			if ($duree>0 and $duree <1){
				return 6;
			}
			if ($duree>=1 and $duree <2){
				return 12;
			}
			if ($duree>=2 and $duree <3){
				return 24;
			}
			if ($duree>=3 and $duree <5){
				return 36;
			}
			if ($duree>=5 and $duree <10){
				return 60;
			}
			if ($duree>=5 and $duree <10){
				return 60;
			}
			if ($duree>=10){
				return 120;
			}
		}
		if ($string=='+10 ans'){
			return 120;
		}
		if ($string=='+6ans'){
			return 60;
		}
		if ($string=='-2ans'){
			return 12;
		}
		if ($string=='-6ans'){
			return 36;
		}
		if ($string=='0-2 ans'){
			return 12;
		}
		if ($string=='2-5 ans'){
			return 24;
		}
		if ($string=='5-10 ans'){
			return 60;
		}
		if ($string=='5-10ans'){
			return 60;
		}
		if ($string=='-6 mois' || $string=='-6mois'){
			return 3;
		}
		return 36;
	}
	function nombre_enfant_credit_immo($string){
		if (is_numeric($string)) return $string;
		else return 0;
	}
	function parse_tel_credit_immo($string){
		if (strlen($string)==9)
		$string="0".$string;
		if (substr($string,1,3)=='+33') $string="0".susbtr($string,3);
		$string=wordwrap($string,2,".",1);
		return $string;
	}
	function logement_credit_immo($string){
		if (preg_match("/prop/i", $string)) return "Proprietaire";
		if (preg_match("/loc/i", $string)) return "Locataire";
		if (preg_match("/employeur/i", $string)) return "Logement de fonction";
		if (preg_match("/heberge/i", $string)) return "Logement de fonction";
	}
	function fct_int_credit_immo($string){
		if ($string=='') return 0;
		else return (int)$string;
	}
	function xml_credit_immo($t){
		$xml="<xml>\n";
		$xml.="<demande>\n";
		$xml.="\t<projetRachatCredits>\n";
		$xml.="\t\t<dureeRemboursementSouhaitee>''</dureeRemboursementSouhaitee>\n";
		$xml.="\t\t<tresorerieSouhaitee>".(int)$t['tresorerie']."</tresorerieSouhaitee>\n";
		$xml.="\t\t<tresorerieTravauxConstruction>0</tresorerieTravauxConstruction>\n";
		$xml.="\t\t<tresorerieTravauxAmenagement>0</tresorerieTravauxAmenagement>\n";
		$xml.="\t\t<tresorerieVehicule>0</tresorerieVehicule>\n";
		$xml.="\t\t<tresoreriePrevoyance>0</tresoreriePrevoyance>\n";
		$xml.="\t\t<tresorerieAutres>1</tresorerieAutres>\n";
		$xml.="\t\t<observations>''</observations>\n";
		$xml.="\t</projetRachatCredits>\n";
		$xml.="\t<optin>''</optin>\n";
		$xml.="\t<IP>''</IP>\n";
		//_______________________________EMPRUNTEURS______________________________________________________________________________
		$xml.="\t<emprunteurs>\n";
		//_______________________________emprunteur______________________________________________________________________________
		$xml.="\t\t<emprunteur>\n";
		$xml.="\t\t\t<civilite>''</civilite>\n";
		$xml.="\t\t\t<nom>".removeAccents($t['e_nom'])."</nom>\n";
		$xml.="\t\t\t<prenom>".removeAccents($t['e_prenom'])."</prenom>\n";
		$xml.="\t\t\t<dateNaissance>\n";
		$tab_date_naissance_parse=date_naissance_parse_credit_immo($t['e_dob']);
		$xml.="\t\t\t\t<jourNaissance>".$tab_date_naissance_parse[2]."</jourNaissance>\n";
		$xml.="\t\t\t\t<moisNaissance>".$tab_date_naissance_parse[1]."</moisNaissance>\n";
		$xml.="\t\t\t\t<anneeNaissance>".$tab_date_naissance_parse[0]."</anneeNaissance>\n";
		$xml.="\t\t\t</dateNaissance>\n";
		$xml.="\t\t\t<departementNaissance>''</departementNaissance>\n";
		$xml.="\t\t\t<situationPersonnelle>".situation_familiale_credit_immo($t['etat_civil'])."</situationPersonnelle>\n";
		$xml.="\t\t\t<situationProfessionnelle>".situation_professionnelle_credit_immo($t['e_contrat']." ".$t['e_profession'])."</situationProfessionnelle>\n";
		$xml.="\t\t\t<poste>".removeAccents($t['e_profession'])."</poste>\n";
		$xml.="\t\t\t<ancienneteEmploi>".anciennete_credit_immo($t['e_anciennete'])."</ancienneteEmploi>\n";
		$xml.="\t\t\t<periodeEssaiTerminee>''</periodeEssaiTerminee>\n";
		$xml.="\t\t\t<salaireMensuel>".(int)$t['e_revenus']."</salaireMensuel>\n";
		$xml.="\t\t\t<allocationsCaf>".((int)$t['rev_caf']+(int)$t['rev_apl'])."</allocationsCaf>\n";
		$xml.="\t\t\t<revenusLocatifs>".(int)$t['rev_fonciers']."</revenusLocatifs>\n";
		$xml.="\t\t\t<pensionInvaliditeNiveau>''</pensionInvaliditeNiveau>\n";
		$xml.="\t\t\t<pensionInvalidite>''</pensionInvalidite>\n";
		$xml.="\t\t\t<pensionAlimentaireRecue>".(int)$t['rev_pens_alim']."</pensionAlimentaireRecue>\n";
		$xml.="\t\t\t<autresRevenus>".(int)$t['rev_autre']."</autresRevenus>\n";
		$xml.="\t\t</emprunteur>\n";
		//_______________________________fin emprunteur______________________________________________________________________________

		//_______________________________co emprunteur______________________________________________________________________________
		//if ($t['c_nom']!=''){
		if ((int)$t['c_revenus']){
			$xml.="\t\t<emprunteur>\n";
			$xml.="\t\t\t<civilite>''</civilite>\n";
			$xml.="\t\t\t<nom>".removeAccents($t['c_nom'])."</nom>\n";
			$xml.="\t\t\t<prenom>".removeAccents($t['c_prenom'])."</prenom>\n";
			$xml.="\t\t\t<dateNaissance>\n";
			$tab_date_naissance_parse=date_naissance_parse_credit_immo($t['c_dob']);
			$xml.="\t\t\t\t<jourNaissance>".$tab_date_naissance_parse[2]."</jourNaissance>\n";
			$xml.="\t\t\t\t<moisNaissance>".$tab_date_naissance_parse[1]."</moisNaissance>\n";
			$xml.="\t\t\t\t<anneeNaissance>".$tab_date_naissance_parse[0]."</anneeNaissance>\n";
			$xml.="\t\t\t</dateNaissance>\n";
			$xml.="\t\t\t<departementNaissance>''</departementNaissance>\n";
			$xml.="\t\t\t<situationPersonnelle>".situation_familiale_credit_immo($t['etat_civil'])."</situationPersonnelle>\n";
			$xml.="\t\t\t<situationProfessionnelle>".situation_professionnelle_credit_immo($t['c_contrat']." ".$t['c_profession'])."</situationProfessionnelle>\n";
			$xml.="\t\t\t<poste>".removeAccents($t['c_profession'])."</poste>\n";

			$xml.="\t\t\t<ancienneteEmploi>".anciennete_credit_immo($t['c_anciennete'])."</ancienneteEmploi>\n";

			$xml.="\t\t\t<periodeEssaiTerminee>''</periodeEssaiTerminee>\n";
			$xml.="\t\t\t<salaireMensuel>".(int)$t['c_revenus']."</salaireMensuel>\n";
			$xml.="\t\t\t<allocationsCaf>''</allocationsCaf>\n";
			$xml.="\t\t\t<revenusLocatifs>''</revenusLocatifs>\n";
			$xml.="\t\t\t<pensionInvaliditeNiveau>''</pensionInvaliditeNiveau>\n";
			$xml.="\t\t\t<pensionInvalidite>''</pensionInvalidite>\n";
			$xml.="\t\t\t<pensionAlimentaireRecue>''</pensionAlimentaireRecue>\n";
			$xml.="\t\t\t<autresRevenus>''</autresRevenus>\n";
			$xml.="\t\t</emprunteur>\n";
		}
		//_______________________________fin co emprunteur______________________________________________________________________________

		//_______________________________enfant______________________________________________________________________________
		$xml.="\t\t<enfants>\n";
		$nb_enfant=nombre_enfant_credit_immo($t['nb_enf']);
		$xml.="\t\t\t<nombreEnfantsACharge>".$nb_enfant."</nombreEnfantsACharge>\n";
		for ($i=0;$i<$nb_enfant;$i++){
			$xml.="\t\t\t<anneeNaissance>''</anneeNaissance>\n";
		}
		$xml.="\t\t</enfants>\n";
		//_______________________________fin enfant______________________________________________________________________________

		$xml.="\t</emprunteurs>\n";
		//_______________________________FIN EMPRUNTEURS______________________________________________________________________________

		//_______________________________contact______________________________________________________________________________
		$xml.="\t<coordonneesContact>\n";
		$xml.="\t\t<typeLogement>".logement_credit_immo(removeAccents($t['logement']))."</typeLogement>\n";
		$xml.="\t\t<ancienneteLogement>''</ancienneteLogement>\n";
		$xml.="\t\t<adresse>".removeAccents($t['adresse'])."</adresse>\n";
		$xml.="\t\t<complementAdresse>''</complementAdresse>\n";
		$xml.="\t\t<codePostal>".$t['cp']."</codePostal>\n";
		$xml.="\t\t<ville>".removeAccents($t['ville'])."</ville>\n";
		$xml.="\t\t<email>".$t['email']."</email>\n";

		$tel1=parse_tel_credit_immo($t['tel_gsm']);
		$tel2=parse_tel_credit_immo($t['tel_fix']);
		if ($tel1==''){
			$tel1=$tel2;
			$tel2='';
		}
		if ($tel2=='') $tel2="''";
		$xml.="\t\t<telephone>".$tel1."</telephone>\n";
		$xml.="\t\t<telephone>".$tel2."</telephone>\n";
		$xml.="\t</coordonneesContact>\n";
		//_______________________________fin contact______________________________________________________________________________

		//_______________________________CHARGES PATRIMOINE______________________________________________________________________________
		$xml.="\t<chargesPatrimoine>\n";

		//_______________________________prets______________________________________________________________________________
		if ($t['immo_crd']!="" && (int)$t['immo_crd']!=0){
			$xml.="\t\t<pret>\n";
			$xml.="\t\t\t<naturePret>pretImmobilier</naturePret>\n";
			$xml.="\t\t\t<organisme>''</organisme>\n";
			$xml.="\t\t\t<capitalRestantDu>".(int)$t['immo_crd']."</capitalRestantDu>\n";
			$xml.="\t\t\t<dureeRestante>''</dureeRestante>\n";
			$xml.="\t\t\t<mensualite>".(int)$t['immo_mens']."</mensualite>\n";
			$xml.="\t\t\t<nombreMensualiteRetard>0</nombreMensualiteRetard>\n";
			$xml.="\t\t\t<aRacheter>1</aRacheter>\n";
			$xml.="\t\t</pret>\n";
		}
		if ($t['conso_crd']!="" && (int)$t['conso_crd']>=15000){
			//echo "pret conso ok<br>";
			$capital=(int)$t['conso_crd'];
			$mens=(int)$t['conso_mens'];
			$ayn=array();
			$pret_conso=array();
			if ((int)$t['dev_pens_alim']>=3){
				$ayn=get_3_random_sum_equal_10_credit_immo();
			}
			else{
				$ayn[0]=rand(2,8);
				$ayn[1]=10-$ayn[0];
			}
			$pret_conso=split_pret_conso_credit_immo($capital,$mens,$ayn);
			//print_r($pret_conso);
			for ($nb_split=0;$nb_split<count($ayn);$nb_split++){
				$xml.="\t\t<pret>\n";
				$xml.="\t\t\t<naturePret>pretPersonnel</naturePret>\n";
				$xml.="\t\t\t<organisme>''</organisme>\n";
				$xml.="\t\t\t<capitalRestantDu>".$pret_conso[$nb_split]['capital']."</capitalRestantDu>\n";
				$xml.="\t\t\t<dureeRestante>''</dureeRestante>\n";
				$xml.="\t\t\t<mensualite>".$pret_conso[$nb_split]['mens']."</mensualite>\n";
				$xml.="\t\t\t<nombreMensualiteRetard>0</nombreMensualiteRetard>\n";
				$xml.="\t\t\t<aRacheter>1</aRacheter>\n";
				$xml.="\t\t</pret>\n";
			}
		}
		//_______________________________fin pret______________________________________________________________________________

		$xml.="\t\t<charges>\n";
		$loyer=fct_int_credit_immo($t['loyer']);
		$xml.="\t\t\t<loyerMensuel>".$loyer."</loyerMensuel>\n";
		$pension_alimentaire_versee=fct_int_credit_immo($t['dep_pens_alim']);
		$xml.="\t\t\t<pensionMensuelleVersee>".$pension_alimentaire_versee."</pensionMensuelleVersee>\n";
		$xml.="\t\t\t<autreCharge>0</autreCharge>\n";
		$xml.="\t\t</charges>\n";
		$xml.="\t\t<dettes>\n";
		$decouvert=fct_int_credit_immo($t['dettes_banque']);
		$xml.="\t\t\t<decouvert>".$decouvert."</decouvert>\n";
		$xml.="\t\t\t<retardImpot>0</retardImpot>\n";
		$xml.="\t\t\t<detteFamiliale>0</detteFamiliale>\n";
		$xml.="\t\t\t<rachatSoulte>0</rachatSoulte>\n";
		$autre_dette=fct_int_credit_immo($t['dettes_autres']);
		$xml.="\t\t\t<autresDettes>".$autre_dette."</autresDettes>\n";
		$xml.="\t\t</dettes>\n";
		$xml.="\t\t<situationFinanciere>\n";
		$fichage_bancaire=1;
		if ($t['ficp'] != 'oui' && $t['ib'] != 'oui') $fichage_bancaire=0;
		$xml.="\t\t\t<fichageBancaire>".$fichage_bancaire."</fichageBancaire>\n";
		$xml.="\t\t\t<fichageImmobilier>0</fichageImmobilier>\n";
		$xml.="\t\t\t<fichageConsommation>0</fichageConsommation>\n";
		$xml.="\t\t\t<fichageChequesImpayes>0</fichageChequesImpayes>\n";
		$xml.="\t\t\t<depotDossierSurendettement>0</depotDossierSurendettement>\n";
		$xml.="\t\t\t<avancementDossierSurendettement>''</avancementDossierSurendettement>\n";
		$xml.="\t\t\t<saisieSalaire>0</saisieSalaire>\n";
		$xml.="\t\t\t<avisTiersDetenteur>0</avisTiersDetenteur>\n";
		$xml.="\t\t\t<recouvrementHuissier>0</recouvrementHuissier>\n";
		$xml.="\t\t\t<restructurationPrecedente>0</restructurationPrecedente>\n";
		$xml.="\t\t\t<restructurationPrecedenteAnciennete>''</restructurationPrecedenteAnciennete>\n";
		$xml.="\t\t\t<autreOrganismeRestructuration>0</autreOrganismeRestructuration>\n";
		$xml.="\t\t</situationFinanciere>\n";

		$xml.="\t\t<patrimoineImmobilier>\n";
		$type="''";
		$usage="''";
		$adresse="''";
		$cp="''";
		$ville="''";
		$valeur="''";
		$origine_estimation="''";
		$valeur=fct_int_credit_immo($t['valeur_immo']);
		if ($valeur !='' && $valeur !=0){
			$type="maisonMoins10ans";
			$usage="residencePrincipale";
			$adresse=removeAccents($t['adresse']);
			$cp=$t['cp'];
			$ville=removeAccents($t['ville']);
			$origine_estimation='client';
		}
		$xml.="\t\t\t<type>".$type."</type>\n";
		$xml.="\t\t\t<usage>".$usage."</usage>\n";
		$xml.="\t\t\t<adresse>".$adresse."</adresse>\n";
		$xml.="\t\t\t<complementAdresse>''</complementAdresse>\n";
		$xml.="\t\t\t<codePostal>".$cp."</codePostal>\n";
		$xml.="\t\t\t<ville>".$ville."</ville>\n";
		$xml.="\t\t\t<valeurEstimee>".$valeur."</valeurEstimee>\n";
		$xml.="\t\t\t<origineEstimation>".$origine_estimation."</origineEstimation>\n";
		$xml.="\t\t</patrimoineImmobilier>\n";
		$xml.="\t</chargesPatrimoine>\n";
		//_______________________________FIN CHARGES PATRIMOINES______________________________________________________________________________
		$xml.="</demande>\n";
		$xml.="</xml>\n";
		//$xml=str_replace('\t','',$xml);
		//$xml=preg_replace('/\s+/', '', $xml);
		return $xml;
	}
	function check_retour_credit_immo($xml_retour,$balise){
		$check=array();
		for ($i=0;$i<count($balise);$i++){
			////echo $balise[$i]."<br>";
			$reg="<".$balise[$i].">(.+)</".$balise[$i].">";
			//$res=array();
			////echo $reg."<br>";
			if (preg_match("`$reg`", $xml_retour, $res))
			$check[$balise[$i]]=$res[1];
		}
		return $check;
	}
	function analyse_check_credit_immo($check){
		$tab=array();
		if ($check['etatTransfert']!='1'){
			$tab['ok']='error';
			$tab['message']='etat transfert';
			$tab['insert']='ko';
		}
		else{
			if ($check["code"]=="C000"){
				$tab['ok']='ok';
				$tab['message']='OK';
				$tab['insert']='ok';
			}
			else if ($check['code']=='C001'){
				$tab['ok']='error';
				$tab['message']='C001 : doublon email';
				$tab['insert']='ok';
			}
			else if ($check['code']=='C002'){
				$tab['ok']='ok' ;
				$tab['message']='C002 : doublon non controle';
				$tab['insert']='ok';
			}
			else if ($check['code']=='C003'){
				$tab['ok']='ok';
				$tab['message']='C003 : verif doublon indisponible';
				$tab['insert']='ok';
			}
			else if ($check['code']=='C004'){
				$tab['ok']='ko';
				$tab['message']='C004 : erreur interne';
				$tab['insert']='ko';
			}
			else if ($check['code']=='C005'){
				$tab['ok']='error';
				$tab['message']='C005 : email vide';
				$tab['insert']='ok';
			}
		}
		return $tab;
	}

	//----------------------------------------------------------------------------------

	//--------------------fonction 15b14c1f hsc_babbad----------------------------------
	//----------------------------------------------------------------------------------

	//--------------------fonction 67e0fe0f hsc_central_finance-------------------------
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

	function profession_central_finance($profession_contrat){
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

	function contrat_central_finance($profession_contrat){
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
	function anciennete_central_finance($anciennete){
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
	function parse_tel_central_finance($string){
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
	function logement_central_finance($logement){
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
	function situation_familiale_central_finance($string){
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
	function nb_enf_central_finance($val){
		if ($val=="") return $val;
		if ((int)$val >6 ) return 6;
		return (int)$val;
	}
	/*
	Aucun
	Interdiction Bancaire
	FICP
	*/
	function pbban_central_finance($ficp,$ib){
		if ($ib=='oui') return 'Interdiction Bancaire';
		if ($ficp=='oui') return 'FICP';
		return 'Aucun';
	}
	//----------------------------------------------------------------------------------

	//--------------------fonction 6ea540fa hsc_bdc_conso-------------------------------
	//-----------------------------------------------------------------------------------

	//--------------------fonction 8b819ce9 hsc_platinium-------------------------------
	//-----------------------------------------------------------------------------------

	//--------------------fonction d33f63d1 hsc_prefeo----------------------------------
	//-----------------------------------------------------------------------------------

	//--------------------fonction d8468b9f hsc_boursedescredits-------------------------
	//-----------------------------------------------------------------------------------

	?>
