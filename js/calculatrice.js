


function lectnb(si) {
 var result="";
 for (var pi=0;pi<si.length;pi++) {
  var ci=si.charAt(pi);
  if ((ci!="0")||(result!=""))
   if (ci>="0" && ci<="9")
    result+=ci
   else if ((ci==",")||(ci=="."))
    result+="."
   else if ((ci=="-") &&(result==""))
    result+="-";
 }
 if (result=="") result="0";
 return result;
}

function strtoint(si) {
 return parseInt(lectnb(si));
}

function strtofloat(sf) {
 return parseFloat(lectnb(sf));
}

function inttostr(i) {
 var result="";
 i=Math.round(parseFloat(i));
 si=i.toString();
 if (isNaN(si)) si="0";
 bi = 0;
 for (pi=si.length-1;pi>=0;pi--) {
  ci = si.charAt(pi);
  if ((bi==0) && (pi!=si.length-1) &&(ci!="-")) {
   result=ci+" "+result;
  } else {
   result=ci+result;
  }
  bi=(bi+1)%3;
 }
 return result;
}

function floattostr(f) {
 f=Math.round(f*10000)/10000;
 var sf = f.toString();
 var result = "";
 for (pi=0;pi<sf.length;pi++) {
  cf = sf.charAt(pi);
  if (cf=='.')
   result += ','
  else
   result += cf;
 }
 return result;
}



function number_format(src,nv) {
	nv=parseInt(nv,10);
	if (nv<0||nv>9) nv=0;
	cm = Math.pow(10,nv);
	s = src.value;

	if (cm>1) {
		f= strtofloat(s);
		f2= parseFloat(Math.round(f*cm)) / cm;
		i2= Math.floor(f2);
		v2= Math.round(cm * (f2-i2));
		sv2= "0000000000"+v2;
		sv2d=sv2.length-nv;
		sv2f=sv2.length;
		sv2= sv2.substring(sv2d,sv2f);

		sf = inttostr(i2)+","+sv2;
	} else {
		i=strtoint(s);
		sf=inttostr(i);
	}
	src.value=sf;
}



function f_lwevent(category, action, label, value,code){
	A_code_empruntis = new Array("SEMPCI","SEMP2CI");

	if(contains(A_code_empruntis,code) == true){
		lwevent(category,action,label,value);
	}
}
function contains(arr, value) {
        var i = 0, len = arr.length;
        while( i < len && arr[i] != value ) {
            i++;
        }
        return i != len;
}

function frais_de_notaire(montant_achatnet,nature)
{
	//-- Vérifications
	if (( isNaN(parseInt(montant_achatnet,10))) || (montant_achatnet==0)){
		return(0);
	}
	if (nature == 7) return(0);

	//-- Initialisation
	var montant,natbien,honoraires,taxes,fraisnotaire,taux,ajout,nbTranche;
	honoraires = 0;
	montant    = parseInt(montant_achatnet,10);
	if (nature == 1 || nature == 3 || nature == 8 || nature == 9) natbien = "neuf";
	if (nature == 2 || nature == 4 ) natbien = "ancien";
	if (nature == 5 || nature == 6 ) natbien = "batir";

	/* tab_ref famille : immo_nature
		1 - Maison particulière - neuf
		2 - Maison particulière - ancien
		3 - Appartement - neuf
		4 - Appartement - ancien
		5 - Terrain + Construction
		6 - Terrain seul
		7 - Construction Seule
		8 - VEFA - Maison particulière
		9 - VEFA - Appartement
	*/

	//-- Tableau des tranches de taux pour honoraires - MAJ mars 2008
	nbTranche = 4;
	trancheD  = new Array(    0,  6501,  17001,   30001 );
	trancheF  = new Array( 6500, 17000,  30000, 99999999);
	taux_0    = new Array(    4,  1.65,   1.10,    0.825);
	ajout_0   = new Array(    0,   152,    246,      328);

	//-- Taux des taxes - MAJ mars 2008
	tauxAnc  = 5.09;
	tauxNeu  = 0.715;
	tauxBat  = 5.09;
	tauxTVA  = 19.6;

	//-- Calcul des honoraires
	montant = Math.round(montant);
	for (i=0; i < nbTranche ;i++) {
		if(trancheD[i]<=montant && montant<=trancheF[i]) {
			taux  = taux_0[i];
			ajout = ajout_0[i];
			break;
		}
	}
	honoraires = (montant*taux/100+ajout)*(1+tauxTVA/100);

	//-- Calcul des taxes
	if (natbien=="neuf") 		taxes = montant * tauxNeu/100;
	if (natbien=="ancien") 	taxes = montant * tauxAnc/100;
	if (natbien=="batir") 	taxes = montant * tauxBat/100;

	//-- Calcul des Frais divers - MAJ mars 2008
	fraisdivers = 707 + montant/1000;

	//-- Frais de notaire arrondi à la centaine
	fraisnotaire = honoraires + fraisdivers + taxes ;
	fraisnotaire = Math.round(fraisnotaire/100)*100;

	return inttostr(fraisnotaire);

}

function calculer_mensualite_credit(choix_taux)
{ 	//-- Initialisation
	var f=document.form_mens;
	var bien,apport,duree,rapport,ta,tm,mens,index,frais_notaire;

	nature =  f.nature.options[f.nature.selectedIndex].value;
    bien = strtoint(f.bien.value);
	apport = strtoint(f.apport.value);
	duree = parseInt(f.duree.options[f.duree.selectedIndex].text,10);
	tau = strtofloat(f.taux.value);
    tau_assurance = strtofloat(f.taux_assurance.value);
    type_assurance = f.type_assurance.options[f.type_assurance.selectedIndex].value;

	//-- Tableau dynamique
	tauxDD = new Array(25);
	tauxVA = new Array(25);
	Diff = new Array(25);
	tauxDD[0]=7;
	tauxVA[0]=2.60;
	tauxDD[1]=10;
	tauxVA[1]=2.70;
	tauxDD[2]=15;
	tauxVA[2]=3.00;
	tauxDD[3]=20;
	tauxVA[3]=3.35;
	tauxDD[4]=25;
	tauxVA[4]=3.85;
	tauxDD[5]=30;
	tauxVA[5]=4.30;
	if(choix_taux==0) {
	  for (i=0;i<tauxVA.length;i++) Diff[i]= (tauxDD[i] - duree);
		i=0;
		while(Diff[i] < 0){i++;}
		index=i;
		ta = tauxVA[index] / 100;
		//tm = Math.pow(1+ta,(1/12)) - 1;
		tau = tauxVA[index];
		f.taux.value = tau;
		number_format(f.taux,2);
		f.taux.focus();
		return;
	}
	if(tau==0) {
	  for (i=0;i<tauxVA.length;i++) Diff[i]= (tauxDD[i] - duree);
		i=0;
		while(Diff[i] < 0){i++;}
		index=i;
		ta = tauxVA[index] / 100;
		//tm = Math.pow(1+ta,(1/12)) - 1;
		tau = tauxVA[index];
		f.taux.value = tau;
		number_format(f.taux,2);

	} else {
		tau = strtofloat(f.taux.value);
		ta = tau / 100;
	}

	//-- verif
	if ( ( bien<=0 || bien>=9999999 ) && bien != ""){
		alert("Le montant du bien est incorrect !");
		//f.bien.value="";
		f.bien.focus();
		return;
	}
	if ( tau<=0 || tau>=15 ){
		alert("Le taux indiqu&eacute; est incorrect !");
		//f.taux.value="";
		f.taux.focus();
		return;
	}

	tm = ta / 12;
	mens = (bien-apport) * (tm) / (1 - Math.pow(1/(1+tm),12*duree));
	mens = Math.round(mens);

	s_mens = inttostr(mens);
	s_emprunt = inttostr(bien-apport);
	s_frais_dossier = inttostr(bien * 0.01);
    s_cout = inttostr(mens*12*duree-bien+apport);


    if (type_assurance == "tce") {
        s_assurance = inttostr(mens * (tau_assurance/100));
    }
    else {
        s_assurance = inttostr((mens*12*duree-bien+apport) * (tau_assurance/100));
    }

    if (bien > 0 && apport > 0) {
    s_frais_notaire = frais_de_notaire(bien-apport,nature);
    }
	//-- Affichage r&eacute;sultat
	if (tau>0){
		if(document.All) {
		    iddossier.innerHTML="<b>"+s_frais_dossier+"</b> &euro;";
			idnotaire.innerHTML="<b>"+s_frais_notaire+"</b> &euro;";
	        idmens.innerHTML="<b>"+s_mens+"</b> &euro;/mois";
			idemprunt.innerHTML="<b>"+s_emprunt+"</b>&euro;";
			idcout.innerHTML="<b>"+s_cout+"</b> &euro;";
            idassurance.innerHTML="<b>"+s_assurance+"</b> &euro;";
		}
		else {
            document.getElementById("iddossier").innerHTML = "<b>"+s_frais_dossier+"&euro;</b>";
	   	    if (bien > 0 && apport > 0) {
               document.getElementById("idnotaire").innerHTML = "<b>"+s_frais_notaire+"&euro;</b>";
               }
    		document.getElementById("idmens").innerHTML = "<b>"+s_mens+"&euro;</b>";
			document.getElementById("idemprunt").innerHTML = "<b>"+s_emprunt+"&euro;</b>";
			document.getElementById("idcout").innerHTML = "<b>"+s_cout+"&euro;</b>";
            document.getElementById("idassurance").innerHTML = "<b>"+s_assurance+"&euro;</b>";

		}
	}
}
