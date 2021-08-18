<table cellpadding="0" cellspacing="0" class="list">
  <caption>{{caption}}</caption>
  <thead>
    <tr>
      <!--th style="width:20px!important;"><input type="checkbox" name="mass_ids" /></th-->
      <th style="width:20px!important;">#</th>
      <th>intitulé</th>
      <th>opérator</th>
      <th>valeurs</th>
      <th>points</th>
      <th>désactivé</th>
      <th style="width:120px!important;">actions</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td></td>
      <td colspan="5">{{total_rows}} rows</td>
      <td>{{href_truncate}}{{href_add}}</td>
    </tr>
  </tfoot>
  <tbody>
    {{tbody}}
    <tr align="center">
      <!--td><input type="checkbox" name="ids[]" value="{{id}}" /></td-->
      <td align="right">{{id}}</td>
      <td align="left">{{label}}</td>
      <td>{{operator}}</td>
      <td align="left">{{valeurs}}</td>
      <td>{{points}}</td>
      <td>{{deactivated}}</td>
      <td>{{actions}}</td>
    </tr>
    {{/tbody}}
  </tbody>
</table>
