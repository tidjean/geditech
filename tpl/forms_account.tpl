<div id="form_courtier_account">
    <!--
<img src="assets/logo.png" alt="GédiTECH" />
-->

    <form action="./" method="post" target="_self" enctype="application/x-www-form-urlencoded" name="check_login" accept-charset="utf-8" style="margin-top:-14px;">
        <table cellpadding="0" cellspacing="0" summary="table">
            <caption>Mon compte</caption>
            <tr>
                <td><span>Identifiant :</span></td>
                <td><input type="text" name="form,username" maxlength="100" title="Votre identifiant" /></td>
            </tr>
            <tr>
                <td><span>Mot de passe :</span></td>
                <td><input type="password" name="form,password" maxlength="10" title="Le mot de passe" /></td>
            </tr>
            <tr>
                <td colspan="2">
                    <a href="javascript:void(0);" class="switch" title="Identifiants perdus ?">Identifiants ?</a>
                    <p style="float:right">
                        <input type="submit" value="envoyer" title="Authentifiez-moi !!!" />
                    </p>
                </td>
            </tr>
        </table>
    </form>

    <form action="./" method="post" target="_self" enctype="application/x-www-form-urlencoded" name="reset_password" accept-charset="utf-8" style="display:none">
        <table cellpadding="0" cellspacing="0" summary="table">
            <caption>Identifiants oubliés</caption>
            <tr>
                <td><span>E-mail :</span></td>
                <td><input type="text" name="form,email" maxlength="100" title="Votre adresse mail" /></td>
            </tr>
            <tr>
                <td colspan="2">
                    <a href="javascript:void(0);" class="switch" title="Identifiez-vous !">Identifiez-vous</a>
                    <p style="float:right">
                        <input type="submit" value="envoyer" title="Générez un nouveau mot de passe." />
                    </p>
                </td>
            </tr>
        </table>
    </form>
</div>
