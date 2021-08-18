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
            if (isset($t['admin_password'])) {
                if (empty($t['admin_password'])) {
                    unset($t['admin_password']);
                }
                else {
                    strlen($t['admin_password']) != 8 and $t['admin_password'] = uniqueID(null, 8);
                    $t['admin_password'] = strrev($t['admin_password']);
                }
            }
            empty($t['admin_username']) and $t['admin_username'] = 'admin';
            empty($t['run_loop']) and $t['run_loop'] = '300';


            foreach ($t as $a => $b) {
                # optimize
                if (isset($t_i[$a]) and $t_i[$a] == $b) {
                    continue;
                }
                # prepare query string
                $q = sprintf("UPDATE `sc_settings` SET `value` = '%s' WHERE `key` = '%s' LIMIT 1;", helper_mysql_real_escape_string($b, $db), $a);
                #debug($q);
                # run query
                mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                unset($q);
            }
            unset($a, $b);
        }
        unset($t);
        header('Location:Settings');
        break;


        // default
    default:
        # query string
        $q = "SELECT `key`, `form`, `field`, `select_options`, `translate`, IF(`key` = 'datetime_last_cron', DATE_FORMAT(`value`, '%Y-%m-%d %H:%i:%s'), `value`) as `value` FROM `sc_settings` WHERE `form` != 'no' AND `key` NOT LIKE '%developpeur%'";
        WGRSTUDIO and $q = "SELECT `key`, `form`, `field`, `select_options`, `translate`, IF(`key` = 'datetime_last_cron', DATE_FORMAT(`value`, '%Y-%m-%d %H:%i:%s'), `value`) as `value` FROM `sc_settings`";

        # run sql
        $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);
        # if results
        if ((bool)mysql_num_rows($q)) {
            # reset output
            $t = array();
            $t['caption'] = "configuration logiciel";
            # while
            while ($t_ = mysql_fetch_assoc($q)) {
                # fix
                $t_['key'] == 'admin_password' and $t_['value'] = strrev($t_['value']);
                $t_field = $t_['value'];

                // get form type
                if ($t_['form'] == 'edit' or (WGRSTUDIO and $t_['form'] != 'no')) {
                    // create field
                    switch ($t_['field']):
                        case 'textarea':
                            $t_field = $forms->textarea($t_['key'], $t_['value']);
                            break;
                        case 'select':
                            $t_field = $forms->select($t_['key'], explode('|', $t_['select_options']), $t_['value'], $t_['translate']);
                            break;
                        case 'text':
                            $t_field = $forms->text($t_['key'], $t_['value']);
                            break;
                    endswitch;
                }

                # row
                $t['tbody'][] = array( //
                    'label' => t($t_['key']), //
                    'field' => $t_field, //
                    'aide' => '', //
                    );

                # clean up
                unset($t_field);
            }
            unset($t_);

            $_content .= $forms->openForm('SettingsSave');
            $_content .= $parser->parse('./tpl/settings.tpl', $t);
            $_content .= $forms->closeForm();
            unset($t);
        }
        # optimize
        isset($q) and is_resource($q) and mysql_free_result($q);
        unset($q);
endswitch;


// ~EOF~
