<?php 
$num =0;
/*
session_start(); 
$affilie=$_GET['num'];
$num=$_GET['num']; 
//session_register 
$_SESSION['num']=( bool)abs(intval($_GET['num']))?(int)$_GET[ 'num']: 'mo-rac-ged'; $monUrl="http://" .$_SERVER[ 'HTTP_HOST'].$_SERVER[ 'REQUEST_URI'];
*/
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <title>Rachat de crédit</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/waves.min.css" />
    <link type="text/css" rel="stylesheet" href="css/perso.css" />
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/radio.css">
    <!-- Bootstrap -->
    <script type="text/javascript" src="js/jquery.js"></script>
    <script type="text/javascript" src="js/suivant.js"></script>

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body>
    <script type="text/javascript" src="js/waves.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            Waves.displayEffect();
        });
    </script>

    <div class="text-center" id="wizard-entete">
        <div class="container">
            <div class="row">
                <div class=" col-sm-offset-3 col-sm-6">
                    <h2>Rachat <span class="tailleTitre">&</span> Renégociation <span class="tailleTitre">de</span> Crédit</h2>
                    <noscript>
                        <h2>Veuillez réactiver Javascript sur votre navigateur</h2>
                    </noscript>
                    <p>Votre demande en ligne
                        <br> Trouvez la banque au meilleur taux</p>
                </div>
                <div class="label text-right col-sm-3"> 
                    <img alt="label qualite" src="img/logo-qualite2.png">
                </div>
            </div>
        </div>
    </div>
    <form id="formulaires" class="form-horizontal inputs" action="send.php" method="post" role="form">
        <fieldset id="situationImmo">
            <input  style="display:none" type="text"  id="num" name="num" value="<?php echo $num;?>" />
            <legend class="color"><i class="fa fa-home"> </i> Situation personnelle *</legend>
            <div class="container">
                <div class="form-group">
                    <div class="text-center">
                        <div class="immo btn-group" data-toggle="buttons">
                            <label for="statut1" class="btn btn-default">
                                <input type="radio" name="statut" value="locataire" id="statut1" go="conjoint" />locataire
                            </label>
                            <label for="statut2" class="btn btn-default">
                                <input type="radio" name="statut" value="heberge" id="statut2" go="conjoint" />hébergé
                            </label>
                            <label for="statut3" class="btn btn-default">
                                <input type="radio" name="statut" value="proprietaire" id="statut3" go="conjoint" />propriétaire
                            </label>
                        </div>
                        <br>
                        <span id="alerthabitat" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar">
                        <div class="col-sm-6">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="10" style="width: 0%;">
                                    <span class="sr-only">0% Complete</span>
                                </div>
                            </div>
                            <p id="firstBar">Progression 0%
                                <p>
                        </div>
                    </div>
                    <div class="col-sm-6 bouton">
                        <button id="b1" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="conjoint">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="conjoint">
            <legend class="color"><i class="fa fa-user"></i><i class="fa fa-user"></i> Co-emprunteur ou conjoint ? *</legend>
            <div class="container">
                <div class=" form-group">
                    <div class="text-center">
                        <div class="btn-group" data-toggle="buttons">
                            <label for="conjoint1" class="btn btn-default">
                                <input type="radio" name="conjoint" value="oui" id="conjoint1" go="ficp" /><span class="outer"><span class="inner"></span></span> oui
                            </label>
                            <label for="conjoint2" class="btn btn-default">
                                <input type="radio" name="conjoint" value="non" id="conjoint2" go="ficp" /><span class="outer"><span class="inner"></span></span> non
                            </label>
                        </div>
                        <br>
                        <span id="alertconj" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="1" aria-valuemin="0" aria-valuemax="10" style="width: 10%;">
                                <span class="sr-only">10% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="situationImmo"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b2" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="ficp">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="ficp">
            <legend class="color"><i class="fa fa-credit-card"></i> FICP ou interdit bancaire ? *</legend>
            <div class="container">
                <div class="form-group">
                    <div class="text-center">
                        <div class="btn-group" data-toggle="buttons">
                            <label for="ficp1" class="btn btn-default">
                                <input type="radio" name="ficp" value="oui" id="ficp1" go="coordonees" /><span class="outer"><span class="inner"></span></span> oui
                            </label>
                            <label for="ficp2" class="btn btn-default">
                                <input type="radio" name="ficp" value="non" id="ficp2" go="coordonees" /><span class="outer"><span class="inner"></span></span> non
                            </label>
                        </div>
                        <br>
                        <span id="alertficp" class=" alerterreur">  </span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="2" aria-valuemin="0" aria-valuemax="10" style="width: 20%;">
                                <span class="sr-only">20% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="conjoint"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b3" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="coordonees">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>
        <fieldset id="coordonees">
            <legend class="color"><i class="fa fa-user"></i> Vos coordonées</legend>
            <div class="container">
                <div class="form-group">
                    <label for="nom" class="col-sm-4 control-label">Nom *</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input  id="nom" name="nom" type="text" class="form-control">
                        </div>
                        <span id="alertnom" class="alerterreur"> </span>
                        <span class="help-block votre"></span>
                    </div>
                    <div id="conom" class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="nomco" name="nomco" type="text" class="form-control">
                        </div>
                        <span id="alertnomco" class="alerterreur"> </span>
                        <span class="help-block">Celui du co-emprunteur</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="prenom" class="col-sm-4  control-label">Prénom *</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input  id="prenom" name="prenom" type="text" class="form-control">
                        </div>
                        <span id="alertprenom" class="alerterreur"> </span>
                        <span class="help-block votre"></span>
                    </div>
                    <div id="coprenom" class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="prenomco" name="prenomco" type="text" class="form-control">
                        </div>
                        <span id="alertprenomco" class="alerterreur"> </span>
                        <span class="help-block">Celui du co-emprunteur</span>

                    </div>

                </div>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="3" aria-valuemin="0" aria-valuemax="10" style="width: 30%;">
                                <span class="sr-only">30% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="ficp"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b4" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="coordonees2">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="coordonees2">
            <legend class="color"><i class="fa fa-globe"></i> Vos coordonées</legend>
            <div class="container">
                <div class="form-group">
                    <label for="adresse" class="col-sm-4 control-label">Adresse *</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-home fa-fw"></i></span>
                            <input type="text" name="adresse" id="adresse" class="form-control" />
                        </div>
                        <span id="alertadresse" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="code_postal" class="col-sm-4 control-label">Cp *</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                            <input  type="text" name="code_postal" id="code_postal" class="form-control" />
                        </div>
                        <span id="alertcp" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="ville" class="col-sm-4 control-label">Ville *</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input  type="text" name="ville" id="ville" class="form-control" />
                        </div>
                        <span id="alertville" class="alerterreur"></span>
                    </div>

                </div>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="4" aria-valuemax="10" style="width: 40%;">
                                <span class="sr-only">40% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="coordonees"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b5" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="coordonees3">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
                <div class="container">
        </fieldset>

        <fieldset id="coordonees3">
            <legend class="color"><i class="fa fa-exchange"></i> Vos coordonées</legend>
            <div class="container">
                <div class="form-group">
                    <label for="telephone_fix" class="col-sm-4 control-label">Téléphone *</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                            <input id="telephone_fix" name="telephone_fix" type="tel" class="form-control">
                        </div>
                        <span id="alerttel" class="alerterreur"></span>
                    </div>
                </div>
                <!--
                <div class="form-group">
                    <label class="col-sm-4 control-label">Portable</label> 
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input type="text" name="telephone_gsm" id="telephone_gsm" class="borduregris"/>
                        </div>
                    </div>
                </div>
                -->
                <div class="form-group">
                    <label for="courriel" class="col-sm-4 control-label">Mail *</label>
                    <div class="col-sm-5">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                            <input  type="email" name="courriel" id="courriel" class="form-control" />
                        </div>
                        <span id="alertmail" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="5" aria-valuemin="0" aria-valuemax="10" style="width: 50%;">
                                <span class="sr-only">50% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class=" col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="coordonees2"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b6" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="personelles">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="personelles">
            <legend class="color"><i class="fa fa-user fa-fw"></i> Vos données personnelles</legend>
            <div class="container">
                <div class="form-group">
                    <label for="situationM" class="col-sm-4 control-label">Situation matrimoniale</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="situationM" id="situationM" class="form-control">
                                <option value="Celibataire">Célibataire</option>
                                <option value="Marie">Marié(e)</option>
                                <option value="Union libre">Union libre</option>
                                <option value="divorce(e)">Divorcé(e)</option>
                                <option value="Veuf">Veuf(ve)</option>

                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="annees">Anneés de naissance *</label>
                    <div class="col-sm-3">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                            <input placeholder="ex: 1980" type="text" name="annees" id="annees" class="form-control" />
                        </div>
                        <span id="alertdate" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="nbrenfant" class="col-sm-4 control-label">Nombre d\'enfant(s) </label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-users fa-fw"></i></span>
                            <select name="nbrenfant" id="nbrenfant" class="form-control">
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                        <span class="help-block">de - 18 ans</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="emprunteur_profession" class="col-sm-4 control-label">Emploi</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="emprunteur_profession" id="emprunteur_profession" class="form-control">
                                <option value="CDI">CDI</option>
                                <option value="CDD">CDD/interim</option>
                                <option value="Fonctionnaire">Fonctionnaire</option>
                                <option value="independant">Independant, Prof. libérale</option>
                                <option value="artisant">Artisan ou commerçant</option>
                                <option value="retraite">Retraité</option>
                                <option value="sans emploi">Sans emploi</option>
                                <option value="autre">Autres</option>
                            </select>
                        </div>
                        <span class="help-block votre"></span>
                    </div>
                    <div id="coemprunteurE" class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-briefcase fa-fw"></i></span>
                            <select name="co-emprunteur_profession" id="co-emprunteur_profession" class="form-control">
                                <option value="CDI">CDI</option>
                                <option value="CDD">CDD/interim</option>
                                <option value="Fonctionnaire">Fonctionnaire</option>
                                <option value="independant">Independant, Prof. libérale</option>
                                <option value="artisant">Artisan ou commerçant</option>
                                <option value="retraite">Retraité</option>
                                <option value="sans emploi">Sans emploi</option>
                                <option value="autre">Autres</option>
                            </select>
                        </div>
                        <span class="help-block">Celui du co-emprunteur</span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="6" aria-valuemin="0" aria-valuemax="10" style="width: 60%;">
                                <span class="sr-only">10% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="coordonees3"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b7" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="personelles2">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="personelles2">
            <legend class="color"><i class="fa fa-money"></i> Vos données personnelles</legend>
            <div class="container">
                <div class="form-group">
                    <label for="revenus" class="col-sm-4 control-label">Revenus mensuels *</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <input type="text" name="revenus" id="revenus" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertrevenus" class="alerterreur"></span>
                        <span class="help-block votre"></span>
                    </div>
                    <div id="coemprunteurR" class=" col-sm-4">
                        <div class="input-group">
                            <input type="text" name="revenus_co" id="revenus_co" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertrevenusco" class="alerterreur"></span>
                        <span class="help-block">Celui du co-emprunteur</span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="autres_revenus" class="col-sm-4 control-label">Autres revenus</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <input type="text" name="autres_revenus" id="autres_revenus" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertautresrevenus" class="alerterreur"></span>
                    </div>
                </div>
                <div id="loyer" class=" form-group">
                    <label for="montant_loyer" class="col-sm-4 control-label">Mon loyer</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <input type="text" name="montant_loyer" id="montant_loyer" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertloyer" class="alerterreur"></span>
                    </div>
                </div>
                <div id="bienimmo" class="form-group">
                    <label for="valeur_bien_immobilier" class="col-sm-4  control-label">Valeur bien(s) immobilier(s)</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <input type="text" name="valeur_bien_immobilier" id="valeur_bien_immobilier" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertbienimmo" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="7" aria-valuemin="0" aria-valuemax="10" style="width: 70%;">
                                <span class="sr-only">70% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="personelles"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="hideImmoS" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="pretImmo">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="pretImmo">
            <legend class="color"><i class="fa fa-home"></i> Votre prêt immobilier</legend>
            <div class="container">
                <div class="form-group">
                    <label for="immo_mois" class="col-sm-4 control-label">Montant mensuel</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <input type="text" name="immo_mois" id="immo_mois" class="form-control" /><span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertimmo" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="immo_restant" class="col-sm-4 control-label">Capitaux restants dûs</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <input type="text" name="immo_restant" id="immo_restant" class="form-control" /><span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertimmo2" class="alerterreur"></span>
                    </div>

                </div>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="8" aria-valuemin="0" aria-valuemax="10" style="width: 80%;">
                                <span class="sr-only">80% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="personelles2"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b8" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="pretConso">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="pretConso">
            <legend class="color"><i class="fa fa-money"></i> Vos crédits conso</legend>
            <div class="container">
                <div class="form-group">
                    <label for="nbcredit" class="col-sm-4 control-label">Nombre de credits a regrouper</label>

                    <div class="btn-group col-sm-4" data-toggle="buttons">
                        <label class="btn btn-default">
                            <input type="radio" name="nbcredit" id="nbcredit1" value="1">1
                        </label>
                        <label class="btn btn-default">
                            <input type="radio" name="nbcredit" id="nbcredit2" value="2">2
                        </label>
                        <label class="btn btn-default">
                            <input type="radio" name="nbcredit" id="nbcredit3" value="2">3+
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="conso_mois" class="col-sm-4 control-label">Mensualité crédits conso </label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <input type="text" name="conso_mois" id="conso_mois" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertconso" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label for="conso_restant" class="col-sm-4 control-label">Capitaux restants dûs </label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <input type="text" name="conso_restant" id="conso_restant" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alertcapitaux" class="alerterreur"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-4 control-label" for="tresorerie">Montant trésorerie supplémentaire souhaitée</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <input type="text" name="tresorerie" id="tresorerie" class="form-control" />
                            <span class="input-group-addon"><i class="fa fa fa-eur fa-fw"></i></span>
                        </div>
                        <span id="alerttresorerie" class="alerterreur"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="9" aria-valuemin="0" aria-valuemax="10" style="width: 90%;">
                                <span class="sr-only">90% Complete</span>
                            </div>
                        </div>
                    </div>
                <input type="text" style="display:none" id="ident" name=ident />
                    <div class="col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="pretImmo"><i class="fa fa-caret-left"></i> Précédent</button>
                        <button id="b9" type="button" class="suivant waves-effect waves-button waves-light waves-float" go="commentaire">Suivant <i class="fa fa-caret-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="commentaire">
            <legend class="color"><i class="fa fa-file-text"></i> Vos commentaire</legend>
            <div class="container">
                <div class="text-center form-group">
                    <label class=" control-label">Commentaires</label>
                    <div class="input-group commentaire">
                        <textarea name="commentaire" id="textcommentaire" rows="3" cols="42" title="Indiquer le montant"></textarea>
                    </div>
                </div>

                <span id="alertmerci"> </span>
                <div class="row">
                    <div class="bar col-sm-6">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="10" style="width: 100%;">
                                <span class="sr-only">100% Complete</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 bouton">
                        <button type="button" class="precedant waves-effect waves-button waves-light waves-float" go="pretConso"><i class="fa fa-caret-left"></i> Précédent</button>

                        <input id="btnsend" type="submit" name="envoyer" value="Envoyer" class="waves-effect waves-button waves-light waves-float" go="pretImmo"></input>
                    </div>
                </div>
            </div>
        </fieldset>
    </form>
    <section id="footer">
        <div class="text-center container">
            <h3 class='color'>Devis de RACHAT de CREDIT</h3>
            <p>Un crédit vous engage et doit être remboursé. Vérifiez vos capacités de remboursement avant de vous engager.
                <br>Aucun versement, de quelque nature que ce soit ne peut étre exigé d'un particulier, avant l obtention d un ou de plusieurs prêts d'argent.</p>
        </div>
    </section>
    <section id="footer2">
        <div class="text-center container">
            <p>Service fourni par 1 <a href="http://www.1rachatcredit.com" title="rachat credit">rachat de credit</a> | <a href="http://www.1rachatcredit.com/comparateur_mentionslegales.php" title="1 rachat credit, mentions l&eacute;gales">mentions légales</a> | Aucun versement, de quelque nature que ce soit ne peut être exigé d'un particulier, avant l'obtention d'un ou de plusieurs prêts d'argent.</span>
        </div>
    </section>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>