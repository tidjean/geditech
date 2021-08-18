<?php
echo "tesazeeeeeeeeeeeeeeeeeeeeeeeeeeeeet";
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

// cmd
switch ($_route['cmd']):

        // add
    case 'add':

        // get other courtiers
        $_dropdown['limit_reached_courtier'] = array();
        #$_dropdown['limit_reached_courtier'][] = ';'.t('_option.no');
        # query string
        $qc = "SELECT `id`, `fullname`, `order` FROM `sc_courtiers` WHERE `deleted` != 'yes' ORDER BY `order`, `fullname`";
        #debug($qc, true);
        # run
        $qc = mysql_query($qc, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($qc)) {
            # fetch
            while ($c = mysql_fetch_assoc($qc)) {
                $_dropdown['limit_reached_courtier'][] = $c['id'].';<!--#'.$c['order'].' - -->'.$c['fullname'];
            }
            unset($c);
        }
        # optimize
        is_resource($qc) and mysql_free_result($qc);
        unset($qc);


        $t = array();
        $t['caption'] = "ajout d'un nouveau courtier";

        $t['tbody'][] = array( //
            'label' => 'Ancien code courtier (v1)', //
            'field' => $forms->text('code_courtier', false, true, null, null, 20), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Type', //
            'field' => $forms->select('type', explode('|', '1-courtier|2-centrale|3-demo'), '1-courtier', 'yes'), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Nom du courtier', //
            'field' => $forms->text('fullname', false, true, null, null, 90), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Adresse mail', //
            'field' => $forms->text('email', false, true, null, null, 120), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Identifiant/username', //
            'field' => $forms->text('username', false, true, null, null, 20), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Mot de passe', //
            'field' => $forms->text('password', uniqueID(null, 8), true, false, null, 8), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Ordre de passage', //
            'field' => $forms->select('order', range(1, 99)), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Attendre la limite d`un autre courtier', //
            'field' => $forms->select('limit_reached_courtier', $_dropdown['limit_reached_courtier'], false, 'no-special', null, t('_option.no')), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Lead doublon pendant (mois)', //
            'field' => $forms->select('interval_doubloons', range(1, 12), 12), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Vends les leads depuis hier après (heure)', //
            'field' => $forms->select('sale_leads_yesterday', explode('|', '00|23|22|21|20|19|18|17|16|15|14|13|12|11|10|09|08|07|06|05|04|03|02|01'), '00'), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Exportation des leads', //
            'field' => $forms->select('export_method', explode('|', 'deactivated|url|webservice'), 'deactivated', 'yes'), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Champs à exporter (via URL)', //
            'field' => $forms->select('export_fields', explode('|', '*|e_nom|e_prenom|e_dob|e_profession|e_anciennete|e_contrat|e_revenus|c_nom|c_prenom|c_dob|c_profession|c_anciennete|c_contrat|c_revenus|adresse|cp|ville|tel_gsm|tel_fix|email|etat_civil|nb_enf|age_enf|rev_fonciers|rev_caf|rev_apl|rev_pens_alim|rev_autre|rev_autre_nature|logement|valeur_immo|loyer|dep_pens_alim|immo_crd|immo_mens|conso_crd|conso_mens|dettes_banque|dettes_autres|dettes_nature|tresorerie|rac_effectue|ficp|ib|commentaires|ip|site_provenance|date|created_on'), '*', null, null, null, 10), //
            'aide' => '', //
            );


        $t['input_hidden'] = '';
        $t['input_hidden'] .= '';

        $_content .= $forms->openForm('CourtiersInsert');
        $_content .= $parser->parse('./tpl/courtiers_edit.tpl', $t);
        $_content .= $forms->closeForm();
        unset($t);

        break;


        // insert
    case 'insert':
        // initialize $t array
        $t = array();
        // process ONLY keys with formprefix
        $results = $request->postsprefix();
        foreach ($results as $a => $b) {
            // if $b is array implode |
            if (is_array($b)) {
                $b = implode('|', preg_split('~\|~', implode('|', array_map('trim', $b)), -1, PREG_SPLIT_NO_EMPTY));
            }
            // trim spaces
            $b = trim($b);
            // define $t array
            $t[$a] = $b;
        }
        unset($a, $b, $results);
        // if fields
        if ((bool)count($t)) {
            # uuid
            $t['uuid'] = uniqueID(null, 8);
            # password
            (!isset($t['password']) or empty($t['password'])) and $t['password'] = uniqueID(null, 8);
            $t['password'] = strrev($t['password']);
            # deactivated
            $t['deactivated'] = 'no';
            # export_fields
            strpos($t['export_fields'], '*') !== false or !isset($t['export_fields']) or empty($t['export_fields']) and $t['export_fields'] = '*';
            # if webservice
            $t['export_method'] == 'webservice' and $t['export_fields'] = '*';


            if ($t['limit_reached_courtier'] != 'no') {
                # query string
                $qc = sprintf("SELECT `order` FROM `sc_courtiers` WHERE `id` = '%d' LIMIT 1", $t['limit_reached_courtier']);
                #debug($qc, true);
                # run
                $qc = mysql_query($qc, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                # if results
                if ((bool)mysql_num_rows($qc)) {
                    # fetch
                    $c = mysql_fetch_assoc($qc);
                    $c['order'] >= $t['order'] and $t['order'] = $c['order'] + 1;
                    unset($c);
                }
                # optimize
                is_resource($qc) and mysql_free_result($qc);
                unset($qc);
            }


            # prepare query string
            $t = queryInsertRow('sc_courtiers', $t);
            # run query
            mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        }
        unset($t);
        header('Location:Courtiers');
        break;


        // edit
    case 'edit':
        # query string
        $q = sprintf("SELECT * FROM `sc_courtiers` WHERE `id` = '%d' AND `deleted` != 'yes' LIMIT 1", $_route['id']);
        WGRSTUDIO and $q = sprintf("SELECT * FROM `sc_courtiers` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        #debug($q);
        # run query
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        // if results
        if ((bool)mysql_num_rows($q)) {
            # fetch
            $q = mysql_fetch_assoc($q);


            // get other courtiers
            $_dropdown['limit_reached_courtier'] = array();
            #$_dropdown['limit_reached_courtier'][] = ';'.t('_option.no');
            # query string
            $qc = sprintf("SELECT `id`, `fullname`, `order` FROM `sc_courtiers` WHERE `id` != '%d' AND `deleted` != 'yes' ORDER BY `order`, `fullname`", $q['id']);
            #debug($qc, true);
            # run
            $qc = mysql_query($qc, $db) or debug('#'.__line__.' '.mysql_error($db), true);
            # if results
            if ((bool)mysql_num_rows($qc)) {
                # fetch
                while ($c = mysql_fetch_assoc($qc)) {
                    $_dropdown['limit_reached_courtier'][] = $c['id'].';<!--#'.$c['order'].' - -->'.$c['fullname'];
                }
                unset($c);
            }
            # optimize
            is_resource($qc) and mysql_free_result($qc);
            unset($qc);


            // reset tpl
            $t = array();

            $t['caption'] = "édition courtier";

            $t['tbody'][] = array( //
                'label' => 'Ancien code courtier (v1)', //
                'field' => $forms->text('code_courtier', $q['code_courtier'], true, null, null, 20), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Type', //
                'field' => $forms->select('type', explode('|', '1-courtier|2-centrale|3-demo'), $q['type'], 'yes'), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Nom du courtier', //
                'field' => $forms->text('fullname', $q['fullname'], true, null, null, 90), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Adresse mail', //
                'field' => $forms->text('email', $q['email'], true, null, null, 120), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Identifiant/username', //
                'field' => $forms->text('username', $q['username'], true, null, true, 20), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Mot de passe', //
                'field' => $forms->text('password', strrev($q['password']), true, false, null, 8), //
                'aide' => '', //
                );


            $t['tbody'][] = array( //
                'label' => 'Ordre de passage', //
                'field' => $forms->select('order', range(1, 99), $q['order']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Attendre la limite (journaliere) d`un autre courtier', //
                'field' => $forms->select('limit_reached_courtier', $_dropdown['limit_reached_courtier'], $q['limit_reached_courtier'], 'no-special', null, t('_option.no')), //
                'aide' => 'Quand le courtier a reçut le quota journalié alors il envois a l autre', //
                );

            $t['tbody'][] = array( //
                'label' => 'Lead doublon pendant (mois)', //
                'field' => $forms->select('interval_doubloons', range(1, 12), $q['interval_doubloons']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Vends les leads depuis hier après (heure)', //
                'field' => $forms->select('sale_leads_yesterday', explode('|', '00|23|22|21|20|19|18|17|16|15|14|13|12|11|10|09|08|07|06|05|04|03|02|01'), $q['sale_leads_yesterday']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Exportation des leads', //
                'field' => $forms->select('export_method', explode('|', 'deactivated|url|webservice'), $q['export_method'], 'yes'), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Champs à exporter (via URL)', //
                'field' => $forms->select('export_fields', explode('|', '*|e_nom|e_prenom|e_dob|e_profession|e_anciennete|e_contrat|e_revenus|c_nom|c_prenom|c_dob|c_profession|c_anciennete|c_contrat|c_revenus|adresse|cp|ville|tel_gsm|tel_fix|email|etat_civil|nb_enf|age_enf|rev_fonciers|rev_caf|rev_apl|rev_pens_alim|rev_autre|rev_autre_nature|logement|valeur_immo|loyer|dep_pens_alim|immo_crd|immo_mens|conso_crd|conso_mens|dettes_banque|dettes_autres|dettes_nature|tresorerie|rac_effectue|ficp|ib|commentaires|ip|site_provenance|date|created_on'), $q['export_fields'], null, null, null, 10), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Désactivé', //
                'field' => $forms->select('deactivated', array('yes', 'no'), $q['deactivated'], 'yes'), //
                'aide' => '', //
                );

            if (WGRSTUDIO) {
                $t['tbody'][] = array( //
                    'label' => 'Supprimé', //
                    'field' => $forms->select('deleted', array('yes', 'no'), $q['deleted'], 'yes'), //
                    'aide' => '', //
                    );
            }

            $t['input_hidden'] = '';
            $t['input_hidden'] .= $forms->hidden('id', $q['id'], false);

            $_content .= $forms->openForm('CourtiersSave');
            $_content .= $parser->parse('./tpl/courtiers_edit.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);

            // clean up
            unset($_dropdown);

        }
        unset($q);
        break;


        // save
    case 'save':

        // initialize $t array
        $t = array();
        // process ONLY keys with formprefix
        $results = $request->postsprefix();
        foreach ($results as $a => $b) {
            // if $b is array implode |
            if (is_array($b)) {
                $b = implode('|', preg_split('~\|~', implode('|', array_map('trim', $b)), -1, PREG_SPLIT_NO_EMPTY));
            }
            // trim spaces
            $b = trim($b);
            // define $t array
            $t[$a] = $b;
        }
        unset($a, $b, $results);


        if (count($t)) {
            # fix $t
            if (isset($t['password'])) {
                if (empty($t['password'])) {
                    unset($t['password']);
                }
                else {
                    strlen($t['password']) != 8 and $t['password'] = uniqueID(null, 8);
                    $t['password'] = strrev($t['password']);
                }
            }
            # export_fields
            (strpos($t['export_fields'], '*') !== false or !isset($t['export_fields']) or empty($t['export_fields'])) and $t['export_fields'] = '*';
            # if webservice
            $t['export_method'] == 'webservice' and $t['export_fields'] = '*';


            if ($t['limit_reached_courtier'] != 'no') {
                # query string
                $qc = sprintf("SELECT `order` FROM `sc_courtiers` WHERE `id` = '%d' LIMIT 1", $t['limit_reached_courtier']);
                #debug($qc, true);
                # run
                $qc = mysql_query($qc, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                # if results
                if ((bool)mysql_num_rows($qc)) {
                    # fetch
                    $c = mysql_fetch_assoc($qc);
                    $c['order'] >= $t['order'] and $t['order'] = $c['order'] + 1;
                    unset($c);
                }
                # optimize
                is_resource($qc) and mysql_free_result($qc);
                unset($qc);
            }
            #debug($t, true);

            # prepare query string
            $q = 'UPDATE `sc_courtiers` SET';
            foreach ($t as $a => $b) {
                !in_array($a, array('id', 'uuid')) and $q .= sprintf(" `%s` = '%s',", $a, helper_mysql_real_escape_string($b, $db));
            }
            unset($a, $b);
            # fix - NULL and trim
            $q = str_replace(" = '',", " = NULL,", $q);
            $q = trim($q, ',');
            # end query string
            $q .= sprintf(" WHERE `id` = '%d' LIMIT 1;", $request->post('id'));
            #debug($q, true);
            # run query
            mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);
            unset($q);
        }
        unset($t);
        header('Location:Courtiers');
        break;


        // delete
    case 'delete':
        $t = sprintf("UPDATE `sc_courtiers` SET `deleted` = 'yes' WHERE `id` = '%d' LIMIT 1", $_route['id']);
        mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        unset($t);
        header('Location:Courtiers');
        break;


        // remove
    case 'remove':
        $t = sprintf("DELETE FROM `sc_courtiers` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        WGRSTUDIO and mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        unset($t);
        header('Location:Courtiers');
        break;


        // truncate
    case 'truncate':
        WGRSTUDIO and mysql_query("TRUNCATE `sc_courtiers`", $db) or debug('#'.__line__.' '.mysql_error($db), true);
        header('Location:Courtiers');
        break;


        // login
    case 'login':
        # query
        $q = mysql_query(sprintf("SELECT * FROM `sc_courtiers` WHERE `id` = '%d' AND `deleted` = 'no' LIMIT 1;", $_route['id']), $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($q)) {
            // set session
            $_SESSION['courtier'] = mysql_fetch_assoc($q);
            $_SESSION['admin'] = 'switch';
        }
        # optimize
        isset($q) and is_resource($q) and mysql_free_result($q);
        unset($q);
        # redirection
        header('Location:'.HTTP_AUTOFULL);
        break;


        // sendpassword
    case 'sendpassword':

        # query string
        $q = sprintf("SELECT `type`, `username`, `password`, `fullname`, `email` FROM `sc_courtiers` WHERE `id` = '%s' AND `deactivated` = 'no' AND `deleted` = 'no' LIMIT 1;", $_route['id']);
        #debug($q, true);

        # run sql
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # if results
        if ((bool)mysql_num_rows($q)) {
            # fetch
            $q = mysql_fetch_assoc($q);
            # humanize value
            $q['password'] = strrev($q['password']);

            $_mail_body = "Bonjour !\n\nUn nouveau compte &laquo; {{type}} &raquo; à été crée :\n identifiant : {{username}} \n mot de passe: {{password}}\nPour accéder a ce compte veuillez vous rendre à cette adresse : {{http_autofull}}\n\nCordialement\n\nP.S. : Veuillez ne pas répondre à cet email car les messages reçus à cette adresse ne sont pas lus.";
            $_mail_body = str_replace('{{username}}', $q['username'], $_mail_body);
            $_mail_body = str_replace('{{password}}', $q['password'], $_mail_body);
            $_mail_body = str_replace('{{type}}', t('text.'.$q['type']), $_mail_body);
            $_mail_body = str_replace('{{http_autofull}}', HTTP_AUTOFULL, $_mail_body);
            $_mail_body = nl2br($_mail_body);

            $mail_p = new Mailer();
            $mail_p->IsHTML(true);
            $mail_p->SetFrom($t_i['mail_account'], $t_i['fullname_account']); // sender
            $mail_p->AddTo($q['email'], $q['fullname']); // recipient
            WGRSTUDIO and $mail_p->AddBCC(WGR_MAIL); // developer
            $mail_p->setSubject('Identifiants de connexion'); // subject
            $mail_p->MsgHTML($_mail_body); // body content
            if ($mail_p->Send()) {
                $_content .= '<p class="info">Email envoyé avec succès !</p>';
            }
            else {
                $_content .= '<p class="info">#'.__line__.' Email non envoyé !</p>';
            }
            unset($mail_p);

            unset($_mail_body);
        }
        # else
        else {
            $_content .= '<p class="info">Aucun compte correspondant aux données saisies !</p>';
        }
        # optimize
        isset($q) and is_resource($q) and mysql_free_result($q);
        unset($q);
        # redirect
        header('Refresh:3;url=Courtiers');
        break;


    case 'saveorder':
        # process
        $t_neworder = preg_split('~\|~', $request->post('new_order', false), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($t_neworder as $a => $b) {
            ++$a;
            #debug(sprintf("\nUPDATE `sc_courtiers` SET `order` = '%d' WHERE `id` = '%d' LIMIT 1", ($a * 2), $b));
            mysql_query(sprintf("UPDATE `sc_courtiers` SET `order` = '%d' WHERE `id` = '%d' LIMIT 1", ($a * 2), $b), $db) or debug('#'.__line__.' '.mysql_error($db), true);
        }
        unset($t_neworder, $a, $b);
        exit(0);
        break;


        // default
    default:
        # query string
        $q = "SELECT * FROM `sc_courtiers` WHERE `deleted` != 'yes' ORDER BY `order`, `type`, `fullname`";
        WGRSTUDIO and $q = "SELECT * FROM `sc_courtiers` ORDER BY `order`, `type`, `fullname`";

        # run sql
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        
        # if results
        if ((bool)mysql_num_rows($q)) {

            # tpl reset
            $t = array();
            $t['caption'] = "les courtiers";
            $t['total_rows'] = mysql_num_rows($q);
            $t['href_add'] = '<a href="CourtiersAdd">ajouter</a>';
            $t['href_saveorder'] = 'CourtiersSaveorder';
            WGRSTUDIO and $t['href_truncate'] = '<a href="CourtiersTruncate" onclick="javascript:return confirm(\'Cette action efface de façon permanente le contenu de la table sql.\');">truncate</a>';

            # process
            while ($r = mysql_fetch_assoc($q)) {

                # fix - respect order
                $r['deactivated'] != 'yes' and is_null($r['logged_on']) and $r['logged_on'] = sprintf('<a href="CourtiersSendpasswordid-%d" onclick="javascript:return confirm(\'Vous êtes sur le point d`envoyer un mail. Continuer ?\');">envoye mot de passe</a>', $r['id']);
                is_null($r['logged_on']) and $r['logged_on'] = t('text.not_yet');
                $r['title_created_on'] = sprintf(' title="compte crée le %s"', fix_strftime($r['created_on'], '%d %B %Y à', true));
                is_null($r['last_export']) and $r['last_export'] = t('text.never');

                # reset tpl row
                $t_ = array();

                $t_['id'] = $r['id'];
                $t_['uuid'] = $r['uuid'];
                $t_['type'] = t('text.'.$r['type']);
                $t_['fullname'] = $r['fullname'];
                $t_['email'] = $r['email'];
                $t_['username'] = $r['username'];
                $t_['password'] = $r['password'];
                $t_['logged_on'] = $r['logged_on'];
                $t_['title_created_on'] = $r['title_created_on'];
                $t_['last_export'] = $r['last_export'];
                $t_['lostpass_on'] = $r['lostpass_on'];
                $t_['deactivated'] = t('_option.'.$r['deactivated']);
                $t_['deleted'] = t('_option.'.$r['deleted']);

                $t_['actions'] = '';
                $r['deleted'] != 'yes' and $t_['actions'] .= sprintf('<a href="CourtiersLoginid-%d">login</a>', $r['id']);
                $t_['actions'] .= sprintf('<a href="CourtiersEditid-%d">modifier</a>', $r['id']);
                $r['deleted'] != 'yes' and $t_['actions'] .= sprintf('<a href="CourtiersDeleteid-%d" onclick="javascript:return confirm(\'Cette action supprime l`élément séléctionné.\');">supprimer</a>', $r['id']);
                WGRSTUDIO and $r['deleted'] == 'yes' and $t_['actions'] .= sprintf('<a href="CourtiersRemoveid-%d" onclick="javascript:return confirm(\'Cette action efface de façon permanente l`élément séléctionné.\');">effacer</a>', $r['id']);

                # append
                $t['tbody'][] = $t_;
                unset($t_);
            }
            unset($r);


            # tpl parse
            $_content .= $forms->openForm('CourtiersMass');
            $_content .= $parser->parse('./tpl/courtiers.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);
        }
        # else
        else {
            $_content .= '<p class="info">Pas de résultats</p>';
            $_content .= '<br />';
            $_content .= '<a href="CourtiersAdd">ajouter</a>';
        }

        # optimize
        is_resource($q) and mysql_free_result($q);
        unset($q);
endswitch;


// ~EOF~
