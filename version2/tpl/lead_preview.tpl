<table cellpadding="0" cellspacing="0" border="0" summary="{{ident}}">
    <caption>#{{ident}}  {{num}} {{date}}<strong>{{taux_endettement}}</strong></caption>
    <thead>
        <tr>
            <th>emprunteur(s)</th>
            <th>coordonnées</th>
            <th>revenus</th>
            <th>dépenses</th>
            <th>crédits</th>
            <th>autres infos</th>
            <th>actions</th>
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
            <td>
                <span>{{e_nom_complet}} <strong title="{{e_date_naissance}}">{{e_age}}</strong></span>
                <br />
                {{situation_famille}}
                <span>{{c_nom_complet}} <strong title="{{c_date_naissance}}">{{c_age}}</strong></span>
                <br />
                {{nombre_enfants}} {{age_enfants}}
            </td>

            <!-- coordonnées -->
            <td>
                <p>
                    <strong title="{{bien_immo}}">{{logement}}</strong>
                    <br />
                    {{adresse}}
                    <br />
                    {{code_postal}} {{ville}}
                    <br /><br />
                    {{tel_fix}} // {{tel_gsm}}
                    <br />
                    {{email}}
                </p>
            </td>

            <!-- revenus -->
            <td>
                <span>{{e_rev}} <strong title="{{e_profession}} {{e_anciennete}}">{{e_contrat}}</strong></span>
                <br />
                <span>{{c_rev}} <strong title="{{e_profession}} {{c_anciennete}}">{{c_contrat}}</strong></span>
                <br /><br />
                <em title="CAF">{{caf}}</em>
                <em title="APL">{{apl}}</em>
                <em title="{{nature_autres_revenus}}">{{autres_revenus}}</em>
                <em title="revenus fonciers">{{revenus_fonciers}}</em>
                <em title="pension alimentaire perçue">{{pension_alimentaire_percue}}</em>
                <br />
                <strong>Total revenus : <ins>{{total_revenus}} &euro;</ins></strong>
            </td>

            <!-- dépenses -->
            <td>
                <em title="loyer">{{loyer}}</em>
                <em title="pension alimentaire versee">{{pension_alimentaire_versee}}</em>
                <br />
                <strong>Total dépenses : <ins>{{total_depenses}} &euro;</ins></strong>
            </td>

            <!-- crédits -->
            <td>
                <span>Consommation <strong title="mensualité {{cons_mens}}">{{cons_crd}}</strong></span>
                <br />
                <span>Hypothecaire <strong title="mensualité {{immo_mens}}">{{immo_crd}}</strong></span>
                <br />
                <span>Autres dettes <strong title="{{nature_dettes}}">{{montant_autres_dettes}}</strong></span>
                <br />
                <strong>Total CRD : <ins title="total mensualités {{total_mens}}">{{total_crd}} &euro;</ins></strong>
            </td>

            <!-- autres infos -->
            <td>
                <span><abbr title="Fichier Incident de Crédit et de Paiement">FICP</abbr> <strong>{{moyen_connu}}</strong></span>
                <br />
                <span><abbr title="interdit bancaire, carte bleue ou chéquier">IB</abbr> <strong>{{autres}}</strong></span>
                <br />
                <span>RAC déjà fait <strong>{{rachat_credit}}</strong></span>
                <span>Trésorerrie <strong>{{montant_investissement}}</strong></span>
            </td>

            <!-- actions -->
            <td>
                <a href="javascript:void(0);" target="_blank">données brutes</a>
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <p>
                    <strong>Commentaires : </strong>
                    <em>{{commentaires}}</em>
                </p>
            </td>
            <td></td>
        </tr>
    </tbody>
</table>