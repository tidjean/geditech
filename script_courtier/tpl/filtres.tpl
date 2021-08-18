{{courtiers}}
<table cellpadding="0" cellspacing="0" class="list2">
  <caption>filtres {{type_courtier}} &laquo; {{caption}} &raquo;</caption>
  <thead>
    <tr>
      <th style="width:10px!important;">#</th>
      <th>type</th>
      <th>nom</th>
      <th>quota</th>
      <th>ordre</th>
      <th>prix</th>
      <th>depuis</th>
      <th>jusqu'au</th>
      <th>en semaine</th>
      <th>lundi</th>
      <th>statut</th>
      <th>notification</th>
      <th>crée le</th>
      <th style="width:120px!important;">actions</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td></td>
      <td colspan="12">{{total_rows}} rows</td>
      <td>{{href_truncate}}{{href_add}}</td>
    </tr>
  </tfoot>
  <tbody>
    {{tbody}}
    <tr align="center">
      <td align="right">{{id}}</td>
      <td align="left">{{type}}</td>
      <td align="left">{{name}}</td>
      <td>{{daily_quota_min}}{{daily_quota_separator}}{{daily_quota_max}}</td>
      <td>{{order}}</td>
      <td>{{prix}}</td>
      <td>{{start_date}}</td>
      <td>{{end_date}}</td>
      <td>{{validity_daily}}</td>
      <td>{{monday_leads_weekend}}</td>
      <td>{{status}}</td>
      <td>{{notify_mail}}</td>
      <td>{{created_on}}</td>
      <td>{{actions}}</td>
    </tr>
    {{/tbody}}
  </tbody>
</table>
<br /><br />
{{/courtiers}}
