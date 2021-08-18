
<?php
try {
// On se connecte à MySQL
    $bdd_geditech = new PDO('mysql:host=sqlprive-rm319-001.privatesql;dbname=geditech;charset=utf8', 'geditech', 'Pthsknum24', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (Exception $e) {
// En cas d'erreur, on affiche un message et on arrête tout
    die('Erreur : ' . $e->getMessage());
}
try {
    // On se connecte à MySQL
    $bdd_rachatde = new PDO('mysql:host=mysql4.60gp;dbname=rachatde;charset=utf8', 'rachatde', 'bgHtzes45', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (Exception $e) {
    // En cas d'erreur, on affiche un message et on arrête tout
    die('Erreur : ' . $e->getMessage());
}


$relance_leads_refuser = $bdd_geditech->query('SELECT ident, comments
												FROM sc_leads_processed
												WHERE (result =  "ignore"
													   OR result =  "empty")
													   AND processed_on LIKE  "2015-06-04%"');

$count_ref = $relance_leads_refuser->rowCount();
while ($donnees_refuser = $relance_leads_refuser->fetch()) {
    $ident[] = $donnees_refuser['ident'];
    $comments[] = $donnees_refuser['comments'];
}

echo $count_ref;
$relance_leads_refuser->closeCursor();

for ($i = 0; $i <$count_ref ; $i++) {
    $relance_leads = $bdd_rachatde->query('SELECT email
                              FROM dossier 
                              WHERE ident = ' . $ident[$i] . '');

     $donnees_email = $relance_leads ->fetch();
        $email = $donnees_email['email'];
    
    $relance_leads->closeCursor();
    
    $Temail[$i]=$email;
    
    var_dump ($Temail[$i]);echo'<br>';
    var_dump ($comments[$i]);echo'<br>';
    
}
