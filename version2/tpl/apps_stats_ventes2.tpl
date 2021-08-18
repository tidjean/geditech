<?xml version = "1.0"encoding = "utf-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr" dir="ltr">
    <head>
        <base href="{{http_autofull}}" target="_self" />
        <title>Statistiques sur les leads vendus depuis 48H</title>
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
        <link rel="stylesheet" type="text/css" href="apps_ventes2.css" title="Styles CSS" media="all" charset="utf-8" />
    </head>
    <body>
        <div id="main">
            <h1>Statistiques sur les leads vendus sur les dernières 48H.</h1>
            {{href_actualizer}}

            {{leads}}
            <table cellpadding="0" cellspacing="0" border="0" summary="{{ident}}">
                <caption>#<strong>{{ident}}</strong> demande faite le <em>{{date}}</em> depuis <em>{{ip}}</em> sur <ins>{{num}}</ins> <span title="{{formule_taux_endettement}}" id="te{{ident}}">?!?</span></caption>
                <thead>
                    <tr>
                        <th width="200">emprunteur(s)</th>
                        <th width="250">coordonnées</th>
                        <th>revenus</th>
                        <th>dépenses</th>
                        <th>crédits</th>
                        <th width="100">autres infos</th>
                        <th width="90">actions</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
                <tbody>
                    <tr>
                        <!-- emprunteur(s) -->
                        <td rowspan="2">
                            <p>
                                <span>{{e_nom_complet}} <em title="date naissance : {{e_date_naissance}}">{{e_age}}&nbsp;</em></span>
                                <em>{{situation_famille}}</em>
                                <span>{{c_nom_complet}} <em title="date naissance : {{c_date_naissance}}">{{c_age}}&nbsp;</em></span>
                                <span><em title="{{age_enfants}}">{{nombre_enfants}}</em> enfant(s) à charge</span>
                            </p>
                        </td>

                        <!-- coordonnées -->
                        <td rowspan="2">
                            <p>
                                <span>{{logement}}<strong>{{bien_immo}}&nbsp;</strong></span>
                                <span>{{adresse}}</span>
                                <span>{{code_postal}} {{ville}}</span>
                                <br /><br />
                                <span>téléphone(s) <strong>{{tel_fix}}{{tel_gsm}}</strong></span>
                                <span>email : <strong>{{email}}</strong></span>
                            </p>
                        </td>

                        <!-- revenus -->
                        <td>
                            <p>
                                <span title="emprunteur : {{e_profession}} {{e_anciennete}}">{{e_contrat}}&nbsp;<strong>{{e_rev}}</strong></span>
                                <span title="co-emprunteur : {{e_profession}} {{c_anciennete}}">{{c_contrat}}&nbsp;<strong>{{c_rev}}</strong></span>
                            </p>
                            <ul>
                                <li><abbr title="Caisse Allocation Familiale">CAF</abbr><br />{{caf}}</li>
                                <li><abbr title="Aide Pour le Logement">APL</abbr><br />{{apl}}</li>
                                <li><abbr title="{{nature_autres_revenus}}">autres</abbr><br />{{autres_revenus}}</li>
                                <li><abbr title="revenus locatifs">fonciers</abbr><br />{{revenus_fonciers}}</li>
                                <li><abbr title="pension alimentaire perçue">PA</abbr><br />{{pension_alimentaire_percue}}</li>
                            </ul>
                        </td>

                        <!-- dépenses -->
                        <td>
                            <p>
                                <span>loyer : <strong>{{loyer}}</strong></span>
                                <span>pension alimentaire versee : <strong>{{pension_alimentaire_versee}}</strong></span>
                            </p>
                        </td>

                        <!-- crédits -->
                        <td>
                            <p>
                                <span>consommation <strong title="mensualité {{cons_mens}}">{{cons_crd}}</strong></span>
                                <span>hypothecaire <strong title="mensualité {{immo_mens}}">{{immo_crd}}</strong></span>
                                <span>autres dettes <strong title="{{nature_dettes}}">{{montant_autres_dettes}}</strong></span>
                                <span>découvert <strong title="découvert bancaire">{{montant_decouvert}}</strong></span>
                            </p>
                        </td>

                        <!-- autres infos -->
                        <td rowspan="2">
                            <p>
                                <span>
                                    <abbr title="Fichier Incident de Crédit et de Paiement">FICP</abbr>
                                    <strong>{{moyen_connu}}</strong>
                                </span>
                                <span>
                                    <abbr title="interdit bancaire, carte bleue ou chéquier">IB</abbr>
                                    <strong>{{autres}}</strong>
                                </span>
                                <span>RAC déjà fait <strong>{{rachat_credit}}</strong></span>
                                <span>Trésorerrie <strong>{{montant_investissement}}</strong></span>
                            </p>
                        </td>

                        <!-- actions -->
                        <td rowspan="3">
                            {{href_sale}}
                        </td>
                    </tr>
                    <tr>
                        <!-- revenus -->
                        <td>
                            <strong>Total revenus : <ins>{{total_revenus}} &euro;</ins></strong>
                        </td>

                        <!-- dépenses -->
                        <td>
                            <strong>Total dépenses : <ins>{{total_depenses}} &euro;</ins></strong>
                        </td>

                        <!-- crédits -->
                        <td>
                            <strong>Total CRD : <ins title="total mensualités {{total_mens}} &euro;">{{total_crd}} &euro;</ins></strong>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <p>
                                <strong>Commentaires : </strong>
                                <em>{{commentaires}}</em>
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
            {{/leads}}
        </div>
    </body>
</html>