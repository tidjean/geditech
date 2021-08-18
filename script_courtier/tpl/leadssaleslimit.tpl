<table cellpadding="0" cellspacing="0" class="list">
  <caption>{{caption}}</caption>
  <thead>
    <tr>
      <!--th style="width:20px!important;"><input type="checkbox" name="mass_ids" /></th-->
      <th style="width:20px!important;">#</th>
      <th>points minimum</th>
      <th>points maximum</th>
      <th>nombre des ventes</th>
      <th>désactivé</th>
      <th style="width:120px!important;">actions</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td></td>
      <td colspan="4">{{total_rows}} rows</td>
      <td>{{href_truncate}}{{href_add}}</td>
    </tr>
  </tfoot>
  <tbody>
    {{tbody}}
    <tr align="center">
      <!--td><input type="checkbox" name="ids[]" value="{{id}}" /></td-->
      <td align="right">{{id}}</td>
      <td>{{points_min}}</td>
      <td>{{points_max}}</td>
      <td>{{limit_sales}}</td>
      <td>{{deactivated}}</td>
      <td>{{actions}}</td>
    </tr>
    {{/tbody}}
  </tbody>
</table>
