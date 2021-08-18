<?php
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
$base = dirname(dirname(__FILE__));
require_once ($base.'/emailingv3/inc/lib.mailer.inc');

//$t_u['email']='dupebe.arnaud@gmail.com';
$t_u['email']='bartmn33@htmail.fr';

$t_c['from']='email@geditech.com';
$t_c['from_name']='geditech';
$t_c['subject']='hello world';
//$t_c['confirm_reading_to']='email@geditech.com';
$t_c['reply_to']='email@geditech.com';
$mail_body='<html><body>
test email view
<div style="width:0px;height:0px;">
<img src="http://www.geditech.com/test/email_view.php?campaign=test&uuid=345678" alt="ouvert"  HEIGHT="0" WIDTH="0" />
</div>
</body></html>';
$t_c['alt']='bonjour monde';

$t_u['fullname']='arno';
$mail_p = new Mailer();
$mail_p->IsHTML(true);
// basic
$mail_p->SetFrom($t_c['from'], $t_c['from_name']); // sender
$mail_p->AddTo($t_u['email'], $t_u['fullname']); // recipient
$mail_p->setSubject($t_c['subject']); // subject
$mail_p->MsgHTML($mail_body); // body content
unset($mail_body);
// optional
!empty($t_c['reply_to']) and $mail_p->AddReplyTo($t_c['reply_to']); // reply_to
!empty($t_c['confirm_reading_to']) and $mail_p->ConfirmReadingTo = $t_c['confirm_reading_to']; // confirm_reading_to
!empty($t_c['alt']) and $mail_p->AltBody = $t_c['alt']; // alt
// send
if ($mail_p->Send()){
	echo 'mail send to : '.$t_u['email'];
}
else {
	$log=$mail_p->getLog();
	print $log;
}
?>