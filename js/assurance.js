$(document).ready(function () {
	$('#pret2').hide();
	$('#pret3').hide();
	$('#pret4').hide();
	$('#pret5').hide();
	$('#boutonAjouter1').click(function () {
		$('#pret2').show('slow');
		$('#boutonAjouter1').hide();
	});
	$('#boutonAjouter2').click(function () {
		$('#pret3').show('slow');
		$('#boutonAjouter2').hide();
		$('#boutonRetirer2').hide();
	});
	$('#boutonAjouter3').click(function () {
		$('#pret4').show('slow');
		$('#boutonAjouter3').hide();
		$('#boutonRetirer3').hide();
	});
	$('#boutonAjouter4').click(function () {
		$('#pret5').show('slow');
		$('#boutonAjouter4').hide();
		$('#boutonRetirer4').hide();
	});
	$('#boutonRetirer2').click(function () {
		$('#pret2').hide('slow');
		$('#boutonAjouter1').show();

	});
	$('#boutonRetirer3').click(function () {
		$('#pret3').hide('slow');
		$('#boutonAjouter2').show();
		$('#boutonRetirer2').show();
	});
	$('#boutonRetirer4').click(function () {
		$('#pret4').hide('slow');
		$('#boutonAjouter3').show();
		$('#boutonRetirer3').show();
	});
	$('#boutonRetirer5').click(function () {
		$('#pret5').hide('slow');
		$('#boutonAjouter4').show();
		$('#boutonRetirer4').show();
	});

});