<?php

// start php
ob_start();


// The default index file
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));

// includes
include_once ('../inc/initializing.inc');
include_once ('../inc/functions.inc');
include_once ('../inc/lib.parser.inc');
include_once ('../inc/lib.forms.inc');
include_once ('../inc/lib.sessions.inc');
include_once ('../inc/lib.requests.inc');
include_once ('../inc/lib.mailer.inc');


// HTML URI constants
define('HTTP_HOST', env('HTTP_HOST'));
define('HTTP_PROTOCOL', 'http'.(env('HTTPS')?'s':'').'://');
define('HTTP_ROOT', dirname(htmlentities(env('PHP_SELF'), ENT_QUOTES)).'/');

// include constants
include_once ('../inc/http.inc');

// Classes
$request = new Requests();
$parser = new Parser;
$forms = new Forms;

// start session
$session = new Sessions;
$session->start();

// connect to db
# geditech
include_once ('../inc/config.inc');
# rachatdecredit.org
include_once ('./inc/db_rachatdecredit.org.inc');

// translation
include_once ('./inc/translations.inc');


// ini
$t_i = array();
# sql
$q = mysql_query("SELECT `key`, `value` FROM `sc_settings` ORDER BY `key`", $db) or debug('#'.__line__.' '.mysql_error($db), true);
# if results
if ((bool)mysql_num_rows($q)) {
    // process
    while ($t = mysql_fetch_assoc($q)) {
        $t_i[$t['key']] = $t['value'];
    }
    unset($t);
}
# optimize
is_resource($q) and mysql_free_result($q);
unset($q);
#debug($t_i);

// html
$html = array();
$html['http_autofull'] = HTTP_AUTOFULL;
$html['html_assets'] = './assets/';
$html['page_title'] = ($t_i['software_name'] != '')?$t_i['software_name']:'script_courtier v2';
$html['content'] = '';


// check app
$_route = split_route($request->get(':route'));
#debug($_route);

// logout
if ($request->get('do') == 'logout') {
    // if admin or courtier session
    if (isset($_SESSION['admin']) or isset($_SESSION['courtier'])) {
        $t = '';
        // admin
        if (isset($_SESSION['admin'])) {
            # check if "switch"
            if ($_SESSION['admin'] === 'switch') {
                $_SESSION['admin'] = true;
                $t = 'Courtiers';
            }
            else {
                unset($_SESSION['admin']);
            }
        }
        #debug($_SESSION, true);
        // courtier
        unset($_SESSION['courtier']);

        // redirect
        header('Location:'.HTTP_AUTOFULL.$t);

        unset($t);
    }
    else {
        // redirect
        exit(header('Refresh:3;url='.HTTP_AUTOFULL, true, 404));
        #exit(header('Status : 404 Not Found').header('HTTP/1.1 404 Not Found'));
    }
}


// if courtier
if (isset($_SESSION['courtier'])) {

    // verify
    $q = mysql_query(sprintf("SELECT * FROM `sc_courtiers` WHERE `uuid` = '%s' AND `deleted` = 'no' LIMIT 1;", $_SESSION['courtier']['uuid']), $db) or debug('#'.__line__.' '.mysql_error($db), true);
    if ((bool)mysql_num_rows($q)) {
        // set session
        $_SESSION['courtier'] = $q = mysql_fetch_assoc($q);

        // update
        (isset($_SESSION['admin']) and $_SESSION['admin'] == 'switch') //
          //  or WGRSTUDIO //
            or mysql_query(sprintf("UPDATE `sc_courtiers` SET `lostpass_on` = NULL, `logged_on` = NOW(), `counter_mail_cron_alert` = '0' WHERE `id` = '%d' LIMIT 1;", $q['id']), $db) //
            or debug('#'.__line__.' '.mysql_error($db), true);
    }
    else {
        // redirect
        exit(header('Location:'.HTTP_AUTOFULL, true, 404));
    }
    // optimize
    isset($q) and is_resource($q) and mysql_free_result($q);
    unset($q);


    // content
    $_content = '';

    // route
    !is_null($_route['app']) or $_route['app'] = 'index';
    if (file_exists('./apps/courtier/'.$_route['app'].'.inc')) {
        include_once ('./apps/courtier/'.$_route['app'].'.inc');
        $_content == '' and $_content = 'En cours de développement.';
    }
    else {
        $_content = 'underconstruction';
        #exit('#'.__line__.' Unknow application.');
    }

    // h
    $h = array();
    $h['username'] = $_SESSION['courtier']['fullname'];
    $h['content'] = $_content;


    // html content
    #$html['content'] .= '<pre>'.print_r($_SESSION['courtier'], true).'</pre>';


    // html content
    $html['content'] .= $parser->parse('./tpl/courtier.tpl', $h);
    unset($h);
}

// if admin
elseif (isset($_SESSION['admin'])) {

    // content
    $_content = '';

    // route
    !is_null($_route['app']) or $_route['app'] = 'index';
    if (file_exists('./apps/admin/'.$_route['app'].'.inc')) {
        include_once ('./apps/admin/'.$_route['app'].'.inc');
        $_content == '' and $_content = 'En cours de développement.';
    }
    else {
        $_content = 'underconstruction';
        #exit('#'.__line__.' Unknow application.');
    }


    // h
    $h = array();
    $h['username'] = $t_i['fullname_admin'];
    $h['content'] = $_content;


    // html content
    $html['content'] .= $parser->parse('./tpl/admin.tpl', $h);
    unset($h);
}

// if idle
elseif (!empty($_route['app'])) {
    // redirect
    header('Location:'.HTTP_AUTOFULL);
}

// else
else {

    // html form
    $html['content'] .= $parser->parse('./tpl/forms_account.tpl', array());

    // post requests
    switch ($request->post('account')):

        case 'check_login':

            // prevent
            unset($_SESSION['courtier']);

            if (isset($db)) {
                $_username = $request->post('username', true);
                $_password = $request->post('password', true);

                #!(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$_username) and $_username = null;
                #!(bool)preg_match('/^[a-f0-9]{8}$/', (string )$_password) and $_password = null;

                if (!is_null($_username) and !is_null($_password)) {

                    // fix
                    $_password = strrev($_password);

                    $q = mysql_query(sprintf("SELECT * FROM `sc_courtiers` WHERE `username` = '%s' AND `password` = '%s' AND `deactivated` != 'yes' AND `deleted` = 'no' LIMIT 1;", $_username, $_password), $db) or debug('#'.__line__.' '.mysql_error($db), true);
                    if ((bool)mysql_num_rows($q)) {
                        // set session
                        $_SESSION['courtier'] = $q = mysql_fetch_assoc($q);

                        // update
                        WGRSTUDIO or mysql_query(sprintf("UPDATE `sc_courtiers` SET `lostpass_on` = NULL, `logged_on` = NOW(), `counter_mail_cron_alert` = '0' WHERE `id` = '%d' LIMIT 1;", $q['id']), $db) or debug('#'.__line__.' '.mysql_error($db), true);
                    }

                    isset($q) and is_resource($q) and mysql_free_result($q);
                    unset($q);


                    if (!isset($_SESSION['courtier'])) {
                        $_username === $t_i['admin_username'] and $_password === $t_i['admin_password'] and $_SESSION['admin'] = true;
                    }

                }
                unset($_username, $_password);
            }

            // tasks
            include_once ('./inc/db_tasks.inc');


            if (isset($_SESSION['courtier'])) {
                $html['content'] .= '<p class="info">Bienvenue '.$_SESSION['courtier']['fullname'].'!</p>';

                // redirect
                header('Location:'.HTTP_AUTOFULL);
            }
            elseif (isset($_SESSION['admin'])) {
                $html['content'] .= '<p class="info">Bonjour chef !</p>';

                // redirect
                header('Location:'.HTTP_AUTOFULL);
            }
            else {
                $html['content'] .= '<p class="info">Données incorrectes !</p>';

                // redirect
                header('Refresh:30;url='.HTTP_AUTOFULL);
            }
            break;


        case 'reset_password':
            if (isset($db)) {
                $_email = $request->post('email', true);

                !(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$_email) and $_email = null;

                if (!is_null($_email)) {
                    // check if courtier
                    # query string
                    $q = sprintf("SELECT `id`, `username`, `password`, `fullname`, `email`, DATE(`lostpass_on`) < DATE(NOW()) as `accept` FROM `sc_courtiers` WHERE `email` = '%s' AND `deleted` = 'no' LIMIT 1;", $_email);
                    # run query
                    $q = mysql_query($q, $db) or debug('#'.__line__.' '.mysql_error($db), true);
                    # if results
                    if ((bool)mysql_num_rows($q)) {
                        # fetch
                        $q = mysql_fetch_assoc($q);
                        # fix
                        $q['password'] = uniqueID(null, 8);

                        // prepare mail
                        $_mail_body = "Bonjour !\n\nLe mot de passe ayant comme identifiant {{username}} a été changé par : {{password}}\nPour accéder a ce compte veuillez vous rendre à cette adresse : {{http_autofull}}\n\nCordialement\n\nP.S. : Veuillez ne pas répondre à cet email car les messages reçus à cette adresse ne sont pas lus.";
                        $_mail_body = str_replace('{{username}}', $q['username'], $_mail_body);
                        $_mail_body = str_replace('{{password}}', $q['password'], $_mail_body);
                        $_mail_body = str_replace('{{http_autofull}}', HTTP_AUTOFULL, $_mail_body);
                        $_mail_body = nl2br($_mail_body);

                        $mail_p = new Mailer();
                        $mail_p->IsHTML(true);
                        $mail_p->SetFrom($t_i['mail_account'], 'GEDITECH'); // sender
                        $mail_p->AddTo($q['email'], $q['fullname']); // recipient
                        WGRSTUDIO and $mail_p->AddBCC(WGR_MAIL); // developer
                        $mail_p->setSubject('Perte identifiants de connexion'); // subject
                        $mail_p->MsgHTML($_mail_body); // body content
                        if ((is_null($q['accept']) or (bool)$q['accept']) and $mail_p->Send()) {
                            mysql_query(sprintf("UPDATE `sc_courtiers` SET `lostpass_on` = NOW(), `password` = '%s' WHERE `id` = '%d' LIMIT 1;", strrev($q['password']), $q['id']), $db) or debug('#'.__line__.' '.mysql_error($db), true);

                            $html['content'] .= '<p class="info">Nouveau mot de passe envoyé avec succès !</p>';
                        }
                        else {
                            $html['content'] .= '<p class="info">#'.__line__.' Erreur pendant la reinitialisation du nouveau mot de passe ! Demande trop récente ou défaillance du système.</p>';
                        }
                        unset($mail_p);

                        unset($_mail_body);

                        // redirect
                        header('Refresh:3;url='.HTTP_AUTOFULL);
                    }
                    // check if admin
                    elseif (!empty($t_i['mail_admin']) and $t_i['mail_admin'] === $_email) {

                        // prepare mail
                        $_mail_body = "Bonjour !\n\nLe mot de passe ayant comme identifiant {{username}} est {{password}}\nLien de connection : {{http_autofull}}\n\nCordialement\n\nP.S. : Veuillez ne pas répondre à cet email car les messages reçus à cette adresse ne sont pas lus.";
                        $_mail_body = str_replace('{{username}}', $t_i['admin_username'], $_mail_body);
                        $_mail_body = str_replace('{{password}}', strrev($t_i['admin_password']), $_mail_body);
                        $_mail_body = str_replace('{{http_autofull}}', HTTP_AUTOFULL, $_mail_body);
                        $_mail_body = nl2br($_mail_body);

                        $mail_p = new Mailer();
                        $mail_p->IsHTML(true);
                        $mail_p->SetFrom($t_i['mail_account'], 'GEDITECH'); // sender
                        if (WGRSTUDIO) {
                            $mail_p->AddTo(WGRMAIL, 'WGR Studio'); // recipient
                        }
                        else {
                            $mail_p->AddTo($t_i['mail_admin'], $t_i['fullname_admin']); // recipient
                            $mail_p->AddCC($t_i['mail_developpeur'], $t_i['fullname_developpeur']); // developer
                            WGRSTUDIO and $mail_p->AddBCC(WGR_MAIL); // wgrstudio
                        }
                        $mail_p->setSubject('Identifiants de connexion'); // subject
                        $mail_p->MsgHTML($_mail_body); // body content
                        if ($mail_p->Send()) {
                            $html['content'] .= '<p class="info">Mot de passe envoyé avec succès !</p>';
                        }
                        else {
                            $html['content'] .= '<p class="info">#'.__line__.' Erreur pendant la reinitialisation du nouveau mot de passe ! Défaillance du système.</p>';
                        }
                        unset($mail_p);

                        unset($_mail_body);

                        // redirect
                        header('Refresh:3;url='.HTTP_AUTOFULL);
                    }
                    // else nobody
                    else {
                        $html['content'] .= '<p class="info">Aucun compte correspondant aux données saisies !</p>';
                    }
                    # optimize
                    isset($q) and is_resource($q) and mysql_free_result($q);
                    unset($q);
                }
                else {
                    $html['content'] .= '<p class="info">Adresse mail incorrecte !</p>';
                }
                unset($_email);
            }
            break;

        default:
    endswitch;
}


// parse
print $parser->parse('./tpl/html.tpl', $html);
unset($html);

// cleanup session
$session->__destruct();

// unload classes
unset($session, $request, $parser);


// close db
# rachatdecredit.org
isset($db_rdc) and mysql_ping($db_rdc) and mysql_close($db_rdc);
unset($db_rdc);
# geditech
isset($db) and mysql_ping($db) and mysql_close($db);
unset($db);


// clean up
unset($_route);
unset($t_i);


// end php
ob_end_flush();


// -EOF-
