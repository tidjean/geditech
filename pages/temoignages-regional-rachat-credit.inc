<?php

//ini_set('display_errors', true);
# CMS :: security
defined('INDEX') or exit(header('HTTP/1.1 404 Not Found'));

// include db settings
include_once(CMS_INC . 'config.inc');
include_once(__DIR__ . '/../inc/db_sqlprive.inc');
$bdd_geditech = $db_sp;

// deconnexion
if ($request->get('op') == 'deconnexion') {
    unset($_SESSION['temoignage']);
}
if ($request->get('email') != '' and $request->get('password') != '') {
    $_email = $request->get('email');
    $_password = $request->get('password');
    !(bool) preg_match('/^[-_a-z0-9\'+*$^&%=~!?{}]++(?:\.[-_a-z0-9\'+*$^&%=~!?{}]+)*+@(?:(?![-.])[-a-z0-9.]+(?<![-.])\.[a-z]{2,6}|\d{1,3}(?:\.\d{1,3}){3})(?::\d++)?$/iD', (string) $_email) and $_email = null;
    !(bool) preg_match('/^[a-f0-9]{8}$/', (string) $_password) and $_password = null;
    if (!is_null($_email) and !is_null($_password)) {
        $q = sprintf("SELECT `id`, `nom`, `prenom`, `courtier`, `mens_avant`, `mens_apres`, `contenu`, `region` FROM `temoignages` WHERE `email` = '%s' AND `password` = '%s' AND `region` = '%s' AND `deactivated` = 'no' LIMIT 1;", $_email, strrev($_password), $request->get('_region'));
        #debug($q, true);

        $q = $db->query($q);


        // echo $q;
        if ((bool) $q->rowCount()) {
            $q = $q->fetch();
            $_SESSION['temoignage'] = $q;

            exit(header('Location:temoignages-rachat-credit-' . $q['region'] . '.html#temoignage', true, 301));
        } else {
            exit(header('Status : 404 Not Found') . header('HTTP/1.1 404 Not Found'));
        }
        //is_resource($q) and mysql_freeresult($q);
        unset($q);
    } else {
        exit(header('Status : 404 Not Found') . header('HTTP/1.1 404 Not Found'));
    }
}
if ($request->get('_region') == "Aquitaine") {
    $_region = "aquitaine";
    header("Status: 301 Moved Permanently", false, 301);
    header("Location: https://www.geditech.com/temoignages-rachat-credit-aquitaine.html");
    exit();
}

if (($request->get('_region') == "Comines") or ($request->get('_region') == "Versailles") or ($request->get('_region') == "Bretagne")) {
    $_region = "";
    header("Status: 301 Moved Permanently", false, 301);
    header("Location: https://www.geditech.com/temoignages-regional-rachat-credit.html");
    exit();
}



// liste regions
$_regions = array();
$_regions['alsace'] = array('Alsace', '382,95,376,93,366,93,366,92,364,96,363,98,357,98,351,94,350,92,347,100,351,102,349,104,351,105,352,103,354,103,357,106,355,115,353,116,351,116,352,117,351,124,355,125,354,126,351,136,348,141,348,145,346,147,351,151,352,157,354,157,355,161,355,160,358,161,357,163,362,163,364,162,365,160,367,160,367,158,368,156,366,151,368,140,367,133,371,123,372,112,379,103,382,95');
$_regions['aquitaine'] = array('Aquitaine', '112,249,111,247,109,251,104,286,107,280,110,284,111,286,106,285,104,290,104,294,96,329,93,334,90,338,86,341,90,343,90,346,92,344,96,345,97,347,96,351,94,353,95,355,98,355,98,353,100,352,100,355,105,357,111,359,116,359,118,363,123,367,125,366,126,367,130,365,130,365,131,359,132,357,135,356,134,354,140,348,139,345,141,344,141,339,139,339,140,337,138,333,134,333,132,331,135,323,135,319,142,317,142,319,144,318,144,316,147,316,148,315,154,315,157,313,163,314,165,313,167,310,169,310,169,308,172,304,170,303,170,301,175,300,173,293,176,291,179,287,183,284,183,282,186,279,187,276,187,272,185,267,183,267,183,265,181,264,182,262,181,260,184,257,182,254,178,252,179,250,174,246,167,247,167,244,159,246,158,250,152,254,152,258,149,262,145,262,143,264,143,264,142,267,135,267,131,264,131,260,126,259,126,256,122,257,122,257,122,259,121,261,119,256,112,249');
$_regions['auvergne'] = array('Auvergne', '265,210,263,209,258,206,253,197,249,201,246,199,244,200,239,200,235,195,233,195,229,198,223,200,222,201,223,205,222,207,216,207,213,212,214,214,219,218,222,224,221,226,223,231,216,237,219,241,220,245,219,247,220,256,216,255,216,258,210,264,212,266,210,267,210,270,208,270,209,273,206,274,207,278,210,282,208,286,211,290,214,287,219,288,222,285,224,279,227,276,231,279,231,281,233,283,233,285,235,288,235,288,240,277,241,279,246,274,248,275,249,279,253,280,253,278,255,278,262,284,267,279,271,278,273,274,275,273,275,271,277,270,278,266,280,267,280,265,280,262,279,260,277,261,276,257,272,256,268,258,266,258,264,256,262,257,264,252,262,247,259,244,256,239,257,234,256,232,260,229,259,220,259,218,262,217,264,214,265,210');
$_regions['basse-normandie'] = array('Basse-Normandie', '159,97,160,95,158,88,159,87,157,87,157,81,153,82,149,85,142,87,136,84,128,83,121,81,117,82,113,75,114,69,114,68,109,67,107,68,103,69,95,65,95,67,97,69,97,72,96,74,98,81,104,87,103,94,104,96,104,100,102,104,105,111,107,112,109,111,108,113,103,113,103,113,106,120,108,121,113,117,117,119,117,119,123,120,125,122,127,121,129,122,133,120,140,120,140,118,142,118,143,123,146,124,146,126,148,126,156,122,158,123,159,129,164,132,166,131,168,134,170,134,170,134,170,129,175,125,174,119,171,116,171,114,169,112,170,111,164,104,160,104,160,101,160,100,159,97');
$_regions['bourgogne'] = array('Bourgogne', '253,137,252,131,248,127,246,126,235,128,235,132,232,136,237,141,237,145,234,149,235,151,234,153,230,155,232,157,234,162,232,162,230,164,232,168,231,173,233,174,235,179,235,184,237,185,236,189,235,195,239,200,244,200,246,199,249,201,253,197,258,206,263,209,265,210,264,214,262,217,262,219,265,222,271,221,272,222,276,219,277,217,278,216,280,217,281,216,283,217,284,216,288,221,292,206,296,207,300,206,304,209,306,208,305,204,307,201,305,195,304,194,307,191,301,188,301,186,302,183,306,178,308,172,308,171,306,166,304,165,307,162,307,160,305,157,304,159,300,160,300,158,298,157,292,156,290,152,292,150,291,148,290,147,288,146,288,144,286,144,286,142,281,141,277,144,273,144,272,146,270,145,261,146,257,138,255,135,253,137');
$_regions['bretagne'] = array('Bretagne', '46,108,43,108,40,106,38,106,37,109,36,107,35,109,35,105,24,108,23,106,16,110,18,111,12,110,11,112,10,118,11,120,13,119,15,120,23,117,21,118,21,121,25,120,24,122,26,123,24,123,29,125,25,124,24,122,21,123,17,122,16,121,15,123,16,127,18,125,19,125,23,127,24,129,23,131,21,130,12,131,11,133,18,135,20,140,20,144,25,144,27,141,27,141,27,139,28,139,28,137,29,139,28,139,27,141,29,142,33,141,36,145,38,145,38,143,38,145,40,144,40,146,42,147,44,146,44,143,45,149,47,150,49,149,48,145,49,147,51,147,49,149,50,151,53,152,55,151,53,152,53,154,55,156,54,158,55,158,57,156,59,156,61,157,60,153,62,156,63,155,66,155,67,157,66,158,61,158,65,161,73,160,75,161,73,161,74,163,74,163,85,160,85,156,89,153,98,153,99,151,105,148,110,150,111,149,113,143,117,141,116,129,117,128,117,119,117,119,113,117,108,121,106,120,103,113,103,113,95,113,95,109,93,110,90,113,92,117,90,115,89,112,87,112,87,113,84,114,83,112,81,113,81,111,78,111,71,117,70,115,67,113,67,111,64,105,62,105,62,103,60,103,59,105,60,100,57,103,56,100,50,103,49,101,46,103,46,108');
$_regions['centre'] = array('Centre', '173,112,171,114,171,116,174,119,175,125,170,129,170,134,170,134,172,137,171,138,170,140,171,141,171,145,167,153,165,153,164,156,159,159,157,159,157,161,153,159,153,161,151,168,147,178,147,178,151,181,151,183,153,183,154,187,156,188,163,188,162,186,166,188,166,190,173,199,172,203,175,206,178,206,179,210,181,211,180,213,182,214,186,213,187,215,189,213,197,212,198,210,208,212,210,211,213,212,216,207,222,207,223,205,222,201,223,200,229,198,233,195,235,195,236,189,237,185,235,184,235,179,233,174,231,173,232,168,230,164,232,162,234,162,232,157,230,155,234,153,235,151,234,149,237,145,237,141,232,136,232,136,224,138,218,138,220,136,220,134,217,131,217,129,214,129,212,130,211,128,210,130,205,131,203,123,201,124,199,122,198,118,194,115,194,107,191,102,187,107,187,109,183,110,181,109,177,111,173,112');
$_regions['champagne-ardenne'] = array('Champagne-Ardenne', '268,58,268,62,267,64,268,67,265,72,263,72,263,82,262,84,259,83,253,85,252,87,254,93,251,94,252,96,251,98,253,99,248,106,247,108,245,109,248,115,250,116,248,120,246,120,246,126,248,127,252,131,253,137,255,135,257,138,261,146,270,145,272,146,273,144,277,144,281,141,286,142,286,144,288,144,288,146,290,147,291,148,292,150,290,152,292,156,298,157,300,158,300,160,304,159,304,157,309,154,311,155,313,155,313,149,314,147,316,147,318,145,318,144,317,142,315,143,315,141,311,138,312,132,303,125,305,123,293,116,291,112,290,109,288,106,289,102,291,101,292,99,290,98,290,95,289,88,292,86,291,84,293,81,293,74,294,73,298,74,299,73,301,72,299,72,299,70,295,69,290,64,286,64,286,60,284,56,284,53,286,49,284,48,281,51,280,56,274,59,270,57,268,58,268,58');
$_regions['corse'] = array('Corse', '341,381,341,383,339,387,338,389,340,388,343,391,339,394,340,397,345,401,344,402,341,408,346,406,347,410,345,415,352,416,349,418,348,421,352,424,360,426,360,428,363,429,367,418,364,418,366,417,368,413,367,407,367,403,371,394,368,376,365,372,366,365,365,358,363,357,361,359,361,371,355,370,353,374,345,377,345,378,343,379,341,381');
$_regions['franche-comte'] = array('Franche-Comté', '313,149,313,155,311,155,309,154,304,157,304,159,305,157,307,160,307,162,304,165,306,166,308,171,308,172,306,178,302,183,301,186,301,188,307,191,304,194,305,195,307,201,305,204,306,208,304,209,307,214,309,214,309,216,311,216,314,213,316,214,316,216,319,216,323,214,327,209,329,201,337,193,337,186,343,182,351,172,351,170,352,168,349,166,350,164,353,161,355,161,354,157,352,157,351,151,346,147,346,147,345,148,340,143,336,144,332,142,329,143,324,140,318,144,318,145,316,147,314,147,313,149');
$_regions['haute-normandie'] = array('Haute-Normandie', '198,76,197,70,199,67,197,61,188,54,188,54,181,59,165,63,155,68,151,77,152,79,159,80,157,81,157,81,157,87,159,87,158,88,160,95,159,97,160,100,160,101,160,104,164,104,170,111,169,112,171,114,173,112,177,111,181,109,183,110,187,109,187,107,191,102,191,102,190,98,191,96,194,96,197,90,200,88,197,82,198,76');
$_regions['ile-de-france'] = array('Ile de France', '238,99,239,97,238,95,236,95,230,97,228,96,227,97,222,96,214,92,213,93,206,92,202,93,198,92,197,90,194,96,191,96,190,98,191,102,191,102,194,107,194,115,198,118,199,122,201,124,203,123,205,131,210,130,211,128,212,130,214,129,217,129,217,131,220,134,220,136,218,138,224,138,232,136,232,136,235,132,235,128,246,126,246,120,248,120,250,116,248,115,245,109,247,108,248,106,248,106,241,102,238,99');
$_regions['languedoc-roussillon'] = array('Languedoc-Roussillon', '262,284,255,278,253,278,253,280,249,279,248,275,246,274,241,279,240,277,235,288,238,291,240,298,239,304,240,305,247,309,246,311,244,312,250,315,247,319,247,320,244,320,242,324,238,323,237,329,234,329,229,332,224,331,225,338,224,340,222,341,214,340,212,341,211,343,206,342,205,341,205,341,201,342,200,341,194,348,196,352,202,354,203,358,204,360,202,362,204,363,203,366,201,366,201,370,204,371,206,370,209,374,204,374,203,376,197,378,197,378,196,381,202,383,204,387,206,387,209,385,211,385,218,386,221,389,226,388,226,386,231,383,236,382,242,384,238,379,238,367,238,360,242,352,244,350,248,347,252,347,257,342,265,337,271,335,273,339,274,339,275,339,277,335,281,333,280,332,283,328,286,329,287,321,293,315,289,310,288,307,287,304,282,301,280,301,279,303,279,300,274,304,268,300,263,290,262,284');
$_regions['limousin'] = array('Limousin', '213,212,210,211,208,212,198,210,197,212,189,213,187,215,186,213,182,214,180,213,179,213,179,214,176,214,175,216,171,218,169,221,169,227,172,230,172,232,170,233,167,238,165,239,163,242,167,247,174,246,179,250,178,252,182,254,184,257,181,260,182,262,181,264,183,265,183,267,185,267,187,272,193,272,198,276,202,274,206,274,209,273,208,270,210,270,210,267,212,266,210,264,216,258,216,255,220,256,219,247,220,245,219,241,216,237,223,231,221,226,222,224,219,218,214,214,213,212');
$_regions['lorraine'] = array('Lorraine', '324,75,321,78,319,78,315,76,313,74,308,74,307,76,303,77,301,72,301,72,301,72,299,73,298,74,294,73,293,74,293,81,291,84,292,86,289,88,290,95,290,98,292,99,291,101,289,102,288,106,290,109,291,112,293,116,305,123,303,125,312,132,311,138,315,141,315,143,317,142,318,144,324,140,329,143,332,142,336,144,340,143,345,148,346,147,346,147,348,145,348,141,351,136,354,126,355,125,351,124,352,117,351,116,353,116,355,115,357,106,354,103,352,103,351,105,349,104,351,102,347,100,350,92,351,94,357,98,363,98,364,96,366,92,366,92,360,87,355,90,351,89,349,90,347,88,345,87,343,88,343,90,341,89,335,83,334,79,332,77,324,75');
$_regions['midi-pyrenees'] = array('Midi-Pyrénées', '187,272,187,276,186,279,183,282,183,284,179,287,176,291,173,293,175,300,170,301,170,303,172,304,169,308,169,310,167,310,165,313,163,314,157,313,154,315,148,315,147,316,144,316,144,318,142,319,142,317,135,319,135,323,132,331,134,333,138,333,140,337,139,339,141,339,141,344,139,345,140,348,134,354,135,356,132,357,131,359,130,365,131,365,138,372,147,371,149,372,156,372,160,372,162,371,162,366,163,365,168,367,175,369,178,372,183,371,187,377,188,375,190,375,197,378,197,378,203,376,204,374,209,374,206,370,204,371,201,370,201,366,203,366,204,363,202,362,204,360,203,358,202,354,196,352,194,348,200,341,201,342,205,341,205,341,205,341,206,342,211,343,212,341,214,340,222,341,224,340,225,338,224,331,229,332,234,329,237,329,238,323,242,324,244,320,247,320,247,319,250,315,244,312,246,311,247,309,240,305,239,304,240,298,238,291,235,288,235,288,233,285,233,283,231,281,231,279,227,276,224,279,222,285,219,288,214,287,211,290,208,286,210,282,207,278,206,274,202,274,198,276,193,272,187,272');
$_regions['nord-pas-de-calais'] = array('Nord / Pas de Calais', '262,41,258,42,254,41,253,43,251,36,247,35,247,33,244,35,242,34,240,28,240,26,238,23,234,23,230,26,228,25,226,21,223,21,222,20,223,15,221,11,219,10,208,13,198,16,194,19,194,32,196,35,194,33,194,37,194,40,196,41,204,42,205,44,210,48,218,47,216,51,217,53,219,51,225,53,226,51,228,54,229,53,230,55,236,54,238,56,247,56,249,54,250,55,254,54,265,57,268,53,266,49,267,44,265,45');
$_regions['pays-de-la-loire'] = array('Pays de la Loire', '142,118,140,118,140,120,133,120,129,122,127,121,125,122,123,120,117,119,117,128,116,129,117,141,113,143,111,149,110,150,105,148,99,151,98,153,89,153,85,156,85,160,74,163,74,163,71,166,73,170,77,171,79,172,82,170,87,169,82,171,82,176,80,177,84,178,87,182,82,188,82,191,90,199,91,204,97,209,100,210,101,212,105,213,109,216,109,214,111,214,111,214,117,212,116,214,121,214,122,215,129,212,127,210,127,205,124,192,121,190,119,186,128,185,130,182,134,181,141,181,143,183,147,178,147,178,151,168,153,161,153,159,157,161,157,159,159,159,164,156,165,153,167,153,171,145,171,141,170,140,171,138,172,137,170,134,168,134,166,131,164,132,159,129,158,123,156,122,148,126,146,126,146,124,143,123,142,118');
$_regions['picardie'] = array('Picardie', '268,62,268,58,268,58,265,57,254,54,250,55,249,54,247,56,238,56,236,54,230,55,229,53,228,54,226,51,225,53,219,51,217,53,216,51,218,47,210,48,205,44,204,42,196,41,193,42,193,44,195,48,193,47,188,54,188,54,197,61,199,67,197,70,198,76,197,82,200,88,197,90,198,92,202,93,206,92,213,93,214,92,222,96,227,97,228,96,230,97,236,95,238,95,239,97,238,99,241,102,248,106,248,106,253,99,251,98,252,96,251,94,254,93,252,87,253,85,259,83,262,84,263,82,263,72,265,72,268,67,267,64,268,62');
$_regions['poitou-charentes'] = array('Poitou-Charentes', '119,186,121,190,124,192,127,205,127,210,129,212,122,215,121,214,116,214,117,212,111,214,111,214,108,221,110,222,113,227,111,227,112,231,110,235,107,238,108,241,113,244,120,252,122,257,126,256,126,259,131,260,131,264,135,267,142,267,143,264,143,264,145,262,149,262,152,258,152,254,158,250,159,246,163,242,165,239,167,238,170,233,172,232,172,230,169,227,169,221,171,218,175,216,176,214,179,214,179,213,180,213,181,211,179,210,178,206,175,206,172,203,173,199,166,190,166,188,162,186,163,188,156,188,154,187,153,183,151,183,151,181,147,178,143,183,141,181,134,181,130,182,128,185,119,186');
$_regions['provence-alpes-cote-dazur'] = array('Provence Alpes Côte d`Azur', '287,301,287,304,288,307,289,310,293,315,287,321,286,329,283,328,280,332,281,333,277,335,275,339,275,339,285,339,286,341,286,343,289,344,295,343,294,341,295,339,297,340,300,343,309,342,312,349,319,350,321,350,325,352,325,354,331,352,335,354,336,356,338,352,343,353,343,351,347,350,349,348,351,348,353,344,350,343,355,337,359,337,362,332,366,330,366,327,377,321,377,316,381,310,383,307,380,303,372,306,365,303,361,302,356,297,358,293,355,289,356,288,357,284,359,282,361,282,359,276,354,276,351,273,350,269,348,268,346,265,342,266,340,267,335,265,334,267,335,270,338,272,338,276,336,276,327,278,326,280,322,281,322,283,321,286,317,286,316,291,318,292,316,294,313,293,311,297,312,298,319,302,319,306,316,306,313,309,310,308,310,306,303,305,303,301,301,303,299,302,293,304,291,301,287,301');
$_regions['rhone-alpes'] = array('Rhône-Alpes', '340,209,336,212,334,211,332,215,334,217,329,221,324,222,324,218,328,216,329,211,327,209,323,214,319,216,316,216,316,214,314,213,311,216,309,216,309,214,307,214,304,209,300,206,296,207,292,206,288,221,284,216,283,217,281,216,280,217,278,216,277,217,276,219,272,222,271,221,265,222,262,219,262,217,259,218,259,220,260,229,256,232,257,234,256,239,259,244,262,247,264,252,262,257,264,256,266,258,268,258,272,256,276,257,277,261,279,260,280,262,280,265,280,267,278,266,277,270,275,271,275,273,273,274,271,278,267,279,262,284,263,290,268,300,274,304,279,300,279,303,280,301,282,301,287,304,287,301,291,301,293,304,299,302,301,303,303,301,303,305,310,306,310,308,313,309,316,306,319,306,319,302,312,298,311,297,313,293,316,294,318,292,316,291,317,286,321,286,322,283,322,281,326,280,327,278,336,276,338,276,338,272,335,270,334,267,335,265,340,267,342,266,346,265,360,259,361,256,361,255,363,251,357,247,356,243,356,241,353,240,350,238,350,236,356,230,357,228,354,224,349,219,351,215,348,211,348,209,346,209,340,209');

//----------------------------------------------
/* effet border pour area:hover */
$_content .= '
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5.2/jquery.min.js"></script>
<script type="text/javascript" src="assets/jquery.maphilight.min.js"></script>
<script type="text/javascript">$(function(){$(\'.map\').maphilight();});</script>
';
/**/

if ($request->get('_region') != '') {
    $_content .= '
	<section id="enTete">
	<div class="container">
	<div class="row">
	<div class="col-md-7 ">
	<h1 class="titre">Avis et témoignages des clients dans votre région.</h1>
	<h2>Rachat de credit ' . $_regions[$request->get('_region')][0] . '</h2>
	';
} else {
    $_content .= '
	<section id="enTete">
	<div class="container">
	<h1 class="titre">Témoignages et avis clients ayant réalisés un rachat de crédit grâce à nos courtiers partenaires.</h1>
	<div class="row">
	<div class="col-md-7 ">
	<p>
	Les témoignages de clients ayant souscrits un rachat de crédits auprès de nos courtiers partenaires pour regrouper leurs différents crédits et diminuer leurs mensualités.
	</p>
	';
}

if (!isset($db_sp)) {
    // set
    $db_sgbd = 'mysql';
    $db_host = 'sqlprive-rm319-001.privatesql';
    $db_user = 'geditech';
    $db_pass = 'Pthsknum24';
    $db_name = 'geditech';

    try {
        // Connexion à la base de données par PDO.
        $db_sp = new PDO($db_sgbd . ':host=' . $db_host . ';dbname=' . $db_name . ';charset=utf8', $db_user, $db_pass);
        //on configure l'objet PDO de connexion pour qu'il récupère les erreurs de requètes
        $db_sp->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        printf("Echec de connexion BDD Ged : " . $e->getMessage());
        //exit;
    }
    unset($db_sgbd, $db_host, $db_user, $db_pass, $db_name);
}

if ($request->get('_region') != '') {
    $q = $db_sp->query(sprintf("SELECT `id`, `nom`, `prenom`, `code_postal`, `ville`, `region`, `contenu`, `courtier`, `mens_avant`, `mens_apres`, `created_on` FROM `temoignages` WHERE `statut` = 'valide' AND `deactivated` = 'no' AND `region` = '%s' ORDER BY `created_on` DESC LIMIT 50;", $request->get('_region')));
} else {
    $q = $db_sp->query("SELECT `id`, `nom`, `prenom`, `code_postal`, `ville`, `region`, `contenu`, `courtier`, `mens_avant`, `mens_apres`, `created_on` FROM `temoignages` WHERE `statut` = 'valide' AND `deactivated` = 'no' ORDER BY `created_on` DESC LIMIT 50;");
}


if ((bool) $q->rowCount()) {
    $i = 0;
    $_i = $q->rowCount();
    while ($t = $q->fetch()) {

        !empty($t['prenom']) and $t['nom'] = substr($t['nom'], 0, 1) . '.';
        strlen($t['nom']) == 2 and $t['prenom'] = substr($t['prenom'], 0, 1); #.'.';
        $_content .= sprintf('
			<section id="%d" class="temoignage">
			<strong>%s</strong>
			<em>%s %s</em>
			<span>%s</span>
			<p>%s <span class="responseTem" style="color:green;font-size: 10px;float: none;text-decoration:underline; ;cursor: pointer;">Répondre</span></p>
			<a href="%s" style="display:none"></a>
			</section>', $t['id'], fix_fullname($t['nom'], $t['prenom']), $t['code_postal'], _ucwords($t['ville']), fix_strftime($t['created_on']), nl2br($t['contenu']), (isset($t['region']) ? sprintf('temoignages-rachat-credit-%s.html" class="r', $t['region']) : 'javascript:void(0)'));
        ++$i == 3 and $_i > ($i + 5) and $_content .= '<a href="formulaire.html"><img src="images/gratuit-sans-engagement.png" alt="Gratuit et sans engagement" class="responsive-img" /></a>
			';
        $_content .= ' <section id="response_tem_' . $t['id'] . '" class="temoignage" style="margin-bottom: 35px;"></section>';

        $qury = $db_sp->query(sprintf("SELECT * FROM `reponse_temoignages` WHERE `statut` = 'valide' AND `id_tem` = '%d' ORDER BY `created_at` DESC LIMIT 50;", $t['id']));


        if ((bool) $qury->rowCount()) {
            while ($m = $qury->fetch()) {
                !empty($m['prenom']) and $m['nom'] = substr($m['nom'], 0, 1) . '.';
                strlen($m['nom']) == 2 and $m['prenom'] = substr($m['prenom'], 0, 1); #.'.';
                if ($request->get('_region') != '') {
                    $_content .= sprintf('
					<section class="temoignage" style="margin-bottom: 27px;padding-left: 85px;">
					<em>Réponse de %s %s</em>
					<span>%s</span>
					<p>%s</p>
					<a href="%s" style="display:none"></a>
					</section>', fix_fullname($m['nom'], $m['prenom']), _ucwords($m['region']), fix_strftime($m['created_at']), nl2br($m['contenu']), (isset($m['region']) ? sprintf('temoignages-rachat-credit-%s.html" class="r', $m['region']) : 'javascript:void(0)'));
                } else { //$_content .= sprintf('Voir les réponses '.$m['region'].' <br>') ;
                    //echo "https://www.geditech.com/temoignages-rachat-credit-".$t['region'].".html ";

                }
            }
        } else {
        }
    }
    unset($t);
    unset($i, $_i);


    $_content .= ' <a href="formulaire.html"><img src="images/simulation.jpg" align="right" alt="Gratuit et sans engagement" class="responsive-img" /></a>';
}
if (isset($_regions[$request->get('_region')])) {
    switch ($request->get('_region')):
        case 'bretagne': // http://www.geditech.com/temoignages-rachat-credit-bretagne.html
        case 'pays-de-la-loire': // http://www.geditech.com/temoignages-rachat-credit-pays-de-la-loire.html
        case 'alsace':
        case 'aquitaine': // http://www.geditech.com/temoignages-rachat-credit-aquitaine.html
        case 'basse-normandie': // http://www.geditech.com/temoignages-rachat-credit-basse-normandie.html
        case 'ile-de-france': // http://www.geditech.com/temoignages-rachat-credit-ile-de-france.html
            $_content .= '<div>';
            $_content .= '<br><bR><h3>Actualités régionales :</h3>';
            $_content .= $parser->parse(CMS_PAGES . '_content_regions_' . $request->get('_region') . '.tpl', null);
            $_content .= '</div>';
            //$_content.='<a href="formulaire.html"><img src="images/baisser-mensualites.png" alt="Moi aussi je baisse mes mensualités !" /></a>';
            break;
        default:
            $_content .= '';
    endswitch;
} elseif ($q >= 1) {
    $_content .= '
	<p class="info">
	<strong >Aucun témoignage pour le moment';
    $request->get('_region') != '' and $_content .= ' dans cette région';
    $_content .= '.</strong>
	</p>
	<p>
	Avez vous finalisé votre rachat de credit ? Souhaitez vous apporter votre témoignage ? Comment c\'est deroulé l\'operation ? Qu\'elles remarques avez vous à faires ? Souhaitez vous remercier, apporter un soutien au courtier qui vous a aidé dans vos demarches ?
	</p>
	<p>
	Confiez-nous votre témoignage (cliquez sur votre region). D\'autres personnes peuvent être aidés !!!</p>
	</p>';
} else {
    $_content .= '';
}
if (isset($_SESSION['temoignage']['id'])) {

    $_content .= sprintf('<br /><br /><h4 class="client" style="width:auto!important">Bonjour %s, (<a href="{{current_url}}?op=deconnexion" title="Quitter l`espace témoignage">déconnexion</a>)</h4>', fix_fullname($_SESSION['temoignage']['nom'], $_SESSION['temoignage']['prenom']));
    if (($request->get('_region') == $_SESSION['temoignage']['region']) or ((string) $request->get('_region') == '' and (string) $request->post('op') != '')) {
    } else {
        $_content .= sprintf('<p>Cliquez sur votre région, <a href="temoignages-rachat-credit-%s.html">%s</a>, pour rediger un témoignage.<br /><br /></p>', $_SESSION['temoignage']['region'], $_regions[$_SESSION['temoignage']['region']][0]);
    }
} else {
    if (isset($_SESSION['my_account']) && !isset($_SESSION['temoignage']['id'])) {
        $db = $db_sp;
        $stmt = $db->prepare("SELECT e_nom, e_prenom, email, ville, cp FROM `sc_leads_4sale` WHERE email =:email");
        $stmt->bindParam("email", $_SESSION['my_account']['email'], PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_OBJ); //User data

        $_content .= sprintf('<br /><br /><h4 class="client" style="width:auto!important">Bonjour %s, (<a href="{{current_url}}?op=deconnexion" title="Quitter l`espace témoignage">déconnexion</a>)</h4>', fix_fullname($data->e_nom, $data->e_prenom));
    }
}

if ($request->post('op') != '' && $request->post('op') == 'save_parent_temoignage') {
    // traitement
    $db = $db_sp;

    $recaptchaResponse = trim($request->post('g-recaptcha-response'));
    $secret = '6LcLKUEUAAAAACEiXCSBaKJEbKjRNbrQ__PXG8aA';

    $url = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $recaptchaResponse;

    //open connection
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $result = curl_exec($ch);

    $etat = json_decode($result, true);

    if ($etat['success']) {
        //echo "requete en preparation ...................... <br><bR><br><bR><br><bR>";
        if ($request->post('contenu') != '') {

            //echo "requete 2 en preparation ...................... <br><bR><br><bR><br><bR>";
            $t_contenu = $request->post('contenu');
            $email = $request->post('email');
            $nom = $request->post('nom');
            $prenom = $request->post('prenom');
            $region = $request->post('region');
            $created = date('Y-m-d H:i:s');
            $tem_parent = $request->post('tem_parent');

            $sql = "INSERT INTO `reponse_temoignages` (id_tem, nom, prenom, email, contenu, region, statut, created_at) "
                . "VALUES (:parent,:nom,:prenom,:email,:contenu,:region,'brouillon',:created)";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':parent', $tem_parent, PDO::PARAM_INT);
            $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
            $stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':contenu', $t_contenu, PDO::PARAM_STR);
            $stmt->bindParam(':region', $region, PDO::PARAM_STR);
            $stmt->bindParam(':created', $created, PDO::PARAM_STR);
        }

        if ($stmt->execute()) {
            $_content .= '<script>alert("Merci pour votre réponse. Elle sera validée par un administrateur.");</script>';
        } else {
            $_content .= '<script>alert("Une erreur s\'est produite et votre réponse n\'a pas pu être enregistrée. Veuillez recommencer !");</script>';
        }
    } else {
        $_content .= '<script>alert("Merci de valider le captcha.");</script>';
    }
    unset($stmt);
    unset($t_contenu);
}

if ((isset($_SESSION['my_account']) && $request->get('_region')) || (isset($_SESSION['temoignage']['id']))) {


    // si sauvegarde
    $db = $db_sp;

    if ($request->get('_region') == $_SESSION['temoignage']['region']) {

        $recaptchaResponse = trim($request->post('g-recaptcha-response'));
        $secret = '6LcLKUEUAAAAACEiXCSBaKJEbKjRNbrQ__PXG8aA';

        $url = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $recaptchaResponse;

        //open connection
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($ch);

        $etat = json_decode($result, true);


        if ($etat['success']) {

            if ($request->post('op') == 'save_temoignage') {
                // traitement
                if (($t_contenu = $request->post('contenu', true)) != '') {
                    $t_contenu = preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $t_contenu);
                    $t_contenu = preg_replace("#[\n\r\t]{2,}#", ' ', $t_contenu);
                    // repeat this 3 times
                    $t_contenu = str_replace('  ', ' ', $t_contenu);
                    $t_contenu = str_replace('  ', ' ', $t_contenu);
                    $t_contenu = str_replace('  ', ' ', $t_contenu);
                    # courtier
                    $t_courtier = $request->post('courtier', true);
                    # mensualites
                    $t_mens_avant = $request->post('mens_avant', true);
                    $t_mens_apres = $request->post('mens_apres', true);
                    $t_mens_apres = preg_replace('/\D+/', '', $t_mens_apres);
                    $t_mens_apres = preg_replace('/\D+/', '', $t_mens_apres);
                    $created = date('Y-m-d H:i:s');
                    $region = $request->post('region_form');
                    $statut = 'brouillon';
                    $deactivated = 'no';
                    // update
                    /* WGRSTUDIO or */

                    /* $q = sprintf("UPDATE `temoignages` SET `contenu` = '%s', `courtier` = '%s', `mens_avant` = '%d', `mens_apres` = '%d', `statut` = 'brouillon', `created_on` = NOW() WHERE `id` = '%d' AND `deactivated` = 'no' LIMIT 1;", helper_mysql_real_escape_string($t_contenu, $db_sp), helper_mysql_real_escape_string($t_courtier, $db), $t_mens_avant, $t_mens_apres, $_SESSION['temoignage']['id']); */


                    $sql = "UPDATE temoignages SET contenu = :contenu, 
	            courtier = :courtier, 
	            mens_avant = :mens_avant,  
	            mens_apres = :mens_apres,  
	            statut = :statut, 
	            created_on = :created_on, 
	            deactivated = :deactivated
	            WHERE id = :temID";
                    $stmt = $db->prepare($sql);
                    $stmt->bindParam(':contenu', $t_contenu, PDO::PARAM_STR);
                    $stmt->bindParam(':courtier', $t_courtier, PDO::PARAM_STR);
                    $stmt->bindParam(':mens_avant', $t_mens_avant, PDO::PARAM_INT);
                    $stmt->bindParam(':mens_apres', $t_mens_apres, PDO::PARAM_INT);
                    $stmt->bindParam(':statut', $statut, PDO::PARAM_STR);
                    $stmt->bindParam(':created_on', date('Y-m-d H:i:s'), PDO::PARAM_STR);
                    $stmt->bindParam(':deactivated', $deactivated, PDO::PARAM_STR);
                    $stmt->bindParam(':temID', $_SESSION['temoignage']['id'], PDO::PARAM_INT);
                } else {
                    // update
                    /* WGRSTUDIO or */
                    $q = sprintf("UPDATE `temoignages` SET `contenu` = NULL, `courtier` = NULL, `mens_avant` = NULL, `mens_apres` = NULL, `statut` = 'vide', `created_on` = NOW() WHERE `id` = '%d' AND `deactivated` = 'no' LIMIT 1;", $_SESSION['temoignage']['id']);
                }


                // si enrégistrement affecté
                if ($stmt->execute()) {

                    $_content .= '<p><strong style="color:green">Merci pour votre témoignage.</strong></p>';

                    $_SESSION['temoignage']['contenu'] = $t_contenu;
                    $_SESSION['temoignage']['courtier'] = $t_courtier;
                    $_SESSION['temoignage']['mens_avant'] = $t_mens_avant;
                    $_SESSION['temoignage']['mens_apres'] = $t_mens_apres;
                } else {
                    $_content .= '<p><strong style="color:red">Une erreur c\'est produite et votre témoignage n\'as pas pu être enregistré. Veuillez recommencer !</strong></p>';
                }
                unset($q);
                unset($t_courtier, $t_contenu);
            } else {
                $_content .= '
			<p>
			Via le formulaire ci-dessous vous avez la possibilité de nous faire part de votre témoignage concernant le rachat de vos crédits.<br /><ins style="color:red">Veuillez préciser le nom du courtier ou le nom d\'organisme</ins>.
			<br />
			On vous remercie par avance de votre temps.
			</p>';
            }
        } else {
            $_content .= '<p><strong style="color:red">Merci de cocher la case avant de valider.</strong></p>';
        }
    } else {

        $recaptchaResponse = trim($request->post('g-recaptcha-response'));
        $secret = '6LcLKUEUAAAAACEiXCSBaKJEbKjRNbrQ__PXG8aA';

        $url = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $recaptchaResponse;

        //open connection
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($ch);

        $etat = json_decode($result, true);

        if ($etat['success']) {

            if ($request->post('op') == 'save_temoignage') {


                // traitement
                if (($t_contenu = $request->post('contenu', true)) != '') {
                    $t_contenu = preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $t_contenu);
                    $t_contenu = preg_replace("#[\n\r\t]{2,}#", ' ', $t_contenu);
                    // repeat this 3 times
                    $t_contenu = str_replace('  ', ' ', $t_contenu);
                    $t_contenu = str_replace('  ', ' ', $t_contenu);
                    $t_contenu = str_replace('  ', ' ', $t_contenu);
                    # courtier
                    $t_courtier = $request->post('courtier', true);
                    # mensualites
                    $t_mens_avant = $request->post('mens_avant', true);
                    $t_mens_apres = $request->post('mens_apres', true);
                    $t_mens_apres = preg_replace('/\D+/', '', $t_mens_apres);
                    $t_mens_apres = preg_replace('/\D+/', '', $t_mens_apres);
                    $created = date('Y-m-d H:i:s');
                    $region = $request->post('region_form');
                    // update
                    /* WGRSTUDIO or */


                    $stmt = $db->prepare("SELECT e_nom, e_prenom, email, ville, cp FROM `sc_leads_4sale` WHERE email =:email");
                    $stmt->bindParam("email", $_SESSION['my_account']['email'], PDO::PARAM_INT);
                    $stmt->execute();
                    $data = $stmt->fetch(PDO::FETCH_OBJ); //User data


                    $req = $db->prepare("INSERT INTO `temoignages` (nom, prenom, email, code_postal, ville, contenu, courtier, mens_avant, mens_apres, region, statut, created_on, deactivated) 
		                  VALUES
		                ('" . $data->e_nom . "' ,'" . $data->e_prenom . "' ,'" . $data->email . "' ,'" . $data->cp . "' ,'" . $data->ville . "' ,'" . $t_contenu . "', '" . $t_courtier . "', $t_mens_avant, $t_mens_apres, '" . $region . "', 'brouillon', '" . $created . "', 'no')");
                } else {
                    // update
                    /* WGRSTUDIO or */
                    $q = sprintf("UPDATE `temoignages` SET `contenu` = NULL, `courtier` = NULL, `mens_avant` = NULL, `mens_apres` = NULL, `statut` = 'vide', `created_on` = NOW() WHERE `id` = '%d' AND `deactivated` = 'no' LIMIT 1;", $_SESSION['temoignage']['id']);
                }


                // si enrégistrement affecté
                if ($req->execute()) {

                    $_content .= '<p><strong style="color:green">Merci pour votre témoignage.</strong></p>';

                    $_SESSION['temoignage']['contenu'] = $t_contenu;
                    $_SESSION['temoignage']['courtier'] = $t_courtier;
                    $_SESSION['temoignage']['mens_avant'] = $t_mens_avant;
                    $_SESSION['temoignage']['mens_apres'] = $t_mens_apres;
                } else {
                    $_content .= '<p><strong style="color:red">Une erreur c\'est produite et votre témoignage n\'as pas pu être enregistré. Veuillez recommencer !</strong></p>';
                }
                unset($q);
                unset($t_courtier, $t_contenu);
            } else {
                $_content .= '
				<p>
				Via le formulaire ci-dessous vous avez la possibilité de nous faire part de votre témoignage concernant le rachat de vos crédits.<br /><ins style="color:red">Veuillez préciser le nom du courtier ou le nom d\'organisme</ins>.
				<br />
				On vous remercie par avance de votre temps.
				</p>';
            }
        } else {
            $_content .= '<p><strong style="color:red">Merci de cocher la case avant de valider.</strong></p>';
        }
    }



    // formulaire
    $t = array();
    $t['current_url'] = sprintf('temoignages-rachat-credit-%s.html', $request->get('_region')); #$_r['current_url'];
    $t['form_nom_courtier'] = $forms->text('courtier', $_SESSION['temoignage']['courtier']);
    $t['form_mens_avant'] = $forms->text('mens_avant', $_SESSION['temoignage']['mens_avant'], true, null, null, 4, array('class' => 'euros', 'onkeypress' => 'javascript:isNumberKey(event);'));
    $t['form_mens_apres'] = $forms->text('mens_apres', $_SESSION['temoignage']['mens_apres'], true, null, null, 4, array('class' => 'euros', 'onkeypress' => 'javascript:isNumberKey(event);'));
    $t['form_textarea'] = $forms->textarea('contenu', $_SESSION['temoignage']['contenu'], true, null, null, array('rows' => 5, 'cols' => 60));
    $t['input_hidden'] = $forms->hidden('op', 'save_temoignage', false);
    $t['input_hidden_2'] = $forms->hidden('region_form', $request->get('_region'), false);
    // parse
    $_content .= $parser->parse(CMS_TPL . 'formulaire_temoignages.tpl', $t);
    unset($t);
} else {

    if ($request->get('_region') != '') {

        if ($request->post('op') == 'save_temoignage') {

            $recaptchaResponse = trim($request->post('g-recaptcha-response'));
            $secret = '6LcLKUEUAAAAACEiXCSBaKJEbKjRNbrQ__PXG8aA';

            $url = "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $recaptchaResponse;

            //open connection
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $result = curl_exec($ch);

            $etat = json_decode($result, true);


            if ($etat['success']) {


                $q = $db_sp->query(sprintf("SELECT * FROM `temoignages` WHERE `email` = '%s' LIMIT 1;", $request->post('email', true)));

                $nbr = $q->rowCount();

                if ($nbr == 0) {

                    // traitement
                    if (($t_contenu = $request->post('contenu', true)) != '') {
                        $t_contenu = preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $t_contenu);
                        $t_contenu = preg_replace("#[\n\r\t]{2,}#", ' ', $t_contenu);
                        // repeat this 3 times
                        $t_contenu = str_replace('  ', ' ', $t_contenu);
                        $t_contenu = str_replace('  ', ' ', $t_contenu);
                        $t_contenu = str_replace('  ', ' ', $t_contenu);
                        # courtier
                        $t_courtier = $request->post('courtier', true);
                        # mensualites
                        $t_mens_avant = $request->post('mens_avant', true);
                        $t_mens_apres = $request->post('mens_apres', true);
                        $t_mens_apres = preg_replace('/\D+/', '', $t_mens_apres);
                        $t_mens_apres = preg_replace('/\D+/', '', $t_mens_apres);
                        $created = date('Y-m-d H:i:s');
                        $region = $request->post('region_form');
                        $t_nom = $request->post('nom', true);
                        $t_email = $request->post('email', true);
                        // update
                        /* WGRSTUDIO or */


                        $req = $db->prepare("INSERT INTO `temoignages` (nom, email, contenu, courtier, mens_avant, mens_apres, region, statut, created_on, deactivated) 
				                  VALUES
				                ('" . $t_nom . "','" . $t_email . "','" . $t_contenu . "', '" . $t_courtier . "', $t_mens_avant, $t_mens_apres, '" . $region . "', 'brouillon', '" . $created . "', 'no')");
                    } else {
                        // update
                        /* WGRSTUDIO or */
                        $q = sprintf("UPDATE `temoignages` SET `contenu` = NULL, `courtier` = NULL, `mens_avant` = NULL, `mens_apres` = NULL, `statut` = 'vide', `created_on` = NOW() WHERE `id` = '%d' AND `deactivated` = 'no' LIMIT 1;", $_SESSION['temoignage']['id']);
                    }


                    // si enrégistrement affecté
                    if ($req->execute()) {

                        $_content .= '<p><strong style="color:green">Merci pour votre témoignage.</strong></p>';

                        $_SESSION['temoignage']['nom'] = $t_nom;
                        $_SESSION['temoignage']['email'] = $t_email;
                        $_SESSION['temoignage']['contenu'] = $t_contenu;
                        $_SESSION['temoignage']['courtier'] = $t_courtier;
                        $_SESSION['temoignage']['mens_avant'] = $t_mens_avant;
                        $_SESSION['temoignage']['mens_apres'] = $t_mens_apres;
                    }
                } else {
                    $_content .= '<p><strong style="color:red">Vous ne pouvez envoyer qu\'un seul témoignage</strong></p>';
                }

                unset($q);
                unset($t_courtier, $t_contenu);
            } else {
                $_content .= '<p><strong style="color:red">Merci de cocher la case avant de valider.</strong></p>';
            }
        } else {
            $_content .= '
			<p>
			Via le formulaire ci-dessous vous avez la possibilité de nous faire part de votre témoignage concernant le rachat de vos crédits.<br /><ins style="color:red">Veuillez préciser le nom du courtier ou le nom d\'organisme</ins>.
			<br />
			On vous remercie par avance de votre temps.
			</p>';
        }

        // formulaire
        $t = array();
        $t['current_url'] = sprintf('temoignages-rachat-credit-%s.html', $request->get('_region')); #$_r['current_url'];
        $t['form_nom'] = $forms->text('nom', $_SESSION['temoignage']['nom']);
        $t['form_email'] = $forms->text('email', $_SESSION['temoignage']['email'], true, null, null, null, array('required' => 'true'));
        $t['form_nom_courtier'] = $forms->text('courtier', $_SESSION['temoignage']['courtier']);
        $t['form_mens_avant'] = $forms->text('mens_avant', $_SESSION['temoignage']['mens_avant'], true, null, null, 4, array('class' => 'euros', 'onkeypress' => 'javascript:isNumberKey(event);'));
        $t['form_mens_apres'] = $forms->text('mens_apres', $_SESSION['temoignage']['mens_apres'], true, null, null, 4, array('class' => 'euros', 'onkeypress' => 'javascript:isNumberKey(event);'));
        $t['form_textarea'] = $forms->textarea('contenu', $_SESSION['temoignage']['contenu'], true, null, null, array('rows' => 5, 'cols' => 60));
        $t['input_hidden'] = $forms->hidden('op', 'save_temoignage', false);
        $t['input_hidden_2'] = $forms->hidden('region_form', $request->get('_region'), false);
        // parse
        $_content .= $parser->parse(CMS_TPL . 'form_temoignages_nonregistred.tpl', $t);
        unset($t);
    }
}

$_content .= '

</div> '; //fermeture <div class="col-md-7 ">
//isset($q) and is_resource($q) and mysql_free_result($q);
unset($q);
$_content .= '
<div class="col-md-5">
<div class="map_div">
<img src="images/temoignages-rachat-credit-regions-france.png" alt="Temoignages rachat crédit par région en France" usemap="#rachat-credit-france" style="float:right; clear:right; border:0; margin:0" class="map" />
</div>';
if (!isset($_SESSION['temoignage']))
    $_content .= '{{html_formulaire_mini}}';
$_content .= '
</div>'; //fermeture <div class="col-md-5">
$_content .= '
</div>'; //fermeture <div class="row">
$_content .= '
</div>'; //fermeture <div class="container">
$_content .= '
</section>'; //fermeture <section id="enTete">

$_content .= '<map name="rachat-credit-france" id="rachat-credit-france">';
foreach ($_regions as $a => $b) {
    #$b['seo_region'] = urlSEO($b[0]);
    #debug( sprintf(PHP_EOL.'$_regions[\'%s\'] = array(\'%s\', \'%s\');', $b['seo_region'], $b[0], $b[1]) );
    $q = $db_sp->query(sprintf("SELECT `id` FROM `temoignages` WHERE `region` = '%s' AND `statut` = 'valide' AND `deactivated` = 'no' LIMIT 1;", $a));
    if ((bool) $q->rowCount() or (isset($_SESSION['temoignage']) and $a == $_SESSION['temoignage']['region'])) {
        $b['seo_region'] = sprintf('temoignages-rachat-credit-%s.html', $a);
    } else {
        $b['seo_region'] = 'javascript:void(0);';
    }
    //is_resource($q) and mysql_free_result($q);
    unset($q);
    $_content .= '<area title="' . $b[0] . '" alt="' . $b[0] . '" class="area" href="' . $b['seo_region'] . '" target="_self" shape="poly" coords="' . $b[1] . '" />';
}
unset(/* do not unset because you need later $_regions, */$a, $b);
$_content .= '</map>';
$_content .= '

	';

return $_content;
