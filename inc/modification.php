<?php
if (isset($_POST['modification_geditech'])) {
  if ($_POST['date'] != date('Y-m-d')) {
    $_POST['date'] = date('Y-m-d');
  }

  function validerNumero($telATester) {
    //Retourne le numéro s'il est valide, sinon false.
    return preg_match("/^(\+33|33|0)[0-9]{9}$/", $telATester) ? $telATester : false;
  }

  $nbrErreurs = 0;
  // Filtre plusieurs donnees grace a un tableau
  $obligatoire = array(
    'dob' => array(
      'filter' => FILTER_VALIDATE_INT,
      'options' => array(
        'min_range' => date('Y') - 100,
        'max_range' => date('Y') - 18
      )),
      'email' => (FILTER_VALIDATE_EMAIL),
      'cp' => array(
        'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
        'options' => array(
          'min_range' => 01000,
          'max_range' => 99999
        )),
        'revenus' => array(
          'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
          'options' => array(
            'min_range' => 0
          )),
          'pretConsoRachete' => array(
            'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
            'options' => array(
              'min_range' => 0
            )),
            'telephone' => array(
              'filter' => FILTER_CALLBACK,
              'options' => 'validerNumero'
            )
          );
          $resultatObligatoire = filter_input_array(INPUT_POST, $obligatoire);
          //Enregistrer des messages d'erreur perso.
          $messageErreur = array(
            'dob' => 'Veuillez entre une vrai annÃ©e de naissance.',
            'email' => ' Veuillez entre une vrai adresse de messagerie.',
            'cp' => 'Veuillez entre un vrai code postal.',
            'annees' => 'Veuillez entre une vrai annÃ©e de n\'aissance.',
            'revenus' => 'Veuillez entrer un nombre entier positif pour votre revenus',
            'pretConsoRachete' => 'Veuillez entrer un nombre entier positif pour votre credits a la consomation',
            'telephone' => 'Veuillez entrer un vrai numero'
          );
          foreach ($obligatoire as $cle => $valeur) { //Parcourir tous les champs voulus.
            if (empty($_POST[$cle])) { //Si le champ est vide.
              ${'m' . $cle} = 'Veuillez remplir le champ ' . $cle . '.<br/>';
              $nbrErreurs++;
            } elseif ($resultatObligatoire[$cle] === false) { //S'il n'est pas valide.
              ${'m' . $cle} = $messageErreur[$cle] . '<br/>';
              $nbrErreurs++;
            }
          }
          //test si prenom, nom, adresse existes
          $obligatoireSansFiltre = array('prenom', 'nom', 'adresse');
          foreach ($obligatoireSansFiltre as $cle) { //Parcourir tous les champs voulus.
            if (empty($_POST[$cle])) { //Si le champ est vide.
              ${'m' . $cle} = 'Veuillez remplir le champ ' . $cle . '.<br/>';
              $nbrErreurs++;
            }
          }

          //test les boutons radios
          $obligatoireRadio = array('ib', 'ficp', 'logement');
          foreach ($obligatoireRadio as $cle) { //Parcourir tous les champs voulus.
            if (empty($_POST[$cle])) { //Si le champ est vide.
              ${'m' . $cle} = 'Veuillez cliquez sur l\'un des boutons  <br/>';
              $nbrErreurs++;
            }
          }

          // Filtre plusieurs donnees grace a un tableau
          $nonObligatoire = array(
            'dobco' => array(
              'filter' => FILTER_VALIDATE_INT,
              'options' => array(
                'min_range' => date('Y') - 100,
                'max_range' => date('Y') - 18
              )),
              'revenusco' => array(
                'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                'options' => array(
                  'min_range' => 0
                )),
                'autreRevenus' => array(
                  'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                  'options' => array(
                    'min_range' => 0
                  )),
                  'bienImmo' => array(
                    'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                    'options' => array(
                      'min_range' => 0
                    )),
                    'loyer' => array(
                      'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                      'options' => array(
                        'min_range' => 0
                      )),
                      'pretImmoRachete' => array(
                        'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                        'options' => array(
                          'min_range' => 0
                        )),
                        'mensPretImmo' => array(
                          'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                          'options' => array(
                            'min_range' => 0
                          )),
                          'mensPretConso' => array(
                            'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                            'options' => array(
                              'min_range' => 0
                            )),
                            'tresorerie' => array(
                              'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                              'options' => array(
                                'min_range' => 0
                              ))
                            );
                            $resultatnonObligatoire = filter_input_array(INPUT_POST, $nonObligatoire);

                            //Enregistrer des messages d'erreur perso.
                            $messageErreur = array(
                              'dobco' => 'Veuillez entre une vrai annÃ©e de n\'aissance.',
                              'revenusco' => 'Veuillez entrer un nombre entier positif pour votre revenus .',
                              'autreRevenus' => 'Veuillez entrer un nombre entier positif pour votre autres revenus.',
                              'bienImmo' => 'Veuillez entrer un nombre entier positif pour votre valeur immobillier.',
                              'loyer' => 'Veuillez entrer un nombre entier positif pour votre loyer.',
                              'pretImmoRachete' => 'Veuillez entrer un nombre entier positif pour votre credits immobillier.',
                              'mensPretImmo' => 'Veuillez entrer un nombre entier positif pour votre  credits immobillier.',
                              'mensPretConso' => 'Veuillez entrer un nombre entier positif pour votre credits consomation',
                              'tresorerie' => 'Veuillez entrer un nombre entier positif pour votre tresorerie.',
                            );
                            foreach ($nonObligatoire as $cle => $valeur) { //Parcourir tous les champs voulus.
                              if (!empty($_POST[$cle]) && $resultatnonObligatoire[$cle] === false) { //Si le champ est vide.
                                ${'m' . $cle} = $messageErreur[$cle] . '<br/>';
                                $nbrErreurs++;
                              }
                            }
                            if ($nbrErreurs == 0) {
                              if (empty($_POST['dobco'])) {
                                $dobco = NULL;
                              } else {
                                $dobco = $_POST['dobco'] . '-01-01';
                              }
                              //Requette modification du lead
                              $req = $bdd_geditech->prepare('UPDATE sc_leads_4sale SET  e_nom =  :e_nom, e_prenom = :e_prenom, e_dob = :e_dob, e_profession = :e_profession, e_anciennete =  :e_anciennete, e_revenus = :e_revenus, c_nom = :c_nom, c_prenom = :c_prenom, c_dob = :c_dob, c_profession = :c_profession, c_anciennete = :c_anciennete, c_revenus =  :c_revenus, adresse = :adresse, cp = :cp, ville = :ville, tel_fix = :tel_fix, email = :email, etat_civil = :etat_civil, nb_enf = :nb_enf, rev_autre = :rev_autre, logement = :logement, valeur_immo = :valeur_immo, loyer = :loyer, dep_pens_alim = :dep_pens_alim, immo_crd = :immo_crd, immo_mens = :immo_mens, conso_crd = :conso_crd, conso_mens = :conso_mens, tresorerie = :tresorerie,  ficp = :ficp, ib = :ib, commentaires = :commentaires, date = :date WHERE ident = :ident');
                              $req->execute(array(
                                'ident' => $_POST['ident'],
                                'e_nom' => $_POST['nom'],
                                'e_prenom' => $_POST['prenom'],
                                'e_dob' => $_POST['dob'] . '-01-01',
                                'e_profession' => $_POST['profession'],
                                'e_anciennete' => $_POST['anciennete'],
                                'e_revenus' => $_POST['revenus'],
                                'c_nom' => $_POST['nomco'],
                                'c_prenom' => $_POST['prenomco'],
                                'c_dob' => $dobco,
                                'c_profession' => $_POST['professionco'],
                                'c_anciennete' => $_POST['ancienneteco'],
                                'c_revenus' => $_POST['revenusco'],
                                'adresse' => $_POST['adresse'],
                                'cp' => $_POST['cp'],
                                'ville' => $_POST['ville'],
                                'tel_fix' => $_POST['telephone'],
                                'email' => $_POST['email'],
                                'etat_civil' => $_POST['etatCivil'],
                                'nb_enf' => $_POST['nbrEnfant'],
                                'rev_autre' => $_POST['autreRevenus'],
                                'logement' => $_POST['logement'],
                                'valeur_immo' => $_POST['bienImmo'],
                                'loyer' => $_POST['loyer'],
                                'dep_pens_alim' => $_POST['pensionAlim'], //nbr credit
                                'immo_crd' => $_POST['pretImmoRachete'],
                                'immo_mens' => $_POST['mensPretImmo'],
                                'conso_crd' => $_POST['pretConsoRachete'],
                                'conso_mens' => $_POST['mensPretConso'],
                                'tresorerie' => $_POST['tresorerie'],
                                'ficp' => $_POST['ficp'],
                                'ib' => $_POST['ib'],
                                'commentaires' => $_POST['commentaire'],
                                'date' => $_POST['date']
                              ));
                              $count_req = $req->rowCount();
                              if ($count_req != 0) {
                                $message = "Relance effectuée";
                              } else {
                                $message = "Auncun relance effectuée";
                              }
                              $req->closeCursor(); // Termine le traitement de la requÃªte
                              //Requete qui recupere id du lead


                              $req_id = $bdd_geditech->prepare('SELECT id FROM sc_leads_4sale WHERE ident = :ident ');
                              $req_id->execute(array('ident' => $_POST['ident']));
                              $donnees = $req_id->fetch();
                              $id = $donnees['id'];
                              $req_id->closeCursor(); // Termine le traitement de la requÃªte
                              //Requete qui modifie la table sc_stats_sales

                              $req_udp = $bdd_geditech->prepare('UPDATE sc_stats_sales SET  exported = \'no\', datetime_export = null WHERE id_leads_4sale = :id');
                              $req_udp->execute(array('id' => $id));
                              $req_udp->closeCursor(); // Termine le traitement de la requÃªte
                            } else {

                            }
                          } else if (isset($_POST['modification_rachatde'])) {
                            $nbrErreurs = 0;
                            // Filtre plusieurs donnees grace a un tableau
                            function validerNumero($telATester) {
                              //Retourne le numéro s'il est valide, sinon false.
                              return preg_match("/^(\+33|33|0)[0-9]{9}$/", $telATester) ? $telATester : false;
                            }
                            $obligatoire = array(
                              'dob' => array(
                                'filter' => FILTER_VALIDATE_INT,
                                'options' => array(
                                  'min_range' => date('Y') - 100,
                                  'max_range' => date('Y') - 18
                                )),
                                'email' => (FILTER_VALIDATE_EMAIL),
                                'cp' => array(
                                  'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                  'options' => array(
                                    'min_range' => 01000,
                                    'max_range' => 99999
                                  )),
                                  'revenus' => array(
                                    'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                    'options' => array(
                                      'min_range' => 0
                                    )),
                                    'pretConsoRachete' => array(
                                      'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                      'options' => array(
                                        'min_range' => 0
                                      )),
                                      'telephone' => array(
                                        'filter' => FILTER_CALLBACK,
                                        'options' => 'validerNumero'
                                      )
                                    );
                                    $resultatObligatoire = filter_input_array(INPUT_POST, $obligatoire);
                                    //Enregistrer des messages d'erreur perso.
                                    $messageErreur = array(
                                      'dob' => 'Veuillez entre une vrai annÃ©e de naissance.',
                                      'email' => ' Veuillez entre une vrai adresse de messagerie.',
                                      'cp' => 'Veuillez entre un vrai code postal.',
                                      'annees' => 'Veuillez entre une vrai annÃ©e de n\'aissance.',
                                      'revenus' => 'Veuillez entrer un nombre entier positif pour votre revenus',
                                      'pretConsoRachete' => 'Veuillez entrer un nombre entier positif pour votre credits a la consomation',
                                      'telephone' => 'Veuillez entrer un vrai numero'
                                    );
                                    foreach ($obligatoire as $cle => $valeur) { //Parcourir tous les champs voulus.
                                      if (empty($_POST[$cle])) { //Si le champ est vide.
                                        ${'m' . $cle} = 'Veuillez remplir le champ ' . $cle . '.<br/>';
                                        $nbrErreurs++;
                                      } elseif ($resultatObligatoire[$cle] === false) { //S'il n'est pas valide.
                                        ${'m' . $cle} = $messageErreur[$cle] . '<br/>';
                                        $nbrErreurs++;
                                      }
                                    }
                                    //test si prenom, nom, adresse existes
                                    $obligatoireSansFiltre = array('prenom', 'nom', 'adresse');
                                    foreach ($obligatoireSansFiltre as $cle) { //Parcourir tous les champs voulus.
                                      if (empty($_POST[$cle])) { //Si le champ est vide.
                                        ${'m' . $cle} = 'Veuillez remplir le champ ' . $cle . '.<br/>';
                                        $nbrErreurs++;
                                      }
                                    }

                                    //test les boutons radios
                                    $obligatoireRadio = array('moyenConnu', 'autres', 'logement');
                                    foreach ($obligatoireRadio as $cle) { //Parcourir tous les champs voulus.
                                      if (empty($_POST[$cle])) { //Si le champ est vide.
                                        ${'m' . $cle} = 'Veuillez cliquez sur l\'un des boutons  <br/>';
                                        $nbrErreurs++;
                                      }
                                    }

                                    // Filtre plusieurs donnees grace a un tableau
                                    $nonObligatoire = array(
                                      'dobco' => array(
                                        'filter' => FILTER_VALIDATE_INT,
                                        'options' => array(
                                          'min_range' => date('Y') - 100,
                                          'max_range' => date('Y') - 18
                                        )),
                                        'revenusco' => array(
                                          'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                          'options' => array(
                                            'min_range' => 0
                                          )),
                                          'autreRevenus' => array(
                                            'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                            'options' => array(
                                              'min_range' => 0
                                            )),
                                            'bienImmo' => array(
                                              'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                              'options' => array(
                                                'min_range' => 0
                                              )),
                                              'loyer' => array(
                                                'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                                'options' => array(
                                                  'min_range' => 0
                                                )),
                                                'pretImmoRachete' => array(
                                                  'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                                  'options' => array(
                                                    'min_range' => 0
                                                  )),
                                                  'mensPretImmo' => array(
                                                    'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                                    'options' => array(
                                                      'min_range' => 0
                                                    )),
                                                    'mensPretConso' => array(
                                                      'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                                      'options' => array(
                                                        'min_range' => 0
                                                      )),
                                                      'investissement' => array(
                                                        'filter' => FILTER_VALIDATE_INT, //Valider l'entier.
                                                        'options' => array(
                                                          'min_range' => 0
                                                        ))
                                                      );
                                                      $resultatnonObligatoire = filter_input_array(INPUT_POST, $nonObligatoire);

                                                      //Enregistrer des messages d'erreur perso.
                                                      $messageErreur = array(
                                                        'dobco' => 'Veuillez entre une vrai annÃ©e de n\'aissance.',
                                                        'revenusco' => 'Veuillez entrer un nombre entier positif pour votre revenus .',
                                                        'autreRevenus' => 'Veuillez entrer un nombre entier positif pour votre autres revenus.',
                                                        'bienImmo' => 'Veuillez entrer un nombre entier positif pour votre valeur immobillier.',
                                                        'loyer' => 'Veuillez entrer un nombre entier positif pour votre loyer.',
                                                        'pretImmoRachete' => 'Veuillez entrer un nombre entier positif pour votre credits immobillier.',
                                                        'mensPretImmo' => 'Veuillez entrer un nombre entier positif pour votre  credits immobillier.',
                                                        'mensPretConso' => 'Veuillez entrer un nombre entier positif pour votre credits consomation',
                                                        'investissement' => 'Veuillez entrer un nombre entier positif pour votre tresorerie.',
                                                      );
                                                      foreach ($nonObligatoire as $cle => $valeur) { //Parcourir tous les champs voulus.
                                                        if (!empty($_POST[$cle]) && $resultatnonObligatoire[$cle] === false) { //Si le champ est vide.
                                                          ${'m' . $cle} = $messageErreur[$cle] . '<br/>';
                                                          $nbrErreurs++;
                                                        }
                                                      }

                                                      if ($nbrErreurs == 0) {

                                                        if (empty($_POST['dobco'])) {
                                                          $dobco = "";
                                                        } else {
                                                          $dobco = $_POST['dobco'] . '-01-01';
                                                        }
                                                        /*  debeug
                                                        var_dump( $_POST['ident']); echo '<br>';
                                                        var_dump( $_POST['nom']); echo '<br>';
                                                        var_dump( $_POST['prenom']); echo '<br>';
                                                        var_dump( $_POST['dob']. '-01-01'); echo '<br>';
                                                        var_dump( $_POST['profession']); echo '<br>';
                                                        var_dump( $_POST['anciennete']); echo '<br>';
                                                        var_dump( $_POST['nomco']); echo '<br>';
                                                        var_dump( $_POST['prenomco']); echo '<br>';
                                                        var_dump( $dobco); echo '<br>';
                                                        var_dump( $_POST['professionco']); echo '<br>';
                                                        var_dump( $_POST['ancienneteco']); echo '<br>';
                                                        var_dump( $_POST['adresse']); echo '<br>';
                                                        var_dump( $_POST['cp']); echo '<br>';
                                                        var_dump( $_POST['ville']); echo '<br>';
                                                        var_dump( $_POST['telephone']); echo '<br>';
                                                        var_dump( $_POST['email']); echo '<br>';
                                                        var_dump( $_POST['sitfamiliale']); echo '<br>';
                                                        var_dump( $_POST['nbrEnfant']); echo '<br>';
                                                        var_dump( $_POST['revenus']); echo '<br>';
                                                        var_dump( $_POST['revenusco']); echo '<br>';
                                                        var_dump( $_POST['autreRevenus']); echo '<br>';
                                                        var_dump( $_POST['logement']); echo '<br>';
                                                        var_dump( $_POST['loyer']); echo '<br>';
                                                        var_dump( $_POST['pensionAlim']); echo '<br>'; //nbr de credits
                                                        var_dump( $_POST['pretImmoRachete']); echo '<br>';
                                                        var_dump( $_POST['mensPretImmo']); echo '<br>';
                                                        var_dump( $_POST['pretConsoRachete']); echo '<br>';
                                                        var_dump( $_POST['mensPretConso']); echo '<br>';
                                                        var_dump( $_POST['bienImmo']); echo '<br>';
                                                        var_dump( $_POST['investissement']); echo '<br>';
                                                        var_dump( $_POST['moyenConnu']); echo '<br>';
                                                        var_dump( $_POST['autres']); echo '<br>';
                                                        var_dump( $_POST['commentaire']); echo '<br>';

                                                        */
                                                        $req = $bdd_rachatde->prepare('INSERT INTO dossier (nom_emprunteur, prenom_emprunteur, date_naissance_emprunteur, profession_emprunteur, anciennete_emprunteur, nom_coemprunteur, prenom_coemprunteur, date_naissance_coemprunteur, profession_coemprunteur, anciennete_coemprunteur,adresse, code_postal, ville, telephone, email, situation_famille, nombre_enfants, Revenus_nets_imposables, Revenus_nets_imposables2, autres_revenus, Logement, loyer, pension_alimentaire_versee, total_solde_pret_immo_rachete,  montant_mensualite_pret_immo, total_solde_pret_conso_racheter, total_mensuel_pret, bien_immo, montant_investissement, moyen_connu, autres, commentaire) VALUES(:nom, :prenom, :dob, :profession, :anciennete, :nomco, :prenomco, :dobco, :professionco, :ancienneteco, :adresse, :cp, :ville, :telephone, :email, :sitfamiliale, :nbrEnfant, :revenus,  :revenusco, :autreRevenus, :logement, :loyer, :pensionAlim, :pretImmoRachete, :mensPretImmo, :pretConsoRachete, :mensPretConso, :bienImmo, :investissement, :moyenConnu, :autres, :commentaire )');
                                                        $req->execute(array(
                                                          'nom' => $_POST['nom'],
                                                          'prenom' => $_POST['prenom'],
                                                          'dob' => $_POST['dob'] . '-01-01',
                                                          'profession' => $_POST['profession'],
                                                          'anciennete' => $_POST['anciennete'],
                                                          'nomco' => $_POST['nomco'],
                                                          'prenomco' => $_POST['prenomco'],
                                                          'dobco' => $dobco,
                                                          'professionco' => $_POST['professionco'],
                                                          'ancienneteco' => $_POST['ancienneteco'],
                                                          'adresse' => $_POST['adresse'],
                                                          'cp' => $_POST['cp'],
                                                          'ville' => $_POST['ville'],
                                                          'telephone' => $_POST['telephone'],
                                                          'email' => $_POST['email'],
                                                          'sitfamiliale' => $_POST['sitfamiliale'],
                                                          'nbrEnfant' => $_POST['nbrEnfant'],
                                                          'revenus' => $_POST['revenus'],
                                                          'revenusco' => $_POST['revenusco'],
                                                          'autreRevenus' => $_POST['autreRevenus'],
                                                          'logement' => $_POST['logement'],
                                                          'loyer' => $_POST['loyer'],
                                                          'pensionAlim' => $_POST['pensionAlim'], //nbr de credits
                                                          'pretImmoRachete' => $_POST['pretImmoRachete'],
                                                          'mensPretImmo' => $_POST['mensPretImmo'],
                                                          'pretConsoRachete' => $_POST['pretConsoRachete'],
                                                          'mensPretConso' => $_POST['mensPretConso'],
                                                          'bienImmo' => $_POST['bienImmo'],
                                                          'investissement' => $_POST['investissement'],
                                                          'moyenConnu' => $_POST['moyenConnu'],
                                                          'autres' => $_POST['autres'],
                                                          'commentaire' => $_POST['commentaire']
                                                        ));

                                                        $count_req = $req->rowCount();

                                                        if ($count_req != 0) {
                                                          $message = "Relance effectuée";
                                                          $req_del_leads = $bdd_rachatde->prepare('DELETE FROM dossier WHERE ident = :ident ');
                                                          $req_del_leads->execute(array('ident' => $_POST['ident']));
                                                          $req_del_leads->closeCursor(); // Termine le traitement de la requÃªte
                                                        } else {
                                                          $message = "Aucun Relance effectuée";
                                                        }
                                                        $req->closeCursor(); // Termine le traitement de la requÃªte
                                                        //supprime la lignes de sc_leads_processed
                                                        $req_del_proc = $bdd_geditech->prepare('DELETE FROM sc_leads_processed WHERE ident = :ident ');
                                                        $req_del_proc->execute(array('ident' => $_POST['ident']));
                                                        $req_del_proc->closeCursor(); // Termine le traitement de la requÃªte
                                                        //
                                                        //supprime les lignes de sc_leads_courtiers
                                                        $req_del_lc = $bdd_rachatde->prepare('DELETE FROM leads_courtiers WHERE id_devis = :ident ');
                                                        $req_del_lc->execute(array('ident' => $_POST['ident']));
                                                        $req_del_lc->closeCursor(); // Termine le traitement de la requÃªte
                                                      }
                                                    }



                                                    
