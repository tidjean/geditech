<!-- #!/usr/local/bin/php.ORIG.5_4 -->
<?php
$sapi_type = php_sapi_name();
if (substr($sapi_type, 0, 3) !== 'cli') {
    // restrict acces 82.245.98.245
    if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
        header('WWW-Authenticate: Basic realm="Restricted area"');
        header('HTTP/1.0 401 Unauthorized');
        print 'Unauthorized area';
        exit;
    }
}

# refresh
header('Refresh:1800;url=' . basename(__file__));
header('Refresh:600;url=' . basename(__file__));


// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
$path_parent_current_dir = dirname(dirname(__FILE__));
// includes
include_once ($path_parent_current_dir . '/inc/initializing.inc');
include_once ($path_parent_current_dir . '/inc/functions.inc');
include_once ($path_parent_current_dir . '/inc/lib.parser.inc');

// HTML URI constants
define('HTTP_HOST', env('HTTP_HOST'));
define('HTTP_PROTOCOL', 'http' . (env('HTTPS') ? 's' : '') . '://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)) . '/');

// include constants
include_once ($path_parent_current_dir . '/inc/http.inc');

// Classes
$parser = new Parser;
/*
  try {
  // On se connecte à MySQL
  $bdd_geditech = new PDO('mysql:host=sqlprive-rm319-001.privatesql;dbname=geditech;charset=utf8', 'geditech', 'Pthsknum24', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
  } catch (Exception $e) {
  // En cas d'erreur, on affiche un message et on arrête tout
  die('Erreur : ' . $e->getMessage());
  }
 */
include_once('../inc/db_sqlprive.inc');
$bdd_geditech = $db_sp;

$sql = "SELECT `ident`,`envoye_a` FROM `sc_relance`";
try {
    $res = $bdd_geditech->query($sql);
} catch (Exception $e) {
    $bdd_geditech = null;
    echo "Erreur sql : $sql<br>" . $e->getMessage();
}
while ($r = $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)) {
    $t_sc_relance[$r['ident']] = $r;
    $array_ident_in_sc_relance[] = $r['ident'];
}

// connect to db rachatdecredit.org
/*
  $db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
  mysql_select_db('rachatde');
  mysql_ping($db_rc) or die('Not connected on RDC');
  #mysql_query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;");
 */


if (isset($_GET['duplicate_lead']) and is_numeric($_GET['duplicate_lead'])) {

    $q = sprintf("SELECT `nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `anciennete_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `date_naissance_coemprunteur`, `profession_coemprunteur`, `anciennete_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `age_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `caf_parent`, `conge_dates`, `revenus_fonciers`, `pension_alimentaire_percue`, `APL`, `autres_revenus`, `nature_autres_revenus`, `Logement`, `loyer`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_rachete`, `total_solde_pret_immo_non_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_solde_pret_conso_non_rachete`, `total_mensuel_pret`, `montant_decouvert`, `montant_autres_dettes`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `bien_immo`, `Indivision`, `autres_biens`, `projet`, `montant_investissement`, `apport`, `montant_apport`, `motif`, `reex`, `moyen_connu`, `autres`, `commentaire`, `num`, `ip` FROM `dossier` WHERE `ident` = '%d' LIMIT 1;", $_GET['duplicate_lead']);
    #debug($q, true);

    $q = $db_sp->query($q);
    if ($q->rowCount()) {
        $t1 = $q->fetch();
        $t1['date'] = date('ymd');
        // run query
        $t1 = queryInsertRow('dossier', $t1);
        $t1 = str_replace(' NULL', " ''", $t1);
        #debug($t1, true);
        $db_sp->query($t1);
        // optimize
        unset($t1);
    }
    //is_resource($q) and mysql_free_result($q);
    unset($q);
}


/** * *********************************************************
 * send lead to devisprox via webservice
 * */
#if (isset($_GET['sale']) and $_GET['sale'] == 'devisprox' and isset($_GET['ident']) and is_numeric($_GET['ident'])) {
#
#    #return ('Développement en cours');
#
#    include_once ('functions_devisprox.inc');
#
#
#    // on récupere la liste des devis (envoyés ou non) depuis moins de 90 jours
#    $q = "
#    SELECT `id_devis`, `email`
#      FROM `leads_courtiers`
#     WHERE `code_courtier` = 'devisprox'
#       AND DATE_FORMAT(`transmis_le`, '%Y-%m-%d') >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)
#  GROUP BY `email`
#    ;";
#    #debug($q, true);
#
#    $q = $db_sp->query($q));
#
#    $already_sended_devisprox = array();
#
#    // on récupére les mails envoyés
#    if ((bool)$q->rowCount()) {
#        while ($t = $q->fetch()) {
#            $t['email'] = strtolower($t['email']);
#            $already_sended_devisprox[$t['email']] = $t['id_devis'];
#        }
#        unset($t);
#    }
#    is_resource($q) and mysql_free_result($q);
#    unset($q);
#
#
#    $q = sprintf("
#    SELECT *
#      FROM `dossier`
#     WHERE `ident` = '%d'
#       /*AND `date` = DATE_FORMAT(NOW(), '%%y%%m%%d')*/
#       AND ( `total_solde_pret_conso_racheter` NOT IN ('','0','1') OR ( `total_solde_pret_immo_rachete` NOT IN ('','0','1') AND `montant_autres_dettes` NOT IN ('','0','1') ))
#       AND `moyen_connu` NOT LIKE '%%ui'
#     LIMIT 1
#    ;", abs((int)$_GET['ident']));
#    #debug($q, true);
#
#    $q = $db_rc->query($q));
#
#    if ($q->rowCount()) {
#        while ($ligne = $q->fetch()) {
#            #debug($ligne, true);
#
#            // si ce mail existe dans la table des leads_courtiers, on continue
#            if (isset($already_sended_devisprox[$ligne['email']])) {
#                // optimization
#                unset($already_sended_devisprox[$ligne['email']]);
#                debug('#'.__line__.' '.$ligne['email'].' - existe'.PHP_EOL);
#                // continue
#                continue;
#            }
#
#
#            //sleep(10);
#            $locataire = locataire($ligne['Logement'], $ligne['loyer']);
#            $detail_projet = detail_projet($ligne['montant_mensualite_pret_immo']);
#            $estimation_patrimoine = $estimation_par = '';
#            if ($locataire == 1) { //echo $ligne['bien_immo'];
#                $estimation_patrimoine = estimation_patrimoine($ligne['bien_immo']);
#                $estimation_par = 3; //pas de champ dans la base faisant reference à qui à fait l'estimation.
#            }
#            $projet_seul = projet_seul($ligne['nom_coemprunteur']);
#            $situation_famille = situation_famille($ligne['situation_famille']);
#            $nbre_enfant = nbre_enfant($ligne['nombre_enfants']);
#            $dob_enf = dob_enf($ligne['nombre_enfants']);
#            $nb_credit_conso = rand(2, 4);
#            $montant_remboursement_mensuel_conso = montant_remboursement_mensuel_conso($ligne['total_mensuel_pret']);
#
#            $capitaux_restant_dus_conso = capitaux_restant_dus_conso($ligne['total_solde_pret_conso_racheter'], $ligne['montant_autres_dettes']);
#            $nb_credit_immo = nb_credit_immo($ligne['montant_mensualite_pret_immo']); //si montant alors nb_credit_immo=1;
#            $montant_remboursements_mensuel_immo = montant_remboursements_mensuel_immo($ligne['montant_mensualite_pret_immo']);
#            $capitaux_restant_dus_immo = capitaux_restant_dus_immo($ligne['total_solde_pret_immo_rachete']);
#            //$tresorerie="&tresorerie=0";
#            $salaire = $ligne['Revenus_nets_imposables'];
#            if (($ligne['nom_coemprunteur']) != "")
#                $cj_salaire = $ligne['Revenus_nets_imposables2'];
#            else
#                $cj_salaire = "";
#            if ($ligne['caf_parent'] != 0 && is_nombre($ligne['caf_parent']))
#                $allocation_famill = $ligne['caf_parent'];
#            else
#                $allocation_famill = "";
#
#            if ($ligne['revenus_fonciers'] != 0 && is_nombre($ligne['revenus_fonciers']))
#                $loyers_percu = $ligne['revenus_fonciers'];
#            else
#                $loyers_percu = "";
#
#            if (is_nombre($ligne['autres_revenus']) && $ligne['autres_revenus'] != 0)
#                $autres_revenus = $ligne['autres_revenus'];
#            else
#                $autres_revenus = "";
#
#            if ($ligne['loyer'] != 0 && is_nombre($ligne['loyer']))
#                $montant_votre_loyer = $ligne['loyer'];
#            else
#                $montant_votre_loyer = "";
#
#            if ($ligne['pension_alimentaire_versee'] != 0 && is_nombre($ligne['pension_alimentaire_versee']))
#                $montant_pension_versee = $ligne['pension_alimentaire_versee'];
#            else
#                $montant_pension_versee = "";
#
#            $ficp = ($ligne['moyen_connu'] == "oui")?1:2;
#
#            $deja_restructure = ($ligne['motif'] == 'oui'?1:2); // ce champ vaut rac_deja_fait;
#
#            list($year, $month, $day) = explode("-", $ligne['date_naissance_emprunteur']);
#            $dob = $year."-".$month."-".$day;
#            $nationalite = 1;
#
#            $profession = profession($ligne['profession_emprunteur'], "&profession=");
#            $secteur_activite = 18;
#
#            $contrat_de_travail = contrat_travail($ligne['type_contrat_emprunteur'], "&contrat_travail=");
#            $anciennete = anciennete($ligne['anciennete_emprunteur'], "&anciennete=");
#
#            if ($ligne['nom_coemprunteur'] != "") {
#                $cj_nom = $ligne['nom_coemprunteur'];
#                $cj_prenom = $ligne['prenom_coemprunteur'];
#                list($year, $month, $day) = explode("-", $ligne['date_naissance_coemprunteur']);
#                $cj_dob = $year."-".$month."-".$day;
#                $cj_profession = profession($ligne['profession_coemprunteur'], "&cj_profession=");
#                $cj_secteur_activite = 18;
#                $cj_contrat_de_travail = contrat_travail($ligne['type_contrat_coemprunteur'], "&cj_contrat_travail=");
#                $cj_anciennete = anciennete($ligne['anciennete_coemprunteur'], "&cj_anciennete=");
#            }
#            else {
#                $cj_nom = "";
#                $cj_prenom = "";
#                $cj_dob = "";
#                $cj_profession = "";
#                $cj_secteur_activite = "";
#                $cj_contrat_de_travail = "";
#                $cj_anciennete = "";
#                $cj_salaire = 0;
#            }
#            $civilite = 1;
#            $nom = $ligne['nom_emprunteur'];
#            $prenom = $ligne['prenom_emprunteur'];
#            $adresse = $ligne['adresse'];
#            $pays = pays($ligne['code_postal']);
#
#            $cp = (strlen($ligne['code_postal']) == 5)?$ligne['code_postal']:"";
#
#            $ville = $ligne['ville'];
#
#            $telephone = telephone($ligne['portable'], $ligne['telephone']);
#            $tresorerie = $ligne['montant_investissement'];
#            $email = $ligne['email'];
#            $mail_partenaire = "&mail_partenaire=2";
#            $url = "";
#            //$url=$ligne['ident']." ";
#
#            #debug('Filtres pas passés : 10000 =< '.($capitaux_restant_dus_conso + $capitaux_restant_dus_immo).' ; 1300 =< '.((int)$salaire + (int)$cj_salaire + (int)$loyers_percu + (int)$autres_revenus).' ');
#
#            if (($capitaux_restant_dus_conso + $capitaux_restant_dus_immo >= 10000) and ((int)$salaire + (int)$cj_salaire + (int)$loyers_percu + (int)$autres_revenus) >= 1300) {
#
#                $t = array();
#                $t['locataire'] = $locataire;
#                $t['detail_projet'] = $detail_projet;
#                $t['estimation_patrimoine'] = $estimation_patrimoine;
#                $t['estimation_par'] = $estimation_par;
#                $t['projet_seul'] = $projet_seul;
#                $t['situation_famille'] = $situation_famille;
#                $t['nbre_enfant'] = $nbre_enfant;
#                for ($i = 1; $i <= $nbre_enfant; $i++) {
#                    $t['dob_enf'.$i] = "0000-00-00";
#                }
#                unset($i);
#                $t['nb_credit_conso'] = $nb_credit_conso;
#                $t['montant_remboursements_mensuel_conso'] = $montant_remboursement_mensuel_conso;
#                $t['capitaux_restant_dus_conso'] = $capitaux_restant_dus_conso;
#                $t['nb_credit_immo'] = $nb_credit_immo;
#                $t['montant_remboursements_mensuel_immo'] = $montant_remboursements_mensuel_immo;
#                $t['capitaux_restant_dus_immo'] = $capitaux_restant_dus_immo;
#                $t['tresorerie'] = $tresorerie;
#                $t['salaire'] = $salaire;
#                $t['cj_salaire'] = $cj_salaire;
#                $t['loyers_percu'] = $loyers_percu;
#                $t['autres_revenus'] = $autres_revenus;
#                $t['montant_votre_loyer'] = $montant_votre_loyer;
#                $t['montant_pension_versee'] = $montant_pension_versee;
#                $t['FICP'] = $ficp;
#                $t['deja_restructure'] = $deja_restructure;
#                $t['dob'] = $dob;
#                $t['nationalite'] = $nationalite;
#                $t['profession'] = $profession;
#                $t['secteur_activite'] = $secteur_activite;
#                $t['contrat_travail'] = $contrat_de_travail;
#                $t['anciennete'] = $anciennete;
#                $t['cj_nom'] = $cj_nom;
#                $t['cj_prenom'] = $cj_prenom;
#                $t['cj_profession'] = $cj_profession;
#                $t['cj_secteur_activite'] = $cj_secteur_activite;
#                $t['cj_contrat_travail'] = $cj_contrat_de_travail;
#                $t['cj_anciennete'] = $cj_anciennete;
#                $t['civilite'] = $civilite;
#                $t['nom'] = $nom;
#                $t['prenom'] = $prenom;
#                $t['adresse'] = $adresse;
#                $t['pays'] = $pays;
#                $t['cp'] = $cp;
#                $t['ville'] = $ville;
#                $t['tel_mobile'] = $telephone[0];
#                $t['tel_domicile'] = $telephone[1];
#                $t['email'] = $email;
#                $t['mail_partenaire'] = 2;
#                $t['type_locataire'] = ($locataire == 2)?1:'';
#            }
#            #echo $ligne['ident']." : ".http_build_query($t)."<hr />";
#
#
#            // si filtres non passés
#            if (isset($t)) {
#                #debug($t, true);
#
#                // check doublons
#                $c = curl_init();
#                curl_setopt($c, CURLOPT_URL, 'http://www.devisprox.com/daemon_incoming.php?mode=testemail&idq=18&email='.$t['email']);
#                curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
#                curl_setopt($c, CURLOPT_HEADER, false);
#                $retour = curl_exec($c);
#                curl_close($c);
#                #debug($retour);
#                if ($retour !== false) {
#                    // si l'email existe dans leurs BD et que dans la notre il à déjà été testé
#                    # 1 = existe ; 0 = n'existe pas
#                    if ((string )$retour == '1') {
#
#                        // set human reason
#                        $retour = 'nous avons deja une demande de ce client pour ce produit.';
#
#                        // insert new row into leads_courtiers
#                        # info # l'information stoqué dans le champ `transmis_le` deviens maintenant `vérifié_le`
#                        $sql_query = "
#                        INSERT HIGH_PRIORITY INTO `leads_courtiers` (`id`, `code_courtier`, `id_devis`, `email`, `transmis_le`, `status`, `info`, `query`)
#                        VALUES (NULL, 'devisprox', '".$ligne['ident']."', '".$t['email']."', NOW(), 'error', '".addslashes($retour)."', NULL);
#                        ";
#                        mysql_query($sql_query);
#                        unset($sql_query);
#
#                        // clean up
#                        unset($c, $retour);
#
#                        // on retourne sans rien faire d'autre
#                        continue;
#                    }
#                    elseif ((string )$retour == '0') {
#                        // laisse passer
#                    }
#                    else {
#                        // une erreur saute ce lead
#                        continue;
#                    }
#                }
#                unset($c, $retour);
// Initialisation de la ressource curl
#    $c = curl_init();
#                // L'url est celle de la page courante pour que le script s'appel lui même
#                curl_setopt($c, CURLOPT_URL, 'http://www.assurprox.com/daemon_incoming.php?source=geditech&idq=18');
#                // On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
#                curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
#                // On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
#                curl_setopt($c, CURLOPT_HEADER, false);
#                // On indique à curl d'envoyer une requete post
#                curl_setopt($c, CURLOPT_POST, true);
#                // On donne les paramêtre de la requete post
#                curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query($t));
#                // On execute la requete
#                $retour = curl_exec($c);
#                // On a une erreur alors on l'a leve
#                if ($retour === false or $retour == 'failed') {
#                    $t_status = 'ko';
#                    $t_info = curl_error($c).' '.$retour;
#                    #debug(curl_error($c), true);
#                }
#                // Si tout c'est bien passé on affiche le contenu de la requête
#                else {
#                    $t_status = 'ok';
#                    $t_info = $retour;
#                }
#                $t_query = serialize($t);
#
#                // On ferme la ressource
#                curl_close($c);
#
#                unset($c, $retour);
#
#
#                // insert new row into leads_courtiers
#                $sql_query = "
#                INSERT HIGH_PRIORITY INTO `leads_courtiers` (`id`, `code_courtier`, `id_devis`, `email`, `transmis_le`, `status`, `info`, `query`)
#                VALUES (NULL, 'devisprox', '".$ligne['ident']."', '".$t['email']."', NOW(), '".$t_status."', '".addslashes($t_info)."', '".mysql_real_escape_string($t_query, $db_rc)."');
#                ";
#                mysql_query($sql_query);
#                unset($sql_query);
#
#                // update dateDistribution (leads_vendus_nouvodepart.php)
#                mysql_query(sprintf("UPDATE `dossier` SET `dateDistribution` = NOW() WHERE `ident` = '%d' LIMIT 1;", $ligne['ident']);
#
#                unset($t_status, $t_info, $t_query);
#            }
#        }
#        unset($ligne);
#    }
#
#    is_resource($q) and mysql_free_result($q);
#    unset($q);
#
#}


/** * *********************************************************
 * send lead to placedesleads via webservice
 * */
if (isset($_GET['sale']) and $_GET['sale'] == 'placedesleads' and isset($_GET['ident']) and is_numeric($_GET['ident'])) {

    #return ('Développement en cours');
    // on récupere la liste des devis (envoyés ou non) depuis moins de 90 jours
    $q = "SELECT `id_devis`, `email`
	FROM `leads_courtiers`
	WHERE `code_courtier` = 'placedesleads'
	AND DATE_FORMAT(`transmis_le`, '%Y-%m-%d') >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)
	GROUP BY `email`
	;";
    #debug($q, true);

    $q = $db_sp->query($q);

    $already_sended_placedesleads = array();

    // on récupére les mails envoyés
    if ((bool) $q->rowCount()) {
        while ($t = $q->fetch()) {
            $t['email'] = strtolower($t['email']);
            $already_sended_placedesleads[$t['email']] = $t['id_devis'];
        }
        unset($t);
    }
    //is_resource($q) and mysql_free_result($q);
    unset($q);

    $q = sprintf("SELECT *
	FROM `dossier`
	WHERE `ident` = '%d'
	/*AND `date` = DATE_FORMAT(NOW(), '%%y%%m%%d')*/
	LIMIT 1
	;", abs((int) $_GET['ident']));
    #debug($q, true);

    $q = $db_sp->query($q);

    if ($q->rowCount()) {
        while ($ligne = $q->fetch()) {

            // fix
            function_exists('_strtolower') and $ligne = array_map('_strtolower', $ligne);
            function_exists('trim') and $ligne = array_map('trim', $ligne);
            function_exists('stripslashes') and $ligne = array_map('stripslashes', $ligne);
            #debug($ligne, true);
            // si ce mail existe dans la table des leads_courtiers, on continue
            if (isset($already_sended_placedesleads[$ligne['email']])) {
                // optimization
                unset($already_sended_placedesleads[$ligne['email']]);
                debug('#' . __line__ . ' ' . $ligne['email'] . ' - existe' . PHP_EOL);
                // continue
                continue;
            }

            // filters
            # revenus > 2500
            if (($ligne['Revenus_nets_imposables'] + $ligne['Revenus_nets_imposables2'] + $ligne['autres_revenus']) < 1400) {
                #continue;
            }
            # crd > 30000
            if (($ligne['total_solde_pret_conso_racheter'] + $ligne['montant_autres_dettes'] + $ligne['total_solde_pret_immo_rachete'] + $ligne['montant_investissement']) < 15000) {
                #continue;
            }
            # DOM TOM
            if (strlen($ligne['code_postal']) == 5 and in_array(substr($ligne['code_postal'], 0, 2), array('97', '98'))) {
                continue;
            }
            # Locataires vivant dans ces départements sont exclus :  04 48 70 47
            if (strpos($ligne['Logement'], 'ocataire') !== false and strlen($ligne['code_postal']) == 5 and in_array(substr($ligne['code_postal'], 0, 2), array(
                        '118',
                        '146'))) {
                #continue;
            }
            # Artisans et professions libérales sont exclus remplacer dans les guillement 'travailleur'
            if (strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], '') !== false //
            //     or strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'independant') !== false //
            //   or strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'arti') !== false //
            //    or strpos($ligne['profession_emprunteur'].' '.$ligne['type_contrat_emprunteur'], 'chef') !== false //
            ) {
                #continue;
            }


            // fix
            # 1 Célibataire; 2 Concubin, pacsé; 3 Marié; 4 Divorcé, séparé; 5 Veuf
            if (strpos($ligne['situation_famille'], 'libataire') !== false) {
                $ligne['situation_famille'] = '1';
            } elseif (strpos($ligne['situation_famille'], 'oncubin') !== false or strpos($ligne['situation_famille'], 'nion') !== false) {
                $ligne['situation_famille'] = '2';
            } elseif (strpos($ligne['situation_famille'], 'mari') !== false or strpos($ligne['situation_famille'], 'pacs') !== false) {
                $ligne['situation_famille'] = '3';
            } elseif (strpos($ligne['situation_famille'], 'separe') !== false or strpos($ligne['situation_famille'], 'divorc') !== false) {
                $ligne['situation_famille'] = '4';
            } elseif (strpos($ligne['situation_famille'], 'veu') !== false) {
                $ligne['situation_famille'] = '5';
            } elseif ($ligne['situation_famille'] == '' and $ligne['coemprunteur_date_naissance'] != '') {
                $ligne['situation_famille'] = '2';
            } else {
                $ligne['situation_famille'] = '1';
            }

            # 1 Salarié cadre; 2 Salarié non cadre; 3 Fonctionnaire cadre; 4 Fonctionnaire non cadre; 5 Enseignant; 6 Commercant; 7 Agriculteur; 8 Artisan; 9 Chef d'entreprise; 10 Profession libérale sédentaire; 11 Profession libérale non sédentaire; 12 VRP; 13 Militaire; 14 Ouvrier; 15 Intermittant du spectable; 16 Forain; 17 Etudiant; 18 Retraité; 19 Sans activité professionelle; 20 Autre
            ## emprunteur
            if (strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'cdi') !== false) {
                $ligne['profession_emprunteur'] = '2';
                $ligne['type_contrat_emprunteur'] = '1';
            } elseif (strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'cdd') !== false) {
                $ligne['profession_emprunteur'] = '2';
                $ligne['type_contrat_emprunteur'] = '2';
            } elseif (strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'fonctionnaire') !== false //
                    or strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'public') !== false //
            ) {
                $ligne['profession_emprunteur'] = '3';
                $ligne['type_contrat_emprunteur'] = '1';
            } elseif (strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'retrait') !== false) {
                $ligne['profession_emprunteur'] = '18';
                #$ligne['type_contrat_emprunteur'] = '4';
                # valori cdi
                #$ligne['profession_emprunteur'] = '2';
                $ligne['type_contrat_emprunteur'] = '1';
            } elseif (strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'rim') !== false) {
                $ligne['profession_emprunteur'] = '14';
                $ligne['type_contrat_emprunteur'] = '3';
            } elseif (strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'rmi') !== false) {
                $ligne['profession_emprunteur'] = '15';
                $ligne['type_contrat_emprunteur'] = '2';
            } elseif (strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'travailleur') !== false //
                    or strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'independant') !== false //
                    or strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'chef') !== false //
            ) {
                $ligne['profession_emprunteur'] = '9';
                $ligne['type_contrat_emprunteur'] = '4';
            } elseif (strpos($ligne['profession_emprunteur'] . ' ' . $ligne['type_contrat_emprunteur'], 'autre') !== false) {
                $ligne['profession_emprunteur'] = '20';
                $ligne['type_contrat_emprunteur'] = '4';
            }


            ## coemprunteur
            if (strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'cdi') !== false) {
                $ligne['profession_coemprunteur'] = '2';
                $ligne['type_contrat_coemprunteur'] = '1';
            } elseif (strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'cdd') !== false) {
                $ligne['profession_coemprunteur'] = '2';
                $ligne['type_contrat_coemprunteur'] = '2';
            } elseif (strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'fonctionnaire') !== false //
                    or strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'public') !== false //
            ) {
                $ligne['profession_coemprunteur'] = '3';
                $ligne['type_contrat_coemprunteur'] = '1';
            } elseif (strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'retrait') !== false) {
                $ligne['profession_coemprunteur'] = '18';
                #$ligne['type_contrat_coemprunteur'] = '4';
                # valori cdi
                #$ligne['profession_coemprunteur'] = '2';
                $ligne['type_contrat_coemprunteur'] = '1';
            } elseif (strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'rim') !== false) {
                $ligne['profession_coemprunteur'] = '14';
                $ligne['type_contrat_coemprunteur'] = '3';
            } elseif (strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'rmi') !== false) {
                $ligne['profession_coemprunteur'] = '15';
                $ligne['type_contrat_coemprunteur'] = '2';
            } elseif (strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'travailleur') !== false //
                    or strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'independant') !== false //
                    or strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'chef') !== false //
            ) {
                $ligne['profession_coemprunteur'] = '9';
                $ligne['type_contrat_coemprunteur'] = '4';
            } elseif (strpos($ligne['profession_coemprunteur'] . ' ' . $ligne['type_contrat_coemprunteur'], 'autre') !== false) {
                $ligne['profession_coemprunteur'] = '20';
                $ligne['type_contrat_coemprunteur'] = '4';
            }


            $ligne['moyen_connu'] = ($ligne['moyen_connu'] == 'oui' ? '1' : '0'); // 0 Non; 1 Oui
// 1 Propriétaire; 2 Locataire; 3 Hébergé à titre gratuit; 4 Logement de fonction; 5 Autres
            if (strpos($ligne['Logement'], 'ocataire') !== false) {
                $ligne['Logement'] = '2';
            } elseif (strpos($ligne['Logement'], 'propri') !== false) {
                $ligne['Logement'] = '1';
            } elseif (strpos($ligne['Logement'], 'heberg') !== false or strpos($ligne['Logement'], 'loge') !== false) {
                if (strpos($ligne['Logement'], 'fam') !== false) {
                    $ligne['Logement'] = '3';
                } elseif (strpos($ligne['Logement'], 'employeur') !== false or strpos($ligne['Logement'], 'fonction') !== false) {
                    $ligne['Logement'] = '4';
                } else {
                    $ligne['Logement'] = '5';
                }
            }


            $ligne['_coemprunteur'] = ($ligne['Revenus_nets_imposables2'] > 100 ? '1' : '0'); // 0 Non; 1 Oui
// champs non utilisés
// `ident`, `age_enfants`, `conge_dates`, `nature_autres_revenus`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_non_rachete`, `total_solde_pret_conso_non_rachete`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `Indivision`, `autres_biens`, `projet`, `apport`, `montant_apport`, `motif`, `reex`, `autres`, `commentaire`, `date`, `num`, `ip`


            $d = array();
            $d['webservice_key'] = '2ba1bb232e7907ba5a263ee056c4e71b';
            $d['reference_civility'] = '1';
            $d['last_name'] = $ligne['nom_emprunteur'];
            $d['first_name'] = $ligne['prenom_emprunteur'];
            $d['address'] = $ligne['adresse'];
            $d['zipcode'] = $ligne['code_postal'];
            $d['city'] = $ligne['ville'];
            $d['birth_date'] = $ligne['date_naissance_emprunteur'];
            $d['reference_family_situation'] = $ligne['situation_famille'];
            $d['reference_profession'] = $ligne['profession_emprunteur'];
            $d['email'] = $ligne['email'];
            $d['phone_number_mobile'] = $ligne['portable'];
            $d['phone_number_office'] = '';
            $d['phone_number_home'] = $ligne['telephone'];
            $d['fax_number'] = '';
            $d['reference_zipcode_short'] = '';
            $d['insee_code'] = '';
            $d['reference_preferred_contact_time'] = 'anytime'; // morning; noon; afternoon; evening; week_end; anytime
            $d['misc'] = '';
            $d['date_create'] = date('Y-m-d H:i:s');
            $d['reference_product_refunding_credit_contract'] = $ligne['type_contrat_emprunteur'];
            $d['employment_date'] = $ligne['anciennete_emprunteur'];
            $d['monthly_net_income'] = $ligne['Revenus_nets_imposables'];
            $d['monthly_other_income'] = (int) $ligne['caf_parent'] + (int) $ligne['revenus_fonciers'] + (int) $ligne['pension_alimentaire_percue'] + (int) $ligne['APL'] + (int) $ligne['autres_revenus'];
            $d['monthly_loads_amount'] = $ligne['loyer'];
            $d['debt_ratio'] = ''; // taux d'endettement
            $d['reference_product_refunding_credit_children'] = $ligne['nombre_enfants'];
            $d['reference_product_refunding_credit_consumer_credit_number'] = 0;
            if ($ligne['total_mensuel_pret'] > 100)
                $d['reference_product_refunding_credit_consumer_credit_number'] = rand(3, 5); // nombre de credits conso
            $d['consumer_monthly_credit_amount'] = $ligne['total_mensuel_pret'];
            $d['consumer_total_outstanding_amount'] = $ligne['total_solde_pret_conso_racheter'];
            $d['reference_product_refunding_credit_mortgage_credit_number'] = (int) ((string) $ligne['total_solde_pret_immo_rachete'] > '1000');
            $d['mortgage_monthly_credit_amount'] = $ligne['montant_mensualite_pret_immo'];
            $d['mortgage_total_outstanding_amount'] = $ligne['total_solde_pret_immo_rachete'];
            $d['other_total_amount'] = $ligne['montant_autres_dettes'] + $ligne['montant_decouvert'];
            if ((int) $ligne['montant_investissement'] < 3000 && (int) $ligne['total_mensuel_pret'] > 100) {
                $montant_tresorerie = rand(29, 35);
                $ligne['montant_investissement'] = $montant_tresorerie * 100;
            }
            $d['extra_cash_total_amount'] = $ligne['montant_investissement'];
            $d['reference_product_refunding_credit_ficp'] = $ligne['moyen_connu'];
            $d['reference_product_refunding_credit_real_estate_situation'] = $ligne['Logement'];
            $d['real_estate_value'] = $ligne['bien_immo'];
            $d['real_estate_purchase_date'] = '';
            $d['reference_product_refunding_credit_coborrower'] = $ligne['_coemprunteur'];
            $d['reference_product_refunding_credit_coborrower_civility'] = '';
            $d['coborrower_first_name'] = $ligne['nom_coemprunteur'];
            $d['coborrower_last_name'] = $ligne['prenom_coemprunteur'];
            $d['coborrower_birth_date'] = $ligne['date_naissance_coemprunteur'];
            $d['reference_product_refunding_credit_coborrower_profession'] = $ligne['profession_coemprunteur'];
            $d['reference_product_refunding_credit_coborrower_contract'] = $ligne['type_contrat_coemprunteur'];
            $d['coborrower_employment_date'] = $ligne['anciennete_coemprunteur'];
            $d['coborrower_monthly_net_income'] = $ligne['Revenus_nets_imposables2'];
            $d['coborrower_monthly_loads_amount'] = ''; //
            $d['ID_delivery'] = '';


// Initialisation de la ressource curl
            $c = curl_init();
// L'url est celle de la page courante pour que le script s'appel lui même
            curl_setopt($c, CURLOPT_URL, 'https://www.placedesleads.com/post/import/584/');
// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
            curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
            curl_setopt($c, CURLOPT_HEADER, false);
// On indique à curl d'envoyer une requete post
            curl_setopt($c, CURLOPT_POST, true);
// On donne les paramêtre de la requete post
            curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query($d));
// On execute la requete
            $retour = curl_exec($c);

            $json = json_decode($retour, true);
// On a une erreur alors on l'a leve
            /*
              - "1" : import ok
              - "0" : échec technique
              - "3" : doublon ou faux numéro, le lead n'est pas importé
              - "4" : aucun partenaire n'accepte le lead, le lead n'est pas importé
             */
            if ($retour === false or (string) $json["status_code"] == '0') {
                $t_status = 'ok';
                $t_info = curl_error($c) . ' ' . $retour;
                debug(curl_error($c), true);
            }
// Si tout c'est bien passé on affiche le contenu de la requête
            elseif ((string) $json["status_code"] == '1') {
                $t_status = 'ok';
                $t_info = '1';

                // update dateDistribution (leads_vendus_nouvodepart.php)
                $db_sp->query(sprintf("UPDATE `dossier` SET `dateDistribution` = NOW() WHERE `ident` = '%d' LIMIT 1;", $ligne['ident']));
            } elseif ((string) $json["status_code"] == '3') {
                $t_status = 'ok';
                $t_info = $json["status_code"] . ' ' . $json["status_label"] . ' doublon';
            } elseif ((string) $json["status_code"] == '4') {
                $t_status = 'ok';
                $t_info = 'invendu';
            } else {
                $t_status = 'ok';
                $t_info = $retour;
            }
            $t_query = serialize($d);
//c'est dans le else ou quand le 
            unset($retour);
// On ferme la ressource
            curl_close($c);
            unset($c);
            unset($d);

#debug($t_info);


            /**
             *  *********** envoye manuelle ******************************
             */
// insert new row into leads_courtiers
            $sql_query = "INSERT HIGH_PRIORITY INTO `leads_courtiers` (`id`, `code_courtier`, `id_devis`, `email`, `transmis_le`, `status`, `info`, `query`)
VALUES (NULL, 'placedesleads', '" . $ligne['ident'] . "', '" . $ligne['email'] . "', NOW(), '" . $t_status . "', '" . $t_info . "', " . $db_sp->quote($t_query) . ");
";
            $db_sp->query($sql_query);

            unset($sql_query);

            unset($t_status, $t_info, $t_query);
        }
        unset($ligne);
    }

//is_resource($q) and mysql_free_result($q);
    unset($q);
}


// on récupere la liste des devis (envoyés ou non) depuis moins de 90 jours
#$q = "
#    SELECT `id_devis`, `email`
#      FROM `leads_courtiers`
#     WHERE `code_courtier` = 'devisprox'
#       AND DATE_FORMAT(`transmis_le`, '%Y-%m-%d') >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)
#  GROUP BY `email`
#    ;";
##debug($q, true);
#
#$q = $db_sp->query($q));
#
#$already_sended_devisprox = array();
#
#// on récupére les mails envoyés
#if ((bool)$q->rowCount()) {
#    while ($t = $q->fetch()) {
#        $t['email'] = strtolower($t['email']);
#        $already_sended_devisprox[$t['email']] = $t['id_devis'];
#    }
#    unset($t);
#}
#is_resource($q) and mysql_free_result($q);
#unset($q);
#debug($already_sended_devisprox);
// on récupere la liste des devis (envoyés ou non) depuis moins de 90 jours
$q = "SELECT `id_devis`, `email`
FROM `leads_courtiers`
WHERE `code_courtier` IN ('placedesleads', 'placedesleads_scv2')
AND DATE_FORMAT(`transmis_le`, '%Y-%m-%d') >= DATE_SUB(CURDATE(), INTERVAL 60 DAY)
GROUP BY `email`
;";
#debug($q, true);
$q = $db_sp->query($q);

$already_sended_placedesleads = array();

// on récupére les mails envoyés
if ((bool) $q->rowCount()) {
    while ($t = $q->fetch()) {
        $t['email'] = strtolower($t['email']);
        $already_sended_placedesleads[$t['email']] = $t['id_devis'];
    }
    unset($t);
}
//is_resource($q) and mysql_free_result($q);
unset($q);
#debug($already_sended_placedesleads);
// reset
$requetes = array();
// get courtiers from DB
$q = "SELECT `idcli`, `login`, `requete` FROM `client` WHERE `login` != '' ORDER BY `login`";
// run query
$q = $db_sp->query($q);
// if results
if ((bool) $q->rowCount()) {
    // while
    while ($r = $q->fetch()) {
        $requetes[$r['login']] = $r['requete'];
    }
    unset($r);
}
//is_resource($q) and mysql_free_result($q);
unset($q);

// tpl
$l = array();
$l['http_autofull'] = HTTP_AUTOFULL;
$l['href_actualizer'] = '<a href="' . INDEX . '">actualizer (F5)</a>';

//query AND ( LEFT(`date_naissance_emprunteur`, 4) >= '1957' OR LEFT(`date_naissance_coemprunteur`, 4) >= '1957' )
#
#    IF((
#                  ( `total_solde_pret_conso_racheter` NOT IN ('','0','1') OR ( `total_solde_pret_immo_rachete` NOT IN ('','0','1') AND `montant_autres_dettes` NOT IN ('','0','1') ) )
#                 AND LOWER(`moyen_connu`) NOT LIKE '%%ui%%'
#                  AND LOWER(`autres`) NOT LIKE '%%ui%%'
#                  AND (`total_solde_pret_conso_racheter` + `total_solde_pret_immo_rachete`) >= 15000
#                  AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2`) >= 1500
#                  AND LOWER(CONCAT(`profession_emprunteur`, `type_contrat_emprunteur`, `profession_coemprunteur`, `type_contrat_coemprunteur`)) REGEXP '(cdi|foncti|retrait|prof)'
#                 )
#                , 1, 0) as `href_devisprox`,
#         IF((
#                (`num` != 'a')
#                AND (LOWER(`autres`) != 'oui' OR LOWER(`moyen_connu`) != 'oui')
#                AND ( LOWER(`type_contrat_emprunteur`) REGEXP '(cdi|fonctionnaire|public|independant)' OR LOWER(`type_contrat_coemprunteur`) REGEXP '(cdi|fonctionnaire|public|independant)' )
#                AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement` - `montant_apport` + `total_solde_pret_immo_rachete`) >= '15000'
#                AND ( `total_solde_pret_conso_racheter` NOT IN ('','0') OR `montant_autres_dettes` NOT IN ('','0') )
#                AND LOWER(`Logement`) = 'proprietaire'
#                AND `code_postal` NOT REGEXP '^(04|05|13|83|84)'
#                ), 1, 0) as `href_hubert`,
#	IF(( `ident` >= 0 and
#  `code_postal` REGEXP '^(78|92)'
#		), 1, 0) as `href_MJM`,
#   IF((
#                (LOWER(`autres`) != 'oui' AND LOWER(`moyen_connu`) != 'oui')
#                AND ( LOWER(`type_contrat_emprunteur`) REGEXP '(cdi|fonctionnaire|public|retrait)' OR LOWER(`type_contrat_coemprunteur`) REGEXP '(cdi|fonctionnaire|public|retrait)' )
#                AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement`) >= '15000' AND reex !='non'
#                AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus` >= '1300')
#                ), 1, 0) as `href_123credit`,
#	IF((
#				(LOWER(`autres`) != 'oui' OR LOWER(`moyen_connu`) != 'oui')
#				AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement`) >= '15000'
#				AND logement!='proprietaire'
#                AND logement!='heberge'
#				AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus` >= '1300')
#				AND (
#					LOWER(`type_contrat_emprunteur`) REGEXP '(cdi|fonctionnaire|public|retrait)'
#					OR LOWER(`type_contrat_coemprunteur`) REGEXP '(cdi|fonctionnaire|public|retrait)'
#					OR LOWER(  `profession_emprunteur` ) REGEXP  '(retraite)'
#					OR LOWER(  `profession_coemprunteur` ) REGEXP  '(retraite)'
#				)
#				), 1, 0) as `href_bdc_conso`,
#IF((
#                `total_solde_pret_immo_rachete` NOT IN ('','0') AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` ) >= '12000' ), 1, 0) as `href_impact1`,

if (empty($_GET['value'])) {
    $_GET['value'] = 0;
}
$q = sprintf("SELECT
`ident`, `email`, `num`, `date`,
`nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `anciennete_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `date_naissance_coemprunteur`, `profession_coemprunteur`, `anciennete_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `situation_famille`, `nombre_enfants`, `age_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `caf_parent`, `conge_dates`, `revenus_fonciers`, `pension_alimentaire_percue`, `APL`, `autres_revenus`, `nature_autres_revenus`, `Logement`, `loyer`, `hebergement`, `pension_alimentaire_versee`, `age_enfants_concernes`, `total_solde_pret_immo_rachete`, `total_solde_pret_immo_non_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_solde_pret_conso_non_rachete`, `total_mensuel_pret`, `montant_decouvert`, `montant_autres_dettes`, `Nature_dettes`, `retard_echeance_credits`, `rachat_credit`, `bien_immo`, `Indivision`, `autres_biens`, `projet`, `montant_investissement`, `apport`, `montant_apport`, `motif`, `reex`, `moyen_connu`, `autres`, `commentaire`, `ip`,
`sDistribution`, `dateDistribution`,
IF((
	LOWER(`Logement`) REGEXP '(ropri|ocatair)' AND
	`code_postal` NOT REGEXP '^(20[12][0-9]{2}|(97[1-6]|98[4678])[0-9]{2})' AND
	(`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus`>= 1400) AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement` + `total_solde_pret_immo_rachete`) >= 15000 AND LOWER(`moyen_connu`) NOT LIKE '%%ui%%' AND LOWER(`autres`) NOT LIKE '%%ui%%' ), 1, 0) as `href_placedesleads`,
	IF((
		(LOWER(`autres`) != 'oui' AND LOWER(`moyen_connu`) != 'oui')
		AND (LEFT(code_postal,2) NOT IN (97,98))
		AND ( LOWER(situation_famille)!='separe')
		AND ( LOWER(logement) REGEXP '(loc|prop|emp)')
		AND ((unix_timestamp(current_date) - unix_timestamp(`date_naissance_emprunteur`))/(3600*24*366) BETWEEN 25 AND 75)
		AND (
			(LOWER(logement) REGEXP '(loc|emp)'
			AND `total_solde_pret_conso_racheter` BETWEEN 15000 AND 100000
			AND LOWER(`type_contrat_emprunteur`) REGEXP  '(foncti|cdi|retra)'
			AND loyer/(`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus` ) < 0.3
			)
			OR(
				LOWER(logement) REGEXP '(propr)'
				AND `total_solde_pret_conso_racheter` > 15000
				AND (LOWER(`type_contrat_emprunteur`) REGEXP  '(foncti|cdi|retra)'
				OR profession_emprunteur REGEXP '(entreprise|lib.rale|artisan|commer.ant|assistante)')
				)
				)
				AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus` >= '1400')
				AND (`pension_alimentaire_versee` ='' OR `pension_alimentaire_versee`='3') /* pension_alimentaire_versee correspond au nombre de credit conso a racheter*/
			), 1, 0) as `href_creditimmo`,
			IF((
				(LOWER(`autres`) != 'oui')
				AND (LEFT(code_postal,2) NOT IN (97,98))
				AND (( CAST(`total_solde_pret_immo_rachete` as unsigned) + CAST(`total_solde_pret_conso_racheter` as unsigned)) >= '125000' AND ( CAST(`total_solde_pret_conso_racheter` as unsigned) > '12500') OR CAST(`total_solde_pret_conso_racheter` as unsigned) > '12500')
				AND `total_mensuel_pret` !=''
				AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` >= '1400')
				AND (  LOWER(  `type_contrat_emprunteur` ) NOT REGEXP  '(chomeur|sans profession|sans_profession)')
				AND (  LOWER(  `type_contrat_coemprunteur` ) NOT REGEXP  '(chomeur|sans profession|sans_profession)')
			), 1, 0) as `href_central_finance`,
            
            	IF((
				(LOWER(`autres`) != 'oui')
				AND (LEFT(code_postal,2) NOT IN (97,98))
				AND (( CAST(`total_solde_pret_immo_rachete` as unsigned) + CAST(`total_solde_pret_conso_racheter` as unsigned) + CAST(`montant_autres_dettes` as unsigned) + CAST(`montant_investissement` as unsigned)) >= '30000' AND ( CAST(`total_solde_pret_conso_racheter` as unsigned)  + CAST(`montant_autres_dettes` as unsigned) + CAST(`montant_investissement` as unsigned) >= '15000')  OR CAST(`total_solde_pret_conso_racheter` as unsigned)+ CAST(`montant_autres_dettes` as unsigned) + CAST(`montant_investissement` as unsigned)>= '25000') 
				AND `total_mensuel_pret` !=''
				AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` >= '1800')
				AND (  LOWER(  `type_contrat_emprunteur` ) NOT REGEXP  '(chomeur|sans profession|sans_profession)')
				AND (  LOWER(  `type_contrat_coemprunteur` ) NOT REGEXP  '(chomeur|sans profession|sans_profession)')
			), 1, 0) as `href_solutioncredit`,
            
			IF((
				(`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement` + `total_solde_pret_immo_rachete`) >= '7000'
				AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus`) >= 1100
				AND LOWER(CONCAT(`profession_emprunteur`, `type_contrat_emprunteur`, `profession_coemprunteur`, `type_contrat_coemprunteur`)) REGEXP '(cdd|cdi|foncti|retrait|prof|independant)'
			), 1, 0) as `href_devisprox`,
			IF((
				(LOWER(`autres`) != 'oui' AND (LOWER(`moyen_connu`) != 'oui' OR LOWER(`Logement`) LIKE '%%prop%%'))
				AND (`total_solde_pret_conso_racheter` + `montant_autres_dettes` + `montant_investissement` - `montant_apport` + `total_solde_pret_immo_rachete`) >= '12000'
				AND (`Revenus_nets_imposables` >= '1300' OR (`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus` >= '1300'))
			), 1, 0) as `href_bcfinance`,
			IF((
				(`Revenus_nets_imposables` + `Revenus_nets_imposables2` + `autres_revenus`) >= 1700
			), 1, 0) as `href_platinium`,

				IF((
				(LOWER(`autres`) != 'oui')
				AND (LEFT(code_postal,2) NOT IN (97,98))
				AND (( CAST(`total_solde_pret_immo_rachete` as unsigned) + CAST(`total_solde_pret_conso_racheter` as unsigned)+ CAST(`montant_autres_dettes` as unsigned) + CAST(`montant_investissement` as unsigned) >= '30000' ))
				AND (`Revenus_nets_imposables` + `Revenus_nets_imposables2` >= '1300')
				AND (  LOWER(  `type_contrat_emprunteur` ) NOT REGEXP  '(chomeur|sans profession|sans_profession)')
				AND (  LOWER(  `type_contrat_coemprunteur` ) NOT REGEXP  '(chomeur|sans profession|sans_profession)')
			), 1, 0) as `href_rescuefinance`, 
					`traitement`
					FROM `dossier`
					WHERE `date` >= '%d'
					/*ident BETWEEN 445093 AND 445098*/
					/*AND `sDistribution` != ''
					AND `sDistribution` IS NOT NULL
					AND `sDistribution` NOT LIKE '%%VIDE%%'
					AND `sDistribution` NOT LIKE '%%DOUBLON%%'
					AND `sDistribution` NOT LIKE '%%0000-00-00%%'
					AND `sDistribution` NOT LIKE '%%devisprox%%'*/
					/*AND `num` != 'Geditech'*/
					ORDER BY `ident`
					", date('ymd', strtotime('-' . $_GET['value'] . ' day', time())));
//	AND LOWER(`moyen_connu`) != 'oui'
//		AND LOWER(`autres`) != 'oui'
//IF((
//				LOWER(`autres`) != 'oui' AND LOWER(`moyen_connu`) != 'oui'
//				AND (LEFT(`pension_alimentaire_versee`,1) BETWEEN 2 AND 9)
//				AND (`total_solde_pret_conso_racheter` >= 22000)
//				AND (`total_solde_pret_immo_rachete` <=100)
//				AND (LEFT(`code_postal`,2) NOT IN ('97','98','99'))
//				AND (
//					((unix_timestamp(current_date) - unix_timestamp(`date_naissance_emprunteur`))/(3600*24*366)  BETWEEN 20 and 72)
//					OR
//					((unix_timestamp(current_date) - unix_timestamp(`date_naissance_coemprunteur`))/(3600*24*366)  BETWEEN 20 and 72)
//					)
//				),1,0) as `href_neodevis_conso`,
//				IF((
//					LOWER(`autres`) != 'oui' AND LOWER(`moyen_connu`) != 'oui'
//					AND (`total_solde_pret_conso_racheter`> 100 AND `total_solde_pret_immo_rachete` > 100)
//					AND (`total_solde_pret_conso_racheter` + total_solde_pret_immo_rachete >= 22000)
//					AND (LEFT(`code_postal`,2) NOT IN ('97','98','99'))
//					AND (
//						((unix_timestamp(current_date) - unix_timestamp(`date_naissance_emprunteur`))/(3600*24*366)  BETWEEN 20 and 72)
//						OR
//						((unix_timestamp(current_date) - unix_timestamp(`date_naissance_coemprunteur`))/(3600*24*366)  BETWEEN 20 and 72)
//						)
//					),1,0) as `href_neodevis_immo`,



$l['valueday'] = '<a href="http://www.geditech.com/apps/stats_ventes.php?value=0">1 jour</a>
					<a href="http://www.geditech.com/apps/stats_ventes.php?value=1">2 jours</a>
					<a href="http://www.geditech.com/apps/stats_ventes.php?value=2">3 jours</a>
					<a href="http://www.geditech.com/apps/stats_ventes.php?value=3">4 jours</a>
					<a href="http://www.geditech.com/apps/stats_ventes.php?value=4">5 jours</a>';
#debug($q, true);
// run query
$q = $db_sp->query($q);

// if results
if ((bool) $q->rowCount()) {
    // while
    while ($r = $q->fetch()) {

        // fix
        $r['email'] = strtolower($r['email']);


        // filtres devisprox
        /**
         *   if ((bool)$r['href_devisprox'] and ((int)$r['total_solde_pret_conso_racheter'] + (int)$r['montant_autres_dettes'] + (int)$r['total_solde_pret_immo_rachete']) >= 15000 and ((int)$r['Revenus_nets_imposables'] + (int)$r['Revenus_nets_imposables2'] + (int)$r['revenus_fonciers'] + (int)$r['autres_revenus']) >= 1500) {
         *             $r['href_devisprox'] = 1;
         *         }
         */
        //if ((bool)$r['href_bdc_conso']){
        //	if (strlen($r['code_postal']) == 5 && substr($r['code_postal'], 0, 2)=='99') $r['href_hsc_bdc_conso']=0; // filtre code_postal n'apparaissant pas dans la requete
        //}

        if ((bool) $r['href_placedesleads']) {

            // filters
            # revenus < 1500
            if (($r['Revenus_nets_imposables'] + $r['Revenus_nets_imposables2']) < 1200) {
                $r['href_placedesleads'] = 0;
            }
            # crd conso < 70000
            elseif ($r['total_solde_pret_conso_racheter'] < 12000) {
                $r['href_placedesleads'] = 0;
            }
            # crd > 30000
            # elseif (($r['total_solde_pret_conso_racheter'] + $r['total_solde_pret_immo_rachete']) < 30000) {
            #$r['href_placedesleads'] = 0;
            # }
            # DOM TOM
            elseif (strlen($r['code_postal']) == 5 and in_array(substr($r['code_postal'], 0, 2), array('97', '98'))) {
                #$r['href_placedesleads'] = 0;
            }
            # Locataires vivant dans ces départements sont exclus :  04 48 70 47
            elseif (strpos($r['Logement'], 'ocataire') !== false and strlen($r['code_postal']) == 5 and in_array(substr($r['code_postal'], 0, 2), array(
                        '104',
                        '148'))) {
                #$r['href_placedesleads'] = 0;
            }
            # Artisans et professions libérales sont exclus
            elseif (strpos($r['profession_emprunteur'] . ' ' . $r['type_contrat_emprunteur'], 'travailleur') !== false //
                    or strpos($r['profession_emprunteur'] . ' ' . $r['type_contrat_emprunteur'], 'independant') !== false //
            #  or strpos($r['profession_emprunteur'].' '.$r['type_contrat_emprunteur'], 'arti') !== false //
            #   or strpos($r['profession_emprunteur'].' '.$r['type_contrat_emprunteur'], 'chef') !== false //
            ) {
                #$r['href_placedesleads'] = 0;
            }


            // age emprunteur pas moins de 27
            substr($r['date_naissance_emprunteur'], 0, 4) != '0000' and date('Y') - substr($r['date_naissance_emprunteur'], 0, 4) < 24 and $r['href_placedesleads'] = 0;
            // profession et contrat
            #!(bool)preg_match('~(cdi|cdd|foncti|retrait)~i', $r['profession_emprunteur'].$r['type_contrat_emprunteur']) and $r['href_placedesleads'] = 0;
            // if locataire crd conso doit etre moins de 70001
            #strpos($r['Logement'], 'ocatair') !== false and $r['total_solde_pret_conso_racheter'] > 70000 and $r['href_placedesleads'] = 0;
        }


        // par defaut
        #$r[''] = 1;
        // tpl
        $_l = array();

        $_l['ident'] = $r['ident'];
        $_l['email'] = $r['email'];
        
        if (((int) $r['total_solde_pret_conso_racheter'] + (int) $r['montant_autres_dettes']) < 100 and ( (int) $r['total_solde_pret_immo_rachete'] > 1000)) {
            $_l['type'] = 'renego';
        } elseif (((int) $r['total_solde_pret_conso_racheter'] + (int) $r['montant_autres_dettes']) > 1000 and ( (int) $r['total_solde_pret_immo_rachete'] > 1000)) {
            $_l['type'] = 'immo';
        } elseif (((int) $r['total_solde_pret_conso_racheter'] + (int) $r['montant_autres_dettes']) > 1000 and ( (int) $r['total_solde_pret_immo_rachete'] < 1000)) {
            $_l['type'] = 'conso';
        } else {
            $_l['type'] = '???';
        }
        $_l['num'] = $r['num'];
        $_l['date'] = $r['date'];
        $_l['moyen_connu'] = $r['moyen_connu'];
        $_l['total_ventes'] = 0;
        $_l['montant_total'] = 0;
        $_l['dateDistribution'] = $r['dateDistribution'];
        #$_l[''] = $r[''];


        $_l['preview'] = stripslashes(print_r($r, true));
        $_l['preview'] = substr($_l['preview'], 7);
        $_l['preview'] = substr($_l['preview'], 0, -2);
        $_l['preview'] = trim($_l['preview'], "\n");
        $_l['preview'] = str_replace(array(
            '<',
            '>',
            "'",
            '"'), array(
            '&lt;',
            '&gt;',
            '&#39;',
            '&quot;'), $_l['preview']);
        #$_l['preview'] = nl2br($_l['preview']);
        $_l['preview'] = str_replace("\n", ' ', $_l['preview']);
        $_l['preview'] = str_replace('"', '&quot;', $_l['preview']);
        $_l['preview'] = htmlspecialchars($_l['preview']);
        //$_l['preview'] = str_replace('<br /><br />', '<br />', $_l['preview']);


        $_l['preview'] = '<span class="tooltip" title="' . $_l['preview'] . '">DATA</span>'.'&nbsp;&nbsp;&nbsp;&nbsp;ficp:'.$r['moyen_connu'];

        /**
         *  **************************************************************************
         */
        #$r['ident'] == '158173' and debug($r['href_devisprox']);
        // si ce mail existe dans la table des leads_courtiers
        # if (isset($already_sended_devisprox[$r['email']])) {
        #            // optimization
        #            unset($already_sended_devisprox[$r['email']]);
        #            $r['href_devisprox'] = null;
        #        }
        #
        #
        #        if ((bool)$r['href_devisprox']) {
        #            (bool)preg_match('~^(97[1-6]|98[4678])[0-9]{2}$~', $r['code_postal']) and $r['href_devisprox'] = 0;
        #        }
        #   if ((bool)$r['href_devisprox']) {
        #             #$_l['href_sale_devisprox'] = sprintf('<a href="%1$s?sale=devisprox&amp;ident=%2$d#ident%2$d">vends à DevisProx</a>', INDEX, $r['ident']);
        #        }
        #        elseif (is_null($r['href_devisprox'])) {
        #            #$_l['href_sale_devisprox'] = '<a href="javascript:void(0)">déjà vendu ou doublon chez DevisProx</a>';
        #        }
        #        else {
        #            #$_l['href_sale_devisprox'] = '<a href="javascript:void(0)" title="CRD >= 15000; revenus >= 1500; contrat IN (cdi|foncti|retrait|prof); FICP/autre != oui; DOM-TOM">ne conviens pas à DevisProx</a>';
        #        }

        /**
         *  **************************************************************************
         */
        // si ce mail existe dans la table des leads_courtiers
        if (isset($already_sended_placedesleads[$r['email']])) {
            // optimization
            unset($already_sended_placedesleads[$r['email']]);
            $r['href_placedesleads'] = null;
        }

        if ((bool) $r['href_placedesleads']) {
            $_l['href_sale_placedesleads'] = sprintf('<a href="%1$s?value=' . $_GET['value'] . '&sale=placedesleads&amp;ident=%2$d#ident%2$d">vends à PlaceDesLeads</a>', INDEX, $r['ident']);
        } else {
            #$_l['href_sale_placedesleads'] = '<a href="javascript:void(0)">déjà vendu à PlaceDesLeads</a>';
        }
        //if ((bool)$r['href_panoranet']){
        //			 $_l['href_panoranet'] = sprintf('<a href="%1$s?sale=panoranet&amp;ident=%2$d#ident%2$d" target="_blank">vends à Panoranet</a>', 'http://www.geditech.com/script_courtier/sale_panoranet.php', $r['ident']);
        //		}
        //	if ((bool)$r['href_bdc_conso']){
        //	 $_l['href_bdc_conso'] = sprintf('<a href="%1$s?sale=bdc_conso&amp;ident=%2$d#ident%2$d" target="_blank">vends à BDC Conso</a>', 'http://www.geditech.com/script_courtier/sale_bdc_conso.php', $r['ident']);
        //	}
        //if ((bool)$r['href_impact1'] and strpos($r['traitement'], 'impact1|') === false) {
        // if ((bool)$r['href_impact1']){
        //	$_l['href_sale_impact1'] = sprintf('<a href="%1$s?sale=impact1&amp;ident=%2$d#ident%2$d" target="_blank">vends à Impact1</a>', 'http://www.geditech.com/script_courtier/sale_impact1.php', $r['ident']);
        //   }
        // if ((bool)$r['href_123credit'] and strpos($r['traitement'], '123credit|') === false) {
        //            $_l['href_sale_123credit'] = sprintf('<a href="%1$s?sale=123credit&amp;ident=%2$d#ident%2$d" target="_blank">vends à 123credit</a>', 'http://www.rachatdecredit.org/script_courtier/sale_123credit.php', $r['ident']);
        //        }
        //   if ((bool)$r['href_hubert'] and strpos($r['traitement'], 'hubert|') === false) {
        //            $_l['href_sale_hubert'] = sprintf('<a href="%1$s?sale=Hubert15&amp;ident=%2$d#ident%2$d" target="_blank">vends à hubert</a>', 'http://www.rachatdecredit.org/script_courtier/sale_hubert.php', $r['ident']);
        //        }
        //if ((bool)$r['href_lasolutionavoscredits'] and strpos($r['traitement'], 'lasolutionavoscredits|') === false) {
        //            $_l['href_sale_lasolutionavoscredits'] = sprintf('<a href="%1$s?sale=lasolutionavoscredits&amp;ident=%2$d#ident%2$d" target="_blank">vends à sol-vos-credits</a>', 'http://www.rachatdecredit.org/script_courtier/sale_lasolutionavoscredits.php', $r['ident']);
        //        }
        //if ((bool)$r['href_MJM'] and strpos($r['traitement'], 'MJM|') === false) {
        //  $_l['href_sale_MJM'] = sprintf('<a href="%1$s?sale=MJM&amp;ident=%2$d#ident%2$d" target="_blank">vends à MJM</a>', 'http://www.rachatdecredit.org/script_courtier/sale_mjm.php', $r['ident']);
        //}
        //	if ((bool)$r['href_bcfinance'] and strpos($r['traitement'], 'bcfinance|') === false) {
//										$_l['href_sale_bcfinance'] = sprintf('<a href="%1$s?ident=%2$d" target="_blank">vends à bcfinance</a>', 'http://www.rachatdecredit.org/affilies/bcfinance/webservice_bc_finance.php', $r['ident']);
//									}

        if ((bool) $r['href_creditimmo'] and strpos($r['traitement'], 'credit_immo|') === false) {
            //$_l['href_sale_creditimmo'] = sprintf('<a href="%1$s?ident=%2$d" target="_blank">vends à credit immo</a>', 'http://www.rachatdecredit.org/affilies/webservice_credit_immo.php', $r['ident']);
            $_l['href_sale_creditimmo'] = sprintf('<a href="%1$s?sale=credit_immo&amp;ident=%2$d#ident%2$d" target="_blank">vends à credit immo</a>', 'http://www.geditech.com/script_courtier/sale_credit_immo.php', $r['ident']);
        }

        if ((bool) $r['href_platinium'] and strpos($r['traitement'], 'platinium|') === false) {
            $_l['href_sale_platinium'] = sprintf('<a href="%1$s?sale=platinium&amp;ident=%2$d#ident%2$d" target="_blank">vends à Platinium</a>', 'http://www.rachatdecredit.org/script_courtier/sale_platinium.php', $r['ident']);
        }

        if ((bool) $r['href_central_finance'] and strpos($r['traitement'], 'central_finance|') === false) {
            $_l['href_central_finance'] = sprintf('<a href="%1$s?sale=central_finance&amp;ident=%2$d#ident%2$d" target="_blank">vends à Central Finance</a>', 'http://www.geditech.com/script_courtier/sale_central_finance.php', $r['ident']);
        }

        if ((bool) $r['href_solutioncredit'] and strpos($r['traitement'], 'solutioncredit|') === false) {
            $_l['href_solutioncredit'] = sprintf('<a href="%1$s?sale=solutioncredit&amp;ident=%2$d#ident%2$d" target="_blank">vends à Solution credit</a>', 'http://www.geditech.com/script_courtier/sale_solutioncredit.php', $r['ident']);
        }

        if (strpos($r['traitement'], 'smilefinance') === false) {
            $_l['href_smilefinance'] = sprintf('<a href="%1$s?sale=smilefinance&amp;ident=%2$d#ident%2$d" target="_blank">vends à Smilefinance</a>', 'http://www.geditech.com/script_courtier/sale_smilefinance.php', $r['ident']);
        }

        if ((bool) $r['href_rescuefinance'] and strpos($r['traitement'], 'rescuefinance|') === false) {
            $_l['href_rescuefinance'] = sprintf('<a href="%1$s?sale=rescuefinance&amp;ident=%2$d#ident%2$d" target="_blank">vends à Rescuefinance</a>', 'http://www.geditech.com/script_courtier/sale_rescuefinance.php', $r['ident']);
        }

        if ((bool) $r['href_devisprox'] and strpos($r['traitement'], 'devisprox|') === false) {
            $_l['href_sale_devisprox'] = sprintf('<a href="%1$s?sale=devisprox&amp;ident=%2$d#ident%2$d" target="_blank">vends à Devisprox</a>', 'http://www.geditech.com/script_courtier/sale_devisprox.php', $r['ident']);
        }
        //		if ((bool)$r['href_neodevis_conso']) {
//										$_l['href_sale_neodevis_conso'] = sprintf('<a href="%1$s?sale=neodevis_conso&amp;ident=%2$d#ident%2$d" target="_blank">vends à Neodevis_conso</a>', 'http://www.geditech.com/script_courtier/sale_neodevis_conso.php', $r['ident']);
//									}
//									if ((bool)$r['href_neodevis_immo']) {
//										$_l['href_sale_neodevis_immo'] = sprintf('<a href="%1$s?sale=neodevis_immo&amp;ident=%2$d#ident%2$d" target="_blank">vends à Neodevis_immo</a>', 'http://www.geditech.com/script_courtier/sale_neodevis_immo.php', $r['ident']);
//									}
        //echo $_l['href_sale_neodevis_conso']."<br>";
        //$_l['href_envoi_donnee_par_mail'] = sprintf('<a href="%1$s?ident=%2$d" target="_blank">envoi données</a>', 'http://www.geditech.com/script_courtier/sale_by_mail_to_c2finance.php', $r['ident']);
        $style_option = "";
        if (!isset($t_sc_relance[$r['ident']]))
            $style_option = "style='display:none;'";
        $envoye_a = $t_sc_relance[$r['ident']]['envoye_a'];
        $_l['href_envoi_donnee_par_mail'] = "
									<select $style_option id='send_mail_" . $r['ident'] . "' class='send_mail'>
									<option value='send mail'>envoi données</option>";
        $findme = 'CIB';
        $pos = strpos($envoye_a, $findme);
        if ($pos === false)
            $_l['href_envoi_donnee_par_mail'] .= "<option value='indicateur@cibfinance.fr'>CIB</option>";
        $findme = 'Mon-Credit-A-credit';
        $pos = strpos($envoye_a, $findme);
        if ($pos === false)
            $_l['href_envoi_donnee_par_mail'] .= "<option value='agence@c2-finances.fr'>Mon-Credit-A-credit</option>";
        $_l['href_envoi_donnee_par_mail'] .= "<option value='dupebe.arnaud@gmail.com'>arnaud</option>
									<option value='marcrenaudeaux@gmail.com'>marc</option>
									</select>";
        $_l['modifier'] = '<a target="_blank" href="modifier.php?ident=' . $r['ident'] . '">modifier</a>';
        if (!isset($t_sc_relance[$r['ident']]))
            $_l['selectionner_lead'] = "<button type='button' id='select_lead_" . $r['ident'] . "' onclick='select_lead(\"" . $r['ident'] . "\",\"stat_vente\")'>selectionner</button>";

        $req_selct_result = $bdd_geditech->prepare('SELECT * FROM sc_leads_processed WHERE ident = :ident ');
        $req_selct_result->execute(array('ident' => $r['ident']));

        while ($donnees = $req_selct_result->fetch()) {
            $result = $donnees['result'];
        }

        $req_selct_result->closeCursor(); // Termine le traitement de la requête

        $_l['result'] = $result;

        //print_r($l);
        // deja vendu
        $_already_sale = array();

        //query
        $q1 = sprintf("SELECT `id`, `code_courtier`, `type_vente`, `vendu_le`, `prix` FROM `stats_leads_vendus` WHERE `ident` = '%d' AND `email` = '%s' ORDER BY `id`;", $r['ident'], $r['email']);
        // run query
        $q1 = $db_sp->query($q1);

        // if results
        if ((bool) $q1->rowCount()) {
            // while
            while ($r1 = $q1->fetch()) {

                // deja vendu
                if (substr($r1['code_courtier'], 0, 4) == 'hsc_') {
                    $_already_sale[substr($r1['code_courtier'], 4)] = true;
                } else {
                    $_already_sale[$r1['code_courtier']] = true;
                }


                $_l['total_ventes'] += 1; #(int)preg_match('~(echec|invendu|rejected|doublon|deja)~i', $r1['info']);
                $_l['montant_total'] += $r1['prix'];

                // fix href_sale_devisprox
                $r1['code_courtier'] == 'devisprox' and $_l['href_sale_devisprox'] = ''; #'<a href="javascript:void(0)">déjà vendu à DevisProx</a>';
                // fix href_sale_prosante
                #  strpos($r1['code_courtier'], 'prosante') !== false and $_l['href_sale_prosante'] = ''; #'<a href="javascript:void(0)">déjà vendu à Prosante</a>';
                // fix hrefs
                isset($_l['href_sale_' . $r1['code_courtier']]) and $_l['href_sale_' . $r1['code_courtier']] = '';
                /*
                  $r1['code_courtier'] == 'impact1' and $_l['href_sale_impact1'] = '';
                  $r1['code_courtier'] == 'tousnoscredits5' and $_l['href_sale_tousnoscredits5'] = '';

                  $r1['code_courtier'] == 'impact1' and $_l['href_sale_impact1'] = '';
                 */
                $r1['code_courtier'] == 'lasolutionavoscredits' and $_l['href_sale_lasolutionavoscredits'] = '';

                $r1['code_courtier'] == 'MJM' and $_l['href_sale_MJM'] = '';

                $r1['code_courtier'] == '123credit' and $_l['href_sale_123credit'] = '';
                /*
                  $r1['code_courtier'] == 'platinium' and $_l['href_sale_platinium'] = '';
                 */
                strpos($r1['code_courtier'], 'placedesleads') !== false and $_l['href_sale_placedesleads'] = '';



                isset($requetes[$r1['code_courtier']]) and $r1['requete'] = sprintf('<span class="tooltip" title="%s">voir les filtres</span>', $requetes[$r1['code_courtier']]);


                # show if vente HSC
                strpos($r['traitement'], $r1['code_courtier'] . '|') !== false and is_null($r1['type_vente']) and $r1['code_courtier'] .= ' <em>(vente hsc)</em>';
                # type_vente
                strpos($r['traitement'], $r1['code_courtier'] . '|') !== false and ! is_null($r1['type_vente']) and $r1['code_courtier'] .= ' <em>(' . $r1['type_vente'] . ')</em>';


                // append
                $_l['tbody'][] = $r1;
            }
            unset($r1);
        } else {
            $r['date'] < date('ymd') and $_l['href_duplicate_lead'] = sprintf('<a href="%1$s?duplicate_lead=%2$d#ident%2$d">duplicate lead</a>', INDEX, $r['ident']);
        }

        // optimize
        //is_resource($q1) and mysql_free_result($q1);
        unset($q1);

        //query
        $q1 = sprintf("SELECT `id`, `code_courtier`, `transmis_le`, `info` FROM `leads_courtiers` WHERE `id_devis` = '%d' AND `email` = '%s' AND `status` = 'ok' ORDER BY `transmis_le`;", $r['ident'], $r['email']);
        // run query
        $q1 = $db_sp->query($q1);

        // if results
        if ((bool) $q1->rowCount()) {
            // while
            while ($r1 = $q1->fetch()) {

                if (isset($_already_sale[$r1['code_courtier']])) {
                    continue;
                }

                $r1['style_color_red'] = ' style="background-color:#FCE0E0; font-style:italic;"';

                #$r1['code_courtier'] .= ' (invendu)';
                // append
                $_l['tbody'][] = $r1;
            }
            unset($r1);
        }
        // optimize
        //is_resource($q1) and mysql_free_result($q1);
        unset($q1);

        // deja vendu
        unset($_already_sale);

        // fix
        $_l['montant_total'] = number_format($_l['montant_total'], 2, '.', ' ');

        // append
        $l['leads'][] = $_l;
        unset($_l);

        krsort($l['leads']);

        #$r['ident'] == '161237' and debug($r, true);
    }
    unset($r);
}

// optimize
//is_resource($q) and mysql_free_result($q);
unset($q);

// parse
print $parser->parse('../tpl/apps_stats_ventes.tpl', $l);
unset($l);

// close db
//mysql_ping($db_sp) and mysql_close($db_sp);
unset($db_sp);
// ~EOF~
