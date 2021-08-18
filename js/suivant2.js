$(document).ready(function () {
    var buttons = $("button"); //bouton suivant et precendant
    var buttonNext = $(".suivant"); // bouton suivant
    var buttonBefore = $(".precedant"); //bouton precedant
    var inputButton = $(".text-center .btn"); //  input de type radio
    var valider = 0; // variable pour les verification est barre progrsession
    var coe; //variable pour co-emprunteur
    var immo;
    var nextLogement; //variable attribut go selon si il est proprietaire ou locataire...
    var ident;
    $('#b9').click(function () {
        $.ajax({
            type: 'POST',
            url: 'send2.php',
            data: $('#formulaires').serialize(),
            success: function (html) { // Je récupère la réponse du fichier PHP
                $("input[name='ident']").val(html);
            },
            error: function () {
              $("input[name='ident']").val('Probleme d\'enregistrement');
            }
        });
    });



    $(".immo .btn").click(function () {
        immo = $(this).children().attr('id');
    });
    Amorcage();

    //des qu'un bouton est cliquer appele des fonctions verification() et gotoSection()
    buttonNext.click(function () {
        var boutonId = $(this).attr('id');
        var attributId = $(this).parents('fieldset').attr('id');
        verfication(boutonId, attributId);
        var attributGo = $(this).attr('go');
        gotoSection(attributGo, attributId);
    });

    buttonBefore.click(function () {
        var attributId = $(this).parents('fieldset').attr('id');
        var attributGo = $(this).attr('go');
        if (buttons.hasClass('processing')) return;
        buttons.addClass('processing');
        valider -= 1;
        progressbar();
        $('.alerterreur').text('');
        $('.has-error').removeClass('has-error');
        gotoSection(attributGo, attributId);

    });

    //permet d'allé a l'autre section en cliquant sur les radios bouttons
    inputButton.click(function () {
        if (buttons.hasClass('processing')) return;
        buttons.addClass('processing');
        valider += 1;
        progressbar();
        var attributGo = $(this).children().attr('go');
        var attributId = $(this).parents('fieldset').attr('id');
        gotoSection(attributGo, attributId);
    });



    //Amorcage du defilement des sections
    function Amorcage() {
        $('#formulaires fieldset').not($('#situationImmo')).hide();
    }

    // Défilement des sections grace au bouton
    function gotoSection(go, id) {
        if (go !== id) {
            $('#formulaires fieldset:not(#' + id + ')').hide();
            $('#' + id).fadeOut(200, 'swing',
                function () {
                    $('#' + go).fadeIn(400, 'linear',
                        function () {
                            buttons.removeClass('processing');
                        });
                });
        }
    }

    //masque la section pret immo si l'utilisateur n'est pa proprietaire.
    $("input[name=statut]").change(function () {
        if ($(this).val() === "proprietaire") {
            $('#bienimmo').show();
            $('#loyer').hide();
            $("#hideImmoS").attr('go', "pretImmo");
            $("#pretConso .precedant").attr('go', "pretImmo");
            nextLogement = "pretImmo";
        } else {
            $('#bienimmo').hide();
            $('#loyer').show();
            $("#hideImmoS").attr('go', "pretConso");
            $("#pretConso .precedant").attr('go', "personelles2");
            nextLogement = "pretConso";
        }
    });
    $("input[name=conjoint]").change(function () {
        if ($(this).val() === "non") {
            $('#coemprunteurR').hide();
            $('#coemprunteurE').hide();
            $('#coprenom').hide();
            $('#conom').hide();
            $('.votre').text("");
            coe = "non";
        } else {
            $('#coemprunteurR').show();
            $('#coemprunteurE').show();
            $('#coprenom').show();
            $('#conom').show();
            $('.votre').text("Le vôtre");
            coe = "oui";
        }
    });
    // fonction qui gere la la barre de progresse
    function progressbar() {
            $('firstBar').hide();
            var max = 10;
            if (immo === "statut3") {
                $(".progress-bar").attr('aria-valuemax', '10');
                $("#pretConso .progress-bar").attr('aria-valuenow', '9');
                $("#commentaire .progress-bar").attr('aria-valuenow', '10');
            } else {
                $(".progress-bar").attr('aria-valuemax', '9');
                $("#pretConso .progress-bar").attr('aria-valuenow', '8');
                $("#commentaire .progress-bar").attr('aria-valuenow', '9');
                max = 9;
            }
            var pourcentage = (100 * valider) / max;
            pourcentage = Math.round(pourcentage);
            $(".progress").next().remove();
            $(".progress").after('<p>Progression ' + pourcentage + '%</p>');
            $('.progress-bar').attr('style', 'width: ' + pourcentage + '%;');
        }
        //empeche l'envoi du formulaire avant la fin.
    $("#formulaires").submit(function () {
        if (valider !== parseInt($(".progress-bar").attr('aria-valuemax'))) {
            return false;
        } else {
            return true;
        }
    });

    //permet de verifier les entré emis par l'utilisateur
    function verfication(bId, id, go) {
        var messageErreur = "Veuillez bien remplir avec des chiffres.";
        if (valider === 0) {
            $('#alerthabitat').text('');
            if ($('#situationImmo input[type=radio]:checked').length === 0) {
                $('#' + bId).attr('go', id);
                $('#alerthabitat').text('Veuillez choisir parmi les trois choix ');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', 'conjoint');
            }
        } else if (valider === 1) {
            $('#alertconj').text('');
            if ($('#conjoint input[type=radio]:checked').length === 0) {
                $('#' + bId).attr('go', id);
                $('#alertconj').text('Veuillez choisir une réponse');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', 'ficp');
            }
        } else if (valider === 2) {
            $('#alertficp').text('');
            if ($('#ficp input[type=radio]:checked').length === 0) {
                $('#' + bId).attr('go', id);
                $('#alertficp').text('Veuillez choisir une réponse');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', 'coordonees');
            }
        } else if (valider === 3) {
            $('#alertnom').text('');
            $('#alertprenom').text('');
            $('#alertnomco').text('');
            $('#alertprenomco').text('');
            $('#alertnom').parents('div .col-sm-4').removeClass('has-error');
            $('#alertprenom').parents('div .col-sm-4').removeClass('has-error');
            $('#alertnomco').parents('div .col-sm-4').removeClass('has-error');
            $('#alertprenomco').parents('div .col-sm-4').removeClass('has-error');
            if ($("input[id=nom]").val().length === 0) {
                $('#' + bId).attr('go', id);
                $('#alertnom').text(' Veuillez bien remplir votre nom');
                $('#alertnom').parents('div .col-sm-4').addClass('has-error');
            } else if ($("input[id=prenom]").val().length === 0) {
                $('#' + bId).attr('go', id);
                $('#alertprenom').text(' Veuillez bien remplir votre prenom');
                $('#alertprenom').parents('div .col-sm-4').addClass('has-error');
            } else if ($("input[id=nomco]").val().length === 0 && coe === "oui") {
                $('#' + bId).attr('go', id);
                $('#alertnomco').text(' Veuillez bien remplir le nom');
                $('#alertnomco').parents('div .col-sm-4').addClass('has-error');
            } else if ($("input[id=prenomco]").val().length === 0 && coe === "oui") {
                $('#' + bId).attr('go', id);
                $('#alertprenomco').text(' Veuillez bien remplir le prenom');
                $('#alertprenomco').parents('div .col-sm-4').addClass('has-error');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', 'coordonees2');
            }
        } else if (valider === 4) {
            $('#alertadresse').text('');
            $('#alertcp').text('');
            $('#alertville').text('');
            $('#alertadresse').parents('div .col-sm-5').removeClass('has-error');
            $('#alertcp').parents('div .col-sm-4').removeClass('has-error');
            $('#alertville').parents('div .col-sm-5').removeClass('has-error');
            if ($("input[id=adresse]").val().length === 0) {
                $('#' + bId).attr('go', id);
                $('#alertadresse').text('Veuillez bien remplir votre adresse');
                $('#alertadresse').parents('div .col-sm-5').addClass('has-error');
            } else if (!$('input[id=postal_code]').val().match(/^[0-9]{5,5}$/i)) {
                $('#' + bId).attr('go', id);
                $('#alertcp').text("Veuillez bien remplir votre code postale.");
                $('#alertcp').parents('div .col-sm-4').addClass('has-error');
            } else if ($("input[id=locality]").val().length === 0) {
                $('#' + bId).attr('go', id);
                $('#alertville').text('Veuillez bien remplir votre ville');
                $('#alertville').parents('div .col-sm-5').addClass('has-error');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', 'coordonees3');

            }
        } else if (valider === 5) {
            $('#alerttel').text('');
			$('#alerttel_gsm').text('');
            $('#alertmail').text('');
            $('#alerttel').parents('div .col-sm-5').removeClass('has-error');
			$('#alerttel_gsm').parents('div .col-sm-5').removeClass('has-error');
            $('#alertmail').parents('div .col-sm-5').removeClass('has-error');
            if (!$('input[id=telephone_fix]').val().match(/^(01|02|03|04|05|06|07|08|09)[0-9]{8}$/i) 
				&& !$('input[id=telephone_gsm]').val().match(/^(01|02|03|04|05|06|07|08|09)[0-9]{8}$/i)
			){
				if ($('input[id=telephone_fix]').val()=='' && $('input[id=telephone_gsm]').val()==''){
					$('#' + bId).attr('go', id);
					$('#alerttel').text('Veuillez entrez un numero de telephone');
					$('#alerttel').parents('div .col-sm-5').addClass('has-error');
				}
				if ($('input[id=telephone_fix]').val()!='' && !$('input[id=telephone_fix]').val().match(/^(01|02|03|04|05|06|07|08|09)[0-9]{8}$/i)){
					$('#' + bId).attr('go', id);
					$('#alerttel').text('Veuillez entrez un vrai numero de telephone');
					$('#alerttel').parents('div .col-sm-5').addClass('has-error');
				}
				if ($('input[id=telephone_gsm]').val()!='' && !$('input[id=telephone_gsm]').val().match(/^(01|02|03|04|05|06|07|08|09)[0-9]{8}$/i)){
					$('#' + bId).attr('go', id);
					$('#alerttel_gsm').text('Veuillez entrez un vrai numero de telephone');
					$('#alerttel_gsm').parents('div .col-sm-5').addClass('has-error');
				}
            } else if (!$('input[id=courriel]').val().match(/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/i)) {
                $('#' + bId).attr('go', id);
                $('#alertmail').text('Veuillez entrez une vrai adresse e-mail');
                $('#alertmail').parents('div .col-sm-5').addClass('has-error');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', 'personelles');
            }
        } else if (valider === 6) {
            $('#alertdate').text('');
            $('#alertdate').parents('div .col-sm-3').removeClass('has-error');
            if (!$('input[id=annees]').val().match(/^([1-2](0|9)[0-9][0-9])$/i)) {
                $('#' + bId).attr('go', id);
                $('#alertdate').text('Veuillez entrez une vrai date de naissance.');
                $('#alertdate').parents('div .col-sm-3').addClass('has-error');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', 'personelles2');
            }
        } else if (valider === 7) {
            $('#alertrevenus').text('');
            $('#alertrevenusco').text('');
            $('#alertautresrevenus').text('');
            $('#alertbienimmo').text('');
            $('#alertloyer').text('');
            $('#alertrevenus').parents('div .col-sm-4').removeClass('has-error');
            $('#alertrevenusco').parents('div .col-sm-4').removeClass('has-error');
            $('#alertautresrevenus').parents('div .col-sm-4').removeClass('has-error');
            $('#alertloyer').parents('div .col-sm-4').removeClass('has-error');
            $('#alertbienimmo').parents('div .col-sm-4').removeClass('has-error');
            if (!$.isNumeric($('input[id=revenus]').val())) {
                $('#' + bId).attr('go', id);
                $('#alertrevenus').text(messageErreur);
                $('#alertrevenus').parents('div .col-sm-4').addClass('has-error');
            } else if (!$.isNumeric($('input[id=revenus_co]').val()) && coe === "oui") {
                $('#' + bId).attr('go', id);
                $('#alertrevenusco').text(messageErreur);
                $('#alertrevenusco').parents('div .col-sm-4').addClass('has-error');
            } else if (!$.isNumeric($('input[id=autres_revenus]').val()) && $('input[id=autres_revenus]').val().length !== 0) {
                $('#' + bId).attr('go', id);
                $('#alertautresrevenus').text(messageErreur);
                $('#alertautresrevenus').parents('div .col-sm-4').addClass('has-error');
            } else if (!$.isNumeric($('input[id=montant_loyer]').val()) && $('input[id=montant_loyer]').val().length !== 0) {
                $('#' + bId).attr('go', id);
                $('#alertloyer').text(messageErreur);
                $('#alertloyer').parents('div .col-sm-4').addClass('has-error');
            } else if (!$.isNumeric($('input[id=valeur_bien_immobilier]').val()) && $("input[id=valeur_bien_immobilier]").val().length !== 0) {
                $('#' + bId).attr('go', id);
                $('#alertbienimmo').text(messageErreur);
                $('#alertbienimmo').parents('div .col-sm-4').addClass('has-error');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', nextLogement);
            }
        } else if (valider === 8 && immo === "statut3") {
            $('#alertimmo').text('');
            $('#alertimmo2').text('');
            $('#alertimmo').parents('div .col-sm-4').removeClass('has-error');
            $('#alertimmo').parents('div .col-sm-4').removeClass('has-error');
            if (!$.isNumeric($('input[id=immo_mois]').val()) && $("input[id=immo_mois]").val().length !== 0) {
                $('#' + bId).attr('go', id);
                $('#alertimmo').text(messageErreur);
                $('#alertimmo').parents('div .col-sm-4').addClass('has-error');
            } else if (!$.isNumeric($('input[id=immo_restant]').val()) && $("input[id=immo_restant]").val().length !== 0) {
                $('#' + bId).attr('go', id);
                $('#alertimmo2').text(messageErreur);
                $('#alertimmo2').parents('div .col-sm-4').addClass('has-error');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', 'pretConso');
            }
        } else if ((valider === 9 && immo === "statut3") || (valider === 8 && immo !== "statut3")) {
            $('#alertconso').text('');
            $('#alertcapitaux').text('');
            $('#alerttresorerie').text('');
            $('#alertconso').parents('div .col-sm-4').removeClass('has-error');
            $('#alertcapitaux').parents('div .col-sm-4').removeClass('has-error');
            $('#alerttresorerie').parents('div .col-sm-4').removeClass('has-error');
            if (!$.isNumeric($('input[id=conso_mois]').val()) && $("input[id=conso_mois]").val().length !== 0) {
                $('#' + bId).attr('go', id);
                $('#alertconso').text(messageErreur);
                $('#alertconso').parents('div .col-sm-4').addClass('has-error');
            } else if (!$.isNumeric($('input[id=conso_restant]').val()) && $("input[id=conso_restant]").val().length !== 0) {
                $('#' + bId).attr('go', id);
                $('#alertcapitaux').text(messageErreur);
                $('#alertcapitaux').parents('div .col-sm-4').addClass('has-error');
            } else if (!$.isNumeric($('input[id=tresorerie]').val()) && $("input[id=tresorerie]").val().length !== 0) {
                $('#' + bId).attr('go', id);
                $('#alerttresorerie').text(messageErreur);
                $('#alerttresorerie').parents('div .col-sm-4').addClass('has-error');
            } else {
                if (buttons.hasClass('processing')) return;
                buttons.addClass('processing');
                valider += 1;
                progressbar();
                $('#' + bId).attr('go', 'commentaire');
            }
        }
    };
});