<?php

# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));


$_content .= '<br clear="all" style="line-height:9px" />
<h1>Contactez-nous</h1>';

if ($request->post('send')) {

  $ip = (getenv("HTTP_X_FORWARDED_FOR")?getenv("HTTP_X_FORWARDED_FOR"):getenv("REMOTE_ADDR")); //($ip tiens sur 1 seule ligne)
  if ($ip == "64.41.82.244") // c'est sûrement dû à un robot
  {
    echo "erreur de saisie du formulaire : adresse incorrecte <br /> Veuillez recommencer (fleche gauche) de votre navigateur !!!";
    exit();
  }
  #$_content .= '<br /><br />';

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
    //echo "t_token : ".$_POST['token']."<br>session_token : ".$_SESSION['contact_token'];

    if(isset($_SESSION['contact_token']) && $_POST['token']!=$_SESSION['contact_token']){
      echo "erreur token<br /> Vous êtes un robot!!!";
      exit();
    }

    // fix
    !(bool)preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string )$t['email']) and $t['email'] = 'email@domaine.tld';
    $t['email'] = strtolower($t['email']);

    // if valid email
    if ($t['email'] != 'email@domaine.tld') {

      #fix
      $t['firstname'] = strtolower($t['firstname']);
      $t['surname'] = strtolower($t['surname']);

      $_content .= '<p class="info"><br><br>Votre message à bien été envoyé. Nous allons le consulter très vite. Merci!<br><br></p>';

      // confirmation mail to admin
      //$_l = array();
      // $_l['firstname'] = $t['firstname'];
      // $_l['surname'] = $t['surname'];
      //  $_l['email'] = $t['email'];
      //   $_l['phone'] = $t['phone'];
      //    $_l['subject'] = $t['subject'];
      //    $_l['message'] = $t['message'];
      //    $_l['recieved_on'] = date('H:i:s d-m-Y');

      // mailer
      //  $mail_p = new Mailer();
      //  $mail_p->IsHTML();
      //  $mail_p->SetFrom('noreply@'.HOST_NAME, 'Site '.HOST_NAME); // expediteur
      //   $mail_p->AddTo('marcrenaudeaux@gmail.com', 'Marc RENAUDEAUX'); // destinataire
      //    WGRSTUDIO and $mail_p->AddBCC(WGR_MAIL);
      //   $mail_p->AddReplyTo($t['email'], fix_fullname($t['firstname'], $t['surname']));
      //    $mail_p->ConfirmReadingTo = $t['email'];
      //    $mail_p->MsgHTML(nl2br($parser->parse(CMS_TPL.'mail_body_new_message.tpl', $_l)));
      //    $mail_p->setSubject('Nouveau message du '.fix_fullname($t['firstname'], $t['surname']));
      //     HTTP_HOST == 'localhost' or $mail_p->Send();
      //     #$_content .= $mail_p->getLog();
      //      unset($mail_p, $_l);
      $message_arno= "email : ".$t['email']."\r\n";
      $message_arno.="ip : ".$ip."\r\n";
      $message_arno.="token : ".$t['token']."\r\n";
      $message_arno.=$t['message']."\r\n";
      $to_arno="dupebe.arnaud@gmail.com";
      $subject_arno = "contact";
      $headers_arno = 'From: contact@geditech.com' . "\r\n" .'Reply-To: noreply@geditech.com'. "\r\n" .'X-Mailer: PHP/' . phpversion();
      mail($to_arno, $subject_arno, $message_arno, $headers_arno);
    }
    else {
      $_content .= '<p class="info">Aucun message n\'as été généré ou envoyé. Remplissez <strong><ins>correctement</ins></strong> tous les champs. Merci!</p>';
    }
  }
  else {
    $_content .= '<p class="info">Aucun message n\'as été généré ou envoyé. Remplissez tous les champs. Merci!</p>';
  }
  unset($t);

  // redirect
  header('Refresh:4;url='.$_r['current_url']);
}
else {
  $token = md5( uniqid( microtime(), true ) );
  $_SESSION['contact_token']=$token;
  //print_r($_SESSION);
  $_content .= '
  <p>Pour avoir de plus amples informations ou toute autre demande, vous pouvez nous contacter via le formulaire ci-dessous .</p>

  <form action="{{current_url}}" method="post" target="_self" enctype="application/x-www-form-urlencoded" name="form_contact" id="form_contact" accept-charset="utf-8">

  <input type="hidden" name="token" value="'.$token.'"/>
  <img src="assets/images/contact.png" alt="Contact" />
  <table cellpadding="0" cellspacing="0" summary="table">
  <tr>
  <td><span>Votre nom :</span></td>
  <td>'.$forms->text('firstname', false, true, null, null, 30).'</td>
  </tr>
  <tr>
  <td><span>Votre prénom :</span></td>
  <td>'.$forms->text('surname', false, true, null, null, 30).'</td>
  </tr>
  <tr>
  <td><span>E-mail :</span></td>
  <td>'.$forms->text('email', false, true, null, null, 100).'</td>
  </tr>
  <tr>
  <td><span>Numéro de téléphone :</span></td>
  <td>'.$forms->text('phone', false, true, null, null, 10, array('onkeypress' => 'javascript:isNumberKey(event)')).'</td>
  </tr>
  <tr>
  <td><span>Objet du message :</span></td>
  <td>'.$forms->text('subject', false, true, null, null, 30).'</td>
  </tr>
  <tr>
  <td><span>Message :</span></td>
  <td>'.$forms->textarea('message', null, true, null, null, array('rows' => 10)).'</td>
  </tr>
  <tr>
  <td colspan="2"><p style="float:right"><input type="submit" name="send" value="Envoyer" /></p></td>
  </tr>
  </table>
  </form>
  ';
}

return $_content;
