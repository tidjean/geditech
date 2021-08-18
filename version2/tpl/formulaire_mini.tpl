<ul class="bold nav nav-tabs" id="myTab">
    <li id="sectionAli" class="active" ><a data-toggle="tab" href="#sectionA" title="Votre demande de rachat de credit en ligne">Devis Rachat credit </a>
    </li>
    <li id="sectionBli"><a data-toggle="tab" href="#sectionB" title="Pour beneficier d'un compte, vous devez avoir fait un devis de rachat de credit au prealable">Mon Compte</a>
    </li>
</ul>
<div id="miniForm" class="tab-content">
    <div id="sectionA" class="tab-pane fade in active">
   
        <form id="mini" class="form-horizontal" action="formulaire.html" method="post" role="form" style="">
            <div class="col-md-12 form-group">
          
                <label class=" control-label" for="prenom">Nom, Prenom : </label>
                <div class="col-md-12" >
                    <div class="input-group" >
                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                        <input id="nom" name="nom" type="text" class="form-control input-sm" >
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>
            <div class="col-md-12 form-group">
                <label class=" control-label" for="telephone">Telephone : </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                        <input id="telephone" name="telephone" type="tel" class="form-control input-sm" >
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>
            <div class="col-md-12 form-group">
                <label class="control-label" for="mail_emprunteur">Email : </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                        <input id="mail_emprunteur" name="mail_emprunteur" type="email" class="form-control input-sm">
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>
            <div class="col-md-12 form-group">
                <label class=" control-label" for="ville">Ville </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                        <input id="ville" name="ville" type="text" class="form-control input-sm" >
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>

            <div class="col-md-12 form-group">
                <label class="control-label" for="code_postal">Code postal : </label>
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                        <input id="code_postal" name="code_postal" type="" class="form-control input-sm" >
                    </div>
                    <span class="erreur"></span>
                </div>
            </div>

            <div class="text-center" >
                <button type="submit" class="btn btn-success"> 
               &nbsp;&nbsp;     Etape 2  &nbsp;&nbsp;<i class="fa fa-caret-right"></i>
                </button>
            </div>
        </form>
    </div>
{{html_my_account}}
</div>