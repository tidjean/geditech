<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// cmd
switch ($_route['cmd']):

        // add
    case 'add':

        if (!is_null($request->get('id_courtier'))) {
            # query string
            $q = sprintf("SELECT `id` FROM `sc_courtiers` WHERE `id` = '%s' AND `deleted` != 'yes' LIMIT 1", $request->get('id_courtier'));
            # run sql
            $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

            # if results
            if ((bool)mysql_num_rows($q)) {
                # fetch
                $q = mysql_fetch_assoc($q);

                # fields reset
                $t = array();
                $t['id_courtier'] = $q['id'];
                $t['clause'] = 'TRUE';
                $t['start_date'] = 'NOW()';
                $t['status'] = 'pending';
                # prepare query string
                $t = queryInsertRow('sc_filtres', $t);
                # run query
                mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                unset($t);
                # redirect
                header(sprintf('Location:FiltresEditid-%d', mysql_insert_id($db)));
                return;
            }
            # optimize
            isset($q) and is_resource($q) and mysql_free_result($q);
            unset($q);
        }
        # redirect
        header('Location:Filtres');
        break;


        // edit
    case 'edit':
        # query string
        $q = sprintf("SELECT * FROM `sc_filtres` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        if ((bool)mysql_num_rows($q)) {
            # fetch
            $q = mysql_fetch_assoc($q);


            $t = array();
            $t['caption'] = "édition filtre";

            $t['tbody'][] = array( //
                'label' => 'Type', //
                'field' => $forms->select('type', explode('|', '1-exclusif|2-partage'), $q['type'], 'yes'), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Nom du filtre', //
                'field' => $forms->text('name', $q['name'], true, null, null, 20), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Clause SQL', //
                'field' => $forms->textarea('clause', $q['clause'], true, null, null, array('rows' => '7')), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Quota minimum par jour', //
                'field' => $forms->select('daily_quota_min', range(0, 99, 3), $q['daily_quota_min']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Quota maximum par jour', //
                'field' => $forms->select('daily_quota_max', range(1, 255, 1), $q['daily_quota_max']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Quota maximum par heure', //
                'field' => $forms->select('hourly_quota', range(0, 99, 1), $q['hourly_quota']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Quota maximum sous 7 jours', //
                'field' => $forms->select('weekly_quota', range(0, 255, 1), $q['weekly_quota']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Quota maximum par mois calendaire', //
                'field' => $forms->select('monthly_quota', range(0, 255, 1), $q['monthly_quota']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Ratio des ventes en mode auto/manuel (%)', //
                'field' => $forms->select('ratio_auto2manual', range(100, 0, 10), $q['ratio_auto2manual']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Ancienetté leads (minutes)', //
                'field' => $forms->select('interval_older', range(0, 240), $q['interval_older']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Ordre de passage si plusieurs filtres', //
                'field' => $forms->select('order', range(1, 9), $q['order']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Prix par lead vendu "automatiquement"', //
                'field' => $forms->text('prix', $q['prix'], true, null, null, 5), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Prix par lead vendu "manuellement"', //
                'field' => $forms->text('prix_manual', $q['prix_manual'], true, null, null, 5), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Réduction sur la facture (%)', //
                'field' => $forms->text('reduction', $q['reduction'], true, null, null, 2), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Valable depuis', //
                'field' => (date('Y-m-d') > $q['start_date'])?$q['start_date']:$forms->text('start_date', $q['start_date'], true, null, null, 10), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Valable jusqu`au', //
                'field' => $forms->text('end_date', $q['end_date'], true, null, null, 10), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Jours de distribution', //
                'field' => $forms->select('validity_daily', explode('|', 'Mon|Tue|Wed|Thu|Fri|Sat|Sun'), $q['validity_daily'], 'yes', null, null, 7), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Distribution à partir de', //
                'field' => $forms->text('start_time', $q['start_time'], true, null, null, 8), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Distribution jusqu`à', //
                'field' => $forms->text('end_time', $q['end_time'], true, null, null, 8), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Distribution des leads du week-end', //
                'field' => $forms->select('monday_leads_weekend', explode('|', 'Sat+Sun|Sun|deactivated'), $q['monday_leads_weekend'], 'yes'), //
                'aide' => 'Leads non distribués le week end', //
                );

            $t['tbody'][] = array( //
                'label' => 'Quota journaliére week-end', //
                'field' => $forms->text('daily_quota_weekend', $q['daily_quota_weekend'], true, null, null, 3), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Ignore le premièr week-end', //
                'field' => $forms->select('skip_first_weekend', array('yes', 'no'), $q['skip_first_weekend'], 'yes'), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Interval entre les ventes (minutes)', //
                'field' => $forms->select('interval_sale', explode('|', '0|1|3|5|10|15|30|60'), $q['interval_sale']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Nombre des ventes par CRON', //
                'field' => $forms->select('limit_sales_cron', explode('|', '1|3|5|10|50|99'), $q['limit_sales_cron']), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Statut', //
                'field' => $forms->select('status', explode('|', 'pending|enabled|deactivated'), $q['status'], 'yes'), //
                'aide' => '', //
                );

            $t['tbody'][] = array( //
                'label' => 'Notification par mail', //no', 'courtier', 'admin', 'both
                'field' => $forms->select('notify_mail', explode('|', 'no|courtier|admin|both'), $q['notify_mail'], 'yes'), //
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

            $_content .= $forms->openForm('FiltresSave');
            $_content .= $parser->parse('./tpl/filtres_edit.tpl', $t);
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
            # fix
            isset($t['limit_sales_cron']) and empty($t['limit_sales_cron']) and $t['limit_sales_cron'] = '1';
            (bool)(int)$t['weekly_quota'] and $t['daily_quota_max'] = $t['weekly_quota'];
            $t['hourly_quota'] > $t['daily_quota_max'] and $t['hourly_quota'] = $t['daily_quota_max'];

            # prepare query string
            $q = 'UPDATE `sc_filtres` SET';
            foreach ($t as $a => $b) {
                $a == 'id' or $q .= sprintf(" `%s` = '%s',", $a, helper_mysql_real_escape_string($b, $db));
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
        header('Location:Filtres');
        break;


        // delete
    case 'delete':
        $t = sprintf("UPDATE `sc_filtres` SET `deleted` = 'yes' WHERE `id` = '%d' LIMIT 1", $_route['id']);
        mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        unset($t);
        header('Location:Filtres');
        break;


        // remove
    case 'remove':
        $t = sprintf("DELETE FROM `sc_filtres` WHERE `id` = '%d' LIMIT 1", $_route['id']);
        WGRSTUDIO and mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        unset($t);
        header('Location:Filtres');
        break;


        // truncate
    case 'truncate':
        if (!is_null($request->get('id_courtier'))) {
            $t = sprintf("DELETE FROM `sc_filtres` WHERE `id_courtier` = '%d' LIMIT 1", $request->get('id_courtier'));
            WGRSTUDIO and mysql_query($t, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        }
        header('Location:Filtres');
        break;


        // default
    default:
        # query string
        $qc = "SELECT * FROM `sc_courtiers` WHERE `deleted` != 'yes' AND `deactivated` != 'yes' ORDER BY `order`, `type`, `fullname`";
        WGRSTUDIO and $qc = "SELECT * FROM `sc_courtiers` ORDER BY `order`, `type`, `fullname`";

        # run sql
        $qc = mysql_query($qc, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # if results
        if ((bool)mysql_num_rows($qc)) {
            # tpl reset
            $t = array();
            $t['courtiers'] = array();

            # process
            while ($rc = mysql_fetch_assoc($qc)) {

                # tpl reset
                $t_ = array();
                $t_['caption'] = $rc['fullname'];
                $t_['type_courtier'] = t('text.'.$rc['type']);
                $t_['total_rows'] = '0';
                $t_['href_add'] = sprintf('<a href="FiltresAdd?id_courtier=%d">ajouter</a>', $rc['id']);
                WGRSTUDIO and $t_['href_truncate'] = sprintf('<a href="FiltresTruncate?id_courtier=%s" onclick="javascript:return confirm(\'Cette action efface de façon permanente le contenu de la table sql.\');">truncate</a>', $rc['id']);


                # query string
                $qf = sprintf("SELECT * FROM `sc_filtres` WHERE `id_courtier` = '%d' AND `deleted` != 'yes' ORDER BY `id_courtier`, `order`, `type`", $rc['id']);
                WGRSTUDIO and $qf = sprintf("SELECT * FROM `sc_filtres` WHERE `id_courtier` = '%d' ORDER BY `id_courtier`, `order`, `type`", $rc['id']);

                # run sql
                $qf = mysql_query($qf, $db) or debug('#'.__line__.' '.mysql_error($db), true);

                # if results
                if ((bool)mysql_num_rows($qf)) {

                    # tpl reset
                    $t_['total_rows'] = mysql_num_rows($qf);
                    $t_['body'] = array();

                    # process
                    while ($rf = mysql_fetch_assoc($qf)) {

                        // fix
                        $rf['validity_daily'] = explode('|', $rf['validity_daily']);
                        if (count($rf['validity_daily']) < 7) {
                            // una din urmatoare doua linii (ambele sunt corecte)
                            array_walk($rf['validity_daily'], create_function('&$t', '$t = t("text.".$t);'));
                            #$rf['validity_daily'] = array_map(function($t){return t('text.'.$t);}, $rf['validity_daily']);

                            $rf['validity_daily'] = implode(',', $rf['validity_daily']);
                        }
                        else {
                            $rf['validity_daily'] = t('text.every_day');
                        }
                        is_null($rf['end_date']) and $rf['end_date'] = t('text.forever');


                        // reset row tpl
                        $tf = array();

                        $tf['id'] = $rf['id'];
                        $tf['type'] = $rf['type'] != '?'?t('text.'.$rf['type']):$rf['type'];
                        $tf['name'] = $rf['name'];
                        $tf['clause'] = $rf['clause'];
                        $tf['daily_quota_min'] = $rf['daily_quota_min'];
                        $tf['daily_quota_separator'] = '~';
                        $tf['daily_quota_max'] = $rf['daily_quota_max'];
                        $tf['weekly_quota'] = $rf['weekly_quota'];
                        $tf['monthly_quota'] = $rf['monthly_quota'];
                        $tf['interval_older'] = $rf['interval_older'];
                        $tf['order'] = $rf['order'];
                        $tf['prix'] = $rf['prix'];
                        $tf['prix_manual'] = $rf['prix_manual'];
                        $tf['reduction'] = $rf['reduction'];
                        $tf['start_date'] = fix_strftime($rf['start_date'], '%d %b `%y');
                        $tf['end_date'] = $rf['end_date'];
                        $tf['validity_daily'] = $rf['validity_daily'];
                        $tf['start_time'] = $rf['start_time'];
                        $tf['end_time'] = $rf['end_time'];
                        $tf['monday_leads_weekend'] = t('text.'.$rf['monday_leads_weekend']);
                        $tf['daily_quota_weekend'] = $rf['daily_quota_weekend'];
                        $tf['interval_sale'] = $rf['interval_sale'];
                        $tf['status'] = t('_option.'.$rf['status']);
                        $tf['notify_mail'] = t('_option.'.$rf['notify_mail']);
                        $tf['created_on'] = $rf['created_on'];
                        $tf['deleted'] = t('text.'.$rf['deleted']);

                        $tf['actions'] = '';
                        $tf['actions'] .= sprintf('<a href="FiltresEditid-%d">modifier</a>', $rf['id']);
                        $rf['deleted'] != 'yes' and $tf['actions'] .= sprintf('<a href="FiltresDeleteid-%d" onclick="javascript:return confirm(\'Cette action supprime l`élément séléctionné.\');">supprimer</a>', $rf['id']);
                        WGRSTUDIO and $rf['deleted'] == 'yes' and $tf['actions'] .= sprintf('<a href="FiltresRemoveid-%d" onclick="javascript:return confirm(\'Cette action efface de façon permanente l`élément séléctionné.\');">effacer</a>', $rf['id']);

                        $t_['tbody'][] = $tf;
                        unset($tf);
                    }
                    unset($rf);
                }
                else {
                    $t_['href_truncate'] = '';
                }

                # optimize
                isset($qf) and is_resource($qf) and mysql_free_result($qf);
                unset($qf);

                #
                $t['courtiers'][] = $t_;
                unset($t_);
            }
            unset($rc);

            # tpl parse
            $_content .= $forms->openForm('FiltresMass');
            $_content .= $parser->parse('./tpl/filtres.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);
        }

        # optimize
        isset($qc) and is_resource($qc) and mysql_free_result($qc);
        unset($qc);
endswitch;


// ~EOF~
