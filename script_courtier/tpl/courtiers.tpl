{{openForm}}
<table cellpadding="0" cellspacing="0" class="list order">
  <caption>{{caption}}</caption>
  <thead>
    <tr>
      <!--th style="width:20px!important;"><input type="checkbox" name="mass_ids" /></th-->
      <th style="width:20px!important;">#</th>
      <th>type</th>
      <th>fullname</th>
      <th>email</th>
      <th>identifiant</th>
      <th>connecté le</th>
      <th>dernièr export</th>
      <th>désactivé</th>
      <th style="width:150px!important;">actions</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td colspan="2">
        <input type="hidden" name="new_order" />
        {{total_rows}} rows
      </td>
      <td colspan="6" class="message">Glisser-déposer le numéro (<em>#</em>) pour changer l'ordre de distribution.</td>
      <td>{{href_truncate}}{{href_add}}</td>
    </tr>
  </tfoot>
  <tbody>
    {{tbody}}
    <tr align="center" title="{{id}}">
      <!--td><input type="checkbox" name="ids[]" value="{{id}}" /></td-->
      <td align="right">{{id}}</td>
      <td align="left">{{type}}</td>
      <td align="left">{{fullname}}</td>
      <td align="left">{{email}}</td>
      <td align="left">{{username}}</td>
      <td{{title_created_on}}>{{logged_on}}</td>
      <td>{{last_export}}</td>
      <td>{{deactivated}}</td>
      <td>{{actions}}</td>
    </tr>
    {{/tbody}}
  </tbody>
</table>
{{closeForm}}


<script type="text/javascript">
<!--
/* when the DOM is ready */
$(document).ready(function () {
  /* grab important elements */
  var sortInput = $('input[name=new_order]');
  var message = $('table.order tfoot tr td.message');
  var list = $('table.order tbody');
  /* create requesting function to avoid duplicate code */
  var request = function() {
    // var default_message = message.text();
    $.ajax({
      beforeSend: function() {
        message.text("Traitement en cours...");
      },
      complete: function() {
        message.text("Modifications sauvegardés.");
      },
      data: 'new_order=' + sortInput[0].value + '', //need [0]?
      type: 'post',
      url: '{{href_saveorder}}'
    });
  };
  /* worker function */
  var fnSubmit = function() {
    var sortOrder = [];
    list.children('tr').each(function(){
      sortOrder.push($(this).data('id'));
    });
    sortInput.val(sortOrder.join('|'));
    request();
  };
  /* store values */
  list.children('tr').each(function() {
    var li = $(this);
    li.data('id', li.attr('title')).attr('title', '');
  });
  /* sortables */
  list.sortable({handle: 'td:first', opacity: 0.7, update: function() {fnSubmit();}});
  list.disableSelection();
});
-->
</script>
