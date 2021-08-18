<?php
function create_emailing_mirror_file($body,$uuid,$base){
	$txt="<?php"."\n";
	$txt.="include ('./inc/parse_url_to_uuid.php');"."\n";
	$txt.="\$uuid=uuid();"."\n";
	$txt.="\$stop='';"."\n";
	$txt.="\$_GET['email']=urldecode(\$_GET['email']);"."\n";
	$txt.="if (isset(\$_GET['email']) and !empty(\$_GET['email']) and (bool)filter_var(\$_GET['email'], FILTER_VALIDATE_EMAIL)) {"."\n";
	$txt.="\$stop=sprintf('<br /><font size=\"2\">Conformément à l\'article 34 de la loi n°78-17 du 6 janvier 1978 relative à l\'informatique, aux fichiers et aux libertés, vous disposez d\'un droit d\'accès et de modification aux informations vous concernant. Si vous ne souhaitez plus recevoir de messages <a href=\"http://%s/stop-%s?email=%s\" target=\"_blank\"><strong>cliquez ici</strong></a></font>', \$_SERVER['HTTP_HOST'], \$uuid ,\$_GET['email']);"."\n";
	$txt.="}"."\n";
	$txt.="?>"."\n";
	$txt.="<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">"."\n";
	$txt.="<html xmlns=\"http://www.w3.org/1999/xhtml\" lang=\"fr\" xml:lang=\"fr\" dir=\"ltr\">"."\n";
	$txt.="<head>"."\n";
	$txt.="<title></title>"."\n";
	$txt.="<meta name=\"robots\" content=\"none\" />"."\n";
	$txt.="<meta name=\"Language\" content=\"fr\" />"."\n";
	$txt.="<meta http-equiv=\"ImageToolbar\" content=\"No\" />"."\n";
	$txt.="<meta http-equiv=\"X-UA-Compatible\" content=\"IE=EmulateIE7\" />"."\n";
	$txt.="<meta http-equiv=\"Content-Script-Type\" content=\"text/javascript\" />"."\n";
	$txt.="<meta http-equiv=\"Content-Style-Type\" content=\"text/css\" />"."\n";
	$txt.="<meta http-equiv=\"Content-Language\" content=\"fr\" />"."\n";
	$txt.="<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\" />"."\n";
	$txt.="<meta http-equiv=\"Pragma\" content=\"no-cache\" />"."\n";
	$txt.="</head>"."\n";
	$txt.="<body style=\"text-align:center\">"."\n";
	$txt.="<div>"."\n";
	$txt.="<center>"."\n";
	$txt.=$body;
	$txt.="<?php echo \$stop; ?>"."\n";
	$txt.="</center>"."\n";
	$txt.="</div>"."\n";
	$txt.="</body>"."\n";
	$txt.="</html>"."\n";
	file_put_contents($base."/emailingv3/emailing-mirror-".$uuid.".php", $txt);
}
?>