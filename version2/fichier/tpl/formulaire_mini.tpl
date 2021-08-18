<div class="miniform">
    <h6 title="Pour béneficier d'un compte en ligne vous devez avoir fait un devis de rachat de prêt au préalable">Mon compte</h6>
    <h5>Mon devis<br/><span style="margin-left:-20px">de rachat credit</span></h5>
    <form action="formulaire.html" method="post" target="_self" enctype="application/x-www-form-urlencoded" id="miniv2012" title="Votre demande de rachat de crédit en ligne">

        <label for="v2012_nom" style="">Nom, Prénom</label>
        <input type="text" name="nom" id="v2012_nom" maxlength="60"  title="Votre nom et prénom(s)" tabindex="1" />

        <label for="v2012_telephone">Télephone</label> 
        <input type="text" name="telephone" id="v2012_telephone" maxlength="10" onkeypress="javascript:isNumberKey(event)" title="Indiquez le numéro de téléphone (uniquement des chiffres)" tabindex="2" />

        <label for="v2012_mail_emprunteur">E-mail</label>
        <input type="text" name="mail_emprunteur" id="v2012_mail_emprunteur" maxlength="100" title="Indiquez une adresse mail valide pour recevoir les propositions" tabindex="3" />

        <label for="v2012_ville">Ville</label>
        <input type="text" name="ville" id="v2012_ville" maxlength="30" title="Ville de votre domicile" tabindex="4" />

        <label for="v2012_code_postal">Code postal</label>
        <input type="text" name="code_postal" id="v2012_code_postal" maxlength="5" onkeypress="javascript:isNumberKey(event)" title="Code postal de votre domicile" style="width:110px" tabindex="5" />

        <div class="submit">
            <input type="submit" value="étape 2" title="Passez à la dernière étape" tabindex="6" />
        </div>

    </form>

    {{html_my_account}}

</div>
