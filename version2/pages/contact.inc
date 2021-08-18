<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));



if ($request->post('send')) {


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
        // fix
        !(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$t['email']) and $t['email'] = 'email@domaine.tld';
        $t['email'] = strtolower($t['email']);

        // if valid email
        if ($t['email'] != 'email@domaine.tld') {

            #fix
            $t['firstname'] = strtolower($t['firstname']);
            $t['surname'] = strtolower($t['surname']);

            $_content .= '
			<div class="container">
			<p class="info">Votre message à bien été envoyé. Nous allons le consulter très vite. Merci!</p>
			</div>';

            // confirmation mail to admin
            $_l = array();
            $_l['firstname'] = $t['firstname'];
            $_l['surname'] = $t['surname'];
            $_l['email'] = $t['email'];
            $_l['phone'] = $t['phone'];
            $_l['subject'] = $t['subject'];
            $_l['message'] = $t['message'];
            $_l['recieved_on'] = date('H:i:s d-m-Y');

            // mailer
            $mail_p = new Mailer();
            $mail_p->IsHTML();
            $mail_p->SetFrom('noreply@'.HOST_NAME, 'Site '.HOST_NAME); // expediteur
            $mail_p->AddTo('marcrenaudeaux@gmail.com', 'Marc RENAUDEAUX'); // destinataire
            WGRSTUDIO and $mail_p->AddBCC(WGR_MAIL);
            $mail_p->AddReplyTo($t['email'], fix_fullname($t['firstname'], $t['surname']));
            $mail_p->ConfirmReadingTo = $t['email'];
            $mail_p->MsgHTML(nl2br($parser->parse(CMS_TPL.'mail_body_new_message.tpl', $_l)));
            $mail_p->setSubject('Nouveau message du '.fix_fullname($t['firstname'], $t['surname']));
            HTTP_HOST == 'localhost' or $mail_p->Send();
            #$_content .= $mail_p->getLog();
            unset($mail_p, $_l);
        }
        else {
            $_content .= '
			<div class="container">
			<p class="info">Aucun message n\'as été généré ou envoyé. Remplissez <strong><ins>correctement</ins></strong> tous les champs. Merci!</p>
			</div>';
        }
    }
    else {
        $_content .= '
		<div class="container">
		<p class="info">Aucun message n\'as été généré ou envoyé. Remplissez tous les champs. Merci!</p>
		</div>';
    }
    unset($t);

    // redirect
    header('Refresh:4;url='.$_r['current_url']);
}
else {

    $_content .= '
<section>

    <div class="container">
        <h1 class="titre">Contactez-nous</h1>
        <p class="text-center">Pour avoir de plus amples informations ou toute autre demande, vous pouvez nous contacter via le formulaire ci-dessous.</p>
        <form id="form" class="form-horizontal" action="{{current_url}}" method="post" target="_self" enctype="application/x-www-form-urlencoded" name="form_contact" id="form_contact" accept-charset="utf-8">
            <fieldset>
                <!-- Nom-->
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="firstname">Votre nom : </label>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="firstname" name="form,firstname" type="text" class="form-control input-md" >
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="surname">Votre prénom : </label>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="surname" name="form,surname" type="text" class="form-control input-md" >
                        </div>
                    </div>
                </div>
                <!-- E-mail-->
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="email">E-mail : </label>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                            <input id="email" name="form,email" type="email" class="form-control input-md" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$" >
                        </div>
                    </div>
                </div>

                <!-- Telephone-->
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="phone">Numéro de téléphone :</label>
                    <div class="col-sm-4">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                            <input id="telephone" name="form,phone" type="phone" class="form-control input-md" pattern="^((\+\d{1,3}(-| )?\(?\d\)?(-| )?\d{1,5})|(\(?\d{2,6}\)?))(-| )?(\d{3,4})(-| )?(\d{4})(( x| ext)\d{1,5}){0,1}$" >
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="subject">Objet du message : </label>
                    <div class="col-sm-6">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-font fa-fw"></i></span>
                            <input id="subject" name="form,subject" type="text" class="form-control input-md" >
                        </div>
                    </div>
                </div>
                <div id="commentaire" class=" form-group">
                    <label class="col-sm-3 control-label" for="message">Eléments pouvant compléter votre demande :</label>
                    <div class="text-center col-sm-6">
                        <textarea class="form-control" id="message" name="form,message"></textarea>
                    </div>
                </div>

                <!-- End coordonnées -->
            </fieldset>
            <div class="text-center">
                <input type="submit" class="waves-effect waves-button waves-light waves-float" name="send" value="Envoyer">
            </div>
        </form>
    </div>
</section>
';
}

return $_content;

