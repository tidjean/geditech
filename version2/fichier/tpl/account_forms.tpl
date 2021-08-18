<div id="account" style="display:none">
    <br clear="all" />
    <p>
        <br style="line-heighy:10px" />
        <strong>N.B.</strong> Pour béneficier d'un compte en ligne vous devez avoir fait une demande de rachat de prêt au préalable.
    </p>

    <form action="mon-compte.html" method="post" target="_self" enctype="application/x-www-form-urlencoded" name="check_login" accept-charset="utf-8">
        <label for="account_email">E-mail :</label>
        <input type="text" name="form,email" id="account_email" maxlength="100" title="Votre adresse mail" tabindex="20" />

        <label for="account_password">Passe :</label>
        <input type="password" name="form,password" id="account_password" maxlength="10" title="Le mot de passe" tabindex="21" />

        <a href="javascript:void(0);" class="switch" title="Identifiants perdus ?">Identifiants ?</a>

        <div class="submit">
            <input type="hidden" name="account" value="check_login" />
            <input type="submit" value="envoyer" title="Authentifiez-vous !" tabindex="22" />
        </div>
    </form>

    <form action="mon-compte.html" method="post" target="_self" enctype="application/x-www-form-urlencoded" name="reset_password" accept-charset="utf-8" style="display:none">
        <label for="account_email2">E-mail :</label>
        <input type="text" name="form,email" id="account_email2" maxlength="100" title="Votre adresse mail" tabindex="30" />

        <br /><br /><br /><br /><br />

        <a href="javascript:void(0);" class="switch" title="Identifiez-vous !">Identifiez-vous !</a>

        <div class="submit">
            <input type="hidden" name="account" value="reset_password" />
            <input type="submit" value="envoyer" title="Récupérer mon mot de passe !" tabindex="31" />
        </div>
    </form>
</div>
