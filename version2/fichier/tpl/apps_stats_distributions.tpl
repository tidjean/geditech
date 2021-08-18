<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
    <head>
        <base href="{{http_autofull}}" target="_self" />
        <title>Statistiques sur les leads distributiés aux courtiers en {{currently_month}} via script_courtier</title>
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
        <script src="javascript.js" type="text/javascript" charset="utf-8"></script>
        <link rel="stylesheet" type="text/css" href="apps_distributions.css" title="Styles CSS" media="all" charset="utf-8" />
    </head>
    <body>
        <div id="main">
            <table cellpadding="1" cellspacing="0" border="0" summary="table">
                <caption>Statistiques sur les leads distribués aux courtiers en {{currently_month}} via script_courtier</caption>
                <thead>
                    <tr>
                        <th class="side-left">{{href_prev_month}}</th>
                        {{ths}}<th rowspan="2">{{day}}<br />{{num}}</th>{{/ths}}
                        <th class="side-right" colspan="4">{{href_next_month}}</th>
                    </tr>
                    <tr>
                        <th>courtiers</th>
                        <th>immo</th>
                        <th>conso</th>
                        <th>total</th>
                        <th>montant</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td class="side-left">{{href_index}}</td>
                        {{tfs}}<td{{colspan}}>{{total_day}}</td>{{/tfs}}
                        <td class="side-right"><strong>{{total_proprietaires}}&nbsp;</strong></td>
                        <td class="side-right"><strong>{{total_locataires}}&nbsp;</strong></td>
                        <td class="side-right"><strong>{{total_month}}&nbsp;</strong></td>
                        <td class="side-right"><strong>{{montant_total}}</strong></td>
                    </tr>
                    <tr>
                        <td class="side-left">Gains journaliers</td>
                        {{tfg}}<td{{colspan}}>{{g_total_day}}</td>{{/tfg}}
                        <td class="side-right" colspan="4"></td>
                    </tr>
                </tfoot>
                <tbody>
                {{tbody}}
                    <tr align="center" title="{{c_idcli}}">
                        <td class="side-left"><span>{{c_login}}</span></td>
                        {{tbs}}<td{{colspan}}>{{c_csv}}{{c_total_day}}</td>{{/tbs}}
                        <td class="side-right">{{c_t_p}}</td>
                        <td class="side-right">{{c_t_l}}</td>
                        <td class="side-right"><strong>{{c_total_month}}&nbsp;</strong></td>
                        <td class="side-right"><strong>{{c_m_t}} &euro;</strong></td>
                    </tr>
                {{/tbody}}
                </tbody>
            </table>
            <a href="stats_leads.php" target="_blank">Voir aussi les stats des leads reçus</a>
            <a href="stats_ventes.php" target="_blank">Stats sur les ventes de chaque lead</a>
            <a href="leads_invendus.php" target="_blank">Voir aussi les leads invendus</a>
            <a href="stats_leads_affiche.php" target="_blank">Voir aussi les stats des leads reçus V2</a>
            <p>
                <strong>Bon à savoir !!!</strong>
                <br />
                La page s'actualise toutes les 30 minutes.
                <br />
                Tous les calculs sont faites sur le mois dernièr et le mois en cours, à partir des fichiers CSV se trouvant dans le dossier de chaque courtier.
                <br />
                La navigation peut être "lourde" uniquement sur l'affichage de mois en cours, car seuls les stats du jour se font en temps réel.
                <br />
                Dans la BD ce trouve le montant journaliér BRUT pour chaque courtier. S'il y as une réduction a faire en fin de mois, elle est calculée automatiquement uniquement pour l'affichage.
                <br />
                Le lien re-vérifier va effacer tous les stats du courtier séléctionnée pour l'année et le mois séléctionné. Cela affectera aussi les stats_vendus.
            </p>
        </div>
    </body>
</html>