<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// cmd
switch ($_route['cmd']):


        // default
    default:

        # query string
        $q = sprintf("
        SELECT
               YEAR(`datetime_sale`) as `year`,
               MONTH(`datetime_sale`) as `month`,
               COUNT(`id`) as `leads`,
               SUM(IF(`dispute` = 'yes', 0, `prix`)) as `prix`,
               0 as `moyenne`
          FROM `sc_stats_sales`
         WHERE `id_courtier` = '%d'
      GROUP BY DATE_FORMAT(`datetime_sale`, '%%Y%%m') DESC
            ", //
            $_SESSION['courtier']['id'] //
            );
        #debug($q, true);

        # run sql
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # if results
        if ((bool)mysql_num_rows($q)) {

            # tpl reset
            $t = array();
            $t['caption'] = "statistiques";
            # total
            $t['total_leads'] = 0;
            $t['total_prix'] = 0;

            # process
            while ($r = mysql_fetch_assoc($q)) {
                // fix
                $r['month'] = str_pad($r['month'], 2, '0', STR_PAD_LEFT);
                $r['month'] = fix_strftime($r['year'].'-'.$r['month'].'-01', '%B');

                $r['moyenne'] = number_format(($r['prix'] / $r['leads']), 2, '.', '');

                $t['total_leads'] += $r['leads'];
                $t['total_prix'] += $r['prix'];

                // reset output row
                $t_ = array();
                # set
                $t_['year'] = $r['year'];
                $t_['month'] = $r['month'];
                $t_['leads'] = $r['leads'];
                $t_['prix'] = $r['prix'];
                $t_['moyenne'] = $r['moyenne'];
                # append
                $t['tbody'][] = $t_;
                unset($t_);
            }
            unset($r);

            // fix
            $t['total_prix'] = number_format($t['total_prix'], 2, '.', '');

            # tpl parse
            $_content .= $parser->parse('./tpl/statistiques.tpl', $t);
            unset($t);
        }
        # else
        else {
            $_content .= '<p class="info">Pas de résultats</p>';

            // redirect
            header('Refresh:30;url='.INDEX);
        }
        # optimize
        isset($q) and is_resource($q) and mysql_free_result($q);
        unset($q);
endswitch;


// ~EOF~
