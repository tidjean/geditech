<?php
// phpinfo();
// $c = curl_init();
// curl_setopt($c, CURLOPT_URL, 'http://www.devisprox.com/daemon_incoming.php?mode=testemail&idq=18&email=test@gmail.com');
// // curl_setopt($c, CURLOPT_URL, 'http://www.samuist.com');
// curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
// // curl_setopt($c, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.17 (KHTML, like Gecko) Chrome/24.0.1312.52 Safari/537.17');
// curl_setopt($c, CURLOPT_AUTOREFERER, true);
// curl_setopt($c, CURLOPT_FOLLOWLOCATION, 1);
// curl_setopt($c, CURLOPT_VERBOSE, 1);
// curl_setopt($c, CURLOPT_SSL_VERIFYPEER, FALSE);
// curl_setopt($c, CURLOPT_SSL_VERIFYHOST, FALSE);
// curl_setopt($c, CURLOPT_CONNECTTIMEOUT, 50);
// curl_setopt($c, CURLOPT_TIMEOUT, 50);

// curl_setopt($c, CURLOPT_HEADER, false);
error_reporting(E_ALL);

// $ch = curl_init();
// // curl_setopt($ch, CURLOPT_URL, "https://api-fcrm.etcinfo.fr/api/WebServiceInscriptions"); //preprod
// curl_setopt($ch, CURLOPT_URL, "http://www.devisprox.com/daemon_incoming.php?mode=testemail&idq=18&email=test@gmail.com"); //prod
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
// curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
// $dataRet = curl_exec($ch);

// $dataJson = json_decode($dataRet, true);

// // var_dump($dataRet);
// var_dump($dataJson);
// var_dump(curl_error($ch));
// curl_close($ch);
// echo "<br>--" . $dataJson . "--<br>";

ob_start();
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
define('DS', DIRECTORY_SEPARATOR);
define('CMS_ROOT', '.' . DS);
include(__DIR__ . '/../inc/initializing.inc');
include(__DIR__ . '/../inc/functions.inc');
define('HTTP_HOST', 'www.geditech.com');
define('HTTP_PROTOCOL', 'http://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)) . '/');
# geditech
include(__DIR__ . '/../inc/db_connect-dev.inc');
//(isset($db) and mysql_ping($db)) or exit('No connection to SQL Prive');
# rachatdecredit.org
//include('../inc/db_rachatde.inc');
//(isset($db_rdc) and mysql_ping($db_rdc)) or exit('No connection to SQL RDC');
include_once(__DIR__ . '/../inc/lib.requests.inc');
$request = new Requests();

if (isset($_GET['sale']) and $_GET['sale'] == 'devisprox' and isset($_GET['ident']) and is_numeric($_GET['ident'])) {
	#return ('Développement en cours');
	include_once(__DIR__ . '/../apps/functions_devisprox.inc');
	// on récupere la liste des devis (envoyés ou non) depuis moins de 90 jours
	$q = "SELECT `id_devis`, `email`
	FROM `leads_courtiers`
	WHERE `code_courtier` = 'devisprox'
	AND DATE_FORMAT(`transmis_le`, '%Y-%m-%d') >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)
	GROUP BY `email`;";
	debug($q, true);
	$q = $db_sp->query($q);
	$already_sended_devisprox = array();
	// on récupére les mails envoyés
	if ((bool)$q->rowCount()) {
		while ($t = $q->fetch()) { //fetch assoc
			$t['email'] = strtolower($t['email']);
			$already_sended_devisprox[$t['email']] = $t['id_devis'];
		}
		unset($t);
	}
	//is_resource($q) and mysql_free_result($q);
	unset($q);
	/* AND ( `total_solde_pret_conso_racheter` NOT IN ('','0','1') OR ( `total_solde_pret_immo_rachete` NOT IN ('','0','1') AND `montant_autres_dettes` NOT IN ('','0','1') )) */
	/*AND `date` = DATE_FORMAT(NOW(), '%%y%%m%%d')*/
	$q = sprintf("SELECT *
		FROM `dossier`
		WHERE `ident` = '%d'
		AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement`) >= '1'  LIMIT 1
		;", abs((int)$_GET['ident']));
	//	   AND `moyen_connu` != 'oui'
	debug($q, true);
	$q = $db_sp->query($q);
	if ($q->rowCount()) {
		while ($ligne = $q->fetch()) { //fetch assoc
			debug($ligne, true);

			// si ce mail existe dans la table des leads_courtiers, on continue
			//TODO a remettre
			// if (isset($already_sended_devisprox[$ligne['email']])) {
			// 	// optimization
			// 	unset($already_sended_devisprox[$ligne['email']]);
			// 	//debug('#'.__line__.' '.$ligne['email'].' - existe'.PHP_EOL);
			// 	echo $ligne['email'] . " déja envoyé au cours des 90 derniers jours<br>";
			// 	// continue
			// 	continue;
			// }
			//sleep(10);
			$locataire = locataire($ligne['Logement'], $ligne['loyer']);
			$detail_projet = detail_projet($ligne['montant_mensualite_pret_immo']);
			$estimation_patrimoine = $estimation_par = '';
			if ($locataire == 1) { //echo $ligne['bien_immo'];
				$estimation_patrimoine = estimation_patrimoine($ligne['bien_immo']);
				$estimation_par = 3; //pas de champ dans la base faisant reference à qui à fait l'estimation.
			}
			$projet_seul = projet_seul($ligne['nom_coemprunteur']);
			$situation_famille = situation_famille($ligne['situation_famille']);
			$nbre_enfant = nbre_enfant($ligne['nombre_enfants']);
			$dob_enf = dob_enf($ligne['nombre_enfants']);
			$nb_credit_conso = rand(2, 4);
			$montant_remboursement_mensuel_conso = montant_remboursement_mensuel_conso($ligne['total_mensuel_pret']);
			$capitaux_restant_dus_conso = capitaux_restant_dus_conso($ligne['total_solde_pret_conso_racheter'], $ligne['montant_autres_dettes'], $ligne['montant_investissement']);
			$nb_credit_immo = nb_credit_immo($ligne['montant_mensualite_pret_immo']); //si montant alors nb_credit_immo=1;
			$montant_remboursements_mensuel_immo = montant_remboursements_mensuel_immo($ligne['montant_mensualite_pret_immo']);
			$capitaux_restant_dus_immo = capitaux_restant_dus_immo($ligne['total_solde_pret_immo_rachete']);
			//$tresorerie="&tresorerie=0";
			$salaire = $ligne['Revenus_nets_imposables'];
			if (($ligne['Revenus_nets_imposables2']) != "")
				$cj_salaire = $ligne['Revenus_nets_imposables2'];
			else
				$cj_salaire = "";
			if ($ligne['caf_parent'] != 0 && is_nombre($ligne['caf_parent']))
				$allocation_famill = $ligne['caf_parent'];
			else
				$allocation_famill = "";
			if ($ligne['revenus_fonciers'] != 0 && is_nombre($ligne['revenus_fonciers']))
				$loyers_percu = $ligne['revenus_fonciers'];
			else
				$loyers_percu = "";
			if (is_nombre($ligne['autres_revenus']) && $ligne['autres_revenus'] != 0)
				$autres_revenus = $ligne['autres_revenus'];
			else
				$autres_revenus = "";
			if ($ligne['loyer'] != 0 && is_nombre($ligne['loyer']))
				$montant_votre_loyer = $ligne['loyer'];
			else
				$montant_votre_loyer = "";
			if ($ligne['pension_alimentaire_versee'] != 0 && is_nombre($ligne['pension_alimentaire_versee']))
				$montant_pension_versee = $ligne['pension_alimentaire_versee'];
			else
				$montant_pension_versee = "";
			$ficp = ($ligne['moyen_connu'] == "oui") ? 1 : 2;
			$deja_restructure = ($ligne['motif'] == 'oui' ? 1 : 2); // ce champ vaut rac_deja_fait;
			list($year, $month, $day) = explode("-", $ligne['date_naissance_emprunteur']);
			$dob = $year . "-" . $month . "-" . $day;
			$nationalite = 1;
			$profession = profession($ligne['profession_emprunteur'], "&profession=");
			$secteur_activite = 18;
			$contrat_de_travail = contrat_travail($ligne['type_contrat_emprunteur'], "&contrat_travail=");
			$anciennete = anciennete($ligne['anciennete_emprunteur'], "&anciennete=");
			if ($ligne['Revenus_nets_imposables2'] != "") {
				if ($ligne['nom_coemprunteur'] != "") {
					$cj_nom = $ligne['nom_coemprunteur'];
					$cj_prenom = $ligne['prenom_coemprunteur'];
				} else {
					$cj_nom = $ligne['nom_emprunteur'];
					$cj_prenom = 'NC';
				}
				list($year, $month, $day) = explode("-", $ligne['date_naissance_coemprunteur']);
				$cj_dob = $year . "-" . $month . "-" . $day;
				$cj_profession = profession($ligne['profession_coemprunteur'], "&cj_profession=");
				$cj_secteur_activite = 18;
				$cj_contrat_de_travail = contrat_travail($ligne['type_contrat_coemprunteur'], "&cj_contrat_travail=");
				$cj_anciennete = anciennete($ligne['anciennete_coemprunteur'], "&cj_anciennete=");
			} else {
				$cj_nom = "";
				$cj_prenom = "";
				$cj_dob = "";
				$cj_profession = "";
				$cj_secteur_activite = "";
				$cj_contrat_de_travail = "";
				$cj_anciennete = "";
				$cj_salaire = 0;
			}
			$civilite = 1;
			$nom = $ligne['nom_emprunteur'];
			$prenom = $ligne['prenom_emprunteur'];
			$adresse = $ligne['adresse'];
			$pays = pays($ligne['code_postal']);
			$cp = (strlen($ligne['code_postal']) == 5) ? $ligne['code_postal'] : "";
			$ville = $ligne['ville'];
			$telephone = telephone($ligne['portable'], $ligne['telephone']);
			$tresorerie = $ligne['montant_investissement'];
			$email = $ligne['email'];
			$mail_partenaire = "&mail_partenaire=2";
			$url = "";
			//$url=$ligne['ident']." ";
			debug('Filtres pas passés : 10000 =< ' . ($capitaux_restant_dus_conso + $capitaux_restant_dus_immo) . ' ; 1300 =< ' . ((int)$salaire + (int)$cj_salaire + (int)$loyers_percu + (int)$autres_revenus) . ' ');
			if (($capitaux_restant_dus_conso + $capitaux_restant_dus_immo >= 7000) and ((int)$salaire + (int)$cj_salaire + (int)$loyers_percu + (int)$autres_revenus) >= 1100) {
				$t = array();
				$t['locataire'] = $locataire;
				$t['detail_projet'] = $detail_projet;
				$t['estimation_patrimoine'] = $estimation_patrimoine;
				$t['estimation_par'] = $estimation_par;
				$t['projet_seul'] = $projet_seul;
				$t['situation_famille'] = $situation_famille;
				$t['nbre_enfant'] = $nbre_enfant;
				for ($i = 1; $i <= $nbre_enfant; $i++) {
					$t['dob_enf' . $i] = "0000-00-00";
				}
				unset($i);
				$t['nb_credit_conso'] = $nb_credit_conso;
				$t['montant_remboursements_mensuel_conso'] = $montant_remboursement_mensuel_conso;
				$t['capitaux_restant_dus_conso'] = $capitaux_restant_dus_conso;
				$t['nb_credit_immo'] = $nb_credit_immo;
				$t['montant_remboursements_mensuel_immo'] = $montant_remboursements_mensuel_immo;
				$t['capitaux_restant_dus_immo'] = $capitaux_restant_dus_immo;
				$t['tresorerie'] = $tresorerie;
				$t['salaire'] = $salaire;
				$t['cj_salaire'] = $cj_salaire;
				$t['loyers_percu'] = $loyers_percu;
				$t['autres_revenus'] = $autres_revenus;
				$t['montant_votre_loyer'] = $montant_votre_loyer;
				$t['montant_pension_versee'] = $montant_pension_versee;
				$t['FICP'] = $ficp;
				$t['deja_restructure'] = $deja_restructure;
				$t['dob'] = $dob;
				$t['nationalite'] = $nationalite;
				$t['profession'] = $profession;
				$t['secteur_activite'] = $secteur_activite;
				$t['contrat_travail'] = $contrat_de_travail;
				$t['anciennete'] = $anciennete;
				$t['cj_nom'] = $cj_nom;
				$t['cj_prenom'] = $cj_prenom;
				$t['cj_profession'] = $cj_profession;
				$t['cj_secteur_activite'] = $cj_secteur_activite;
				$t['cj_contrat_travail'] = $cj_contrat_de_travail;
				$t['cj_anciennete'] = $cj_anciennete;
				$t['civilite'] = $civilite;
				$t['nom'] = $nom;
				$t['prenom'] = $prenom;
				$t['adresse'] = $adresse;
				$t['pays'] = $pays;
				$t['cp'] = $cp;
				$t['ville'] = $ville;
				$t['tel_mobile'] = $telephone[0];
				$t['tel_domicile'] = $telephone[1];
				$t['email'] = $email;
				$t['mail_partenaire'] = 2;
				$t['type_locataire'] = ($locataire == 2) ? 1 : '';
			} else echo "capitaux restant du : " . ($capitaux_restant_dus_conso + $capitaux_restant_dus_immo) . "<br>
						salaire " . (int)$salaire . " salaire co emp " . (int)$cj_salaire . " loyer percu " . (int)$loyers_percu . " autre rev " . (int)$autres_revenus . "<br>
						ne satisfont pas le filtre : <br>capitaux restant du >= 7 000 && total_revenu >= 1100";
			// echo $ligne['ident'] . " : " . http_build_query($t) . "<hr />";
			// si filtres non passés

			if (isset($t['email'])) {
				debug($t, true);
				//http://www.devisprox.com/daemon_incoming.php?source=168328&idq=18
				//http://www.devisprox.com/daemon_incoming.php?mode=testemail&idq=18
				// check doublons
				$c = curl_init();
				curl_setopt($c, CURLOPT_URL, 'http://www.devisprox.com/daemon_incoming.php?mode=testemail&idq=18&email=' . $t['email']);
				// curl_setopt($c, CURLOPT_URL, 'http://www.samuist.com');
				curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
				// curl_setopt($c, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.17 (KHTML, like Gecko) Chrome/24.0.1312.52 Safari/537.17');
				curl_setopt($c, CURLOPT_AUTOREFERER, true);
				curl_setopt($c, CURLOPT_FOLLOWLOCATION, 1);
				curl_setopt($c, CURLOPT_VERBOSE, 1);
				curl_setopt($c, CURLOPT_SSL_VERIFYPEER, FALSE);
				curl_setopt($c, CURLOPT_SSL_VERIFYHOST, FALSE);
				curl_setopt($c, CURLOPT_CONNECTTIMEOUT, 50);
				curl_setopt($c, CURLOPT_TIMEOUT, 50);

				curl_setopt($c, CURLOPT_HEADER, false);
				$retour = curl_exec($c);
				echo "<br>-" . $retour . "-<br>";
				curl_close($c);
				debug($retour);

				if ($retour !== false) {
					// si l'email existe dans leurs BD et que dans la notre il à déjà été testé
					# 1 = existe ; 0 = n'existe pas
					if ((string)$retour == '1') {
						// set human reason
						$retour = 'doublon mail';
						// insert new row into leads_courtiers
						# info # l'information stoqué dans le champ `transmis_le` deviens maintenant `vérifié_le`
						$sql_query = "INSERT HIGH_PRIORITY INTO `leads_courtiers` (`id`, `code_courtier`, `id_devis`, `email`, `transmis_le`, `status`, `info`, `query`)
									VALUES (NULL, 'devisprox', '" . $ligne['ident'] . "', '" . $t['email'] . "', NOW(), 'error', '" . addslashes($retour) . "', NULL)";
						echo "<hr>";
						echo "error<br>";
						echo "doublon email : " . $t['email'] . "<br>";
						echo "<hr>";
						//echo $sql_query."<br>";
						$db_sp->query($sql_query);
						unset($sql_query);
						// clean up
						unset($c, $retour);
						// on retourne sans rien faire d'autre
						continue;
					} elseif ((string)$retour == '0') {

						// laisse passer
					} else {
						// une erreur saute ce lead
						continue;
					}
				}
				unset($c, $retour);
				// Initialisation de la ressource curl
				$c = curl_init();
				// L'url est celle de la page courante pour que le script s'appel lui même http://www.assurprox.com/daemon_incoming.php?source=geditech&idq=18
				curl_setopt($c, CURLOPT_URL, 'http://www.devisprox.com/daemon_incoming.php?source=168328&idq=18');
				// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
				curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
				// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
				curl_setopt($c, CURLOPT_HEADER, false);
				// On indique à curl d'envoyer une requete post
				curl_setopt($c, CURLOPT_POST, true);
				// On donne les paramêtre de la requete post
				echo "-------<br>";
				curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query($t));
				// On execute la requete
				$retour = curl_exec($c);
				// On a une erreur alors on l'a leve
				if ($retour === false or $retour == 'failed') {
					//$t_status = 'ko';
					$t_status = 'error';
					$t_info = curl_error($c) . ' ' . $retour;
					debug(curl_error($c), true);
				}
				// Si tout c'est bien passé on affiche le contenu de la requête
				else {
					$t_status = 'ok';
					$t_info = $retour;
				}
				$t_query = serialize($t);
				// On ferme la ressource
				curl_close($c);
				unset($c, $retour);

				// insert new row into leads_courtiers
				//$sql_query = "INSERT HIGH_PRIORITY INTO `leads_courtiers` (`id`, `code_courtier`, `id_devis`, `email`, `transmis_le`, `status`, `info`, `query`) VALUES (NULL, 'devisprox', '".$ligne['ident']."', '".$t['email']."', NOW(), '".$t_status."', '".addslashes($t_info)."', '".mysql_real_escape_string($t_query, $db_rdc)."');
				$sql_query = "INSERT HIGH_PRIORITY INTO `leads_courtiers` (`id`, `code_courtier`, `id_devis`, `email`, `transmis_le`, `status`, `info`, `query`) VALUES (NULL, 'devisprox', '" . $ligne['ident'] . "', '" . $t['email'] . "', NOW(), '" . $t_status . "', '" . addslashes($t_info) . "',
							'" . $db_sp->quote($t_query) . "');
							";
				echo "<hr>";
				echo $t_status . "<br>";
				echo $t_info . "<br>";
				if ($t_info == 'OK') echo " le lead " . $ligne['ident'] . " , " . $t['email'] . " a ete accepte!<br>";
				if ($t_info == 'KO') echo "REFUSE " . $ligne['ident'] . " , " . $t['email'];
				echo "<hr>";
				echo $sql_query . "<br>";
				$db_sp->query($sql_query);
				unset($sql_query);
				// update dateDistribution (leads_vendus_nouvodepart.php)
				//mysql_query(sprintf("UPDATE `dossier` SET `dateDistribution` = NOW() WHERE `ident` = '%d' LIMIT 1;", $ligne['ident']), $db_rdc) or die('#'.__line__.' - '.mysql_error($db_rdc), true);
				unset($t_status, $t_info, $t_query);
			}
		}
		unset($ligne);
	}
	//is_resource($q) and mysql_free_result($q);
	unset($q);
} else echo "Problème paramètre GET <br>";
