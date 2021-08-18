<?php
//ini_set('display_errors', true);
$nbrErreurs = 0;

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));
$html['meta_title']='devis pret immobilier et renégociation de credit immobilier';
$html['meta_description']='Besoins d\'un pret immobilier, devis credit immo par un courtier de banques de proximité. Réalisez votre projet d\'achat habitation, d\'un logement avec un pret banquaire au meilleur taux.';

if(!isset($_SESSION['num_affilie'])) $_SESSION['num_affilie']='1229';
$html['script_more']='
<script type="text/javascript" src="js/jquery.customSelect.js"></script>
<script type="text/javascript" src="js/jquery.form.min.js"></script>
';
$html['script_more'].='
<script type="text/javascript">
$(function(){
	$("select.styled").customSelect();
});
</script>';
$html['head_more']='<STYLE type="text/css">
#middle100form{
	width:679px;
	margin:0 auto;
	padding-left: 10px;
	padding-top: 10px;
	padding-bottom: 10px
}

#middle100form  h2{
	padding-bottom: 8px;
	padding-top: 8px;
}

#middle100form  label{
	font-size: 14px;
	display: inline-block;
	width:220px;
	height: 22px;
	padding-left: 15px;
	margin-top : 10px;
}

span.customSelect {
	color: white;
	background-color: #0B4C5F;
	background-image: -webkit-gradient(linear, 0 0, 0 26, color-stop(0.076, #2E9AFE), to(#0B4C5F));
	background-image: -webkit-linear-gradient(#2E9AFE, #0B4C5F);
	background-image: -moz-linear-gradient(#2E9AFE, #0B4C5F);
	background-image: -o-linear-gradient(#2E9AFE, #0B4C5F);
	color: white;
	text-shadow: 0 1px 1px rgba(0,0,0,.4);
	background-image: linear-gradient(#2E9AFE, #0B4C5F);
	border: 1px solid #999;
	box-shadow: 0 1px 0 rgba(255,255,255,.2) inset ;
	display: inline-block;
	font-weight: bold;
	padding: 8px 8px;
	margin-top:4px;
}
.customSelectInner {
	font-size : 13px;
	background:url(images/customSelect-arrow.gif) no-repeat center right;
	width : 250px;
}

#middle100form input[type="text"]{
	border: 1px solid #999;
	box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2) inset;
	display: inline-block;
	width : 264px;
	padding: 4px 4px;
}

#middle100form input[type="text"]:focus{
	border: 1px solid #2E9AFE;
	box-shadow: 0 1px 2px #DDDDDD inset, 0 0 5px #0B4C5F;
	outline: medium none;
}

#middle100form input[type="submit"]{
	color: white;
	font-size : 15px;
	background-color: #0B4C5F;
	background-image: -webkit-gradient(linear, 0 0, 0 26, color-stop(0.076, #2E9AFE), to(#0B4C5F));
	background-image: -webkit-linear-gradient(#2E9AFE, #0B4C5F);
	background-image: -moz-linear-gradient(#2E9AFE, #0B4C5F);
	background-image: -o-linear-gradient(#2E9AFE, #0B4C5F);
	text-shadow: 0 1px 1px rgba(0,0,0,.4);
	background-image: linear-gradient(#2E9AFE, #0B4C5F);
	border: 1px solid #999;
	box-shadow: 0 1px 0 rgba(255,255,255,.2) inset ;
	display: inline-block;
	font-weight: bold;
	margin-top:10px;
	padding: 8px 8px;
	cursor:pointer;
	width: 268px;
	text-align:center;

}

#middle100form input[type="submit"]:hover{
	box-shadow: 0 1px 2px #DDDDDD inset, 0 0 5px #0B4C5F;
}

.special{
	display : none;
}

.message h3{
	color: red;
}

.message ul{
	list-style-type:circle;
	margin-left: 40px;
}

.retour {
	color: white;
	font-size : 15px;
	background-color: #0B4C5F;
	text-shadow: 0 1px 1px rgba(0,0,0,.4);
	border: 1px solid #999;
	box-shadow: 0 1px 0 rgba(255,255,255,.2) inset ;
	display: inline-block;
	font-weight: bold;
	padding: 8px 8px;
	cursor:pointer;
	margin: 15px;
	width: 350px;
	margin-left:73px;
	text-decoration: none;
	text-align: center;
}

.retour:hover{
	box-shadow: 0 1px 2px #DDDDDD inset, 0 0 5px #0B4C5F;
}
</style>';
$_content='
<section id="contenue" style="overflow-x:hidden;">
<div class="container">';
$form='
<div id="middle100form" style="position:relative;width:100%;max-width:600px;height:auto%;Z-index:1000;margin:auto;"><img src="images/credit-immo-bd.jpg">
<h2>Déposez ici votre demande de devis gratuit</h2>
<form action="" method="post" id="contactForm" name="contactForm" >
<h2><u>Mon projet</u></h2>
<div style="float:left;">
<label>Habitation :</label>
</div>
<div style="float:left;">
<select class="styled" id="destination" name="destination">
<option value="49"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==49) $form.='selected=selected';
$form.='>Appartement ancien</option>
<option value="89"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==89) $form.='selected=selected';
$form.='>Appartement neuf</option>
<option value="50"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==50) $form.='selected=selected';
$form.='>Maison particulière ancien</option>
<option value="90"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==90) $form.='selected=selected';
$form.='>Maison particulière neuf</option>
<option value="52"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==52) $form.='selected=selected';
$form.='>Terrain seul</option>
<option value="91"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==91) $form.='selected=selected';
$form.='>VEFA</option>
<option value="53"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==53) $form.='selected=selected';
$form.='>Construction seule</option>
<option value="51"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==51) $form.='selected=selected';
$form.='>Terrain + construction</option>
<option value="92"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==92) $form.='selected=selected';
$form.='>Travaux</option>
<option value="54"';
if(isset($_POST) && isset($_POST['destination']) && $_POST['destination']==54) $form.='selected=selected';
$form.='>Autre</option>
</select>
</div>
<div style="clear:both;"></div>
<br/>
<div style="float:left;">
<label>Délai du projet:</label>
</div>
<div style="float:left;">
<select class="styled" id="delai" name="delai">
<option value="46"';
if(isset($_POST) && isset($_POST['delai']) && $_POST['delai']==46) $form.='selected=selected';
$form.='>Compromis de vente signé</option>
<option value="47"';
if(isset($_POST) && isset($_POST['delai']) && $_POST['delai']==47) $form.='selected=selected';
$form.='>Négociation avancée</option>
<option value="93"';
if(isset($_POST) && isset($_POST['delai']) && $_POST['delai']==93) $form.='selected=selected';
$form.='>Recherche active</option>
<option value="48"';
if(isset($_POST) && isset($_POST['delai']) && $_POST['delai']==48) $form.='selected=selected';
$form.='>Simple simulation</option>
</select>
</div>
<div style="clear:both;"></div>
<br/>
<label>Montant du bien* :</label>
<input type="text"class="text" id="montant" name="montant" value="';
if (isset($_POST) && isset($_POST['montant'])) $form.=$_POST['montant'];
$form.='"/><br/>
<br/>
<br/>
<h2>Situation professionnelle</h2>
<div style="float:left;">
<label>Secteur d\'emploi :</label>
</div>
<div style="float:left;">
<select class="styled" id="metier" name="metier">
<option value="76"';
if(isset($_POST) && isset($_POST['metier']) && $_POST['metier']==76) $form.='selected=selected';
$form.='>Employé</option>
<option value="77"';
if(isset($_POST) && isset($_POST['metier']) && $_POST['metier']==77) $form.='selected=selected';
$form.='>Cadre</option>
<option value="81"';
if(isset($_POST) && isset($_POST['metier']) && $_POST['metier']==81) $form.='selected=selected';
$form.='>Chef d\'entreprise</option>
<option value="80"';
if(isset($_POST) && isset($_POST['metier']) && $_POST['metier']==80) $form.='selected=selected';
$form.='>Artisan / commerçant</option>
<option value="82"';
if(isset($_POST) && isset($_POST['metier']) && $_POST['metier']==82) $form.='selected=selected';
$form.='>Profession libérale</option>
<option value="87"';
if(isset($_POST) && isset($_POST['metier']) && $_POST['metier']==87) $form.='selected=selected';
$form.='>En recherche d\'emploi</option>
<option value="84"';
if(isset($_POST) && isset($_POST['metier']) && $_POST['metier']==84) $form.='selected=selected';
$form.='>Etudiant</option>
<option value="85"';
if(isset($_POST) && isset($_POST['metier']) && $_POST['metier']==85) $form.='selected=selected';
$form.='>Retraité</option>
<option value="88"';
if(isset($_POST) && isset($_POST['metier']) && $_POST['metier']==88) $form.='selected=selected';
$form.='>Autre</option>
</select>
</div>
<div style="clear:both;"></div>
<br/>
<label>Salaire mensuel* :</label>
<input type="text"class="text" id="salaire" name="salaire" value="';
if (isset($_POST) && isset($_POST['salaire'])) $form.=$_POST['salaire'];
$form.='"/><br/>
<label>Autres revenus :</label>
<input type="text"class="text" id="revenus" name="revenus" value="';
if (isset($_POST) && isset($_POST['revenus'])) $form.=$_POST['revenus'];
$form.='"/><br/>
<br/>
<h2>Situation familiale</h2>
<div style="float:left;">
<label>Situation matrimoniale :</label>
</div>
<div style="float:left;">
<select class="styled" id="situation" name="situation">
<option value="1"';
if(isset($_POST) && isset($_POST['situation']) && $_POST['situation']==1) $form.='selected=selected';
$form.='>Célibataire</option>
<option value="2"';
if(isset($_POST) && isset($_POST['situation']) && $_POST['situation']==2) $form.='selected=selected';
$form.='>Marié (communauté de bien)</option>
<option value="3"';
if(isset($_POST) && isset($_POST['situation']) && $_POST['situation']==3) $form.='selected=selected';
$form.='>Marié (séparation de bien)</option>
<option value="4"';
if(isset($_POST) && isset($_POST['situation']) && $_POST['situation']==4) $form.='selected=selected';
$form.='>Instance de divorce</option>
<option value="5"';
if(isset($_POST) && isset($_POST['situation']) && $_POST['situation']==5) $form.='selected=selected';
$form.='>Divorcé</option>
<option value="6"';
if(isset($_POST) && isset($_POST['situation']) && $_POST['situation']==6) $form.='selected=selected';
$form.='>Union libre</option>
<option value="7"';
if(isset($_POST) && isset($_POST['situation']) && $_POST['situation']==7) $form.='selected=selected';
$form.='>Pacs (communauté de bien)</option>
<option value="8"';
if(isset($_POST) && isset($_POST['situation']) && $_POST['situation']==8) $form.='selected=selected';
$form.='>Pacs (séparation de bien)</option>
<option value="9"';
if(isset($_POST) && isset($_POST['situation']) && $_POST['situation']==9) $form.='selected=selected';
$form.='>Veuf</option>
</select>
</div>
<div style="clear:both;"></div>
<br/>
<div style="float:left;">
<label>Enfants à charge :</label>
</div>
<div style="float:left;">
<select class="styled" id="enfant" name="enfant">
<option value="0"';
if(isset($_POST) && isset($_POST['enfant']) && $_POST['enfant']==0) $form.='selected=selected';
$form.='>Aucun</option>
<option value="1"';
if(isset($_POST) && isset($_POST['enfant']) && $_POST['enfant']==1) $form.='selected=selected';
$form.='>Un</option>
<option value="2"';
if(isset($_POST) && isset($_POST['enfant']) && $_POST['enfant']==2) $form.='selected=selected';
$form.='>Deux</option>
<option value="3"';
if(isset($_POST) && isset($_POST['enfant']) && $_POST['enfant']==3) $form.='selected=selected';
$form.='>Trois ou plus</option>
</select>
</div>
<div style="clear:both;"></div>
<br/>
<label>Votre année de naissance :</label>
<input type="text"class="text" id="annee" name="annee" value="'.$_POST['annee'].'"/><br/>
<br/>
<h2>Mes coordonnées</h2>
<div style="float:left;">
<label>Civilité :</label>
</div>
<div style="float:left;">
<select class="styled" id="civilite" name="civilite">
<option value="65"';
if(isset($_POST) && isset($_POST['civilite']) && $_POST['civilite']==65) $form.='selected=selected';
$form.='>Madame</option>
<option value="67"';
if(isset($_POST) && isset($_POST['civilite']) && $_POST['civilite']==67) $form.='selected=selected';
$form.='>Monsieur</option>
</select>
</div>
<div style="clear:both;"></div>
<br/>
<label for="nom">Nom* :</label>
<input type="text" class="text" id="nom" name="nom" value="'.$_POST['nom'].'"/><br/>
<label for="prenom">Prénom* :</label>
<input type="text"class="text" id="prenom" name="prenom" value="'.$_POST['prenom'].'" /><br/>
<label for="tel">Téléphone* :</label>
<input type="text"class="text" id="tel" name="tel" value="'.$_POST['tel'].'" /><br/>
<label for="email">Email* :</label>
<input type="text"class="text" id="email" name="email" value="'.$_POST['email'].'" /><br/>
<label for="email">Adresse :</label>
<input type="text"class="text" id="adresse" name="adresse" value="'.$_POST['adresse'].'"/><br/>
<label for="cp">Code Postal* :</label>
<input type="text"class="text" id="cp" name="cp" value="'.$_POST['cp'].'"/><br/>
<label for="ville">Ville :</label>
<input type="text"class="text" id="ville" name="ville" value="'.$_POST['ville'].'"/><br/>
<ul>
<li class="special">
<label for="last">Pays</label>
<input type="text" name="last" value="" id="last" />
</li>
</ul>
<div style="text-align:center">
<input type="submit" name="envoyer" value="Envoyer" />
</div>
</form>
<br class="blank" />
</div>
';
if (isset($_POST['envoyer'])){
	extract($_POST);
	// Création d'un filtre de validation du tel
	function validerNumero($telATester){
		//Retourne le numéro s'il est valide, sinon false.
		$return=true;
		$present=preg_match('`^(\+33|33|0033|0)[1-9]{1}[0-9]{8}$`', $telATester);
		//echo $telATester." ".$present."<hr>";
		if ($present!=1) $return=false;
		return $return;
	}
	// Création d'un filtre de validation du tel
	function validerCp($cpATester) {
		//Retourne le numéro s'il est valide, sinon false.
		$return=true;
		$present=preg_match('`^[0-9]{5,5}$`', $cpATester);
		//echo $cpATester." ".$present."<hr>";
		if ($present!=1) $return=false;
		return $return;
	}
	// Filtre plusieurs donnees grace a un tableau
	$obligatoire =
	array(
		'montant' => (FILTER_VALIDATE_FLOAT),
		'salaire' => (FILTER_VALIDATE_FLOAT),
		'annee' =>
		array(
			'filter' => (FILTER_VALIDATE_INT),
			'options' => array(
				'min_range' => 1890,
				'max_range' => 2100
			)
		),
		'tel' => '',
		'email' => (FILTER_VALIDATE_EMAIL),
		'cp' => ''
	);
	$resultatObligatoire = filter_input_array(INPUT_POST, $obligatoire);
	$resultatObligatoire['tel']=validerNumero($_POST['tel']);
	$resultatObligatoire['cp']=validerCp($_POST['cp']);
	//print_r($resultatObligatoire);
	//Enregistrer des messages d'erreur perso.
	$messageErreur = array(
		'montant' => 'Le montant n\'est pas valide.',
		'salaire' => 'Le salaire mensuel n\'est pas valide.',
		'annee' => 'L\'année de naissance n\'est pas valide.',
		'tel' => 'Le numero telephone n\'est pas valide.',
		'email' => 'L\'adresse email n\'est pas valide.',
		'cp' => 'le code postal doit être composé de 5 chiffres.'
	);
	foreach ($obligatoire as $cle => $valeur) { //Parcourir tous les champs voulus.
		if (empty($_POST[$cle])) { //Si le champ est vide.
			${'m' . $cle} = ' le champ ' . $cle . ' obligatoire est vide.<br/>';
			$nbrErreurs++;
		} elseif ($resultatObligatoire[$cle] === false) { //S'il n'est pas valide.
			${'m' . $cle} = $messageErreur[$cle] . '<br/>';
			$nbrErreurs++;
		}
	}
	//test si prenom, nom, adresse ,ville existes
	$obligatoireSansFiltre = array('prenom', 'nom','cp', 'adresse');
	foreach ($obligatoireSansFiltre as $cle) { //Parcourir tous les champs voulus.
		if (empty($_POST[$cle])) { //Si le champ est vide.
			${'m' . $cle} = ' le champ ' . $cle . ' obligatoire est vide.<br/>';
			$nbrErreurs++;
		}
	}
	// Filtre plusieurs donnees grace a un tableau
	$nonObligatoire = array(
		'revenus' => (FILTER_VALIDATE_FLOAT),
		'ville' => (FILTER_VALIDATE_STRING)
	); //FILTER_VALIDATE_STRING non reconnu
	$resultatnonObligatoire = filter_input_array(INPUT_POST, $nonObligatoire);
	//Enregistrer des messages d'erreur perso.
	$messageErreur = array(
		'revenus' => 'Les autres revenus n\'est pas valide.',
		'ville' => 'La ville n\'est pas valide.'
	);
	foreach ($nonObligatoire as $cle => $valeur) { //Parcourir tous les champs voulus.
		if (!empty($_POST[$cle]) && $resultatnonObligatoire[$cle] === false) { //Si le champ est vide.
			${'m' . $cle} = $messageErreur[$cle] . '<br/>';
			$nbrErreurs++;
		}
	}
	if ($nbrErreurs == 0) {
		//include_once("extension_formulaire/pdo_geditech.php");
		$db_sgbd = 'mysql';
		$db_host = 'sqlprive-rm319-001.privatesql';
		$db_user = 'geditech';
		$db_pass = 'Pthsknum24';
		$db_name = 'geditech';
		try{
			// Connexion à la base de données par PDO.
			$bdd_sql_prive = new PDO($db_sgbd.':host='.$db_host.';dbname='.$db_name.';charset=utf8', $db_user, $db_pass);
			//on configure l'objet PDO de connexion pour qu'il récupère les erreurs de requètes
			$bdd_sql_prive->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		}
		catch(PDOException $e){
			printf("Echec de connexion BDD Ged : ".$e->getMessage());
			//exit;
		}
		unset($db_sgbd, $db_host, $db_user, $db_pass, $db_name);

		//echo "data send<br>";
		//print_r($_POST);
		$uuid = uniqueID(null, 8);

		$e_civility=$_POST['civilite'];
		$e_nom=$_POST['nom'];
		$e_prenom=$_POST['prenom'];
		$e_dob=$_POST['annee']."-01-01";
		$e_profession=$_POST['metier'];
		$e_revenus=intval($_POST['salaire']);
		$adresse=$_POST['adresse'];
		$cp=$_POST['cp'];
		$ville=$_POST['ville'];
		$tel_fix=$_POST['tel'];
		$email=$_POST['email'];
		$etat_civil=intval($_POST['situation']);
		$nb_enf=intval($_POST['enfant']);
		$projet_nature_bien=intval($_POST['destination']);
		$rev_autre=intval($_POST['revenus']);
		$projet_etat_avancement=intval($_POST['delai']);
		$projet_montant=intval($_POST['montant']);

		$ip = $_SERVER['REMOTE_ADDR'];
		$site_provenance=$_SESSION['num_affilie'];
		$created_on=date('Y-m-d H:i:s');
		try{
			$req = $bdd_sql_prive->prepare("INSERT INTO ci_leads4sale (`uuid`, `e_civility`, `e_nom`, `e_prenom`, `e_dob`, `e_profession`, `e_revenus`, `adresse`, `cp`, `ville`, `tel_fix`, `email`, `etat_civil`, `nb_enf`, `projet_nature_bien`, `rev_autre`,  `projet_etat_avancement`, `projet_montant`,`ip`, `site_provenance`, `created_on`) VALUES (:uuid, :e_civility, :e_nom, :e_prenom, :e_dob, :e_profession, :e_revenus, :adresse, :cp, :ville, :tel_fix, :email, :etat_civil, :nb_enf, :projet_nature_bien, :rev_autre,  :projet_etat_avancement, :projet_montant,:ip, :site_provenance, :created_on);");

			$req->execute(array(
				'uuid' => $uuid,
				'e_civility' => $e_civility,
				'e_nom' => $e_nom,
				'e_prenom' => $e_prenom,
				'e_dob' => $e_dob,
				'e_profession' => $e_profession,
				'e_revenus' => $e_revenus,
				'adresse' => $adresse,
				'cp' => $cp,
				'ville' => $ville,
				'tel_fix' => $tel_fix,
				'email' => $email,
				'etat_civil' => $etat_civil,
				'nb_enf' => $nb_enf,
				'projet_nature_bien' => $projet_nature_bien,
				'rev_autre' => $rev_autre,
				'projet_etat_avancement' => $projet_etat_avancement,
				'projet_montant' => $projet_montant,
				'ip' => $ip,
				'site_provenance' => $site_provenance,
				'created_on' => $created_on
			));
		}
		catch (PDOException $e) {
			die($e->getMessage());
		}
		$_content.='<h3>'.ucfirst($prenom).' '.ucfirst($nom).'votre demande a bien été enregistrée</h3>';
	}
	else{
		$_content.='
		<div class="container text-center" style="color:red!important;">
		<h1>Erreur de saisie</h1>
		<h3>'.ucfirst($prenom).' '.ucfirst($nom).' votre demande n\'a pas été enregistrée.</h3>
		</div>
		<div class="container text-center" style="color:black!important;">'.
		$mannee.
		$memail.
		$mcp.
		$msalaire.
		$mrevenus.
		$mtel.
		$mprenom.
		$mnom.
		$madresse.
		$mville.'
		</div>';
		$_content.=$form;
	}
}
else{
	$_content.=$form;
}
$_content.='</div></section>';
