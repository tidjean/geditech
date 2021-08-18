<?xml version = "1.0"encoding = "utf-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
    <head>
        <base href="{{http_autofull}}" target="_self" />
        <title>Leads invendus hier</title>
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
        <script src="http://code.jquery.com/jquery-latest.js" type="text/javascript" charset="utf-8"></script>
        <script src="../assets/jquery.tooltip.js" type="text/javascript" charset="utf-8"></script>
        <script src="javascript.js" type="text/javascript" charset="utf-8"></script>
        <link rel="stylesheet" type="text/css" href="apps_invendus.css" title="Styles CSS" media="all" charset="utf-8" />
    </head>
    <body>
        <div id="main">
            <form action="{{href_action}}" method="post" target="_self" enctype="application/x-www-form-urlencoded">
                <table cellpadding="1" cellspacing="0" border="0" summary="table">
                    <caption>Les leads invendus pour {{currently_date}}</caption>
                    <thead>
                        <tr>
                            <th class="side-left">{{href_prev_date}}</th>
                            <th width="20">ident</th>
                            <th width="150">email</th>
                            <th>num</th>
                            <th width="60">date</th>
                            <th>données brutes</th>
                            <th width="80">dateDistribution</th>
                            <th class="side-right">{{href_next_date}}</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <td class="side-left">{{href_index}}</td>
                            <td colspan="7">{{text_no_results}}{{input_submit}}</td>
                        </tr>
                    </tfoot>
                    <tbody>
                    {{tbody}}
                        <tr align="center">
                            <td align="right"></td>
                            <td>{{ident}}</td>
                            <td align="left">{{email}}</td>
                            <td align="left">{{num}}</td>
                            <td>{{date}}</td>
                            <td>{{preview}}</td>
                            <td>{{dateDistribution}}</td>
                            <td>{{input_checkbox}}</td>
                        </tr>
                    {{/tbody}}
                    </tbody>
                </table>
                <a href="stats_leads.php">Voir aussi les stats des leads reçus</a>
                <a href="stats_distributions.php">Voir aussi les stats des distributions</a>
                <a href="stats_ventes.php">Voir aussi les stats des leads vendus</a>
                <p>
                    <strong>Bon à savoir !!!</strong>
                    <br />
                    La navigation peut être faite sur les 7 dernières jours.
                    <br />
                    Un lead qui va être relancé pour aujourd'hui veux dire un lead qui aura les champs : `date` = 'date de jour', `sDistribution` = '', `dateDistribution` = ''.
                </p>
            </form>
        </div>
    </body>
</html>