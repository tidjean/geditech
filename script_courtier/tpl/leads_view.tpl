<div class="l_view">
  <a href="{{href_prev_id}}" style="float:left; clear:left;font-weight:bold;">&laquo; lead précédent</a>
  <a href="{{href_next_id}}" style="float:right; clear:right;;font-weight:bold;">lead suivant &raquo;</a>
  <h1>Lead #{{_id}} enregistré le {{created_on}}, affilié {{site_provenance}}, IP client {{ip}}</h1>

  <fieldset>
    <legend><strong>Emprunteur(s)</strong></legend>
    <table border="1" style="width:100%">
      <tr>
        <td style="width:20%; font-weight:bold; font-style:italic; ">
          - Emprunteur :
          <br />
          - Né(e) le :
          <br />
          - Profession :
          <br />
          - Contrat :
          <br />
          - Anciennete :
          <br />
          - Salaire :
        </td>
        <td style="width:30%;">
          {{e_nom}} {{e_prenom}}
          <br />
          {{e_dob}}
          <br />
          {{e_profession}}
          <br />
          {{e_contrat}}
          <br />
          {{e_anciennete}}
          <br />
          {{e_revenus}} &euro;
        </td>
        <td style="width:20%; font-weight:bold; font-style:italic">
          - Co-emprunteur :
          <br />
          - Né(e) le :
          <br />
          - Profession :
          <br />
          - Contrat :
          <br />
          - Anciennete :
          <br />
          - Salaire :
        </td>
        <td style="width:30%">
          {{c_nom}} {{c_prenom}}
          <br />
          {{c_dob}}
          <br />
          {{c_profession}}
          <br />
          {{c_contrat}}
          <br />
          {{c_anciennete}}
          <br />
          {{c_revenus}} &euro;
        </td>
      </tr>
    </table>
  </fieldset>

  <fieldset>
    <legend><strong>Coordonnées</strong></legend>
    <table border="1" style="width:100%">
      <tr>
        <td style="width:20%; font-weight:bold; font-style:italic">
          - Adresse postale :
          <br />
          - Code postal, ville :
        </td>
        <td style="width:auto">
          {{adresse}}
          <br />
          {{cp}} {{ville}}
        </td>
        <td style="width:20%; font-weight:bold; font-style:italic">
          - Téléphone(s) :
          <br />
          - E-mail :
        </td>
        <td style="width:30%">
          {{tel_gsm}} (<em>mob</em>) ; {{tel_fix}} (<em>fix</em>)
          <br />
          {{email}}
        </td>
      </tr>
    </table>
  </fieldset>

  <fieldset>
    <legend><strong>Situation familiale et logement</strong></legend>
    <table border="1" style="width:100%">
      <tr>
        <td style="width:20%; font-weight:bold; font-style:italic">
          - Etat civil :
          <br />
          - Nombre enfants :
          <br />
          - Age enfants :
        </td>
        <td style="width:30%">
          {{etat_civil}}
          <br />
          {{nb_enf}}
          <br />
          {{age_enf}}
        </td>
        <td style="width:20%; font-weight:bold; font-style:italic">
          - Logement :
          <br />
          - Loyer :
          <br />
          - Valeur immobilierre :
        </td>
        <td style="width:30%">
          {{logement}}
          <br />
          {{loyer}} &euro;
          <br />
          {{valeur_immo}} &euro;
        </td>
      </tr>
    </table>
  </fieldset>

  <fieldset>
    <legend><strong>Revenus et dépenses</strong></legend>
    <table border="1" style="width:100%">
      <tr>
        <td style="width:20%; font-weight:bold; font-style:italic">
          - Revenus fonciers :
          <br />
          - CAF :
          <br />
          - APL :
        </td>
        <td style="width:30%">
          {{rev_fonciers}} &euro;
          <br />
          {{rev_caf}} &euro;
          <br />
          {{rev_apl}} &euro;
        </td>
        <td style="width:20%; font-weight:bold; font-style:italic">
          - Pensions alimentaires :
          <br />
          - Autres revenus :
          <br />
          - Nature autres revenus :
        </td>
        <td style="width:30%">
          reçues - {{rev_pens_alim}} &euro; versées - {{dep_pens_alim}} &euro;
          <br />
          {{rev_autre}} &euro;
          <br />
          {{rev_autre_nature}}
        </td>
      </tr>
    </table>
  </fieldset>

  <fieldset>
    <legend><strong>Crédits et prêts en cours</strong></legend>
    <table border="1" style="width:100%">
      <tr>
        <td style="width:20%; font-weight:bold; font-style:italic">
          <u>Crédit(s) consommation</u>
          <br />
          - CRD :
          <br />
          - Mensualités :
        </td>
        <td style="width:30%">
          <br />
          {{conso_crd}} &euro;
          <br />
          {{conso_mens}} &euro;
        </td>
        <td style="width:20%; font-weight:bold; font-style:italic">
          <u>Prêt(s) immobilier(s)</u>
          <br />
          - CRD :
          <br />
          - Mensualités :
        </td>
        <td style="width:30%">
          <br />
          {{immo_crd}} &euro;
          <br />
          {{immo_mens}} &euro;
        </td>
      </tr>
      <tr style="border-top:1px solid white">
        <td style="width:20%; font-weight:bold; font-style:italic">
          - Autres dettes :
          <br />
          - Trésorerie :
        </td>
        <td style="width:auto" colspan="3">
          (<em>découvert</em>) {{dettes_banque}} &euro; ; (<em>{{dettes_nature}}</em>) {{dettes_autres}} &euro;
          <br />
          {{tresorerie}} &euro;
        </td>
      </tr>
    </table>
  </fieldset>

  <fieldset>
    <legend><strong>Infos complémentaires</strong></legend>
    <table border="1" style="width:100%">
      <tr>
        <td style="width:20%">
          <strong><em>- RAC effectue :</em></strong> {{rac_effectue}}
        </td>
        <td style="width:20%">
          <strong><em>- FICP :</em></strong> {{ficp}}
        </td>
        <td style="width:auto">
          <strong><em>- interdit bancaire :</em></strong> {{ib}}
        </td>
      </tr>
      <tr style="border-top:1px solid white">
        <td colspan="3">
          <strong><em>- Commentaires :</em></strong> {{commentaires}}
        </td>
      </tr>
    </table>
  </fieldset>

  <a href="{{href_prev_id}}" style="float:left; clear:left;font-weight:bold;">&laquo; lead précédent</a>
  <a href="{{href_next_id}}" style="float:right; clear:right;font-weight:bold;">lead suivant &raquo;</a>

  <hr style="clear:both; border:0 none; border-top: 2px dashed #1D86C2;" />
</div>
