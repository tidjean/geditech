{{openform}}
<table cellpadding="0" cellspacing="0" class="list">
  <caption>{{caption}}</caption>
  <thead>
    <tr>
      <th style="width:38px!important;">#</th>
      <th style="width:auto!important">filtre</th>
      <th style="width:150px!important;">emprunteur</th>
      <th style="width:200px!important;">e-mail</th>
      <th style="width:78px!important;">tél. fixe</th>
      <th style="width:78px!important;">tél. mobile</th>
      <th style="width:122px!important;">date du lead</th>
      <th style="width:70px!important;">exporté</th>
      <th style="width:30px!important;">disputé</th>
      <th style="width:80px!important;">actions</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td></td>
      <td colspan="8">{{total_rows}} rows{{no_results}}</td>
      <td>{{href_export}}</td>
    </tr>
  </tfoot>
  <tbody>
    <tr class="search">
      <td>{{search_id}}</td>
      <td style="text-align:left">{{search_f_name}}</td>
      <td>{{search_e_fullname}}</td>
      <td>{{search_email}}</td>
      <td>{{search_tel_fix}}</td>
      <td>{{search_tel_gsm}}</td>
      <td style="text-align:left">{{search_datetime_sale}}</td>
      <td>{{search_exported}}</td>
      <td>{{search_dispute}}</td>
      <td>{{search_input_submit}}{{search_input_reset}}</td>
    </tr>
    {{tbody}}
    <tr align="center"{{_preview}}{{title_exclusif}}>
      <td align="right">{{id}}</td>
      <td align="left">{{f_name}}</td>
      <td align="left">{{e_fullname}}</td>
      <td align="left">{{email}}</td>
      <td>{{tel_fix}}</td>
      <td>{{tel_gsm}}</td>
      <td{{title_datetime_sale}}>{{datetime_sale}}</td>
      <td{{title_exported}}>{{exported}}</td>
      <td align="left"{{title_dispute}}>{{dispute}}</td>
      <td>{{actions}}</td>
    </tr>
    {{/tbody}}
  </tbody>
</table>
{{closeform}}

{{nav_pagination}}

<fieldset class="legend">
  <legend>Bon à savoir !!!</legend>
  <ul>
    <li>la liste des leads est actualisée toutes les 2 minutes</li>
    <li>l'affichage des résultats est limité à maximum 30 lignes par page</li>
    <li>les champs nom et prénom pour (co)emprunteur ne comporte pas des accents</li>
    <li>un lead est considéré comme "contesté" uniquement après vérification manuelle</li>
    <li>l'action "voir" permet de consulter tous les champs du lead séléctionné</li>
    <li>en tant que compte "démo" les coordonnées de contact des leads sont obfusqués à chaque affichage</li>
  </ul>
</fieldset>
