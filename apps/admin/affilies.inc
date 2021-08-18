<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// cmd
switch ($_route['cmd']):

        // add
    case 'add':
        $t = array();
        $t['caption'] = "ajout d'un nouveau affilié";

        $t['tbody'][] = array( //
            'label' => 'Nom affiliation', //
            'field' => $forms->text('name', false, true, null, null, 50), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'URL (sans "www.")', //
            'field' => $forms->text('hostname', false, true, null, null, 70), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Type', //
            'field' => $forms->select('type', explode('|', 'adwords|mailing|affilie|courtier|geditech'), 'affilie', 'yes'), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Référence', //
            'field' => $forms->text('reference', false, true, null, null, 10), //
            'aide' => '', //
            );

        $t['tbody'][] = array( //
            'label' => 'Ancien ID', //
            'field' => $forms->text('old_id', false, true, null, null, 8), //
            'aide' => '', //
            );

        $t['input_hidden'] = '';
        $t['input_hidden'] .= '';

        $_content .= $forms->openForm('AffiliesInsert');
        $_content .= $parser->parse('./tpl/affilies_edit.tpl', $t);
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
            $t = queryInsertRow('sc_affilies', $t);
            # run query
            mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        }
        unset($t);
        header('Location:Affilies');
        break;


        // edit
    case 'edit':
        # query string
        $q = sprintf("SELECT * FROM `sc_affilies` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        if ((bool)mysql_num_rows($q)) {
            # fetch
            $q = mysql_fetch_assoc($q);


            $t = array();
            $t['caption'] = "édition affilié";

            $t['tbody'][] = array( //
                'label' => 'Nom affiliation', //
                'field' => $forms->text('name', $q['name'], true, null, null, 50), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'URL (sans "www.")', //
                'field' => $forms->text('hostname', $q['hostname'], true, null, null, 70), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Type', //
                'field' => $forms->select('type', explode('|', 'adwords|mailing|affilie|courtier|geditech'), $q['type'], 'yes'), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Référence', //
                'field' => $forms->text('reference', $q['reference'], true, null, null, 10), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Ancien ID', //
                'field' => $forms->text('old_id', $q['old_id'], true, null, null, 8), //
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

            $_content .= $forms->openForm('AffiliesSave');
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
            $q = 'UPDATE `sc_affilies` SET';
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
        header('Location:Affilies');
        break;


        // delete
    case 'delete':
        $t = sprintf("UPDATE `sc_affilies` SET `deleted` = 'yes' WHERE `id` = '%d' LIMIT 1", $_route['id']);
        mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        unset($t);
        header('Location:Affilies');
        break;


        // remove
    case 'remove':
        $t = sprintf("DELETE FROM `sc_affilies` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        WGRSTUDIO and mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        unset($t);
        header('Location:Affilies');
        break;


        // truncate
    case 'truncate':
        WGRSTUDIO and mysql_query("TRUNCATE `sc_affilies`", $db) or debug('#'.__line__.' '.mysql_error($db), true);
        header('Location:Affilies');
        break;


        // default
    default:
        # query string
        $q = "SELECT * FROM `sc_affilies` WHERE `deleted` != 'yes' ORDER BY `type`, `name`";
        WGRSTUDIO and $q = "SELECT * FROM `sc_affilies` ORDER BY `type`, `name`";

        # run sql
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # if results
        if ((bool)mysql_num_rows($q)) {

            # tpl reset
            $t = array();
            $t['caption'] = "les affiliés";
            $t['total_rows'] = mysql_num_rows($q);
            $t['href_add'] = '<a href="AffiliesAdd">ajouter</a>';
            WGRSTUDIO and $t['href_truncate'] = '<a href="AffiliesTruncate" onclick="javascript:return confirm(\'Cette action efface de façon permanente le contenu de la table sql.\');">truncate</a>';

            # process
            while ($r = mysql_fetch_assoc($q)) {

                $t_ = array();

                $t_['id'] = $r['id'];
                $t_['name'] = $r['name'];
                $t_['hostname'] = $r['hostname'];
                $t_['type'] = t('text.'.$r['type']);
                $t_['reference'] = $r['reference'];
                $t_['old_id'] = $r['old_id'];
                $t_['deleted'] = t('text.'.$r['deleted']);

                $t_['actions'] = '';
                $t_['actions'] .= sprintf('<a href="AffiliesEditid-%d">modifier</a>', $r['id']);
                $r['deleted'] != 'yes' and $t_['actions'] .= sprintf('<a href="AffiliesDeleteid-%d" onclick="javascript:return confirm(\'Cette action supprime l`élément séléctionné.\');">supprimer</a>', $r['id']);
                WGRSTUDIO and $r['deleted'] == 'yes' and $t_['actions'] .= sprintf('<a href="AffiliesRemoveid-%d" onclick="javascript:return confirm(\'Cette action efface de façon permanente l`élément séléctionné.\');">effacer</a>', $r['id']);

                $t['tbody'][] = $t_;
                unset($t_);
            }
            unset($r);

            # tpl parse
            $_content .= $forms->openForm('AffiliesMass');
            $_content .= $parser->parse('./tpl/affilies.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);
        }
        # else
        else {
            $_content .= '<p class="info">Pas de résultats</p>';
            $_content .= '<br />';
            $_content .= '<a href="AffiliesAdd">ajouter</a>';
        }

        # optimize
        isset($q) and is_resource($q) and mysql_free_result($q);
        unset($q);
endswitch;


// ~EOF~
