<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// cmd
switch ($_route['cmd']):

        // add
    case 'add':
        $t = array();
        $t['caption'] = "ajout d'une limite de nombre des ventes";

        $t['tbody'][] = array( //
            'label' => 'Nombre des points minimum', //
            'field' => $forms->text('points_min', false, true, null, null, 3), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Nombre des points maximum', //
            'field' => $forms->text('points_max', false, true, null, null, 3), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Limite des ventes', //
            'field' => $forms->text('limit_sales', false, true, null, null, 1), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Désactivé', //
            'field' => $forms->select('deactivated', array('yes', 'no'), 'no', 'yes'), //
            'aide' => '', //
            );

        $t['input_hidden'] = '';
        $t['input_hidden'] .= '';

        $_content .= $forms->openForm('LeadssaleslimitInsert');
        $_content .= $parser->parse('./tpl/leadssaleslimit_edit.tpl', $t);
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
            $t = queryInsertRow('sc_leads_sales_limit', $t);
            # run query
            mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        }
        unset($t);
        header('Location:Leadssaleslimit');
        break;


        // edit
    case 'edit':
        # query string
        $q = sprintf("SELECT * FROM `sc_leads_sales_limit` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        if ((bool)mysql_num_rows($q)) {
            # fetch
            $q = mysql_fetch_assoc($q);


            $t = array();
            $t['caption'] = "édition limite de ventes";

            $t['tbody'][] = array( //
                'label' => 'Nombre des points minimum', //
                'field' => $forms->text('points_min', $q['points_min'], true, null, null, 3), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Nombre des points maximum', //
                'field' => $forms->text('points_max', $q['points_max'], true, null, null, 3), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Limite des ventes', //
                'field' => $forms->text('limit_sales', $q['limit_sales'], true, null, null, 1), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Désactivé', //
                'field' => $forms->select('deactivated', array('yes', 'no'), $q['deactivated'], 'yes'), //
                'aide' => '', //
                );

            $t['input_hidden'] = '';
            $t['input_hidden'] .= $forms->hidden('id', $q['id'], false);

            $_content .= $forms->openForm('LeadssaleslimitSave');
            $_content .= $parser->parse('./tpl/leadssaleslimit_edit.tpl', $t);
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
            $q = 'UPDATE `sc_leads_sales_limit` SET';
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
        header('Location:Leadssaleslimit');
        break;


        // remove
    case 'remove':
        $t = sprintf("DELETE FROM `sc_leads_sales_limit` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        WGRSTUDIO and mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        unset($t);
        header('Location:Leadssaleslimit');
        break;


        // truncate
    case 'truncate':
        WGRSTUDIO and mysql_query("TRUNCATE `sc_leads_sales_limit`", $db) or debug('#'.__line__.' '.mysql_error($db), true);
        header('Location:Leadssaleslimit');
        break;


        // default
    default:
        # query string
        $q = "SELECT * FROM `sc_leads_sales_limit` ORDER BY `points_min`, `points_max`, `limit_sales`, `deactivated` DESC";

        # run sql
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # if results
        if ((bool)mysql_num_rows($q)) {

            # tpl reset
            $t = array();
            $t['caption'] = "les limites de nombre des ventes des leads";
            $t['total_rows'] = mysql_num_rows($q);
            $t['href_add'] = '<a href="LeadssaleslimitAdd">ajouter</a>';
            WGRSTUDIO and $t['href_truncate'] = '<a href="LeadssaleslimitTruncate" onclick="javascript:return confirm(\'Cette action efface de façon permanente le contenu de la table sql.\');">truncate</a>';

            # process
            while ($r = mysql_fetch_assoc($q)) {

                $t_ = array();

                $t_['id'] = $r['id'];
                $t_['points_min'] = $r['points_min'];
                $t_['points_max'] = $r['points_max'];
                $t_['limit_sales'] = $r['limit_sales'];
                $t_['deactivated'] = t('_option.'.$r['deactivated']);

                $t_['actions'] = '';
                $t_['actions'] .= sprintf('<a href="LeadssaleslimitEditid-%d">modifier</a>', $r['id']);
                $t_['actions'] .= sprintf('<a href="LeadssaleslimitRemoveid-%d" onclick="javascript:return confirm(\'Cette action efface de façon permanente l`élément séléctionné.\');">effacer</a>', $r['id']);

                $t['tbody'][] = $t_;
                unset($t_);
            }
            unset($r);

            # tpl parse
            $_content .= $forms->openForm('LeadssaleslimitMass');
            $_content .= $parser->parse('./tpl/leadssaleslimit.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);
        }
        # else
        else {
            $_content .= '<p class="info">Pas de résultats</p>';
            $_content .= '<br />';
            $_content .= '<a href="LeadssaleslimitAdd">ajouter</a>';
        }

        # optimize
        isset($q) and is_resource($q) and mysql_free_result($q);
        unset($q);
endswitch;


// ~EOF~
