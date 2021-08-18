<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
    <head>
        <title></title>
        <meta name="robots" content="none" />
        <meta name="Language" content="fr" />
        <meta http-equiv="ImageToolbar" content="No" />
        <meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7" />
        <meta http-equiv="Content-Script-Type" content="text/javascript" />
        <meta http-equiv="Content-Style-Type" content="text/css" />
        <meta http-equiv="Content-Language" content="fr" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta http-equiv="Pragma" content="no-cache" />
    </head>
    <body style="text-align:center">
        <div>
<center>








<?php

if (isset($_GET['email']) and !empty($_GET['email']) and (bool)filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)) {
    print sprintf('<br /><font size="2">Conformément à l\'article 34 de la loi n°78-17 du 6 janvier 1978 relative à l\'informatique, aux fichiers et aux libertés, vous disposez d\'un droit d\'accès et de modification aux informations vous concernant. Si vous ne souhaitez plus recevoir de messages <a href="http://%s/stop-199a0bea?email=%s" target="_blank"><strong>cliquez ici</strong></a></font>', $_SERVER['HTTP_HOST'], $_GET['email']);
}

?>
</center>
        </div>
    </body>
</html>