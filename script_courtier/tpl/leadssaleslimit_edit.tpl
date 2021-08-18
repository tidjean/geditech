<table cellpadding="0" cellspacing="0" class="edit">
  <caption>{{caption}}</caption>
  <thead>
    <tr>
      <th style="width:200px">variable</th>
      <th style="width:400px">valeur</th>
      <th>aide</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td>
        <input type="reset" />
      </td>
      <td>
        {{input_hidden}}
        <input type="submit" />
      </td>
      <td></td>
    </tr>
  </tfoot>
  <tbody>
    {{tbody}}
    <tr>
      <td>{{label}}</td>
      <td>{{field}}</td>
      <td>{{aide}}</td>
    </tr>
    {{/tbody}}
  </tbody>
</table>
