<?php
header( 'Content-type: text/html; charset=utf-8' );

class Cipher {
  private $securekey, $iv;
  function __construct($textkey) {
    $this->securekey = hash('sha256',$textkey,TRUE);
    $this->iv = mcrypt_create_iv(32);
  }
  function encrypt($input) {
    return base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $this->securekey, $input, MCRYPT_MODE_ECB, $this->iv));
  }
  function decrypt($input) {
    return trim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, $this->securekey, base64_decode($input), MCRYPT_MODE_ECB, $this->iv));
  }
}
if (!($_SERVER['PHP_AUTH_USER'] == 'geditech' and $_SERVER['PHP_AUTH_PW'] == 'maxime44')) {
  header('WWW-Authenticate: Basic realm="Restricted area"');
  header('HTTP/1.0 401 Unauthorized');
  print 'Unauthorized area';
  exit(0);
}
/*
if (!($_SERVER['PHP_AUTH_USER'] == 'pollux' and $_SERVER['PHP_AUTH_PW'] == 'zebulon')) {
header('WWW-Authenticate: Basic realm="Restricted area"');
header('HTTP/1.0 401 Unauthorized');
print 'Unauthorized area';
exit;
}
*/
ob_start();

function parenthese_filtre($id,$clause){
  /*if($id==18){
  $clause="(TRUE)";
}
else if ($id==26){
$clause="(`ficp` !='yes' OR `ib` !='yes')
AND ((`conso_crd` + `dettes_autres` + `dettes_banque`) >= '15000')
AND (`logement` !='proprietaire')
AND ((`e_revenus` + `c_revenus`+ `rev_fonciers` + `rev_pens_alim` + `rev_autre`)>='1300')
AND (`cp`!='99')
AND (
LOWER(`e_contrat`) REGEXP '(cdi|fonctionnaire|public|independant)'
OR LOWER(`c_contrat`) REGEXP '(cdi|fonctionnaire|public|independant)'
OR LOWER(`e_profession`) REGEXP '(retraite)'
OR LOWER(`c_profession`) REGEXP '(retraite)'
)
AND (`created_on` > '2014-07-29 09:00:00')";
}
else if ($id==4){
$clause="(`ficp` != 'yes' AND `ib` != 'yes')
AND (LEFT(`cp`,2) NOT IN ('99', '97'))
AND (`conso_mens`>2 AND `conso_crd`>2)
AND ((`immo_crd` + `conso_crd`) >= '20000')
AND ((`e_revenus` + `c_revenus`) >= '1300')
AND (YEAR(CURRENT_DATE()) - YEAR(`e_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`e_dob`, '%m%d')) BETWEEN 26 AND 75
OR
YEAR(CURRENT_DATE()) - YEAR(`c_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`c_dob`, '%m%d')) BETWEEN 25 AND 75
)
AND ((`conso_mens` + `conso_crd`) >=6000)
AND (`created_on` > '2015-03-01 23:59:59')";
}
else if ($id==25){
$clause="(`ficp`!='yes' OR `ib`!='yes')
AND ((`conso_crd` + `immo_crd` + `dettes_autres` + `dettes_banque`)>= '15000')
AND ((`conso_crd`+ `dettes_autres` + `dettes_banque`) >= '5000')
AND ((`e_revenus` + `c_revenus` + `rev_fonciers` + `rev_autre`)>='1300')
AND (`logement` = 'proprietaire')
AND (`cp`!='99')
AND (
LOWER(  `e_contrat` ) REGEXP  '(cdi|fonctionnaire|public|independant)'
OR LOWER(  `c_contrat` ) REGEXP  '(cdi|fonctionnaire|public|independant)'
OR LOWER(  `e_profession` ) REGEXP  '(retraite)'
OR LOWER(  `c_profession` ) REGEXP  '(retraite)'
)";
}
else if ($id==2){
$clause="(ficp != 'yes' AND ib!= 'yes')
AND (cp NOT REGEXP  '(20|9[789])[0-9]{3}')
AND (CONCAT(IFNULL(`e_profession`,''),' ', IFNULL(`e_contrat`,'')) NOT REGEXP '(independant|artisan|commer[c|ç]ant|g[é|e]rant|entreprise)'
OR CONCAT(IFNULL(`c_profession`,''),' ', IFNULL(`c_contrat`,'')) NOT REGEXP '(independant|artisan|commer[c|ç]ant|g[é|e]rant|entreprise)'
)
AND (logement REGEXP 'propri'
AND (conso_crd + dettes_autres + tresorerie + immo_crd >= 30000)
AND (conso_crd + dettes_autres + tresorerie   >= 12000)
AND (e_revenus + c_revenus >= 2000)
)OR(
logement NOT REGEXP 'propri'
AND (conso_crd + dettes_autres >= 24999)
AND (e_revenus + c_revenus >= 1800)
)
AND (created_on > '2015-03-09 09:30:00')";
}
else if ($id==32){
$clause="(`ib`!='yes' AND `ficp`!='yes')
AND (`logement` REGEXP 'propri')
AND (LOWER(CONCAT(IFNULL(`e_contrat`,''), IFNULL(`e_profession`,''), IFNULL(`c_contrat`,''), IFNULL(`c_profession`,''))) REGEXP  '(cdi|fonctionnaire|public|retrait)')
AND ((`conso_crd` + `tresorerie`) >=25000)
AND (created_on > '2015-03-18 13:00:00')";
}
else if ($id==35){
$clause="(LOWER(`ib`) != 'yes' AND LOWER(`ficp`) != 'yes')
AND (LEFT(cp,2) NOT IN (97,98))
AND (LOWER(etat_civil)!='separe')
AND (LOWER(logement) REGEXP '(loc|prop|emp)')
AND (YEAR(CURRENT_DATE()) - YEAR(`e_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`e_dob`, '%m%d')) BETWEEN 27 AND 67)
AND (LOWER(logement) REGEXP '(loc|emp)'
AND `conso_crd` BETWEEN 15000 AND 70000
AND LOWER(`e_contrat`) REGEXP '(foncti|cdi|retra)'
AND loyer/(`e_revenus` + `c_revenus` + `rev_autre` ) < 0.3
)
OR(
LOWER(logement) REGEXP '(propr)'
AND `conso_crd` > 15000
AND (LOWER(`e_contrat`) REGEXP '(foncti|cdi|retra)'
OR e_profession REGEXP '(entreprise|lib.rale|artisan|commer.ant|assistante)')
)
AND (`dep_pens_alim` IN (0,3))
AND (`e_revenus` + `c_revenus` + `rev_autre` >= '1600')";
}
else if ($id==36){
$clause="(`conso_crd`+`dettes_autres` >=15000)
AND (LOWER(`logement`) REGEXP 'propri')";
}
else if ($id==12){
$clause="(IFNULL(`cp`,'') NOT REGEXP '^(20[12][0-9]{2}|(9(6|7)[1-6]|98[4678])[0-9]{2})')
AND ((`e_revenus` + `c_revenus` + `rev_autre`) >= '1300')
AND (`ficp` != 'yes' AND `ib` != 'yes')
AND (
(`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '24' AND '75')
OR
(`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '24' AND '75')
)
AND (
(CONCAT(IFNULL(`e_profession`,''), ' ', IFNULL(`e_contrat`,'')) REGEXP '(ncti|cdi)')
OR
(CONCAT(IFNULL(`c_profession`,''), ' ', IFNULL(`c_contrat`,'')) REGEXP '(ncti|cdi)')
)
AND (IFNULL(`logement`,'') NOT REGEXP '^(propri)')";
}
else if ($id==17){
$clause="(`cp` NOT REGEXP '^(20[12][0-9]{2}|(9(6|7)[1-6]|98[4678])[0-9]{2})')
AND ((`e_revenus` + `c_revenus` + `rev_autre`) >= '1300')
AND ((`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '24' AND '74')
OR(`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '25' AND '74')
)
AND((CONCAT(`e_profession`, ' ', `e_contrat`) REGEXP '(nction|cdi)')
OR(CONCAT(`c_profession`, ' ', `c_contrat`) REGEXP '(nction|cdi)')
)
AND (`logement` = 'proprietaire')";
}*/
if($id==18){
  $clause="(TRUE) AND (`site_provenance` !='12')";
}
else if ($id==26){
  $clause="(`ficp` !='yes' OR `ib` !='yes')
  AND ((`conso_crd` + `dettes_autres` + `dettes_banque`) >= '15000')
  AND (`logement` !='proprietaire')
  AND ((`e_revenus` + `c_revenus`+ `rev_fonciers` + `rev_pens_alim` + `rev_autre`)>='1300')
  AND (`cp`!='99')
  AND (LOWER(`e_contrat`) REGEXP '(cdi|fonctionnaire|public|independant)'
  OR LOWER(`c_contrat`) REGEXP '(cdi|fonctionnaire|public|independant)'
  OR LOWER(`e_profession`) REGEXP '(retraite)'
  OR LOWER(`c_profession`) REGEXP '(retraite)')
  AND (`created_on` > '2014-07-29 09:00:00')";
}
else if ($id==4){
  $clause="(`ficp` != 'yes' AND `ib` != 'yes')
  AND (LEFT(`cp`,2) NOT IN ('99', '97'))
  AND (`conso_mens`>2 AND `conso_crd`>2)
  AND ((`immo_crd` + `conso_crd`) >= '20000')
  AND ((`e_revenus` + `c_revenus`) >= '1300')
  AND (YEAR(CURRENT_DATE()) - YEAR(`e_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`e_dob`, '%m%d')) BETWEEN 26 AND 75
  OR YEAR(CURRENT_DATE()) - YEAR(`c_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`c_dob`, '%m%d')) BETWEEN 26 AND 75
  )
  AND ((`conso_mens` + `conso_crd`) >=6000)
  AND (`created_on` > '2015-03-01 23:59:59')";
}
else if ($id==25){
  $clause="(`ficp`!='yes' OR `ib`!='yes')
  AND ((`conso_crd` + `immo_crd` + `dettes_autres` + `dettes_banque`)>= '15000')
  AND ((`conso_crd`+ `dettes_autres` + `dettes_banque`) >= '5000')
  AND ((`e_revenus` + `c_revenus` + `rev_fonciers` + `rev_autre`)>='1300')
  AND (`logement` = 'proprietaire')
  AND (`cp`!='99')
  AND (LOWER(  `e_contrat` ) REGEXP  '(cdi|fonctionnaire|public|independant)'
  OR LOWER(  `c_contrat` ) REGEXP  '(cdi|fonctionnaire|public|independant)'
  OR LOWER(  `e_profession` ) REGEXP  '(retraite)'
  OR LOWER(  `c_profession` ) REGEXP  '(retraite)')";
}
else if ($id==2){
  $clause="(`ficp` != 'yes' AND `ib`!= 'yes')
  AND (`cp` NOT REGEXP  '(20|9[789])[0-9]{3}')
  AND (CONCAT(IFNULL(`e_profession`,''),' ', IFNULL(`e_contrat`,'')) NOT REGEXP '(independant|artisan|commer[c|ç]ant|g[é|e]rant|entreprise)'
  OR CONCAT(IFNULL(`c_profession`,''),' ', IFNULL(`c_contrat`,'')) NOT REGEXP '(independant|artisan|commer[c|ç]ant|g[é|e]rant|entreprise)'
  )
  AND (`logement` REGEXP 'propri'
  AND (`conso_crd` + `dettes_autres` + `tresorerie` + `immo_crd` >= 30000)
  AND (`conso_crd` + `dettes_autres` + `tresorerie`   >= 12000)
  AND (`e_revenus` + `c_revenus` >= 2000)
  )OR(`logement` NOT REGEXP 'propri'
  AND (`conso_crd` + `dettes_autres` >= 24999)
  AND (`e_revenus` + `c_revenus` >= 1800)
  )
  AND (created_on > '2015-03-09 09:30:00')";
}
else if ($id==32){
  $clause="(`ib`!='yes' AND `ficp`!='yes')
  AND (`logement` REGEXP 'propri')
  AND (LOWER(CONCAT(IFNULL(`e_contrat`,''), IFNULL(`e_profession`,''), IFNULL(`c_contrat`,''), IFNULL(`c_profession`,''))) REGEXP  '(cdi|fonctionnaire|public|retrait)')
  AND ((`conso_crd` + `tresorerie`) >=25000)
  AND (created_on > '2015-03-18 13:00:00')";
}
else if ($id==35){
  $clause="(LOWER(`ib`) != 'yes' AND LOWER(`ficp`) != 'yes')
  AND (LEFT(`cp`,2) NOT IN (97,98))
  AND (LOWER(`etat_civil`)!='separe')
  AND (LOWER(`logement`) REGEXP '(loc|prop|emp)')
  AND (YEAR(CURRENT_DATE()) - YEAR(`e_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`e_dob`, '%m%d')) BETWEEN 27 AND 67)
  AND(((LOWER(`logement`) REGEXP '(loc|emp)')
  AND (`conso_crd` BETWEEN 10000 AND 70000)
  AND (LOWER(`e_contrat`) REGEXP '(foncti|cdi|retra)')
  AND (`loyer`/(`e_revenus` + `c_revenus` + `rev_autre` ) < 0.3)
  )OR(
    (LOWER(`logement`) REGEXP '(propr)')
    AND (`conso_crd` >= 9000)
    AND ((LOWER(`e_contrat`) REGEXP '(foncti|cdi|retra)' OR `e_profession` REGEXP '(entreprise|lib.rale|artisan|commer.ant|assistante)'))
    )
    )
    AND (`dep_pens_alim` IN (0,2,3))
    AND (`e_revenus` + `c_revenus` + `rev_autre` >= '1400')";
  }
  else if ($id==36){
    $clause="(`ficp`!='yes' AND `ib`!='yes')
    AND ((`conso_crd` + `immo_crd` + `dettes_autres` + `dettes_banque`)>= '20000')
    AND ((`conso_crd`+ `dettes_autres` + `dettes_banque`) >= '15000')
    AND ((`e_revenus` + `c_revenus` + `rev_fonciers` + `rev_autre`)>='1500')
    AND (LOWER(`logement`) REGEXP 'propri')
    AND (LEFT(`cp`,2) !='99')
    AND (LEFT(`cp`,2) !='97')
    AND (LOWER( `e_contrat` ) REGEXP '(cdi|fonctionnaire|public|retraite)'
    OR LOWER( `c_contrat` ) REGEXP '(cdi|fonctionnaire|public|retraite)'
    OR LOWER( `e_profession` ) REGEXP '(retraite)'
    OR LOWER( `c_profession` ) REGEXP '(retraite)')";
  }
  else if ($id==12){
    $clause="(IFNULL(`cp`,'') NOT REGEXP '^(20[12][0-9]{2}|(9(6|7)[1-6]|98[4678])[0-9]{2})')
    AND ((`e_revenus` + `c_revenus` + `rev_autre`) >= '1300')
    AND (`ficp` != 'yes' AND `ib` != 'yes')
    AND((`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '24' AND '75')
    OR(`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '24' AND '75'))
    AND ((`conso_crd` + `dettes_autres` + `dettes_banque` + `tresorerie` )>= '17000')
    AND ((CONCAT(IFNULL(`e_profession`,''), ' ', IFNULL(`e_contrat`,'')) REGEXP '(ncti|cdi)')
    OR (CONCAT(IFNULL(`c_profession`,''), ' ', IFNULL(`c_contrat`,'')) REGEXP '(ncti|cdi)'))
    AND (IFNULL(`logement`,'') NOT REGEXP '^(propri)')";
  }
  else if ($id==17){
    $clause="(`cp` NOT REGEXP '^(20[12][0-9]{2}|(9(6|7)[1-6]|98[4678])[0-9]{2})')
    AND ((`e_revenus` + `c_revenus` + `rev_autre`) >= '1300')
    AND ((`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '24' AND '74')
    OR(`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '25' AND '74'))
    AND ((`conso_crd` + `immo_crd` + `dettes_autres` + `dettes_banque` + `tresorerie` )>= '15000')
    AND((CONCAT(IFNULL(`e_profession`,''),' ', `e_contrat`) REGEXP '(nction|cdi)')
    OR(CONCAT(IFNULL(`c_profession`,''), ' ', `c_contrat`) REGEXP '(nction|cdi)'))
    AND (`logement` = 'proprietaire')";
  }
  else if($id==40){
    $clause="(ficp!='yes' AND ib!='yes')
    AND ((`conso_crd` + `dettes_autres` + `dettes_banque`) >= '20000')
    AND (`logement`!='proprietaire' AND `logement`!='heberge')
    AND (`e_revenus` + `c_revenus`+ `rev_fonciers` + `rev_pens_alim` + `rev_autre`)>='1500'
    AND (`cp`!='99')
    AND created_on > '2015-08-29 09:00:00'
    AND (LOWER( `e_contrat` ) REGEXP '(cdi|fonctionnaire|public|independant)'
    OR LOWER( `c_contrat` ) REGEXP '(cdi|fonctionnaire|public|independant)'
    OR LOWER( `e_profession` ) REGEXP '(retraite)'
    OR LOWER( `c_profession` ) REGEXP '(retraite)')";
  }
  else if ($id==15){
    $clause="((`e_revenus` + `c_revenus` + `rev_autre`) >= '1500')
    AND (`conso_crd` BETWEEN '1000' AND '93000')
    AND (IFNULL(`cp`,'') NOT REGEXP '^(99|(97[1-6]|98[4678])[0-9]{2})$')
    AND ((`conso_crd` + `immo_crd` + `tresorerie`) >= '15000')
    AND (`ficp` != 'yes' AND `ib` != 'yes')
    AND (IFNULL(`etat_civil`,'') NOT REGEXP '(separe|divorc)')
    AND (IFNULL(`logement`,'') REGEXP '(locataire|proprietaire|employeur)')
    AND (CONCAT(IFNULL(`e_profession`,''), ' ', IFNULL(`e_contrat`,'')) NOT REGEXP '(cdd)')
    AND (
      (CONCAT(IFNULL(`e_profession`,''), ' ', IFNULL(`e_contrat`,'')) NOT REGEXP '(rim|chom|sans)')
      OR
      (CONCAT(IFNULL(`c_profession`,''), ' ', IFNULL(`c_contrat`,'')) NOT REGEXP '(rim|chom|sans)')
      )
      AND (CONCAT(IFNULL(`e_profession`,''), ' ', IFNULL(`e_contrat`,''), ' ', IFNULL(`c_profession`,''), ' ', IFNULL(`c_contrat`,'')) NOT REGEXP '(artis|comer)')
      AND (
        (`e_dob` IS NULL OR YEAR(CURDATE()) - YEAR(`e_dob`) BETWEEN '25' AND '65')
        OR
        (`c_dob` IS NOT NULL AND YEAR(CURDATE()) - YEAR(`c_dob`) BETWEEN '25' AND '65')
        )
        AND (
          CASE
          WHEN (`immo_crd` < '1000' AND `valeur_immo` < '1000') THEN TRUE
          WHEN (`immo_crd` > '1000' AND IF(`valeur_immo`=0,80000,`valeur_immo`) > '1000') THEN (ROUND(((((`conso_crd` + `immo_crd` + `tresorerie`) + (((`conso_crd` + `immo_crd` + `tresorerie`) * 9) / 100)) * 100) / IF(`valeur_immo`=0,80000,`valeur_immo`)), 0) < '80')
          ELSE FALSE
          END
          )
          AND (`created_on` >='2014-11-22 00:00:00')";
        }
    else if ($id==44){
        $clause="`ficp` != 'yes' 
        AND `ib` != 'yes'
        AND LEFT(`cp`,2) NOT IN ('99', '97')
        AND `conso_mens`>0
        AND `conso_crd`>0
        AND (`immo_crd` + `conso_crd`) >= '8000'
        AND (`e_revenus` + `c_revenus`) >= '1500'
        AND (    YEAR(CURRENT_DATE()) - YEAR(`e_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`e_dob`, '%m%d')) BETWEEN 20 AND 73
                OR
                YEAR(CURRENT_DATE()) - YEAR(`c_dob`)- (DATE_FORMAT(CURRENT_DATE(), '%m%d') < DATE_FORMAT(`c_dob`, '%m%d')) BETWEEN 20 AND 73
            )
        AND ( (`logement` = 'locataire' AND  ((((6.5/100/12*`conso_crd`* 1.06)/(1-(1/POWER(1+6.5/100/12, 12*12))))+`loyer`)/(`e_revenus` + `c_revenus`))*100 < 47 ) 
              OR 
              (`logement` = 'proprietaire' AND (((3.5/100/12*(`conso_crd`+`immo_crd`)* 1.09)/(1-(1/POWER(1+3.5/100/12, 25*12))))/(`e_revenus` + `c_revenus`))*100 < 45 )
            )

        AND NOT( (`c_nom` IS NULL) AND (`e_contrat`= 'cdd' OR `e_contrat`= 'sans emploi'))
        AND (`conso_crd` + `dettes_autres` + `tresorerie` + `immo_crd` <=19999)
        AND `created_on` > '2015-03-01 23:59:59'";
        }
        return $clause;
      }
      function all_char_pos($string,$find,$debut,&$char_positions){
        $pos = strpos($string,$find,$debut);
        if ($pos !== false) {
          $char_positions[]=$pos;
          //echo $char_positions."|";
          $debut=$pos+1;
          all_char_pos($string,$find,$debut,$char_positions);
        }
        $nb_occurence=count($char_positions);
        return $nb_occurence;
      }
      function extract_different_clause($clause,&$array_ouverture_fermeture){
        // recuperation de la position de toutes les parentheses de la where clause
        $array_pos_ouvre=array();
        $nb_pos_ouvre=all_char_pos($clause,'(',0,$array_pos_ouvre);
        $array_pos_ferme=array();
        $nb_pos_ferme=all_char_pos($clause,')',0,$array_pos_ferme);
        if ($nb_pos_ouvre!=$nb_pos_ferme){
          $message="L expression contient un nombre different de parenthese ouvrante et fermente<br>
          nombre de parenthese(s) ouverte(s) : $nb_pos_ouvre<br>
          nombre de parenthese(s) fermee(s) : $nb_pos_ferme";
          throw new Exception($message);
        }
        else{
          $parenthese_ouverte_deja_ferme=array();
          $nb_fermeture=0;
          for($i=0;$i<count($array_pos_ferme);$i++){
            //echo $i." ".$array_pos_ferme[$i]."<br>";
            //pour chaque parenthèse fermée on recherche quelle est la parenthèse ouverte associée soit :
            //celle dont la position est la plus élevée
            //mais inférieure à la position de la parenthese fermée ($array_pos_ouvre[$j] < $array_pos_ferme[$i])
            //et qui n'a pas déjà été associée à une parenthese fermée (!in_array($array_pos_ouvre[$j],$parenthese_ouverte_deja_ferme))
            for($j=0;$j<count($array_pos_ouvre) && $array_pos_ouvre[$j] < $array_pos_ferme[$i];$j++){
              if (!in_array($array_pos_ouvre[$j],$parenthese_ouverte_deja_ferme)){
                //echo $j." ".$array_pos_ouvre[$j]."<br>";
                $parenthese_ouverte=$array_pos_ouvre[$j];
                $array_ouverture_fermeture[$nb_fermeture]=array($array_pos_ouvre[$j],$array_pos_ferme[$i]);
              }
            }
            $parenthese_ouverte_deja_ferme[]=$parenthese_ouverte;//on stocke la position de la parentheses ouverte qui est fermee
            $nb_fermeture++;
            //echo "<hr>";

          }
          //print_r($array_ouverture_fermeture);
          //echo "<hr>";
          for ($i=0;$i<count($array_ouverture_fermeture)-1;$i++){
            //les positions stockees dans le dernier element du tableau sont forcement à prendrevcar contenant la posotion de la derniere paranthese fermante
            for ($j=1;$j<count($array_ouverture_fermeture);$j++){
              //Si l'expression entre une parathese ouverte est fermmee est contenu dans une autre parenthese il faut supprimer la position des parentheses
              if($array_ouverture_fermeture[$i][0]>$array_ouverture_fermeture[$j][0] && $array_ouverture_fermeture[$i][1]< $array_ouverture_fermeture[$j][1]){
                $unset[]=$i;
              }
            }
          }
          //suppression des positions de parenthese ouvrante fermante contenu contenues dans une autre parathese ouvrante fermante
          for($i=0;$i<count($unset);$i++){
            unset($array_ouverture_fermeture[$unset[$i]]);
          }
          //print_r($array_ouverture_fermeture);
          //echo "<hr>";
        }
        return true;
      }
      function gestion_error($message,$debug_mode){
        if ($debug_mode==true){
          die($message);
        }
        else{
          $message=preg_replace("~\R~u", " ", $message);
          $message= str_replace("\t"," ", $message);
          $message= str_replace("<br>"," ", $message);
          $message= str_replace(" "," ", $message);
          $message=trim($message);
          error_log($message);
        }
      }
      //include ('function.php');
      $debug_mode=true;
      $today=date('Y-m-d');
      if ($debug_mode==false){
        $error_log_file=$today."_bug_rapport.txt";
        ini_set("log_errors", 1);
        ini_set("error_log",$error_log_file);
      }

      $now_less_one_hour= date('Y-m-d H:i:s', time() - 3600);
      $today=date('Y-m-d');
      $tomonth=date('Y-m');
      //read config.ini

      //read db.ini
      /*
      $db_host = 'sqlprive-rm319-001.privatesql';
      $db_name = 'geditech';
      $db_user = 'geditech';
      $db_pass = 'Pthsknum24';

      try{
      // Connexion à la base de données
      $db = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
      // Configuration du pilote : nous voulons des exceptions
      $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
    }
    catch(Exception $e){
    gestion_error("Échec connexion sql prive :<br>".$e->getMessage(),$debug_mode);
  }
  */

  include_once('../inc/db_sqlprive.inc'); //version 2017 - Connexion BDD
  $db = $db_sp;

  /*
  $sql="SELECT `sc_courtiers`.`id`, `sc_courtiers`.`uuid`, `sc_courtiers`.`code_courtier`,`sc_courtiers`.`interval_doubloons`, `sc_courtiers`.`order`, `sc_filtres`.`id` AS 'id_filtre', `sc_filtres`.`clause`, `sc_filtres`.`type`
  FROM `sc_courtiers`
  INNER JOIN `sc_filtres` ON `sc_filtres`.`id_courtier`= `sc_courtiers`.`id`
  WHERE `sc_courtiers`.`deactivated`='no' AND `sc_courtiers`.`deleted`='no' AND `sc_filtres`.`status`='enabled' AND `sc_filtres`.`deleted`='no'
  AND `sc_filtres`.`id` IN (18,26,15,4,24,25,2,32,35,36,12,17)
  ORDER BY `sc_filtres`.`type` ASC,  `sc_courtiers`.`order` ASC, `sc_filtres`.`order` ASC";
  */
  $sql = "SELECT `sc_courtiers`.`id`, `sc_courtiers`.`uuid`, `sc_courtiers`.`code_courtier`,`sc_courtiers`.`interval_doubloons`, `sc_courtiers`.`order`,
  `sc_filtres`.`id` AS 'id_filtre', `sc_filtres`.`clause`, `sc_filtres`.`type`, `sc_filtres`.`interval_older`
  FROM `sc_courtiers`
  INNER JOIN `sc_filtres` ON `sc_filtres`.`id_courtier`= `sc_courtiers`.`id`
  WHERE `sc_courtiers`.`deactivated`='no' AND `sc_courtiers`.`deleted`='no' AND `sc_filtres`.`status`='enabled' AND `sc_filtres`.`deleted`='no'
  AND `sc_courtiers`.`id` != '34'
  AND `sc_courtiers`.`type` !='3-demo'  AND `sc_filtres`.`id` NOT IN (33)
  ORDER BY `sc_courtiers`.`order` ASC, `sc_filtres`.`order` ASC";
  try{
    $res= $db->query($sql);
  }
  catch(Exception $e){
    $db = null;
    gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
  }
  //read db.ini

  $max_interval_doubloons=0;
  $courtier=array();
  $filtre=array();
  $filtre_affiche=array();
  $array_as=array();
  $ifs="";
  while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
    if (substr($r['code_courtier'],0,4)=='hsc_') $r['code_courtier']=substr($r['code_courtier'],4);
    $id_courtier_geditech[$r['id']]=$r['code_courtier'];
    if (substr($r['clause'],0,4 )=='AND ') $r['clause']=substr($r['clause'],4);
    $courtier[$r['id']]=$r;
    $filtre[$r['id_filtre']]=$r;
    $id_filtre_courtier[$r['id_filtre']]=$r['code_courtier'];
    //echo $r['clause']."<br>";
    $clause=$r['clause'];
    $clause=str_replace('   ','&nbsp;&nbsp;',$clause);
    $filtre_affiche[$r['code_courtier']."_filtre_".$r['id_filtre']]=nl2br($clause);
    $ifs.="IF((".$r['clause']."),'oui','non') AS total_filtre_".$r['code_courtier']."_filtre_".$r['id_filtre'].", ";
    $r['clause']=parenthese_filtre($r['id_filtre'],$r['clause']);
    $different_clause=array();
    //$r['clause']="abcd='toto'";;
    try{
      $extract_different_clause=extract_different_clause($r['clause'],$different_clause);
      if (count($different_clause)!=0){
        $i=0;
        foreach ($different_clause as $key => $value){
          $debut=$value[0];
          $fin=$value[1];
          $longeur=$fin-$debut+1;
          //echo substr($r['clause'],$debut,$longeur)."<br>";
          $array_as[$r['code_courtier']."_filtre_".$r['id_filtre']][$i]=substr($r['clause'],$debut,$longeur);
          $as=$r['code_courtier']."_filtre_".$r['id_filtre'].'|_|'.$i;
          $ifs.="IF(".substr($r['clause'],$debut,$longeur).",'oui','non') AS '$as', ";
          $i++;
        }
      }
      else{
        $as=$r['code_courtier']."|_|".$as;
        $ifs.="IF(".$r['clause'].",'oui','non') AS '$as', ";
      }
    }
    catch (Exception $e){
      $db=null;
      exit ('Interruption script<hr>Exception reçue :<hr>'.($e->getMessage()));
    }
  }
  //echo "<hr>";
  //echo $ifs."<hr>";
  /*
  if ($debug_mode==true){
  //echo "<hr>";
  //print_r($courtier);
  //echo "<hr>";
}
*/
$ifs=substr($ifs,0,-2);//space and comma

$dates=array();
$dates[]=date('Y-m-d',strtotime("-1 days"));
$dates[]=date('Y-m-d',strtotime("-2 days"));
if (date('G')<10){
  $dates[]=date('Y-m-d',strtotime("-3 days"));
}
else{
  $dates[]=date('Y-m-d');
}

/*
$dates=array();
$debut_jour=0;
for($i=0;$i<11;$i++){
$total_days=$i+$debut_jour;
$dates[]=date('Y-m-d',strtotime("-".$i." days"));
}
*/
/*
$db_host = 'mysql4.60gp';
$db_name = 'rachatde';
$db_user = 'rachatde';
$db_pass = 'bgHtzes45';
try{
// Connexion à la base de données
$db2 = new PDO("mysql:host=".$db_host.";dbname=".$db_name.";charset=utf8", $db_user, $db_pass);
// Configuration du pilote : nous voulons des exceptions
$db2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Obligatoire pour la suite
}
catch(Exception $e){
gestion_error("Échec connexion rdc :<br>".$e->getMessage(),$debug_mode);
}
*/
//include_once('../inc/db_rachatde.inc'); //version 2017 - Connexion BDD
//$db2 = $db_rc;

for ($a=0;$a<count($dates);$a++){
  $date=$dates[$a];
  $sql="SELECT *, $ifs
  FROM `sc_leads_4sale`
  WHERE ";
  if (!isset($_GET['email']))$sql.=" LEFT(`created_on`,10)='$date' ";
  else $sql.="`email`='".$_GET['email']."'";
  $sql.= " ORDER BY id DESC";
  //echo $sql."<hr>";

  try{
    $res= $db->query($sql);
  }
  catch(Exception $e){
    $db = null;
      echo "test4";
    gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
  }
  $tab_envoi=array();
  $data_lead=array();
  $affiche_result=array();
  $emails="";
  while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
    //print_r($r);
    //echo "<br>";
    $affiche_result[]=$r;
    $emails.="'".$r['email']."',";
  }
  $affiche_filtre=array();;
  $affiche_lead=array();
  $array_affiche_lead=array();
  $array_affiche_courtier=array();
  $array_affiche_filtre=array();
  for ($i=0;$i<count($affiche_result);$i++){
    foreach ($affiche_result[$i] as $key => $value){
      //echo $key." => ".$value."<br>";
      $pos=strpos($key,"total_filtre_");
      $pos2=strpos($key,"|_|");
      if ($key=='id'){
        //echo "<hr><hr><hr>";
        $id_lead=$value;
        //echo $id_lead."<br>";
      }
      else if ($pos!==false){//on recupere la valeur du test filtre
        $courtier_filtre_name=str_replace('total_filtre_','',$key);
        //echo "<hr>".$courtier_filtre_name."<br>";
        $array_affiche_lead[$id_lead]['courtier_name'][]=$courtier_filtre_name;
        $array_affiche_courtier[$id_lead][$courtier_filtre_name]=array("filtre"=>$filtre_affiche[$courtier_filtre_name],"value"=>$value);
      }
      else if ($pos2!==false){
        $courtier_if=explode("|_|",$key);
        $pos_anti_quote=array();
        $as_string=$array_as[$courtier_if[0]][$courtier_if[1]];
        all_char_pos($as_string,'`',0,$pos_anti_quote);
        $values_fields_in_if="";
        for ($j=0;$j<count($pos_anti_quote);$j++){//on recupere la valeur des champs de chaque sous filtre
          $debut=$pos_anti_quote[$j]+1;
          $j++;
          $fin=$pos_anti_quote[$j];
          $longeur=$fin-$debut;
          $field=substr($as_string,$debut,$longeur);
          //echo $field."<br>";
          $field_already_exists=strpos($values_fields_in_if,$field);
          if ($field_already_exists===false){
            if (is_null($affiche_result[$i][$field])) $affiche_result[$i][$field]="NULL";
            if (empty($affiche_result[$i][$field])) $affiche_result[$i][$field]="empty";
            $values_fields_in_if.=$field." => ".$affiche_result[$i][$field]." ";
          }
        }
        $array_affiche_filtre[$id_lead][$courtier_filtre_name][]=array('clause' => substr($as_string,1,-1),'value_clause'=> $value,'value_fields' => $values_fields_in_if);
      }
      else{//on recupere la valeur des champs du lead
        $array_affiche_lead[$id_lead][$key]=$value;
        //echo $key." ".$value."<br>";
      }
    }
  }
  $emails=substr($emails,0,-1);
  $sql="SELECT id_devis,code_courtier,email,status,info,transmis_le FROM `leads_courtiers`
  WHERE email IN ($emails)";
  try{
    $res= $db->query($sql);
  }
  catch(Exception $e){
    $db = null;
    gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
  }

  $array_affiche_vente=array();
  while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
    //print_r($r);
    //echo "<br>";
    $array_affiche_vente[$r['email']][]=$r;
  }
  $sql="SELECT `id_filter`, `id_leads_4sale`, `email`, `datetime_sale`, `datetime_export`
  FROM `sc_stats_sales`
  WHERE email IN ($emails)
  ORDER BY datetime_export DESC";
  //echo $sql."<hr>";
  try{
    $res= $db->query($sql);
  }
  catch(Exception $e){
    $db_geditech = null;
    gestion_error("Érreur sql :<br>$sql<br>".$e->getMessage(),$debug_mode);
  }
  $array_affiche_sc_stats_sales=array();
  while ($r= $res->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)){
    $r['interval_older']=$filtre[$r['id_filter']]['interval_older'];
    $array_affiche_sc_stats_sales[$r['id_leads_4sale']][$r['id_filter']]=$r;
  }
  /*echo "<pre>";
  print_r($array_affiche_sc_stats_sales);
  echo "</pre>";*/
  $date_file=str_replace('-','_',$date);
  $file="data_filtre/".$date_file.".txt";
  $cipher = new Cipher('babar et celeste vont au ski a cauteret');
  if(file_exists($file)) unlink($file);

  $serialize=base64_encode(serialize($array_affiche_lead));
  $serialize = $cipher->encrypt($serialize);
  file_put_contents($file, $serialize.PHP_EOL,FILE_APPEND);
  //print_r($array_affiche_courtier);
  $serialize1=base64_encode(serialize($array_affiche_courtier));
  $serialize1 = $cipher->encrypt($serialize1);
  file_put_contents($file, $serialize1.PHP_EOL,FILE_APPEND);
  //print_r($array_affiche_filtre);
  $serialize2=base64_encode(serialize($array_affiche_filtre));
  $serialize2 = $cipher->encrypt($serialize2);
  file_put_contents($file, $serialize2.PHP_EOL,FILE_APPEND);
  //print_r($array_affiche_vente);
  $serialize3=base64_encode(serialize($array_affiche_vente));
  $serialize3 = $cipher->encrypt($serialize3);
  file_put_contents($file, $serialize3.PHP_EOL,FILE_APPEND);
  //print_r($array_sc_stats_sales);
  $serialize4=base64_encode(serialize($array_affiche_sc_stats_sales));
  $serialize4 = $cipher->encrypt($serialize4);
  file_put_contents($file, $serialize4,FILE_APPEND);
}

$db=null;
//$db2=null;
ob_end_flush();
?>
