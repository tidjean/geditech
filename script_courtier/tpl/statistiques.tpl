<table cellpadding="0" cellspacing="0" class="list">
  <caption>{{caption}}</caption>
  <thead>
    <tr>
      <th>année</th>
      <th>mois</th>
      <th>leads</th>
      <th>budget</th>
      <th>prix/lead</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td colspan="2" align="right">total</td>
      <td align="center">{{total_leads}}</td>
      <td align="center">{{total_prix}}</td>
      <td colspan="2"></td>
    </tr>
  </tfoot>
  <tbody>
    {{tbody}}
    <tr align="center">
      <td>{{year}}</td>
      <td>{{month}}</td>
      <td>{{leads}}</td>
      <td>{{prix}}</td>
      <td>{{moyenne}}</td>
    </tr>
    {{/tbody}}
  </tbody>
</table>
