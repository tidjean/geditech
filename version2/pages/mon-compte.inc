<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


// include db settings
include_once (CMS_INC.'config.inc');


$_content .= '
			<div class="container">
				<h1>Mon dossier en ligne</h1>
			</div>';


// post requests
switch ($request->post('account')):

    case 'check_login':

        // prevent
        unset($_SESSION['my_account']);

        if (isset($db)) {
            $_email = $request->post('email', true);
            $_password = $request->post('password', true);

            !(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$_email) and $_email = null;
            !(bool)preg_match('/^[a-f0-9]{8}$/', (string )$_password) and $_password = null;

            if (!is_null($_email) and !is_null($_password)) {
                // fix
                $_password = strrev($_password);

                $q = mysql_query(sprintf("SELECT `id`, `email` FROM `demandeurs` WHERE `email` = '%s' AND `password` = '%s' AND `deleted` = 'no' LIMIT 1;", $_email, $_password));
                if ((bool)mysql_num_rows($q)) {
                    // set session
                    $_SESSION['my_account'] = $q = mysql_fetch_assoc($q);

                    // update
                    mysql_query(sprintf("UPDATE `demandeurs` SET `lostpass_on` = NULL, `logged_on` = NOW() WHERE `id` = '%d' LIMIT 1;", $q['id']), $db) or debug(mysql_error($db), true);
                }

                is_resource($q) and mysql_free_result($q);
                unset($q);
            }
            unset($_email, $_password);
        }

        if (isset($_SESSION['my_account'])) {
            $_content .= '
						<div class="container">
							<p class="info">Bienvenue !</p>
						</div>';

            // redirect
            #header('Location:'.$_route);
            header('Location:mon-formulaire.html');
        }
        else {
            $_content .= '
						<div class="container">
							<p class="info">Données incorrectes !</p>
						</div>';

            // redirect
            header('Refresh:30;url='.HTTP_AUTOFULL);
        }
        break;


    case 'reset_password':
        if (isset($db)) {
            $_email = $request->post('email', true);

            !(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$_email) and $_email = null;

            if (!is_null($_email)) {
                $q = mysql_query(sprintf("SELECT `id`, `email`, `password`, `fullname`, DATE(`lostpass_on`) < DATE(NOW()) as `accept` FROM `demandeurs` WHERE `email` = '%s' AND `deleted` = 'no' LIMIT 1;", $_email), $db);
                if ((bool)mysql_num_rows($q)) {

                    $q = mysql_fetch_assoc($q);
                    $q['password'] = uniqueID(null, 8);
                    $q['fullname'] = str_replace(':', ' ', $q['fullname']);

                    $_mail_body = "Bonjour !\n\nLe mot de passe ayant pour identifiant l'adresse mail {{email}} a été changé par : {{password}}\nPour accéder a ce compte veuillez vous rendre à cette adresse : {{http_autofull}}\n\nCordialement\n\nP.S. : Veuillez ne pas répondre à cet email car les messages reçus à cette adresse ne sont pas lus.";
                    $_mail_body = str_replace('{{email}}', $q['email'], $_mail_body);
                    $_mail_body = str_replace('{{password}}', $q['password'], $_mail_body);
                    $_mail_body = str_replace('{{http_autofull}}', HTTP_AUTOFULL, $_mail_body);
                    $_mail_body = nl2br($_mail_body);

                    $mail_p = new Mailer();
                    $mail_p->IsHTML(true);
                    $mail_p->SetFrom('noreply@geditech.com', 'GEDITECH'); // sender
                    $mail_p->AddTo($q['email'], $q['fullname']); // recipient
                    WGRSTUDIO and $mail_p->AddBCC(WGR_MAIL); // developer
                    $mail_p->setSubject('Identifiants de connexion'); // subject
                    $mail_p->MsgHTML($_mail_body); // body content
                    if ((is_null($q['accept']) or (bool)$q['accept']) and $mail_p->Send()) {
                        mysql_query(sprintf("UPDATE `demandeurs` SET `lostpass_on` = NOW(), `password` = '%s' WHERE `id` = '%d' LIMIT 1;", strrev($q['password']), $q['id']), $db) or debug(mysql_error($db), true);

                        $_content .= '
									<div class="container">
										<p class="info">Nouveau mot de passe envoyé avec succès !</p>
									</div>';
                    }
                    else {
                        $_content .= '
									<div class="container">
										<p class="info">#'.__line__.' Erreur pendant la reinitialisation du nouveau mot de passe ! Demande trop récente ou défaillance du système.</p>
									</div>';
                    }
                    unset($mail_p);

                    unset($_mail_body);

                    // redirect
                    header('Refresh:3;url='.HTTP_AUTOFULL);
                }
                else {
                    $_content .= '
								<div class="container">
									<p class="info">Aucun compte avec cette adresse !</p>
								</div>';
                }
                is_resource($q) and mysql_free_result($q);
                unset($q);
            }
            else {
                $_content .= '
							<div class="container">
								<p class="info">Adresse mail incorrecte !</p>
							</div>';
            }
            unset($_email);
        }
        break;

    default:
endswitch;


// check
if (!isset($_SESSION['my_account']) or !is_array($_SESSION['my_account'])) {
    return;
}
