<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


switch ($_route['cmd']):
        /*
        //
        case '':
        break;
        */

    default:

        // page
        $_page = abs((int)$request->get('page'));
        $_page > 1 and --$_page;
        $_page > 43 and $_page = 0;

        // optional
        $_ = array();

        // search
        foreach ($request->get() as $a => $b) {
            (substr($a, 0, 7) == 'search_' and (string )$b != '') and $_[$a] = _strtolower(remove_accents($b));
        }
        unset($a, $b);


        // search - set/append clause
        $_clause = "";
        !isset($_['search_created_on']) or strlen($_['search_created_on']) < 7 or $_clause .= sprintf(" AND DATE(`sl4s`.`created_on`) = '%s' ", $_['search_created_on']);
        !isset($_['search_id']) or !is_numeric($_['search_id']) or $_clause .= sprintf(" AND `sl4s`.`id` = '%d' ", $_['search_id']);
        !isset($_['search_fullname']) or strlen($_['search_fullname']) < 3 or $_clause .= sprintf(" AND CONCAT(`l4s`.`e_nom`, ' ', `l4s`.`e_prenom`, ' ', `l4s`.`c_nom`, ' ', `l4s`.`c_prenom`) REGEXP '(%s)' ", $_['search_fullname']);
        !isset($_['search_email']) or strlen($_['search_email']) < 5 or $_clause .= sprintf(" AND `sl4s`.`email` REGEXP '(%s)' ", $_['search_email']);
        !isset($_['search_tel_fix']) or strlen($_['search_tel_fix']) < 5 or $_clause .= sprintf(" AND `sl4s`.`tel_fix` REGEXP '(%s)' ", $_['search_tel_fix']);
        !isset($_['search_tel_gsm']) or strlen($_['search_tel_gsm']) < 5 or $_clause .= sprintf(" AND `sl4s`.`tel_gsm` REGEXP '(%s)' ", $_['search_tel_gsm']);
        !isset($_['search_site_provenance']) or !is_numeric($_['search_site_provenance']) or $_clause .= sprintf(" AND `sl4s`.`site_provenance` = '%d' ", $_['search_site_provenance']);
        !isset($_['search_exclusif']) or strlen($_['search_exclusif']) < 2 or $_clause .= sprintf(" AND `sl4s`.`exclusif` = '%s' ", $_['search_exclusif']);
        !isset($_['search_total_sales']) or !is_numeric($_['search_total_sales']) or $_clause .= sprintf(" AND `sl4s`.`total_sales` = '%d' ", $_['search_total_sales']);
        #debug($_clause);

        // get affilies
        $_dropdown['site_provenance'] = array();
        # query string
        $qa = "SELECT `id`, `name` FROM `sc_affilies` WHERE `deleted` != 'yes' ORDER BY `name`";
        #debug($q, true);
        # run
        $qa = mysql_query($qa, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($qa)) {
            # fetch
            while ($f = mysql_fetch_assoc($qa)) {
                $_dropdown['site_provenance'][] = $f['id'].';'.$f['name'];
            }
            unset($f);
        }
        # optimize
        is_resource($qa) and mysql_free_result($qa);
        unset($qa);


        # query string
        $q_ = sprintf("
    SELECT
           `sl4s`.`id`,
           `sl4s`.`e_nom`,
           `sl4s`.`e_prenom`,
           `sl4s`.`email`,
           `sl4s`.`tel_fix`,
           `sl4s`.`tel_gsm`,
           `sl4s`.`created_on`,
           IF(`sa`.`id` IS NOT NULL, `sa`.`name`, `sl4s`.`site_provenance`) as `site_provenance`,
           `sl4s`.`exclusif`,
           `sl4s`.`total_sales` as `total_sales`,
           '0.00' as `prix`

      FROM `sc_leads_4sale` `sl4s`
 LEFT JOIN `sc_affilies` `sa` ON `sa`.`id` = `sl4s`.`site_provenance`

     WHERE TRUE
       AND DATE(`sl4s`.`created_on`) >= /*CONCAT('01-' COLLATE `utf8_general_ci`, DATE_FORMAT(*/DATE_SUB(CURDATE(), INTERVAL 1 MONTH)/*, '%%m-%%Y'))*/
           %s

  ORDER BY `sl4s`.`id` DESC
            ", //
            $_clause //
            );

        // clean up
        unset($_clause);

        # run sql pager
        $qp = mysql_query($q_, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # append pager limit
        $q_ .= sprintf("LIMIT %d, 30", ($_page * 30));

        # run sql
        $q = mysql_query($q_, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        // clean up
        unset($q_);


        # tpl reset
        $t = array();
        $t['caption'] = "statistiques des leads à vendre";
        $t['total_rows'] = mysql_num_rows($q);

        // search
        $t['search_id'] = $forms->text('search_id', false, false, null, null, 8, array('class' => 'id', 'title' => 'champ numérique'));
        $t['search_e_fullname'] = $forms->text('search_fullname', false, null, null, null, 120, array('class' => 'fullname', 'title' => 'champ alpha-numérique'));
        $t['search_email'] = $forms->text('search_email', false, null, null, null, 120, array('class' => 'email', 'title' => 'champ alpha-numérique incluant @ - .'));
        $t['search_tel_fix'] = $forms->text('search_tel_fix', false, null, null, null, 10, array('class' => 'tel', 'title' => 'champ numérique'));
        $t['search_tel_gsm'] = $forms->text('search_tel_gsm', false, null, null, null, 10, array('class' => 'tel', 'title' => 'champ numérique'));
        $t['search_created_on'] = $forms->text('search_created_on', false, null, null, null, 10, array('class' => 'date', 'title' => 'année-mois-jour ex : 2013-12-31'));
        $t['search_site_provenance'] = $forms->select('search_site_provenance', $_dropdown['site_provenance'], false, 'no-special', null, true, null, null, null, array('style' => 'width:120px!important'));
        $t['search_exclusif'] = $forms->select('search_exclusif', explode('|', 'yes|no'), false, 'yes', null, true, null, null);
        $t['search_total_sales'] = $forms->select('search_total_sales', range(0, 9), false, null, null, true, null, null);
        $t['search_input_submit'] = $forms->submit('afficher', null, null, null, 'submit');
        $t['search_input_reset'] = $forms->reset('X', null, null, null, 'reset');
        $t['openform'] = $forms->openForm('', null, 'get');
        $t['closeform'] = $forms->closeForm();


        # if results
        if ((bool)mysql_num_rows($q)) {

            # process
            while ($r = mysql_fetch_assoc($q)) {

                // get stats_sales
                # query string
                $qss = sprintf("SELECT SUM(IF(`total_sales` > 0, `prix`, '0.00')) as `prix` FROM `sc_stats_sales` WHERE `id_leads_4sale` = '%d' LIMIT 1", $r['id']);
                #debug($qss);
                # run query
                $qss = mysql_query($qss, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                # if results
                if ((bool)mysql_num_rows($qss)) {
                    $ss = mysql_fetch_assoc($qss);
                    $r['prix'] += $ss['prix'];
                    unset($ss);
                }
                # optimize
                isset($qss) and is_resource($qss) and mysql_free_result($qss);
                unset($qss);

                // fix
                $r['prix'] = number_format($r['prix'], 2, '.', ' ');


                $t_ = array();

                $t_['id'] = $r['id'];
                $t_['e_fullname'] = substr(fix_fullname($r['e_nom'], $r['e_prenom']), 0, 23);
                #$t_['email'] = $r['email'];
                $t_['email'] = substr($r['email'], 0, 27).(strlen($r['email']) > 27?'...':'');
                $t_['tel_fix'] = $r['tel_fix'];
                $t_['tel_gsm'] = $r['tel_gsm'];
                $t_['created_on'] = /*$r['created_on']; #*/ '’'.substr($r['created_on'], 2);
                $t_['site_provenance'] = substr($r['site_provenance'], 0, 20).(strlen($r['site_provenance']) > 20?'...':'');
                $t_['exclusif'] = t('_option.'.$r['exclusif']);
                $t_['total_sales'] = $r['total_sales'];
                $t_['prix'] = $r['prix'];

                $t_['actions'] = '';
                WGRSTUDIO and $t_['actions'] .= sprintf('<a href="Leads4saleViewid-%d">voir</a>', $r['id']);

                $t['tbody'][] = $t_;
                unset($t_);
            }
            unset($r);

            // menu pagination
            if (($_t = ceil(mysql_num_rows($qp) / 30)) > 1) {
                $t['nav_pagination'] = sprintf('<p class="pager">%d rows / %d pages : ', mysql_num_rows($qp), $_t);
                for ($_i = 1; $_i <= $_t and $_i <= 43; $_i++) {
                    if ($_i == ($_page + 1) or ($_page < 1 and $_i == 1)) {
                        $t['nav_pagination'] .= '<span>'.$_i.'</span>';
                    }
                    else {
                        if ($_i == 1) {
                            $t['nav_pagination'] .= sprintf('<a href="'.HTTP_AUTOFULL.'%2$s">%1$d</a>', $_i, (count($_)?'?'.http_build_query($_):''));
                        }
                        else {
                            $t['nav_pagination'] .= sprintf('<a href="'.HTTP_AUTOFULL.'?page=%1$d%2$s">%1$d</a>', $_i, (count($_)?'&amp;'.http_build_query($_):''));
                        }
                    }
                }
                unset($_i);
                $t['nav_pagination'] .= '</p>';
            }
            unset($_t);

            // redirect if no page requested
            (bool)$_page or (bool)count($_) or header('Refresh:120;url='.HTTP_AUTOFULL);
        }
        # else
        else {
            $t['no_results'] = ' <span class="info">Aucun résultat à afficher.</span>';

            // redirect
            (bool)count($_) or header('Refresh:60;url='.HTTP_AUTOFULL);
        }

        # optimize
        isset($q) and is_resource($q) and mysql_free_result($q);
        unset($q);
        isset($qp) and is_resource($qp) and mysql_free_result($qp);
        unset($qp);


        # tpl parse
        $_content .= $parser->parse('./tpl/stats_leads_4sale.tpl', $t);
        unset($t);

        // clean up
        unset($_dropdown, $_);


endswitch;


// ~EOF~
