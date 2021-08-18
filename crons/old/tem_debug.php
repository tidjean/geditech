<?php
// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// fix
define('HTTP_HOST', 'www.geditech.com');

// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');
//include_once ('../inc/config.inc');
include_once ('../inc/db_sqlprive.inc');


$liste_regions = array(
  'Alsace' => array('67', '68'),
  'Aquitaine' => array(
    '24',
    '33',
    '40',
    '47',
    '64'),
    'Auvergne' => array(
      '03',
      '15',
      '43',
      '63'),
      'Basse-Normandie' => array(
        '14',
        '50',
        '61'),
        'Bourgogne' => array(
          '21',
          '58',
          '71',
          '89'),
          'Bretagne' => array(
            '22',
            '29',
            '35',
            '56'),
            'Centre' => array(
              '18',
              '28',
              '36',
              '37',
              '41',
              '45'),
              'Champagne-Ardenne' => array(
                '08',
                '10',
                '51',
                '52'),
                'Corse' => array('20'),
                'DOM-TOM' => array('97', '98'),
                'Franche-Comté' => array(
                  '25',
                  '39',
                  '70',
                  '90'),
                  'Haute-Normandie' => array('27', '76'),
                  'Ile de France' => array(
                    '75',
                    '77',
                    '78',
                    '91',
                    '92',
                    '93',
                    '94',
                    '95',
                    '99'),
                    'Languedoc-Roussillon' => array(
                      '11',
                      '30',
                      '34',
                      '48',
                      '66'),
                      'Limousin' => array(
                        '19',
                        '23',
                        '87'),
                        'Lorraine' => array(
                          '54',
                          '55',
                          '57',
                          '88'),
                          'Midi-Pyrénées' => array(
                            '09',
                            '12',
                            '31',
                            '32',
                            '46',
                            '65',
                            '81',
                            '82'),
                            'Nord / Pas-de-Calais' => array('59', '62'),
                            'Pays de la Loire' => array(
                              '44',
                              '49',
                              '53',
                              '72',
                              '85'),
                              'Picardie' => array(
                                '02',
                                '60',
                                '80'),
                                'Poitou-Charentes' => array(
                                  '16',
                                  '17',
                                  '79',
                                  '86'),
                                  'Provence Alpes Côte d\'Azur' => array(
                                    '04',
                                    '05',
                                    '06',
                                    '13',
                                    '83',
                                    '84'),
                                    'Rhône-Alpes' => array(
                                      '01',
                                      '07',
                                      '26',
                                      '38',
                                      '42',
                                      '69',
                                      '73',
                                      '74'));
                                      //----------------------------------------------

                                      // Renvoie la région à partir du code postal ou du numéro de département
                                      function region($codepostal) {
                                        global $liste_regions;
                                        $departement = substr($codepostal, 0, 2);
                                        if (is_array($liste_regions)) {
                                          foreach ($liste_regions as $region => $liste_dep) {
                                            if (in_array($departement, $liste_dep)) {
                                              return $region;
                                            }
                                          }
                                        }
                                        return null;
                                      }

                                      // connect to db rachatdecredit.org
                                      //$db_rc = mysql_connect('mysql4.60gp', 'rachatde', 'bgHtzes45') or die(mysql_error($db_rc));
                                      //mysql_select_db('rachatde', $db_rc) or die(mysql_error($db_rc));
                                      //mysql_ping($db_rc) or die('Not connected on RDC');
                                      //mysql_query("SET NAMES `utf8`;SET CHARACTER SET `utf8`;", $db_rc);
                                     // include_once('../inc/db_rachatde.inc');


                                      // obtiens tous les leads
                                      $q = "SELECT
                                      `ident`,
                                      `nom_emprunteur`,
                                      `prenom_emprunteur`,
                                      `email`,
                                      `total_solde_pret_conso_racheter`,
                                      `montant_autres_dettes`,
                                      `moyen_connu`,
                                      `autres`,
                                      `Revenus_nets_imposables`,
                                      `Revenus_nets_imposables2`,
                                      `total_solde_pret_immo_rachete`,
                                      `total_solde_pret_conso_racheter`,
                                      `code_postal`,
                                      LOWER(`ville`) AS `ville`,
                                      `total_mensuel_pret`
                                      FROM `dossier`
                                      WHERE `date` < DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 32 DAY), '%y%m%d')
                                      AND `date` >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 216 DAY), '%y%m%d')
                                      AND `sDistribution` != '' /* parce que il doit etre deja envoye */
                                      AND `email` LIKE '%@%.%'
                                      AND `code_postal` NOT REGEXP '^(97[1-6]|98[4678])[0-9]{2}$'
                                      GROUP BY `email`
                                      ORDER BY `ident`
                                      "; // query



                                      // query
                                      $q = $db_sp->query($q);

                                      // results
                                      if ((bool)$q->rowCount()) {

                                        # limit
                                        $l = 500;

                                        // while
                                        while ($t = $q->fetch()) { //fetch assoc

                                          

                                          // double stripslashes
                                          $t = array_map('stripslashes', $t);
                                          $t = array_map('stripslashes', $t);


                                          debug('<br />#'.__line__.' - '.$t['email']);


                                          // check if already account
                                          $q1 = sprintf("SELECT `id`, `password`, `code_postal`, `ville`, `region`, `mail_sended`, `created_on` FROM `temoignages` WHERE `email` = '%s' LIMIT 1;", $t['email']);
                                          // query
                                          $q1 = $db_sp->query($q1);
                                          // results
                                          if ((bool)$q1->rowCount()) {

                                            $q1 = $q1->fetch();

                                            $t['password'] = strrev($q1['password']);

                                            /*if (empty($q1['code_postal']) and empty($q1['ville'])) {
                                              if ((!empty($t['code_postal']) and is_numeric($t['code_postal'])) or !empty($t['ville'])) {
                                                // update
                                                $db_sp->query(sprintf("UPDATE `temoignages` SET `code_postal` = '%d', `ville` = '%s' WHERE `id` = '%d' LIMIT 1;", helper_mysql_real_escape_string($t['code_postal']), helper_mysql_real_escape_string($t['ville']), $q1['id']));
                                              }
                                            }*/


                                            if (is_null($q1['created_on']) and (empty($q1['mail_sended']) or $q1['mail_sended'] == '0000-00-00 00:00:00')) {

                                              // load class
                                              class_exists('Mailer', false) or include_once ('../inc/lib.mailer.inc');

                                              $t['url_temoignage'] = 'temoignages-regional-rachat-credit';
                                              $t['url_temoignage'] = sprintf('temoignages-rachat-credit-%s', $q1['region']);


                                              // mail
                                              $_mail_body = "<img src=\"http://www.geditech.com/images/temoignages.jpg\" alt=\"Témoignages sur nos courtiers partenaires\" />\n\n{{fullname}}, bonjour !\n\nAvez vous finalisé votre rachat de credit ? Souhaitez vous apporter votre témoignage ? Comment c'est deroulé l'operation ? Qu'elles remarques avez vous à faires ? Souhaitez vous remercier, apporter un soutien au courtier qui vous a aidé dans vos demarches ?\nRendez-vous sur notre site Internet, rubrique \" <a href=\"{{http_autofull}}{{url_temoignage}}.html?email={{email}}&amp;password={{password}}\" target=\"_blank\">témoignages</a> \". Votre témoignage sur nos courtiers partenaires nous intéresse.\n\n<a href=\"{{http_autofull}}\">Geditech</a> - mises en relation courtier client.\n\n<em>P.S. : Veuillez ne pas répondre à cet email car les messages reçus à cette adresse ne sont pas lus.</em>";
                                              $_mail_body = str_replace('{{fullname}}', fix_fullname($t['nom_emprunteur'], $t['prenom_emprunteur']), $_mail_body);
                                              $_mail_body = str_replace('{{email}}', $t['email'], $_mail_body);
                                              $_mail_body = str_replace('{{password}}', $t['password'], $_mail_body);
                                              $_mail_body = str_replace('{{http_autofull}}', 'http://www.geditech.com/', $_mail_body);
                                              $_mail_body = str_replace('{{url_temoignage}}', $t['url_temoignage'], $_mail_body);
                                              $_mail_body = nl2br($_mail_body);

                                              #debug($t);


                                              // mailer
                                              $mail_p = new Mailer();
                                              $mail_p->IsHTML();
                                              $mail_p->AddReplyTo('contact@geditech.com');
                                              #$mail_p->ConfirmReadingTo = 'marcrenaudeaux@gmail.com';
                                              $mail_p->SetFrom('noreply@geditech.com', 'Site GEDITECH'); // expediteur
                                              $mail_p->AddTo($t['email'], fix_fullname($t['nom_emprunteur'], $t['prenom_emprunteur']));
                                              #$mail_p->AddBCC(WGR_MAIL);
                                              #$mail_p->AddBCC('marcrenaudeaux@gmail.com');
                                              $mail_p->setSubject("Votre avis sur nos courtiers partenaires nous intéresse."); // subject
                                              $mail_p->MsgHTML($_mail_body); // body content
                                              print_r($_mail_body);                                             
                                              /*if ($mail_p->Send()) {
                                                // update
                                                $db_sp->query(sprintf("UPDATE `temoignages` SET `mail_sended` = NOW() WHERE `id` = '%d' LIMIT 1;", $q1['id']));

                                                debug(' - update ok');

                                                # limit
                                                if (--$l <= 0) {
                                                  break;
                                                }
                                              }
                                              unset($mail_p);
                                              unset($_mail_body);*/
                                            }

                                            // optimise
                                            //is_resource($q1) and mysql_free_result($q1);
                                            unset($q1);

                                            // skip this $t
                                            //continue;
                                          }
                                          // optimise
                                          //isset($q1) and is_resource($q1) and mysql_free_result($q1);
                                          unset($q1);


                                          /**
                                          * ROUAIX
                                          **/

                                          $_txt_filtres = array();

                                          # filtre 1
                                        if (!(bool)abs((int)$t['total_solde_pret_conso_racheter']) /* and !(bool)abs((int)$t['montant_autres_dettes'])*/ ) {
                                          $_txt_filtres[] = "solde prêt consomation et/ou montant des autres dêttes inférieures au plafonds requis";
                                        }

                                        # filtre 2
                                        if ($t['moyen_connu'] == 'oui') {
                                          $_txt_filtres[] = "malheureusement on accepte pas les dossiers dont le demandeur est FICP";
                                        }

                                        # filtre 3
                                        if (strtolower($t['autres']) == 'oui') {
                                          $_txt_filtres[] = "malheureusement on accepte pas les dossiers dont le demandeur est interdit bancaire";
                                        }

                                        # filtre 4
                                        $t['Revenus_nets_imposables'] = preg_replace("/\D+/", '', (string )$t['Revenus_nets_imposables']);
                                        $t['Revenus_nets_imposables2'] = preg_replace("/\D+/", '', (string )$t['Revenus_nets_imposables2']);
                                        if (((int)$t['Revenus_nets_imposables'] + (int)$t['Revenus_nets_imposables2']) <= 1300) {
                                          $_txt_filtres[] = "vos revenus doivent être plus importants";
                                        }

                                        # filtre 5
                                        $t['total_solde_pret_immo_rachete'] = preg_replace("/\D+/", '', $t['total_solde_pret_immo_rachete']);
                                        $t['total_solde_pret_conso_racheter'] = preg_replace("/\D+/", '', $t['total_solde_pret_conso_racheter']);
                                        $t['montant_autres_dettes'] = preg_replace("/\D+/", '', $t['montant_autres_dettes']);
                                        if ((int)$t['total_solde_pret_immo_rachete'] + (int)$t['total_solde_pret_conso_racheter'] /* + (int)$t['montant_autres_dettes']*/ < 20000) {
                                          $_txt_filtres[] = "le capital restant dûs a racheter est insuffisant";
                                        }

                                        # filtre 6
                                        $t['code_postal'] = preg_replace("/\D+/", '', $t['code_postal']);
                                        empty($t['code_postal']) and $t['code_postal'] = '92000';
                                        !empty($t['code_postal']) and $t['code_postal'] = str_pad($t['code_postal'], 5, '0', STR_PAD_LEFT);
                                        if (in_array((int)substr($t['code_postal'], 0, 2), array(99, 97))) {
                                          $_txt_filtres[] = "on opére pas dans les départements DOM-TOM, 99 et le 97";
                                        }


                                        # filtre 7
                                        $t['total_mensuel_pret'] = preg_replace("/\D+/", '', $t['total_mensuel_pret']);
                                        $t['total_solde_pret_conso_racheter'] = preg_replace("/\D+/", '', $t['total_solde_pret_conso_racheter']);
                                        if (abs((int)$t['total_mensuel_pret']) <= 2 or abs((int)$t['total_solde_pret_conso_racheter']) <= 2) {
                                          $_txt_filtres[] = "on ne fais pas de rénégociation de crédit";
                                        }


                                        # filtre 8
                                        if ((int)$t['total_mensuel_pret'] + (int)$t['total_solde_pret_conso_racheter'] < 6000) {
                                          $_txt_filtres[] = "le solde total de votre prêt conso a racheter est insuffisant";
                                        }

                                        // if all filters passed
                                        /*if ((bool)count($_txt_filtres)) {
                                          unset($_txt_filtres);
                                          // skip this $t
                                          continue;
                                        }*/

                                        /**
                                        * ### ROUAIX
                                        **/
                                        // load class
                                        class_exists('Mailer', false) or include_once ('../inc/lib.mailer.inc');

                                        // all fields to lower case
                                        $t = array_map('strtolower', $t);

                                        // set account password
                                        !isset($t['password']) and $t['password'] = uniqueID(null, 8);
                                        $t['url_temoignage'] = 'temoignages-regional-rachat-credit';
                                        $t['region'] = region($t['code_postal']);
                                        !is_null($t['region']) and $t['region'] = urlSEO($t['region']) and $t['url_temoignage'] = sprintf('temoignages-rachat-credit-%s', $t['region']);


                                        // mail
                                        $_mail_body = "<img src=\"http://www.geditech.com/images/temoignages.jpg\" alt=\"Témoignages sur nos courtiers partenaires\" />\n\n{{fullname}}, bonjour !\n\nAvez vous finalisé votre rachat de credit ? Souhaitez vous apporter votre témoignage ? Comment c'est deroulé l'operation ? Qu'elles remarques avez vous à faires ? Souhaitez vous remercier, apporter un soutien au courtier qui vous a aidé dans vos demarches ?\nRendez-vous sur notre site Internet, rubrique \"<a href=\"{{http_autofull}}{{url_temoignage}}.html?email={{email}}&amp;password={{password}}\" target=\"_blank\">témoignages</a>\". Votre témoignage sur nos courtiers partenaires nous intéresse.\n\n<a href=\"{{http_autofull}}\">Geditech</a> - mises en relation courtier client.\n\nP.S. : <em>Veuillez ne pas répondre à cet email car les messages reçus à cette adresse ne sont pas lus.</em>";
                                        $_mail_body = str_replace('{{fullname}}', fix_fullname($t['nom_emprunteur'], $t['prenom_emprunteur']), $_mail_body);
                                        $_mail_body = str_replace('{{email}}', $t['email'], $_mail_body);
                                        $_mail_body = str_replace('{{password}}', strrev($t['password']), $_mail_body);
                                        $_mail_body = str_replace('{{http_autofull}}', 'http://www.geditech.com/', $_mail_body);
                                        $_mail_body = str_replace('{{url_temoignage}}', $t['url_temoignage'], $_mail_body);
                                        #$_mail_body = str_replace('{{reason}}', implode("\n", $_txt_filtres), $_mail_body);
                                        $_mail_body = nl2br($_mail_body);

                                        unset($_txt_filtres);

                                        #debug($t);


                                        // mailer
                                        $mail_p = new Mailer();
                                        $mail_p->IsHTML();
                                        $mail_p->AddReplyTo('contact@geditech.com');
                                        #$mail_p->ConfirmReadingTo = 'marcrenaudeaux@gmail.com';
                                        $mail_p->SetFrom('noreply@geditech.com', 'Site GEDITECH'); // expediteur
                                        $mail_p->AddTo($t['email'], fix_fullname($t['nom_emprunteur'], $t['prenom_emprunteur']));
                                        #$mail_p->AddBCC(WGR_MAIL);
                                        #$mail_p->AddBCC('marcrenaudeaux@gmail.com');
                                        $mail_p->setSubject("Votre avis sur nos courtiers partenaires nous intéresse"); // subject
                                        $mail_p->MsgHTML($_mail_body); // body content
                                        print_r($_mail_body);
                                        /*if ( $mail_p->Send()) {
                                          // real escape string
                                          $t = array_map('helper_mysql_real_escape_string', $t);

                                          
                                          // insert
                                          $q1 = sprintf("
                                          INSERT HIGH_PRIORITY INTO `temoignages` (`nom`, `prenom`, `email`, `password`, `code_postal`, `ville`, `region`, `deactivated`, `mail_sended`) VALUES ('%1\$s', '%2\$s', '%3\$s', '%4\$s', '%5\$s', '%6\$s', '%7\$s', 'no', NOW());", $t['nom_emprunteur'], $t['prenom_emprunteur'], $t['email'], $t['password'], $t['code_postal'], $t['ville'], $t['region']);
                                          $db_sp->query($q1);
                                          unset($q1);
                                        }*/
                                        #$_content .= $mail_p->getLog();
                                        //unset($mail_p);


                                        //unset($_mail_body);

                                        debug(' - ok');

                                        # limit
                                        if (--$l <= 0) {
                                          break;
                                        }

                                      }
                                      unset($t);
                                      debug('<br />');
                                      
                                    }
                                    //is_resource($q) and mysql_free_result($q);
                                    unset($q);
                                    // close connection with db
                                    //mysql_ping($db_rc) and mysql_close($db_rc);
                                    unset($db_rc);
                                    // close connection with db
                                    //mysql_ping($db) and mysql_close($db);
                                    unset($db_sp);

                                    echo basename(__file__).' - Done !!!';
                                    // -- EOF --
