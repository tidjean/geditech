<?php
session_start();
include_once('dbconn.php');

if(isset($_POST['statut'])){
    $monUrl = $_POST['num'];;
    $statut = $_POST['statut'];
    $num = htmlspecialchars($_POST['num']);
    $ficp = $_POST['ficp'];
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $nomco = htmlspecialchars($_POST['nomco']);
    $prenomco = htmlspecialchars($_POST['prenomco']);
    $adresse = htmlspecialchars($_POST['adresse']);
    $code_postal = htmlspecialchars($_POST['code_postal']);
    $ville = htmlspecialchars($_POST['ville']);
    $telephone_fix = htmlspecialchars($_POST['telephone_fix']);
    //$telephone_gsm = htmlspecialchars($_POST['telephone_gsm']);
    $courriel = htmlspecialchars($_POST['courriel']);
    $situationM = $_POST['situationM'];
    $emprunteur_date_naissance = htmlspecialchars($_POST['annees']) . "-01-01";
    $nbrenfant = $_POST['nbrenfant'];
    $revenus = htmlspecialchars($_POST['revenus']);
    $revenusco = htmlspecialchars($_POST['revenus_co']);
    $autres_revenus = htmlspecialchars($_POST['autres_revenus']);
    $emprunteur_profession = htmlspecialchars($_POST['emprunteur_profession']);
    $coemprunteur_profession = htmlspecialchars($_POST['co-emprunteur_profession']);
    $montant_loyer = htmlspecialchars($_POST['montant_loyer']);
    $valeur_bien_immobilier = htmlspecialchars($_POST['valeur_bien_immobilier']);
    $immo_mois = htmlspecialchars($_POST['immo_mois']);
    $immo_restant = htmlspecialchars($_POST['immo_restant']);
   // $nbcredit = $_POST['nbcredit'];
    $conso_mois = htmlspecialchars($_POST['conso_mois']);
    $conso_restant = htmlspecialchars($_POST['conso_restant']);
    $tresorerie = htmlspecialchars($_POST['tresorerie']);
    $commentaire = htmlspecialchars($_POST['commentaire']);
    $dateL = date("ymd");
    if(empty($nbcredit)){
    $nbcredit= "";
    }
    if(empty($telephone_gsm)){
    $telephone_gsm= "";
    }

$nbrErreurs=0;
// Création d'un filtre de validation du tel 
    function validerNumero($telATester) {
//Retourne le numéro s'il est valide, sinon false.

        return preg_match('`^(01|02|03|04|05|06|07|08|09|+33)[0-9]{8}$`', $telATester) ? $telATester : false;
    }

// Filtre plusieurs donnees grace a un tableau 
    $obligatoire = array(
        'annees' => array(
            'filter' => FILTER_VALIDATE_INT,
            'options' => array(
                'min_range' => 1890,
                'max_range' => 2100
            )),
        'courriel' => (FILTER_VALIDATE_EMAIL),
        'revenus' => (FILTER_VALIDATE_INT),

    );
    $resultatObligatoire = filter_input_array(INPUT_POST, $obligatoire);
//Enregistrer des messages d'erreur perso.
    $messageErreur = array(
        'annees' => 'L\'année de naissance n\'est pas valide.',
        'courriel' => 'L\'adresse de messagerie n\'est pas valide.r .',
        'code_postal' => 'Le code-postal n\'est pas valide',
        'revenus' => 'Le revenue mensuel n\'est pas valide.',
        'telephone_fix' => 'Le numero telephone n\'est pas valide',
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
    $obligatoireSansFiltre = array('prenom', 'nom', 'adresse', 'ville');
    foreach ($obligatoireSansFiltre as $cle) { //Parcourir tous les champs voulus.
        if (empty($_POST[$cle])) { //Si le champ est vide.
            ${'m' . $cle} = ' le champ ' . $cle . ' obligatoire est vide.<br/>';
            $nbrErreurs++;
        }
    }

// Filtre plusieurs donnees grace a un tableau
    $nonObligatoire = array(
        'revenus_co' => (FILTER_VALIDATE_INT),
        'autres_revenus' => (FILTER_VALIDATE_INT),
        'montant_loyer' => (FILTER_VALIDATE_INT),
        'valeur_bien_immobilier' => (FILTER_VALIDATE_INT),
        'immo_mois' => (FILTER_VALIDATE_INT),
        'immo_restant' => (FILTER_VALIDATE_INT),
        'conso_mois' => (FILTER_VALIDATE_INT),
        'conso_restant' => (FILTER_VALIDATE_INT),
        'tresorerie' => (FILTER_VALIDATE_INT),
    );
    $resultatnonObligatoire = filter_input_array(INPUT_POST, $nonObligatoire);

//Enregistrer des messages d'erreur perso.
    $messageErreur = array(
        'revenus_co' => 'Le revenue du co-emprunteur  n\'est pas valide.',
        'autres_revenus' => 'Les autres revenus n\'est pas valide.',
        'montant_loyer' => 'Le montant du loyer n\'est pas valide.',
        'valeur_bien_immobilier' => 'La valeur du bien immmobilier n\'est pas valide.',
        'immo_mois' => 'Veuillez entrer un nombre entier positif pour votre creditCMontantTotal.',
        'immo_restant' => 'Veuillez entrer un nombre entier positif pour votre creditCMensuel.',
        'conso_mois' => 'Veuillez entrer un nombre entier positif pour votre creditsIMontantTotal.',
        'conso_restant' => 'Veuillez entrer un nombre entier positif pour votre creditsIMensuel.',
        'tresorerie' => 'Veuillez entrer un nombre entier positif pour votre dettes.'
    );
    foreach ($nonObligatoire as $cle => $valeur) { //Parcourir tous les champs voulus.
        if (!empty($_POST[$cle]) && $resultatnonObligatoire[$cle] === false) { //Si le champ est vide.
            ${'m' . $cle} = $messageErreur[$cle] . '<br/>';
            $nbrErreurs++;
        }
    }

    if ($nbrErreurs == 0 && empty($_POST['ident'])) {

        $req = $bdd->prepare("INSERT INTO dossier (`nom_emprunteur`, `prenom_emprunteur`, `date_naissance_emprunteur`, `profession_emprunteur`, `type_contrat_emprunteur`, `nom_coemprunteur`, `prenom_coemprunteur`, `profession_coemprunteur`, `type_contrat_coemprunteur`, `adresse`, `code_postal`, `ville`, `portable`, `telephone`, `email`, `situation_famille`, `nombre_enfants`, `Revenus_nets_imposables`, `Revenus_nets_imposables2`, `autres_revenus`, `Logement`, `loyer`, `pension_alimentaire_versee`, `total_solde_pret_immo_rachete`, `montant_mensualite_pret_immo`, `total_solde_pret_conso_racheter`, `total_mensuel_pret`, `bien_immo`, `montant_investissement`, `reex`, `moyen_connu`, `autres`, `commentaire`, `date`, `num`, `ip`) 
	VALUES (:nom_emprunteur, :prenom_emprunteur, :date_naissance_emprunteur, :profession_emprunteur, :type_contrat_emprunteur,:nom_coemprunteur, :prenom_coemprunteur, :profession_coemprunteur, :type_contrat_coemprunteur, :adresse, :code_postal, :ville, :portable, :telephone, :email, :situation_famille, :nombre_enfants, :Revenus_nets_imposables, :Revenus_nets_imposables2, :autres_revenus, :Logement, :loyer, :pension_alimentaire_versee, :total_solde_pret_immo_rachete, :montant_mensualite_pret_immo, :total_solde_pret_conso_racheter, :total_mensuel_pret, :bien_immo, :montant_investissement, :reex, :moyen_connu, :autres, :commentaire, :date, :num, :ip);");
        $req->execute(array(
            'nom_emprunteur' => $nom,
            'prenom_emprunteur' => $prenom,
            'date_naissance_emprunteur' => $emprunteur_date_naissance,
            'profession_emprunteur' => $emprunteur_profession,
            'type_contrat_emprunteur' => $emprunteur_profession,
            'nom_coemprunteur' => $nomco,
            'prenom_coemprunteur' => $prenomco,
            'profession_coemprunteur' => $coemprunteur_profession,
            'type_contrat_coemprunteur' => $coemprunteur_profession,
            'adresse' => $adresse,
            'code_postal' => $code_postal,
            'ville' => $ville,
            'portable' => $telephone_gsm,
            'telephone' => $telephone_fix,
            'email' => $courriel,
            'situation_famille' => $situationM,
            'nombre_enfants' => $nbrenfant,
            'Revenus_nets_imposables' => $revenus,
            'Revenus_nets_imposables2' => $revenusco,
            'autres_revenus' => $autres_revenus,
            'Logement' => $statut,
            'loyer' => $montant_loyer,
            'pension_alimentaire_versee' => $nbcredit,
            'total_solde_pret_immo_rachete' => $immo_restant,
            'montant_mensualite_pret_immo' => $immo_mois,
            'total_solde_pret_conso_racheter' => $conso_restant,
            'total_mensuel_pret' => $conso_mois,
            'bien_immo' => $valeur_bien_immobilier,
            'montant_investissement' => $tresorerie,
            'reex' => 'oui',
            'moyen_connu' => $ficp,
            'autres' => $ficp,
            'commentaire' => $commentaire,
            'date' => date('ymd'),
            'num' => $monUrl,
            'ip' => $_SERVER['REMOTE_ADDR']
        ));
        $last = $bdd->lastInsertId();     
        echo $last;
    }else if($nbrErreurs == 0 && isset($_POST['ident'])){
        $req = $bdd->prepare( 'UPDATE dossier SET nom_emprunteur = :nom_emprunteur, prenom_emprunteur = :prenom_emprunteur, date_naissance_emprunteur = :date_naissance_emprunteur, profession_emprunteur = :profession_emprunteur, type_contrat_emprunteur = :type_contrat_emprunteur, nom_coemprunteur = :nom_coemprunteur, prenom_coemprunteur = :prenom_coemprunteur, profession_coemprunteur = :profession_coemprunteur, type_contrat_coemprunteur = :type_contrat_coemprunteur, adresse = :adresse, code_postal = :code_postal,ville = :ville, portable = :portable, telephone = :telephone, email = :email, situation_famille = :situation_famille, nombre_enfants = :nombre_enfants, Revenus_nets_imposables = :Revenus_nets_imposables, Revenus_nets_imposables2 = :Revenus_nets_imposables2, autres_revenus = :autres_revenus, Logement = :Logement, loyer = :loyer, pension_alimentaire_versee = :pension_alimentaire_versee, total_solde_pret_immo_rachete = :total_solde_pret_immo_rachete, montant_mensualite_pret_immo =  :montant_mensualite_pret_immo, total_solde_pret_conso_racheter = :total_solde_pret_conso_racheter, total_mensuel_pret = :total_mensuel_pret, bien_immo = :bien_immo, montant_investissement = :montant_investissement, reex = :reex, moyen_connu = :moyen_connu, autres = :autres, commentaire = :commentaire, date = :date, num = :num, ip = :ip WHERE ident = :ident' );
 $req->execute(array(
            'nom_emprunteur' => $nom,
            'prenom_emprunteur' => $prenom,
            'date_naissance_emprunteur' => $emprunteur_date_naissance,
            'profession_emprunteur' => $emprunteur_profession,
            'type_contrat_emprunteur' => $emprunteur_profession,
            'nom_coemprunteur' => $nomco,
            'prenom_coemprunteur' => $prenomco,
            'profession_coemprunteur' => $coemprunteur_profession,
            'type_contrat_coemprunteur' => $coemprunteur_profession,
            'adresse' => $adresse,
            'code_postal' => $code_postal,
            'ville' => $ville,
            'portable' => $telephone_gsm,
            'telephone' => $telephone_fix,
            'email' => $courriel,
            'situation_famille' => $situationM,
            'nombre_enfants' => $nbrenfant,
            'Revenus_nets_imposables' => $revenus,
            'Revenus_nets_imposables2' => $revenusco,
            'autres_revenus' => $autres_revenus,
            'Logement' => $statut,
            'loyer' => $montant_loyer,
            'pension_alimentaire_versee' => $nbcredit,
            'total_solde_pret_immo_rachete' => $immo_restant,
            'montant_mensualite_pret_immo' => $immo_mois,
            'total_solde_pret_conso_racheter' => $conso_restant,
            'total_mensuel_pret' => $conso_mois,
            'bien_immo' => $valeur_bien_immobilier,
            'montant_investissement' => $tresorerie,
            'reex' => 'oui',
            'moyen_connu' => $ficp,
            'autres' => $ficp,
            'commentaire' => $commentaire,
            'date' => date('ymd'),
            'num' => $monUrl,
            'ip' => $_SERVER['REMOTE_ADDR'],
            'ident' => $_POST['ident']
        ));  
        echo $_POST['ident'];
     $req->closeCursor(); // Termine le traitement de la requête   
    }else{
        echo $mannees;
        echo $mcourriel;
        echo $mcode_postal;
        echo $mrevenus;
        echo $mtelephone_fix;
        echo $mprenom;
        echo $mnom;
        echo $madresse;
        echo $mville;
        echo $mrevenus_co;
        echo $mautres_revenus;
        echo $montant_loyer;
        echo $mvaleur_bien_immobilier;
        echo $mimmo_mois;
        echo $mimmo_restant;
        echo $mconso_mois;
        echo $mconso_restant;
        echo $mtresorerie;
    }
}else{
exit();
}


?>