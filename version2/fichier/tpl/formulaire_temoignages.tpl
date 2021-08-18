<form action="{{current_url}}" method="post" target="_self" enctype="application/x-www-form-urlencoded" id="temoignage">
    <fieldset>
        <legend>Votre témoignage</legend>
        <table cellpadding="0" cellspacing="5" class="_______table">
            <tr>
                <td title="Nom du courtier ou de l'organisme" style="width:200px!important">
                    <span>Nom du courtier :</span>
                </td>
                <td align="left">
                    {{form_nom_courtier}}
                </td>
            </tr>
            <tr>
                <td title="Montant total de tous vos mensualités avant">
                    <span>Mensualités avant (&euro; / mois) :</span>
                </td>
                <td align="left">
                    {{form_mens_avant}}
                </td>
            </tr>
            <tr>
                <td title="Montant de la nouvelle mensualité en euros">
                    <span>Nouvelle mensualité (&euro; / mois) :</span>
                </td>
                <td align="left">
                    {{form_mens_apres}}
                </td>
            </tr>
            <tr>
                <td title="Votre témoignage en quelques phrases" colspan="2">
                    <span>Message :</span>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="left">
                    {{form_textarea}}
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <p style="float: right;">
                        {{input_hidden}}
                        <input type="submit" value="Envoyer" title="Envoyez-nous votre témoignage" />
                    </p>
                </td>
            </tr>
        </table>
    </fieldset>
</form>