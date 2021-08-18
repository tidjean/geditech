{{openform}}
<table cellpadding="0" cellspacing="0" class="list">
  <caption>{{caption}}</caption>
  <thead>
    <tr>
      <th style="width:40px!important;">#</th>
      <th>emprunteur</th>
      <th style="width:220px!important;">e-mail</th>
      <th style="width:78px!important;">tél. fixe</th>
      <th style="width:78px!important;">tél. mobile</th>
      <th style="width:122px!important;">arrivé le</th>
      <th style="width:70px!important;">provenance</th>
      <th style="width:50px!important;">exclusif</th>
      <th style="width:30px!important;">ventes</th>
      <th style="width:30px!important;">prix</th>
      <th style="width:80px!important;">actions</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td></td>
      <td colspan="9">{{total_rows}} rows{{no_results}}</td>
      <td></td>
    </tr>
  </tfoot>
  <tbody>
    <tr class="search">
      <td>{{search_id}}</td>
      <td>{{search_e_fullname}}</td>
      <td>{{search_email}}</td>
      <td>{{search_tel_fix}}</td>
      <td>{{search_tel_gsm}}</td>
      <td style="text-align:left">{{search_created_on}}</td>
      <td>{{search_site_provenance}}</td>
      <td>{{search_exclusif}}</td>
      <td>{{search_total_sales}}</td>
      <td></td>
      <td>{{search_input_submit}}{{search_input_reset}}</td>
    </tr>
    {{tbody}}
    <tr align="center">
      <td align="right">{{id}}</td>
      <td align="left">{{e_fullname}}</td>
      <td align="left">{{email}}</td>
      <td>{{tel_fix}}</td>
      <td>{{tel_gsm}}</td>
      <td>{{created_on}}</td>
      <td align="left">{{site_provenance}}</td>
      <td>{{exclusif}}</td>
      <td>{{total_sales}}</td>
      <td align="right">{{prix}}</td>
      <td>{{actions}}</td>
    </tr>
    {{/tbody}}
  </tbody>
</table>
{{closeform}}

{{nav_pagination}}
