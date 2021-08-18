<?xml version = "1.0"encoding = "utf-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
    <head>
        <base href="{{http_autofull}}" target="_self" />
        <title>Administration :: Témoignages</title>
        <meta name="robots" content="none" />
        <meta name="Language" content="fr" />
        <meta name="Author" content="GEDITECH" />
        <meta name="Expires" content="never" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
        <meta http-equiv="ImageToolbar" content="No" />
        <meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7" />
        <meta http-equiv="Content-Script-Type" content="text/javascript" />
        <meta http-equiv="Content-Style-Type" content="text/css" />
        <meta http-equiv="Content-Language" content="fr" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta http-equiv="Pragma" content="no-cache" />
        <!--script src="http://code.jquery.com/jquery-latest.js" type="text/javascript" charset="utf-8"></script-->
        <!--script src="../assets/jquery.tooltip.js" type="text/javascript" charset="utf-8"></script-->
        <!--script src="javascript.js" type="text/javascript" charset="utf-8"></script-->
        <link rel="stylesheet" type="text/css" href="apps_admin_temoignages.css" title="Styles CSS" media="all" charset="utf-8" />
    </head>
    <body>
        <div id="main">
            <h1>Gestion des témoignages</h1>
            {{href_actualizer}}
            <table cellpadding="0" cellspacing="0" border="0">
                <thead>
                    <tr align="center">
                        <th width="30">#</th>
                        <th width="180">Client</th>
                        <th width="160">Région / Courtier</th>
                        <th>Contenu</th>
                        <th width="60">Statut</th>
                        <th width="60">Désactivé</th>
                        <th width="70">Crée le</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td colspan="8">&nbsp;</td>
                    </tr>
                </tfoot>
                <tbody>
                {{tbody}}
                    <tr align="left">
                        <td align="right">{{id}}</td>
                        <td>{{fullname}}<br />{{email}}</td>
                        <td>{{region}}<br />{{courtier}}</td>
                        <td>{{contenu}}</td>
                        <td align="center">{{statut}}</td>
                        <td align="center">{{deactivated}}</td>
                        <td align="center">{{created_on}}</td>
                        <td align="right">{{actions}}</td>
                    </tr>
                {{/tbody}}
                </tbody>
            </table>
        </div>
    </body>
</html>