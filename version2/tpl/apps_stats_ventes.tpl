<?xml version = "1.0"encoding = "utf-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
    <head>
        <base href="{{http_autofull}}" target="_self" />
        <title>Statistiques sur les leads vendus les 3 dernières jours</title>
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
        <link rel="stylesheet" type="text/css" href="apps_ventes.css" title="Styles CSS" media="all" charset="utf-8" />
    </head>
    <body>
        <div id="main">
            <h1>Statistiques sur les leads vendus sur les 3 dernières jours.</h1>
            {{href_actualizer}}
			{{valueday}}
            {{leads}}
			 <a name="ident{{ident}}"></a>
                <table cellpadding="0" cellspacing="0" border="0">
                    <thead>
                        <tr align="right">
                            <th width="50">#{{ident}}</th>
                            <th align="left" width="200">{{email}}</th>
                            <th align="left" width="40">{{type}}</th>
                            <th align="left" width="150">BD : {{preview}}</th>
                            <th align="left">provenance : {{num}}</th>
                            <th align="left" width="130">enregistré le : {{date}}</th>
                            <th align="left" width="220">passage CRON : {{dateDistribution}}</th>
                            <th width="80">{{total_ventes}} ventes</th>
                            <th width="100"><strong>Valeur : {{montant_total}} &euro;</strong></th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <td colspan="9">
								{{result}}
								{{modifier}}
                                {{href_duplicate_lead}}
								{{href_creditimmo}}
								{{href_central_finance}}
								{{href_panoranet}}
								{{href_bdc_conso}}
                                {{href_sale_devisprox}}
                                {{href_sale_placedesleads}}
                                {{href_sale_journet}}
                                {{href_sale_maxihome}}
                                {{href_sale_horizoncons55}}
                                {{href_sale_impact1}}
                                {{href_sale_prosante}}
                                {{href_sale_tousnoscredits5}}
                                {{href_sale_nouvodepart2}}
                                {{href_sale_nouvodepart}}
                                {{href_sale_123credit}}	
								{{href_sale_hubert}}
								{{href_sale_lasolutionavoscredits}}
								{{href_sale_MJM}}
								{{href_sale_bcfinance}}
								{{href_sale_creditimmo}}

                                {{href_sale_platinium}}
                            </td>
                        </tr>
                    </tfoot>
                    <tbody>
                    {{tbody}}
                        <tr align="right"{{style_color_red}}>
                            <td>{{id}}</td>
                            <td align="left">{{code_courtier}}</td>
                            <td align="left" colspan="5">{{requete}}{{info}}</td>
                            <td>{{vendu_le}}{{transmis_le}}</td>
                            <td><strong>{{prix}}</strong></td>
                        </tr>
                    {{/tbody}}
                    </tbody>
                </table>
            {{/leads}}

            <br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
        </div>
    </body>
</html>