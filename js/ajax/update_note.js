function update_note(ident){
	val_note=$('#note_'+ident).val();
	$.ajax({
		type : 'POST',
		url : '../js/ajax/update_note.php',
		dataType : 'json',
		data: {
			ident : ident,
			note : val_note
		},
		success : function(data){
			if (data.error==true){
				alert(data.msg);
			}
			else{
				$('#result_ajax').removeClass().addClass((data.error === true) ? 'error' : 'success').html('Mise à jour Note effectuée').show(0).delay(1500).hide(0);
				$('#note_backup_'+ident).val($('#note_'+ident).val());
			}
		},
		error : function(XMLHttpRequest, textStatus, errorThrown){
			console.log(arguments);
			alert("Status: " + textStatus+" "+"Error: " + errorThrown);
		}
	});
	return false;
}
function annuler_note(ident){
	val_note=$('#note_backup_'+ident).val();
	$('#note_'+ident).val(val_note);
}