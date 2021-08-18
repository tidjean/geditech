                        <form id="defiscaliser" class="form-horizontal" action="enregistrer_defiscalisation.php" method="post" role="form">
                            <div class="col-md-12 form-group">
                                <label class=" control-label" for="type-defisc">Type de Lois :</label>
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-university fa-fw"></i></span>
                                        <select id="type-defisc" name="type-defisc" class="form-control">
                                            <option value="Etudiant">Loi Pinel</option>
                                            <option value="Duflot">Dispositif Duflot</option>
                                            <option value="EPHAD">Loi Malraux</option>
                                            <option value="LMNP">Loi Bouvard</option>
                                            <option value="LMNP">Loi Besson</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class=" control-label" for="prenom">Nom : </label>
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                                        <input id="nom" name="nom" type="text" class="form-control input-sm" >
                                    </div>
                                    <span class="erreur"></span>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class=" control-label" for="prenom">Prenom : </label>
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                                        <input id="prenom" name="prenom" type="text" class="form-control input-sm" >
                                    </div>
                                    <span class="erreur"></span>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class=" control-label" for="telephone">* Telephone : </label>
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                                        <input id="telephone" name="telephone" type="tel" class="form-control input-sm" >
                                    </div>
                                    <span class="erreur"></span>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class="control-label" for="mail_emprunteur">* Email : </label>
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                                        <input id="mail_emprunteur" name="mail_emprunteur" type="email" class="form-control input-sm" >
                                    </div>
                                    <span class="erreur"></span>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class=" control-label" for="adresse">Adresse : </label>
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-home"></i></span>
                                        <input id="adresse" name="adresse" type="text" class="form-control input-sm" >
                                    </div>
                                    <span class="erreur"></span>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class=" control-label" for="ville">ville : </label>
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                                        <input id="ville" name="ville" type="text" class="form-control input-sm" >
                                    </div>
                                    <span class="erreur"></span>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class="control-label" for="cp">* Code postal : </label>
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                                        <input id="cp" name="cp" type="number" class="form-control input-sm" >
                                    </div>
                                    <span class="erreur"></span>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class=" control-label" for="imposition">Impôt annuel du foyer * :</label>
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-money fa-fw"></i></span>
                                        <select id="imposition" name="imposition" class="form-control">
                                            <option selected="selected" value="">niveau d'imposition</option>
                                            <option value="0 a 1500">de 0 à 1500 euros</option>
                                            <option value="1500 a 2500">de 1500 à 2500 euros</option>
                                            <option value="2500 a 5000">de 2500 à 5000 euros</option>
                                            <option value="5000 a 10000">de 5000 à 10000 euros</option>
                                            <option value="sup 10000">Supérieur à 10000 euros</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class=" control-label">Date de naissance *</label>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <div class="input-group">
                                                <select id="annee_naissance" name="annee_naissance" class="form-control">
                                                    <option value="">aaaa</option>
                                                    <option value="2000">2000</option>
                                                    <option value="1999">1999</option>
                                                    <option value="1998">1998</option>
                                                    <option value="1997">1997</option>
                                                    <option value="1996">1996</option>
                                                    <option value="1995">1995</option>
                                                    <option value="1994">1994</option>
                                                    <option value="1993">1993</option>
                                                    <option value="1992">1992</option>
                                                    <option value="1991">1991</option>
                                                    <option value="1990">1990</option>
                                                    <option value="1989">1989</option>
                                                    <option value="1988">1988</option>
                                                    <option value="1987">1987</option>
                                                    <option value="1986">1986</option>
                                                    <option value="1985">1985</option>
                                                    <option value="1984">1984</option>
                                                    <option value="1983">1983</option>
                                                    <option value="1982">1982</option>
                                                    <option value="1981">1981</option>
                                                    <option value="1980">1980</option>
                                                    <option value="1979">1979</option>
                                                    <option value="1978">1978</option>
                                                    <option value="1977">1977</option>
                                                    <option value="1976">1976</option>
                                                    <option value="1975">1975</option>
                                                    <option value="1974">1974</option>
                                                    <option value="1973">1973</option>
                                                    <option value="1972">1972</option>
                                                    <option value="1971">1971</option>
                                                    <option value="1970">1970</option>
                                                    <option value="1969">1969</option>
                                                    <option value="1968">1968</option>
                                                    <option value="1967">1967</option>
                                                    <option value="1966">1966</option>
                                                    <option value="1965">1965</option>
                                                    <option value="1964">1964</option>
                                                    <option value="1963">1963</option>
                                                    <option value="1962">1962</option>
                                                    <option value="1961">1961</option>
                                                    <option value="1960">1960</option>
                                                    <option value="1959">1959</option>
                                                    <option value="1958">1958</option>
                                                    <option value="1957">1957</option>
                                                    <option value="1956">1956</option>
                                                    <option value="1955">1955</option>
                                                    <option value="1954">1954</option>
                                                    <option value="1953">1953</option>
                                                    <option value="1952">1952</option>
                                                    <option value="1951">1951</option>
                                                    <option value="1950">1950</option>
                                                    <option value="1949">1949</option>
                                                    <option value="1948">1948</option>
                                                    <option value="1947">1947</option>
                                                    <option value="1946">1946</option>
                                                    <option value="1945">1945</option>
                                                    <option value="1944">1944</option>
                                                    <option value="1943">1943</option>
                                                    <option value="1942">1942</option>
                                                    <option value="1941">1941</option>
                                                    <option value="1940">1940</option>
                                                    <option value="1939">1939</option>
                                                    <option value="1938">1938</option>
                                                    <option value="1937">1937</option>
                                                    <option value="1936">1936</option>
                                                    <option value="1935">1935</option>
                                                    <option value="1934">1934</option>
                                                    <option value="1933">1933</option>
                                                    <option value="1932">1932</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="input-group">
                                                <select id="mois_naissance" name="mois_naissance" class="form-control">
                                                    <option value="">mm</option>
                                                    <option value="01">01</option>
                                                    <option value="02">02</option>
                                                    <option value="03">03</option>
                                                    <option value="04">04</option>
                                                    <option value="05">05</option>
                                                    <option value="06">06</option>
                                                    <option value="07">07</option>
                                                    <option value="08">08</option>
                                                    <option value="09">09</option>
                                                    <option value="10">10</option>
                                                    <option value="11">11</option>
                                                    <option value="12">12</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="input-group">
                                                <select id="jour_naissance" name="jour_naissance" class="form-control">
                                                    <option value="">jj</option>
                                                    <option value="01">01</option>
                                                    <option value="02">02</option>
                                                    <option value="03">03</option>
                                                    <option value="04">04</option>
                                                    <option value="05">05</option>
                                                    <option value="06">06</option>
                                                    <option value="07">07</option>
                                                    <option value="08">08</option>
                                                    <option value="09">09</option>
                                                    <option value="10">10</option>
                                                    <option value="11">11</option>
                                                    <option value="12">12</option>
                                                    <option value="13">13</option>
                                                    <option value="14">14</option>
                                                    <option value="15">15</option>
                                                    <option value="16">16</option>
                                                    <option value="17">17</option>
                                                    <option value="18">18</option>
                                                    <option value="19">19</option>
                                                    <option value="20">20</option>
                                                    <option value="21">21</option>
                                                    <option value="22">22</option>
                                                    <option value="23">23</option>
                                                    <option value="24">24</option>
                                                    <option value="25">25</option>
                                                    <option value="26">26</option>
                                                    <option value="27">27</option>
                                                    <option value="28">28</option>
                                                    <option value="29">29</option>
                                                    <option value="30">30</option>
                                                    <option value="31">31</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-success">
                                    Valider <i class="fa fa-caret-right"></i>
                                </button>
                            </div>
                        </form>