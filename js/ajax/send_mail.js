$(function() {
	$(".send_mail").change(function() {
		my_select=$(this);
		email =$(this).val();
		email_name=$(this).find('option:selected').text();
		ident = $(this).closest('table').find('th').eq(0).html();
		ident=ident.replace(/\D/g,'');
		if (email!='send mail'){
			var r = confirm("Vous allez envoyer les données du lead "+ident+" à "+email_name);
			if (r == false) {
				abort=true;
				msg="Envoi des données du lead "+ident+" interrompu";
				$('#result_ajax').removeClass().addClass((abort === true) ? 'error' : 'success').html(msg).show(0).delay(2000).hide(0);
				$(this).val('send mail');
				return false;
			}
			//alert(ident+' '+email);
			$.ajax({
				type : 'POST',
				url : '../js/ajax/send_mail.php',
				dataType : 'json',
				data: {
					ident : ident,
					email : email,
					email_name : email_name
				},
				success : function(data){
					if (data.error==true){
						alert(data.msg);
					}
					else{
						//alert ($(my_select).val());
						$(my_select).find('option:selected').remove();
						$(my_select).val('send mail');
						$('#result_ajax').removeClass().addClass((data.error === true) ? 'error' : 'success').html(data.msg).show(0).delay(2000).hide(0);
						
					}
				},
				error : function(XMLHttpRequest, textStatus, errorThrown){
					console.log(arguments);
					alert("Status: " + textStatus+" "+"Error: " + errorThrown);
				}
			});
			return false;
		}
	});
});