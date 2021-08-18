<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// cmd
switch ($_route['cmd']):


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

            # prepare query string
            $q = 'UPDATE `sc_courtiers` SET';
            foreach ($t as $a => $b) {
                $q .= sprintf(" `%s` = '%s',", $a, helper_mysql_real_escape_string($b, $db));
            }
            unset($a, $b);
            # fix - NULL and trim
            $q = str_replace(" = '',", " = NULL,", $q);
            $q = trim($q, ',');
            # end query string
            $q .= sprintf(" WHERE `id` = '%d' LIMIT 1;", $_SESSION['courtier']['id']);
            #debug($q, true);
            # run query
            mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);
            unset($q);
        }
        unset($t);
        header('Location:Moncompte');
        break;


        // default
    default:
        # query string
        $q = sprintf("SELECT * FROM `sc_courtiers` WHERE `id` = '%d' LIMIT 1", $_SESSION['courtier']['id']);
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        if ((bool)mysql_num_rows($q)) {
            # fetch
            $q = mysql_fetch_assoc($q);

            // fix
            is_null($q['logged_on']) and $q['logged_on'] = t('text.never');
            is_null($q['last_export']) and $q['last_export'] = t('text.never');


            // reset tpl
            $t = array();
            $t['caption'] = "mon compte";

            if (isset($_SESSION['admin']) and 'switch' == $_SESSION['admin']) {
                $t['tbody'][] = array( //
                    'label' => 'Votre nom ou raison sociale', //
                    'field' => $forms->text('fullname', $q['fullname'], true, null, null, 90), //
                    'aide' => '', //
                    );
            }
            else {
                $t['tbody'][] = array( //
                    'label' => 'Votre nom ou raison sociale', //
                    'field' => $q['fullname'], //
                    'aide' => '', //
                    );
            }

            $t['tbody'][] = array( //
                'label' => 'Adresse mail', //
                'field' => $forms->text('email', $q['email'], true, null, null, 120), //
                'aide' => '', //
                );

            if (isset($_SESSION['admin']) and 'switch' == $_SESSION['admin']) {
                $t['tbody'][] = array( //
                    'label' => 'Identifiant connexion', //
                    'field' => $forms->text('username', $q['username'], true, null, null, 20), //
                    'aide' => '', //
                    );
            }
            else {
                $t['tbody'][] = array( //
                    'label' => 'Identifiant connexion', //
                    'field' => $q['username'], //
                    'aide' => '', //
                    );
            }

            $t['tbody'][] = array( //
                'label' => 'Mot de passe', //
                'field' => $forms->text('password', strrev($q['password']), true, false, null, 8), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Inscrit depuis le', //
                'field' => fix_strftime($q['created_on'], '%d %B %Y à', true), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Dernière connexion le', //
                'field' => fix_strftime($q['logged_on'], '%d %B %Y à', true), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Dernièr export', //
                'field' => fix_strftime($q['last_export'], '%d %B %Y à', true), //
                'aide' => '', //
                );


            $t['input_hidden'] = '';

            $_content .= $forms->openForm('MoncompteSave');
            $_content .= $parser->parse('./tpl/moncompte_edit.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);
        }
        unset($q);
endswitch;


// ~EOF~
