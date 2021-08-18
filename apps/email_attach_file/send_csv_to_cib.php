<?php
define('INDEX', pathinfo(__file__, PATHINFO_BASENAME));
$dirname=dirname(__FILE__);
$dirname_include=dirname(dirname(dirname(__FILE__)));
//include($dirname_include.'/inc/connexion.inc.php');
//include($dirname_include.'/inc/lib.mailer.inc');
$email_to_send='indicateur@cibfinance.fr';
//$email_to_send='dupebe.arnaud@gmail.com';
//echo $email_to_send."<br>";
$mail= new Mailer();
$mail->SetFrom('contact@geditech.com', 'Geditech'); // sender
$mail->AddTo($email_to_send); // recipient
$mail->AddBCC('marcrenaudeaux@gmail.com');
$datetime = new DateTime();
$hour=date('G');
//echo $hour."<br>";
if ($hour>=15){
	$version=2;
}
else if ($hour<7){
	$datetime = new DateTime('yesterday');
	$version=2;
}
else{
	$version=1;
}
$date=$datetime->format('Y_m_d');
$file_date=$date."_".$version;
$subject="Leads geditech du $file_date";
//echo $subject."<br>";
$mail->setSubject($subject); // subject
$file_name=$dirname."/geditech_".$file_date.".csv";
//echo $file_name."<br>";
if (file_exists($file_name)){
	$mail->Body= "fichier csv en piece jointe";
	$mail->AddAttachment($file_name);
	if ($mail->Send()){
		$datetime = new DateTime();
		$date=$datetime->format('Y_m_d_H_i_s');
		$file_new_name=$dirname."/geditech_".$file_date.".csv_old_".$date;
		//echo $file_new_name."<br>";
		rename($file_name,$file_new_name);
	}
	else{
		echo "Mailer Error: " . $mail->ErrorInfo;
	}
}
else echo $file_name." n existe pas<br>";
?>
