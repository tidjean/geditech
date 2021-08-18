<table cellpadding="0" cellspacing="0" class="list">
  <caption>{{caption}}</caption>
  <thead>
    <tr>
      <!--th style="width:20px!important;"><input type="checkbox" name="mass_ids" /></th-->
      <th style="width:20px!important;">#</th>
      <th>affiliation</th>
      <th>URL</th>
      <th>type</th>
      <th>reference</th>
      <th>ancien ID</th>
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
      <td align="left">{{name}}</td>
      <td align="left">{{hostname}}</td>
      <td>{{type}}</td>
      <td>{{reference}}</td>
      <td>{{old_id}}</td>
      <td>{{actions}}</td>
    </tr>
    {{/tbody}}
  </tbody>
</table>
