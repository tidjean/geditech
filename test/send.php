<?php
session_start();
include_once('dbconn.php');
$req_existe = $bdd->prepare("SELECT ident FROM dossier WHERE ident = :ident ");
$req_existe->execute(array('ident' => $_POST['ident']));
$count = $req_existe->rowCount();

$req_existe->closeCursor(); // Termine le traitement de la requête
    if ($count != 0) {
        $req = $bdd->prepare('UPDATE dossier SET  commentaire = :commentaire  WHERE ident = :ident');

        $req->execute(array( 
        'commentaire' => $_POST['commentaire'],
        'ident' => $_POST['ident']
        ));  
        
        $req->closeCursor();    
 ?>   
<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>Rachat de crédit</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link type="text/css" rel="stylesheet" href="css/perso.css" />
        <link rel="stylesheet" href="css/font-awesome.min.css">
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
          <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>
    <body>
        <header>
            <div class="container text-center">
               
                <h1>Enregistrement de votre dossier</h1>
                <p><?php echo ucfirst($_POST['prenom']) ." ".ucfirst($_POST['nom']); ?> votre demande est bien enregistree.</p> 
            </div>
        </header>
    </body>
<?php       
    } else if ($count == 0) {
     ?>   
 <!DOCTYPE html>
<html lang="fr">
    <head>
        <title>Rachat de crédit</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link type="text/css" rel="stylesheet" href="css/perso.css" />
        <link rel="stylesheet" href="css/font-awesome.min.css">
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
          <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>
    <body>
        <header>
            <div class="container text-center">
                <h1>Erreur de saisie</h1>
                <p>Votre demande n'as pas étais enregistree.</p> 
            </div>
        </header>
        <div class="container">
        <?php 
        echo $_POST['ident'];
       ?>
        <p>Remplir a nouveaux avec les bonnes données <a href="projet.php">ici</a><p>
    </body>
       
<?php

}else{
exit();
}

?>