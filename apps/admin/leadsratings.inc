<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// cmd
switch ($_route['cmd']):

        // add
    case 'add':
        $t = array();
        $t['caption'] = "ajout une nouvelle notation";

        $t['tbody'][] = array( //
            'label' => 'Intitulé notation', //
            'field' => $forms->text('label', false, true, null, null, 50), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Code critére', //
            'field' => $forms->text('critere', false, true, null, null, 70), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Opérator', //
            'field' => $forms->select('operator', explode('|', '=|<>|REGEXP|NOT REGEXP|LIKE|NOT LIKE'), '='), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Valeurs', //
            'field' => $forms->textarea('valeurs', null, true, null, null, array('rows' => '3')), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Commentaires', //
            'field' => $forms->textarea('comments', null, true, null, null, array('rows' => '2')), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Valeur en points (+/-)', //
            'field' => $forms->text('points', false, true, null, null, 4), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Désactivé', //
            'field' => $forms->select('deactivated', array('yes', 'no'), 'no', 'yes'), //
            'aide' => '', //
            );

        $t['input_hidden'] = '';
        $t['input_hidden'] .= '';

        $_content .= $forms->openForm('LeadsratingsInsert');
        $_content .= $parser->parse('./tpl/leadsratings_edit.tpl', $t);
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
            # prepare query string
            $t = queryInsertRow('sc_leads_ratings', $t);
            # run query
            mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        }
        unset($t);
        header('Location:Leadsratings');
        break;


        // edit
    case 'edit':
        # query string
        $q = sprintf("SELECT * FROM `sc_leads_ratings` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        if ((bool)mysql_num_rows($q)) {
            # fetch
            $q = mysql_fetch_assoc($q);


            $t = array();
            $t['caption'] = "édition notation";

            $t['tbody'][] = array( //
                'label' => 'Intitulé notation', //
                'field' => $forms->text('label', $q['label'], true, null, null, 50), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Code critére', //
                'field' => $forms->text('critere', $q['critere'], true, null, null, 70), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Opérator', //
                'field' => $forms->select('operator', explode('|', '=|<>|REGEXP|NOT REGEXP|LIKE|NOT LIKE'), $q['operator']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Valeurs', //
                'field' => $forms->textarea('valeurs', $q['valeurs'], true, null, null, array('rows' => '3')), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Commentaires', //
                'field' => $forms->textarea('comments', $q['comments'], true, null, null, array('rows' => '2')), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Valeur en points (+/-)', //
                'field' => $forms->text('points', $q['points'], true, null, null, 4), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Désactivé', //
                'field' => $forms->select('deactivated', array('yes', 'no'), $q['deactivated'], 'yes'), //
                'aide' => '', //
                );

            $t['input_hidden'] = '';
            $t['input_hidden'] .= $forms->hidden('id', $q['id'], false);

            $_content .= $forms->openForm('LeadsratingsSave');
            $_content .= $parser->parse('./tpl/affilies_edit.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);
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
            # prepare query string
            $q = 'UPDATE `sc_leads_ratings` SET';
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
        header('Location:Leadsratings');
        break;


        // remove
    case 'remove':
        $t = sprintf("DELETE FROM `sc_leads_ratings` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        WGRSTUDIO and mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        unset($t);
        header('Location:Leadsratings');
        break;


        // truncate
    case 'truncate':
        WGRSTUDIO and mysql_query("TRUNCATE `sc_leads_ratings`", $db) or debug('#'.__line__.' '.mysql_error($db), true);
        header('Location:Leadsratings');
        break;


        // default
    default:
        # query string
        $q = "SELECT * FROM `sc_leads_ratings` ORDER BY `id` DESC";

        # run sql
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # if results
        if ((bool)mysql_num_rows($q)) {

            # tpl reset
            $t = array();
            $t['caption'] = "les notations des leads";
            $t['total_rows'] = mysql_num_rows($q);
            $t['href_add'] = '<a href="LeadsratingsAdd">ajouter</a>';
            WGRSTUDIO and $t['href_truncate'] = '<a href="LeadsratingsTruncate" onclick="javascript:return confirm(\'Cette action efface de façon permanente le contenu de la table sql.\');">truncate</a>';

            # process
            while ($r = mysql_fetch_assoc($q)) {

                $t_ = array();
                $t_['id'] = $r['id'];
                $t_['label'] = $r['label'];
                $t_['critere'] = $r['critere'];
                $t_['operator'] = $r['operator'];
                $t_['valeurs'] = $r['valeurs'];
                $t_['comments'] = $r['comments'];
                $t_['points'] = $r['points'];
                $t_['deactivated'] = t('_option.'.$r['deactivated']);

                $t_['actions'] = '';
                $t_['actions'] .= sprintf('<a href="LeadsratingsEditid-%d">modifier</a>', $r['id']);
                $t_['actions'] .= sprintf('<a href="LeadsratingsRemoveid-%d" onclick="javascript:return confirm(\'Cette action efface de façon permanente l`élément séléctionné.\');">effacer</a>', $r['id']);

                $t['tbody'][] = $t_;
                unset($t_);
            }
            unset($r);

            # tpl parse
            $_content .= $forms->openForm('LeadsratingsMass');
            $_content .= $parser->parse('./tpl/leadsratings.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);
        }
        # else
        else {
            $_content .= '<p class="info">Pas de résultats</p>';
            $_content .= '<br />';
            $_content .= '<a href="LeadsratingsAdd">ajouter</a>';
        }

        # optimize
        isset($q) and is_resource($q) and mysql_free_result($q);
        unset($q);
endswitch;


// ~EOF~
