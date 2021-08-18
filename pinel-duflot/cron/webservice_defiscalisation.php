<?php
/*
$db_host = 'sqlprive-rm319-001.privatesql';
$db_user = 'geditech';
$db_pass = 'Pthsknum24';
$db_name = 'geditech';
*/

// only if definned
//if (!empty($db_host) and !empty($db_user) and !empty($db_pass) and !empty($db_name)) {

// mysql_connection
//$db_sp = mysql_connect($db_host, $db_user, $db_pass) or debug(mysql_error($db_sp));
//(mysql_ping($db_sp) and mysql_select_db($db_name, $db_sp)) or exit('SQL Server - ping timeout');
include_once('../../inc/db_sqlprive.inc');
/**
*     // utf-8
*     mysql_query("SET SQL_MODE = 'REAL_AS_FLOAT,PIPES_AS_CONCAT,ANSI_QUOTES,IGNORE_SPACE';", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET NAMES `utf8`;", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET CHARACTER SET `utf8`;", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET COLLATION_CONNECTION = 'utf8_general_ci';", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET COLLATION_SERVER = 'utf8_general_ci';", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET CHARACTER_SET_SERVER = 'utf8';", $db_sp) or debug(mysql_error($db_sp));
*     mysql_query("SET CHARACTER_SET_DATABASE = 'utf8';", $db_sp) or debug(mysql_error($db_sp));
*/
//}

// clean up
//unset($db_host, $db_user, $db_pass, $db_name);
/*
Filtre demande valide
Ages : 25 à 59 ans
Imposition : + 2500€ IRPP
Département : 01, 13, 14 ,17, 22, 27, 33, 34, 35, 38, 41, 42, 44, 45, 49, 56, 59,67, 69, 71,73, 75, 76,77, 78, 79,80, 83, 91, 92, 94, 95
*/
$age_min=25;
$age_max=59;
$today=date('Y-m-d');
$irpp=array("2500 a 5000","5000 a 10000","sup 10000");
$dpt_autorise=array('01','13','14','17','22','27','33','34','35','38','41','42','44','45','49','56','59','67','69','71','73','75','76','77','78','79','80','83','91','92','94','95');
$sql="SELECT  `IDENT` ,  `CIVILITE` ,  `NOM` ,  `PRENOM` ,  `DNAISSANCE` ,  `CODEPOSTAL` ,  `VILLE` ,  `DEFISC` ,
`TELEPHONE` ,  `EMAIL` ,  `IMPOSTISION` ,  `DATEPOST`
FROM `DEFISCALISATION`
WHERE valide =''";
$res=$db_sp->query($sql);
$t=array();
while ($r=$res->fetch()){
  echo $r['IMPOSITION']."<br>";
  if (in_array($r['IMPOSTISION'],$irpp)){// si la valeur du champ imposition passe le filtre
    $dpt=substr($r['CODEPOSTAL'],0,2);
    if (in_array($dpt,$dpt_autorise)){ // si les deux premiers chiffres du code postal sont dans les departements autorisés
      //$r['DNAISSANCE']='1978-12-24';
      $datetime_naissance = new DateTime($r['DNAISSANCE']);
      $datetime_today = new DateTime($today);
      $diff_date= $datetime_naissance->diff($datetime_today);
      $age=$diff_date->format("%y");
      //echo $age ."<br>";
      if ($age>=$age_min && $age<=$age_max){
        $valide="ok";
        $t[]=array($r['IDENT'],$valide);
      }
      else{
        $valide="age non valide";
        $t[]=array($r['IDENT'],$valide);
      }
    }
    else{
      $valide="dpt non valide";
      $t[]=array($r['IDENT'],$valide);
    }
  }
  else{
    $valide="montant impot non valide";
    $t[]=array($r['IDENT'],$valide);
  }
  echo $r['IDENT']." ".$valide."<br>";
}
echo "<hr>";
for ($i=0;$i<count($t);$i++){
  $update="UPDATE DEFISCALISATION SET valide='".$t[$i][1]."' WHERE IDENT = ".$t[$i][0];
  echo $update."<br>";
  $res=$db_sp->query($update);
}
$sql="SELECT  `IDENT` ,  `CIVILITE` ,  `NOM` ,  `PRENOM` ,`ADRESSE` , `DNAISSANCE` ,  `CODEPOSTAL` ,  `VILLE` ,  `DEFISC` ,
`TELEPHONE` ,  `EMAIL` ,  `IMPOSTISION`
FROM `DEFISCALISATION`
WHERE valide ='ok' AND date_export = '0000-00-00 00:00:00'";
$res=$db_sp->query($sql);
$t=array();
while ($r=$res->fetch()){
  echo $r['IDENT']."<br>";
  $t['webservice_key']="";
  $t['last_name']=$r['NOM'];//Nom ,
  $t['first_name']=$r['PRENOM'];//Prenom,
  $t['address']=$r['ADRESSE'];//adresse ,
  $t['birth_date']=$r['DNAISSANCE'];//date de naissance,
  $t['zipcode']=$r['CODEPOSTAL'];//CP,
  $t['city']=$r['VILLE'];//Ville,
  $t['income_tax']=$r['IMPOSTISION'];//Imposition,
  $t['phone_number_home']=$r['TELEPHONE'];//numéro de téléphone,
  $t['email']=$r['EMAIL'];//adresse mail
  $curl = curl_init();
  // L'url est celle de la page courante pour que le script s'appel lui même
  $url_formulaire="https://www.placedesleads.com/post/import/3938/";
    curl_setopt($curl, CURLOPT_URL, $url_formulaire);
    curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.1.2) Gecko/20090729 Firefox/3.5.2 GTB5');
    // On indique à curl de nous retourner le contenu de la requête plutôt que de l'afficher
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    // On indique à curl de ne pas retourner les headers http de la réponse dans la chaine de retour
    curl_setopt($curl, CURLOPT_HEADER, true);
    //on indique de ne pas suivre les redirections;
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, false);
    // On indique à curl d'envoyer une requete post
    curl_setopt($curl, CURLOPT_POST, true);
    // On donne les paramêtre de la requete post
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($t));
    // On execute la requete
    $curl_retour = curl_exec($curl);
    echo $curl_retour."<br>";
    print_r($t);
    echo "<br>";
    $tab_result=explode('"status_code":',$curl_retour,2);
    $label_status_code=substr($tab_result[1],0,1);
    if ($label_status_code=='"') $label_status_code=substr($tab_result[1],1,1);
    echo $label_status_code."<br>";
    if ($label_status_code!="0"){ //le lead est importé
      $sql="UPDATE DEFISCALISATION SET date_export=NOW(), retour_export='$label_status_code' WHERE IDENT=".$r['IDENT'];
      $db_sp->query($sql);
    }
    $t=array();
    echo "<hr>";
  }
  //mysql_close();
  unset($db_sp);
  ?>
