<table cellpadding="0" cellspacing="0" class="head">
    <caption>panneau de contrôle</caption>
    <thead>
        <tr>
            <th style="width:170px!important"><span>Bienvenue <em>{{username}}</em> !</span></th>
            <th>
                <ul>
                    <li><a href="./">accueil</a></li>
                    <li><a href="Moncompte">mon compte</a></li>
                    <li><a href="Calendrier">calendrier</a></li>
                    <li><a href="Leads">leads</a></li>
                    <!--li><a href="Filtrescriteres">filtres</a></li>
                    <li><a href="Historique">historique</a></li-->
                    <li><a href="Export">export</a></li>
                    <li><a href="Statistiques">statistiques</a></li>
                </ul>
            </th>
            <th style="width:90px!important"><a href="?do=logout" rel="nofollow">déconnexion</a></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td colspan="3">
                {{content}}
            </td>
        </tr>
    </tbody>
</table>