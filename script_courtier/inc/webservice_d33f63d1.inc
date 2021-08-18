<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


/**
* Variables utilisés
* $l - lead
* $c - courtier
*
**/


$t_fields = array();
$t_fields['key_ident_prefeo'] = 'd102e0951fd26a5c4c61e622134ce5c9';
$t_fields['id'] = $l['id'];
$t_fields['visitor_type'] = $l['logement'];
$t_fields['cost_immo'] = $l['valeur_immo'];
if ((int)$t_fields['cost_immo']==0) $t_fields['cost_immo']=($l['immo_mens'] * 270);

// ($l['immo_mens'] * 250)
$t_fields['coemp'] = '';
$t_fields['situ_family'] = $l['etat_civil'];
$t_fields['nb_child'] = $l['nb_enf'];
$t_fields['visitor_civ'] = '';
$t_fields['visitor_lastname'] = $l['e_nom'];
$t_fields['visitor_firstname'] = $l['e_prenom'];
$t_fields['visitor_yearborn'] = $l['e_dob'];
$t_fields['visitor_yearborn_long'] = $l['e_dob'];
$t_fields['visitor_address'] = $l['adresse'];
$t_fields['visitor_cp'] = $l['cp'];
$t_fields['visitor_city'] = $l['ville'];
$t_fields['visitor_phone'] = $l['tel_gsm'].$l['tel_fix'];
$t_fields['visitor_email'] = $l['email'];
$t_fields['emp_problem'] = $l['ficp'].$l['ib'];
$t_fields['emp_job'] = $l['e_contrat'].$l['e_profession'];
$t_fields['emp_salary'] = $l['e_revenus'];
$t_fields['emp_old'] = $l['e_anciennete'];
$t_fields['emp_cumul'] = $l['e_revenus'];
$t_fields['emp_caf'] = $l['rev_caf'] + $l['rev_apl'];
$t_fields['emp_alim'] = $l['rev_pens_alim'];
$t_fields['coemp_problem'] = '';
$t_fields['coemp_job'] = $l['c_contrat'].$l['c_profession'];
$t_fields['coemp_salary'] = $l['c_revenus'] + $l['rev_autre'];
$t_fields['coemp_old'] = $l['c_anciennete'];
$t_fields['coemp_cumul'] = $l['c_revenus'];
$t_fields['cost_rest'] = $l['conso_crd'];
$t_fields['cost_bymonth_conso'] = $l['conso_mens'];
$t_fields['cost_other'] = $l['dep_pens_alim'];
$t_fields['cost_rest_immo'] = $l['immo_crd'];
$t_fields['cost_bymonth_immo'] = $l['immo_mens'];
$t_fields['cost_home'] = $l['loyer'];
$t_fields['amount'] = $l['tresorerie'];
$t_fields['visitor_comment'] = $l['commentaires'];
$t_fields['date_arrived'] = '';
$t_fields['date_submitted'] = $l['created_on'];
$t_fields['fields_more'] = '';
$t_fields['pid'] = 'Geditech';


// default values
$t_fields['coemp'] = '0';
$t_fields['coemp_problem'] = '1';
$t_fields['visitor_civ'] = '4';


// translate values


/*
clé : visitor_type
1 Locataire
2 Logé à titre gratuit
3 Logement de fonction
4 Propriétaire
5 Autres
*/
//TODO: respect logical order
#(bool)preg_match('~()~',$t_fields['visitor_type'])
if ($t_fields['visitor_type'] == 'locataire') {
  $t_fields['visitor_type'] = '1';
}
elseif ($t_fields['visitor_type'] == 'heberge' //
or $t_fields['visitor_type'] == 'heberge_tiers' //
or $t_fields['visitor_type'] == 'loge' //
or $t_fields['visitor_type'] == 'loge par la famille' //
or $t_fields['visitor_type'] == 'loge a titre gracieux' //
or false !== strpos($t_fields['visitor_type'], 'loge') //
) {
  $t_fields['visitor_type'] = '2';
}
elseif (false !== strpos($t_fields['visitor_type'], 'employeur')) {
  $t_fields['visitor_type'] = '3';
}
elseif ($t_fields['visitor_type'] == 'proprietaire') {
  $t_fields['visitor_type'] = '4';
}
else {
  $t_fields['visitor_type'] = '5';
}


/*
clé : situ_family
1 Célibataire
2 Instance de divorce / séparé
3 Divorcé(e)
4 Marié(e)
5 Union libre
6 PACS
7 Veuf(ve)
8 Valeur inconnue (utilisation restreinte)
*/
//TODO: respect logical order
#(bool)preg_match('~()~',$t_fields['situ_family'])
if ((bool)preg_match('~(celibataire)~', $t_fields['situ_family'])) {
  $t_fields['situ_family'] = '1';
}
elseif ((bool)preg_match('~(separe)~', $t_fields['situ_family'])) {
  $t_fields['situ_family'] = '2';
}
elseif ((bool)preg_match('~(divorc)~', $t_fields['situ_family'])) {
  $t_fields['situ_family'] = '3';
}
elseif ((bool)preg_match('~(mari)~', $t_fields['situ_family'])) {
  $t_fields['situ_family'] = '4';
}
elseif ((bool)preg_match('~(libre|concubin)~', $t_fields['situ_family'])) {
  $t_fields['situ_family'] = '5';
}
elseif ((bool)preg_match('~(pacs)~', $t_fields['situ_family'])) {
  $t_fields['situ_family'] = '6';
}
elseif ((bool)preg_match('~(veuf|veuv)~', $t_fields['situ_family'])) {
  $t_fields['situ_family'] = '7';
}
else {
  # ne pas utiliser la valeur 8 car erreur
  #____$t_fields['situ_family'] = '8';
  $t_fields['situ_family'] = '1';
}


/*
clé : visitor_civ
1 M.
2 Mme
3 Mlle
4 M. Mme
*/
$t_fields['visitor_civ'] = '4';


/*
clés : emp_job et coemp_job
1 Salarié(e) CDD
2 Salarié(e) CDI
3 Fonctionnaire titulaire
4 Fonctionnaire contractuel
5 Artisan, Commerçant
6 Profession libérale
7 Gérant salarié
8 Gérant non salarié
9 Assistante maternelle
10 Intérimaire
11 Intermittent, Saisonnier
12 A la recherche d'un emploi
13 Sans profession
14 Congé parental
15 Retraité(e)
16 RSA
17 Autres
18 Non précisé
*/
//TODO: respect logical order
# emprunteur
if ((bool)preg_match('~(cdd)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '1';
}
elseif ((bool)preg_match('~(cdi|salari|employ|cadre|public)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '2';
}
elseif ((bool)preg_match('~(fonctionnair|titulaire)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '3';
}
elseif ((bool)preg_match('~(fonctionnaire|contractuel|administra)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '4';
}
elseif ((bool)preg_match('~(artisan|independant)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '5';
}
elseif ((bool)preg_match('~(independant|rale)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '6';
}
elseif ((bool)preg_match('~(independant|rant)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '7';
}
elseif ((bool)preg_match('~(independant)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '8';
}
elseif ((bool)preg_match('~(independant|aternelle)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '9';
}
elseif ((bool)preg_match('~(rim)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '10';
}
elseif ((bool)preg_match('~(intermittent)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '11';
}
elseif ((bool)preg_match('~(chomeur)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '12';
}
elseif ((bool)preg_match('~(sans(\ (emploi|profession))?)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '13';
}
elseif ((bool)preg_match('~(parental)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '14';
}
elseif ((bool)preg_match('~(retrait)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '15';
}
elseif ((bool)preg_match('~(rsa)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '16';
}
elseif ((bool)preg_match('~(autre|agricol)~', $t_fields['emp_job'])) {
  $t_fields['emp_job'] = '17';
}
else {
  $t_fields['emp_job'] = '18';
}
# coemprunteur
if ((bool)preg_match('~(cdd)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '1';
}
elseif ((bool)preg_match('~(cdi|salari|employ|cadre|public)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '2';
}
elseif ((bool)preg_match('~(fonctionnair|titulaire)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '3';
}
elseif ((bool)preg_match('~(fonctionnaire|contractuel|administra)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '4';
}
elseif ((bool)preg_match('~(artisan|independant)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '5';
}
elseif ((bool)preg_match('~(independant|rale)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '6';
}
elseif ((bool)preg_match('~(independant|rant)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '7';
}
elseif ((bool)preg_match('~(independant)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '8';
}
elseif ((bool)preg_match('~(independant|aternelle)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '9';
}
elseif ((bool)preg_match('~(rim)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '10';
}
elseif ((bool)preg_match('~(intermittent)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '11';
}
elseif ((bool)preg_match('~(chomeur)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '12';
}
elseif ((bool)preg_match('~(sans(\ (emploi|profession))?)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '13';
}
elseif ((bool)preg_match('~(parental)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '14';
}
elseif ((bool)preg_match('~(retrait)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '15';
}
elseif ((bool)preg_match('~(rsa)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '16';
}
elseif ((bool)preg_match('~(autre|agricol)~', $t_fields['coemp_job'])) {
  $t_fields['coemp_job'] = '17';
}
else {
  $t_fields['coemp_job'] = '18';
}


/*
clés : emp_problem et coemp_problem
1 Aucun
2 Interdiction bancaire
3 FICP
4 Retard de crédit
5 Rejet de prélèvement
6 Ne sait pas
7 Non précisé
*/
//TODO: respect logical order
#(bool)preg_match('~()~',$t_fields['emp_problem'])
if ((bool)preg_match('~(nono)~', $t_fields['emp_problem'])) {
  $t_fields['emp_problem'] = '1';
}
elseif ((bool)preg_match('~(yes)$~', $t_fields['emp_problem'])) {
  $t_fields['emp_problem'] = '2';
}
elseif ((bool)preg_match('~^(yes)~', $t_fields['emp_problem'])) {
  $t_fields['emp_problem'] = '3';
}
elseif ((bool)preg_match('~(retard)~', $t_fields['emp_problem'])) {
  $t_fields['emp_problem'] = '4';
}
elseif ((bool)preg_match('~(rejet)~', $t_fields['emp_problem'])) {
  $t_fields['emp_problem'] = '5';
}
elseif ((bool)preg_match('~(unknown)~', $t_fields['emp_problem'])) {
  $t_fields['emp_problem'] = '6';
}
else {
  $t_fields['emp_problem'] = '7';
}


// fix values
(!empty($t_fields['coemp_job']) and !empty($t_fields['coemp_salary'])) and $t_fields['coemp'] = '1';
$t_fields['visitor_yearborn'] = substr($t_fields['visitor_yearborn'], 0, 4);
$t_fields['visitor_phone'] = substr($t_fields['visitor_phone'], -10);
empty($t_fields['emp_old']) and $t_fields['emp_old'] = '?';
empty($t_fields['coemp_old']) and $t_fields['coemp_old'] = '?';
empty($t_fields['visitor_comment']) and $t_fields['visitor_comment'] = '?';
empty($t_fields['cost_home']) and $t_fields['cost_home'] = '1';
empty($t_fields['visitor_address']) and $t_fields['visitor_address'] = '?';


// debug
#debug($t_fields);


// Initialisation de la ressource curl
$curl = curl_init();
#curl_setopt($curl, CURLOPT_URL, 'http://test.webservice.prefeo.fr:90');
curl_setopt($curl, CURLOPT_URL, 'http://webservice.prefeo.fr:90');
// On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
// On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
curl_setopt($curl, CURLOPT_HEADER, false);
// On indique à curl d'envoyer une requete post
curl_setopt($curl, CURLOPT_POST, true);
// On donne les paramêtre de la requete post
curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($t_fields));
// On execute la requete
$curl_retour = curl_exec($curl);
$curl_error = curl_error($curl);
// On ferme la ressource
curl_close($curl);
unset($curl);


// link with v1
if (isset($db_sp)){
  $t= array();
  $t['code_courtier'] = 'prefeo';
  $t['id_devis'] = $l['ident'];
  $t['email'] = $l['email'];
  $t['transmis_le'] = 'NOW';
  $t['status'] = 'ok';
  $t['info'] = $curl_retour;
  $t['query'] = serialize($t_fields);
  $t = queryInsertRow('leads_courtiers', $t);
  #debug($t, true);
  $db_sp->query($t);
  unset($t);
}

/*
// update stats_ventes dans la v1
if (isset($db_rdc) and false !== strpos($curl_retour, 'OK')) {
$t = array();
$t['code_courtier'] = 'hsc_prefeo';
$t['ident'] = $l['ident'];
$t['email'] = $l['email'];
$t['vendu_le'] = 'NOW';
$t['type_vente'] = 'ws_v2';
$t['prix'] = $l['prix'];
$t = queryInsertRow('stats_leads_vendus', $t);
#debug($t, true);
mysqli_query($db_rdc, $t) or debug(mysqli_error($db_rdc), true);
unset($t);
}
*/

// debug
#debug($curl_retour);
#debug($curl_error);

// clean up
unset($curl_retour, $curl_error);


// ~EOF~
