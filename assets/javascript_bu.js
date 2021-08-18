<!--
$(document).ready(function () {

    // default
    // si authentifié
    if($('div#account ul').length) {
        $("form#miniv2012").remove();
        $("div#account").toggle();
        var _text_h5 = $('div.miniform h6').parent().find('h5').html();
        $('div.miniform h6').parent().find('h5').html($('div.miniform h6').html());
        $('div.miniform h6').html(_text_h5).attr('title','Vous êtes déjà inscrit(e) !');
    }
    // si non
    else {
        $('div#account form a.switch').click(function(){ $('div#account form').toggle(); });

        $('div.miniform h6').click(function(){
            $("form#miniv2012").toggle();
            $("div#account").toggle();
            var _text_h5 = $(this).parent().find('h5').html();
            $(this).parent().find('h5').html($(this).html());
            $(this).html(_text_h5);
        });
    }


    $("form[name=check_login]").submit(function() {
        var emailReg = /^([\w\-\.]+@([\w\-]+\.)+[\w]{2,4})?$/;
        if($("form[name=check_login] input[name$=email]").val() == '') {alert("Veuillez saisir votre adresse mail !");$("form[name=check_login] input[name$=email]").focus();return false;}
        if(!emailReg.test($("form[name=check_login] input[name$=email]").val())) { alert("Saisisez une adresse mail valide !");$("form[name=check_login] input[name$=email]").focus();return false; }
        if($("form[name=check_login] input[name$=password]").val() == '') {alert("Veuillez rentrer le mot de passe ?");$("form[name=check_login] input[name$=password]").focus();return false;}
        return true;
    });

    $("form[name=reset_password]").submit(function() {
        var emailReg = /^([\w\-\.]+@([\w\-]+\.)+[\w]{2,4})?$/;
        if($("form[name=reset_password] input[name$=email]").val() == '') {alert("Veuillez saisir votre adresse mail !");$("form[name=reset_password] input[name$=email]").focus();return false;}
        if(!emailReg.test($("form[name=reset_password] input[name$=email]").val())) { alert("Saisisez une adresse mail valide !");$("form[name=reset_password]input[name$=email]").focus();return false; }
        return true;
    });












    // logement
    if($('input[name="logement"]:checked').val() == 'proprietaire') {
        $('form#v2012 fieldset table tr.si_loc').hide();
        $('form#v2012 fieldset table tr.si_proprietaire').show();
    }
    else if($('input[name="logement"]:checked').val() == 'locataire') {
        $('form#v2012 fieldset table tr.si_proprietaire').hide();
        $('form#v2012 fieldset table tr.si_loc').show();
    }
    else if($('input[name="logement"]:checked').val() == 'heberge') {
        $('form#v2012 fieldset table tr.si_proprietaire').hide();
        $('form#v2012 fieldset table tr.si_loc').show();
    }
    // logement
    $('form#v2012 fieldset table tr td input[name="logement"]').change(function(){
        if($(this).val() == 'proprietaire') {
            $('form#v2012 fieldset table tr.si_loc').hide();
            $('form#v2012 fieldset table tr.si_proprietaire').show();
        }
        else if($(this).val() == 'locataire') {
            $('form#v2012 fieldset table tr.si_proprietaire').hide();
            $('form#v2012 fieldset table tr.si_loc').show();
        }
        else if($(this).val() == 'heberge') {
            $('form#v2012 fieldset table tr.si_proprietaire').hide();
            $('form#v2012 fieldset table tr.si_loc').show();
        }
    });
    $('form#v2012 fieldset table tr td input[name="c_nom"]').change(function(){
        if($(this).val() != '') {
            $('form#v2012 fieldset table tr td.si_coemp').toggle();
        }
        else {
            $('form#v2012 fieldset table tr td.si_coemp').toggle();
        }
    });








    /* formulaire */
    $("form#miniv2012").submit(function() {
        if($("input[name=nom]").val() == '') {alert("Votre nom SVP?");$("input[name=nom]").focus();return false;}
        //if($("input[name=prenom]").val() == '') {alert("Vos prénoms SVP?");$("input[name=prenom]").focus();return false;}
        if($("input[name=telephone]").val() == '') {alert("A quel numéro vous êtes joignable?");$("input[name=telephone]").focus();return false;}
        var emailReg = /^([\w\-\.]+@([\w\-]+\.)+[\w]{2,4})?$/;
        if($("input[name=mail_emprunteur]").val() == '') {alert("Il nous faut une adresse mail pour vous envoyer les devis.");$("input[name=mail_emprunteur]").focus();return false;}
        if(!emailReg.test($("input[name=mail_emprunteur]").val())) { alert("Saisisez une adresse mail valide pour vous envoyer les devis!!!");$("input[name=mail_emprunteur]").focus();return false; }
        if($("input[name=ville]").val() == '') {alert("Nom de la ville SVP");$("input[name=ville]").focus();return false;}
        if($("input[name=code_postal]").val() == '') {alert("Code postal vide");$("input[name=code_postal]").focus();return false;}
        return true;
    });


    /* formulaire */
    $("form#v2012").submit(function() {
        if($("input[name=emprunteur_nom]").val() == '') {alert("Votre nom SVP");$("input[name=emprunteur_nom]").focus();return false;}
        if($("input[name=emprunteur_prenom]").val() == '') {alert("Vos prénoms SVP");$("input[name=emprunteur_prenom]").focus();return false;}
        if($("input[name=e_date_naissance]").val() == '') {alert("Votre date de naissance SVP");$("input[name=e_date_naissance]").focus();return false;}
        if($("input[name=adresse]").val() == '') {alert("Veuillez nous indiquer votre adresse postale");$("input[name=adresse]").focus();return false;}
        if($("input[name=code_postal]").val() == '') {alert("Code postal vide");$("input[name=code_postal]").focus();return false;}
        if($("input[name=ville]").val() == '') {alert("Nom de la ville SVP");$("input[name=ville]").focus();return false;}
        if($("input[name=telephone_fix]").val() == '' && $("input[name=telephone_gsm]").val() == '') {
            alert("A quel numéro êtes-vous joignable ?");
            $("input[name=telephone_gsm]").focus();
            return false;
        }
        var emailReg = /^([\w\-\.]+@([\w\-]+\.)+[\w]{2,4})?$/;
        if($("input[name=mail_emprunteur]").val() == '') {alert("Il nous faut une adresse mail pour vous envoyer les devis.");$("input[name=mail_emprunteur]").focus();return false;}
        if(!emailReg.test($("input[name=mail_emprunteur]").val())) { alert("Saisisez une adresse mail valide pour vous envoyer les devis!!!");$("input[name=mail_emprunteur]").focus();return false; }
        if($("input[name=e_revenus_nets_imposables]").val() == '') {alert("Veuillez nous indiquer vos revenus NET");$("input[name=e_revenus_nets_imposables]").focus();return false;}
        return true;
    });


	$("table tr td.add_row strong").click(function(){
	   $(this).slideUp('slow');
       $(this).parent().parent().next('tr').slideDown('slow');
	});

    /* assurance_pret */
    $("form#assurance_pret").submit(function() {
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
        if($.trim($("input[name=nom]").val()) == '') {alert(alert_prefix+$("input[name=nom]").attr('title'));$("input[name=nom]").focus();return false;}
        if($.trim($("input[name=prenom]").val()) == '') {alert(alert_prefix+$("input[name=prenom]").attr('title'));$("input[name=prenom]").focus();return false;}
        if($.trim($("input[name=datenaissance]").val()) == '') {alert(alert_prefix+$("input[name=datenaissance]").attr('title'));$("input[name=datenaissance]").focus();return false;}
        if(!dobReg.test($("input[name=datenaissance]").val())) { alert(alert_prefix+$("input[name=datenaissance]").attr('title'));$("input[name=datenaissance]").focus();return false; }
        if($("input[name=profession]").val() == '') {alert(alert_prefix+$("input[name=profession]").attr('title'));$("input[name=profession]").focus();return false;}

        if($.trim($("input[name=nom_coemprunteur]").val()) != '' && $.trim($("input[name=prenom_coemprunteur]").val()) == '') {
            alert(alert_prefix+$("input[name=prenom_coemprunteur]").attr('title'));$("input[name=prenom_coemprunteur]").focus();return false;
        }
        if($.trim($("input[name=nom_coemprunteur]").val()) == '' && $.trim($("input[name=prenom_coemprunteur]").val()) != '') {
            alert(alert_prefix+$("input[name=nom_coemprunteur]").attr('title'));$("input[name=nom_coemprunteur]").focus();return false;
        }
        if($.trim($("input[name=nom_coemprunteur]").val()) != '' || $.trim($("input[name=prenom_coemprunteur]").val()) != '' ) {
            if($("input[name=civilite_coemprunteur]:radio:checked").length == 0){alert(alert_prefix+'Civilité co-emprunteur');$("input[name=civilite_coemprunteur]:radio:first").focus();return false;}
            if($("input[name=datenaissance_coemprunteur]").val() == '') {alert(alert_prefix+$("input[name=datenaissance_coemprunteur]").attr('title'));$("input[name=datenaissance_coemprunteur]").focus();return false;}
            if(!dobReg.test($("input[name=datenaissance_coemprunteur]").val())) { alert(alert_prefix+$("input[name=datenaissance_coemprunteur]").attr('title'));$("input[name=coemprunteur_date_naissance]").focus();return false; }
            if($("input[name=profession_coemprunteur]").val() == '') {alert(alert_prefix+$("input[name=profession_coemprunteur]").attr('title'));$("input[name=profession_coemprunteur]").focus();return false;}
            if($('select[name=statut_coemprunteur] option:selected').val() == '') {alert(alert_prefix+$("select[name=statut_coemprunteur]").attr('title'));$("select[name=statut_coemprunteur]").focus();return false;}
            if($("input[name=fumeur_coemprunteur]:radio:checked").length == 0){alert(alert_prefix+'Co-emprunteur : fumeur ?');$("input[name=fumeur_coemprunteur]:radio:first").focus();return false;}
            if($("input[name=manuel_coemprunteur]:radio:checked").length == 0){alert(alert_prefix+'Co-emprunteur : travail manuel ?');$("input[name=manuel_coemprunteur]:radio:first").focus();return false;}
            if($("input[name=hauteur_coemprunteur]:radio:checked").length == 0){alert(alert_prefix+'Co-emprunteur : travail en hauteur ?');$("input[name=hauteur_coemprunteur]:radio:first").focus();return false;}
            if($("input[name=nbkm_coemprunteur]:radio:checked").length == 0){alert(alert_prefix+'Co-emprunteur : plus de 1500 km par an ?');$("input[name=nbkm_coemprunteur]:radio:first").focus();return false;}
        }

        if($.trim($("input[name=adresse]").val()) == '') {alert(alert_prefix+$("input[name=adresse]").attr('title'));$("input[name=adresse]").focus();return false;}
        if($("input[name=codepostal]").val() < 1) {alert(alert_prefix+$("input[name=codepostal]").attr('title'));$("input[name=codepostal]").focus();return false;}
        if(!code_postalReg.test($("input[name=codepostal]").val())) {alert(alert_prefix+$("input[name=codepostal]").attr('title'));$("input[name=codepostal]").focus();return false;}
        if($.trim($("input[name=ville]").val()) == '') {alert(alert_prefix+$("input[name=ville]").attr('title'));$("input[name=ville]").focus();return false;}
        if($("input[name=telephone]").val() != '' && !telephone_fixReg.test($("input[name=telephone]").val())) {alert(alert_prefix+$("input[name=telephone]").attr('title'));$("input[name=telephone]").val('');$("input[name=telephone]").focus();return false;}
        if($("input[name=mobile]").val() != '' && !telephone_gsmReg.test($("input[name=mobile]").val())) {alert(alert_prefix+$("input[name=mobile]").attr('title'));$("input[name=telephone_gsm]").val('');$("input[name=telephone_gsm]").focus();return false;}
        if(!telephone_fixReg.test($("input[name=telephone]").val()) && !telephone_gsmReg.test($("input[name=mobile]").val())) {alert(alert_prefix+$("input[name=telephone]").attr('title'));$("input[name=telephone]").focus();return false;}
        if($("input[name=email]").val() == '') {alert(alert_prefix+"Il nous faut une adresse mail pour vous envoyer les devis.");$("input[name=email]").focus();return false;}
        if(!emailReg.test($("input[name=email]").val())) { alert(alert_prefix+$("input[name=email]").attr('title'));$("input[name=email]").focus();return false; }


        if($('select[name=nb_prets] option:selected').val() > 0) {
            if($("input[name=montant_total_prets]").val() < 1000) {alert(alert_prefix+$("input[name=montant_total_prets]").attr('title'));$("input[name=montant_total_prets]").focus();return false;}
            if(!positiveNumberReg.test($("input[name=montant_total_prets]").val())) {alert(alert_prefix+$("input[name=montant_total_prets]").attr('title'));$("input[name=montant_total_prets]").focus();return false;}
        }


        // disable multiple submits
        $(this).find("input[type=submit]").attr('disabled', 'disabled').attr('title', 'Traitement en cours, veuillez patienter quelques instants').val('Patientez...');
        $(this).attr('style', 'background-color:#E1E1E1; border:1px solid silver');

        // return
        return true;
    });

    /* formulaire */
    $("form#temoignage").submit(function() {
        if($("input[name=courtier]").val() == '') {alert("Veuillez indiquer le nom du courtier/organisme ?");$("input[name=courtier]").focus();return false;}
        if($("textarea[name=contenu]").val() == '') {alert("Quel est votre témoignage ?");$("textarea[name=contenu]").focus();return false;}
        return true;
    });






    var showChar = 130;
    var ellipsestext = "<em>.....</em>";
    var moretext = "+"; //"lire plus";
    var lesstext = "-"; //"fermer";
    $('div.temoignage p').each(function() {
        var content = $(this).html();
        if(content.length + 20 > showChar) {
            var c = content.substr(0, showChar);
            var h = content.substr(showChar, content.length - showChar);
            var html = c + ellipsestext + '<span>' + h + '</span><br /><a href="javascript:void(0);">' + moretext + '</a>';
            $(this).html(html);
        }
    });

    $("div.temoignage p a").click(function(){
        if($(this).html() == moretext) {
            if(typeof $(this).parent().parent().find('a.r').attr('href') != 'undefined') {
                $(this).attr('href', $(this).parent().parent().find('a.r').attr('href'));
                return true;
            }
            $(this).parent().find('span').fadeIn('slow');
            $(this).parent().find('em').hide();
            $(this).delay('500').html(lesstext);
        }
        else if($(this).html() == lesstext) {
            $(this).parent().find('span').fadeOut('fast');
            $(this).parent().find('em').show();
            $(this).delay('500').html(moretext);
        }
        return false;
    });




    if($('div#flash').length) {
        $("div#flash div").click(function(){
            window.location = $(this).find('a').attr('href');
            return;
        });
    }

    /*
    frameRate	24	Number of movements/frames per second
    speed	1	Number of pixels moved per frame, in 'loop' mode must be divisible by total width of scroller
    orientation	'horizontal'	'horizontal or 'vertical' - not to be confused with device orientation
    direction	'forwards'	'forwards' or 'backwards'
    auto	true	Automatic scrolling, use false for button controls
    autoMode	'loop'	auto = true, 'loop' or 'bounce', (disables buttons)
    manualMode	'end'	auto = false, 'loop' or 'end' (end-to-end)
    pauseOnHover	true	Pause scroll on hover (auto only)
    pauseOnTouch	true	Touch enabled devices only (auto only)
    pauseButton	false	Creates a pause button (auto only)
    startOnLoad	false	Init plugin on window.load (to allow for image loading etc)
    */

    $("#partenaires").simplyScroll({
        //frameRate: 30,
        //orientation: 'horizontal',
        direction: 'forwards',
        //auto: true,
        //autoMode: 'loop',
        pauseOnHover: true,
        //startOnLoad: false,
        speed: 1
    });

});


/* onkeypress - only numeric keys */
function isNumberKey(event) {
    var charCode = (event.which) ? event.which : event.keyCode

    var ua = navigator.userAgent.toLowerCase();
    var isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");

    if((isAndroid) || (ua.match(/iPhone/i)) || (ua.match(/iPod/i))) {
        return charCode;
    }

    if (((charCode >= 32) && (charCode <= 47)) || ((charCode >= 58) && (charCode<=255))) {
    	if(event.which) { event.preventDefault(); }
    	else { event.returnValue=false; }
    }
    else { return charCode; }
}

//-->