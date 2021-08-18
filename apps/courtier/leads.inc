<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));
$_clause_impact='';
//-------------------------------modification 2015-11-20-------------------------------------------------------
//ajout de  || $_SESSION['courtier']['uuid']=='3371d9c6' dans le test pour gérer impact-loc
if ($_SESSION['courtier']['uuid']=='05e6d748' || $_SESSION['courtier']['uuid']=='3371d9c6'){
	$_clause_impact=" AND IFNULL(`ss`.`comments`,'') != 'doublon' ";
}
//--------------------------------fin modification--------------------------------------------------------------
// cmd
switch ($_route['cmd']):


        // view
    case 'view':

        if (!WGRSTUDIO) {
            #return;
        }


        // query string
        $q = sprintf("
        SELECT
                `ss`.`id` as `_id`,
                `sc`.`type` as `_type_courtier`,
                `sc`.`export_fields` as `_export_fields`,
                (SELECT MAX(`id`) FROM `sc_stats_sales` WHERE `id` < `ss`.`id` AND `sc`.`id` = `id_courtier`) as `_prev_id`,
                (SELECT MIN(`id`) FROM `sc_stats_sales` WHERE `id` > `ss`.`id` AND `sc`.`id` = `id_courtier`) as `_next_id`,
                `l4s`.`e_nom`,
                `l4s`.`e_prenom`,
                `l4s`.`e_dob`,
                `l4s`.`e_profession`,
                `l4s`.`e_anciennete`,
                `l4s`.`e_contrat`,
                `l4s`.`e_revenus`,
                `l4s`.`c_nom`,
                `l4s`.`c_prenom`,
                `l4s`.`c_dob`,
                `l4s`.`c_profession`,
                `l4s`.`c_anciennete`,
                `l4s`.`c_contrat`,
                `l4s`.`c_revenus`,
                `l4s`.`adresse`,
                `l4s`.`cp`,
                `l4s`.`ville`,
                `l4s`.`tel_gsm`,
                `l4s`.`tel_fix`,
                `l4s`.`email`,
                `l4s`.`etat_civil`,
                `l4s`.`nb_enf`,
                `l4s`.`age_enf`,
                `l4s`.`rev_fonciers`,
                `l4s`.`rev_caf`,
                `l4s`.`rev_apl`,
                `l4s`.`rev_pens_alim`,
                `l4s`.`rev_autre`,
                `l4s`.`rev_autre_nature`,
                `l4s`.`logement`,
                `l4s`.`valeur_immo`,
                `l4s`.`loyer`,
                `l4s`.`dep_pens_alim`,
                `l4s`.`immo_crd`,
                `l4s`.`immo_mens`,
                `l4s`.`conso_crd`,
                `l4s`.`conso_mens`,
                `l4s`.`dettes_banque`,
                `l4s`.`dettes_autres`,
                `l4s`.`dettes_nature`,
                `l4s`.`tresorerie`,
                `l4s`.`rac_effectue`,
                `l4s`.`ficp`,
                `l4s`.`ib`,
                `l4s`.`commentaires`,
                `l4s`.`ip`,
                `l4s`.`site_provenance`,
                `l4s`.`date`,
                `l4s`.`created_on`

          FROM `sc_leads_4sale` `l4s`
    RIGHT JOIN `sc_stats_sales` `ss` ON `ss`.`id_leads_4sale` = `l4s`.`id`
    RIGHT JOIN `sc_courtiers` `sc` ON `sc`.`id` = `ss`.`id_courtier`

         WHERE `ss`.`id_courtier` = '%d'
           AND `ss`.`id` = '%d'
           %s
         LIMIT 1
            ", //
            $_SESSION['courtier']['id'], //
            $_route['id'], //
			$_clause_impact
            );
        #debug($q, true);
        # run
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($q)) {
            # fetch
            $l = mysql_fetch_assoc($q);
            #debug($l);

            // update _preview
            WGRSTUDIO or mysql_query(sprintf("UPDATE `sc_stats_sales` SET `_preview` = 'yes' WHERE `id` = '%d' LIMIT 1", $l['_id']), $db) or debug('#'.__line__.' '.mysql_error($db), true);


            // get fields allowed to display
            if ($l['_export_fields'] != '*') {
                # transform to a array
                $l['_export_fields'] = explode('|', $l['_export_fields']);
                foreach ($l as $a => $b) {
                    if (substr($a, 0, 1) != '_' and !in_array($a, $l['_export_fields'])) {
                        unset($l[$a]);
                    }
                }
                unset($a, $b);
            }
            #debug($l);

            // beautifier
            empty($l['dettes_nature']) and $l['dettes_nature'] = 'autres';
            empty($l['c_nom']) and $l['c_prenom'] = ' ';

            $l['e_nom'] = _strtoupper($l['e_nom']);
            $l['e_prenom'] = _ucwords($l['e_prenom']);

            $l['c_nom'] = _strtoupper($l['c_nom']);
            $l['c_prenom'] = _ucwords($l['c_prenom']);

            $l['e_dob'] = fix_strftime($l['e_dob'], '%d %b %Y');
            !is_null($l['c_dob']) and $l['c_dob'] = fix_strftime($l['c_dob'], '%d %b %Y');

            $l['adresse'] = _ucwords($l['adresse']);
            $l['ville'] = _ucwords($l['ville']);

            !is_null($l['tel_gsm']) and $l['tel_gsm'] = fix_prefix_tel($l['tel_gsm']);
            !is_null($l['tel_fix']) and $l['tel_fix'] = fix_prefix_tel($l['tel_fix']);

            $l['email'] = sprintf('<a href="mailto:%1$s" title="Cliquez pour envoyer un mail" style="margin:0;color:#1D86C2">%1$s</a>', $l['email']);

            $l['created_on'] = fix_strftime($l['created_on'], '%d %B %Y à', true);

            // reset tpl
            $t = array();
            # href
            $t['href_prev_id'] = $t['href_next_id'] = "javascript:alert('Vous-êtes arrivé au bout de la liste !');";
            empty($l['_prev_id']) or $t['href_prev_id'] = sprintf('LeadsViewid-%d', $l['_prev_id']);
            empty($l['_next_id']) or $t['href_next_id'] = sprintf('LeadsViewid-%d', $l['_next_id']);

            // translations & N/C
            foreach ($l as $a => $b) {
                switch ($b):
                    case 'yes';
                        $l[$a] = 'oui';
                        break;
                    case 'no':
                        $l[$a] = 'non';
                        break;
                    default:
                endswitch;

                (is_null($b) or $b == '') and $l[$a] = '<font style="color:white">N/C</font>';
            }
            unset($a, $b);


            $t['_id'] = $l['_id'];

            $t['e_nom'] = $l['e_nom'];
            $t['e_prenom'] = $l['e_prenom'];
            $t['e_dob'] = $l['e_dob'];
            $t['e_profession'] = $l['e_profession'];
            $t['e_contrat'] = $l['e_contrat'];
            $t['e_anciennete'] = $l['e_anciennete'];
            $t['e_revenus'] = $l['e_revenus'];
            $t['c_nom'] = $l['c_nom'];
            $t['c_prenom'] = $l['c_prenom'];
            $t['c_dob'] = $l['c_dob'];
            $t['c_profession'] = $l['c_profession'];
            $t['c_contrat'] = $l['c_contrat'];
            $t['c_anciennete'] = $l['c_anciennete'];
            $t['c_revenus'] = $l['c_revenus'];

            $t['adresse'] = $l['adresse'];
            $t['cp'] = $l['cp'];
            $t['ville'] = $l['ville'];
            $t['tel_gsm'] = $l['tel_gsm'];
            $t['tel_fix'] = $l['tel_fix'];
            $t['email'] = $l['email'];

            $t['etat_civil'] = $l['etat_civil'];
            $t['nb_enf'] = $l['nb_enf'];
            $t['age_enf'] = $l['age_enf'];
            $t['logement'] = $l['logement'];
            $t['valeur_immo'] = $l['valeur_immo'];
            $t['loyer'] = $l['loyer'];

            $t['rev_fonciers'] = $l['rev_fonciers'];
            $t['rev_caf'] = $l['rev_caf'];
            $t['rev_apl'] = $l['rev_apl'];
            $t['rev_pens_alim'] = $l['rev_pens_alim'];
            $t['rev_autre'] = $l['rev_autre'];
            $t['rev_autre_nature'] = $l['rev_autre_nature'];
            $t['dep_pens_alim'] = $l['dep_pens_alim'];

            $t['conso_crd'] = $l['conso_crd'];
            $t['conso_mens'] = $l['conso_mens'];
            $t['immo_crd'] = $l['immo_crd'];
            $t['immo_mens'] = $l['immo_mens'];
            $t['dettes_banque'] = $l['dettes_banque'];
            $t['dettes_autres'] = $l['dettes_autres'];
            $t['dettes_nature'] = $l['dettes_nature'];
            $t['tresorerie'] = $l['tresorerie'];

            $t['rac_effectue'] = $l['rac_effectue'];
            $t['ficp'] = $l['ficp'];
            $t['ib'] = $l['ib'];
            $t['commentaires'] = $l['commentaires'];

            $t['ip'] = $l['ip'];
            $t['site_provenance'] = $l['site_provenance'];
            $t['date'] = $l['date'];
            $t['created_on'] = $l['created_on'];

            #$t[''] = $l[''];

            # tpl parse
            $_content .= $parser->parse('./tpl/leads_view.tpl', $t);
            unset($t);


            # clean up
            unset($l);
        }
        else {
            $_content .= '<p class="info">Pas de résultat.</p>';
        }
        # optimize
        is_resource($q) and mysql_free_result($q);
        unset($q);

        break;


        // default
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

        // search - append clause
        $_clause = "";
        !isset($_['search_datetime_sale']) or strlen($_['search_datetime_sale']) < 7 or $_clause .= sprintf(" AND DATE(`ss`.`datetime_sale`) = '%s' ", $_['search_datetime_sale']);
        !isset($_['search_id']) or !is_numeric($_['search_id']) or $_clause .= sprintf(" AND `ss`.`id` = '%d' ", $_['search_id']);
        !isset($_['search_f_name']) or !is_numeric($_['search_f_name']) or $_clause .= sprintf(" AND `ss`.`id_filter` = '%d' ", $_['search_f_name']);
        !isset($_['search_fullname']) or strlen($_['search_fullname']) < 3 or $_clause .= sprintf(" AND CONCAT(`l4s`.`e_nom`, ' ', `l4s`.`e_prenom`, ' ', `l4s`.`c_nom`, ' ', `l4s`.`c_prenom`) REGEXP '(%s)' ", $_['search_fullname']);
        !isset($_['search_email']) or strlen($_['search_email']) < 5 or $_clause .= sprintf(" AND `ss`.`email` REGEXP '(%s)' ", $_['search_email']);
        !isset($_['search_tel_fix']) or strlen($_['search_tel_fix']) < 5 or $_clause .= sprintf(" AND `l4s`.`tel_fix` REGEXP '(%s)' ", $_['search_tel_fix']);
        !isset($_['search_tel_gsm']) or strlen($_['search_tel_gsm']) < 5 or $_clause .= sprintf(" AND `l4s`.`tel_gsm` REGEXP '(%s)' ", $_['search_tel_gsm']);
        !isset($_['search_exported']) or strlen($_['search_exported']) < 2 or $_clause .= sprintf(" AND `ss`.`exported` = '%s' ", $_['search_exported']);
        !isset($_['search_dispute']) or !in_array($_['search_dispute'], array('yes', 'no')) or $_clause .= sprintf(" AND `ss`.`dispute` = '%s' ", $_['search_dispute']);
        #debug($_clause);


        // get filters for this courtier
        $_dropdown['f_name'] = array();
        # query string
        $qf = sprintf("SELECT `id`, `name` FROM `sc_filtres` WHERE `id_courtier` = '%d' ORDER BY `name`", $_SESSION['courtier']['id']);
        #debug($q, true);
        # run
        $qf = mysql_query($qf, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($qf)) {
            # fetch
            while ($f = mysql_fetch_assoc($qf)) {
                $_dropdown['f_name'][] = $f['id'].';'.$f['name'];
            }
            unset($f);
        }
        # optimize
        is_resource($qf) and mysql_free_result($qf);
        unset($qf);


        # query string
        $q_ = sprintf("
        SELECT
                `sc`.`code_courtier`, `l4s`.`ident` as `t_l_ident`,

               `ss`.`id`, `ss`.`email`, `ss`.`tel_fix`, `ss`.`tel_gsm`, `ss`.`datetime_sale`, `ss`.`exported`, `ss`.`datetime_export`, `ss`.`dispute`, `ss`.`comments`, `ss`.`_preview`,
               `l4s`.`e_nom`, `l4s`.`e_prenom`, `l4s`.`created_on`, `l4s`.`exclusif`,
               `f`.`name` as `f_name`
          FROM `sc_stats_sales` `ss`
    RIGHT JOIN `sc_leads_4sale` `l4s` ON `l4s`.`id` = `ss`.`id_leads_4sale`
    INNER JOIN `sc_filtres` `f` ON `f`.`id` = `ss`.`id_filter`

     LEFT JOIN `sc_courtiers` `sc` ON `sc`.`id` = `ss`.`id_courtier`

         WHERE `ss`.`id_courtier` = '%d'
           %s %s
           /*AND DATE(`ss`.`datetime_sale`) > DATE_SUB(CURDATE(), INTERVAL 2 MONTH)*/
            ", //
            $_SESSION['courtier']['id'], //
            $_clause,
			$_clause_impact //
            );

        // clean up
        unset($_clause);

        # run sql pager
        $qp = mysql_query($q_, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        # append pager limit
        $q_ .= sprintf("ORDER BY `ss`.`id` DESC LIMIT %d, 30", ($_page * 30));

        # run sql
        $q = mysql_query($q_, $db) or debug('#'.__line__.' '.mysql_error($db), true);

        // clean up
        unset($q_);


        # tpl reset
        $t = array();
        $t['caption'] = "liste des leads";
        $t['total_rows'] = mysql_num_rows($q);

        // search
        $t['search_id'] = $forms->text('search_id', false, false, null, null, 8, array('class' => 'id', 'title' => 'champ numérique'));
        $t['search_f_name'] = $forms->select('search_f_name', $_dropdown['f_name'], false, 'no-special', null, true, null, null);
        $t['search_e_fullname'] = $forms->text('search_fullname', false, null, null, null, 120, array('class' => 'fullname', 'title' => 'champ alpha-numérique'));
        $t['search_email'] = $forms->text('search_email', false, null, null, null, 120, array('class' => 'email', 'title' => 'champ alpha-numérique incluant @ - .'));
        $t['search_tel_fix'] = $forms->text('search_tel_fix', false, null, null, null, 10, array('class' => 'tel', 'title' => 'champ numérique'));
        $t['search_tel_gsm'] = $forms->text('search_tel_gsm', false, null, null, null, 10, array('class' => 'tel', 'title' => 'champ numérique'));
        $t['search_datetime_sale'] = $forms->text('search_datetime_sale', false, null, null, null, 10, array('class' => 'date', 'title' => 'année-mois-jour ex : 2013-12-31'));
        $t['search_exported'] = $forms->select('search_exported', explode('|', 'no|url|webservice'), false, 'yes', null, true, null, null);
        $t['search_dispute'] = $forms->select('search_dispute', array('yes', 'no'), false, 'yes', null, true, null, null);
        $t['search_input_submit'] = $forms->submit('afficher', null, null, null, 'submit');
        $t['search_input_reset'] = $forms->reset('X', null, null, null, 'reset');
        $t['openform'] = $forms->openForm('Leads', null, 'get');
        $t['closeform'] = $forms->closeForm();


        # if results
        if ((bool)mysql_num_rows($q)) {


            include_once ('inc/db_rachatdecredit.org.inc');


            # process
            while ($r = mysql_fetch_assoc($q)) {

                // if demo account of session courtier
                if ($_SESSION['courtier']['type'] == '3-demo' // if account demo
                    and !WGRSTUDIO // but not if WGRSTUDIO
                    #and !(isset($_SESSION['admin']) and 'switch' == $_SESSION['admin']) // but not if admin = switch
                ) {
                    $r['e_nom'] = preg_replace('~[^aeiou\ ]~', chr(rand(65, 90)), $r['e_nom']);
                    #$r['e_prenom'] = preg_replace('~[^aeiou\ ]~', chr(rand(97,122)), $r['e_prenom']);
                    $r['tel_fix'] = preg_replace('~[^012345]~', rand(0, 9), $r['tel_fix'], 3);
                    $r['tel_gsm'] = preg_replace('~[^067]~', rand(0, 9), $r['tel_gsm'], 3);
                    #$r['email'] = preg_replace('~[^aeiou\-\.]@~', chr(rand(97, 122)), $r['email']);
                    $r['email'] = preg_replace('~[^aeiou\-\.]~', chr(rand(97, 122)), substr($r['email'], 0, strpos($r['email'], '@'))).substr($r['email'], strpos($r['email'], '@'));

                    $r['e_nom'] = substr($r['e_nom'], 1, 10);
                    $r['email'] = substr($r['email'], -20);
                }


                $t_ = array();

                $r['exclusif'] == 'yes' and $t_['title_exclusif'] = ' title="lead exclusif"';
                $t_['id'] = $r['id'];
                $t_['f_name'] = $r['f_name'];
                $t_['e_fullname'] = substr(fix_fullname($r['e_nom'], $r['e_prenom']), 0, 23);
                $t_['email'] = substr($r['email'], 0, 30).(strlen($r['email']) > 30?'...':'');
                $t_['tel_fix'] = $r['tel_fix'];
                $t_['tel_gsm'] = $r['tel_gsm'];
                $t_['datetime_sale'] = $r['datetime_sale'];
                WGRSTUDIO and $t_['title_datetime_sale'] = ' title="arrivé le : '.$r['created_on'].'"';
                $t_['exported'] = t('_option.'.$r['exported']);
                $r['exported'] != 'no' and $t_['title_exported'] = ' title="exporté le : '.$r['datetime_export'].'"';
                $t_['dispute'] = t('_option.'.$r['dispute']);
                $r['dispute'] == 'yes' and !empty($r['comments']) and $t_['title_dispute'] = ' title="'.htmlspecialchars($r['comments']).'"';
                $t_['_preview'] = ($r['_preview'] == 'yes'?' style="color:gray;"':'');

                $t_['actions'] = '';
                $t_['actions'] .= sprintf('<a href="LeadsViewid-%d">voir</a>', $r['id']);


                if (isset($_SESSION['admin']) and 'switch' == $_SESSION['admin'] and !empty($r['code_courtier'])) {
                    $qv = sprintf("SELECT `id` FROM `stats_leads_vendus` WHERE `code_courtier` LIKE '%s%%' AND (`email` = '%s' or `ident` = '%d') LIMIT 1;", $r['code_courtier'], $r['email'], $r['t_l_ident']);
                    #debug($qv);
                    $qv = mysql_query($qv, $db_rdc);
                    if ((bool)mysql_num_rows($qv)) {
                        $t_['f_name'] .= ' <strong style="color:red">v1</strong>';
                    }
                    is_resource($qv) and mysql_free_result($qv);
                    unset($qv);
                }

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
                            $t['nav_pagination'] .= sprintf('<a href="Leads%2$s">%1$d</a>', $_i, (count($_)?'?'.http_build_query($_):''));
                        }
                        else {
                            $t['nav_pagination'] .= sprintf('<a href="Leads?page=%1$d%2$s">%1$d</a>', $_i, (count($_)?'&amp;'.http_build_query($_):''));
                        }
                    }
                }
                unset($_i);
                $t['nav_pagination'] .= '</p>';
            }
            unset($_t);


            // redirect if no page requested
            (bool)$_page or (bool)count($_) or header('Refresh:120;url=Leads');
        }
        # else
        else {
            $t['no_results'] = ' <span class="info">Aucun résultat à afficher.</span>';

            // redirect
            (bool)count($_) or header('Refresh:60;url=Leads');
        }

        # optimize
        isset($q) and is_resource($q) and mysql_free_result($q);
        unset($q);
        isset($qp) and is_resource($qp) and mysql_free_result($qp);
        unset($qp);


        # tpl parse
        $_content .= $parser->parse('./tpl/leads.tpl', $t);
        unset($t);

        // clean up
        unset($_dropdown, $_);

endswitch;


// ~EOF~
