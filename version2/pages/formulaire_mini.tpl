<ul class="bold nav nav-tabs" id="myTab">
    <li class="active"><a data-toggle="tab" href="#sectionA">Devis <br> rachat credit</a>
    </li>
    <li id="sectionBli"><a data-toggle="tab" href="#sectionB">Mon Compte<br>&nbsp</a>
    </li>
</ul>
<div id="miniForm" class="tab-content">
    <div id="sectionA" class="tab-pane fade in active">
        <form id="form" class="form-horizontal" action="formulaire.html" method="post" role="form">
            <div class="col-md-12 form-group">
                <label class=" control-label" for="prenom">Nom, Prenom : </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                        <input id="nom" name="nom" type="text" class="form-control input-sm" required>
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>
            <div class="col-md-12 form-group">
                <label class=" control-label" for="telephone">Telephone : </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                        <input id="telephone" name="telephone" type="tel" class="form-control input-sm" required>
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>
            <div class="col-md-12 form-group">
                <label class="control-label" for="mail_emprunteur">Email : </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                        <input id="mail_emprunteur" name="mail_emprunteur" type="email" class="form-control input-sm" required>
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>
            <div class="col-md-12 form-group">
                <label class=" control-label" for="ville">Ville </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                        <input id="ville" name="ville" type="text" class="form-control input-sm" required>
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>

            <div class="col-md-12 form-group">
                <label class="control-label" for="code_postal">Code postal : </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                        <input id="code_postal" name="code_postal" type="number" class="form-control input-sm" required>
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-success">
                    Etape 2 <i class="fa fa-caret-right"></i>
                </button>
            </div>
        </form>
        <div id="account" style="display:none">
            <ul>
                <li><a href="mon-formulaire.html">Mon dossier en ligne</a>
                </li>
                <li><a href="deconnexion.html">Déconnexion</a>
                </li>
            </ul>
        </div>
    </div>
    <div id="sectionB" class="tab-pane fade">

        <p class="compteP"><span class="nb">N.B.</span> Pour béneficier d'un compte en ligne vous devez avoir fait une demande de rachat de credit au préalable.</p>
      
        <form id="form1" class="form-horizontal" action="mon-compte.html" method="post" role="form">
            <div class="col-md-12 form-group">
                <label class=" control-label" for="prenom">E-mail: </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                        <input id="email" name="form,email" type="email" class="form-control input-sm" required>
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>
            <div class="col-md-12 form-group">
                <label class=" control-label" for="password">Passe : </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                        <input id="password" name="form,password" type="password" class="form-control input-sm" required>
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>
            <a class="compteP switch" title="Identifiants perdus ?">Identifiants ?</a>
            <div class="text-center submit">
                <input type="hidden" name="account" value="check_login" />
                <input type="submit" value="envoyer" title="Authentifiez-vous !" tabindex="22" />
            </div>

        </form>
        <form id="form2" class="form-horizontal" action="mon-compte.html" method="post" role="form">
            <div class="col-md-12 form-group">
                <label class=" control-label" for="prenom">E-mail: </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                        <input id="email" name="form,email" type="email" class="form-control input-sm" required>
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>
            <a class="compteP switch2" title="Identifiants-vous">Identifiez-vous</a>
            <div class="text-center submit">
                <input type="hidden" name="account" value="check_login" />
                <input type="submit" value="envoyer" title="Authentifiez-vous !" tabindex="22" />
            </div>
        </form>
    </div>
</div>