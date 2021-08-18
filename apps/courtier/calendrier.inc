<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// format %w english version
$week_days_num = array( //
    0 => "Sun", //
    1 => "Mon", //
    2 => "Tue", //
    3 => "Wed", //
    4 => "Thu", //
    5 => "Fri", //
    6 => "Sat", //
    );


// cmd
switch ($_route['cmd']):


        // saveall
    case 'saveall':

        // initialize $t array
        $t = array();
        // process ONLY keys with formprefix
        $results = $request->postsprefix();
        #debug($results);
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
            #debug($t, true);

            // rows
            $tr = array();

            // prepare
            foreach ($t as $a => $b) {

                $b = helper_mysql_real_escape_string($b, $db);
                // split key
                $a = explode('_', $a, 3);
                #debug($a, true);

                if (!isset($tr[$a[0].'_'.$a[1]])) {
                    $tr[$a[0].'_'.$a[1]] = array( //
                        'id_filter' => $a[0], //
                        'year' => substr($a[1], 0, 4), //
                        'month' => substr($a[1], 4, 2), //
                        'day' => substr($a[1], -2), //
                        #'limit' => $b, //
                        'sale_manually' => 'no', //
                        'comments' => null, //
                        'deactivated' => "no", //
                        );
                }

                $a[2] == 'limit' and $tr[$a[0].'_'.$a[1]]['limit'] = $b;
                $a[2] == 'sale_manually' and $tr[$a[0].'_'.$a[1]]['sale_manually'] = $b;
            }
            unset($a, $b);


            #debug($tr, true);
            // process
            foreach ($tr as $a => $b) {

                // before anything get daily quota
                $qf = sprintf("SELECT `daily_quota_min`, `daily_quota_max` FROM `sc_filtres` WHERE `id` = '%d' LIMIT 1", $b['id_filter']);
                # run sql
                $qf = mysql_query($qf, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                # if results
                if ((bool)mysql_num_rows($qf)) {
                    # fetch
                    $tf = mysql_fetch_assoc($qf);
                    # process and fix - respecta clauzele
                    if ($b['limit'] > $tf['daily_quota_max']) {
                        $b['limit'] = $tf['daily_quota_max'];
                    }
                    elseif ($b['limit'] == $tf['daily_quota_max']) {
                        $b['sale_manually'] == 'yes' or $b['limit'] = '';
                    }
                    elseif ((int)$b['limit'] < $tf['daily_quota_min']) {
                        $b['limit'] = $tf['daily_quota_min'];
                    }
                    # optimize
                    unset($tf);
                }
                # optimize
                is_resource($qf) and mysql_free_result($qf);
                unset($qf);


                // after anything get stats for sales on today
                if (date('Ymd') == $b['year'].$b['month'].$b['day']) {
                    // count already sended to fix limit for today
                    $qss = sprintf("SELECT COUNT(`id`) as `already_saled` FROM `sc_stats_sales` WHERE `id_filter` = '%d' AND DATE(`datetime_sale`) = '%d-%s-%s' AND `dispute` = 'no' LIMIT 1", $b['id_filter'], $b['year'], $b['month'], $b['day']);
                    #debug($qss, true);
                    # run sql
                    $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                    # if results
                    if ((bool)mysql_num_rows($qss)) {
                        # fetch
                        $tss = mysql_fetch_assoc($qss);
                        # process - sa nu optimizezi ca e scris anumea si bine gandit
                        if ($b['limit'] != '') {
                            if ($tss['already_saled'] > (int)$b['limit']) {
                                $b['limit'] = $tss['already_saled'];
                                $b['sale_manually'] = 'no';
                            }
                            elseif ($tss['already_saled'] == (int)$b['limit']) {
                                $b['sale_manually'] = 'no';
                            }
                        }
                        # optimize
                        unset($tss);
                    }
                    # optimize
                    is_resource($qss) and mysql_free_result($qss);
                    unset($qss);
                }


                // fix sale_manually when limit is empty (0 or '0' or '')
                empty($b['limit']) and $b['sale_manually'] = 'no';


                # query string
                if ((string )$b['limit'] == '') {
                    $q = sprintf("DELETE FROM `sc_schedule` WHERE `id_filter` = '%d' AND `year` = '%d' AND `month` = '%s' AND `day` = '%s' LIMIT 1", $b['id_filter'], $b['year'], $b['month'], $b['day']);
                }
                else {
                    $q = sprintf("INSERT HIGH_PRIORITY INTO `sc_schedule` (`%s`) VALUE ('%s') ON DUPLICATE KEY UPDATE `limit` = '%d', `sale_manually` = '%s'", implode('`, `', array_keys($b)), implode("', '", array_values($b)), $b['limit'], $b['sale_manually']);
                }
                #debug($q);
                # run query
                mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                # optimize
                unset($q);
            }
            unset($tr, $a, $b);

        }
        unset($t);
        # redirection
        header('Location:Calendrier?ym='.$request->post('ym', false));
        break;


        // default
    default:

        // now
        $t_ymd = date('Ymd');

        // request
        $t_ym = ((!is_null($request->get('ym')) and ctype_digit($request->get('ym')) and strlen($request->get('ym')) == 6)?$request->get('ym'):substr($t_ymd, 0, 6));

        // fix bad request
        ($t_ym < 201001 or $t_ym >= date('Ym', strtotime('+2 month', strtotime(date('Y-m-\0\1'))))) and exit(header('Location:Calendrier', true, 301));

        // currently
        $t_cd = date('d');
        $t_cm = substr($t_ym, -2);
        $t_cy = substr($t_ym, 0, 4);
        $t_c_ym01 = $t_cy.'-'.$t_cm.'-01';

        // previous month
        $t_lm = date('Ym', strtotime('last month', strtotime($t_c_ym01)));
        $t_lm01 = $t_lm.'01';
        // next month
        $t_nm = date('Ym', strtotime('next month', strtotime($t_c_ym01)));
        $t_nm01 = $t_nm.'01';
        // next 3 days
        if (isset($_SESSION['admin']) and 'switch' == $_SESSION['admin']) {
            $t_n3d_ymd = date('Ymd', strtotime('-1 day', strtotime($t_ymd)));
        }
        else {
            $t_n3d_ymd = date('Ymd', strtotime('+2 day', strtotime($t_ymd)));
        }
        // last 3 months
        $t_l3m = date('Ym', strtotime('-3 month', strtotime($t_ymd)));
        // get total days number for currently month
        $t_cm_total_days = intval(date("t", strtotime($t_c_ym01)));

        // reset tpl
        $t = array();
        $t['caption'] = "planing pour le mois de";
        $t['currently_month'] = fix_strftime($t_c_ym01, '%B %Y');
        $t['total_month'] = 0;
        $t['total_rows'] = 0;
        $t['total_budget'] = 0;

        // navigation
        ($t_ym < substr($t_ymd, 0, 6)) and $t['href_current_month'] = '<a href="Calendrier">mois en cours</a>';

        if ($t_ym > $t_l3m) {
            $t['href_prev_month'] = '<a href="Calendrier?ym='.$t_lm.'" title="mois précédent">'.fix_strftime($t_lm01, '%B %Y').'</a>';
        }
        else {
            $t['href_prev_month'] = '<a href="Calendrier">mois en cours</a>';
            $t['href_current_month'] = '';
        }
        if ($t_ym <= substr($t_ymd, 0, 6)) {
            $t['href_next_month'] = '<a href="Calendrier?ym='.$t_nm.'" title="mois suivant">'.fix_strftime($t_nm01, '%B %Y').'</a>';
        }
        else {
            $t['href_next_month'] = '<a href="Calendrier">mois en cours</a>';
        }


        // thead tr ths
        for ($d = 1; $d <= $t_cm_total_days; $d++) {
            # fix zero
            $d = str_pad($d, 2, '0', STR_PAD_LEFT);
            # ths
            $t['ths'][$d] = array( //
                'day' => substr(fix_strftime($t_cy.'-'.$t_cm.'-'.$d, '%a'), 0, 2), //
                'num' => $d, //
                );
            # tfs total_day
            $t['tfs'][$d] = array( //
                    'total_day' => 0, //
                    );
        }
        unset($d);


        # query string
        $qf = sprintf("
        SELECT *, DATEDIFF('%2\$d-%3\$s-01', DATE(`start_date`)) as `life_filter`
          FROM `sc_filtres`
         WHERE `id_courtier` = '%1\$d'
           AND `deleted` != 'yes'
           AND `status` = 'enabled'
           AND DATE_FORMAT(`start_date`, '%%Y%%m') <= '%2\$d%3\$s'
           AND (`end_date` IS NULL OR DATE_FORMAT(`end_date`, '%%Y%%m') >= '%2\$d%3\$s')
      ORDER BY `type`, `order`
            ", //
            $_SESSION['courtier']['id'], //
            $t_cy, //
            $t_cm //
            );

        # run sql
        $qf = mysql_query($qf, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # if results
        if ((bool)mysql_num_rows($qf)) {

            # tpl reset
            $t['total_rows'] = mysql_num_rows($qf);
            $t['tbody'] = array();

            # process
            while ($rf = mysql_fetch_assoc($qf)) {

                // optimize - respect order
                # 1
                $rf_array_mlw = explode('+', $rf['monday_leads_weekend']);
                $rf_array_vd = explode('|', $rf['validity_daily']);
                # 2
                $rf_sd_mlw = date('Y-m-d', strtotime($rf['start_date'].' -'.count($rf_array_mlw).' day'));
                $rf_ed_mlw = date('Y-m-d', strtotime($rf['end_date'].' -'.count($rf_array_mlw).' day'));
                $rf_ed_num_day = strftime('%w', strtotime($rf['end_date']));
                $rf_sd_nm = date('Ymd', strtotime($rf['start_date'].' next Monday'));


                // fix
                # daily_quota_weekend
                $rf['monday_leads_weekend'] != 'deactivated' and is_null($rf['daily_quota_weekend']) and $rf['daily_quota_weekend'] = ceil($rf['daily_quota_max'] / (1 + count($rf_array_mlw)));
                # skip_first_weekend
                $rf['skip_first_weekend'] == 'yes' and $rf_sd_mlw = $rf['start_date'];


                #debug($rf);

                // reset tpl
                $t_ = array();
                $t_['filtre'] = $rf['name'];
                $t_['limit_daily'] = $rf['daily_quota_min'].'~'.$rf['daily_quota_max'].'/j';
                $t_['limit_weekly'] = '';
                $t_['limit_monthly'] = '';
                $t_['actions'] = '';
                $t_['total_prix'] = 0;
                $t_['total_filter'] = 0;
                $t_['tbs'] = array();

                # if admin
                if (WGRSTUDIO or (isset($_SESSION['admin']) and 'switch' == $_SESSION['admin'])) {
                    $t_['_debug_title_filtre_ini'] = ' title="'.htmlentities(print_r($rf, true)).'"';
                }

                # if weekly quota
                if ((bool)$rf['weekly_quota']) {
                    $t_['limit_daily'] = '';
                    $t_['limit_weekly'] = $rf['daily_quota_min'].'~'.$rf['weekly_quota'].'/7j';
                    $t_['limit_monthly'] = '';


                    // get max numbers leads for current month
                    $t_qf_start_day = ($rf['life_filter'] < 0)?ltrim($rf['life_filter'], '-'):$rf['life_filter'] - (floor($rf['life_filter'] / 7) * 7);
                    $t_qf_total_weeks = ceil(($t_cm_total_days - $t_qf_start_day) / 7);
                    $t_qf_total_filtre = $t_qf_total_weeks * $rf['weekly_quota'];
                }

                # if monthly quota
                if ((bool)$rf['monthly_quota']) {
                    $t_['limit_daily'] = '';
                    $t_['limit_weekly'] = '';
                    $t_['limit_monthly'] = $rf['daily_quota_min'].'~'.$rf['monthly_quota'].'/m';
                }


                // foreach each day of selected year+month
                for ($d = 1; $d <= $t_cm_total_days; $d++) {
                    // fix day
                    $d < 10 and $d = str_pad($d, 2, '0', STR_PAD_LEFT);

                    // optimize
                    $d_num = $week_days_num[strftime('%w', strtotime($t_cy.'-'.$t_cm.'-'.$d))];
                    #debug($d_num);


                    if (isset($t_qf_start_day)) {
                        if ($t_qf_start_day > $d) {


                        }
                    }


                    // reset cols
                    $t__ = array();

                    # query string
                    //HELP: sa nu pui %d la regexp din cauza la zero-uri de la luna si zi inferior la 10, lasi asa cu %s
                    $qs = sprintf("
                    SELECT `limit`, `sale_manually`, `comments`
                      FROM `sc_schedule`
                     WHERE `id_filter` = '%1\$d' AND CONCAT(`year`, `month`, `day`) = '%2\$d%3\$s%4\$s'
                     LIMIT 1
                     ", $rf['id'], $t_cy, $t_cm, $d);
                    #debug($qs.'<br />');

                    # run sql
                    $qs = mysql_query($qs, $db) or debug('#'.__line__.' '.mysql_error($db), true);

                    # if results
                    if ((bool)mysql_num_rows($qs)) {
                        # fetch
                        $r_qs = mysql_fetch_assoc($qs);
                        #debug($r_qs);

                        // set default
                        $t__['daily_quota'] = $r_qs['limit'];

                        // check monday_leads_weekend
                        if (isset($_SESSION['admin']) and 'switch' == $_SESSION['admin'] // if admin switch
                            and $rf['monday_leads_weekend'] != 'deactivated' // if monday_leads_weekend not disabled
                            and strpos($rf['validity_daily'], 'Mon') !== false // if Monday value is into validity_daily
                            and (empty($rf['start_date']) or (bool)($t_cy.'-'.$t_cm.'-'.$d >= $rf_sd_mlw)) // if start_date is empty or current day >= start_date - total days from mlw
                            and (empty($rf['end_date']) or (bool)($t_cy.'-'.$t_cm.'-'.$d <= $rf['end_date'])) // if end_date is empty or current day <= end_date
                            and ( // ou end_date tombe le lundi
                            (!empty($rf['end_date']) and $t_cy.'-'.$t_cm.'-'.$d <= $rf_ed_mlw) // if end_date not empty and current day <= end_date - total days from mlw
                            or // or
                            $week_days_num[$rf_ed_num_day] == 'Mon' // if end_date is in a monday
                            ) //
                            and in_array($d_num, $rf_array_mlw) // if value day name of this date $d is into monday_leads_weekend
                            and ( //
                            !in_array($d_num, $rf_array_vd) // if validity_daily (dans le cas ou validity_daily et monday_leads_weekend ne se superposent pas)
                            or // or
                            ($t_cy.'-'.$t_cm.'-'.$d < $rf['start_date'] and $rf['skip_first_weekend'] == 'no') // if current day < start_date and not skip_first_weekend
                            ) //
                            ) {

                            # get default or fixed daily_quota_weekend from rf array
                            $t__['daily_quota'] = '<em>'.$rf['daily_quota_weekend'].'</em>';

                        }
                        // check currently day
                        elseif (in_array($d_num, $rf_array_vd) // if validity_daily
                            and (!empty($rf['start_date']) and (bool)($rf['start_date'] <= $t_cy.'-'.$t_cm.'-'.$d)) // if start_date
                            and (empty($rf['end_date']) or $rf['end_date'] >= $t_cy.'-'.$t_cm.'-'.$d) // if end_date
                            ) {

                            # field input
                            if ($t_n3d_ymd < $t_cy.$t_cm.$d) {
                                # limit
                                $t__['daily_quota'] = $forms->text(''.$rf['id'].'_'.$t_cy.$t_cm.$d.'_limit', $r_qs['limit'], true, null, null, 3, array('class' => 'limit'));
                                # sale_manually
                                if ($t_cy.$t_cm.$d >= $t_ymd and (isset($_SESSION['admin']) and 'switch' == $_SESSION['admin'])) {
                                    $t__['manual_quota'] = '<br />';
                                    $t__['manual_quota'] .= $forms->checkbox(''.$rf['id'].'_'.$t_cy.$t_cm.$d.'_sale_manually', 'yes', '', true, ($r_qs['sale_manually'] == 'yes'), null, 'checkbox', null, null, array('title' => 'distribution manuelle'));
                                }
                            }
                            else {
                                $t__['daily_quota'] = $r_qs['limit'];
                            }
                        }


                        // only if past
                        if ($t_cy.$t_cm.$d < $t_ymd) {
                            // get total_prix of salled leads on passed days
                            $qss = sprintf("SELECT COUNT(`id`) as `total_leads`, SUM(`prix`) as `total_prix` FROM `sc_stats_sales` WHERE `id_filter` = '%d' AND DATE(`datetime_sale`) = '%s' AND `dispute` = 'no'", $rf['id'], $t_cy.'-'.$t_cm.'-'.$d);
                            #debug($qss, true);
                            # run sql
                            $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);

                            # if results
                            if ((bool)mysql_num_rows($qss)) {
                                # fetch
                                $r_qss = mysql_fetch_assoc($qss);
                                #debug($r_qss);

                                # fix daily_quota
                                $t__['daily_quota'] = ($r_qs['limit'] < $r_qss['total_leads'])?'<font color="red">'.$r_qss['total_leads'].'</font>':$r_qss['total_leads'];
                                # sum total_day
                                $t['tfs'][$d]['total_day'] += $r_qss['total_leads'];
                                # sum total_month
                                $t['total_month'] += $r_qss['total_leads'];
                                # total_filter
                                $t_['total_filter'] += $r_qss['total_leads'];
                                # total_prix
                                $t_['total_prix'] += $r_qss['total_prix'];

                                # clean up
                                unset($r_qss);
                            }
                            # optimize
                            isset($qss) and is_resource($qss) and mysql_free_result($qss);
                            unset($qss);
                        }
                        // else if today or a future date
                        else {

                            # sum total_day
                            $t['tfs'][$d]['total_day'] += $r_qs['limit'];
                            # sum total_month
                            $t['total_month'] += $r_qs['limit'];
                            # total_filter
                            $t_['total_filter'] += $r_qs['limit'];
                            # total_prix
                            $t_['total_prix'] += ($r_qs['limit'] * $rf['prix']);
                        }

                        // clean up
                        unset($r_qs);


                    }
                    // else
                    else {

                        // set default
                        $t__['daily_quota'] = 'x';

                        // check monday_leads_weekend
                        if (isset($_SESSION['admin']) and 'switch' == $_SESSION['admin'] // if admin switch
                            and $rf['monday_leads_weekend'] != 'deactivated' // if monday_leads_weekend not disabled
                            and strpos($rf['validity_daily'], 'Mon') !== false // if Monday value is into validity_daily
                            and (empty($rf['start_date']) or (bool)($t_cy.'-'.$t_cm.'-'.$d >= $rf_sd_mlw)) // if start_date is empty or current day >= start_date - total days from mlw
                            and (empty($rf['end_date']) or (bool)($t_cy.'-'.$t_cm.'-'.$d <= $rf['end_date'])) // if end_date is empty or current day <= end_date
                            and ( // ou end_date tombe le lundi
                            (!empty($rf['end_date']) and $t_cy.'-'.$t_cm.'-'.$d <= $rf_ed_mlw) // if end_date not empty and current day <= end_date - total days from mlw
                            or // or
                            $week_days_num[$rf_ed_num_day] == 'Mon' // if end_date is in a monday
                            or //
                            empty($rf['end_date']) // if end_date is empty
                            ) //
                            and in_array($d_num, $rf_array_mlw) // if value day name of this date $d is into monday_leads_weekend
                            and ( //
                            !in_array($d_num, $rf_array_vd) // if validity_daily (dans le cas ou validity_daily et monday_leads_weekend ne se superposent pas)
                            or // or
                            $t_cy.'-'.$t_cm.'-'.$d < $rf['start_date'] // if current day < start_date
                            ) //*/
                            ) {

                            // set default
                            $t__['daily_quota'] = $rf['daily_quota_weekend'];


                            // if skip_first_weekend and start_date is not a Monday
                            if ($rf['skip_first_weekend'] == 'yes' and $rf_sd_nm > date('Ymd', strtotime('last Monday', mktime(0, 0, 0, $t_cm, $d, $t_cy)))) {
                                $t__['daily_quota'] = 0;
                            }


                            // check if the limit of the next monday < daily_quota_max
                            $qs_nm = sprintf("
                                SELECT `limit`
                                  FROM `sc_schedule`
                                 WHERE `id_filter` = '%1\$d' AND CONCAT(`year`, `month`, `day`) = '%2\$s'
                                 LIMIT 1
                                 ", $rf['id'], date('Ymd', strtotime('next Monday', mktime(0, 0, 0, $t_cm, $d, $t_cy))));
                            #debug($qs_nm);
                            # run sql
                            $qs_nm = mysql_query($qs_nm, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                            # if results
                            if ((bool)mysql_num_rows($qs_nm)) {
                                # fetch
                                $r_qs_nm = mysql_fetch_assoc($qs_nm);
                                # set default because limit is == 0
                                $t__['daily_quota'] = 'x';
                                # calculate special new daily_quota
                                $r_qs_nm['limit'] > 0 and $t__['daily_quota'] = floor($r_qs_nm['limit'] / (1 + count($rf_array_mlw)));
                                # clean up
                                unset($r_qs_nm);
                            }
                            # optimize
                            isset($qs_nm) and is_resource($qs_nm) and mysql_free_result($qs_nm);
                            unset($qs_nm);


                            // only if past
                            if ($t__['daily_quota'] >= 0 and $t_cy.$t_cm.$d < $t_ymd) {
                                // get total_prix of salled leads on passed days
                                $qss = sprintf("SELECT COUNT(`id`) as `total_leads`, SUM(`prix`) as `total_prix` FROM `sc_stats_sales` WHERE `id_filter` = '%d' AND DATE(`datetime_sale`) = '%s' AND `dispute` = 'no'", $rf['id'], $t_cy.'-'.$t_cm.'-'.$d);
                                #debug($qss, true);
                                # run sql
                                $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);

                                # if results
                                if ((bool)mysql_num_rows($qss)) {
                                    # fetch
                                    $r_qss = mysql_fetch_assoc($qss);
                                    #debug($r_qss);

                                    # fix daily_quota
                                    $t__['daily_quota'] += $r_qss['total_leads'];
                                    # sum total_day
                                    $t['tfs'][$d]['total_day'] += $r_qss['total_leads'];
                                    # sum total_month
                                    $t['total_month'] += $r_qss['total_leads'];
                                    # total_filter
                                    $t_['total_filter'] += $r_qss['total_leads'];
                                    # total_prix
                                    $t_['total_prix'] += $r_qss['total_prix'];

                                    # clean up
                                    unset($r_qss);

                                    # style
                                    $t__['daily_quota'] = '<em>'.$t__['daily_quota'].'</em>';
                                }
                                # optimize
                                isset($qss) and is_resource($qss) and mysql_free_result($qss);
                                unset($qss);
                            }


                        }
                        // check currently day
                        elseif (in_array($d_num, $rf_array_vd) // if validity_daily
                            and (empty($rf['start_date']) or (bool)($rf['start_date'] <= $t_cy.'-'.$t_cm.'-'.$d)) // if start_date
                            and (empty($rf['end_date']) or $rf['end_date'] >= $t_cy.'-'.$t_cm.'-'.$d) // if end_date
                            ) {

                            # field input
                            $t__['daily_quota'] = $rf['daily_quota_max'];
                            if ($t_n3d_ymd < $t_cy.$t_cm.$d) {
                                # daily_quota
                                $t__['daily_quota'] = $forms->text(''.$rf['id'].'_'.$t_cy.$t_cm.$d.'_limit', $rf['daily_quota_max'], true, null, null, 3, array('class' => 'limit'));

                                # sale_manually
                                if ($t_cy.$t_cm.$d >= $t_ymd and (isset($_SESSION['admin']) and 'switch' == $_SESSION['admin'])) {
                                    $t__['manual_quota'] = '<br />';
                                    $t__['manual_quota'] .= $forms->checkbox(''.$rf['id'].'_'.$t_cy.$t_cm.$d.'_sale_manually', 'yes', '', true, null, null, 'checkbox', null, null, array('title' => 'distribution manuelle'));
                                }
                            }


                            // only if past
                            if ($t_cy.$t_cm.$d < $t_ymd) {
                                // get total_prix of salled leads on passed days
                                $qss = sprintf("SELECT COUNT(`id`) as `total_leads`, SUM(`prix`) as `total_prix` FROM `sc_stats_sales` WHERE `id_filter` = '%d' AND DATE(`datetime_sale`) = '%s' AND `dispute` = 'no'", $rf['id'], $t_cy.'-'.$t_cm.'-'.$d);
                                #debug($qss, true);
                                # run sql
                                $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);

                                # if results
                                if ((bool)mysql_num_rows($qss)) {
                                    # fetch
                                    $r_qss = mysql_fetch_assoc($qss);
                                    #debug($r_qss);

                                    # fix daily_quota
                                    $t__['daily_quota'] = $r_qss['total_leads'];
                                    # sum total_day
                                    $t['tfs'][$d]['total_day'] += $r_qss['total_leads'];
                                    # sum total_month
                                    $t['total_month'] += $r_qss['total_leads'];
                                    # total_filter
                                    $t_['total_filter'] += $r_qss['total_leads'];
                                    # total_prix
                                    $t_['total_prix'] += $r_qss['total_prix'];

                                    # clean up
                                    unset($r_qss);
                                }
                                # optimize
                                isset($qss) and is_resource($qss) and mysql_free_result($qss);
                                unset($qss);

                            }
                            // else if today or a future date
                            else {
                                # sum total_day
                                $t['tfs'][$d]['total_day'] += $rf['daily_quota_max'];
                                # sum total_month
                                $t['total_month'] += $rf['daily_quota_max'];
                                # total_filter
                                $t_['total_filter'] += $rf['daily_quota_max'];
                                # total_prix
                                $t_['total_prix'] += ($rf['daily_quota_max'] * $rf['prix']);
                            }

                        }

                        //
                        else {

                            // only if past
                            if ($t_cy.$t_cm.$d < $t_ymd) {
                                // get total_prix of salled leads on passed days
                                $qss = sprintf("SELECT COUNT(`id`) as `total_leads`, SUM(`prix`) as `total_prix` FROM `sc_stats_sales` WHERE `id_filter` = '%d' AND DATE(`datetime_sale`) = '%s' AND `dispute` = 'no'", $rf['id'], $t_cy.'-'.$t_cm.'-'.$d);
                                #debug($qss, true);
                                # run sql
                                $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);

                                # if results
                                if ((bool)mysql_num_rows($qss)) {
                                    # fetch
                                    $r_qss = mysql_fetch_assoc($qss);
                                    #debug($r_qss);

                                    # fix daily_quota
                                    $t__['daily_quota'] += $r_qss['total_leads'];
                                    # sum total_day
                                    $t['tfs'][$d]['total_day'] += $r_qss['total_leads'];
                                    # sum total_month
                                    $t['total_month'] += $r_qss['total_leads'];
                                    # total_filter
                                    $t_['total_filter'] += $r_qss['total_leads'];
                                    # total_prix
                                    $t_['total_prix'] += $r_qss['total_prix'];

                                    # clean up
                                    unset($r_qss);
                                }
                                # optimize
                                isset($qss) and is_resource($qss) and mysql_free_result($qss);
                                unset($qss);
                            }
                        }


                    }
                    # optimize
                    isset($qs) and is_resource($qs) and mysql_free_result($qs);
                    unset($qs);

                    // append
                    $t_['tbs'][] = $t__;
                    unset($t__);
                }
                unset($d, $d_num);


                // fix
                $t['total_budget'] += $t_['total_prix'];
                $t_['total_filter'] = $t_['total_filter'];
                $t_['total_prix'] = number_format($t_['total_prix'], 2, '.', '');

                // append
                $t['tbody'][] = $t_;
                unset($t_);

                // clean up
                unset($rf_array_mlw, $rf_array_vd, $rf_ed_mlw, $rf_ed_num_day, $rf_sd_mlw);
            }
            unset($rf);

            // fix
            $t['total_budget'] = number_format($t['total_budget'], 2, '.', '');


            // link to Leads
            foreach ($t['tfs'] as $a => $b) {
                if ($b['total_day'] > 0 and $t_ymd >= $t_cy.$t_cm.$a) {
                    $t['tfs'][$a]['total_day'] = sprintf('<a href="Leads?search_datetime_sale=%s-%s-%s">%s</a>', $t_cy, $t_cm, $a, $t['tfs'][$a]['total_day']);
                    #$t['tfs'][$a]['total_day'] = sprintf('<a href="Leads?search_datetime_sale=%s-%s-%s" target="_blank">%s</a>', $t_cy, $t_cm, $a, $t['tfs'][$a]['total_day']);
                }
            }
            unset($a, $b);

        }
        # optimize
        isset($qf) and is_resource($qf) and mysql_free_result($qf);
        unset($qf);

        // only if available
        if ($t_ym >= substr($t_ymd, 0, 6) and $t_cd < $t_cm_total_days and $t['total_rows'] > 0) {
            # append
            $t['input_submit'] = $forms->submit('planifier');
            $t['input_hidden'] = $forms->hidden('ym', $t_ym, false); # tpl parse
            $_content .= $forms->openForm('CalendrierSaveall');
            $_content .= $parser->parse('./tpl/calendrier.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);
        }
        else {
            # tpl parse
            $_content .= $parser->parse('./tpl/calendrier.tpl', $t);
            unset($t);
        }

        // optimize
        unset($t_ym, $t_ymd, $t_cd, $t_cm, $t_cm_total_days, $t_cy, $t_c_ym01, $t_lm, $t_lm01, $t_l3m, $t_n3d_ymd, $t_nm, $t_nm01);
endswitch;


// optimize
unset($week_days_num);


// ~EOF~
