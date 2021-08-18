$(document).ready(function () {

  $('div#form_courtier_account form table tr td a.switch').click(function(){
    $('div#form_courtier_account form').toggle();
  });

  $("form[name=check_login] input[name$=username]").focus();

  $("form[name=check_login]").submit(function() {
    if($("form[name=check_login] input[name$=username]").val() == '') {alert("Veuillez saisir votre identifiant !");$("form[name=check_login] input[name$=username]").focus();return false;}
    if($("form[name=check_login] input[name$=password]").val() == '') {alert("Veuillez rentrer le mot de passe ?");$("form[name=check_login] input[name$=password]").focus();return false;}
    return true;
  });

  $("form[name=reset_password]").submit(function() {
    var emailReg = /^([\w\-\.]+@([\w\-]+\.)+[\w]{2,4})?$/;
    if($("form[name=reset_password] input[name$=email]").val() == '') {alert("Veuillez saisir votre adresse mail !");$("form[name=reset_password] input[name$=email]").focus();return false;}
    if(!emailReg.test($("form[name=reset_password] input[name$=email]").val())) { alert("Saisisez une adresse mail valide !");$("form[name=reset_password]input[name$=email]").focus();return false; }
    return true;
  });

  // anti spam
  $("form[name=check_login]").submit(function() {
    if(!($(this).find('input[type=hidden][name=account][value=check_login]').length)) {
      $('<input>').attr({type:'hidden', name:'account', value:'check_login'}).appendTo($(this));
    }
  });
  $("form[name=reset_password]").submit(function() {
    if(!($(this).find('input[type=hidden][name=account][value=reset_password]').length)) {
      $('<input>').attr({type:'hidden', name:'account', value:'reset_password'}).appendTo($(this));
    }
  });

  $("table.list thead tr th input[type='checkbox'][name='mass_ids']").click(function(){
    $("table.list tbody tr td input[type='checkbox'][name='ids[]']").attr('checked', $(this).is(':checked'));
    //$("table.list tbody tr td input.checkbox").attr('checked', $(this).is(':checked'));
  });
});
