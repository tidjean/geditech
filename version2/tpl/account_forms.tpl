    <div id="sectionB" class="tab-pane fade">
        <div id="2form">
            <p class="compteP"><span class="nb">N.B.</span> Pour béneficier d'un compte en ligne vous devez avoir fait une demande de rachat de credit au préalable.</p>
             <form id="form1" class="form-horizontal" action="mon-compte.html" method="post" role="form">
                <div class="col-md-12 form-group">
                    <label class=" control-label" for="prenom">E-mail: </label>
                    <div class="col-md-12">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="email" name="form,email" type="email" class="form-control input-sm" >
                        </div>
                        <span class="erreur"></span>
                    </div>
                </div>
                <div class="col-md-12 form-group">
                    <label class=" control-label" for="password">Passe : </label>
                    <div class="col-md-12">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="password" name="form,password" type="password" class="form-control input-sm" >
                        </div>
                        <span class="erreur"></span>
                    </div>
                </div>
                <a class="compteP switch" title="Identifiants perdus ?">Identifiants ?</a>
                <div class="text-center submit">
                    <input type="hidden" name="account" value="check_login" />
                    <input class="btn-success" type="submit" value="envoyer" title="Authentifiez-vous !" tabindex="22" />
                </div>

            </form>
          
            <form id="form2" class="form-horizontal" action="mon-compte.html" method="post" role="form">
                <div class="col-md-12 form-group">
                    <label class=" control-label" for="prenom">E-mail: </label>
                    <div class="col-md-12">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            <input id="email" name="form,email" type="email" class="form-control input-sm" >
                        </div>
                        <span class="erreur"></span>
                    </div>
                </div>
                <a class="compteP switch2" title="Identifiants-vous">Identifiez-vous</a>
                <div class="text-center submit">
                    <input type="hidden" name="account" value="check_login" />
                    <input class="btn-success"  type="submit" value="envoyer" title="Authentifiez-vous !" tabindex="22" />
                </div>
            </form>
        </div>
{{html_my_account}}
    </div>