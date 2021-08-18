jQuery(document).ready(function () {

			$('#form2').hide();
			$('.switch').click(function () {
				$('#form1').hide();
				$('#form2').fadeIn('slow');

			});
			$('.switch2').click(function () {
				$('#form2').hide();
				$('#form1').fadeIn('slow');

			});


			if ($('#account ul').length) {
				$("#account").show();
				$("#sectionAli").removeClass("active")
				$("#sectionA").remove();
				$("#sectionAli").hide()
				$("#sectionBli").addClass("active");
				$("#sectionBli").css({"margin-left":"13px"});
				$("#account").addClass("in active");
			}

			$("#form1").submit(function () {
				var emailReg = /^([\w\-\.]+@([\w\-]+\.)+[\w]{2,4})?$/;
				if ($("#form1 input[name$=email]").val() == '') {
					alert("Veuillez saisir votre adresse mail !");
					$("#form1 input[name$=email]").focus();
					return false;
				}
				if (!emailReg.test($("#form1 input[name$=email]").val())) {
					alert("Saisisez une adresse mail valide !");
					$("#form1 input[name$=email]").focus();
					return false;
				}
				if ($("#form1 input[name$=password]").val() == '') {
					alert("Veuillez rentrer le mot de passe ?");
					$("#form1 input[name$=password]").focus();
					return false;
				}
				return true;
			});

			$("#form2").submit(function () {
				var emailReg = /^([\w\-\.]+@([\w\-]+\.)+[\w]{2,4})?$/;
				if ($("#form2 input[name$=email]").val() == '') {
					alert("Veuillez saisir votre adresse mail !");
					$("form[name=reset_password] input[name$=email]").focus();
					return false;
				}
				if (!emailReg.test($("#form2 input[name$=email]").val())) {
					alert("Saisisez une adresse mail valide !");
					$("#form2 input[name$=email]").focus();
					return false;
				}
				return true;
			});



			/*formulaire  mon-formulaire */
			// logement
			if ($('#mon-formulaire input[name="logement"]:checked').val() == 'proprietaire') {
				$('#mon-formulaire .si_loc').hide();
				$('#mon-formulaire .si_proprietaire').show();
			} else if ($('#mon-formulaire input[name="logement"]:checked').val() == 'locataire') {
				$('#mon-formulaire .si_proprietaire').hide();
				$('#mon-formulaire .si_loc').show();
			} else if ($('#mon-formulaire input[name="logement"]:checked').val() == 'heberge') {
				$('#mon-formulaire .si_proprietaire').hide();
				$('#mon-formulaire .si_loc').show();
			}
			// logement
			$('#mon-formulaire input[name="logement"]').change(function () {
				if ($(this).val() == 'proprietaire') {
					$('#mon-formulaire .si_loc').hide('slow');
					$('#mon-formulaire .si_proprietaire').show('slow');
				} else if ($(this).val() == 'locataire') {
					$('#mon-formulaire .si_proprietaire').hide('slow');
					$('#mon-formulaire .si_loc').show('slow');
				} else if ($(this).val() == 'heberge') {
					$('#mon-formulaire .si_proprietaire').hide('slow');
					$('#mon-formulaire .si_loc').show('slow');
				}
			});
	//co-emprunteur
	if($('#mon-formulaire #prenomco').val() !== '' || $('#nomco').val() !== '' || $('#dobco').val() !==''){
		$('#mon-formulaire #conjoint').show('slow');
		$('#mon-formulaire #lconjointOui').addClass('active');
		$('#mon-formulaire #lconjointNon').removeClass('active');
		$('#mon-formulaire .revenusco').show('slow');
	}else {
		$('#mon-formulaire #lconjointNon').addClass('active');
		$('#mon-formulaire #lconjointOui').removeClass('active');
		$('#mon-formulaire #conjoint').hide('slow');
		$('#mon-formulaire .revenusco').hide('slow');

}


$('#mon-formulaire input[name="conjoint"]').change(function () {
	if($(this).val() == 'oui'){
	$('#mon-formulaire #conjoint').show('slow');
	$('#mon-formulaire .revenusco').show('slow');
	}else if ($(this).val() == 'non') {
	$('#mon-formulaire #conjoint').hide('slow');
	$('#mon-formulaire.revenusco').hide('slow');
}
});
			

			function resetForm($form) {
					$form.find('input:text, input:password, input:file, select, textarea').val('');
					$form.find('input:radio, input:checkbox')
						.removeAttr('checked').removeAttr('selected');
				}
				/* formulaire defiscaliser */
			$("#defiscaliser").submit(function () {
				if ($("input[name=nom]").val() == '') {
					alert("Votre nom SVP?");
					$("input[name=nom]").focus();
					return false;
				}
				if ($("input[name=prenom]").val() == '') {
					alert("Votre prénom SVP?");
					$("input[name=prenom]").focus();
					return false;
				}
				if ($("input[name=telephone]").val() == '') {
					alert("A quel numéro vous êtes joignable?");
					$("input[name=telephone]").focus();
					return false;
				}
				var emailReg = /^([\w\-\.]+@([\w\-]+\.)+[\w]{2,4})?$/;
				if ($("input[name=mail_emprunteur]").val() == '') {
					alert("Il nous faut une adresse mail pour vous envoyer les devis.");
					$("input[name=mail_emprunteur]").focus();
					return false;
				}
				if (!emailReg.test($("input[name=mail_emprunteur]").val())) {
					alert("Saisissez une adresse mail valide pour vous envoyer les devis!!!");
					$("input[name=mail_emprunteur]").focus();
					return false;
				}
				if ($("input[name=adresse]").val() == '') {
					alert("Votre adresse SVP");
					$("input[name=adresse]").focus();
					return false;
				}
				if ($("input[name=ville]").val() == '') {
					alert("Nom de la ville SVP");
					$("input[name=ville]").focus();
					return false;
				}
				if ($("input[name=code_postal]").val() == '') {
					alert("Code postal vide");
					$("input[name=code_postal]").focus();
					return false;
				}
				if ($("select[name=imposition] option:selected").val() == "") {
					alert("Saisissez votre montant d'imposition");
					return false;
				}
				if ($("select[name=annee_naissance] option:selected").val() == "" || $("select[name=mois_naissance] option:selected").val() == "" || $("select[name=jour_naissance] option:selected").val() == "") {
					alert("Saisissez votre date de naissance");
					return false;
				}
				return true;
			});

			$("table tr td.add_row strong").click(function () {
				$(this).slideUp('slow');
				$(this).parent().parent().next('tr').slideDown('slow');
			});



			/* formulaire */
			$("#mini").submit(function () {
				if ($("input[name=nom]").val() == '') {
					alert("Votre nom SVP?");
					$("input[name=nom]").focus();
					return false;
				}
				//if($("input[name=prenom]").val() == '') {alert("Vos prénoms SVP?");$("input[name=prenom]").focus();return false;}
				if ($("input[name=telephone]").val() == '') {
					alert("A quel numéro vous êtes joignable?");
					$("input[name=telephone]").focus();
					return false;
				}
				var emailReg = /^([\w\-\.]+@([\w\-]+\.)+[\w]{2,4})?$/;
				if ($("input[name=mail_emprunteur]").val() == '') {
					alert("Il nous faut une adresse mail pour vous envoyer les devis.");
					$("input[name=mail_emprunteur]").focus();
					return false;
				}
				if (!emailReg.test($("input[name=mail_emprunteur]").val())) {
					alert("Saisisez une adresse mail valide pour vous envoyer les devis!!!");
					$("input[name=mail_emprunteur]").focus();
					return false;
				}
				if ($("input[name=ville]").val() == '') {
					alert("Nom de la ville SVP");
					$("input[name=ville]").focus();
					return false;
				}
				if ($("input[name=code_postal]").val() == '') {
					alert("Code postal vide");
					$("input[name=code_postal]").focus();
					return false;
				}
				return true;
			});




			/* assurance_pret */
			$("#assurance-credit").submit(function () {
				// variables
				var alert_prefix = 'Attention ! Information demandée ...\n\n';
				var dobReg = /^(0?[1-9]|[12][0-9]|3[01])[\-](0?[1-9]|1[0-2])[\-](19|20)\d{2}$/;
				var emailReg = /^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,6})$/;
				var code_postalReg = /^(([9]{2})|(0[1-9]|[1-8][0-9]|9[0-5]|9[7-8])[0-9]{3})$/;
				var telephone_fixReg = /^(0[1234589]\d{8})$/;
				var telephone_gsmReg = /^(0[67]\d{8})$/;
				var positiveNumber_DecimalReg = /^[1-9][0-9]*([.,][0-9]+)?$/;
				var positiveNumberReg = /^([1-9][0-9]+)$/;
				var text_nomprenomReg = /[0-9!#$%&§*+\/=?^_`".{\\|}~]+/;

				// checks
				if ($.trim($("input[name=nom]").val()) == '') {
					alert(alert_prefix + $("input[name=nom]").attr('title'));
					$("input[name=nom]").focus();
					return false;
				}
				if ($.trim($("input[name=prenom]").val()) == '') {
					alert(alert_prefix + $("input[name=prenom]").attr('title'));
					$("input[name=prenom]").focus();
					return false;
				}
				if ($.trim($("input[name=datenaissance]").val()) == '') {
					alert(alert_prefix + $("input[name=datenaissance]").attr('title'));
					$("input[name=datenaissance]").focus();
					return false;
				}
				if (!dobReg.test($("input[name=datenaissance]").val())) {
					alert(alert_prefix + $("input[name=datenaissance]").attr('title'));
					$("input[name=datenaissance]").focus();
					return false;
				}
				if ($("input[name=profession]").val() == '') {
					alert(alert_prefix + $("input[name=profession]").attr('title'));
					$("input[name=profession]").focus();
					return false;
				}

				if ($.trim($("input[name=nom_coemprunteur]").val()) != '' && $.trim($("input[name=prenom_coemprunteur]").val()) == '') {
					alert(alert_prefix + $("input[name=prenom_coemprunteur]").attr('title'));
					$("input[name=prenom_coemprunteur]").focus();
					return false;
				}
				if ($.trim($("input[name=nom_coemprunteur]").val()) == '' && $.trim($("input[name=prenom_coemprunteur]").val()) != '') {
					alert(alert_prefix + $("input[name=nom_coemprunteur]").attr('title'));
					$("input[name=nom_coemprunteur]").focus();
					return false;
				}
				if ($.trim($("input[name=nom_coemprunteur]").val()) != '' || $.trim($("input[name=prenom_coemprunteur]").val()) != '') {
					if ($("input[name=civilite_coemprunteur]:radio:checked").length == 0) {
						alert(alert_prefix + 'Civilité co-emprunteur');
						$("input[name=civilite_coemprunteur]:radio:first").focus();
						return false;
					}
					if ($("input[name=datenaissance_coemprunteur]").val() == '') {
						alert(alert_prefix + $("input[name=datenaissance_coemprunteur]").attr('title'));
						$("input[name=datenaissance_coemprunteur]").focus();
						return false;
					}
					if (!dobReg.test($("input[name=datenaissance_coemprunteur]").val())) {
						alert(alert_prefix + $("input[name=datenaissance_coemprunteur]").attr('title'));
						$("input[name=coemprunteur_date_naissance]").focus();
						return false;
					}
					if ($("input[name=profession_coemprunteur]").val() == '') {
						alert(alert_prefix + $("input[name=profession_coemprunteur]").attr('title'));
						$("input[name=profession_coemprunteur]").focus();
						return false;
					}
					if ($('select[name=statut_coemprunteur] option:selected').val() == '') {
						alert(alert_prefix + $("select[name=statut_coemprunteur]").attr('title'));
						$("select[name=statut_coemprunteur]").focus();
						return false;
					}
					if ($("input[name=fumeur_coemprunteur]:radio:checked").length == 0) {
						alert(alert_prefix + 'Co-emprunteur : fumeur ?');
						$("input[name=fumeur_coemprunteur]:radio:first").focus();
						return false;
					}
					if ($("input[name=manuel_coemprunteur]:radio:checked").length == 0) {
						alert(alert_prefix + 'Co-emprunteur : travail manuel ?');
						$("input[name=manuel_coemprunteur]:radio:first").focus();
						return false;
					}
					if ($("input[name=hauteur_coemprunteur]:radio:checked").length == 0) {
						alert(alert_prefix + 'Co-emprunteur : travail en hauteur ?');
						$("input[name=hauteur_coemprunteur]:radio:first").focus();
						return false;
					}
					if ($("input[name=nbkm_coemprunteur]:radio:checked").length == 0) {
						alert(alert_prefix + 'Co-emprunteur : plus de 1500 km par an ?');
						$("input[name=nbkm_coemprunteur]:radio:first").focus();
						return false;
					}
				}

				if ($.trim($("input[name=adresse]").val()) == '') {
					alert(alert_prefix + $("input[name=adresse]").attr('title'));
					$("input[name=adresse]").focus();
					return false;
				}
				if ($("input[name=codepostal]").val() < 1) {
					alert(alert_prefix + $("input[name=codepostal]").attr('title'));
					$("input[name=codepostal]").focus();
					return false;
				}
				if (!code_postalReg.test($("input[name=codepostal]").val())) {
					alert(alert_prefix + $("input[name=codepostal]").attr('title'));
					$("input[name=codepostal]").focus();
					return false;
				}
				if ($.trim($("input[name=ville]").val()) == '') {
					alert(alert_prefix + $("input[name=ville]").attr('title'));
					$("input[name=ville]").focus();
					return false;
				}
				if ($("input[name=telephone]").val() != '' && !telephone_fixReg.test($("input[name=telephone]").val())) {
					alert(alert_prefix + $("input[name=telephone]").attr('title'));
					$("input[name=telephone]").val('');
					$("input[name=telephone]").focus();
					return false;
				}
				if ($("input[name=mobile]").val() != '' && !telephone_gsmReg.test($("input[name=mobile]").val())) {
					alert(alert_prefix + $("input[name=mobile]").attr('title'));
					$("input[name=telephone_gsm]").val('');
					$("input[name=telephone_gsm]").focus();
					return false;
				}
				if (!telephone_fixReg.test($("input[name=telephone]").val()) && !telephone_gsmReg.test($("input[name=mobile]").val())) {
					alert(alert_prefix + $("input[name=telephone]").attr('title'));
					$("input[name=telephone]").focus();
					return false;
				}
				if ($("input[name=email]").val() == '') {
					alert(alert_prefix + "Il nous faut une adresse mail pour vous envoyer les devis.");
					$("input[name=email]").focus();
					return false;
				}
				if (!emailReg.test($("input[name=email]").val())) {
					alert(alert_prefix + $("input[name=email]").attr('title'));
					$("input[name=email]").focus();
					return false;
				}


				if ($('select[name=nb_prets] option:selected').val() > 0) {
					if ($("input[name=montant_total_prets]").val() < 1000) {
						alert(alert_prefix + $("input[name=montant_total_prets]").attr('title'));
						$("input[name=montant_total_prets]").focus();
						return false;
					}
					if (!positiveNumberReg.test($("input[name=montant_total_prets]").val())) {
						alert(alert_prefix + $("input[name=montant_total_prets]").attr('title'));
						$("input[name=montant_total_prets]").focus();
						return false;
					}
				}


				// disable multiple submits
				$(this).find("input[type=submit]").attr('disabled', 'disabled').attr('title', 'Traitement en cours, veuillez patienter quelques instants').val('Patientez...');
				$(this).attr('style', 'background-color:#E1E1E1; border:1px solid silver');

				// return
				return true;
			});


			/* onkeypress - only numeric keys */
			function isNumberKey(event) {
				var charCode = (event.which) ? event.which : event.keyCode

				var ua = navigator.userAgent.toLowerCase();
				var isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");

				if ((isAndroid) || (ua.match(/iPhone/i)) || (ua.match(/iPod/i))) {
					return charCode;
				}

				if (((charCode >= 32) && (charCode <= 47)) || ((charCode >= 58) && (charCode <= 255))) {
					if (event.which) {
						event.preventDefault();
					} else {
						event.returnValue = false;
					}
				} else {
					return charCode;
				}
			}

});	